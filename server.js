const http = require('http');
const fs = require('fs');
const path = require('path');

const PORT = Number(process.env.PORT || 3080);
const ROOT_DIR = __dirname;

const MIME_TYPES = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'application/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.webp': 'image/webp',
  '.ico': 'image/x-icon',
};

const CASES = [
  {
    id: 0,
    cat: 'tsd',
    badge: 'Склад + 1С:УТ 11',
    badgeClass: 'case-badge',
    title: 'Оптовый дистрибьютор запчастей (СПб, 18 000 SKU)',
    k1v: '−68%',
    k1l: 'ошибок при сборке',
    k2v: '2,4×',
    k2l: 'быстрее приёмка',
    desc: '<strong>Задача:</strong> ручная сборка по бумажным накладным и расхождения остатков. <strong>Решение:</strong> адресный склад в 1С:УТ + ТСД на Клеверенс.',
  },
  {
    id: 1,
    cat: 'b24',
    badge: 'Битрикс24 + 1С:УНФ',
    badgeClass: 'case-badge case-badge--blue',
    title: 'Производственно-торговая компания (B2B-продажи)',
    k1v: '+34%',
    k1l: 'конверсия в оплату',
    k2v: '4 мин',
    k2l: 'выставление счёта',
    desc: '<strong>Задача:</strong> заявки из рекламы терялись в почте, счета делали вручную. <strong>Решение:</strong> сквозная воронка Б24 + обмен заказами с 1С.',
  },
  {
    id: 2,
    cat: '1c',
    badge: '1С:Розница + 54-ФЗ',
    badgeClass: 'case-badge case-badge--amber',
    title: 'Сеть розничных магазинов в СПб и Пскове (7 точек)',
    k1v: '100%',
    k1l: 'чеков по Честному ЗНАКу',
    k2v: '12 дней',
    k2l: 'перевод всех точек',
    desc: '<strong>Задача:</strong> устаревшие кассы и сбои маркировки. <strong>Решение:</strong> обновление до ФФД 1.2, настройка РМК и единая база 1С.',
  },
  {
    id: 3,
    cat: 'b24',
    badge: 'Битрикс24 + Склад',
    badgeClass: 'case-badge',
    title: 'Интернет-магазин с собственной доставкой',
    k1v: '−40%',
    k1l: 'ручного труда менеджеров',
    k2v: '15 мин',
    k2l: 'реакция по SLA',
    desc: '<strong>Задача:</strong> сайт не знал реальных остатков на складе. <strong>Решение:</strong> онлайн-резервирование в 1С + статусы доставки в Б24.',
  },
];

const LANDINGS = {
  '/uslugi/1c/': {
    nav: '/uslugi/1c/',
    calcDirection: '1c',
    utmCampaign: '1c_vnedrenie',
    title: 'Внедрение, доработка и сопровождение 1С по договору SLA | Манасофт',
    breadcrumb: 'Внедрение и сопровождение 1С',
    eyebrow: 'Яндекс Директ • Официальный 1С:Франчайзи',
    h1: 'Внедрение, доработка и сопровождение 1С без срывов обновлений',
    subtitle: 'Настраиваем УТ 11, УНФ, БП 3.0, ЗУП, Розницу и ERP под реальные бизнес-процессы. Переносим остатки, чиним тормозящие базы и берём на регулярную поддержку по договору SLA.',
    ctaPrimary: 'Рассчитать бюджет 1С',
    leadService: 'Посадочная: Внедрение и доработка 1С',
    proofs: ['Единая ставка 3 500 ₽/час', 'Реакция по SLA от 15 минут', 'Доработки через расширения (.cfe)'],
    cardKicker: 'Стоимость и формат работ',
    cardPrice: '3 500 ₽/час • SLA от 19 900 ₽/мес',
    cardPoints: [
      'Экспресс-аудит базы и план исправления ошибок за 1–2 дня',
      'Доработка печатных форм, отчётов и прав доступа через расширения',
      'Двусторонние обмены с сайтом, банками, ЭДО и маркетплейсами',
      'Прозрачный отчёт по каждой задаче в минутах без скрытых надбавок',
    ],
    painsTitle: 'Что мы исправляем в 1С чаще всего',
    pains: [
      {
        problem: 'Базу «перепилили» в коде — каждое обновление встаёт с ошибками',
        solution: 'Переносим изменения в типовые расширения (.cfe), выравниваем конфигурацию и настраиваем безопасное автообновление.',
      },
      {
        problem: 'Управленческие остатки не бьются с бухгалтерией и сайтом',
        solution: 'Настраиваем единую архитектуру обменов (БП ↔ УТ/УНФ ↔ сайт/маркетплейсы) и закрываем пересортицу.',
      },
      {
        problem: 'Прошлый подрядчик пропадает на 2–3 дня при сбое',
        solution: 'Фиксируем время реакции и восстановления в договоре SLA, ведём задачи в прозрачной системе с контролем сроков.',
      },
    ],
    caseCat: '1c',
    faq: [
      {
        q: 'Работаете ли вы с нетиповыми и сильно изменёнными базами 1С?',
        a: 'Да. Перед стартом делаем технический аудит базы, оцениваем объем доработок и поэтапно переводим кастомный функционал на расширения без остановки работы пользователей.',
      },
      {
        q: 'Можно ли заказать сначала разовую задачу, а не абонентский договор?',
        a: 'Да, разовые доработки и консультации выполняются по фиксированной ставке 3 500 ₽/час с предварительной оценкой бюджета до начала работ.',
      },
      {
        q: 'Вы работаете только в Санкт-Петербурге и Пскове?',
        a: 'Офисы находятся в СПб и Пскове, но более половины проектов по 1С мы ведём удалённо по всей России по официальному договору и ЭДО.',
      },
    ],
  },
  '/uslugi/sklad-tsd/': {
    nav: '/uslugi/sklad-tsd/',
    calcDirection: 'tsd',
    utmCampaign: 'sklad_tsd_kleverens',
    title: 'Автоматизация склада на ТСД (Клеверенс, DataMobile) и маркировка | Манасофт',
    breadcrumb: 'Склад, ТСД и маркировка',
    eyebrow: 'Яндекс Директ • Клеверенс • DataMobile • Честный ЗНАК',
    h1: 'Автоматизация склада на ТСД и маркировка без пересортицы',
    subtitle: 'Подбираем терминалы сбора данных, внедряем Клеверенс или DataMobile в связке с 1С, запускаем адресное хранение и проверку кодов Честный ЗНАК прямо при приёмке и сборке.',
    ctaPrimary: 'Рассчитать запуск склада',
    leadService: 'Посадочная: Автоматизация склада и ТСД',
    proofs: ['Ускорение сборки заказов в 2–3 раза', 'Инвентаризация без остановки отгрузок', 'Полная готовность к Честному ЗНАКу'],
    cardKicker: 'Пакет запуска склада',
    cardPrice: 'от 35 000 ₽ под ключ',
    cardPoints: [
      'Подбор и поставка ТСД (АТОЛ, Urovo, Honeywell, Point Mobile)',
      'Установка и настройка ПО Клеверенс (Склад 15) или DataMobile + драйверы в 1С',
      'Настройка ордерного склада, штрихкодирования и ячеистого хранения',
      'Обучение кладовщиков и тестовый прогон реальной приёмки и отгрузки',
    ],
    painsTitle: 'Какие складские потери устраняем',
    pains: [
      {
        problem: 'Кладовщики собирают заказы по бумаге — частая пересортица и возвраты',
        solution: 'ТСД блокирует отгрузку «не того» товара звуковым сигналом и сверяет каждую позицию с заказом из 1С.',
      },
      {
        problem: 'Инвентаризация останавливает отгрузки на 2–3 дня',
        solution: 'Зональная инвентаризация на терминалах: склад сканирует ячейки параллельно без закрытия продаж.',
      },
      {
        problem: 'Ошибки и штрафы из-за перепутанных кодов маркировки Честный ЗНАК',
        solution: 'Валидация DataMatrix прямо на приёмке и отгрузке с автоматическим заполнением документов в 1С и ЭДО.',
      },
    ],
    caseCat: 'tsd',
    faq: [
      {
        q: 'Что выбрать: Клеверенс или DataMobile?',
        a: 'Зависит от вашей конфигурации 1С, числа ТСД и сценариев (ордерный склад, маркировка, Wi-Fi или офлайн). На аудите сравним стоимость лицензий и предложим оптимальный вариант без переплаты.',
      },
      {
        q: 'Сколько времени занимает запуск склада на ТСД?',
        a: 'Типовой запуск на 1–3 терминала занимает 5–10 рабочих дней, включая настройку обмена с 1С и обучение персонала.',
      },
      {
        q: 'Можно ли подключить ваши услуги, если ТСД уже куплены?',
        a: 'Да, проверим совместимость ваших моделей терминалов, подберём лицензии ПО и настроим интеграцию с вашей базой 1С.',
      },
    ],
  },
  '/uslugi/bitrix24/': {
    nav: '/uslugi/bitrix24/',
    calcDirection: 'b24',
    utmCampaign: 'bitrix24_crm',
    title: 'Внедрение Битрикс24 CRM и двусторонняя интеграция с 1С | Манасофт',
    breadcrumb: 'Битрикс24 CRM + 1С',
    eyebrow: 'Яндекс Директ • Внедрение CRM + обмен с 1С',
    h1: 'Внедрение Битрикс24 CRM с двусторонним обменом с 1С',
    subtitle: 'Настраиваем воронки продаж, подключаем сайт, Яндекс Директ, телефонию и Telegram/WhatsApp. Заявки попадают к менеджеру за 2 секунды, а счета и оплаты синхронизируются с 1С.',
    ctaPrimary: 'Рассчитать внедрение Б24',
    leadService: 'Посадочная: Битрикс24 CRM и 1С',
    proofs: ['Сквозная передача UTM из Директа', 'Обмен счетами и заказами с 1С', 'Облачный и коробочный Битрикс24'],
    cardKicker: 'Базовое внедрение под ключ',
    cardPrice: 'от 39 000 ₽ за запуск',
    cardPoints: [
      'Проектирование воронок продаж и роботов (автозадачи, напоминания, счета)',
      'Подключение всех каналов: формы сайта, телефония, Telegram, WhatsApp, почта',
      'Настройка двустороннего обмена контрагентами, товарами и заказами с 1С',
      'Дашборды для руководителя по конверсии менеджеров и окупаемости рекламы',
    ],
    painsTitle: 'Зачем связывать Битрикс24, сайт и 1С',
    pains: [
      {
        problem: 'Лиды с Яндекс Директа теряются, а вы не знаете, какая кампания окупилась',
        solution: 'Каждая заявка с сайта передаётся по REST API в Б24 с UTM-метками и ClientID Метрики — виден реальный ROI.',
      },
      {
        problem: 'Менеджеры по 20 минут вручную переносят заказы из CRM в 1С',
        solution: 'Настраиваем двустороннюю синхронизацию: сделка в Б24 автоматически создаёт заказ/счёт в 1С и возвращает статус оплаты.',
      },
      {
        problem: 'Внешние формы bitrix24site.ru периодически падают с 502',
        solution: 'Переводим приём лидов на быстрый серверный обработчик вашего сайта с резервным каналом в Telegram.',
      },
    ],
    caseCat: 'b24',
    faq: [
      {
        q: 'С какими версиями 1С вы настраиваете обмен Битрикс24?',
        a: 'С типовыми и доработанными конфигурациями: 1С:УНФ, 1С:Управление торговлей 11, 1С:Бухгалтерия 3.0, 1С:Комплексная автоматизация и 1С:ERP.',
      },
      {
        q: 'Вы работаете с коробочной версией Битрикс24 или только с облаком?',
        a: 'Поддерживаем оба варианта: настраиваем облачные порталы и администрируем/дорабатываем коробочный Битрикс24 (включая отладку веб-окружения и REST-интеграций).',
      },
      {
        q: 'Обучаете ли вы менеджеров работе в CRM?',
        a: 'Да, после настройки проводим живое обучение отдела продаж, записываем короткие видеоинструкции и остаёмся на поддержке.',
      },
    ],
  },
  '/uslugi/oborudovanie/': {
    nav: '/uslugi/oborudovanie/',
    calcDirection: 'kkt',
    utmCampaign: 'torgovoe_oborudovanie',
    title: 'Торговое оборудование, онлайн-кассы 54-ФЗ АТОЛ и ШТРИХ-М под ключ | Манасофт',
    breadcrumb: 'Торговое оборудование и 54-ФЗ',
    eyebrow: 'Яндекс Директ • Онлайн-кассы АТОЛ и ШТРИХ-М • ФФД 1.2',
    h1: 'Онлайн-кассы 54-ФЗ, сканеры и маркировка с подключением к 1С',
    subtitle: 'Поставляем надёжные ККТ АТОЛ и ШТРИХ-М, регистрируем в ФНС и ОФД, перепрошиваем под разрешительный режим Честного ЗНАКа и настраиваем рабочее место кассира в 1С.',
    ctaPrimary: 'Подобрать кассу и ККТ',
    leadService: 'Посадочная: Торговое оборудование и 54-ФЗ',
    proofs: ['Подключение кассы от 1 дня', 'Регистрация в ФНС и ОФД под ключ', 'Настройка ФФД 1.2 и 2D-сканеров'],
    cardKicker: 'Подключение и настройка',
    cardPrice: 'от 4 500 ₽ за рабочее место',
    cardPoints: [
      'Подбор кассы, ФН (15 или 36 мес), 2D-сканера, принтера чеков и этикеток',
      'Помощь с КЭП, регистрацией ККТ в налоговой и подключением к ОФД',
      'Настройка драйверов, ФФД 1.2, разрешительного режима и РМК в 1С',
      'Выезд инженера по СПб и Пскову или удалённый запуск по всей РФ',
    ],
    painsTitle: 'Избавляем от простоев на кассе и штрафов',
    pains: [
      {
        problem: 'Касса не пробивает маркированный товар или зависает при проверке кода',
        solution: 'Обновляем прошивку ККТ, настраиваем актуальный драйвер и локальный модуль проверки Честный ЗНАК в 1С.',
      },
      {
        problem: 'Заканчивается срок фискального накопителя (ФН) — касса заблокируется',
        solution: 'Оперативно меняем ФН, закрываем и перерегистрируем архив в ФНС без потери данных смены.',
      },
      {
        problem: 'Купили оборудование, но оно не «дружит» с вашей конфигурацией 1С',
        solution: 'Подбираем совместимые модели, ставим правильные драйверы и тестируем реальный чек перед запуском смены.',
      },
    ],
    caseCat: '1c',
    faq: [
      {
        q: 'Помогаете ли вы с регистрацией кассы в налоговой без похода в ФНС?',
        a: 'Да, регистрируем ККТ дистанционно через личный кабинет ФНС и ОФД по вашей электронной подписи (КЭП) за 1 рабочий день.',
      },
      {
        q: 'Какую кассу лучше выбрать для работы с 1С и маркировкой?',
        a: 'Для большинства магазинов и офисов лучше всего подходят фискальные регистраторы АТОЛ или ШТРИХ-М с поддержкой ФФД 1.2 — подберём модель под вашу нагрузку и количество чеков в день.',
      },
      {
        q: 'Можете настроить уже купленные сканеры, весы и принтеры этикеток?',
        a: 'Да, подключаем и настраиваем имеющееся оборудование к 1С:Розница, 1С:УТ и 1С:УНФ, включая шаблоны ценников и этикеток.',
      },
    ],
  },
};

function renderHeader(activeNav) {
  const navLinks = [
    ['/uslugi/1c/', '1С'],
    ['/uslugi/sklad-tsd/', 'Склад и ТСД'],
    ['/uslugi/bitrix24/', 'Битрикс24'],
    ['/uslugi/oborudovanie/', 'Оборудование'],
    ['/#calculator', 'Калькулятор'],
    ['/#cases', 'Кейсы'],
    ['#contacts', 'Контакты'],
  ]
    .map(([href, label]) => `<a href="${href}" class="nav__link${activeNav === href ? ' is-active' : ''}">${label}</a>`)
    .join('');

  return `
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
      <nav class="nav" aria-label="Основная навигация">${navLinks}</nav>
      <div class="header__actions">
        <div class="header__messengers">
          <a href="https://t.me/+79215666871" target="_blank" rel="noopener noreferrer" class="icon-btn icon-btn--tg" aria-label="Написать в Telegram" title="Telegram">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.94 3.45a1.2 1.2 0 0 0-1.26-.17L2.63 10.67a1.15 1.15 0 0 0 .08 2.16l4.47 1.49 1.72 5.45a1.05 1.05 0 0 0 1.77.41l2.58-2.55 4.42 3.27a1.25 1.25 0 0 0 1.97-.74l2.74-15.4a1.2 1.2 0 0 0-.44-1.31ZM9.74 14.37l-.38 3.63-1.15-3.65 9.88-6.4-8.35 6.42Z"/></svg>
          </a>
          <a href="https://wa.me/79215666871" target="_blank" rel="noopener noreferrer" class="icon-btn icon-btn--wa" aria-label="Написать в WhatsApp" title="WhatsApp">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.53 2 2.06 6.47 2.06 11.98c0 1.98.58 3.84 1.59 5.41L2.5 22l4.74-1.24a9.93 9.93 0 0 0 4.8 1.22c5.51 0 9.98-4.47 9.98-9.98S17.55 2 12.04 2Zm5.8 14.13c-.24.68-1.42 1.3-1.97 1.38-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.37-5.15-4.57-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.6-.38.8-.38h.58c.19 0 .44-.07.69.53.25.61.86 2.1.94 2.25.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.18.3.78 1.28 1.67 2.08 1.15 1.02 2.12 1.34 2.42 1.49.3.15.48.12.66-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.67-.15.27.1 1.72.81 2.02.96.3.15.5.22.57.35.08.13.08.74-.16 1.42Z"/></svg>
          </a>
        </div>
        <a href="tel:+79215666871" class="header__phone">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span>+7 (921) 566-68-71</span>
        </a>
        <button type="button" class="btn btn--primary btn--sm header__cta" data-open-lead="Расчёт проекта">Рассчитать проект</button>
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Открыть меню" aria-expanded="false" aria-controls="mobileDrawer"><span></span><span></span><span></span></button>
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
        <a href="#contacts" class="mobile-drawer__link">Офисы и контакты</a>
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
  </div>`;
}

function renderCalculator(sourceLabel) {
  return `
  <section class="section section--dark" id="calculator">
    <div class="container">
      <div class="calc-layout">
        <div class="calc-intro">
          <span class="section-kicker section-kicker--light">Экспресс-оценка бюджета</span>
          <h2 class="section-title section-title--light">Узнайте бюджет и срок запуска за 4 шага</h2>
          <p class="section-desc section-desc--light">Ответьте на 3 коротких вопроса — система сразу покажет вилку стоимости и сроков, а детальная смета уйдёт напрямую инженеру в Битрикс24 (без капчи и обязательного Email).</p>
          <div class="calc-guarantees">
            <div class="calc-guarantee"><strong>0% навязчивости</strong><span>Отправим расчёт в Telegram или WhatsApp, если не хотите звонка</span></div>
            <div class="calc-guarantee"><strong>Ответ за 15 минут</strong><span>Заявка сразу попадает профильному 1С-архитектору с полным контекстом</span></div>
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
            <div class="calc-progress-bar"><div class="calc-progress-bar__fill" id="calcProgressFill" style="width: 25%"></div></div>
          </div>
          <div class="calc-step is-active" data-step="1">
            <h3 class="calc-step__title">Что нужно автоматизировать в первую очередь?</h3>
            <div class="calc-options">
              <button type="button" class="calc-option is-selected" data-field="direction" data-value="1c" data-label="Внедрение / доработка 1С"><strong>1С:Предприятие</strong><span>Внедрение, доработка, перенос баз, сопровождение</span></button>
              <button type="button" class="calc-option" data-field="direction" data-value="tsd" data-label="Автоматизация склада и ТСД"><strong>Склад, ТСД и маркировка</strong><span>Клеверенс, DataMobile, адресное хранение, Честный ЗНАК</span></button>
              <button type="button" class="calc-option" data-field="direction" data-value="b24" data-label="Битрикс24 CRM + обмен с 1С"><strong>Битрикс24 CRM и интеграции</strong><span>Воронки продаж, телефония, обмен с 1С и сайтом</span></button>
              <button type="button" class="calc-option" data-field="direction" data-value="kkt" data-label="Торговое оборудование и кассы"><strong>Оборудование и 54-ФЗ</strong><span>Онлайн-кассы, сканеры, ТСД, регистрация в ФНС</span></button>
            </div>
            <div class="calc-nav"><span></span><button type="button" class="btn btn--primary" data-calc-next="2">Далее →</button></div>
          </div>
          <div class="calc-step" data-step="2">
            <h3 class="calc-step__title">Сколько сотрудников будет работать в системе?</h3>
            <div class="calc-options">
              <button type="button" class="calc-option is-selected" data-field="scale" data-value="s" data-label="до 5 пользователей"><strong>До 5 человек</strong><span>Малый бизнес, 1 офис или 1 торговая точка</span></button>
              <button type="button" class="calc-option" data-field="scale" data-value="m" data-label="6–20 пользователей"><strong>6–20 человек</strong><span>Растущая компания, 1–2 склада или отдела продаж</span></button>
              <button type="button" class="calc-option" data-field="scale" data-value="l" data-label="21–50 пользователей"><strong>21–50 человек</strong><span>Средний бизнес, несколько подразделений и интеграций</span></button>
              <button type="button" class="calc-option" data-field="scale" data-value="xl" data-label="50+ пользователей и филиалы"><strong>50+ человек и филиалы</strong><span>Распределённая сеть, высокие нагрузки, ERP / SLA</span></button>
            </div>
            <div class="calc-nav"><button type="button" class="btn btn--ghost-light" data-calc-prev="1">← Назад</button><button type="button" class="btn btn--primary" data-calc-next="3">Далее →</button></div>
          </div>
          <div class="calc-step" data-step="3">
            <h3 class="calc-step__title">Какая ситуация на проекте сейчас?</h3>
            <div class="calc-options calc-options--3">
              <button type="button" class="calc-option is-selected" data-field="stage" data-value="new" data-label="Запуск с нуля"><strong>Запуск с нуля</strong><span>Нужно подобрать конфигурацию, лицензии и настроить процессы</span></button>
              <button type="button" class="calc-option" data-field="stage" data-value="upgrade" data-label="Доработка и интеграция"><strong>Есть база, нужна доработка</strong><span>1С или CRM уже работают, требуется обмен, отчёты или апгрейд</span></button>
              <button type="button" class="calc-option" data-field="stage" data-value="sla" data-label="Срочная помощь / SLA"><strong>Нужен подрядчик на поддержку</strong><span>Текущий специалист не справляется, нужны стабильность и SLA</span></button>
            </div>
            <div class="calc-nav"><button type="button" class="btn btn--ghost-light" data-calc-prev="2">← Назад</button><button type="button" class="btn btn--primary" data-calc-next="4">Показать расчёт →</button></div>
          </div>
          <div class="calc-step" data-step="4">
            <div class="calc-estimate-box">
              <div class="calc-estimate-box__row">
                <div><span class="calc-estimate-label">Ориентировочный бюджет:</span><strong class="calc-estimate-value" id="calcPriceResult">от 45 000 до 85 000 ₽</strong></div>
                <div><span class="calc-estimate-label">Срок запуска:</span><strong class="calc-estimate-value" id="calcTimeResult">7–14 рабочих дней</strong></div>
              </div>
              <p class="calc-estimate-summary" id="calcSummaryText">1С:Предприятие • до 5 пользователей • Запуск с нуля</p>
            </div>
            <form class="calc-form" id="calcLeadForm" data-lead-form data-source="${sourceLabel}">
              <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
              <div class="form-row">
                <div class="form-field"><label for="calcName">Ваше имя</label><input type="text" id="calcName" name="name" placeholder="Например, Алексей"></div>
                <div class="form-field"><label for="calcPhone">Телефон *</label><input type="tel" id="calcPhone" name="phone" placeholder="+7 (999) 123-45-67" required></div>
              </div>
              <div class="channel-picker">
                <span class="channel-picker__label">Куда отправить подробную смету?</span>
                <div class="channel-picker__options">
                  <label class="channel-chip"><input type="radio" name="channel" value="Telegram" checked><span>Telegram</span></label>
                  <label class="channel-chip"><input type="radio" name="channel" value="WhatsApp"><span>WhatsApp</span></label>
                  <label class="channel-chip"><input type="radio" name="channel" value="Звонок"><span>Звонок</span></label>
                </div>
              </div>
              <label class="consent-check consent-check--dark"><input type="checkbox" name="consent" checked required><span>Согласен с обработкой персональных данных</span></label>
              <div class="calc-nav"><button type="button" class="btn btn--ghost-light" data-calc-prev="3">← Изменить</button><button type="submit" class="btn btn--primary btn--lg">Получить смету в Б24</button></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>`;
}

function renderContacts(sourceLabel) {
  return `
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
          <form class="inline-form" id="inlineLeadForm" data-lead-form data-source="${sourceLabel}">
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div class="form-row">
              <div class="form-field"><label for="inlineName">Ваше имя</label><input type="text" id="inlineName" name="name" placeholder="Иван Петров"></div>
              <div class="form-field"><label for="inlinePhone">Телефон *</label><input type="tel" id="inlinePhone" name="phone" placeholder="+7 (999) 123-45-67" required></div>
            </div>
            <div class="form-field"><label for="inlineTask">Коротко о задаче (необязательно)</label><input type="text" id="inlineTask" name="comment" placeholder="Например: нужен обмен 1С:УТ с Битрикс24 или настройка ТСД"></div>
            <div class="channel-picker channel-picker--light">
              <span class="channel-picker__label">Удобный способ связи:</span>
              <div class="channel-picker__options">
                <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Звонок" checked><span>Звонок</span></label>
                <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Telegram"><span>Telegram</span></label>
                <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="WhatsApp"><span>WhatsApp</span></label>
              </div>
            </div>
            <label class="consent-check"><input type="checkbox" name="consent" checked required><span>Согласен с политикой обработки персональных данных</span></label>
            <button type="submit" class="btn btn--primary btn--lg btn--full">Отправить заявку в Битрикс24</button>
          </form>
        </div>
        <div class="offices-card">
          <h3>Контакты и офисы</h3>
          <div class="office-block">
            <span class="office-city">Санкт-Петербург (головной офис)</span>
            <p>Шоссе Революции, д. 69, лит. Б, офис 405</p>
            <a href="https://yandex.ru/maps/?text=%D0%A1%D0%B0%D0%BD%D0%BA%D1%82-%D0%9F%D0%B5%D1%82%D0%B5%D1%80%D0%B1%D1%83%D1%80%D0%B3%2C%20%D0%A8%D0%BE%D1%81%D1%81%D0%B5%20%D0%A0%D0%B5%D0%B2%D0%BE%D0%BB%D1%8E%D1%86%D0%B8%D0%B8%2C%2069" target="_blank" rel="noopener noreferrer" class="office-map-link">Открыть на Яндекс.Картах →</a>
          </div>
          <div class="office-block">
            <span class="office-city">Псков</span>
            <p>ул. Советская, д. 60А, офис 44</p>
            <a href="https://yandex.ru/maps/?text=%D0%9F%D1%81%D0%BA%D0%BE%D0%B2%2C%20%D1%83%D0%BB.%20%D0%A1%D0%BE%D0%B2%D0%B5%D1%82%D1%81%D0%BA%D0%B0%D1%8F%2C%2060%D0%90" target="_blank" rel="noopener noreferrer" class="office-map-link">Открыть на Яндекс.Картах →</a>
          </div>
          <div class="direct-contacts-list">
            <div><span>Телефон:</span> <a href="tel:+79215666871">+7 (921) 566-68-71</a></div>
            <div><span>Email:</span> <a href="mailto:zakaz@manasoft.ru">zakaz@manasoft.ru</a></div>
            <div><span>Режим работы:</span> <strong>Пн–Пт 9:00–18:00 (МСК)</strong></div>
            <div><span>Реквизиты:</span> <strong>ИП Манахимов А.М. • 1С:Франчайзи</strong></div>
          </div>
        </div>
      </div>
    </div>
  </section>`;
}

function renderFooterAndModals(calcDirection, utmCampaign) {
  return `
  <footer class="footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <a href="/" class="brand">
          <svg class="brand__mark" width="34" height="34" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="38" height="38" rx="10" fill="#1E293B"/><path d="M9.5 26V12H13.5L19 20.5L24.5 12H28.5V26H24.8V18.2L20.1 25.3H17.9L13.2 18.2V26H9.5Z" fill="#FFFFFF"/><circle cx="29.5" cy="9.5" r="3" fill="#F59E0B"/></svg>
          <span class="brand__text"><span class="brand__name brand__name--light">МАНАСОФТ</span><span class="brand__sub">Официальный 1С:Франчайзи</span></span>
        </a>
        <p class="footer__copy">Комплексная автоматизация бизнеса в Санкт-Петербурге, Пскове и по всей России. ИП Манахимов А.М.</p>
      </div>
      <div class="footer__col">
        <h4>Направления</h4>
        <a href="/uslugi/1c/">Внедрение и доработка 1С</a>
        <a href="/uslugi/sklad-tsd/">Склад и ТСД (Клеверенс)</a>
        <a href="/uslugi/bitrix24/">Битрикс24 CRM</a>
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
        <a href="mailto:zakaz@manasoft.ru">zakaz@manasoft.ru</a>
        <a href="https://t.me/+79215666871" target="_blank" rel="noopener noreferrer">Написать в Telegram</a>
        <a href="https://wa.me/79215666871" target="_blank" rel="noopener noreferrer">Написать в WhatsApp</a>
      </div>
    </div>
    <div class="container footer__bottom">
      <span>© 2026 Манасофт. Концепт-прототип нового сайта для manasoft.ru.</span>
      <span>Работает напрямую с Битрикс24 REST API • Готов к Яндекс Директ</span>
    </div>
  </footer>

  <div class="mobile-sticky-bar" aria-label="Быстрые действия">
    <a href="tel:+79215666871" class="mobile-sticky-bar__btn">Позвонить</a>
    <a href="https://t.me/+79215666871" target="_blank" rel="noopener noreferrer" class="mobile-sticky-bar__btn mobile-sticky-bar__btn--tg">Telegram</a>
    <button type="button" class="mobile-sticky-bar__btn mobile-sticky-bar__btn--cta" data-open-lead="Заявка с мобильной панели">Расчёт</button>
  </div>

  <div class="modal" id="leadModal" role="dialog" aria-modal="true" aria-labelledby="leadModalTitle" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__dialog">
      <button type="button" class="modal__close" data-close-modal aria-label="Закрыть окно">×</button>
      <span class="section-kicker" id="leadModalSource">Заявка на консультацию</span>
      <h3 class="modal__title" id="leadModalTitle">Рассчитать стоимость и сроки</h3>
      <p class="modal__sub">Без капчи и лишних полей. Заявка сразу передаётся в Битрикс24 вместе с источником обращения.</p>
      <form id="modalLeadForm" data-lead-form data-source="Модальное окно">
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="service" id="leadModalServiceInput" value="Общая консультация">
        <div class="form-field"><label for="modalName">Ваше имя</label><input type="text" id="modalName" name="name" placeholder="Как к вам обращаться"></div>
        <div class="form-field"><label for="modalPhone">Телефон *</label><input type="tel" id="modalPhone" name="phone" placeholder="+7 (999) 123-45-67" required></div>
        <div class="form-field"><label for="modalComment">Комментарий (необязательно)</label><input type="text" id="modalComment" name="comment" placeholder="Какая конфигурация 1С или задача?"></div>
        <div class="channel-picker channel-picker--light">
          <span class="channel-picker__label">Как удобнее ответить?</span>
          <div class="channel-picker__options">
            <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Telegram" checked><span>Telegram</span></label>
            <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="WhatsApp"><span>WhatsApp</span></label>
            <label class="channel-chip channel-chip--light"><input type="radio" name="channel" value="Звонок"><span>Звонок</span></label>
          </div>
        </div>
        <label class="consent-check"><input type="checkbox" name="consent" checked required><span>Согласен с обработкой персональных данных</span></label>
        <button type="submit" class="btn btn--primary btn--lg btn--full">Отправить заявку</button>
      </form>
    </div>
  </div>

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

  <div class="modal" id="inspectorModal" role="dialog" aria-modal="true" aria-labelledby="inspectorModalTitle" hidden>
    <div class="modal__backdrop" data-close-modal></div>
    <div class="modal__dialog modal__dialog--wide">
      <button type="button" class="modal__close" data-close-modal aria-label="Закрыть окно">×</button>
      <span class="section-kicker">Техническая проверка интеграции</span>
      <h3 class="modal__title" id="inspectorModalTitle">Payload для Битрикс24 (crm.lead.add) и цели Яндекс Метрики</h3>
      <p class="modal__sub">Показывает точные данные, которые уходят в вашу CRM и аналитику при последней отправке формы.</p>
      <div class="inspector-grid">
        <div><h4 class="inspector-label">JSON → Битрикс24 REST API (crm.lead.add)</h4><pre class="code-block" id="inspectorB24Json"></pre></div>
        <div><h4 class="inspector-label">События Яндекс Метрики (reachGoal)</h4><pre class="code-block" id="inspectorYmJson"></pre></div>
      </div>
    </div>
  </div>

  <div class="toast" id="successToast" role="status" aria-live="polite" hidden>
    <div class="toast__content">
      <strong id="toastTitle">Заявка принята и передана в Битрикс24</strong>
      <p id="toastDesc">Мы свяжемся в выбранном канале.</p>
    </div>
    <div class="toast__actions">
      <button type="button" class="btn btn--sm btn--primary" id="toastInspectBtn">Смотреть JSON Б24</button>
      <button type="button" class="toast__close" id="closeToastBtn" aria-label="Закрыть уведомление">×</button>
    </div>
  </div>

  <script>
    window.PREVIEW_DEFAULT_CALC_DIRECTION = ${JSON.stringify(calcDirection || '')};
    window.PREVIEW_DEFAULT_UTM_CAMPAIGN = ${JSON.stringify(utmCampaign || '')};
  </script>
  <script src="/app.js"></script>`;
}

function renderPageShell({ title, activeNav, calcDirection, utmCampaign, contentHtml }) {
  return `<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>${title}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/styles.css">
</head>
<body>
  ${renderHeader(activeNav)}
  <main id="top">${contentHtml}</main>
  ${renderFooterAndModals(calcDirection, utmCampaign)}
</body>
</html>`;
}

function renderLandingPage(landing) {
  const cases = CASES.filter((c) => c.cat === landing.caseCat || (landing.caseCat === '1c' && c.id === 0));
  const casesHtml = cases
    .map(
      (c) => `
      <article class="case-card">
        <div class="case-card__meta">
          <span class="${c.badgeClass}">${c.badge}</span>
          <span class="case-sample-tag">Типовой кейс</span>
        </div>
        <h3 class="case-card__title">${c.title}</h3>
        <div class="case-card__kpi">
          <div><strong>${c.k1v}</strong><span>${c.k1l}</span></div>
          <div><strong>${c.k2v}</strong><span>${c.k2l}</span></div>
        </div>
        <p class="case-card__desc">${c.desc}</p>
        <button type="button" class="case-card__link" data-open-case="${c.id}">Смотреть разбор кейса →</button>
      </article>`
    )
    .join('');

  const contentHtml = `
    <section class="landing-hero">
      <div class="container">
        <nav class="breadcrumbs" aria-label="Хлебные крошки">
          <a href="/">Главная</a><span>/</span><a href="/uslugi/">Услуги</a><span>/</span><span>${landing.breadcrumb}</span>
        </nav>
        <div class="landing-hero__grid">
          <div>
            <div class="eyebrow"><span class="eyebrow__dot"></span><span>${landing.eyebrow}</span></div>
            <h1 class="hero__title">${landing.h1}</h1>
            <p class="hero__subtitle">${landing.subtitle}</p>
            <div class="hero__ctas">
              <a href="#calculator" class="btn btn--primary btn--lg">${landing.ctaPrimary}</a>
              <button type="button" class="btn btn--outline btn--lg" data-open-lead="${landing.leadService}">Бесплатный аудит за 30 мин</button>
            </div>
            <div class="hero__proof">
              ${landing.proofs
                .map(
                  (p) =>
                    `<div class="proof-pill"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>${p}</span></div>`
                )
                .join('')}
            </div>
          </div>
          <div class="landing-summary-card">
            <span class="landing-summary-card__kicker">${landing.cardKicker}</span>
            <div class="landing-summary-card__price">${landing.cardPrice}</div>
            <ul>${landing.cardPoints.map((pt) => `<li>${pt}</li>`).join('')}</ul>
            <button type="button" class="btn btn--primary btn--full" data-open-lead="${landing.leadService}">Получить точный расчёт</button>
          </div>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-head"><div><span class="section-kicker">Какие проблемы решаем</span><h2 class="section-title">${landing.painsTitle}</h2></div></div>
        <div class="pain-grid">
          ${landing.pains
            .map(
              (p) => `
              <article class="pain-card">
                <span class="pain-card__bad">Проблема</span>
                <h3>${p.problem}</h3>
                <span class="pain-card__good">Как решаем</span>
                <p>${p.solution}</p>
              </article>`
            )
            .join('')}
        </div>
      </div>
    </section>

    <section class="section section--muted" id="cases">
      <div class="container">
        <div class="section-head">
          <div><span class="section-kicker">Практика внедрений</span><h2 class="section-title">Релевантные кейсы по направлению</h2></div>
          <a href="/#cases" class="btn btn--outline btn--sm">Все кейсы на главной</a>
        </div>
        <div class="cases-grid">${casesHtml}</div>
      </div>
    </section>

    ${renderCalculator(`Калькулятор: ${landing.breadcrumb}`)}

    <section class="section">
      <div class="container">
        <div class="section-head"><div><span class="section-kicker">Частые вопросы</span><h2 class="section-title">Ответы перед стартом работ</h2></div></div>
        <div class="faq-list">
          ${landing.faq
            .map(
              (f, idx) => `
              <div class="faq-item${idx === 0 ? ' is-open' : ''}">
                <button type="button" class="faq-item__btn"><span>${f.q}</span><span>+</span></button>
                <div class="faq-item__answer">${f.a}</div>
              </div>`
            )
            .join('')}
        </div>
      </div>
    </section>

    ${renderContacts(`Посадочная: ${landing.breadcrumb}`)}`;

  return renderPageShell({
    title: landing.title,
    activeNav: landing.nav,
    calcDirection: landing.calcDirection,
    utmCampaign: landing.utmCampaign,
    contentHtml,
  });
}

function renderServicesHub() {
  const contentHtml = `
    <section class="landing-hero">
      <div class="container">
        <nav class="breadcrumbs" aria-label="Хлебные крошки"><a href="/">Главная</a><span>/</span><span>Услуги</span></nav>
        <div class="eyebrow"><span class="eyebrow__dot"></span><span>Официальный 1С:Франчайзи • СПб, Псков и РФ</span></div>
        <h1 class="hero__title">Услуги по автоматизации учёта, склада и продаж</h1>
        <p class="hero__subtitle">Выберите нужное направление — на каждой странице есть подробный состав работ, релевантные кейсы и калькулятор сметы.</p>
      </div>
    </section>
    <section class="section">
      <div class="container">
        <div class="bento-grid">
          <article class="service-card service-card--featured">
            <div class="service-card__top"><div class="service-icon service-icon--amber"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M7 20h10M12 18v2M7 9h4M7 13h10"/></svg></div><span class="service-tag">Ключевое направление</span></div>
            <h3 class="service-card__title">1С:Предприятие — внедрение, доработка и сопровождение</h3>
            <p class="service-card__text">Переводим учёт в актуальные конфигурации (УТ 11, УНФ, БП 3.0, ЗУП, Розница, ERP) и ведём поддержку по договору SLA.</p>
            <div class="service-card__footer"><div><span class="service-price-label">Стоимость работ</span><strong class="service-price">от 3 500 ₽/час</strong></div><div class="service-card__actions"><a href="/uslugi/1c/" class="btn btn--outline btn--sm">Подробнее</a><button type="button" class="btn btn--primary btn--sm" data-open-lead="1С: Внедрение и доработка">Обсудить</button></div></div>
          </article>
          <article class="service-card service-card--featured">
            <div class="service-card__top"><div class="service-icon service-icon--emerald"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10M7 8h4M7 16h6"/></svg></div><span class="service-tag service-tag--emerald">Клеверенс • DataMobile</span></div>
            <h3 class="service-card__title">Автоматизация склада, ТСД и маркировки «Честный ЗНАК»</h3>
            <p class="service-card__text">Устраняем пересортицу и ускоряем сборку заказов в 2–3 раза: подбор ТСД, ПО Клеверенс / DataMobile и адресное хранение в 1С.</p>
            <div class="service-card__footer"><div><span class="service-price-label">Запуск склада</span><strong class="service-price">от 35 000 ₽</strong></div><div class="service-card__actions"><a href="/uslugi/sklad-tsd/" class="btn btn--outline btn--sm">Подробнее</a><button type="button" class="btn btn--primary btn--sm" data-open-lead="Автоматизация склада и ТСД">Подобрать</button></div></div>
          </article>
          <article class="service-card">
            <div class="service-card__top"><div class="service-icon service-icon--blue"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><span class="service-tag service-tag--blue">CRM + Интеграции</span></div>
            <h3 class="service-card__title">Битрикс24 CRM и сквозная аналитика</h3>
            <p class="service-card__text">Воронки продаж, телефония, мессенджеры, формы сайта и двусторонний обмен с 1С без потери заявок из Яндекс Директа.</p>
            <div class="service-card__footer"><div><span class="service-price-label">Внедрение CRM</span><strong class="service-price">от 39 000 ₽</strong></div><div class="service-card__actions"><a href="/uslugi/bitrix24/" class="btn btn--outline btn--sm">Подробнее</a><button type="button" class="btn btn--primary btn--sm" data-open-lead="Внедрение Битрикс24 CRM">Заказать</button></div></div>
          </article>
          <article class="service-card">
            <div class="service-card__top"><div class="service-icon service-icon--purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h3M14 15h2"/></svg></div><span class="service-tag">54-ФЗ под ключ</span></div>
            <h3 class="service-card__title">Торговое оборудование и онлайн-кассы</h3>
            <p class="service-card__text">Кассы АТОЛ и ШТРИХ-М, регистрация в ФНС и ОФД, перепрошивка под ФФД 1.2, 2D-сканеры и настройка РМК в 1С.</p>
            <div class="service-card__footer"><div><span class="service-price-label">Настройка ККТ</span><strong class="service-price">от 4 500 ₽</strong></div><div class="service-card__actions"><a href="/uslugi/oborudovanie/" class="btn btn--outline btn--sm">Подробнее</a><button type="button" class="btn btn--primary btn--sm" data-open-lead="Торговое оборудование и кассы">Подобрать</button></div></div>
          </article>
        </div>
      </div>
    </section>
    ${renderCalculator('Калькулятор на странице /uslugi/')}
    ${renderContacts('Форма на странице /uslugi/')}`;

  return renderPageShell({
    title: 'Услуги по автоматизации 1С, склада и Битрикс24 | Манасофт',
    activeNav: '/uslugi/',
    calcDirection: '1c',
    utmCampaign: 'brand',
    contentHtml,
  });
}

function buildB24Payload(data) {
  const utm = data.utm || {};
  const comments = [
    data.quizSummary ? `Калькулятор: ${data.quizSummary}` : '',
    data.comment ? `Комментарий: ${data.comment}` : '',
    `Предпочтительный канал: ${data.channel || 'Звонок'}`,
  ]
    .filter(Boolean)
    .join('\n');

  return {
    fields: {
      TITLE: `[manasoft.ru] ${data.service || 'Заявка'} (${data.channel || 'Звонок'})`,
      NAME: data.name || 'Клиент с сайта',
      PHONE: [{ VALUE: data.phone || '', VALUE_TYPE: 'WORK' }],
      SOURCE_ID: 'WEB',
      SOURCE_DESCRIPTION: `${data.source || 'Сайт'} | ${data.pageUrl || 'https://manasoft.ru'}`,
      COMMENTS: comments,
      UTM_SOURCE: utm.utm_source || 'yandex',
      UTM_MEDIUM: utm.utm_medium || 'cpc',
      UTM_CAMPAIGN: utm.utm_campaign || 'brand',
      UTM_CONTENT: utm.utm_content || '',
      UTM_TERM: utm.utm_term || '',
    },
    params: { REGISTER_SONET_EVENT: 'Y' },
  };
}

async function handleApiLead(req, res) {
  let body = '';
  for await (const chunk of req) {
    body += chunk;
    if (body.length > 65536) {
      res.writeHead(413, { 'Content-Type': 'application/json; charset=utf-8' });
      res.end(JSON.stringify({ ok: false, error: 'Payload too large' }));
      return;
    }
  }

  let data;
  try {
    data = JSON.parse(body || '{}');
  } catch {
    res.writeHead(400, { 'Content-Type': 'application/json; charset=utf-8' });
    res.end(JSON.stringify({ ok: false, error: 'Invalid JSON' }));
    return;
  }

  if (!data.phone || String(data.phone).replace(/\D/g, '').length < 10) {
    res.writeHead(422, { 'Content-Type': 'application/json; charset=utf-8' });
    res.end(JSON.stringify({ ok: false, error: 'Invalid phone number' }));
    return;
  }

  const b24Payload = buildB24Payload(data);
  const webhookUrl = process.env.B24_WEBHOOK_URL;

  if (webhookUrl) {
    try {
      const b24Res = await fetch(`${webhookUrl.replace(/\/$/, '')}/crm.lead.add.json`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(b24Payload),
      });
      const b24Json = await b24Res.json();
      if (b24Res.ok && b24Json.result) {
        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(
          JSON.stringify({
            ok: true,
            mode: 'live-b24',
            b24LeadId: b24Json.result,
            timestamp: new Date().toISOString(),
            b24Payload,
          })
        );
        return;
      }
    } catch (err) {
      console.error('Bitrix24 webhook error, falling back:', err.message);
    }
  }

  res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
  res.end(
    JSON.stringify({
      ok: true,
      mode: 'demo',
      b24LeadId: Math.floor(10000 + Math.random() * 89999),
      timestamp: new Date().toISOString(),
      b24Payload,
    })
  );
}

const server = http.createServer((req, res) => {
  const urlPath = (req.url || '/').split('?')[0];
  const normalizedPath = urlPath.endsWith('/') ? urlPath : `${urlPath}/`;

  if (req.method === 'POST' && urlPath === '/api/lead') {
    handleApiLead(req, res);
    return;
  }

  if (req.method === 'GET' && normalizedPath === '/modernize/') {
    fs.readFile(path.join(ROOT_DIR, 'modernize.html'), (err, content) => {
      if (err) {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Not found');
        return;
      }
      res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
      res.end(content);
    });
    return;
  }

  if (req.method === 'GET' && normalizedPath === '/uslugi/') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderServicesHub());
    return;
  }

  if (req.method === 'GET' && LANDINGS[normalizedPath]) {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(renderLandingPage(LANDINGS[normalizedPath]));
    return;
  }

  const safePath = path.normalize(urlPath === '/' ? '/index.html' : urlPath).replace(/^(\.\.[/\\])+/, '');
  const filePath = path.join(ROOT_DIR, safePath);

  if (!filePath.startsWith(ROOT_DIR)) {
    res.writeHead(403);
    res.end('Forbidden');
    return;
  }

  fs.stat(filePath, (statErr, stats) => {
    if (statErr) {
      res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
      res.end('Not found');
      return;
    }
    const targetFile = stats.isDirectory() ? path.join(filePath, 'index.html') : filePath;
    fs.readFile(targetFile, (err, content) => {
      if (err) {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Not found');
        return;
      }
      const ext = path.extname(targetFile).toLowerCase();
      res.writeHead(200, {
        'Content-Type': MIME_TYPES[ext] || 'application/octet-stream',
        'Cache-Control': 'no-store',
      });
      res.end(content);
    });
  });
});

if (require.main === module) {
  server.listen(PORT, () => {
    console.log(`Manasoft concept server listening at http://localhost:${PORT}`);
  });
}

module.exports = {
  LANDINGS,
  renderServicesHub,
  renderLandingPage,
};
