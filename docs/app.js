(() => {
  'use strict';

  const INTENTS = {
    general: {
      utm: '?utm_source=yandex&utm_medium=cpc&utm_campaign=brand',
      campaign: 'brand',
      term: 'манасофт автоматизация',
      eyebrow: 'Официальный 1С:Франчайзи • СПб, Псков и вся РФ',
      title: 'Автоматизируем учёт, склад и продажи на базе 1С и Битрикс24',
      subtitle:
        'Внедряем и дорабатываем 1С как ядро бизнеса, запускаем склад с ТСД и маркировкой, подключаем Битрикс24 для аналитики и кассовое оборудование по 54-ФЗ. Старт работ от 5 дней с поддержкой по договору SLA.',
      cta: 'Рассчитать стоимость за 1 мин',
      node: '1c',
    },
    '1c': {
      utm: '?utm_source=yandex&utm_medium=cpc&utm_campaign=1c_vnedrenie',
      campaign: '1c_vnedrenie',
      term: 'внедрение и доработка 1с',
      eyebrow: 'Яндекс Директ: 1С:Предприятие • Аудит базы за 30 минут',
      title: 'Внедрение, доработка и сопровождение 1С по договору SLA',
      subtitle:
        'УТ 11, УНФ, БП 3.0, ЗУП и ERP без поломки типовых обновлений. Наводим порядок в учёте, настраиваем обмены с Битрикс24, кассами и банками по единой ставке 3 500 ₽/час.',
      cta: 'Рассчитать бюджет 1С',
      node: '1c',
    },
    tsd: {
      utm: '?utm_source=yandex&utm_medium=cpc&utm_campaign=sklad_tsd_kleverens',
      campaign: 'sklad_tsd_kleverens',
      term: 'автоматизация склада тсд клеверенс',
      eyebrow: 'Яндекс Директ: Склад и ТСД • Клеверенс / DataMobile',
      title: 'Автоматизация склада на ТСД и маркировка Честный ЗНАК под ключ',
      subtitle:
        'Сокращаем ошибки сборки до минимума и ускоряем инвентаризацию в 2–3 раза. Подбор терминалов, настройка Клеверенс / DataMobile и адресного хранения в 1С.',
      cta: 'Подобрать ТСД и ПО',
      node: 'tsd',
    },
    b24: {
      utm: '?utm_source=yandex&utm_medium=cpc&utm_campaign=bitrix24_crm',
      campaign: 'bitrix24_crm',
      term: 'внедрение битрикс24 интеграция с 1с',
      eyebrow: 'Яндекс Директ: Битрикс24 CRM • Сквозная интеграция с 1С',
      title: 'Внедрение Битрикс24 CRM для аналитики и продаж с обменом с 1С',
      subtitle:
        'Настраиваем воронки продаж, телефонию, мессенджеры и автоматическое выставление счетов из 1С. Заявки с рекламы попадают менеджеру за 2 секунды без потерь.',
      cta: 'Рассчитать запуск Б24',
      node: 'b24',
    },
    kkt: {
      utm: '?utm_source=yandex&utm_medium=cpc&utm_campaign=torgovoe_oborudovanie',
      campaign: 'torgovoe_oborudovanie',
      term: 'онлайн касса под ключ 54 фз',
      eyebrow: 'Яндекс Директ: Торговое оборудование • АТОЛ и ШТРИХ-М',
      title: 'Онлайн-кассы 54-ФЗ, сканеры и принтеры этикеток с настройкой в 1С',
      subtitle:
        'Поставляем и регистрируем ККТ в ФНС и ОФД, настраиваем рабочее место кассира (РМК) и продажу маркированных товаров под ключ в СПб, Пскове и по РФ.',
      cta: 'Подобрать кассу и ККТ',
      node: 'kkt',
    },
  };

  const ECO_NODES = {
    '1c': {
      title: '1С:Предприятие — единое ядро учёта без ручного переноса',
      desc: 'Настройка УТ, УНФ, БП или Розницы, перенос остатков, автоматический обмен с Битрикс24, банками и маркетплейсами.',
      m1: 'от 5 дней',
      m1Lbl: 'старт внедрения',
      m2: '3 500 ₽/ч',
      m2Lbl: 'ставка по договору',
    },
    tsd: {
      title: 'Склад, ТСД и Клеверенс — приёмка и отгрузка без пересортицы',
      desc: 'Адресное хранение, инвентаризация за 1 день, проверка кодов Честный ЗНАК прямо на терминале сбора данных.',
      m1: 'до 3×',
      m1Lbl: 'быстрее сборка',
      m2: 'от 35 000 ₽',
      m2Lbl: 'запуск склада',
    },
    b24: {
      title: 'Битрикс24 CRM — ни одной потерянной заявки из Яндекс Директа',
      desc: 'Автофиксация UTM-меток, звонков и чатов Telegram/WhatsApp, двусторонний обмен заказами, счетами и оплатами с 1С.',
      m1: '2 сек',
      m1Lbl: 'передача лида',
      m2: 'от 39 000 ₽',
      m2Lbl: 'внедрение CRM',
    },
    kkt: {
      title: 'Кассы 54-ФЗ и маркировка — стабильная работа торговой точки',
      desc: 'Поставка ККТ АТОЛ / ШТРИХ-М, регистрация в ФНС и ОФД, прошивка под ФФД 1.2 и обучение кассиров работе в 1С:РМК.',
      m1: '1 день',
      m1Lbl: 'подключение кассы',
      m2: 'от 4 500 ₽',
      m2Lbl: 'настройка ККТ',
    },
  };

  const CASES_DATA = [
    {
      badge: 'Склад + 1С:УТ 11',
      title: 'Оптовый дистрибьютор запчастей (СПб, 18 000 SKU)',
      task: 'Склад комплектовал заказы по бумажным накладным. Из-за пересортицы возвраты доходили до 6%, а инвентаризация останавливала отгрузки на 3 дня.',
      solution: 'Развернули адресное хранение в 1С:Управление торговлей 11, подключили 6 ТСД на базе Клеверенс «Склад 15» с онлайн-проверкой ячеек.',
      result: 'Ошибки сборки снизились на 68%, скорость приёмки выросла в 2,4 раза, инвентаризация проходит по зонам без остановки отгрузок.',
    },
    {
      badge: 'Битрикс24 + 1С:УНФ',
      title: 'Производственно-торговая компания (B2B-продажи)',
      task: 'Заявки из Яндекс Директа падали в общую почту, менеджеры вручную переносили контрагентов и позиции в 1С для выставления счетов.',
      solution: 'Внедрили Битрикс24, подключили прямую отправку форм с UTM-метками, настроили двусторонний обмен контрагентами, счетами и статусами оплат с 1С:УНФ.',
      result: 'Время выставления счёта сократилось с 25 до 4 минут, конверсия из заявки в оплату выросла на 34% за счёт прозрачного контроля сделок.',
    },
    {
      badge: '1С:Розница + 54-ФЗ',
      title: 'Сеть розничных магазинов в СПб и Пскове (7 точек)',
      task: 'Кассы работали на разрозненном ПО, регулярно возникали сбои при проверке кодов маркировки Честный ЗНАК и расхождения по остаткам.',
      solution: 'Перевели сеть на единую базу 1С:Розница, обновили фискальные регистраторы до ФФД 1.2, настроили рабочее место кассира (РМК) и 2D-сканеры.',
      result: '100% чеков проходят проверку разрешительного режима без задержек на кассе, все 7 точек переведены за 12 дней без закрытия продаж.',
    },
    {
      badge: 'Битрикс24 + Склад',
      title: 'Интернет-магазин с собственной доставкой',
      task: 'Сайт продавал товары, которых уже не было на складе, а менеджеры тратили до половины дня на сверку статусов с курьерами.',
      solution: 'Настроили онлайн-резервирование остатков в 1С при оформлении заказа, передачу статусов сборки в Битрикс24 и автоуведомления клиентам.',
      result: 'Ручной труд менеджеров сократился на 40%, отмены из-за неактуальных остатков сведены к нулю, поддержка ведётся по SLA с реакцией 15 мин.',
    },
  ];

  const state = {
    intent: 'general',
    utm: {
      utm_source: 'yandex',
      utm_medium: 'cpc',
      utm_campaign: 'brand',
      utm_content: 'hero_v1',
      utm_term: 'манасофт автоматизация',
    },
    calc: {
      step: 1,
      direction: '1c',
      directionLabel: 'Внедрение / доработка 1С',
      scale: 's',
      scaleLabel: 'до 5 пользователей',
      stage: 'new',
      stageLabel: 'Запуск с нуля',
      priceText: 'от 29 000 до 55 000 ₽',
      timeText: '5–10 рабочих дней',
    },
    lastB24Payload: null,
    metrikaLog: [],
  };

  // Read real UTM from URL on load
  const urlParams = new URLSearchParams(window.location.search);
  const campaignParam = (urlParams.get('utm_campaign') || '').toLowerCase();
  if (campaignParam.includes('tsd') || campaignParam.includes('sklad')) {
    state.intent = 'tsd';
  } else if (campaignParam.includes('b24') || campaignParam.includes('bitrix')) {
    state.intent = 'b24';
  } else if (campaignParam.includes('kkt') || campaignParam.includes('oborud')) {
    state.intent = 'kkt';
  } else if (campaignParam.includes('1c')) {
    state.intent = '1c';
  }
  ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'].forEach((key) => {
    const val = urlParams.get(key);
    if (val) state.utm[key] = val;
  });
  if (!urlParams.get('utm_campaign') && window.PREVIEW_DEFAULT_UTM_CAMPAIGN) {
    state.utm.utm_campaign = window.PREVIEW_DEFAULT_UTM_CAMPAIGN;
  }

  // Elements
  const heroEyebrow = document.getElementById('heroEyebrow');
  const heroTitle = document.getElementById('heroTitle');
  const heroSubtitle = document.getElementById('heroSubtitle');
  const heroPrimaryCta = document.getElementById('heroPrimaryCta');
  const utmPreviewBadge = document.getElementById('utmPreviewBadge');

  function applyIntent(intentKey) {
    if (!heroTitle || !heroEyebrow || !heroSubtitle || !heroPrimaryCta) return;
    const cfg = INTENTS[intentKey] || INTENTS.general;
    state.intent = intentKey;
    state.utm.utm_campaign = cfg.campaign;
    state.utm.utm_term = cfg.term;

    heroEyebrow.textContent = cfg.eyebrow;
    heroTitle.textContent = cfg.title;
    heroSubtitle.textContent = cfg.subtitle;
    heroPrimaryCta.childNodes[0].textContent = `${cfg.cta} `;
    if (utmPreviewBadge) utmPreviewBadge.textContent = cfg.utm;

    document.querySelectorAll('.direct-tab, .direct-pill').forEach((btn) => {
      btn.classList.toggle('is-active', btn.dataset.intent === intentKey);
    });

    selectEcoNode(cfg.node);
  }

  function selectEcoNode(nodeKey) {
    const ecoTitleEl = document.getElementById('ecoTitle');
    if (!ecoTitleEl) return;
    const data = ECO_NODES[nodeKey] || ECO_NODES['1c'];
    ecoTitleEl.textContent = data.title;
    document.getElementById('ecoDesc').textContent = data.desc;
    document.getElementById('ecoMetric1').textContent = data.m1;
    document.getElementById('ecoMetric1Lbl').textContent = data.m1Lbl;
    document.getElementById('ecoMetric2').textContent = data.m2;
    document.getElementById('ecoMetric2Lbl').textContent = data.m2Lbl;

    document.querySelectorAll('.eco-tab').forEach((btn) => {
      btn.classList.toggle('is-active', btn.dataset.node === nodeKey);
    });
    document.querySelectorAll('.svg-node').forEach((node) => {
      node.classList.toggle('is-active', node.dataset.node === nodeKey);
    });
  }

  // Yandex Direct Demo Bar / Hero Intent Pill listeners
  document.querySelectorAll('.direct-tab, .direct-pill').forEach((btn) => {
    btn.addEventListener('click', () => applyIntent(btn.dataset.intent));
  });

  const closeDirectBarBtn = document.getElementById('closeDirectBar');
  if (closeDirectBarBtn) {
    closeDirectBarBtn.addEventListener('click', () => {
      const bar = document.getElementById('directBar');
      if (bar) bar.classList.add('is-hidden');
    });
  }

  // Ecosystem node listeners
  document.querySelectorAll('.eco-tab, .svg-node').forEach((el) => {
    el.addEventListener('click', () => selectEcoNode(el.dataset.node));
  });

  // Calculator state machine
  const calcBasePrices = {
    '1c': [29000, 55000],
    tsd: [35000, 68000],
    b24: [39000, 75000],
    kkt: [12000, 28000],
  };
  const scaleMult = { s: 1, m: 1.5, l: 2.3, xl: 3.5 };
  const stageMult = { new: 1.15, upgrade: 1, sla: 0.7 };
  const stageDays = {
    s: '5–10 рабочих дней',
    m: '7–14 рабочих дней',
    l: '14–25 рабочих дней',
    xl: 'от 25 рабочих дней',
  };

  function updateCalcEstimate() {
    const [minB, maxB] = calcBasePrices[state.calc.direction] || [30000, 60000];
    const mult = (scaleMult[state.calc.scale] || 1) * (stageMult[state.calc.stage] || 1);
    const minPrice = Math.round((minB * mult) / 1000) * 1000;
    const maxPrice = Math.round((maxB * mult) / 1000) * 1000;

    state.calc.priceText =
      state.calc.stage === 'sla'
        ? `от ${minPrice.toLocaleString('ru-RU')} ₽ / мес`
        : `от ${minPrice.toLocaleString('ru-RU')} до ${maxPrice.toLocaleString('ru-RU')} ₽`;
    state.calc.timeText = state.calc.stage === 'sla' ? 'Старт поддержки за 1 день' : stageDays[state.calc.scale];

    document.getElementById('calcPriceResult').textContent = state.calc.priceText;
    document.getElementById('calcTimeResult').textContent = state.calc.timeText;
    document.getElementById('calcSummaryText').textContent = `${state.calc.directionLabel} • ${state.calc.scaleLabel} • ${state.calc.stageLabel}`;
  }

  function goToCalcStep(stepNum) {
    state.calc.step = stepNum;
    document.querySelectorAll('.calc-step').forEach((step) => {
      step.classList.toggle('is-active', Number(step.dataset.step) === stepNum);
    });
    document.querySelectorAll('#calcStepsIndicator span').forEach((dot) => {
      const n = Number(dot.dataset.stepDot);
      dot.classList.toggle('is-active', n === stepNum);
      dot.classList.toggle('is-done', n < stepNum);
    });
    document.getElementById('calcProgressFill').style.width = `${stepNum * 25}%`;
    if (stepNum === 4) updateCalcEstimate();
  }

  document.querySelectorAll('.calc-option').forEach((btn) => {
    btn.addEventListener('click', () => {
      const field = btn.dataset.field;
      const value = btn.dataset.value;
      const label = btn.dataset.label;
      btn.parentElement.querySelectorAll('.calc-option').forEach((b) => b.classList.remove('is-selected'));
      btn.classList.add('is-selected');
      state.calc[field] = value;
      state.calc[`${field}Label`] = label;
    });
  });

  if (window.PREVIEW_DEFAULT_CALC_DIRECTION) {
    const preBtn = document.querySelector(
      `.calc-option[data-field="direction"][data-value="${window.PREVIEW_DEFAULT_CALC_DIRECTION}"]`
    );
    if (preBtn) {
      preBtn.parentElement.querySelectorAll('.calc-option').forEach((b) => b.classList.remove('is-selected'));
      preBtn.classList.add('is-selected');
      state.calc.direction = preBtn.dataset.value;
      state.calc.directionLabel = preBtn.dataset.label;
    }
  }

  // FAQ Accordion
  document.querySelectorAll('.faq-item__btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      if (item) item.classList.toggle('is-open');
    });
  });

  document.querySelectorAll('[data-calc-next]').forEach((btn) => {
    btn.addEventListener('click', () => goToCalcStep(Number(btn.dataset.calcNext)));
  });

  document.querySelectorAll('[data-calc-prev]').forEach((btn) => {
    btn.addEventListener('click', () => goToCalcStep(Number(btn.dataset.calcPrev)));
  });

  // Case filtering
  document.querySelectorAll('[data-case-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.caseFilter;
      document.querySelectorAll('[data-case-filter]').forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      document.querySelectorAll('.case-card').forEach((card) => {
        const cats = (card.dataset.category || '').split(' ');
        card.classList.toggle('is-hidden', cat !== 'all' && !cats.includes(cat));
      });
    });
  });

  // Modals helpers
  function openModal(modalId) {
    const el = document.getElementById(modalId);
    if (!el) return;
    el.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  function closeAllModals() {
    document.querySelectorAll('.modal').forEach((m) => {
      m.hidden = true;
    });
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-close-modal]').forEach((el) => {
    el.addEventListener('click', closeAllModals);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeAllModals();
      closeMobileDrawer();
    }
  });

  // Quick Lead Modal triggers
  document.querySelectorAll('[data-open-lead]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const serviceName = btn.dataset.openLead || 'Консультация';
      document.getElementById('leadModalSource').textContent = serviceName;
      document.getElementById('leadModalServiceInput').value = serviceName;
      openModal('leadModal');
    });
  });

  // Case Modal triggers
  document.querySelectorAll('[data-open-case]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = CASES_DATA[Number(btn.dataset.openCase)];
      if (!item) return;
      document.getElementById('caseModalBadge').textContent = item.badge;
      document.getElementById('caseModalTitle').textContent = item.title;
      document.getElementById('caseModalBody').innerHTML = `
        <div class="case-modal-box"><strong>Задача клиента</strong>${item.task}</div>
        <div class="case-modal-box"><strong>Что внедрили</strong>${item.solution}</div>
        <div class="case-modal-box"><strong>Измеримый результат</strong>${item.result}</div>
      `;
      document.getElementById('caseModalCta').onclick = () => {
        closeAllModals();
        document.getElementById('leadModalSource').textContent = `Похожий проект: ${item.badge}`;
        document.getElementById('leadModalServiceInput').value = item.badge;
        openModal('leadModal');
      };
      openModal('caseModal');
    });
  });

  // Mobile Drawer
  const mobileDrawer = document.getElementById('mobileDrawer');
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');

  function closeMobileDrawer() {
    if (!mobileDrawer) return;
    mobileDrawer.classList.remove('is-open');
    mobileDrawer.setAttribute('aria-hidden', 'true');
    if (mobileMenuBtn) mobileMenuBtn.setAttribute('aria-expanded', 'false');
  }

  if (mobileMenuBtn && mobileDrawer) {
    mobileMenuBtn.addEventListener('click', () => {
      const isOpen = mobileDrawer.classList.toggle('is-open');
      mobileDrawer.setAttribute('aria-hidden', String(!isOpen));
      mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
    });
    const closeBtn = document.getElementById('closeMobileDrawer');
    if (closeBtn) closeBtn.addEventListener('click', closeMobileDrawer);
    mobileDrawer.querySelectorAll('a').forEach((a) => a.addEventListener('click', closeMobileDrawer));
  }

  // Smooth phone input helper (doesn't break backspace)
  document.querySelectorAll('input[type="tel"]').forEach((input) => {
    input.addEventListener('input', (e) => {
      if (e.inputType && e.inputType.startsWith('delete')) return;
      const digits = input.value.replace(/\D/g, '');
      if (!digits) {
        input.value = '';
        return;
      }
      let norm = digits;
      if (norm[0] === '8' || norm[0] === '7') {
        norm = '7' + norm.slice(1, 11);
      } else {
        norm = '7' + norm.slice(0, 10);
      }
      let formatted = '+7';
      if (norm.length > 1) formatted += ' (' + norm.slice(1, 4);
      if (norm.length >= 4) formatted += ') ' + norm.slice(4, 7);
      if (norm.length >= 7) formatted += '-' + norm.slice(7, 9);
      if (norm.length >= 9) formatted += '-' + norm.slice(9, 11);
      input.value = formatted;
    });
  });

  // Bitrix24 Payload Builder & Inspector
  function buildDefaultB24Preview() {
    return {
      fields: {
        TITLE: `[manasoft.ru] Демо-заявка (${state.utm.utm_campaign})`,
        NAME: 'Алексей (пример)',
        PHONE: [{ VALUE: '+7 (999) 123-45-67', VALUE_TYPE: 'WORK' }],
        SOURCE_ID: 'WEB',
        SOURCE_DESCRIPTION: 'manasoft.ru • Калькулятор стоимости',
        COMMENTS: `Направление: ${state.calc.directionLabel}\nМасштаб: ${state.calc.scaleLabel}\nПредварительная оценка: ${state.calc.priceText}`,
        UTM_SOURCE: state.utm.utm_source,
        UTM_MEDIUM: state.utm.utm_medium,
        UTM_CAMPAIGN: state.utm.utm_campaign,
        UTM_CONTENT: state.utm.utm_content,
        UTM_TERM: state.utm.utm_term,
      },
      params: { REGISTER_SONET_EVENT: 'Y' },
    };
  }

  function fireMetrikaGoal(goalName, params) {
    const entry = {
      timestamp: new Date().toISOString(),
      goal: goalName,
      params,
      ymCalled: typeof window.ym === 'function',
    };
    state.metrikaLog.push(entry);
    if (typeof window.ym === 'function') {
      try {
        window.ym(0, 'reachGoal', goalName, params);
      } catch (_) {
        // Ignore if counter ID is placeholder
      }
    }
  }

  function renderInspector() {
    const payload = state.lastB24Payload || buildDefaultB24Preview();
    document.getElementById('inspectorB24Json').textContent = JSON.stringify(payload, null, 2);
    const events =
      state.metrikaLog.length > 0
        ? state.metrikaLog
        : [
            {
              note: 'Отправьте любую форму или квиз, чтобы увидеть живое событие',
              expectedGoals: ['lead_form_submit', 'calc_completed', 'phone_click'],
            },
          ];
    document.getElementById('inspectorYmJson').textContent = JSON.stringify(events, null, 2);
  }

  const openInspectorBtn = document.getElementById('openInspectorBtn');
  if (openInspectorBtn) {
    openInspectorBtn.addEventListener('click', () => {
      renderInspector();
      openModal('inspectorModal');
    });
  }

  const toastInspectBtn = document.getElementById('toastInspectBtn');
  if (toastInspectBtn) {
    toastInspectBtn.addEventListener('click', () => {
      renderInspector();
      openModal('inspectorModal');
    });
  }

  const closeToastBtn = document.getElementById('closeToastBtn');
  if (closeToastBtn) {
    closeToastBtn.addEventListener('click', () => {
      document.getElementById('successToast').hidden = true;
    });
  }

  // Unified Lead Submission
  document.querySelectorAll('[data-lead-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(form);
      if (fd.get('website')) return; // Honeypot bot guard

      const phone = String(fd.get('phone') || '').trim();
      if (phone.replace(/\D/g, '').length < 10) {
        alert('Пожалуйста, укажите корректный номер телефона.');
        return;
      }

      const source = form.dataset.source || 'Форма сайта';
      const isCalc = form.id === 'calcLeadForm';
      const payload = {
        name: String(fd.get('name') || 'Клиент с сайта').trim() || 'Клиент с сайта',
        phone,
        channel: String(fd.get('channel') || 'Звонок'),
        service: String(fd.get('service') || (isCalc ? state.calc.directionLabel : 'Консультация')),
        comment: String(fd.get('comment') || '').trim(),
        source,
        quizSummary: isCalc
          ? `${state.calc.directionLabel} | ${state.calc.scaleLabel} | ${state.calc.stageLabel} | Оценка: ${state.calc.priceText}`
          : '',
        utm: state.utm,
        pageUrl: window.location.href,
      };

      const submitBtn = form.querySelector('button[type="submit"]');
      const origText = submitBtn.textContent;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Передача в Б24...';

      let resultData = null;
      const isLocalApi =
        (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') &&
        !window.location.pathname.startsWith('/docs/');
      if (isLocalApi) {
        try {
          const res = await fetch('/api/lead', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
          });
          if (res.ok) {
            resultData = await res.json();
          }
        } catch (_) {
          // Fallback when opened as static file
        }
      }

      if (!resultData) {
        resultData = {
          ok: true,
          mode: 'client-preview',
          b24LeadId: Math.floor(10000 + Math.random() * 89999),
          b24Payload: {
            fields: {
              TITLE: `[manasoft.ru] ${payload.service} (${payload.channel})`,
              NAME: payload.name,
              PHONE: [{ VALUE: payload.phone, VALUE_TYPE: 'WORK' }],
              SOURCE_ID: 'WEB',
              SOURCE_DESCRIPTION: `${source} | ${payload.pageUrl}`,
              COMMENTS: [payload.quizSummary, payload.comment].filter(Boolean).join('\n'),
              UTM_SOURCE: state.utm.utm_source,
              UTM_MEDIUM: state.utm.utm_medium,
              UTM_CAMPAIGN: state.utm.utm_campaign,
              UTM_CONTENT: state.utm.utm_content,
              UTM_TERM: state.utm.utm_term,
            },
            params: { REGISTER_SONET_EVENT: 'Y' },
          },
        };
      }

      state.lastB24Payload = resultData.b24Payload;
      fireMetrikaGoal(isCalc ? 'calc_lead_submit' : 'lead_form_submit', {
        source,
        channel: payload.channel,
        campaign: state.utm.utm_campaign,
      });

      submitBtn.disabled = false;
      submitBtn.textContent = origText;
      form.reset();
      closeAllModals();

      document.getElementById('toastTitle').textContent = `Заявка #${resultData.b24LeadId} передана в Битрикс24`;
      document.getElementById('toastDesc').textContent = `Способ связи: ${payload.channel}. UTM: ${state.utm.utm_campaign}.`;
      document.getElementById('successToast').hidden = false;
    });
  });

  // 3-Concept Visual Theme Engine (A: Tech Dark, B: Light Minimal, C: Graphite + Amber 1C)
  const THEMES = {
    a: {
      fontLabel: 'Unbounded + Onest',
      swatches: ['#060913', '#3B82F6', '#06B6D4'],
      img: 'hero-3d-dark.svg',
    },
    b: {
      fontLabel: 'Golos Text',
      swatches: ['#FFFFFF', '#F5F6F8', '#1E5EFF'],
      img: 'hero-3d-light.svg',
    },
    c: {
      fontLabel: 'Manrope + Onest',
      swatches: ['#121316', '#FAF9F5', '#FFB800'],
      img: 'hero-3d-amber.svg',
    },
  };

  const hero3dImg = document.getElementById('hero3dImg');
  const hero3dAssetBase = hero3dImg
    ? (hero3dImg.getAttribute('src') || '/assets/concepts/hero-3d-dark.svg').replace(/[^/]+$/, '')
    : '/assets/concepts/';

  function applyTheme(themeKey, updateUrl = false) {
    const key = THEMES[themeKey] ? themeKey : 'c';
    const cfg = THEMES[key];
    document.documentElement.classList.add('theme-switching');
    document.documentElement.dataset.theme = key;

    if (hero3dImg) {
      hero3dImg.src = hero3dAssetBase + cfg.img;
    }

    const fontLbl = document.getElementById('themeFontLabel');
    if (fontLbl) fontLbl.textContent = cfg.fontLabel;

    const swatchesEl = document.getElementById('themeSwatches');
    if (swatchesEl) {
      swatchesEl.innerHTML = cfg.swatches.map((hex) => `<i style="background:${hex}"></i>`).join('');
    }

    document.querySelectorAll('[data-theme-btn]').forEach((btn) => {
      btn.classList.toggle('is-active', btn.dataset.themeBtn === key);
    });

    // Force synchronous style flush so theme colors snap cleanly without lag
    void document.documentElement.offsetHeight;
    window.requestAnimationFrame(() => {
      document.documentElement.classList.remove('theme-switching');
    });

    if (updateUrl && window.history && window.history.replaceState) {
      const nextUrl = new URL(window.location.href);
      nextUrl.searchParams.set('theme', key);
      window.history.replaceState({}, '', nextUrl.toString());
    }
  }

  const themeBtns = document.querySelectorAll('[data-theme-btn]');
  if (themeBtns.length > 0) {
    const requestedTheme = (urlParams.get('theme') || 'c').toLowerCase();
    applyTheme(THEMES[requestedTheme] ? requestedTheme : 'c', false);
    themeBtns.forEach((btn) => {
      btn.addEventListener('click', () => applyTheme(btn.dataset.themeBtn, true));
    });
  }

  // Services Catalog Filter (1С, ЭДО, ТСД, Облако, CRM)
  function applySvcFilter(cat) {
    document.querySelectorAll('[data-svc-filter]').forEach((btn) => {
      btn.classList.toggle('is-active', btn.dataset.svcFilter === cat);
    });
    document.querySelectorAll('[data-svc-cat]').forEach((card) => {
      card.classList.toggle('is-hidden', cat !== 'all' && card.dataset.svcCat !== cat);
    });
  }

  document.querySelectorAll('[data-svc-filter]').forEach((btn) => {
    btn.addEventListener('click', () => applySvcFilter(btn.dataset.svcFilter));
  });

  // Hero Task Finder & Quick Chips
  function jumpToSolution(keyword) {
    const q = String(keyword || '').toLowerCase();
    let targetSelector = '#services-catalog';
    let svcFilter = 'all';

    if (q.includes('касс') || q.includes('фн') || q.includes('54') || q.includes('оборуд')) {
      targetSelector = '#hardware';
    } else if (q.includes('тариф') || q.includes('сопровож')) {
      targetSelector = '#tariffs';
    } else if (q.includes('тсд') || q.includes('склад') || q.includes('клеверенс')) {
      svcFilter = 'tsd';
    } else if (q.includes('эдо') || q.includes('маркиров') || q.includes('знак')) {
      svcFilter = 'kkt';
    } else if (q.includes('crm') || q.includes('битрикс') || q.includes('б24') || q.includes('аналит')) {
      svcFilter = 'crm';
    } else if (q.includes('внедр') || q.includes('доработ') || q.includes('отчет') || q.includes('отчёт') || q.includes('1с') || q.includes('1c')) {
      svcFilter = '1c';
    }

    if (targetSelector === '#services-catalog') {
      applySvcFilter(svcFilter);
    }
    const targetEl = document.querySelector(targetSelector);
    if (targetEl) {
      targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  const taskFinderForm = document.getElementById('taskFinderForm');
  if (taskFinderForm) {
    taskFinderForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = document.getElementById('taskFinderInput');
      jumpToSolution(input ? input.value : '');
    });
  }

  document.querySelectorAll('[data-quick-jump]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.getElementById('taskFinderInput');
      if (input) input.value = btn.textContent.trim();
      jumpToSolution(btn.dataset.quickJump + ' ' + btn.textContent);
    });
  });

  // Blog & Knowledge Base Article Modal
  const ARTICLES = {
    'blog-1': {
      badge: 'Блог • Маркировка и ККТ',
      title: 'Разрешительный режим на кассах 1С: что проверить до конца месяца',
      blocks: [
        ['1. Прошивка ККТ и драйвер', 'Проверьте, что касса АТОЛ / ШТРИХ-М работает на актуальном ФФД 1.2 и свежем драйвере в 1С, чтобы не блокировались чеки маркированных товаров.'],
        ['2. Локальный модуль Честный ЗНАК', 'Установите локальный модуль проверки кодов: при падении интернета касса продолжит пробивать чеки без зависания очереди.'],
        ['3. Тестовый чек перед сменой', 'Выполните проверку 1 кода DataMatrix в РМК 1С — это занимает 3 минуты и страхует от штрафов.'],
      ],
    },
    'blog-2': {
      badge: 'Блог • 1С + Битрикс24',
      title: 'Как мы убрали ручной перенос счетов между CRM и 1С:УНФ',
      blocks: [
        ['Проблема', 'Менеджеры тратили по 20–25 минут на ручное заведение контрагента и позиций в 1С после каждой заявки в Битрикс24.'],
        ['Решение Манасофт', 'Настроили двусторонний обмен: карточка сделки в Б24 автоматически создаёт заказ покупателя, резерв на складе и PDF-счёт в 1С:УНФ.'],
        ['Результат', 'Время выставления счёта сократилось до 2 минут, а менеджер видит реальную оплату прямо в CRM.'],
      ],
    },
    'blog-3': {
      badge: 'Блог • Склад и ТСД',
      title: 'Клеверенс или DataMobile: что выбрать для склада 1С на 3–10 ТСД',
      blocks: [
        ['Клеверенс (Склад 15)', 'Отлично подходит для быстрого старта в типовых 1С:УТ и УНФ, удобные готовые операции приёмки, отгрузки и инвентаризации.'],
        ['DataMobile', 'Выгодно для сложных сценариев адресного хранения и больших парков терминалов с гибкими лицензиями.'],
        ['Что делаем мы', 'Сравниваем оба варианта под вашу конфигурацию 1С и бюджет на бесплатном аудите за 30 минут.'],
      ],
    },
    'kb-1': {
      badge: 'База знаний • Чек-лист 54-ФЗ',
      title: 'Чек-лист подготовки кассы и 1С к разрешительному режиму',
      blocks: [
        ['Шаг 1', 'Обновить конфигурацию 1С (Розница / УТ / УНФ) до актуального релиза.'],
        ['Шаг 2', 'Проверить срок действия ФН и УКЭП, получить API-ключ в личном кабинете Честного ЗНАКа.'],
        ['Шаг 3', 'Включить проверку кодов в настройках маркировки 1С и проверить работу 2D-сканера в режиме эмуляции COM-порта.'],
      ],
    },
    'kb-2': {
      badge: 'База знаний • Склад и ТСД',
      title: 'Памятка: запуск адресного хранения в 1С без остановки отгрузок',
      blocks: [
        ['1. Зонирование', 'Разбейте склад на зоны и пронумеруйте ячейки на стеллажах штрихкодами до запуска ТСД.'],
        ['2. Пилотная группа', 'Запустите адресное хранение сначала на 1 зоне с самыми ходовыми SKU, обучив старших кладовщиков за 2 часа.'],
        ['3. Инвентаризация по зонам', 'Пересчитывайте ячейки по очереди на ТСД — отгрузки по остальным зонам не останавливаются.'],
      ],
    },
    'kb-3': {
      badge: 'База знаний • Битрикс24 + 1С',
      title: 'Гайд: сквозная воронка от Яндекс Директа до счёта в 1С',
      blocks: [
        ['1. Передача UTM и ClientID', 'Сайт сохраняет utm_campaign, yclid и _ym_uid в карточку лида Битрикс24.'],
        ['2. Резерв и счёт в 1С', 'По смене стадии сделки в Б24 создаётся Заказ клиента в 1С с автоматическим резервом остатков.'],
        ['3. Оффлайн-конверсии', 'После оплаты в 1С статус возвращается в Б24 и передаётся в Яндекс Метрику для обучения Директа.'],
      ],
    },
  };

  document.querySelectorAll('[data-open-article]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = ARTICLES[btn.dataset.openArticle];
      if (!item) return;
      document.getElementById('articleModalBadge').textContent = item.badge;
      document.getElementById('articleModalTitle').textContent = item.title;
      const body = document.getElementById('articleModalBody');
      body.innerHTML = '';
      item.blocks.forEach(([h, t]) => {
        const box = document.createElement('div');
        box.className = 'case-modal-box';
        const strong = document.createElement('strong');
        strong.textContent = h;
        box.appendChild(strong);
        box.appendChild(document.createTextNode(t));
        body.appendChild(box);
      });
      document.getElementById('articleModalCta').onclick = () => {
        closeAllModals();
        document.getElementById('leadModalSource').textContent = item.title;
        document.getElementById('leadModalServiceInput').value = item.badge;
        openModal('leadModal');
      };
      openModal('articleModal');
    });
  });

  // Floating Quick-Contact Widget
  const fabWidget = document.getElementById('fabWidget');
  const fabToggle = document.getElementById('fabToggle');
  const fabMenu = document.getElementById('fabMenu');
  if (fabWidget) {
    const syncFabVisibility = () => {
      fabWidget.classList.toggle('is-shown', window.scrollY > 240);
    };
    window.addEventListener('scroll', syncFabVisibility, { passive: true });
    syncFabVisibility();
  }
  if (fabToggle && fabMenu) {
    fabToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      const isHidden = fabMenu.hidden;
      fabMenu.hidden = !isHidden;
      fabToggle.setAttribute('aria-expanded', String(isHidden));
    });
    document.addEventListener('click', (e) => {
      if (!fabMenu.hidden && !fabMenu.contains(e.target) && e.target !== fabToggle) {
        fabMenu.hidden = true;
        fabToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Smooth 3D Pointer Parallax on Hero Stage (desktop only)
  const hero3dStage = document.getElementById('hero3dStage');
  if (hero3dStage && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
    hero3dStage.addEventListener('mousemove', (e) => {
      const rect = hero3dStage.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      hero3dStage.style.transform = `rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg)`;
    });
    hero3dStage.addEventListener('mouseleave', () => {
      hero3dStage.style.transform = 'rotateX(0deg) rotateY(0deg)';
    });
  }

  // Smooth Scroll Reveal Animations (safe fallback if IntersectionObserver unavailable)
  const revealTargets = document.querySelectorAll(
    '.editorial-card, .turnkey-card, .svc-item, .hw-card, .kb-card, .price-card, .service-card, .case-card, .arch-step, .wf-item'
  );
  if ('IntersectionObserver' in window && revealTargets.length > 0) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );
    revealTargets.forEach((el) => {
      el.classList.add('reveal-item');
      io.observe(el);
    });
  }

  // Hero SaaS UI Showcase tabs
  const uiTabs = document.querySelectorAll('[data-ui-tab]');
  const uiPanels = document.querySelectorAll('[data-ui-panel]');
  if (uiTabs.length > 0 && uiPanels.length > 0) {
    uiTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const target = tab.dataset.uiTab;
        uiTabs.forEach((t) => {
          const isMatch = t.dataset.uiTab === target;
          t.classList.toggle('is-active', isMatch);
          t.setAttribute('aria-selected', String(isMatch));
        });
        uiPanels.forEach((panel) => {
          panel.classList.toggle('is-active', panel.dataset.uiPanel === target);
        });
      });
    });
  }

  // Init
  applyIntent(state.intent);
})();
