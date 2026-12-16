<?php
/**
 * Идемпотентный установщик инфоблоков, свойств, стартового контента и Агента Б24.
 * Откройте в браузере под администратором: https://manasoft.ru/local/install/setup_manasoft.php
 * После успешной установки удалите этот файл с сервера.
 */

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

global $USER, $APPLICATION;

if (!$USER->IsAdmin()) {
    http_response_code(403);
    die('Доступ запрещён. Авторизуйтесь как администратор 1С-Битрикс.');
}

use Bitrix\Main\Loader;

if (!Loader::includeModule('iblock')) {
    die('Не удалось подключить модуль iblock.');
}

if (!class_exists('ManasoftDirectHelper')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/ManasoftDirectHelper.php';
}

$cfg = ManasoftDirectHelper::getConfig();
$iblockType = (string)($cfg['IBLOCK_TYPE'] ?? 'manasoft_content');
$logs = [];

/**
 * Определяет первый активный SITE_ID (обычно s1).
 */
function manasoftGetSiteIds(): array
{
    $ids = [];
    $rs = CSite::GetList($by = 'sort', $order = 'asc', ['ACTIVE' => 'Y']);
    while ($site = $rs->Fetch()) {
        $ids[] = (string)$site['LID'];
    }
    return count($ids) > 0 ? $ids : ['s1'];
}

function manasoftEnsureIblockType(string $typeId, array &$logs): void
{
    $res = CIBlockType::GetByID($typeId);
    if ($res->Fetch()) {
        $logs[] = "Тип инфоблока {$typeId} уже существует.";
        return;
    }
    $ob = new CIBlockType();
    $ok = $ob->Add([
        'ID' => $typeId,
        'SECTIONS' => 'Y',
        'IN_RSS' => 'N',
        'SORT' => 100,
        'LANG' => [
            'ru' => [
                'NAME' => 'Манасофт 2026',
                'SECTION_NAME' => 'Разделы',
                'ELEMENT_NAME' => 'Элементы',
            ],
            'en' => [
                'NAME' => 'Manasoft 2026',
                'SECTION_NAME' => 'Sections',
                'ELEMENT_NAME' => 'Elements',
            ],
        ],
    ]);
    $logs[] = $ok ? "Создан тип инфоблока {$typeId}." : 'Ошибка создания типа ИБ: ' . $ob->LAST_ERROR;
}

function manasoftEnsureIblock(string $typeId, string $code, string $name, array $siteIds, array &$logs): int
{
    $res = CIBlock::GetList([], ['CODE' => $code, 'CHECK_PERMISSIONS' => 'N']);
    if ($row = $res->Fetch()) {
        $logs[] = "Инфоблок {$code} (#{$row['ID']}) уже существует.";
        return (int)$row['ID'];
    }

    $ib = new CIBlock();
    $id = $ib->Add([
        'ACTIVE' => 'Y',
        'NAME' => $name,
        'CODE' => $code,
        'IBLOCK_TYPE_ID' => $typeId,
        'SITE_ID' => $siteIds,
        'SORT' => 100,
        'GROUP_ID' => ['2' => 'R'],
        'VERSION' => 2,
    ]);
    if ($id) {
        $logs[] = "Создан инфоблок {$code} (#{$id}).";
        return (int)$id;
    }
    $logs[] = "Ошибка создания {$code}: " . $ib->LAST_ERROR;
    return 0;
}

function manasoftEnsureProperty(int $iblockId, array $fields, array &$logs): void
{
    if ($iblockId <= 0) {
        return;
    }
    $res = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => $fields['CODE']]);
    if ($res->Fetch()) {
        return;
    }
    $prop = new CIBlockProperty();
    $fields['IBLOCK_ID'] = $iblockId;
    if (!$prop->Add($fields)) {
        $logs[] = "Ошибка свойства {$fields['CODE']}: " . $prop->LAST_ERROR;
    }
}

function manasoftEnsureElement(int $iblockId, string $code, string $name, int $sort, array $props, array &$logs): void
{
    if ($iblockId <= 0) {
        return;
    }
    $res = CIBlockElement::GetList([], ['IBLOCK_ID' => $iblockId, 'CODE' => $code], false, ['nTopCount' => 1], ['ID']);
    if ($res->Fetch()) {
        return;
    }
    $el = new CIBlockElement();
    $ok = $el->Add([
        'IBLOCK_ID' => $iblockId,
        'ACTIVE' => 'Y',
        'CODE' => $code,
        'NAME' => $name,
        'SORT' => $sort,
        'PROPERTY_VALUES' => $props,
    ]);
    if ($ok) {
        $logs[] = "Добавлен элемент «{$name}» в ИБ #{$iblockId}.";
    } else {
        $logs[] = "Ошибка элемента «{$name}»: " . $el->LAST_ERROR;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
    $siteIds = manasoftGetSiteIds();
    manasoftEnsureIblockType($iblockType, $logs);

    // 1. ИБ Услуги
    $servicesId = manasoftEnsureIblock($iblockType, 'manasoft_services', 'Услуги (Манасофт 2026)', $siteIds, $logs);
    foreach ([
        ['CODE' => 'PRICE_LABEL', 'NAME' => 'Подпись цены', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'PRICE_VALUE', 'NAME' => 'Цена', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'TAG', 'NAME' => 'Бейдж / тег', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'TAG_COLOR', 'NAME' => 'Цвет тега (default/emerald/blue)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'ICON_TYPE', 'NAME' => 'Иконка (1c/tsd/b24/kkt/license/web)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'IS_FEATURED', 'NAME' => 'Крупная карточка (Y/N)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'IS_SECONDARY', 'NAME' => 'Компактная карточка внизу (Y/N)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'DESCRIPTION', 'NAME' => 'Краткое описание', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'BULLETS', 'NAME' => 'Пункты работ', 'PROPERTY_TYPE' => 'S', 'MULTIPLE' => 'Y'],
        ['CODE' => 'LANDING_URL', 'NAME' => 'URL посадочной страницы', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'CTA_TEXT', 'NAME' => 'Текст кнопки', 'PROPERTY_TYPE' => 'S'],
    ] as $p) {
        manasoftEnsureProperty($servicesId, $p, $logs);
    }

    manasoftEnsureElement($servicesId, 'service-1c', '1С:Предприятие — внедрение, доработка и сопровождение', 100, [
        'PRICE_LABEL' => 'Стоимость работ',
        'PRICE_VALUE' => 'от 3 500 ₽/час',
        'TAG' => 'Ключевое направление',
        'TAG_COLOR' => 'default',
        'ICON_TYPE' => '1c',
        'IS_FEATURED' => 'Y',
        'IS_SECONDARY' => 'N',
        'DESCRIPTION' => 'Переводим учёт в актуальные конфигурации (УТ 11, УНФ, БП 3.0, ЗУП, Розница, ERP), дорабатываем отчёты и обмены без поломки типовых обновлений.',
        'BULLETS' => [
            'Аудит текущей базы 1С и исправление ошибок учёта за 1–2 дня',
            'Настройка обменов с банками, ЭДО, маркетплейсами и сайтом',
            'Абонентское сопровождение с реакцией по SLA от 15 минут',
        ],
        'LANDING_URL' => '/uslugi/1c/',
        'CTA_TEXT' => 'Обсудить задачу',
    ], $logs);

    manasoftEnsureElement($servicesId, 'service-tsd', 'Автоматизация склада, ТСД и маркировки «Честный ЗНАК»', 200, [
        'PRICE_LABEL' => 'Запуск склада',
        'PRICE_VALUE' => 'от 35 000 ₽',
        'TAG' => 'Клеверенс • DataMobile',
        'TAG_COLOR' => 'emerald',
        'ICON_TYPE' => 'tsd',
        'IS_FEATURED' => 'Y',
        'IS_SECONDARY' => 'N',
        'DESCRIPTION' => 'Устраняем пересортицу и ускоряем сборку заказов в 2–3 раза: подбор терминалов сбора данных, настройка ПО Клеверенс / DataMobile и адресного хранения в 1С.',
        'BULLETS' => [
            'Приёмка, отгрузка, ордерный склад и инвентаризация по штрихкодам',
            'Полный цикл маркировки: Честный ЗНАК, ЕГАИС, ВетИС «Меркурий»',
            'Обучение кладовщиков и запуск рабочих мест на складе',
        ],
        'LANDING_URL' => '/uslugi/sklad-tsd/',
        'CTA_TEXT' => 'Подобрать ТСД и ПО',
    ], $logs);

    manasoftEnsureElement($servicesId, 'service-b24', 'Битрикс24 CRM и сквозная аналитика', 300, [
        'PRICE_LABEL' => 'Внедрение CRM',
        'PRICE_VALUE' => 'от 39 000 ₽',
        'TAG' => 'CRM + Интеграции',
        'TAG_COLOR' => 'blue',
        'ICON_TYPE' => 'b24',
        'IS_FEATURED' => 'N',
        'IS_SECONDARY' => 'N',
        'DESCRIPTION' => 'Внедряем воронки продаж, подключаем телефонию, Telegram/WhatsApp, формы сайта и двусторонний обмен с 1С, чтобы ни одна заявка из Директа не потерялась.',
        'BULLETS' => [
            'Двусторонняя синхронизация счетов, заказов и контрагентов с 1С',
            'Фиксация UTM-меток Яндекс Директа в карточке сделки',
        ],
        'LANDING_URL' => '/uslugi/bitrix24/',
        'CTA_TEXT' => 'Заказать внедрение',
    ], $logs);

    manasoftEnsureElement($servicesId, 'service-kkt', 'Торговое оборудование и онлайн-кассы', 400, [
        'PRICE_LABEL' => 'Настройка ККТ',
        'PRICE_VALUE' => 'от 4 500 ₽',
        'TAG' => '54-ФЗ под ключ',
        'TAG_COLOR' => 'default',
        'ICON_TYPE' => 'kkt',
        'IS_FEATURED' => 'N',
        'IS_SECONDARY' => 'N',
        'DESCRIPTION' => 'Подбираем, подключаем к 1С и ставим на учёт кассы АТОЛ / ШТРИХ-М, 2D-сканеры, принтеры этикеток и электронные весы. Без срывов в кассовой зоне.',
        'BULLETS' => [
            'Регистрация ККТ в ФНС, подключение ОФД и перепрошивка под ФФД 1.2',
            'Настройка рабочего места кассира (РМК) в 1С',
        ],
        'LANDING_URL' => '/uslugi/oborudovanie/',
        'CTA_TEXT' => 'Подобрать кассу',
    ], $logs);

    manasoftEnsureElement($servicesId, 'service-licenses', 'Лицензии 1С, Битрикс24 и Клеверенс по ценам вендора', 500, [
        'PRICE_LABEL' => 'Официальная поставка',
        'PRICE_VALUE' => 'по прайсу вендора',
        'TAG' => 'Официальная поставка',
        'ICON_TYPE' => 'license',
        'IS_FEATURED' => 'N',
        'IS_SECONDARY' => 'Y',
        'DESCRIPTION' => 'Подберём оптимальную редакцию без переплаты за лишние модули, оформим ИТС и электронную поставку за 1 день.',
        'CTA_TEXT' => 'Запросить счёт',
    ], $logs);

    manasoftEnsureElement($servicesId, 'service-web', 'B2B-порталы и сайты с живым обменом остатками из 1С', 600, [
        'PRICE_LABEL' => 'Веб-разработка и интеграция',
        'PRICE_VALUE' => 'по договору',
        'TAG' => 'Веб-разработка и интеграция',
        'ICON_TYPE' => 'web',
        'IS_FEATURED' => 'N',
        'IS_SECONDARY' => 'Y',
        'DESCRIPTION' => 'Современные быстрые посадочные под Яндекс Директ и личные кабинеты оптовиков на чистом 1С-Битрикс или современном стеке.',
        'CTA_TEXT' => 'Обсудить сайт',
    ], $logs);

    // 2. ИБ Кейсы
    $casesId = manasoftEnsureIblock($iblockType, 'manasoft_cases', 'Кейсы (Манасофт 2026)', $siteIds, $logs);
    foreach ([
        ['CODE' => 'BADGE', 'NAME' => 'Бейдж проекта', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'BADGE_COLOR', 'NAME' => 'Цвет бейджа (default/blue/amber)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'CATEGORIES', 'NAME' => 'Категории фильтра (1c/tsd/b24)', 'PROPERTY_TYPE' => 'S', 'MULTIPLE' => 'Y'],
        ['CODE' => 'KPI1_VAL', 'NAME' => 'KPI 1 значение', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'KPI1_LABEL', 'NAME' => 'KPI 1 подпись', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'KPI2_VAL', 'NAME' => 'KPI 2 значение', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'KPI2_LABEL', 'NAME' => 'KPI 2 подпись', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'TASK', 'NAME' => 'Задача клиента', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'SOLUTION', 'NAME' => 'Что внедрили', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'RESULT', 'NAME' => 'Измеримый результат', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'IS_SAMPLE', 'NAME' => 'Типовой кейс (Y/N)', 'PROPERTY_TYPE' => 'S'],
    ] as $p) {
        manasoftEnsureProperty($casesId, $p, $logs);
    }

    manasoftEnsureElement($casesId, 'case-warehouse', 'Оптовый дистрибьютор запчастей (СПб, 18 000 SKU)', 100, [
        'BADGE' => 'Склад + 1С:УТ 11',
        'BADGE_COLOR' => 'default',
        'CATEGORIES' => ['tsd', '1c'],
        'KPI1_VAL' => '−68%',
        'KPI1_LABEL' => 'ошибок при сборке',
        'KPI2_VAL' => '2,4×',
        'KPI2_LABEL' => 'быстрее приёмка',
        'TASK' => 'Склад комплектовал заказы по бумажным накладным. Из-за пересортицы возвраты доходили до 6%, а инвентаризация останавливала отгрузки на 3 дня.',
        'SOLUTION' => 'Развернули адресное хранение в 1С:Управление торговлей 11, подключили 6 ТСД на базе Клеверенс «Склад 15» с онлайн-проверкой ячеек.',
        'RESULT' => 'Ошибки сборки снизились на 68%, скорость приёмки выросла в 2,4 раза, инвентаризация проходит по зонам без остановки отгрузок.',
        'IS_SAMPLE' => 'Y',
    ], $logs);

    manasoftEnsureElement($casesId, 'case-b24', 'Производственно-торговая компания (B2B-продажи)', 200, [
        'BADGE' => 'Битрикс24 + 1С:УНФ',
        'BADGE_COLOR' => 'blue',
        'CATEGORIES' => ['b24', '1c'],
        'KPI1_VAL' => '+34%',
        'KPI1_LABEL' => 'конверсия в оплату',
        'KPI2_VAL' => '4 мин',
        'KPI2_LABEL' => 'выставление счёта',
        'TASK' => 'Заявки из Яндекс Директа падали в общую почту, менеджеры вручную переносили контрагентов и позиции в 1С для выставления счетов.',
        'SOLUTION' => 'Внедрили Битрикс24, подключили прямую отправку форм с UTM-метками, настроили двусторонний обмен контрагентами, счетами и статусами оплат с 1С:УНФ.',
        'RESULT' => 'Время выставления счёта сократилось с 25 до 4 минут, конверсия из заявки в оплату выросла на 34% за счёт прозрачного контроля сделок.',
        'IS_SAMPLE' => 'Y',
    ], $logs);

    manasoftEnsureElement($casesId, 'case-retail', 'Сеть розничных магазинов в СПб и Пскове (7 точек)', 300, [
        'BADGE' => '1С:Розница + 54-ФЗ',
        'BADGE_COLOR' => 'amber',
        'CATEGORIES' => ['1c'],
        'KPI1_VAL' => '100%',
        'KPI1_LABEL' => 'чеков по Честному ЗНАКу',
        'KPI2_VAL' => '12 дней',
        'KPI2_LABEL' => 'перевод всех точек',
        'TASK' => 'Кассы работали на разрозненном ПО, регулярно возникали сбои при проверке кодов маркировки Честный ЗНАК и расхождения по остаткам.',
        'SOLUTION' => 'Перевели сеть на единую базу 1С:Розница, обновили фискальные регистраторы до ФФД 1.2, настроили рабочее место кассира (РМК) и 2D-сканеры.',
        'RESULT' => '100% чеков проходят проверку разрешительного режима без задержек на кассе, все 7 точек переведены за 12 дней без закрытия продаж.',
        'IS_SAMPLE' => 'Y',
    ], $logs);

    manasoftEnsureElement($casesId, 'case-ecom', 'Интернет-магазин с собственной доставкой', 400, [
        'BADGE' => 'Битрикс24 + Склад',
        'BADGE_COLOR' => 'default',
        'CATEGORIES' => ['b24', 'tsd'],
        'KPI1_VAL' => '−40%',
        'KPI1_LABEL' => 'ручного труда менеджеров',
        'KPI2_VAL' => '15 мин',
        'KPI2_LABEL' => 'реакция по SLA',
        'TASK' => 'Сайт продавал товары, которых уже не было на складе, а менеджеры тратили до половины дня на сверку статусов с курьерами.',
        'SOLUTION' => 'Настроили онлайн-резервирование остатков в 1С при оформлении заказа, передачу статусов сборки в Битрикс24 и автоуведомления клиентам.',
        'RESULT' => 'Ручной труд менеджеров сократился на 40%, отмены из-за неактуальных остатков сведены к нулю, поддержка ведётся по SLA с реакцией 15 мин.',
        'IS_SAMPLE' => 'Y',
    ], $logs);

    // 3. ИБ Тарифы
    $pricingId = manasoftEnsureIblock($iblockType, 'manasoft_pricing', 'Тарифы (Манасофт 2026)', $siteIds, $logs);
    foreach ([
        ['CODE' => 'TYPE_LABEL', 'NAME' => 'Надзаголовок', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'PRICE_VALUE', 'NAME' => 'Цена', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'PRICE_UNIT', 'NAME' => 'Единица (/ час, / мес)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'DESCRIPTION', 'NAME' => 'Описание', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'FEATURES', 'NAME' => 'Преимущества', 'PROPERTY_TYPE' => 'S', 'MULTIPLE' => 'Y'],
        ['CODE' => 'IS_HIGHLIGHT', 'NAME' => 'Выделенный тариф (Y/N)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'BADGE', 'NAME' => 'Плашка (например, Выбор B2B)', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'CTA_TEXT', 'NAME' => 'Текст кнопки', 'PROPERTY_TYPE' => 'S'],
    ] as $p) {
        manasoftEnsureProperty($pricingId, $p, $logs);
    }

    manasoftEnsureElement($pricingId, 'tariff-hourly', 'Разовая доработка 1С и консультации', 100, [
        'TYPE_LABEL' => 'Точечные задачи',
        'PRICE_VALUE' => '3 500 ₽',
        'PRICE_UNIT' => '/ час',
        'DESCRIPTION' => 'Когда нужно быстро закрыть ошибку, настроить отчёт, обмен или подключить кассу.',
        'FEATURES' => [
            'Оценка задачи до старта работ',
            'Отчёт по затраченным минутам',
            'Гарантия на выполненные доработки',
        ],
        'IS_HIGHLIGHT' => 'N',
        'CTA_TEXT' => 'Заказать задачу',
    ], $logs);

    manasoftEnsureElement($pricingId, 'tariff-sla', 'Сопровождение по договору SLA', 200, [
        'TYPE_LABEL' => 'Регулярная поддержка',
        'PRICE_VALUE' => 'от 19 900 ₽',
        'PRICE_UNIT' => '/ мес',
        'DESCRIPTION' => 'Выделенный специалист и приоритетная линия поддержки для стабильной работы учёта и CRM.',
        'FEATURES' => [
            'Реакция на критичные инциденты — до 15 минут',
            'Обновление нетиповых баз 1С и резервное копирование',
            'Пакет часов на доработки по сниженной ставке',
        ],
        'IS_HIGHLIGHT' => 'Y',
        'BADGE' => 'Выбор B2B-клиентов',
        'CTA_TEXT' => 'Выбрать SLA',
    ], $logs);

    manasoftEnsureElement($pricingId, 'tariff-project', 'Внедрение 1С, склада или Битрикс24', 300, [
        'TYPE_LABEL' => 'Проектный запуск',
        'PRICE_VALUE' => 'от 49 000 ₽',
        'PRICE_UNIT' => '/ проект',
        'DESCRIPTION' => 'Полный цикл под ключ: обследование процессов, настройка системы, перенос данных и обучение команды.',
        'FEATURES' => [
            'Фиксированный бюджет и календарный план',
            'Этапная сдача работ по актам',
            '30 дней авторского надзора после запуска',
        ],
        'IS_HIGHLIGHT' => 'N',
        'CTA_TEXT' => 'Рассчитать внедрение',
    ], $logs);

    // 4. ИБ Офферы под Директ
    $offersId = manasoftEnsureIblock($iblockType, 'manasoft_direct_offers', 'Офферы Яндекс Директ', $siteIds, $logs);
    foreach ([
        ['CODE' => 'UTM_CAMPAIGN', 'NAME' => 'Значение utm_campaign', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'EYEBROW', 'NAME' => 'Бейдж над заголовком', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'TITLE_H1', 'NAME' => 'Заголовок H1', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'SUBTITLE', 'NAME' => 'Подзаголовок', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'CTA_TEXT', 'NAME' => 'Текст кнопки', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'ECO_NODE', 'NAME' => 'Активный узел схемы (1c/tsd/b24/kkt)', 'PROPERTY_TYPE' => 'S'],
    ] as $p) {
        manasoftEnsureProperty($offersId, $p, $logs);
    }

    foreach (ManasoftDirectHelper::getFallbackOffers() as $key => $offer) {
        manasoftEnsureElement($offersId, 'offer-' . $key, 'Директ: ' . $offer['utm_campaign'], 100, [
            'UTM_CAMPAIGN' => $offer['utm_campaign'],
            'EYEBROW' => $offer['eyebrow'],
            'TITLE_H1' => $offer['title'],
            'SUBTITLE' => $offer['subtitle'],
            'CTA_TEXT' => $offer['cta'],
            'ECO_NODE' => $offer['node'],
        ], $logs);
    }

    // 5. ИБ Заявки с сайта
    $leadsId = manasoftEnsureIblock($iblockType, 'manasoft_leads', 'Заявки с сайта (CRM лог)', $siteIds, $logs);
    foreach ([
        ['CODE' => 'PHONE', 'NAME' => 'Телефон', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'CHANNEL', 'NAME' => 'Способ связи', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'SERVICE', 'NAME' => 'Услуга / направление', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'SOURCE', 'NAME' => 'Форма / источник', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'QUIZ_SUMMARY', 'NAME' => 'Ответы калькулятора', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'COMMENT', 'NAME' => 'Комментарий', 'PROPERTY_TYPE' => 'S', 'ROW_COUNT' => 3],
        ['CODE' => 'UTM_SOURCE', 'NAME' => 'utm_source', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'UTM_MEDIUM', 'NAME' => 'utm_medium', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'UTM_CAMPAIGN', 'NAME' => 'utm_campaign', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'UTM_CONTENT', 'NAME' => 'utm_content', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'UTM_TERM', 'NAME' => 'utm_term', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'YCLID', 'NAME' => 'yclid', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'YM_CLIENT_ID', 'NAME' => 'Яндекс.Метрика ClientID', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'B24_STATUS', 'NAME' => 'Статус отправки в Б24', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'B24_LEAD_ID', 'NAME' => 'ID лида в Б24', 'PROPERTY_TYPE' => 'N'],
        ['CODE' => 'B24_ERROR', 'NAME' => 'Последняя ошибка Б24', 'PROPERTY_TYPE' => 'S'],
        ['CODE' => 'RETRY_COUNT', 'NAME' => 'Попыток повтора', 'PROPERTY_TYPE' => 'N'],
    ] as $p) {
        manasoftEnsureProperty($leadsId, $p, $logs);
    }

    // 6. Агент доотправки лидов
    $agentFunc = 'ManasoftCrmService::retryFailedLeadsAgent();';
    $agentRes = CAgent::GetList([], ['NAME' => $agentFunc]);
    if (!$agentRes->Fetch()) {
        CAgent::AddAgent($agentFunc, 'main', 'N', 300, '', 'Y');
        $logs[] = 'Зарегистрирован агент доотправки лидов в Б24 (каждые 300 сек).';
    } else {
        $logs[] = 'Агент доотправки лидов в Б24 уже зарегистрирован.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Установка пакета Manasoft 2026</title>
  <style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #F8FAFC; color: #0F172A; padding: 36px 16px; }
    .box { max-width: 760px; margin: 0 auto; background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 28px; }
    h1 { margin-top: 0; font-size: 24px; }
    .btn { background: #2563EB; color: #FFF; border: none; border-radius: 10px; padding: 12px 22px; font-size: 15px; font-weight: 600; cursor: pointer; }
    .btn:hover { background: #1D4ED8; }
    ul { background: #0F172A; color: #E2E8F0; border-radius: 12px; padding: 18px 24px; font-family: monospace; font-size: 13px; line-height: 1.6; }
    .warn { background: #FEF3C7; border: 1px solid #FCD34D; color: #92400E; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }
  </style>
</head>
<body>
  <div class="box">
    <h1>Установщик инфоблоков и агента Manasoft 2026</h1>
    <p>Скрипт идемпотентно создаст тип инфоблоков <code>manasoft_content</code>, 5 инфоблоков (Услуги, Кейсы, Тарифы, Офферы Директа, Заявки), их свойства, стартовый контент и агент доотправки лидов в Битрикс24.</p>
    <div class="warn">После завершения установки обязательно удалите файл <code>/local/install/setup_manasoft.php</code> с сервера.</div>
    <form method="post">
      <?= bitrix_sessid_post() ?>
      <button type="submit" class="btn">Создать инфоблоки, стартовые данные и Агент Б24</button>
    </form>
    <?php if (!empty($logs)): ?>
      <h3>Результат выполнения:</h3>
      <ul>
        <?php foreach ($logs as $line): ?>
          <li><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</body>
</html>
