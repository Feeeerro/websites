/* Area staff: ordini in tempo reale, prenotazioni, tavoli, utenti */
(function () {
  'use strict';
  const main = document.querySelector('.st-main');
  if (!main) return;

  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const CSRF = document.querySelector('meta[name="csrf"]').content;
  const IS_ADMIN = main.dataset.role === 'admin';
  const ME = Number(main.dataset.uid);
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
  const icon = (n) => '<svg class="i" aria-hidden="true"><use href="#i-' + n + '"/></svg>';
  const money = (c) => (c / 100).toLocaleString('it-IT', { minimumFractionDigits: 2 }) + ' €';
  const toast = (m) => window.fdsToast && window.fdsToast(m);
  const parseDate = (s) => new Date(String(s).replace(' ', 'T'));
  const store = {
    get(k) { try { return JSON.parse(localStorage.getItem(k)); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* ignorato */ } },
  };

  async function api(action, data, query = '') {
    const opts = { headers: { Accept: 'application/json' }, cache: 'no-store' };
    if (data) {
      opts.method = 'POST';
      opts.headers['Content-Type'] = 'application/json';
      opts.headers['X-CSRF'] = CSRF;
      opts.body = JSON.stringify(data);
    }
    const res = await fetch('/staff/api.php?action=' + action + query, opts);
    const out = await res.json().catch(() => ({ ok: false, error: 'Risposta non valida dal server' }));
    if (res.status === 401) { location.reload(); throw new Error(out.error); }
    if (!res.ok || !out.ok) throw new Error(out.error || 'Errore');
    return out;
  }

  /* ---------- Orologio ---------- */
  const clock = $('#st-clock');
  const tick = () => { clock.textContent = new Date().toLocaleString('it-IT', { weekday: 'long', hour: '2-digit', minute: '2-digit' }); };
  tick(); setInterval(tick, 20000);

  /* ---------- Tab ---------- */
  const tabs = $$('[role="tab"]');
  function selectTab(name, focus) {
    tabs.forEach((t) => {
      const on = t.dataset.tab === name;
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      $('#' + t.getAttribute('aria-controls')).hidden = !on;
      if (on && focus) t.focus();
    });
    history.replaceState(null, '', '#' + name);
    if (name === 'prenotazioni') loadReservations();
    if (name === 'tavoli') loadTables();
    if (name === 'staff') loadUsers();
  }
  tabs.forEach((t, i) => {
    t.addEventListener('click', () => selectTab(t.dataset.tab));
    t.addEventListener('keydown', (e) => {
      let j = null;
      if (e.key === 'ArrowRight') j = (i + 1) % tabs.length;
      if (e.key === 'ArrowLeft') j = (i - 1 + tabs.length) % tabs.length;
      if (e.key === 'Home') j = 0;
      if (e.key === 'End') j = tabs.length - 1;
      if (j !== null) { e.preventDefault(); selectTab(tabs[j].dataset.tab, true); }
    });
  });

  /* ---------- Dialog di conferma ---------- */
  const dlg = $('#confirm-dialog');
  function confirmBox(title, text, okLabel, withMessage) {
    return new Promise((resolve) => {
      $('#confirm-title').textContent = title;
      $('#confirm-text').textContent = text;
      $('#confirm-ok').textContent = okLabel || 'Conferma';
      $('#confirm-msg-wrap').hidden = !withMessage;
      $('#confirm-msg').value = '';
      dlg.returnValue = '';
      dlg.showModal();
      dlg.addEventListener('close', () => resolve(dlg.returnValue === 'ok' ? { message: $('#confirm-msg').value.trim() } : null), { once: true });
    });
  }

  /* ---------- Suono nuovi ordini ---------- */
  const soundBtn = $('#sound-toggle');
  let audioCtx = null;
  let soundOn = !!store.get('fds_sound');
  const setSound = (on) => {
    soundOn = on;
    store.set('fds_sound', on);
    soundBtn.setAttribute('aria-pressed', String(on));
    soundBtn.setAttribute('aria-label', on ? 'Disattiva avvisi sonori' : 'Attiva avvisi sonori');
    soundBtn.classList.toggle('is-on', on);
  };
  setSound(soundOn);
  function beep() {
    if (!soundOn) return;
    try {
      audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      [0, 0.18, 0.36].forEach((t, i) => {
        const o = audioCtx.createOscillator();
        const g = audioCtx.createGain();
        o.type = 'triangle';
        o.frequency.value = [880, 1175, 1568][i];
        g.gain.setValueAtTime(0.0001, audioCtx.currentTime + t);
        g.gain.exponentialRampToValueAtTime(0.35, audioCtx.currentTime + t + 0.02);
        g.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + t + 0.16);
        o.connect(g).connect(audioCtx.destination);
        o.start(audioCtx.currentTime + t);
        o.stop(audioCtx.currentTime + t + 0.18);
      });
    } catch (e) { /* audio non disponibile */ }
  }
  soundBtn.addEventListener('click', () => { setSound(!soundOn); if (soundOn) beep(); });

  /* ---------- Ordini ---------- */
  const board = $('#board');
  let knownIds = null;
  const newIds = new Set();
  let activeCol = store.get('fds_col') || 'ricevuto';
  const baseTitle = document.title;

  function setCol(col) {
    activeCol = col;
    store.set('fds_col', col);
    $$('[data-col]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.col === col)));
    $$('.board-col').forEach((c) => c.classList.toggle('is-shown', c.dataset.status === col));
  }
  $$('[data-col]').forEach((b) => b.addEventListener('click', () => setCol(b.dataset.col)));
  setCol(activeCol);

  const ago = (s) => {
    const m = Math.max(0, Math.round((Date.now() - parseDate(s).getTime()) / 60000));
    if (m < 1) return 'adesso';
    if (m < 60) return m + ' min fa';
    return Math.floor(m / 60) + ' h ' + (m % 60) + ' min fa';
  };

  const ACTIONS = {
    ricevuto: [['confermato', 'Conferma', 'btn-dark', 'check'], ['annullato', 'Annulla', 'btn-ghost', 'x']],
    confermato: [['servito', 'Servito', 'btn-dark', 'check'], ['ricevuto', 'Indietro', 'btn-ghost', 'chevron-left'], ['annullato', 'Annulla', 'btn-ghost', 'x']],
    servito: [['chiuso', 'Chiudi', 'btn-dark', 'receipt'], ['confermato', 'Indietro', 'btn-ghost', 'chevron-left']],
    chiuso: [['servito', 'Riapri', 'btn-ghost', 'refresh']],
    annullato: [['ricevuto', 'Ripristina', 'btn-ghost', 'refresh']],
  };

  function orderCard(o) {
    const items = o.items.map((i) =>
      '<li><span class="q">' + i.qty + '×</span><div><strong>' + esc(i.name) + '</strong>' +
      (i.removed.length ? '<div class="mod-line mod-minus">' + icon('minus') + 'senza ' + esc(i.removed.join(', ').toLowerCase()) + '</div>' : '') +
      (i.extras.length ? '<div class="mod-line mod-plus">' + icon('plus') + esc(i.extras.join(', ').toLowerCase()) + '</div>' : '') +
      (i.note ? '<div class="mod-line">' + icon('edit') + esc(i.note) + '</div>' : '') +
      '</div></li>').join('');
    const time = parseDate(o.created_at).toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' });
    const acts = (ACTIONS[o.status] || []).map(([to, label, cls, ic]) =>
      '<button type="button" class="btn btn-sm ' + cls + '" data-order="' + o.id + '" data-to="' + to + '">' + icon(ic) + label + '</button>').join('');
    return '<article class="order-card st-' + o.status + (newIds.has(o.id) ? ' is-new' : '') + '" data-id="' + o.id + '">' +
      '<header><div><span class="oc-table">' + esc(o.table) + '</span>' +
      '<span class="oc-meta">#' + o.id + ' · ' + time + ' · <span data-ago="' + esc(o.created_at) + '">' + ago(o.created_at) + '</span></span></div>' +
      (o.status === 'annullato' ? '<span class="status-pill s-annullato">Annullato</span>' : '') + '</header>' +
      (o.customer ? '<p class="oc-customer">' + icon('user') + esc(o.customer) + '</p>' : '') +
      '<ul class="oc-items">' + items + '</ul>' +
      (o.note ? '<p class="oc-note">' + icon('alert') + esc(o.note) + '</p>' : '') +
      '<footer><span class="oc-total">' + money(o.total) + '</span>' +
      (o.handled_by && o.status !== 'ricevuto' ? '<span class="oc-by">' + esc(o.handled_by) + '</span>' : '') + '</footer>' +
      '<div class="oc-actions">' + acts + '</div></article>';
  }

  function renderBoard(orders) {
    const cols = { ricevuto: [], confermato: [], servito: [], chiuso: [] };
    orders.forEach((o) => (cols[o.status === 'annullato' ? 'chiuso' : o.status] || []).push(o));
    cols.chiuso.reverse();
    Object.entries(cols).forEach(([st, list]) => {
      const col = $('.board-col[data-status="' + st + '"] .board-list', board);
      col.innerHTML = list.length ? list.map(orderCard).join('') : '<p class="board-empty">Nessun ordine</p>';
      $$('[data-count="' + st + '"]').forEach((b) => { b.textContent = list.length; });
    });
    const waiting = cols.ricevuto.length;
    const badge = $('#badge-ordini');
    badge.hidden = !waiting;
    badge.textContent = waiting;
    document.title = waiting ? '(' + waiting + ') Nuovi ordini · ' + baseTitle : baseTitle;
  }

  const live = $('#st-live');
  let pollTimer;
  async function poll() {
    clearTimeout(pollTimer);
    try {
      const data = await api('state');
      const ids = new Set(data.orders.filter((o) => o.status === 'ricevuto').map((o) => o.id));
      if (knownIds) {
        const fresh = [...ids].filter((id) => !knownIds.has(id));
        if (fresh.length) {
          fresh.forEach((id) => { newIds.add(id); setTimeout(() => { newIds.delete(id); $('.order-card[data-id="' + id + '"]')?.classList.remove('is-new'); }, 15000); });
          beep();
          if (navigator.vibrate) navigator.vibrate([120, 60, 120]);
          toast(fresh.length === 1 ? 'Nuovo ordine in arrivo!' : fresh.length + ' nuovi ordini in arrivo!');
        }
      }
      knownIds = ids;
      renderBoard(data.orders);
      const rb = $('#badge-prenotazioni');
      rb.hidden = !data.pending_reservations;
      rb.textContent = data.pending_reservations;
      live.classList.remove('is-error');
      live.querySelector('.st-live-text').textContent = 'Live';
    } catch (e) {
      live.classList.add('is-error');
      live.querySelector('.st-live-text').textContent = 'Offline';
    }
    pollTimer = setTimeout(poll, document.hidden ? 15000 : 4000);
  }
  document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
  setInterval(() => $$('[data-ago]').forEach((s) => { s.textContent = ago(s.dataset.ago); }), 30000);

  board.addEventListener('click', async (e) => {
    const b = e.target.closest('[data-order]');
    if (!b) return;
    const to = b.dataset.to;
    if (to === 'annullato') {
      const ok = await confirmBox('Annullare l\'ordine #' + b.dataset.order + '?', 'Il cliente vedrà l\'ordine come annullato sul suo telefono.', 'Annulla ordine');
      if (!ok) return;
    }
    b.disabled = true;
    try {
      const out = await api('order_status', { id: Number(b.dataset.order), status: to });
      if (out.table_freed) toast('Ordine chiuso · tavolo libero per la prossima comitiva');
      else toast({ confermato: 'Ordine confermato', servito: 'Ordine servito', chiuso: 'Ordine chiuso', annullato: 'Ordine annullato', ricevuto: 'Ordine riportato indietro' }[to] || 'Aggiornato');
      poll();
    } catch (err) { toast(err.message); b.disabled = false; }
  });

  /* ---------- Prenotazioni ---------- */
  let resScope = 'upcoming';
  const RES_LABEL = { in_attesa: ['Da confermare', 's-ricevuto'], confermata: ['Confermata', 's-servito'], rifiutata: ['Rifiutata', 's-annullato'] };
  const AREA = { indifferente: 'Indifferente', interno: 'Dentro', esterno: 'All\'aperto' };
  $$('[data-res]').forEach((b) => b.addEventListener('click', () => {
    resScope = b.dataset.res;
    $$('[data-res]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    loadReservations();
  }));
  async function loadReservations() {
    const list = $('#res-list');
    list.innerHTML = '<p class="muted">Caricamento…</p>';
    try {
      const { reservations } = await api('reservations', null, '&scope=' + resScope);
      if (!reservations.length) { list.innerHTML = '<p class="board-empty">Nessuna prenotazione da mostrare.</p>'; return; }
      const groups = {};
      reservations.forEach((r) => { (groups[r.res_date] = groups[r.res_date] || []).push(r); });
      list.innerHTML = Object.entries(groups).map(([date, rows]) => {
        const d = new Date(date + 'T12:00:00');
        const people = rows.filter((r) => r.status !== 'rifiutata').reduce((s, r) => s + r.people, 0);
        return '<section class="res-day"><h2 class="res-day-title">' + esc(d.toLocaleDateString('it-IT', { weekday: 'long', day: 'numeric', month: 'long' })) +
          '<span class="muted">' + rows.length + (rows.length === 1 ? ' prenotazione · ' : ' prenotazioni · ') + people + (people === 1 ? ' persona' : ' persone') + '</span></h2>' +
          rows.map((r) => {
            const [label, cls] = RES_LABEL[r.status] || [r.status, ''];
            const waNum = String(r.phone).replace(/\D/g, '').replace(/^(?!39)(3\d{8,9})$/, '39$1');
            return '<article class="res-card">' +
              '<div class="res-time">' + esc(r.res_time) + '</div>' +
              '<div class="res-body"><div class="res-head"><strong>' + esc(r.name) + '</strong><span class="status-pill ' + cls + '">' + label + '</span></div>' +
              '<p class="res-info">' + icon('users') + r.people + ' persone · ' + esc(AREA[r.area] || r.area) + '</p>' +
              '<p class="res-info"><a href="tel:' + esc(r.phone) + '">' + icon('phone') + esc(r.phone) + '</a> <a href="https://wa.me/' + waNum + '" target="_blank" rel="noopener">' + icon('whatsapp') + 'WhatsApp</a> <a href="mailto:' + esc(r.email) + '">' + icon('mail') + esc(r.email) + '</a></p>' +
              (r.notes ? '<p class="oc-note">' + icon('edit') + esc(r.notes) + '</p>' : '') +
              (r.handled_by ? '<p class="oc-by">Gestita da ' + esc(r.handled_by) + '</p>' : '') +
              '</div><div class="res-actions">' +
              (r.status !== 'confermata' ? '<button type="button" class="btn btn-dark btn-sm" data-res-id="' + r.id + '" data-res-to="confermata">' + icon('check') + 'Conferma</button>' : '') +
              (r.status !== 'rifiutata' ? '<button type="button" class="btn btn-outline btn-sm" data-res-id="' + r.id + '" data-res-to="rifiutata">' + icon('x') + 'Rifiuta</button>' : '') +
              '</div></article>';
          }).join('') + '</section>';
      }).join('');
    } catch (e) { list.innerHTML = '<p class="error-text">' + esc(e.message) + '</p>'; }
  }
  $('#res-list').addEventListener('click', async (e) => {
    const b = e.target.closest('[data-res-id]');
    if (!b) return;
    const to = b.dataset.resTo;
    const ok = await confirmBox(
      to === 'confermata' ? 'Confermare la prenotazione?' : 'Rifiutare la prenotazione?',
      to === 'confermata' ? 'Il cliente riceverà una email di conferma.' : 'Il cliente riceverà una email che lo avvisa che non c\'è disponibilità.',
      to === 'confermata' ? 'Conferma e invia email' : 'Rifiuta e invia email', true);
    if (!ok) return;
    try {
      const out = await api('reservation_status', { id: Number(b.dataset.resId), status: to, message: ok.message });
      toast(out.mailed ? 'Fatto: email inviata al cliente' : 'Prenotazione aggiornata');
      loadReservations(); poll();
    } catch (err) { toast(err.message); }
  });

  /* ---------- Tavoli ---------- */
  async function loadTables() {
    const list = $('#tables-list');
    try {
      const { tables } = await api('tables');
      if (!tables.length) { list.innerHTML = '<p class="board-empty">Nessun tavolo: aggiungine uno.</p>'; return; }
      list.innerHTML = tables.map((t) => {
        const o = t.open || {};
        const count = ['ricevuto', 'confermato', 'servito'].reduce((s, k) => s + (o[k] ? o[k].n : 0), 0);
        const total = ['ricevuto', 'confermato', 'servito'].reduce((s, k) => s + (o[k] ? o[k].t : 0), 0);
        return '<article class="table-card' + (t.active ? '' : ' is-off') + '">' +
          '<header><h3>' + esc(t.name) + '</h3>' + (t.active ? '' : '<span class="status-pill s-chiuso">Disattivato</span>') + '</header>' +
          '<p class="table-open">' + (count ? '<strong>' + count + (count === 1 ? ' ordine aperto' : ' ordini aperti') + '</strong> · ' + money(total) : '<span class="muted">Nessun ordine aperto</span>') +
          (t.bill ? '<br>Conto comitiva attuale: <strong>' + money(t.bill.t) + '</strong> <span class="muted">(' + t.bill.n + (t.bill.n === 1 ? ' ordine' : ' ordini') + ')</span>' : '<br><span class="muted">Tavolo libero</span>') + '</p>' +
          '<div class="table-link"><code>' + esc(t.url) + '</code><button type="button" class="st-icon-btn" data-copy="' + esc(t.url) + '" aria-label="Copia link ' + esc(t.name) + '">' + icon('copy') + '</button></div>' +
          '<div class="table-actions">' +
          (t.bill ? '<button type="button" class="btn btn-dark btn-sm" data-tbl="close" data-id="' + t.id + '" data-name="' + esc(t.name) + '" data-pending="' + ((o.ricevuto ? o.ricevuto.n : 0) + (o.confermato ? o.confermato.n : 0)) + '">' + icon('receipt') + 'Chiudi conto e libera</button>' : '') +
          '<a class="btn btn-outline btn-sm" href="' + esc(t.url) + '" target="_blank" rel="noopener">' + icon('external') + 'Apri</a>' +
          '<button type="button" class="btn btn-ghost btn-sm" data-tbl="rename" data-id="' + t.id + '" data-name="' + esc(t.name) + '">' + icon('edit') + 'Rinomina</button>' +
          '<button type="button" class="btn btn-ghost btn-sm" data-tbl="toggle" data-id="' + t.id + '">' + (t.active ? 'Disattiva' : 'Attiva') + '</button>' +
          '<button type="button" class="btn btn-ghost btn-sm" data-tbl="regen" data-id="' + t.id + '" data-name="' + esc(t.name) + '">' + icon('refresh') + 'Nuovo link</button>' +
          (IS_ADMIN ? '<button type="button" class="btn btn-ghost btn-sm danger" data-tbl="delete" data-id="' + t.id + '" data-name="' + esc(t.name) + '">' + icon('trash') + 'Elimina</button>' : '') +
          '</div></article>';
      }).join('');
    } catch (e) { list.innerHTML = '<p class="error-text">' + esc(e.message) + '</p>'; }
  }
  $('#tables-list').addEventListener('click', async (e) => {
    const c = e.target.closest('[data-copy]');
    if (c) {
      try { await navigator.clipboard.writeText(c.dataset.copy); toast('Link copiato'); }
      catch (err) { window.prompt('Copia il link:', c.dataset.copy); }
      return;
    }
    const b = e.target.closest('[data-tbl]');
    if (!b) return;
    const id = Number(b.dataset.id);
    try {
      if (b.dataset.tbl === 'rename') {
        const name = window.prompt('Nuovo nome per ' + b.dataset.name + ':', b.dataset.name);
        if (!name || !name.trim()) return;
        await api('table_save', { id, name: name.trim() });
      } else if (b.dataset.tbl === 'toggle') {
        await api('table_toggle', { id });
      } else if (b.dataset.tbl === 'regen') {
        if (!await confirmBox('Generare un nuovo link per ' + b.dataset.name + '?', 'Il vecchio QR code smetterà di funzionare: dovrai stamparne uno nuovo.', 'Genera nuovo link')) return;
        await api('table_regen', { id });
      } else if (b.dataset.tbl === 'delete') {
        if (!await confirmBox('Eliminare ' + b.dataset.name + '?', 'Il tavolo e il suo QR code verranno eliminati. Lo storico degli ordini resta.', 'Elimina')) return;
        await api('table_delete', { id });
      } else if (b.dataset.tbl === 'close') {
        const pending = Number(b.dataset.pending || 0);
        if (!await confirmBox('Chiudere il conto di ' + b.dataset.name + '?',
          'Gli ordini serviti passano a "chiuso" e il tavolo viene liberato: chi si siede dopo non vedrà gli ordini di questa comitiva. Fallo dopo il pagamento in cassa.' +
          (pending ? ' Attenzione: ci sono ancora ' + pending + ' ordini non serviti, che resteranno aperti.' : ''), 'Chiudi conto e libera')) return;
        const out = await api('table_close', { table_id: id });
        toast(b.dataset.name + ' libero · ' + out.closed + (out.closed === 1 ? ' ordine chiuso' : ' ordini chiusi'));
        poll();
      }
      loadTables();
    } catch (err) { toast(err.message); }
  });
  $('#table-add').addEventListener('submit', async (e) => {
    e.preventDefault();
    const inp = $('#new-table');
    if (!inp.value.trim()) return;
    try { await api('table_save', { name: inp.value.trim() }); inp.value = ''; toast('Tavolo aggiunto'); loadTables(); }
    catch (err) { toast(err.message); }
  });

  /* ---------- Utenti (admin) ---------- */
  const userForm = $('#user-form');
  async function loadUsers() {
    if (!IS_ADMIN) return;
    const list = $('#users-list');
    try {
      const { users } = await api('users');
      list.innerHTML = users.map((u) =>
        '<div class="user-row' + (u.active ? '' : ' is-off') + '"><div><strong>' + esc(u.name) + '</strong> <span class="muted">@' + esc(u.username) + '</span><br>' +
        '<span class="status-pill ' + (u.role === 'admin' ? 's-confermato' : 's-chiuso') + '">' + (u.role === 'admin' ? 'Amministratore' : 'Staff') + '</span>' +
        (u.active ? '' : ' <span class="status-pill s-annullato">Disattivato</span>') +
        '<span class="muted" style="font-size:.8rem;margin-left:6px">' + (u.last_login ? 'Ultimo accesso ' + parseDate(u.last_login).toLocaleString('it-IT', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' }) : 'Mai entrato') + '</span></div>' +
        '<div class="user-actions"><button type="button" class="btn btn-ghost btn-sm" data-user="edit" data-u=\'' + esc(JSON.stringify(u)) + '\'>' + icon('edit') + 'Modifica</button>' +
        (u.id !== ME ? '<button type="button" class="btn btn-ghost btn-sm" data-user="toggle" data-id="' + u.id + '">' + (u.active ? 'Disattiva' : 'Attiva') + '</button>' +
          '<button type="button" class="btn btn-ghost btn-sm danger" data-user="delete" data-id="' + u.id + '" data-name="' + esc(u.name) + '">' + icon('trash') + 'Elimina</button>' : '') +
        '</div></div>').join('');
    } catch (e) { list.innerHTML = '<p class="error-text">' + esc(e.message) + '</p>'; }
  }
  if (IS_ADMIN && userForm) {
    $('#users-list').addEventListener('click', async (e) => {
      const b = e.target.closest('[data-user]');
      if (!b) return;
      try {
        if (b.dataset.user === 'edit') {
          const u = JSON.parse(b.dataset.u);
          userForm.elements.id.value = u.id;
          userForm.elements.name.value = u.name;
          userForm.elements.username.value = u.username;
          userForm.elements.password.value = '';
          userForm.querySelector('[name="role"][value="' + u.role + '"]').checked = true;
          $('#user-form-title').textContent = 'Modifica: ' + u.name;
          userForm.elements.name.focus();
          return;
        }
        if (b.dataset.user === 'toggle') await api('user_toggle', { id: Number(b.dataset.id) });
        if (b.dataset.user === 'delete') {
          if (!await confirmBox('Eliminare l\'account di ' + b.dataset.name + '?', 'La persona non potrà più accedere all\'area staff.', 'Elimina account')) return;
          await api('user_delete', { id: Number(b.dataset.id) });
        }
        loadUsers();
      } catch (err) { toast(err.message); }
    });
    userForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const err = $('#user-error');
      err.textContent = '';
      const f = userForm.elements;
      try {
        await api('user_save', { id: Number(f.id.value) || 0, name: f.name.value, username: f.username.value, password: f.password.value, role: userForm.querySelector('[name="role"]:checked').value });
        toast('Account salvato');
        userForm.reset();
        loadUsers();
      } catch (ex) { err.textContent = ex.message; }
    });
    userForm.addEventListener('reset', () => { setTimeout(() => { userForm.elements.id.value = ''; $('#user-form-title').textContent = 'Nuovo account'; }); });
  }

  /* ---------- Profilo ---------- */
  $('#pass-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const err = $('#pass-error');
    err.textContent = '';
    const f = e.target.elements;
    try {
      await api('password', { current: f.current.value, new: f.new.value });
      e.target.reset();
      toast('Password aggiornata');
    } catch (ex) { err.textContent = ex.message; }
  });

  /* ---------- Avvio ---------- */
  const start = location.hash.slice(1);
  if (start && tabs.some((t) => t.dataset.tab === start)) selectTab(start);
  poll();
})();
