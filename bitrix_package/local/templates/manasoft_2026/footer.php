<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>
  </main>

  <footer class="footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <a href="/" class="brand">
          <svg class="brand__mark" width="34" height="34" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="38" height="38" rx="10" fill="#1E293B"/>
            <path d="M9.5 26V12H13.5L19 20.5L24.5 12H28.5V26H24.8V18.2L20.1 25.3H17.9L13.2 18.2V26H9.5Z" fill="#FFFFFF"/>
            <circle cx="29.5" cy="9.5" r="3" fill="#F59E0B"/>
          </svg>
          <span class="brand__text">
            <span class="brand__name brand__name--light">МАНАСОФТ</span>
            <span class="brand__sub">Официальный 1С:Франчайзи</span>
          </span>
        </a>
        <p class="footer__copy">Комплексная автоматизация бизнеса в Санкт-Петербурге, Пскове и по всей России. ИП Манахимов А.М.</p>
      </div>

      <div class="footer__col">
        <h4>Направления</h4>
        <a href="/uslugi/1c/">Внедрение и доработка 1С</a>
        <a href="/uslugi/sklad-tsd/">Склад и ТСД (Клеверенс)</a>
        <a href="/uslugi/bitrix24/">Битрикс24 CRM + 1С</a>
        <a href="/uslugi/oborudovanie/">Кассы 54-ФЗ и маркировка</a>
      </div>

      <div class="footer__col">
        <h4>Клиентам</h4>
        <a href="/uslugi/">Все услуги</a>
        <a href="#calculator">Калькулятор стоимости</a>
        <a href="/#cases">Кейсы и результаты</a>
        <a href="/#pricing">Тарифы и SLA</a>
      </div>

      <div class="footer__col">
        <h4>Связаться</h4>
        <a href="tel:+79215666871">+7 (921) 566-68-71</a>
        <?php
        $APPLICATION->IncludeComponent('bitrix:main.include', '', [
            'AREA_FILE_SHOW' => 'file',
            'PATH' => '/local/include/email.php',
            'EDIT_TEMPLATE' => '',
        ]);
        ?>
        <a href="https://t.me/+79215666871" target="_blank" rel="noopener noreferrer">Написать в Telegram</a>
        <a href="https://wa.me/79215666871" target="_blank" rel="noopener noreferrer">Написать в WhatsApp</a>
      </div>
    </div>
    <div class="container footer__bottom">
      <span>© <?= date('Y') ?> Манасофт. ИП Манахимов А.М.</span>
      <span>1С-Битрикс Стандарт • Прямая интеграция с Битрикс24</span>
    </div>
  </footer>

  <!-- Мобильная панель быстрых действий -->
  <div class="mobile-sticky-bar" aria-label="Быстрые действия">
    <a href="tel:+79215666871" class="mobile-sticky-bar__btn">Позвонить</a>
    <a href="https://t.me/+79215666871" target="_blank" rel="noopener noreferrer" class="mobile-sticky-bar__btn mobile-sticky-bar__btn--tg">Telegram</a>
    <button type="button" class="mobile-sticky-bar__btn mobile-sticky-bar__btn--cta" data-open-lead="Заявка с мобильной панели">Расчёт</button>
  </div>

  <!-- Модальное окно быстрой заявки -->
  <div class="modal" id="leadModal" role="dialog" aria-modal="true" aria-labelledby="leadModalTitle" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__dialog">
      <button type="button" class="modal__close" data-close-modal aria-label="Закрыть окно">×</button>
      <span class="section-kicker" id="leadModalSource">Заявка на консультацию</span>
      <h3 class="modal__title" id="leadModalTitle">Рассчитать стоимость и сроки</h3>
      <p class="modal__sub">Без капчи и лишних полей. Заявка сразу передаётся в Битрикс24 вместе с UTM-меткой обращения.</p>

      <form id="modalLeadForm" data-lead-form data-source="Модальное окно">
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="service" id="leadModalServiceInput" value="Общая консультация">
        <div class="form-field">
          <label for="modalName">Ваше имя</label>
          <input type="text" id="modalName" name="name" placeholder="Как к вам обращаться">
        </div>
        <div class="form-field">
          <label for="modalPhone">Телефон *</label>
          <input type="tel" id="modalPhone" name="phone" placeholder="+7 (999) 123-45-67" required>
        </div>
        <div class="form-field">
          <label for="modalComment">Комментарий (необязательно)</label>
          <input type="text" id="modalComment" name="comment" placeholder="Какая конфигурация 1С или задача?">
        </div>
        <div class="channel-picker channel-picker--light">
          <span class="channel-picker__label">Как удобнее ответить?</span>
          <div class="channel-picker__options">
            <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Telegram" checked><span>Telegram</span></label>
            <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="WhatsApp"><span>WhatsApp</span></label>
            <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Звонок"><span>Звонок</span></label>
          </div>
        </div>
        <label class="consent-check">
          <input type="checkbox" name="consent" checked required>
          <span>Согласен с обработкой персональных данных</span>
        </label>
        <button type="submit" class="btn btn--primary btn--lg btn--full">Отправить заявку</button>
      </form>
    </div>
  </div>

  <!-- Модальное окно кейса -->
  <div class="modal" id="caseModal" role="dialog" aria-modal="true" aria-labelledby="caseModalTitle" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__dialog modal__dialog--wide">
      <button type="button" class="modal__close" data-close-modal aria-label="Закрыть окно">×</button>
      <span class="section-kicker" id="caseModalBadge">Кейс</span>
      <h3 class="modal__title" id="caseModalTitle">Детали проекта</h3>
      <div class="case-modal-body" id="caseModalBody"></div>
      <div class="case-modal-actions">
        <button type="button" class="btn btn--primary" id="caseModalCta">Хочу похожий результат</button>
        <button type="button" class="btn btn--outline" data-close-modal>Закрыть</button>
      </div>
    </div>
  </div>

  <!-- Уведомление об отправке -->
  <div class="toast" id="successToast" role="status" aria-live="polite" hidden>
    <div class="toast__content">
      <strong id="toastTitle">Заявка принята</strong>
      <p id="toastDesc">Мы свяжемся в выбранном канале в ближайшее время.</p>
    </div>
    <button type="button" class="toast__close" id="closeToastBtn" aria-label="Закрыть уведомление">×</button>
  </div>
</body>
</html>
