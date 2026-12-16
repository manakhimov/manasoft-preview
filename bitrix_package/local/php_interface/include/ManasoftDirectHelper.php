<?php
/**
 * Помощник для Яндекс Директ: сохранение UTM/yclid в сессии
 * и подбор релевантного оффера из инфоблока manasoft_direct_offers.
 * Совместим с PHP 7.4 и PHP 8.1–8.3.
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;

class ManasoftDirectHelper
{
    /** @var array<string, int> */
    private static $iblockCache = [];

    /** @var array<string, mixed>|null */
    private static $configCache = null;

    /**
     * Загружает массив конфигурации.
     *
     * @return array<string, mixed>
     */
    public static function getConfig(): array
    {
        if (self::$configCache !== null) {
            return self::$configCache;
        }
        $path = __DIR__ . '/../manasoft_config.php';
        $cfg = file_exists($path) ? include $path : [];
        self::$configCache = is_array($cfg) ? $cfg : [];
        return self::$configCache;
    }

    /**
     * Сохраняет UTM-метки и yclid из GET-параметров в сессию,
     * чтобы атрибуция не терялась при переходе между страницами сайта.
     */
    public static function captureUtm(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            @session_start();
        }
        $keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'yclid'];
        $stored = isset($_SESSION['MANASOFT_UTM']) && is_array($_SESSION['MANASOFT_UTM'])
            ? $_SESSION['MANASOFT_UTM']
            : [];

        $updated = false;
        foreach ($keys as $key) {
            if (isset($_GET[$key]) && is_string($_GET[$key]) && trim($_GET[$key]) !== '') {
                $stored[$key] = mb_substr(trim($_GET[$key]), 0, 200);
                $updated = true;
            }
        }

        if ($updated || !isset($_SESSION['MANASOFT_UTM'])) {
            $_SESSION['MANASOFT_UTM'] = $stored;
        }
    }

    /**
     * Возвращает актуальные UTM-метки (с приоритетом текущих GET-параметров).
     *
     * @return array<string, string>
     */
    public static function getUtm(): array
    {
        self::captureUtm();
        $defaults = [
            'utm_source' => '',
            'utm_medium' => '',
            'utm_campaign' => '',
            'utm_content' => '',
            'utm_term' => '',
            'yclid' => '',
        ];
        $stored = isset($_SESSION['MANASOFT_UTM']) && is_array($_SESSION['MANASOFT_UTM'])
            ? $_SESSION['MANASOFT_UTM']
            : [];

        $result = [];
        foreach ($defaults as $key => $fallback) {
            $result[$key] = isset($stored[$key]) ? (string)$stored[$key] : $fallback;
        }
        return $result;
    }

    /**
     * Возвращает ID инфоблока по символьному коду.
     */
    public static function getIblockIdByCode(string $code): int
    {
        if (isset(self::$iblockCache[$code])) {
            return self::$iblockCache[$code];
        }
        if (!Loader::includeModule('iblock')) {
            return 0;
        }
        $res = CIBlock::GetList(
            ['ID' => 'ASC'],
            ['CODE' => $code, 'ACTIVE' => 'Y', 'CHECK_PERMISSIONS' => 'N']
        );
        if ($row = $res->Fetch()) {
            self::$iblockCache[$code] = (int)$row['ID'];
            return self::$iblockCache[$code];
        }
        self::$iblockCache[$code] = 0;
        return 0;
    }

    /**
     * Подбирает оффер первого экрана под текущую utm_campaign из ИБ manasoft_direct_offers.
     *
     * @return array<string, string>
     */
    public static function getHeroOffer(string $defaultIntent = 'general'): array
    {
        $fallbacks = self::getFallbackOffers();
        $utm = self::getUtm();
        $campaign = strtolower(trim($utm['utm_campaign']));

        $intentKey = $defaultIntent;
        if ($campaign !== '') {
            if (strpos($campaign, 'tsd') !== false || strpos($campaign, 'sklad') !== false) {
                $intentKey = 'tsd';
            } elseif (strpos($campaign, 'b24') !== false || strpos($campaign, 'bitrix') !== false) {
                $intentKey = 'b24';
            } elseif (strpos($campaign, 'kkt') !== false || strpos($campaign, 'oborud') !== false) {
                $intentKey = 'kkt';
            } elseif (strpos($campaign, '1c') !== false) {
                $intentKey = '1c';
            }
        }

        $cfg = self::getConfig();
        $iblockCode = isset($cfg['IBLOCK_CODES']['direct_offers'])
            ? (string)$cfg['IBLOCK_CODES']['direct_offers']
            : 'manasoft_direct_offers';
        $iblockId = self::getIblockIdByCode($iblockCode);

        if ($iblockId > 0 && Loader::includeModule('iblock')) {
            $searchCampaign = $campaign !== '' ? $campaign : $intentKey;
            $elRes = CIBlockElement::GetList(
                ['SORT' => 'ASC'],
                [
                    'IBLOCK_ID' => $iblockId,
                    'ACTIVE' => 'Y',
                    'PROPERTY_UTM_CAMPAIGN' => $searchCampaign,
                ],
                false,
                ['nTopCount' => 1],
                ['ID', 'NAME', 'PROPERTY_UTM_CAMPAIGN', 'PROPERTY_EYEBROW', 'PROPERTY_TITLE_H1', 'PROPERTY_SUBTITLE', 'PROPERTY_CTA_TEXT', 'PROPERTY_ECO_NODE']
            );
            if ($el = $elRes->Fetch()) {
                return [
                    'intent' => $intentKey,
                    'utm_campaign' => (string)($el['PROPERTY_UTM_CAMPAIGN_VALUE'] ?? $searchCampaign),
                    'eyebrow' => (string)($el['PROPERTY_EYEBROW_VALUE'] ?? $fallbacks[$intentKey]['eyebrow']),
                    'title' => (string)($el['PROPERTY_TITLE_H1_VALUE'] ?? $fallbacks[$intentKey]['title']),
                    'subtitle' => (string)($el['PROPERTY_SUBTITLE_VALUE'] ?? $fallbacks[$intentKey]['subtitle']),
                    'cta' => (string)($el['PROPERTY_CTA_TEXT_VALUE'] ?? $fallbacks[$intentKey]['cta']),
                    'node' => (string)($el['PROPERTY_ECO_NODE_VALUE'] ?? $fallbacks[$intentKey]['node']),
                ];
            }
        }

        return isset($fallbacks[$intentKey]) ? $fallbacks[$intentKey] : $fallbacks['general'];
    }

    /**
     * Резервные офферы на случай, если ИБ ещё не создан или кампания не задана.
     *
     * @return array<string, array<string, string>>
     */
    public static function getFallbackOffers(): array
    {
        return [
            'general' => [
                'intent' => 'general',
                'utm_campaign' => 'brand',
                'eyebrow' => 'Официальный 1С:Франчайзи • СПб, Псков и вся РФ',
                'title' => 'Автоматизируем учёт, склад и продажи на базе 1С и Битрикс24',
                'subtitle' => 'Внедряем и дорабатываем 1С, запускаем адресный склад с ТСД и маркировкой, связываем CRM и сайт с учётной системой. Старт работ от 5 дней с прозрачной сметой и поддержкой по договору SLA.',
                'cta' => 'Рассчитать стоимость за 1 мин',
                'node' => '1c',
            ],
            '1c' => [
                'intent' => '1c',
                'utm_campaign' => '1c_vnedrenie',
                'eyebrow' => 'Яндекс Директ: 1С:Предприятие • Аудит базы за 30 минут',
                'title' => 'Внедрение, доработка и сопровождение 1С по договору SLA',
                'subtitle' => 'УТ 11, УНФ, БП 3.0, ЗУП и ERP без поломки типовых обновлений. Наводим порядок в учёте, настраиваем обмены с сайтом и банками по единой ставке 3 500 ₽/час.',
                'cta' => 'Рассчитать бюджет 1С',
                'node' => '1c',
            ],
            'tsd' => [
                'intent' => 'tsd',
                'utm_campaign' => 'sklad_tsd_kleverens',
                'eyebrow' => 'Яндекс Директ: Склад и ТСД • Клеверенс / DataMobile',
                'title' => 'Автоматизация склада на ТСД и маркировка Честный ЗНАК под ключ',
                'subtitle' => 'Сокращаем ошибки сборки до минимума и ускоряем инвентаризацию в 2–3 раза. Подбор терминалов, настройка Клеверенс / DataMobile и адресного хранения в 1С.',
                'cta' => 'Подобрать ТСД и ПО',
                'node' => 'tsd',
            ],
            'b24' => [
                'intent' => 'b24',
                'utm_campaign' => 'bitrix24_crm',
                'eyebrow' => 'Яндекс Директ: Битрикс24 CRM • Сквозная интеграция с 1С',
                'title' => 'Внедрение Битрикс24 CRM с двусторонним обменом с 1С и сайтом',
                'subtitle' => 'Настраиваем воронки продаж, телефонию, мессенджеры и автоматическое выставление счетов из 1С. Заявки с рекламы попадают менеджеру за 2 секунды без потерь.',
                'cta' => 'Рассчитать запуск Б24',
                'node' => 'b24',
            ],
            'kkt' => [
                'intent' => 'kkt',
                'utm_campaign' => 'torgovoe_oborudovanie',
                'eyebrow' => 'Яндекс Директ: Торговое оборудование • АТОЛ и ШТРИХ-М',
                'title' => 'Онлайн-кассы 54-ФЗ, сканеры и принтеры этикеток с настройкой в 1С',
                'subtitle' => 'Поставляем и регистрируем ККТ в ФНС и ОФД, настраиваем рабочее место кассира (РМК) и продажу маркированных товаров под ключ в СПб, Пскове и по РФ.',
                'cta' => 'Подобрать кассу и ККТ',
                'node' => 'kkt',
            ],
        ];
    }
}
