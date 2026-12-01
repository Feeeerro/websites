/* Modulo di prenotazione: orari dinamici, validazione accessibile, invio email o WhatsApp */
(function () {
  'use strict';
  const form = document.getElementById('booking-form');
  if (!form) return;

  const slotsByDow = JSON.parse(form.dataset.slots || '{}');
  const f = (n) => form.elements[n];
  const dateEl = f('date');
  const timeEl = f('time');
  const peopleEl = f('people');
  const summary = document.getElementById('error-summary');
  const btnSubmit = document.getElementById('btn-submit');
  const btnWa = document.getElementById('btn-wa');
  const DAYS = ['domenica', 'lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato'];

  const toMin = (t) => { const [h, m] = t.split(':').map(Number); let v = h * 60 + m; if (v < 360) v += 1440; return v; };

  function fillSlots() {
    const v = dateEl.value;
    timeEl.innerHTML = '';
    if (!v) {
      timeEl.disabled = true;
      timeEl.add(new Option('Scegli prima il giorno', ''));
      return;
    }
    const d = new Date(v + 'T12:00:00');
    let slots = slotsByDow[d.getDay()] || [];
    const now = new Date();
    const isToday = v === [now.getFullYear(), String(now.getMonth() + 1).padStart(2, '0'), String(now.getDate()).padStart(2, '0')].join('-');
    if (isToday) {
      let nowMin = now.getHours() * 60 + now.getMinutes();
      if (nowMin < 360) nowMin += 1440;
      slots = slots.filter((s) => toMin(s) >= nowMin + 30);
    }
    if (!slots.length) {
      timeEl.disabled = true;
      timeEl.add(new Option(isToday ? 'Nessun orario disponibile oggi' : 'Siamo chiusi di ' + DAYS[d.getDay()], ''));
      return;
    }
    timeEl.disabled = false;
    timeEl.add(new Option('Scegli un orario', ''));
    slots.forEach((s) => timeEl.add(new Option(s, s)));
  }
  dateEl.addEventListener('change', () => { fillSlots(); validateField('date'); });

  form.querySelectorAll('[data-step]').forEach((b) => b.addEventListener('click', () => {
    const n = Math.max(1, Math.min(500, (parseInt(peopleEl.value, 10) || 0) + Number(b.dataset.step)));
    peopleEl.value = n;
    validateField('people');
  }));

  /* ---------- Validazione ---------- */
  const rules = {
    name: (v) => v.trim().length >= 2 || 'Inserisci nome e cognome.',
    phone: (v) => /^[+\d][\d\s./-]{5,}$/.test(v.trim()) || 'Inserisci un numero di telefono valido.',
    email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || 'Inserisci un indirizzo email valido (es. nome@email.it).',
    date: (v) => {
      if (!v) return 'Scegli il giorno.';
      if (v < dateEl.min) return 'Scegli una data da oggi in poi.';
      if (v > dateEl.max) return 'Puoi prenotare fino al ' + new Date(dateEl.max).toLocaleDateString('it-IT') + '.';
      return true;
    },
    time: (v) => !!v || (timeEl.disabled ? 'Il giorno scelto non ha orari disponibili: scegline un altro.' : 'Scegli un orario.'),
    people: (v) => (parseInt(v, 10) >= 1) || 'Indica quante persone siete.',
    privacy: () => f('privacy').checked || 'Per inviare la richiesta serve il consenso privacy.',
  };
  const labels = { name: 'Nome e cognome', phone: 'Telefono', email: 'Email', date: 'Giorno', time: 'Orario', people: 'Numero di persone', privacy: 'Consenso privacy' };

  function validateField(name) {
    const el = f(name);
    const res = rules[name](el.value);
    const err = document.getElementById('e-' + name);
    if (res === true) {
      el.removeAttribute('aria-invalid');
      if (err) err.textContent = '';
      return true;
    }
    el.setAttribute('aria-invalid', 'true');
    if (err) err.innerHTML = '<svg class="i" aria-hidden="true"><use href="#i-alert"/></svg>' + res;
    return res;
  }

  function validate(fields) {
    const errors = [];
    fields.forEach((n) => { const r = validateField(n); if (r !== true) errors.push([n, r]); });
    const ul = summary.querySelector('ul');
    ul.innerHTML = '';
    if (errors.length) {
      errors.forEach(([n, msg]) => {
        const li = document.createElement('li');
        const a = document.createElement('a');
        a.href = '#' + f(n).id;
        a.textContent = labels[n] + ': ' + msg;
        a.addEventListener('click', (e) => { e.preventDefault(); f(n).focus(); });
        li.appendChild(a);
        ul.appendChild(li);
      });
      summary.hidden = false;
      summary.focus();
      return false;
    }
    summary.hidden = true;
    return true;
  }

  ['name', 'phone', 'email', 'people'].forEach((n) => {
    f(n).addEventListener('blur', () => { if (f(n).value) validateField(n); });
    f(n).addEventListener('input', () => { if (f(n).getAttribute('aria-invalid')) validateField(n); });
  });
  timeEl.addEventListener('change', () => validateField('time'));
  f('privacy').addEventListener('change', () => validateField('privacy'));

  const area = () => (form.querySelector('[name="area"]:checked') || {}).value || 'indifferente';
  const prettyDate = (v) => new Date(v + 'T12:00:00').toLocaleDateString('it-IT', { weekday: 'long', day: 'numeric', month: 'long' });

  function setLoading(btn, on, label) {
    btn.disabled = on;
    btn.classList.toggle('is-loading', on);
    if (on) { btn.dataset.label = btn.innerHTML; btn.innerHTML = '<span class="spinner" aria-hidden="true"></span>' + label; }
    else if (btn.dataset.label) btn.innerHTML = btn.dataset.label;
  }

  /* ---------- Invio via email (salvato anche nell'area riservata) ---------- */
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!validate(['name', 'phone', 'email', 'date', 'time', 'people', 'privacy'])) return;
    setLoading(btnSubmit, true, 'Invio in corso…');
    try {
      const res = await fetch('/api/prenota.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          name: f('name').value, phone: f('phone').value, email: f('email').value,
          date: dateEl.value, time: timeEl.value, people: peopleEl.value, area: area(),
          notes: f('notes').value, privacy: f('privacy').checked, website: f('website').value,
        }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) throw new Error(data.error || 'Errore imprevisto. Riprova o chiamaci.');
      const ok = document.getElementById('booking-success');
      document.getElementById('success-text').textContent =
        'Grazie ' + f('name').value.split(' ')[0] + '! Richiesta per ' + peopleEl.value + ' persone, ' + prettyDate(dateEl.value) +
        ' alle ' + timeEl.value + '. Ti abbiamo inviato una email di riepilogo a ' + f('email').value + ': riceverai la conferma appena controlliamo la disponibilità.';
      form.hidden = true;
      ok.hidden = false;
      ok.focus();
      ok.scrollIntoView({ block: 'center' });
    } catch (err) {
      const ul = summary.querySelector('ul');
      ul.innerHTML = '';
      const li = document.createElement('li');
      li.textContent = err.message;
      ul.appendChild(li);
      summary.querySelector('strong').textContent = 'Non siamo riusciti a inviare la prenotazione:';
      summary.hidden = false;
      summary.focus();
    } finally {
      setLoading(btnSubmit, false);
    }
  });

  /* ---------- Invio su WhatsApp (messaggio precompilato) ---------- */
  btnWa.addEventListener('click', () => {
    summary.querySelector('strong').textContent = 'Controlla questi campi:';
    if (!validate(['name', 'date', 'time', 'people'])) return;
    const lines = [
      'Ciao! Vorrei prenotare un tavolo 🍔',
      '',
      '👤 Nome: ' + f('name').value.trim(),
      '📅 Giorno: ' + prettyDate(dateEl.value),
      '🕗 Orario: ' + timeEl.value,
      '👥 Persone: ' + peopleEl.value,
      '📍 Posto: ' + ({ indifferente: 'indifferente', interno: 'dentro', esterno: 'all\'aperto' })[area()],
    ];
    if (f('phone').value.trim()) lines.push('📞 Telefono: ' + f('phone').value.trim());
    if (f('notes').value.trim()) lines.push('📝 Note: ' + f('notes').value.trim());
    window.open('https://wa.me/' + form.dataset.wa + '?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
  });
})();
