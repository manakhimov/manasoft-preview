<?php
/**
 * Сервис приёма заявок:
 * 1) Сохраняет лид локально в инфоблок manasoft_leads
 * 2) Отправляет в Битрикс24 (crm.lead.add) через Bitrix\Main\Web\HttpClient
 * 3) При 502/таймауте Б24 отправляет мгновенный алерт в Telegram + Email
 *    и оставляет заявку на автодоотправку штатным Агентом Битрикс.
 *
 * Совместим с PHP 7.4 и PHP 8.1–8.3.
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;

class ManasoftCrmService
{
    /**
     * Обрабатывает новую заявку с сайта.
     *
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public static function processLead(array $input): array
    {
        // Антиспам honeypot (без графической CAPTCHA)
        if (!empty($input['website'])) {
            return ['ok' => true, 'deliveryMode' => 'ignored'];
        }

        $phone = trim((string)($input['phone'] ?? ''));
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen((string)$digits) < 10) {
            return [
                'ok' => false,
                'error' => 'Пожалуйста, укажите корректный номер телефона.',
            ];
        }

        $serverUtm = ManasoftDirectHelper::getUtm();
        $clientUtm = isset($input['utm']) && is_array($input['utm']) ? $input['utm'] : [];
        $utm = [
            'utm_source' => self::pickFirst($clientUtm['utm_source'] ?? '', $serverUtm['utm_source']),
            'utm_medium' => self::pickFirst($clientUtm['utm_medium'] ?? '', $serverUtm['utm_medium']),
            'utm_campaign' => self::pickFirst($clientUtm['utm_campaign'] ?? '', $serverUtm['utm_campaign']),
            'utm_content' => self::pickFirst($clientUtm['utm_content'] ?? '', $serverUtm['utm_content']),
            'utm_term' => self::pickFirst($clientUtm['utm_term'] ?? '', $serverUtm['utm_term']),
            'yclid' => self::pickFirst($clientUtm['yclid'] ?? '', $serverUtm['yclid']),
        ];

        $name = trim((string)($input['name'] ?? ''));
        if ($name === '') {
            $name = 'Клиент с сайта';
        }
        $channel = trim((string)($input['channel'] ?? 'Звонок'));
        $service = trim((string)($input['service'] ?? 'Консультация'));
        $source = trim((string)($input['source'] ?? 'manasoft.ru'));
        $comment = trim((string)($input['comment'] ?? ''));
        $quizSummary = trim((string)($input['quizSummary'] ?? ''));
        $pageUrl = trim((string)($input['pageUrl'] ?? ''));
        $ymClientId = trim((string)($input['ymClientId'] ?? ''));

        $leadData = [
            'name' => $name,
            'phone' => $phone,
            'channel' => $channel,
            'service' => $service,
            'source' => $source,
            'comment' => $comment,
            'quizSummary' => $quizSummary,
            'pageUrl' => $pageUrl,
            'ymClientId' => $ymClientId,
            'utm' => $utm,
        ];

        // Шаг 1: Сохраняем заявку в инфоблок сайта (гарантия сохранности лида)
        $leadElementId = self::saveToIblock($leadData);

        // Шаг 2: Отправляем в Битрикс24
        $b24Result = self::sendToBitrix24($leadData);

        if ($b24Result['ok']) {
            if ($leadElementId > 0) {
                self::updateLeadIblockStatus($leadElementId, 'SENT', (int)$b24Result['b24LeadId'], '', 0);
            }
            return [
                'ok' => true,
                'deliveryMode' => 'bitrix24',
                'leadElementId' => $leadElementId,
                'b24LeadId' => (int)$b24Result['b24LeadId'],
            ];
        }

        // Шаг 3: При сбое Б24 (502 / таймаут / вебхук не настроен) помечаем на повтор + шлём в Telegram/Email
        if ($leadElementId > 0) {
            self::updateLeadIblockStatus($leadElementId, 'RETRY_NEEDED', 0, (string)$b24Result['error'], 0);
        }
        self::sendFailoverNotifications($leadData, $leadElementId, (string)$b24Result['error']);

        return [
            'ok' => true,
            'deliveryMode' => 'fallback_queued',
            'leadElementId' => $leadElementId,
            'b24LeadId' => null,
        ];
    }

    /**
     * Агент Битрикс: доотправляет заявки со статусом RETRY_NEEDED в Битрикс24.
     */
    public static function retryFailedLeadsAgent(): string
    {
        $cfg = ManasoftDirectHelper::getConfig();
        $iblockCode = isset($cfg['IBLOCK_CODES']['leads']) ? (string)$cfg['IBLOCK_CODES']['leads'] : 'manasoft_leads';
        $iblockId = ManasoftDirectHelper::getIblockIdByCode($iblockCode);

        if ($iblockId <= 0 || !Loader::includeModule('iblock')) {
            return __METHOD__ . '();';
        }

        $res = CIBlockElement::GetList(
            ['ID' => 'ASC'],
            [
                'IBLOCK_ID' => $iblockId,
                'PROPERTY_B24_STATUS' => 'RETRY_NEEDED',
                '<PROPERTY_RETRY_COUNT' => 12,
            ],
            false,
            ['nTopCount' => 10],
            [
                'ID',
                'NAME',
                'PROPERTY_PHONE',
                'PROPERTY_CHANNEL',
                'PROPERTY_SERVICE',
                'PROPERTY_SOURCE',
                'PROPERTY_QUIZ_SUMMARY',
                'PROPERTY_COMMENT',
                'PROPERTY_UTM_SOURCE',
                'PROPERTY_UTM_MEDIUM',
                'PROPERTY_UTM_CAMPAIGN',
                'PROPERTY_UTM_CONTENT',
                'PROPERTY_UTM_TERM',
                'PROPERTY_YCLID',
                'PROPERTY_YM_CLIENT_ID',
                'PROPERTY_RETRY_COUNT',
            ]
        );

        while ($row = $res->Fetch()) {
            $elId = (int)$row['ID'];
            $retryCount = (int)($row['PROPERTY_RETRY_COUNT_VALUE'] ?? 0) + 1;

            $leadData = [
                'name' => (string)$row['NAME'],
                'phone' => (string)($row['PROPERTY_PHONE_VALUE'] ?? ''),
                'channel' => (string)($row['PROPERTY_CHANNEL_VALUE'] ?? 'Звонок'),
                'service' => (string)($row['PROPERTY_SERVICE_VALUE'] ?? 'Консультация'),
                'source' => (string)($row['PROPERTY_SOURCE_VALUE'] ?? 'manasoft.ru'),
                'quizSummary' => (string)($row['PROPERTY_QUIZ_SUMMARY_VALUE'] ?? ''),
                'comment' => (string)($row['PROPERTY_COMMENT_VALUE'] ?? ''),
                'pageUrl' => 'https://manasoft.ru',
                'ymClientId' => (string)($row['PROPERTY_YM_CLIENT_ID_VALUE'] ?? ''),
                'utm' => [
                    'utm_source' => (string)($row['PROPERTY_UTM_SOURCE_VALUE'] ?? ''),
                    'utm_medium' => (string)($row['PROPERTY_UTM_MEDIUM_VALUE'] ?? ''),
                    'utm_campaign' => (string)($row['PROPERTY_UTM_CAMPAIGN_VALUE'] ?? ''),
                    'utm_content' => (string)($row['PROPERTY_UTM_CONTENT_VALUE'] ?? ''),
                    'utm_term' => (string)($row['PROPERTY_UTM_TERM_VALUE'] ?? ''),
                    'yclid' => (string)($row['PROPERTY_YCLID_VALUE'] ?? ''),
                ],
            ];

            $b24Result = self::sendToBitrix24($leadData);
            if ($b24Result['ok']) {
                self::updateLeadIblockStatus($elId, 'SENT', (int)$b24Result['b24LeadId'], '', $retryCount);
            } else {
                $nextStatus = $retryCount >= 12 ? 'FAILED' : 'RETRY_NEEDED';
                self::updateLeadIblockStatus($elId, $nextStatus, 0, (string)$b24Result['error'], $retryCount);
            }
        }

        return __METHOD__ . '();';
    }

    /**
     * Записывает заявку в инфоблок manasoft_leads.
     *
     * @param array<string, mixed> $leadData
     */
    private static function saveToIblock(array $leadData): int
    {
        $cfg = ManasoftDirectHelper::getConfig();
        $iblockCode = isset($cfg['IBLOCK_CODES']['leads']) ? (string)$cfg['IBLOCK_CODES']['leads'] : 'manasoft_leads';
        $iblockId = ManasoftDirectHelper::getIblockIdByCode($iblockCode);

        if ($iblockId <= 0 || !Loader::includeModule('iblock')) {
            return 0;
        }

        $utm = is_array($leadData['utm']) ? $leadData['utm'] : [];
        $el = new CIBlockElement();
        $id = $el->Add([
            'IBLOCK_ID' => $iblockId,
            'ACTIVE' => 'Y',
            'NAME' => sprintf('%s — %s (%s)', $leadData['name'], $leadData['phone'], $leadData['service']),
            'PROPERTY_VALUES' => [
                'PHONE' => $leadData['phone'],
                'CHANNEL' => $leadData['channel'],
                'SERVICE' => $leadData['service'],
                'SOURCE' => $leadData['source'],
                'QUIZ_SUMMARY' => $leadData['quizSummary'],
                'COMMENT' => $leadData['comment'],
                'UTM_SOURCE' => $utm['utm_source'] ?? '',
                'UTM_MEDIUM' => $utm['utm_medium'] ?? '',
                'UTM_CAMPAIGN' => $utm['utm_campaign'] ?? '',
                'UTM_CONTENT' => $utm['utm_content'] ?? '',
                'UTM_TERM' => $utm['utm_term'] ?? '',
                'YCLID' => $utm['yclid'] ?? '',
                'YM_CLIENT_ID' => $leadData['ymClientId'],
                'B24_STATUS' => 'NEW',
                'B24_LEAD_ID' => 0,
                'B24_ERROR' => '',
                'RETRY_COUNT' => 0,
            ],
        ]);

        return $id ? (int)$id : 0;
    }

    /**
     * Обновляет статус доставки в Б24 у элемента инфоблока.
     */
    private static function updateLeadIblockStatus(
        int $elementId,
        string $status,
        int $b24LeadId,
        string $error,
        int $retryCount
    ): void {
        if ($elementId <= 0 || !Loader::includeModule('iblock')) {
            return;
        }
        $cfg = ManasoftDirectHelper::getConfig();
        $iblockCode = isset($cfg['IBLOCK_CODES']['leads']) ? (string)$cfg['IBLOCK_CODES']['leads'] : 'manasoft_leads';
        $iblockId = ManasoftDirectHelper::getIblockIdByCode($iblockCode);
        if ($iblockId <= 0) {
            return;
        }

        CIBlockElement::SetPropertyValuesEx($elementId, $iblockId, [
            'B24_STATUS' => $status,
            'B24_LEAD_ID' => $b24LeadId,
            'B24_ERROR' => mb_substr($error, 0, 500),
            'RETRY_COUNT' => $retryCount,
        ]);
    }

    /**
     * Отправляет лид в Битрикс24 через crm.lead.add.
     *
     * @param array<string, mixed> $leadData
     * @return array<string, mixed>
     */
    private static function sendToBitrix24(array $leadData): array
    {
        $cfg = ManasoftDirectHelper::getConfig();
        $webhookUrl = trim((string)($cfg['B24_WEBHOOK_URL'] ?? ''));

        if ($webhookUrl === '' || strpos($webhookUrl, 'YOUR_PORTAL') !== false) {
            return ['ok' => false, 'error' => 'B24_WEBHOOK_URL не настроен'];
        }

        $utm = is_array($leadData['utm']) ? $leadData['utm'] : [];
        $comments = implode("\n", array_filter([
            $leadData['quizSummary'] !== '' ? 'Калькулятор: ' . $leadData['quizSummary'] : '',
            $leadData['comment'] !== '' ? 'Комментарий: ' . $leadData['comment'] : '',
            'Способ связи: ' . $leadData['channel'],
            $leadData['ymClientId'] !== '' ? 'Яндекс.Метрика ClientID: ' . $leadData['ymClientId'] : '',
            $utm['yclid'] !== '' ? 'yclid: ' . $utm['yclid'] : '',
            $leadData['pageUrl'] !== '' ? 'Страница: ' . $leadData['pageUrl'] : '',
        ]));

        $payload = [
            'fields' => [
                'TITLE' => sprintf('[manasoft.ru] %s (%s)', $leadData['service'], $leadData['channel']),
                'NAME' => $leadData['name'],
                'PHONE' => [['VALUE' => $leadData['phone'], 'VALUE_TYPE' => 'WORK']],
                'SOURCE_ID' => 'WEB',
                'SOURCE_DESCRIPTION' => $leadData['source'] . ($leadData['pageUrl'] !== '' ? ' | ' . $leadData['pageUrl'] : ''),
                'COMMENTS' => $comments,
                'UTM_SOURCE' => $utm['utm_source'] ?? '',
                'UTM_MEDIUM' => $utm['utm_medium'] ?? '',
                'UTM_CAMPAIGN' => $utm['utm_campaign'] ?? '',
                'UTM_CONTENT' => $utm['utm_content'] ?? '',
                'UTM_TERM' => $utm['utm_term'] ?? '',
            ],
            'params' => ['REGISTER_SONET_EVENT' => 'Y'],
        ];

        $endpoint = rtrim($webhookUrl, '/') . '/crm.lead.add.json';
        $http = new HttpClient([
            'socketTimeout' => 3,
            'streamTimeout' => 5,
        ]);
        $http->setHeader('Content-Type', 'application/json', true);

        $response = $http->post($endpoint, Json::encode($payload));
        $status = (int)$http->getStatus();

        if ($response === false || $status < 200 || $status >= 300) {
            $err = implode('; ', $http->getError());
            return [
                'ok' => false,
                'error' => sprintf('HTTP %d %s', $status, $err),
            ];
        }

        try {
            $decoded = Json::decode((string)$response);
        } catch (\Exception $e) {
            return ['ok' => false, 'error' => 'Invalid JSON from B24'];
        }

        if (!empty($decoded['result'])) {
            return ['ok' => true, 'b24LeadId' => (int)$decoded['result']];
        }

        return [
            'ok' => false,
            'error' => (string)($decoded['error_description'] ?? $decoded['error'] ?? 'Unknown B24 response'),
        ];
    }

    /**
     * Мгновенное резервное уведомление в Telegram и на Email при недоступности Битрикс24.
     *
     * @param array<string, mixed> $leadData
     */
    private static function sendFailoverNotifications(array $leadData, int $leadElementId, string $b24Error): void
    {
        $cfg = ManasoftDirectHelper::getConfig();
        $tgToken = trim((string)($cfg['TG_BOT_TOKEN'] ?? ''));
        $tgChatId = trim((string)($cfg['TG_CHAT_ID'] ?? ''));
        $utm = is_array($leadData['utm']) ? $leadData['utm'] : [];

        $lines = array_filter([
            'Заявка с сайта manasoft.ru (сохранена в ИБ #' . $leadElementId . ')',
            'Имя: ' . $leadData['name'],
            'Телефон: ' . $leadData['phone'],
            'Канал: ' . $leadData['channel'],
            'Услуга: ' . $leadData['service'],
            $leadData['quizSummary'] !== '' ? 'Калькулятор: ' . $leadData['quizSummary'] : '',
            $leadData['comment'] !== '' ? 'Комментарий: ' . $leadData['comment'] : '',
            ($utm['utm_campaign'] ?? '') !== '' ? 'UTM campaign: ' . $utm['utm_campaign'] : '',
            $b24Error !== '' ? 'Статус Б24 (поставлено в очередь): ' . $b24Error : '',
        ]);
        $text = implode("\n", $lines);

        if ($tgToken !== '' && $tgChatId !== '') {
            $http = new HttpClient(['socketTimeout' => 3, 'streamTimeout' => 4]);
            $http->post(
                'https://api.telegram.org/bot' . $tgToken . '/sendMessage',
                [
                    'chat_id' => $tgChatId,
                    'text' => $text,
                ]
            );
        }

        $fallbackEmail = trim((string)($cfg['FALLBACK_EMAIL'] ?? ''));
        if ($fallbackEmail !== '' && function_exists('bxmail')) {
            @bxmail(
                $fallbackEmail,
                '[manasoft.ru] Новая заявка #' . $leadElementId . ' — ' . $leadData['phone'],
                $text
            );
        }
    }

    private static function pickFirst(string $a, string $b): string
    {
        $aTrim = trim($a);
        return $aTrim !== '' ? $aTrim : trim($b);
    }
}
