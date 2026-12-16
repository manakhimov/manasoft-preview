(() => {
  'use strict';

  const cfg = window.MANASOFT_CONFIG || {};
  const AJAX_URL = cfg.ajaxUrl || '/local/ajax/lead.php';
  const METRIKA_ID = Number(cfg.metrikaId || 0);

  const ECO_NODES = {
    '1c': {
      title: '1С:Предприятие — единое ядро учёта без ручного переноса',
      desc: 'Настройка УТ, УНФ, БП или Розницы, перенос остатков, автоматический обмен с сайтом, банками и маркетплейсами.',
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

  function getCookie(name) {
    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
    return match ? decodeURIComponent(match[2]) : '';
  }

  function fireMetrikaGoal(goalName, params) {
    if (METRIKA_ID > 0 && typeof window.ym === 'function') {
      try {
        window.ym(METRIKA_ID, 'reachGoal', goalName, params || {});
      } catch (_) {
        // Не блокируем отправку формы при сбое счётчика
      }
    }
  }

  // Интерактивная схема экосистемы
  function selectEcoNode(nodeKey) {
    const data = ECO_NODES[nodeKey] || ECO_NODES['1c'];
    const titleEl = document.getElementById('ecoTitle');
    if (!titleEl) return;

    titleEl.textContent = data.title;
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

  document.querySelectorAll('.eco-tab, .svg-node').forEach((el) => {
    el.addEventListener('click', () => selectEcoNode(el.dataset.node));
  });

  if (cfg.defaultEcoNode) {
    selectEcoNode(cfg.defaultEcoNode);
  }

  // Калькулятор стоимости
  const calcWidget = document.getElementById('calcWidget');
  const calcState = {
    step: 1,
    direction: cfg.defaultCalcDirection || '1c',
    directionLabel: '1С:Предприятие',
    scale: 's',
    scaleLabel: 'до 5 пользователей',
    stage: 'new',
    stageLabel: 'Запуск с нуля',
    priceText: 'от 33 000 до 63 000 ₽',
    timeText: '5–10 рабочих дней',
  };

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
    if (!calcWidget) return;
    const [minB, maxB] = calcBasePrices[calcState.direction] || [30000, 60000];
    const mult = (scaleMult[calcState.scale] || 1) * (stageMult[calcState.stage] || 1);
    const minPrice = Math.round((minB * mult) / 1000) * 1000;
    const maxPrice = Math.round((maxB * mult) / 1000) * 1000;

    calcState.priceText =
      calcState.stage === 'sla'
        ? `от ${minPrice.toLocaleString('ru-RU')} ₽ / мес`
        : `от ${minPrice.toLocaleString('ru-RU')} до ${maxPrice.toLocaleString('ru-RU')} ₽`;
    calcState.timeText = calcState.stage === 'sla' ? 'Старт поддержки за 1 день' : stageDays[calcState.scale];

    document.getElementById('calcPriceResult').textContent = calcState.priceText;
    document.getElementById('calcTimeResult').textContent = calcState.timeText;
    document.getElementById('calcSummaryText').textContent =
      `${calcState.directionLabel} • ${calcState.scaleLabel} • ${calcState.stageLabel}`;
  }

  function goToCalcStep(stepNum) {
    if (!calcWidget) return;
    calcState.step = stepNum;
    calcWidget.querySelectorAll('.calc-step').forEach((step) => {
      step.classList.toggle('is-active', Number(step.dataset.step) === stepNum);
    });
    calcWidget.querySelectorAll('#calcStepsIndicator span').forEach((dot) => {
      const n = Number(dot.dataset.stepDot);
      dot.classList.toggle('is-active', n === stepNum);
      dot.classList.toggle('is-done', n < stepNum);
    });
    const fill = document.getElementById('calcProgressFill');
    if (fill) fill.style.width = `${stepNum * 25}%`;
    if (stepNum === 4) updateCalcEstimate();
  }

  if (calcWidget) {
    const preselectedBtn = calcWidget.querySelector(`.calc-option[data-field="direction"][data-value="${calcState.direction}"]`);
    if (preselectedBtn) {
      preselectedBtn.parentElement.querySelectorAll('.calc-option').forEach((b) => b.classList.remove('is-selected'));
      preselectedBtn.classList.add('is-selected');
      calcState.directionLabel = preselectedBtn.dataset.label || calcState.directionLabel;
    }

    calcWidget.querySelectorAll('.calc-option').forEach((btn) => {
      btn.addEventListener('click', () => {
        const field = btn.dataset.field;
        btn.parentElement.querySelectorAll('.calc-option').forEach((b) => b.classList.remove('is-selected'));
        btn.classList.add('is-selected');
        calcState[field] = btn.dataset.value;
        calcState[`${field}Label`] = btn.dataset.label;
      });
    });

    calcWidget.querySelectorAll('[data-calc-next]').forEach((btn) => {
      btn.addEventListener('click', () => goToCalcStep(Number(btn.dataset.calcNext)));
    });
    calcWidget.querySelectorAll('[data-calc-prev]').forEach((btn) => {
      btn.addEventListener('click', () => goToCalcStep(Number(btn.dataset.calcPrev)));
    });
  }

  // Фильтр кейсов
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

  // Модальные окна
  function openModal(id) {
    const el = document.getElementById(id);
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

  document.querySelectorAll('[data-open-lead]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const serviceName = btn.dataset.openLead || 'Консультация';
      const sourceEl = document.getElementById('leadModalSource');
      const inputEl = document.getElementById('leadModalServiceInput');
      if (sourceEl) sourceEl.textContent = serviceName;
      if (inputEl) inputEl.value = serviceName;
      openModal('leadModal');
    });
  });

  document.querySelectorAll('[data-case-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const badge = btn.dataset.badge || 'Кейс';
      const title = btn.dataset.title || '';
      const task = btn.dataset.task || '';
      const solution = btn.dataset.solution || '';
      const result = btn.dataset.result || '';

      document.getElementById('caseModalBadge').textContent = badge;
      document.getElementById('caseModalTitle').textContent = title;
      const body = document.getElementById('caseModalBody');
      body.innerHTML = '';

      [
        ['Задача клиента', task],
        ['Что внедрили', solution],
        ['Измеримый результат', result],
      ].forEach(([heading, text]) => {
        const box = document.createElement('div');
        box.className = 'case-modal-box';
        const strong = document.createElement('strong');
        strong.textContent = heading;
        box.appendChild(strong);
        box.appendChild(document.createTextNode(text));
        body.appendChild(box);
      });

      document.getElementById('caseModalCta').onclick = () => {
        closeAllModals();
        document.getElementById('leadModalSource').textContent = `Похожий проект: ${badge}`;
        document.getElementById('leadModalServiceInput').value = badge;
        openModal('leadModal');
      };
      openModal('caseModal');
    });
  });

  // FAQ аккордеон на посадочных страницах
  document.querySelectorAll('.faq-item__btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      if (item) item.classList.toggle('is-open');
    });
  });

  // Мобильное меню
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

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeAllModals();
      closeMobileDrawer();
    }
  });

  // Мягкая маска телефона (не мешает Backspace)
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

  // Единый обработчик форм -> /local/ajax/lead.php
  const closeToastBtn = document.getElementById('closeToastBtn');
  if (closeToastBtn) {
    closeToastBtn.addEventListener('click', () => {
      document.getElementById('successToast').hidden = true;
    });
  }

  document.querySelectorAll('[data-lead-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(form);
      if (fd.get('website')) return;

      const phone = String(fd.get('phone') || '').trim();
      if (phone.replace(/\D/g, '').length < 10) {
        alert('Пожалуйста, укажите корректный номер телефона.');
        return;
      }

      const source = form.dataset.source || 'Форма сайта';
      const isCalc = form.id === 'calcLeadForm';
      const payload = {
        sessid: cfg.sessid || '',
        name: String(fd.get('name') || 'Клиент с сайта').trim() || 'Клиент с сайта',
        phone,
        channel: String(fd.get('channel') || 'Звонок'),
        service: String(fd.get('service') || (isCalc ? calcState.directionLabel : 'Консультация')),
        comment: String(fd.get('comment') || '').trim(),
        source,
        quizSummary: isCalc
          ? `${calcState.directionLabel} | ${calcState.scaleLabel} | ${calcState.stageLabel} | Оценка: ${calcState.priceText}`
          : '',
        utm: cfg.utm || {},
        ymClientId: getCookie('_ym_uid'),
        pageUrl: window.location.href,
      };

      const submitBtn = form.querySelector('button[type="submit"]');
      const origText = submitBtn.textContent;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Отправка...';

      try {
        const res = await fetch(AJAX_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Не удалось отправить заявку');
        }

        fireMetrikaGoal(isCalc ? 'calc_lead_submit' : 'lead_form_submit', {
          source,
          channel: payload.channel,
        });

        form.reset();
        closeAllModals();

        const leadNum = data.b24LeadId ? `Б24 #${data.b24LeadId}` : `ИБ #${data.leadElementId || 'принята'}`;
        document.getElementById('toastTitle').textContent = `Заявка (${leadNum}) успешно отправлена`;
        document.getElementById('toastDesc').textContent = `Мы свяжемся через ${payload.channel} в ближайшее время.`;
        document.getElementById('successToast').hidden = false;
      } catch (err) {
        alert(err.message || 'Ошибка отправки. Позвоните нам: +7 (921) 566-68-71');
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = origText;
      }
    });
  });
})();
