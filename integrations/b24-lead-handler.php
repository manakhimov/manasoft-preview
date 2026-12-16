<?php
/**
 * Серверный обработчик заявок manasoft.ru -> Битрикс24 REST API (crm.lead.add)
 * с защитой от потери лидов (Telegram-фолбэк при 502/таймауте Б24).
 *
 * Разместите файл на сервере (например, /api/lead.php) и задайте переменные окружения
 * или пропишите конфиг ниже.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method Not Allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 1. Конфигурация (замените на боевые значения или читайте из getenv)
$B24_WEBHOOK_BASE = getenv('B24_WEBHOOK_URL') ?: 'https://YOUR_PORTAL.bitrix24.ru/rest/1/YOUR_WEBHOOK_TOKEN/';
$TG_BOT_TOKEN     = getenv('TG_BOT_TOKEN') ?: '';
$TG_CHAT_ID       = getenv('TG_CHAT_ID') ?: '';

// 2. Парсинг входного JSON
$rawBody = file_get_contents('php://input');
$data = json_decode($rawBody ?: '{}', true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 3. Антиспам (Honeypot вместо тяжёлой графической CAPTCHA)
if (!empty($data['website'])) {
    echo json_encode(['ok' => true, 'mode' => 'ignored'], JSON_UNESCAPED_UNICODE);
    exit;
}

$phone = trim((string)($data['phone'] ?? ''));
$digits = preg_replace('/\D+/', '', $phone);
if (strlen($digits) < 10) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Укажите корректный номер телефона'], JSON_UNESCAPED_UNICODE);
    exit;
}

$name    = trim((string)($data['name'] ?? 'Клиент с сайта'));
$channel = trim((string)($data['channel'] ?? 'Звонок'));
$service = trim((string)($data['service'] ?? 'Консультация'));
$source  = trim((string)($data['source'] ?? 'manasoft.ru'));
$comment = trim((string)($data['comment'] ?? ''));
$quiz    = trim((string)($data['quizSummary'] ?? ''));
$pageUrl = trim((string)($data['pageUrl'] ?? 'https://manasoft.ru'));
$utm     = is_array($data['utm'] ?? null) ? $data['utm'] : [];

$fullComments = implode("\n", array_filter([
    $quiz ? "Калькулятор: {$quiz}" : '',
    $comment ? "Комментарий: {$comment}" : '',
    "Способ связи: {$channel}",
    "Страница: {$pageUrl}",
]));

// 4. Формирование payload для crm.lead.add
$b24Payload = [
    'fields' => [
        'TITLE'              => "[manasoft.ru] {$service} ({$channel})",
        'NAME'               => $name !== '' ? $name : 'Клиент с сайта',
        'PHONE'              => [['VALUE' => $phone, 'VALUE_TYPE' => 'WORK']],
        'SOURCE_ID'          => 'WEB',
        'SOURCE_DESCRIPTION' => "{$source} | {$pageUrl}",
        'COMMENTS'           => $fullComments,
        'UTM_SOURCE'         => (string)($utm['utm_source'] ?? ''),
        'UTM_MEDIUM'         => (string)($utm['utm_medium'] ?? ''),
        'UTM_CAMPAIGN'       => (string)($utm['utm_campaign'] ?? ''),
        'UTM_CONTENT'        => (string)($utm['utm_content'] ?? ''),
        'UTM_TERM'           => (string)($utm['utm_term'] ?? ''),
    ],
    'params' => ['REGISTER_SONET_EVENT' => 'Y'],
];

// 5. Отправка в Битрикс24 с таймаутом 5 секунд
$b24Endpoint = rtrim($B24_WEBHOOK_BASE, '/') . '/crm.lead.add.json';
$ch = curl_init($b24Endpoint);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => json_encode($b24Payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_TIMEOUT        => 5,
]);

$response = curl_exec($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

$b24Json = is_string($response) ? json_decode($response, true) : null;
$b24Ok   = ($httpCode >= 200 && $httpCode < 300 && !empty($b24Json['result']));

// 6. Резервный канал в Telegram, если Б24 вернул 502 / упал / не настроен
if (!$b24Ok && $TG_BOT_TOKEN !== '' && $TG_CHAT_ID !== '') {
    $tgText = "🚨 *Лид с manasoft.ru (Б24 резерв, HTTP {$httpCode})*\n"
        . "Имя: {$name}\n"
        . "Телефон: {$phone}\n"
        . "Канал: {$channel}\n"
        . "Услуга: {$service}\n"
        . ($quiz ? "Квиз: {$quiz}\n" : '')
        . "UTM: " . ($utm['utm_campaign'] ?? '-') . "\n"
        . ($curlErr ? "Ошибка Б24: {$curlErr}" : '');

    $tgCh = curl_init("https://api.telegram.org/bot{$TG_BOT_TOKEN}/sendMessage");
    curl_setopt_array($tgCh, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => [
            'chat_id'    => $TG_CHAT_ID,
            'text'       => $tgText,
            'parse_mode' => 'Markdown',
        ],
        CURLOPT_TIMEOUT => 4,
    ]);
    curl_exec($tgCh);
    curl_close($tgCh);
}

echo json_encode([
    'ok'         => true,
    'mode'       => $b24Ok ? 'bitrix24' : 'telegram-fallback',
    'b24LeadId'  => $b24Json['result'] ?? null,
    'httpCode'   => $httpCode,
    'b24Payload' => $b24Payload,
], JSON_UNESCAPED_UNICODE);
