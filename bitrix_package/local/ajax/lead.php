<?php
/**
 * AJAX-обработчик заявок с форм и калькулятора manasoft.ru.
 * Путь установки: /local/ajax/lead.php
 */

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('PUBLIC_AJAX_MODE', true);

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method Not Allowed'], JSON_UNESCAPED_UNICODE);
    die();
}

// Загрузка классов (на случай, если init.php ещё не подключён при тесте)
if (!class_exists('ManasoftDirectHelper')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/ManasoftDirectHelper.php';
}
if (!class_exists('ManasoftCrmService')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/ManasoftCrmService.php';
}

$rawBody = file_get_contents('php://input');
$input = json_decode((string)$rawBody, true);
if (!is_array($input)) {
    $input = $_POST;
}

// Проверка штатного CSRF-токена Битрикс (в теле JSON или в $_REQUEST['sessid'])
if (isset($input['sessid']) && !isset($_REQUEST['sessid'])) {
    $_REQUEST['sessid'] = (string)$input['sessid'];
}

if (!check_bitrix_sessid()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Ошибка сессии. Обновите страницу.'], JSON_UNESCAPED_UNICODE);
    die();
}

$result = ManasoftCrmService::processLead($input);
if (empty($result['ok'])) {
    http_response_code(422);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
die();
