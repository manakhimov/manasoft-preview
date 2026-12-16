<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * Общий шаблон для 4 специализированных посадочных страниц под Яндекс Директ.
 * Ожидает массив $LANDING.
 */
if (!isset($LANDING) || !is_array($LANDING)) {
    return;
}

$casesIblockId = class_exists('ManasoftDirectHelper')
    ? ManasoftDirectHelper::getIblockIdByCode('manasoft_cases')
    : 0;
?>
<section class="landing-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
      <a href="/">Главная</a>
      <span>/</span>
      <a href="/uslugi/">Услуги</a>
      <span>/</span>
      <span><?= htmlspecialcharsbx((string)$LANDING['breadcrumb']) ?></span>
    </nav>

    <div class="landing-hero__grid">
      <div>
        <div class="eyebrow">
          <span class="eyebrow__dot"></span>
          <span><?= htmlspecialcharsbx((string)$LANDING['eyebrow']) ?></span>
        </div>
        <h1 class="hero__title"><?= htmlspecialcharsbx((string)$LANDING['h1']) ?></h1>
        <p class="hero__subtitle"><?= htmlspecialcharsbx((string)$LANDING['subtitle']) ?></p>

        <div class="hero__ctas">
          <a href="#calculator" class="btn btn--primary btn--lg"><?= htmlspecialcharsbx((string)$LANDING['cta_primary']) ?></a>
          <button type="button" class="btn btn--outline btn--lg" data-open-lead="<?= htmlspecialcharsbx((string)$LANDING['lead_service']) ?>">
            Бесплатный аудит за 30 мин
          </button>
        </div>

        <div class="hero__proof">
          <?php foreach ($LANDING['proofs'] as $proof): ?>
            <div class="proof-pill">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
              <span><?= htmlspecialcharsbx((string)$proof) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="landing-summary-card">
        <span class="landing-summary-card__kicker"><?= htmlspecialcharsbx((string)$LANDING['card_kicker']) ?></span>
        <div class="landing-summary-card__price"><?= htmlspecialcharsbx((string)$LANDING['card_price']) ?></div>
        <ul>
          <?php foreach ($LANDING['card_points'] as $point): ?>
            <li><?= htmlspecialcharsbx((string)$point) ?></li>
          <?php endforeach; ?>
        </ul>
        <button type="button" class="btn btn--primary btn--full" data-open-lead="<?= htmlspecialcharsbx((string)$LANDING['lead_service']) ?>">
          Получить точный расчёт
        </button>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Какие проблемы решаем</span>
        <h2 class="section-title"><?= htmlspecialcharsbx((string)$LANDING['pains_title']) ?></h2>
      </div>
    </div>
    <div class="pain-grid">
      <?php foreach ($LANDING['pains'] as $pain): ?>
        <article class="pain-card">
          <span class="pain-card__bad">Проблема</span>
          <h3><?= htmlspecialcharsbx((string)$pain['problem']) ?></h3>
          <span class="pain-card__good">Как решаем</span>
          <p><?= htmlspecialcharsbx((string)$pain['solution']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($casesIblockId > 0): ?>
<section class="section section--muted" id="cases">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Практика внедрений</span>
        <h2 class="section-title">Релевантные кейсы по направлению</h2>
      </div>
      <a href="/#cases" class="btn btn--outline btn--sm">Все кейсы на главной</a>
    </div>
    <?php
    $GLOBALS['arrLandingCasesFilter'] = ['PROPERTY_CATEGORIES' => (string)$LANDING['case_category']];
    $APPLICATION->IncludeComponent('bitrix:news.list', 'cases_grid', [
        'IBLOCK_TYPE' => 'manasoft_content',
        'IBLOCK_ID' => $casesIblockId,
        'NEWS_COUNT' => '4',
        'SORT_BY1' => 'SORT',
        'SORT_ORDER1' => 'ASC',
        'FILTER_NAME' => 'arrLandingCasesFilter',
        'PROPERTY_CODE' => ['BADGE', 'BADGE_COLOR', 'CATEGORIES', 'KPI1_VAL', 'KPI1_LABEL', 'KPI2_VAL', 'KPI2_LABEL', 'TASK', 'SOLUTION', 'RESULT', 'IS_SAMPLE'],
        'SET_TITLE' => 'N',
        'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
        'CACHE_TYPE' => 'A',
        'CACHE_TIME' => '3600',
        'SHOW_FILTERS' => 'N',
    ]);
    ?>
  </div>
</section>
<?php endif; ?>

<?php
$CALC_SOURCE = 'Калькулятор: ' . (string)$LANDING['breadcrumb'];
include $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/partials/calculator.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Частые вопросы</span>
        <h2 class="section-title">Ответы перед стартом работ</h2>
      </div>
    </div>
    <div class="faq-list">
      <?php foreach ($LANDING['faq'] as $idx => $faq): ?>
        <div class="faq-item<?= $idx === 0 ? ' is-open' : '' ?>">
          <button type="button" class="faq-item__btn">
            <span><?= htmlspecialcharsbx((string)$faq['q']) ?></span>
            <span>+</span>
          </button>
          <div class="faq-item__answer"><?= htmlspecialcharsbx((string)$faq['a']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$INLINE_SOURCE = 'Посадочная: ' . (string)$LANDING['breadcrumb'];
include $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/partials/contacts_block.php';
