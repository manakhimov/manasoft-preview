<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arResult */
if (empty($arResult['ITEMS'])) {
    return;
}

$primaryItems = [];
$secondaryItems = [];
foreach ($arResult['ITEMS'] as $item) {
    $isSecondary = (string)($item['PROPERTIES']['IS_SECONDARY']['VALUE'] ?? 'N');
    if ($isSecondary === 'Y') {
        $secondaryItems[] = $item;
    } else {
        $primaryItems[] = $item;
    }
}

$renderIcon = static function (string $type): string {
    switch ($type) {
        case 'tsd':
            return '<div class="service-icon service-icon--emerald"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10M7 8h4M7 16h6"/></svg></div>';
        case 'b24':
            return '<div class="service-icon service-icon--blue"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>';
        case 'kkt':
            return '<div class="service-icon service-icon--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h3M14 15h2"/></svg></div>';
        default:
            return '<div class="service-icon service-icon--amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M7 20h10M12 18v2M7 9h4M7 13h10"/></svg></div>';
    }
};
?>
<div class="bento-grid">
  <?php foreach ($primaryItems as $item): ?>
    <?php
    $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
    $this->AddDeleteAction($item['ID'], $item['DELETE_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'));
    $props = $item['PROPERTIES'];
    $isFeatured = ((string)($props['IS_FEATURED']['VALUE'] ?? 'N')) === 'Y';
    $tagColor = (string)($props['TAG_COLOR']['VALUE'] ?? 'default');
    $tagClass = 'service-tag';
    if ($tagColor === 'emerald') {
        $tagClass .= ' service-tag--emerald';
    } elseif ($tagColor === 'blue') {
        $tagClass .= ' service-tag--blue';
    }
    $bullets = $props['BULLETS']['VALUE'] ?? [];
    if (!is_array($bullets)) {
        $bullets = $bullets !== '' ? [$bullets] : [];
    }
    $landingUrl = trim((string)($props['LANDING_URL']['VALUE'] ?? ''));
    $ctaText = trim((string)($props['CTA_TEXT']['VALUE'] ?? 'Обсудить задачу'));
    ?>
    <article class="service-card<?= $isFeatured ? ' service-card--featured' : '' ?>" id="<?= $this->GetEditAreaId($item['ID']) ?>">
      <div class="service-card__top">
        <?= $renderIcon((string)($props['ICON_TYPE']['VALUE'] ?? '1c')) ?>
        <?php if (!empty($props['TAG']['VALUE'])): ?>
          <span class="<?= $tagClass ?>"><?= htmlspecialcharsbx((string)$props['TAG']['VALUE']) ?></span>
        <?php endif; ?>
      </div>
      <h3 class="service-card__title"><?= htmlspecialcharsbx((string)$item['NAME']) ?></h3>
      <?php if (!empty($props['DESCRIPTION']['VALUE'])): ?>
        <p class="service-card__text"><?= htmlspecialcharsbx((string)$props['DESCRIPTION']['VALUE']) ?></p>
      <?php endif; ?>
      <?php if (!empty($bullets)): ?>
        <ul class="service-list">
          <?php foreach ($bullets as $b): ?>
            <li><?= htmlspecialcharsbx((string)$b) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <div class="service-card__footer">
        <div>
          <span class="service-price-label"><?= htmlspecialcharsbx((string)($props['PRICE_LABEL']['VALUE'] ?? 'Стоимость')) ?></span>
          <strong class="service-price"><?= htmlspecialcharsbx((string)($props['PRICE_VALUE']['VALUE'] ?? 'по запросу')) ?></strong>
        </div>
        <div class="service-card__actions">
          <?php if ($landingUrl !== ''): ?>
            <a href="<?= htmlspecialcharsbx($landingUrl) ?>" class="btn btn--outline btn--sm">Подробнее</a>
          <?php endif; ?>
          <button type="button" class="btn btn--primary btn--sm" data-open-lead="<?= htmlspecialcharsbx((string)$item['NAME']) ?>">
            <?= htmlspecialcharsbx($ctaText) ?>
          </button>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<?php if (!empty($secondaryItems)): ?>
  <div class="secondary-services">
    <?php foreach ($secondaryItems as $item): ?>
      <?php
      $this->AddEditAction($item['ID'], $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
      $this->AddDeleteAction($item['ID'], $item['DELETE_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_DELETE'));
      $props = $item['PROPERTIES'];
      ?>
      <div class="secondary-card" id="<?= $this->GetEditAreaId($item['ID']) ?>">
        <div class="secondary-card__info">
          <span class="secondary-card__kicker"><?= htmlspecialcharsbx((string)($props['TAG']['VALUE'] ?? 'Услуга')) ?></span>
          <h3><?= htmlspecialcharsbx((string)$item['NAME']) ?></h3>
          <p><?= htmlspecialcharsbx((string)($props['DESCRIPTION']['VALUE'] ?? '')) ?></p>
        </div>
        <button type="button" class="btn btn--outline btn--sm" data-open-lead="<?= htmlspecialcharsbx((string)$item['NAME']) ?>">
          <?= htmlspecialcharsbx((string)($props['CTA_TEXT']['VALUE'] ?? 'Запросить счёт')) ?>
        </button>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
