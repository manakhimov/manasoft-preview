<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
if (empty($arResult['ITEMS'])) {
    return;
}
?>
<div class="pricing-grid">
  <?php foreach ($arResult['ITEMS'] as $item): ?>
    <?php
    $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
    $this->AddDeleteAction($item['ID'], $item['DELETE_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'));
    $props = $item['PROPERTIES'];
    $isHighlight = ((string)($props['IS_HIGHLIGHT']['VALUE'] ?? 'N')) === 'Y';
    $features = $props['FEATURES']['VALUE'] ?? [];
    if (!is_array($features)) {
        $features = $features !== '' ? [$features] : [];
    }
    $ctaText = (string)($props['CTA_TEXT']['VALUE'] ?? 'Выбрать тариф');
    ?>
    <div class="price-card<?= $isHighlight ? ' price-card--highlight' : '' ?>" id="<?= $this->GetEditAreaId($item['ID']) ?>">
      <?php if (!empty($props['BADGE']['VALUE'])): ?>
        <div class="price-card__badge"><?= htmlspecialcharsbx((string)$props['BADGE']['VALUE']) ?></div>
      <?php endif; ?>
      <span class="price-card__type"><?= htmlspecialcharsbx((string)($props['TYPE_LABEL']['VALUE'] ?? '')) ?></span>
      <h3 class="price-card__title"><?= htmlspecialcharsbx((string)$item['NAME']) ?></h3>
      <div class="price-card__price">
        <?= htmlspecialcharsbx((string)($props['PRICE_VALUE']['VALUE'] ?? '')) ?>
        <span><?= htmlspecialcharsbx((string)($props['PRICE_UNIT']['VALUE'] ?? '')) ?></span>
      </div>
      <p class="price-card__desc"><?= htmlspecialcharsbx((string)($props['DESCRIPTION']['VALUE'] ?? '')) ?></p>
      <?php if (!empty($features)): ?>
        <ul class="price-card__list">
          <?php foreach ($features as $feat): ?>
            <li><?= htmlspecialcharsbx((string)$feat) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <button
        type="button"
        class="btn <?= $isHighlight ? 'btn--primary' : 'btn--outline' ?> btn--full"
        data-open-lead="Тариф: <?= htmlspecialcharsbx((string)$item['NAME']) ?>"
      >
        <?= htmlspecialcharsbx($ctaText) ?>
      </button>
    </div>
  <?php endforeach; ?>
</div>
