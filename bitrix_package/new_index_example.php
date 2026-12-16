<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';

$APPLICATION->SetTitle('Манасофт — Автоматизация 1С, склада и Битрикс24 под ключ | СПб, Псков, РФ');
$APPLICATION->SetPageProperty('description', 'Официальный 1С:Франчайзи. Внедрение и сопровождение 1С, автоматизация склада (ТСД и Клеверенс), Битрикс24 CRM и торговое оборудование по договору SLA.');

$heroOffer = class_exists('ManasoftDirectHelper')
    ? ManasoftDirectHelper::getHeroOffer('general')
    : [
        'eyebrow' => 'Официальный 1С:Франчайзи • СПб, Псков и вся РФ',
        'title' => 'Автоматизируем учёт, склад и продажи на базе 1С и Битрикс24',
        'subtitle' => 'Внедряем и дорабатываем 1С, запускаем адресный склад с ТСД и маркировкой, связываем CRM и сайт с учётной системой. Старт работ от 5 дней с прозрачной сметой и поддержкой по договору SLA.',
        'cta' => 'Рассчитать стоимость за 1 мин',
        'node' => '1c',
    ];

$servicesIblockId = class_exists('ManasoftDirectHelper') ? ManasoftDirectHelper::getIblockIdByCode('manasoft_services') : 0;
$casesIblockId = class_exists('ManasoftDirectHelper') ? ManasoftDirectHelper::getIblockIdByCode('manasoft_cases') : 0;
$pricingIblockId = class_exists('ManasoftDirectHelper') ? ManasoftDirectHelper::getIblockIdByCode('manasoft_pricing') : 0;
?>

<section class="hero">
  <div class="container hero__grid">
    <div class="hero__content">
      <div class="eyebrow">
        <span class="eyebrow__dot"></span>
        <span><?= htmlspecialcharsbx((string)$heroOffer['eyebrow']) ?></span>
      </div>

      <h1 class="hero__title"><?= htmlspecialcharsbx((string)$heroOffer['title']) ?></h1>
      <p class="hero__subtitle"><?= htmlspecialcharsbx((string)$heroOffer['subtitle']) ?></p>

      <div class="hero__ctas">
        <a href="#calculator" class="btn btn--primary btn--lg">
          <?= htmlspecialcharsbx((string)$heroOffer['cta']) ?>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <path d="M5 12h14M13 5l7 7-7 7"/>
          </svg>
        </a>
        <button type="button" class="btn btn--outline btn--lg" data-open-lead="Бесплатный аудит 1С и Б24">
          Бесплатный аудит за 30 мин
        </button>
      </div>

      <div class="hero__proof">
        <div class="proof-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>Работа по договору и SLA</span>
        </div>
        <div class="proof-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>12+ лет реальных внедрений</span>
        </div>
        <div class="proof-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>Двусторонний обмен 1С ↔ Б24</span>
        </div>
      </div>
    </div>

    <div class="hero__visual">
      <div class="ecosystem-card">
        <div class="ecosystem-card__header">
          <div class="ecosystem-card__title-group">
            <span class="status-chip"><span class="pulse-dot"></span> Единый контур автоматизации</span>
            <span class="ecosystem-card__hint">Нажмите на узел, чтобы посмотреть состав работ</span>
          </div>
          <span class="ecosystem-card__badge">1С + Б24 + ТСД</span>
        </div>

        <div class="ecosystem-diagram">
          <svg class="ecosystem-svg" viewBox="0 0 520 270" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Схема интеграции 1С, Склада, Битрикс24 и Касс">
            <defs>
              <linearGradient id="connGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#3B82F6"/>
                <stop offset="100%" stop-color="#10B981"/>
              </linearGradient>
            </defs>
            <rect x="1" y="1" width="518" height="268" rx="16" fill="#0F172A" stroke="#1E293B"/>
            <path d="M138 78 C 195 78, 210 135, 260 135" stroke="#1E293B" stroke-width="2.5"/>
            <path d="M138 78 C 195 78, 210 135, 260 135" stroke="url(#connGrad)" stroke-width="2.5" stroke-dasharray="6 6" class="flow-line"/>
            <path d="M382 78 C 325 78, 310 135, 260 135" stroke="#1E293B" stroke-width="2.5"/>
            <path d="M382 78 C 325 78, 310 135, 260 135" stroke="url(#connGrad)" stroke-width="2.5" stroke-dasharray="6 6" class="flow-line"/>
            <path d="M138 192 C 195 192, 210 135, 260 135" stroke="#1E293B" stroke-width="2.5"/>
            <path d="M138 192 C 195 192, 210 135, 260 135" stroke="url(#connGrad)" stroke-width="2.5" stroke-dasharray="6 6" class="flow-line"/>
            <path d="M382 192 C 325 192, 310 135, 260 135" stroke="#1E293B" stroke-width="2.5"/>
            <path d="M382 192 C 325 192, 310 135, 260 135" stroke="url(#connGrad)" stroke-width="2.5" stroke-dasharray="6 6" class="flow-line"/>

            <circle cx="260" cy="135" r="34" fill="#172554" stroke="#3B82F6" stroke-width="2"/>
            <circle cx="260" cy="135" r="24" fill="#2563EB"/>
            <text x="260" y="132" text-anchor="middle" fill="#FFFFFF" font-family="Manrope, sans-serif" font-size="11" font-weight="800">ОБМЕН</text>
            <text x="260" y="146" text-anchor="middle" fill="#DBEAFE" font-family="JetBrains Mono, monospace" font-size="9">API / REST</text>

            <g class="svg-node is-active" data-node="1c" tabindex="0">
              <rect x="16" y="34" width="166" height="72" rx="12" fill="#1E293B" stroke="#F59E0B" stroke-width="2"/>
              <rect x="27" y="47" width="28" height="22" rx="6" fill="#F59E0B"/>
              <text x="41" y="62" text-anchor="middle" fill="#0B1220" font-family="Manrope, sans-serif" font-size="11" font-weight="800">1С</text>
              <text x="63" y="57" fill="#F8FAFC" font-family="Manrope, sans-serif" font-size="12" font-weight="700">1С:Предприятие</text>
              <text x="63" y="72" fill="#94A3B8" font-family="Inter, sans-serif" font-size="10">УТ • УНФ • БП • ERP</text>
              <text x="27" y="92" fill="#FCD34D" font-family="JetBrains Mono, monospace" font-size="10">Учёт, заказы, остатки</text>
            </g>

            <g class="svg-node" data-node="b24" tabindex="0">
              <rect x="338" y="34" width="166" height="72" rx="12" fill="#1E293B" stroke="#334155" stroke-width="1.5"/>
              <rect x="349" y="47" width="28" height="22" rx="6" fill="#3B82F6"/>
              <text x="363" y="62" text-anchor="middle" fill="#FFFFFF" font-family="Manrope, sans-serif" font-size="10" font-weight="800">Б24</text>
              <text x="385" y="57" fill="#F8FAFC" font-family="Manrope, sans-serif" font-size="12" font-weight="700">Битрикс24 CRM</text>
              <text x="385" y="72" fill="#94A3B8" font-family="Inter, sans-serif" font-size="10">Лиды • Сделки • Задачи</text>
              <text x="349" y="92" fill="#60A5FA" font-family="JetBrains Mono, monospace" font-size="9.5">Заявки из Директа → Б24</text>
            </g>

            <g class="svg-node" data-node="tsd" tabindex="0">
              <rect x="16" y="164" width="166" height="72" rx="12" fill="#1E293B" stroke="#334155" stroke-width="1.5"/>
              <rect x="27" y="177" width="28" height="22" rx="6" fill="#10B981"/>
              <text x="41" y="192" text-anchor="middle" fill="#0B1220" font-family="Manrope, sans-serif" font-size="10" font-weight="800">ТСД</text>
              <text x="63" y="187" fill="#F8FAFC" font-family="Manrope, sans-serif" font-size="12" font-weight="700">Склад и Клеверенс</text>
              <text x="63" y="202" fill="#94A3B8" font-family="Inter, sans-serif" font-size="10">ТСД • DataMobile</text>
              <text x="27" y="222" fill="#34D399" font-family="JetBrains Mono, monospace" font-size="9.5">Приёмка и сборка 0 ошибок</text>
            </g>

            <g class="svg-node" data-node="kkt" tabindex="0">
              <rect x="338" y="164" width="166" height="72" rx="12" fill="#1E293B" stroke="#334155" stroke-width="1.5"/>
              <rect x="349" y="177" width="28" height="22" rx="6" fill="#A855F7"/>
              <text x="363" y="192" text-anchor="middle" fill="#FFFFFF" font-family="Manrope, sans-serif" font-size="9" font-weight="800">54ФЗ</text>
              <text x="385" y="187" fill="#F8FAFC" font-family="Manrope, sans-serif" font-size="11.5" font-weight="700">Кассы и Маркировка</text>
              <text x="385" y="202" fill="#94A3B8" font-family="Inter, sans-serif" font-size="10">АТОЛ • ШТРИХ-М • ЭДО</text>
              <text x="349" y="222" fill="#C084FC" font-family="JetBrains Mono, monospace" font-size="10">Честный ЗНАК и 54-ФЗ</text>
            </g>
          </svg>
        </div>

        <div class="ecosystem-tabs" role="tablist" aria-label="Узлы экосистемы">
          <button type="button" class="eco-tab is-active" data-node="1c">1С:Предприятие</button>
          <button type="button" class="eco-tab" data-node="tsd">Склад и ТСД</button>
          <button type="button" class="eco-tab" data-node="b24">Битрикс24</button>
          <button type="button" class="eco-tab" data-node="kkt">Кассы и 54-ФЗ</button>
        </div>

        <div class="ecosystem-readout" id="ecoReadout">
          <div class="ecosystem-readout__main">
            <strong id="ecoTitle">1С:Предприятие — единое ядро учёта без ручного переноса</strong>
            <p id="ecoDesc">Настройка УТ, УНФ, БП или Розницы, перенос остатков, автоматический обмен с сайтом, банками и маркетплейсами.</p>
          </div>
          <div class="ecosystem-readout__metrics">
            <div class="eco-metric">
              <span class="eco-metric__val" id="ecoMetric1">от 5 дней</span>
              <span class="eco-metric__lbl" id="ecoMetric1Lbl">старт внедрения</span>
            </div>
            <div class="eco-metric">
              <span class="eco-metric__val" id="ecoMetric2">3 500 ₽/ч</span>
              <span class="eco-metric__lbl" id="ecoMetric2Lbl">ставка по договору</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="vendor-strip" aria-label="Технологические партнёры">
  <div class="container vendor-strip__inner">
    <span class="vendor-strip__label">Официальные компетенции и оборудование:</span>
    <div class="vendor-strip__items">
      <span class="vendor-pill vendor-pill--1c">1С:Франчайзи</span>
      <span class="vendor-pill">Битрикс24</span>
      <span class="vendor-pill">Клеверенс</span>
      <span class="vendor-pill">DataMobile</span>
      <span class="vendor-pill">Честный ЗНАК</span>
      <span class="vendor-pill">АТОЛ</span>
      <span class="vendor-pill">ШТРИХ-М</span>
      <span class="vendor-pill">1С-Битрикс</span>
    </div>
  </div>
</section>

<section class="section" id="services">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Направления работы</span>
        <h2 class="section-title">Решения под задачи торговли, склада и B2B-компаний</h2>
      </div>
      <p class="section-desc">
        Фиксируем задачи, сроки и стоимость до старта работ — управляйте услугами из стандартного инфоблока 1С-Битрикс.
      </p>
    </div>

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
    <?php else: ?>
      <p>Инфоблок <code>manasoft_services</code> ещё не установлен. Запустите <code>/local/install/setup_manasoft.php</code> под администратором.</p>
    <?php endif; ?>
  </div>
</section>

<?php
$CALC_SOURCE = 'Калькулятор на главной';
include $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/partials/calculator.php';
?>

<?php if ($casesIblockId > 0): ?>
<section class="section" id="cases">
  <div class="container">
    <?php
    $APPLICATION->IncludeComponent('bitrix:news.list', 'cases_grid', [
        'IBLOCK_TYPE' => 'manasoft_content',
        'IBLOCK_ID' => $casesIblockId,
        'NEWS_COUNT' => '10',
        'SORT_BY1' => 'SORT',
        'SORT_ORDER1' => 'ASC',
        'PROPERTY_CODE' => ['BADGE', 'BADGE_COLOR', 'CATEGORIES', 'KPI1_VAL', 'KPI1_LABEL', 'KPI2_VAL', 'KPI2_LABEL', 'TASK', 'SOLUTION', 'RESULT', 'IS_SAMPLE'],
        'SET_TITLE' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '3600',
        'SHOW_FILTERS' => 'Y',
    ]);
    ?>
  </div>
</section>
<?php endif; ?>

<?php if ($pricingIblockId > 0): ?>
<section class="section section--muted" id="pricing">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Прозрачные тарифы</span>
        <h2 class="section-title">Понятная стоимость без скрытых доплат</h2>
      </div>
      <p class="section-desc">
        Единая ставка без путаницы в цифрах. Перед началом работ фиксируем оценку часов в техническом задании.
      </p>
    </div>

    <?php
    $APPLICATION->IncludeComponent('bitrix:news.list', 'pricing_cards', [
        'IBLOCK_TYPE' => 'manasoft_content',
        'IBLOCK_ID' => $pricingIblockId,
        'NEWS_COUNT' => '6',
        'SORT_BY1' => 'SORT',
        'SORT_ORDER1' => 'ASC',
        'PROPERTY_CODE' => ['TYPE_LABEL', 'PRICE_VALUE', 'PRICE_UNIT', 'DESCRIPTION', 'FEATURES', 'IS_HIGHLIGHT', 'BADGE', 'CTA_TEXT'],
        'SET_TITLE' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '3600',
    ]);
    ?>
  </div>
</section>
<?php endif; ?>

<section class="section" id="architecture">
  <div class="container">
    <div class="arch-box">
      <div class="arch-box__head">
        <div>
          <span class="section-kicker">Технология приёма лидов</span>
          <h2 class="section-title">Связка Яндекс Директа, 1С-Битрикс и Битрикс24 без потери заявок</h2>
          <p class="section-desc">
            Каждое обращение сохраняется в инфоблоке сайта, уходит по REST API в Битрикс24, а при сбое портала (502/таймаут) дублируется в Telegram и доотправляется фоновым агентом.
          </p>
        </div>
      </div>

      <div class="arch-pipeline">
        <div class="arch-step">
          <span class="arch-step__num">01</span>
          <h3>Яндекс Директ (UTM)</h3>
          <p>Сессия сохраняет <code>utm_campaign</code> и <code>yclid</code>, а первый экран подбирает оффер из ИБ.</p>
        </div>
        <div class="arch-step">
          <span class="arch-step__num">02</span>
          <h3>Захват без барьеров</h3>
          <p>Без графической CAPTCHA (стоит <code>bitrix_sessid()</code> + honeypot). Только имя, телефон и мессенджер.</p>
        </div>
        <div class="arch-step">
          <span class="arch-step__num">03</span>
          <h3>Инфоблок + Б24 + Telegram</h3>
          <p>Сначала запись в ИБ <code>manasoft_leads</code>, затем <code>crm.lead.add</code> и резерв в Telegram при 502.</p>
        </div>
        <div class="arch-step">
          <span class="arch-step__num">04</span>
          <h3>Яндекс Метрика</h3>
          <p>Фиксируется <code>_ym_uid</code> в комментарии лида Б24 и срабатывает цель <code>reachGoal</code>.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$INLINE_SOURCE = 'Форма в контактах (Главная)';
include $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/partials/contacts_block.php';

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
