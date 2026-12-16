<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Page\Asset;

if (!class_exists('ManasoftDirectHelper')) {
    $helperPath = $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/ManasoftDirectHelper.php';
    if (file_exists($helperPath)) {
        require_once $helperPath;
    }
}

$msConfig = class_exists('ManasoftDirectHelper') ? ManasoftDirectHelper::getConfig() : [];
$msUtm = class_exists('ManasoftDirectHelper') ? ManasoftDirectHelper::getUtm() : [];
$metrikaId = (int)($msConfig['METRIKA_ID'] ?? 0);
$currentDir = $APPLICATION->GetCurDir();

$asset = Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/styles.css');
$asset->addJs(SITE_TEMPLATE_PATH . '/assets/app.js');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php $APPLICATION->ShowTitle(); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <?php $APPLICATION->ShowHead(); ?>
  <script>
    window.MANASOFT_CONFIG = {
      sessid: <?= json_encode(bitrix_sessid()) ?>,
      ajaxUrl: '/local/ajax/lead.php',
      metrikaId: <?= (int)$metrikaId ?>,
      utm: <?= json_encode($msUtm, JSON_UNESCAPED_UNICODE) ?>,
      defaultCalcDirection: <?= json_encode(defined('MANASOFT_CALC_DIRECTION') ? MANASOFT_CALC_DIRECTION : '1c') ?>,
      defaultEcoNode: <?= json_encode(defined('MANASOFT_ECO_NODE') ? MANASOFT_ECO_NODE : '') ?>
    };
  </script>
</head>
<body>
  <div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>

  <header class="header" id="siteHeader">
    <div class="container header__inner">
      <a href="/" class="brand" aria-label="Манасофт — на главную">
        <svg class="brand__mark" width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <rect width="38" height="38" rx="10" fill="#0B1220"/>
          <path d="M9.5 26V12H13.5L19 20.5L24.5 12H28.5V26H24.8V18.2L20.1 25.3H17.9L13.2 18.2V26H9.5Z" fill="#FFFFFF"/>
          <circle cx="29.5" cy="9.5" r="3" fill="#F59E0B"/>
        </svg>
        <span class="brand__text">
          <span class="brand__name">МАНАСОФТ</span>
          <span class="brand__sub">1С:Франчайзи • СПб и Псков</span>
        </span>
      </a>

      <nav class="nav" aria-label="Основная навигация">
        <a href="/uslugi/1c/" class="nav__link<?= strpos($currentDir, '/uslugi/1c/') === 0 ? ' is-active' : '' ?>">1С</a>
        <a href="/uslugi/sklad-tsd/" class="nav__link<?= strpos($currentDir, '/uslugi/sklad-tsd/') === 0 ? ' is-active' : '' ?>">Склад и ТСД</a>
        <a href="/uslugi/bitrix24/" class="nav__link<?= strpos($currentDir, '/uslugi/bitrix24/') === 0 ? ' is-active' : '' ?>">Битрикс24</a>
        <a href="/uslugi/oborudovanie/" class="nav__link<?= strpos($currentDir, '/uslugi/oborudovanie/') === 0 ? ' is-active' : '' ?>">Оборудование</a>
        <a href="/#calculator" class="nav__link">Калькулятор</a>
        <a href="/#cases" class="nav__link">Кейсы</a>
        <a href="#contacts" class="nav__link">Контакты</a>
      </nav>

      <div class="header__actions">
        <?php
        $APPLICATION->IncludeComponent('bitrix:main.include', '', [
            'AREA_FILE_SHOW' => 'file',
            'PATH' => '/local/include/messengers.php',
            'EDIT_TEMPLATE' => '',
        ]);
        $APPLICATION->IncludeComponent('bitrix:main.include', '', [
            'AREA_FILE_SHOW' => 'file',
            'PATH' => '/local/include/phone.php',
            'EDIT_TEMPLATE' => '',
        ]);
        ?>

        <button type="button" class="btn btn--primary btn--sm header__cta" data-open-lead="Расчёт проекта">
          Рассчитать проект
        </button>

        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Открыть меню" aria-expanded="false" aria-controls="mobileDrawer">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="mobile-drawer__panel">
      <div class="mobile-drawer__top">
        <span class="brand__name">МАНАСОФТ</span>
        <button type="button" class="modal__close" id="closeMobileDrawer" aria-label="Закрыть меню">×</button>
      </div>
      <nav class="mobile-drawer__nav">
        <a href="/uslugi/" class="mobile-drawer__link">Все услуги</a>
        <a href="/uslugi/1c/" class="mobile-drawer__link">Внедрение и доработка 1С</a>
        <a href="/uslugi/sklad-tsd/" class="mobile-drawer__link">Склад, ТСД и Клеверенс</a>
        <a href="/uslugi/bitrix24/" class="mobile-drawer__link">Битрикс24 CRM + 1С</a>
        <a href="/uslugi/oborudovanie/" class="mobile-drawer__link">Торговое оборудование и 54-ФЗ</a>
        <a href="#calculator" class="mobile-drawer__link">Калькулятор стоимости</a>
        <a href="#contacts" class="mobile-drawer__link">Контакты и офисы</a>
      </nav>
      <div class="mobile-drawer__contacts">
        <a href="tel:+79215666871" class="btn btn--primary btn--full">Позвонить: +7 (921) 566-68-71</a>
        <div class="mobile-drawer__messengers">
          <a href="https://t.me/+79215666871" target="_blank" rel="noopener noreferrer" class="btn btn--outline btn--full">Telegram</a>
          <a href="https://wa.me/79215666871" target="_blank" rel="noopener noreferrer" class="btn btn--outline btn--full">WhatsApp</a>
        </div>
        <p class="mobile-drawer__hours">Пн–Пт 9:00–18:00 • Санкт-Петербург и Псков</p>
      </div>
    </div>
  </div>

  <main id="top">
