<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

$APPLICATION->SetTitle('Услуги по автоматизации 1С, склада и Битрикс24 | Манасофт');
$APPLICATION->SetPageProperty('description', 'Все направления автоматизации бизнеса от официального 1С:Франчайзи Манасофт: 1С, склад и ТСД, Битрикс24 CRM, торговое оборудование.');

$servicesIblockId = class_exists('ManasoftDirectHelper') ? ManasoftDirectHelper::getIblockIdByCode('manasoft_services') : 0;
?>
<section class="landing-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
      <a href="/">Главная</a>
      <span>/</span>
      <span>Услуги</span>
    </nav>
    <div class="eyebrow"><span class="eyebrow__dot"></span><span>Официальный 1С:Франчайзи • СПб, Псков и РФ</span></div>
    <h1 class="hero__title">Услуги по автоматизации учёта, склада и продаж</h1>
    <p class="hero__subtitle">Выберите нужное направление — на каждой странице есть подробный состав работ, релевантные кейсы и калькулятор сметы.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($servicesIblockId > 0): ?>
      <?php
      $APPLICATION->IncludeComponent('bitrix:news.list', 'services_bento', [
          'IBLOCK_TYPE' => 'manasoft_content',
          'IBLOCK_ID' => $servicesIblockId,
          'NEWS_COUNT' => '12',
          'SORT_BY1' => 'SORT',
          'SORT_ORDER1' => 'ASC',
          'PROPERTY_CODE' => ['PRICE_LABEL', 'PRICE_VALUE', 'TAG', 'TAG_COLOR', 'ICON_TYPE', 'IS_FEATURED', 'IS_SECONDARY', 'DESCRIPTION', 'BULLETS', 'LANDING_URL', 'CTA_TEXT'],
          'SET_TITLE' => 'N',
          'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
          'CACHE_TYPE' => 'A',
          'CACHE_TIME' => '3600',
      ]);
      ?>
    <?php endif; ?>
  </div>
</section>

<?php
$CALC_SOURCE = 'Калькулятор на странице /uslugi/';
include $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/partials/calculator.php';

$INLINE_SOURCE = 'Форма на странице /uslugi/';
include $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/partials/contacts_block.php';

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
