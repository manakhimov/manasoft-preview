<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
/** @var array $arParams */
if (empty($arResult['ITEMS'])) {
    return;
}

$showFilters = !isset($arParams['SHOW_FILTERS']) || $arParams['SHOW_FILTERS'] !== 'N';
?>
<?php if ($showFilters): ?>
  <div class="section-head">
    <div>
      <span class="section-kicker">Практика внедрений</span>
      <h2 class="section-title">Кейсы в формате «Задача → Решение → Результат»</h2>
    </div>
    <div class="case-filters" role="tablist" aria-label="Фильтр кейсов">
      <button type="button" class="filter-btn is-active" data-case-filter="all">Все проекты</button>
      <button type="button" class="filter-btn" data-case-filter="1c">1С</button>
      <button type="button" class="filter-btn" data-case-filter="tsd">Склад и ТСД</button>
      <button type="button" class="filter-btn" data-case-filter="b24">Битрикс24</button>
    </div>
  </div>
<?php endif; ?>

<div class="cases-grid" id="casesGrid">
  <?php foreach ($arResult['ITEMS'] as $item): ?>
    <?php
    $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
    $this->AddDeleteAction($item['ID'], $item['DELETE_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'));
    $props = $item['PROPERTIES'];
    $cats = $props['CATEGORIES']['VALUE'] ?? [];
    if (!is_array($cats)) {
        $cats = $cats !== '' ? [$cats] : [];
    }
    $badge = (string)($props['BADGE']['VALUE'] ?? 'Кейс');
    $badgeColor = (string)($props['BADGE_COLOR']['VALUE'] ?? 'default');
    $badgeClass = 'case-badge';
    if ($badgeColor === 'blue') {
        $badgeClass .= ' case-badge--blue';
    } elseif ($badgeColor === 'amber') {
        $badgeClass .= ' case-badge--amber';
    }
    $isSample = ((string)($props['IS_SAMPLE']['VALUE'] ?? 'N')) === 'Y';
    $task = (string)($props['TASK']['VALUE'] ?? '');
    $solution = (string)($props['SOLUTION']['VALUE'] ?? '');
    $result = (string)($props['RESULT']['VALUE'] ?? '');
    ?>
    <article class="case-card" id="<?= $this->GetEditAreaId($item['ID']) ?>" data-category="<?= htmlspecialcharsbx(implode(' ', $cats)) ?>">
      <div class="case-card__meta">
        <span class="<?= $badgeClass ?>"><?= htmlspecialcharsbx($badge) ?></span>
        <?php if ($isSample): ?>
          <span class="case-sample-tag">Типовой кейс</span>
        <?php endif; ?>
      </div>
      <h3 class="case-card__title"><?= htmlspecialcharsbx((string)$item['NAME']) ?></h3>
      <div class="case-card__kpi">
        <div>
          <strong><?= htmlspecialcharsbx((string)($props['KPI1_VAL']['VALUE'] ?? '')) ?></strong>
          <span><?= htmlspecialcharsbx((string)($props['KPI1_LABEL']['VALUE'] ?? '')) ?></span>
        </div>
        <div>
          <strong><?= htmlspecialcharsbx((string)($props['KPI2_VAL']['VALUE'] ?? '')) ?></strong>
          <span><?= htmlspecialcharsbx((string)($props['KPI2_LABEL']['VALUE'] ?? '')) ?></span>
        </div>
      </div>
      <p class="case-card__desc">
        <strong>Задача:</strong> <?= htmlspecialcharsbx(mb_substr($task, 0, 120)) ?><?= mb_strlen($task) > 120 ? '…' : '' ?>
      </p>
      <button
        type="button"
        class="case-card__link"
        data-case-modal
        data-badge="<?= htmlspecialcharsbx($badge) ?>"
        data-title="<?= htmlspecialcharsbx((string)$item['NAME']) ?>"
        data-task="<?= htmlspecialcharsbx($task) ?>"
        data-solution="<?= htmlspecialcharsbx($solution) ?>"
        data-result="<?= htmlspecialcharsbx($result) ?>"
      >
        Смотреть разбор кейса →
      </button>
    </article>
  <?php endforeach; ?>
</div>
