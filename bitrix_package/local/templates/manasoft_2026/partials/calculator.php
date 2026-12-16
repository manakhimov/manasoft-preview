<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$calcSource = isset($CALC_SOURCE) ? (string)$CALC_SOURCE : 'Калькулятор стоимости';
?>
<section class="section section--dark" id="calculator">
  <div class="container">
    <div class="calc-layout">
      <div class="calc-intro">
        <span class="section-kicker section-kicker--light">Экспресс-оценка бюджета</span>
        <h2 class="section-title section-title--light">Узнайте бюджет и срок запуска за 4 шага</h2>
        <p class="section-desc section-desc--light">
          Ответьте на 3 коротких вопроса — система сразу покажет вилку стоимости и сроков, а детальная смета уйдёт напрямую инженеру в Битрикс24 (без капчи и обязательного Email).
        </p>
        <div class="calc-guarantees">
          <div class="calc-guarantee">
            <strong>0% навязчивости</strong>
            <span>Отправим расчёт в Telegram или WhatsApp, если не хотите звонка</span>
          </div>
          <div class="calc-guarantee">
            <strong>Ответ за 15 минут</strong>
            <span>Заявка сразу попадает профильному 1С-архитектору с полным контекстом</span>
          </div>
        </div>
      </div>

      <div class="calc-card" id="calcWidget">
        <div class="calc-card__progress">
          <div class="calc-steps-indicator" id="calcStepsIndicator">
            <span class="is-active" data-step-dot="1">1. Задача</span>
            <span data-step-dot="2">2. Масштаб</span>
            <span data-step-dot="3">3. Статус</span>
            <span data-step-dot="4">4. Расчёт</span>
          </div>
          <div class="calc-progress-bar">
            <div class="calc-progress-bar__fill" id="calcProgressFill" style="width: 25%"></div>
          </div>
        </div>

        <div class="calc-step is-active" data-step="1">
          <h3 class="calc-step__title">Что нужно автоматизировать в первую очередь?</h3>
          <div class="calc-options">
            <button type="button" class="calc-option is-selected" data-field="direction" data-value="1c" data-label="Внедрение / доработка 1С">
              <strong>1С:Предприятие</strong>
              <span>Внедрение, доработка, перенос баз, сопровождение</span>
            </button>
            <button type="button" class="calc-option" data-field="direction" data-value="tsd" data-label="Автоматизация склада и ТСД">
              <strong>Склад, ТСД и маркировка</strong>
              <span>Клеверенс, DataMobile, адресное хранение, Честный ЗНАК</span>
            </button>
            <button type="button" class="calc-option" data-field="direction" data-value="b24" data-label="Битрикс24 CRM + обмен с 1С">
              <strong>Битрикс24 CRM и интеграции</strong>
              <span>Воронки продаж, телефония, обмен с 1С и сайтом</span>
            </button>
            <button type="button" class="calc-option" data-field="direction" data-value="kkt" data-label="Торговое оборудование и кассы">
              <strong>Оборудование и 54-ФЗ</strong>
              <span>Онлайн-кассы, сканеры, ТСД, регистрация в ФНС</span>
            </button>
          </div>
          <div class="calc-nav">
            <span></span>
            <button type="button" class="btn btn--primary" data-calc-next="2">Далее →</button>
          </div>
        </div>

        <div class="calc-step" data-step="2">
          <h3 class="calc-step__title">Сколько сотрудников будет работать в системе?</h3>
          <div class="calc-options">
            <button type="button" class="calc-option is-selected" data-field="scale" data-value="s" data-label="до 5 пользователей">
              <strong>До 5 человек</strong>
              <span>Малый бизнес, 1 офис или 1 торговая точка</span>
            </button>
            <button type="button" class="calc-option" data-field="scale" data-value="m" data-label="6–20 пользователей">
              <strong>6–20 человек</strong>
              <span>Растущая компания, 1–2 склада или отдела продаж</span>
            </button>
            <button type="button" class="calc-option" data-field="scale" data-value="l" data-label="21–50 пользователей">
              <strong>21–50 человек</strong>
              <span>Средний бизнес, несколько подразделений и интеграций</span>
            </button>
            <button type="button" class="calc-option" data-field="scale" data-value="xl" data-label="50+ пользователей и филиалы">
              <strong>50+ человек и филиалы</strong>
              <span>Распределённая сеть, высокие нагрузки, ERP / SLA</span>
            </button>
          </div>
          <div class="calc-nav">
            <button type="button" class="btn btn--ghost-light" data-calc-prev="1">← Назад</button>
            <button type="button" class="btn btn--primary" data-calc-next="3">Далее →</button>
          </div>
        </div>

        <div class="calc-step" data-step="3">
          <h3 class="calc-step__title">Какая ситуация на проекте сейчас?</h3>
          <div class="calc-options calc-options--3">
            <button type="button" class="calc-option is-selected" data-field="stage" data-value="new" data-label="Запуск с нуля">
              <strong>Запуск с нуля</strong>
              <span>Нужно подобрать конфигурацию, лицензии и настроить процессы</span>
            </button>
            <button type="button" class="calc-option" data-field="stage" data-value="upgrade" data-label="Доработка и интеграция">
              <strong>Есть база, нужна доработка</strong>
              <span>1С или CRM уже работают, требуется обмен, отчёты или апгрейд</span>
            </button>
            <button type="button" class="calc-option" data-field="stage" data-value="sla" data-label="Срочная помощь / SLA">
              <strong>Нужен подрядчик на поддержку</strong>
              <span>Текущий специалист не справляется, нужны стабильность и SLA</span>
            </button>
          </div>
          <div class="calc-nav">
            <button type="button" class="btn btn--ghost-light" data-calc-prev="2">← Назад</button>
            <button type="button" class="btn btn--primary" data-calc-next="4">Показать расчёт →</button>
          </div>
        </div>

        <div class="calc-step" data-step="4">
          <div class="calc-estimate-box">
            <div class="calc-estimate-box__row">
              <div>
                <span class="calc-estimate-label">Ориентировочный бюджет:</span>
                <strong class="calc-estimate-value" id="calcPriceResult">от 33 000 до 63 000 ₽</strong>
              </div>
              <div>
                <span class="calc-estimate-label">Срок запуска:</span>
                <strong class="calc-estimate-value" id="calcTimeResult">5–10 рабочих дней</strong>
              </div>
            </div>
            <p class="calc-estimate-summary" id="calcSummaryText">1С:Предприятие • до 5 пользователей • Запуск с нуля</p>
          </div>

          <form class="calc-form" id="calcLeadForm" data-lead-form data-source="<?= htmlspecialcharsbx($calcSource) ?>">
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div class="form-row">
              <div class="form-field">
                <label for="calcName">Ваше имя</label>
                <input type="text" id="calcName" name="name" placeholder="Например, Алексей">
              </div>
              <div class="form-field">
                <label for="calcPhone">Телефон *</label>
                <input type="tel" id="calcPhone" name="phone" placeholder="+7 (999) 123-45-67" required>
              </div>
            </div>
            <div class="channel-picker">
              <span class="channel-picker__label">Куда отправить подробную смету?</span>
              <div class="channel-picker__options">
                <label class="channel-chip"><input type="radio" name="channel" value="Telegram" checked><span>Telegram</span></label>
                <label class="channel-chip"><input type="radio" name="channel" value="WhatsApp"><span>WhatsApp</span></label>
                <label class="channel-chip"><input type="radio" name="channel" value="Звонок"><span>Звонок</span></label>
              </div>
            </div>
            <label class="consent-check consent-check--dark">
              <input type="checkbox" name="consent" checked required>
              <span>Согласен с обработкой персональных данных</span>
            </label>
            <div class="calc-nav">
              <button type="button" class="btn btn--ghost-light" data-calc-prev="3">← Изменить</button>
              <button type="submit" class="btn btn--primary btn--lg">Получить смету в Б24</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
