/* Invio generico di moduli con validazione accessibile (es. Lavora con noi) */
(function () {
  'use strict';
  document.querySelectorAll('form[data-ajax-form]').forEach((form) => {
    const summary = form.querySelector('.error-summary');
    const fields = Array.from(form.querySelectorAll('[required]'));

    const msgFor = (el) => {
      const v = el.validity;
      if (el.type === 'checkbox') return 'Questo consenso è obbligatorio.';
      if (v.valueMissing) return 'Campo obbligatorio.';
      if (v.typeMismatch && el.type === 'email') return 'Inserisci un indirizzo email valido.';
      if (v.tooShort) return 'Testo troppo breve (minimo ' + el.minLength + ' caratteri).';
      return 'Valore non valido.';
    };
    const check = (el) => {
      const err = el.closest('.field').querySelector('.error-text');
      if (el.checkValidity()) { el.removeAttribute('aria-invalid'); if (err) err.textContent = ''; return true; }
      el.setAttribute('aria-invalid', 'true');
      if (err) { err.id = err.id || el.id + '-err'; err.textContent = msgFor(el); el.setAttribute('aria-describedby', ((el.getAttribute('aria-describedby') || '') + ' ' + err.id).trim()); }
      return false;
    };
    fields.forEach((el) => el.addEventListener('blur', () => { if (el.value || el.getAttribute('aria-invalid')) check(el); }));

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const bad = fields.filter((el) => !check(el));
      const ul = summary.querySelector('ul');
      ul.innerHTML = '';
      if (bad.length) {
        bad.forEach((el) => {
          const li = document.createElement('li');
          const a = document.createElement('a');
          a.href = '#' + (el.id || '');
          a.textContent = (el.dataset.label || el.name) + ': ' + msgFor(el);
          a.addEventListener('click', (ev) => { ev.preventDefault(); el.focus(); });
          li.appendChild(a); ul.appendChild(li);
        });
        summary.hidden = false; summary.focus();
        return;
      }
      summary.hidden = true;
      const btn = form.querySelector('[type="submit"]');
      const label = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner" aria-hidden="true"></span>Invio in corso…';
      try {
        const data = Object.fromEntries(new FormData(form).entries());
        data.privacy = !!form.querySelector('[name="privacy"]')?.checked;
        const res = await fetch(form.getAttribute('action'), {
          method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify(data),
        });
        const out = await res.json().catch(() => ({}));
        if (!res.ok || !out.ok) throw new Error(out.error || 'Errore imprevisto, riprova.');
        const ok = form.parentElement.querySelector('.success-panel');
        form.hidden = true; ok.hidden = false; ok.focus();
      } catch (err) {
        const li = document.createElement('li'); li.textContent = err.message; ul.appendChild(li);
        summary.hidden = false; summary.focus();
      } finally {
        btn.disabled = false; btn.innerHTML = label;
      }
    });
  });
})();
