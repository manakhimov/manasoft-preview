<?php
/**
 * Конфигурация пакета Manasoft 2026 для 1С-Битрикс (Стандарт).
 * Заполните B24_WEBHOOK_URL, TG_BOT_TOKEN, TG_CHAT_ID и METRIKA_ID перед запуском в продакшене.
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

return [
    // Входящий вебхук Битрикс24 REST API (с правом crm), например:
    // https://bitrix24.manasoft.ru/rest/1/xxxxxxxxxxxx/
    'B24_WEBHOOK_URL' => 'https://YOUR_PORTAL.bitrix24.ru/rest/1/YOUR_TOKEN/',

    // Резервный канал в Telegram (сработает мгновенно, если Б24 вернул 502 или таймаут)
    'TG_BOT_TOKEN' => '',
    'TG_CHAT_ID' => '',

    // Резервный Email (через стандартный bxmail)
    'FALLBACK_EMAIL' => 'zakaz@manasoft.ru',

    // ID счётчика Яндекс Метрики (число, например 12345678)
    'METRIKA_ID' => 0,

    // Тип и символьные коды инфоблоков
    'IBLOCK_TYPE' => 'manasoft_content',
    'IBLOCK_CODES' => [
        'services' => 'manasoft_services',
        'cases' => 'manasoft_cases',
        'pricing' => 'manasoft_pricing',
        'direct_offers' => 'manasoft_direct_offers',
        'leads' => 'manasoft_leads',
    ],

    // Контакты компании
    'CONTACTS' => [
        'phone' => '+7 (921) 566-68-71',
        'phone_raw' => '+79215666871',
        'email' => 'zakaz@manasoft.ru',
        'telegram' => 'https://t.me/+79215666871',
        'whatsapp' => 'https://wa.me/79215666871',
    ],
];
