<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$inlineSource = isset($INLINE_SOURCE) ? (string)$INLINE_SOURCE : 'Форма в контактах';
?>
<section class="section section--muted" id="contacts">
  <div class="container">
    <div class="workflow-strip">
      <div class="wf-item"><span>01</span><strong>Аудит задачи</strong><p>Разбираем процессы за 30 минут без «воды»</p></div>
      <div class="wf-item"><span>02</span><strong>Смета и договор</strong><p>Фиксируем бюджет, сроки и SLA</p></div>
      <div class="wf-item"><span>03</span><strong>Внедрение</strong><p>Настраиваем, интегрируем и обучаем персонал</p></div>
      <div class="wf-item"><span>04</span><strong>Поддержка</strong><p>Сопровождаем и развиваем систему дальше</p></div>
    </div>

    <div class="contacts-grid">
      <div class="inline-lead-card">
        <span class="section-kicker">Быстрая консультация</span>
        <h2 class="inline-lead-card__title">Оставьте телефон — предложим решение вашей задачи сегодня</h2>
        <p class="inline-lead-card__sub">Без спама и навязчивых обзвонов. Ответит инженер по внедрению 1С и Битрикс24.</p>

        <form class="inline-form" id="inlineLeadForm" data-lead-form data-source="<?= htmlspecialcharsbx($inlineSource) ?>">
          <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div class="form-row">
            <div class="form-field">
              <label for="inlineName">Ваше имя</label>
              <input type="text" id="inlineName" name="name" placeholder="Иван Петров">
            </div>
            <div class="form-field">
              <label for="inlinePhone">Телефон *</label>
              <input type="tel" id="inlinePhone" name="phone" placeholder="+7 (999) 123-45-67" required>
            </div>
          </div>
          <div class="form-field">
            <label for="inlineTask">Коротко о задаче (необязательно)</label>
            <input type="text" id="inlineTask" name="comment" placeholder="Например: нужен обмен 1С:УТ с Битрикс24 или настройка ТСД">
          </div>
          <div class="channel-picker channel-picker--light">
            <span class="channel-picker__label">Удобный способ связи:</span>
            <div class="channel-picker__options">
              <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Звонок" checked><span>Звонок</span></label>
              <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Telegram"><span>Telegram</span></label>
              <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="WhatsApp"><span>WhatsApp</span></label>
            </div>
          </div>
          <label class="consent-check">
            <input type="checkbox" name="consent" checked required>
            <span>Согласен с политикой обработки персональных данных</span>
          </label>
          <button type="submit" class="btn btn--primary btn--lg btn--full">Отправить заявку в Битрикс24</button>
        </form>
      </div>

      <div class="offices-card">
        <?php
        $APPLICATION->IncludeComponent('bitrix:main.include', '', [
            'AREA_FILE_SHOW' => 'file',
            'PATH' => '/local/include/offices.php',
            'EDIT_TEMPLATE' => '',
        ]);
        ?>
      </div>
    </div>
  </div>
</section>
