/* Ordinazione dal tavolo: carrello, personalizzazione piatti, invio e stato in tempo reale */
(function () {
  'use strict';
  const main = document.querySelector('.oa-main');
  if (!main) return;

  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const TABLE = main.dataset.table;
  const MENU = window.FDS_MENU || [];
  const ITEMS = {};
  MENU.forEach((c) => c.items.forEach((i) => { ITEMS[i.id] = i; }));

  const money = (c) => (c / 100).toLocaleString('it-IT', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
  const icon = (n) => '<svg class="i" aria-hidden="true"><use href="#i-' + n + '"/></svg>';

  /* ---------- Stato persistente (per tavolo) ---------- */
  const KEY_CART = 'fds_cart_' + TABLE;
  const KEY_ORDERS = 'fds_orders_' + TABLE;
  const load = (k, d) => { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch (e) { return d; } };
  const save = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* ignorato */ } };

  const KEY_SESSION = 'fds_session_' + TABLE;
  let cart = load(KEY_CART, []).filter((l) => ITEMS[l.id]);
  // ordini delle ultime 12 ore
  let myOrders = load(KEY_ORDERS, []).filter((o) => Date.now() - o.ts < 12 * 3600 * 1000);
  let orderData = {};

  /* Comitiva (sessione del tavolo): se è cambiata dall'ultima visita, questo telefono
     appartiene a una comitiva precedente → si riparte da zero. */
  let session = main.dataset.session || '';
  if (load(KEY_SESSION, '') !== session) {
    myOrders = [];
    cart = [];
    save(KEY_ORDERS, myOrders);
    save(KEY_CART, cart);
    save(KEY_SESSION, session);
  }
  function endSession(newSession, notify) {
    const had = myOrders.length > 0;
    session = newSession;
    save(KEY_SESSION, session);
    myOrders = [];
    orderData = {};
    cart = [];
    save(KEY_ORDERS, myOrders);
    save(KEY_CART, cart);
    renderCart();
    renderOrders();
    if (ordersSheet.open) ordersSheet.close();
    if (had && notify && window.fdsToast) window.fdsToast('Conto chiuso: grazie della visita, a presto!');
  }

  const unitPrice = (l) => {
    const it = ITEMS[l.id];
    return it.p + it.ex.filter((e) => l.extras.includes(e.k)).reduce((s, e) => s + e.p, 0);
  };
  const lineKey = (l) => [l.id, [...l.removed].sort().join('|'), [...l.extras].sort().join('|'), l.note].join('#');

  /* ---------- Dialog helpers ---------- */
  const openSheet = (d) => { if (!d.open) d.showModal(); };
  $$('dialog.sheet').forEach((d) => {
    d.addEventListener('click', (e) => {
      if (e.target === d || e.target.closest('[data-close]')) { e.preventDefault(); d.close(); }
    });
  });

  /* ---------- Scheda piatto ---------- */
  const sheet = $('#item-sheet');
  const form = $('#item-form');
  const qtyEl = $('#item-qty');
  let current = null;

  function openItem(id) {
    const it = ITEMS[id];
    if (!it) return;
    current = it;
    $('#sheet-title').textContent = it.n;
    $('.sheet-desc', sheet).textContent = it.d;
    const img = $('.sheet-img', sheet);
    if (it.img) { img.src = '/assets/img/' + it.img + '.webp'; img.hidden = false; } else { img.hidden = true; img.removeAttribute('src'); }
    $('.sheet-allergens', sheet).innerHTML = it.al.length ? '<strong>Allergeni:</strong> ' + esc(it.al.join(', ')) : '<strong>Allergeni:</strong> nessuno dei 14 principali';

    const ing = $('#ing-list');
    ing.innerHTML = it.ing.map((g, i) =>
      '<label class="opt"><input type="checkbox" name="ing" value="' + esc(g) + '" checked id="ing-' + i + '"><span class="opt-box">' + icon('check') + '</span><span class="opt-name">' + esc(g) + '</span></label>').join('');
    $('#ing-group').hidden = !it.ing.length;

    const ex = $('#ex-list');
    ex.innerHTML = it.ex.map((e, i) =>
      '<label class="opt"><input type="checkbox" name="ex" value="' + esc(e.k) + '" id="ex-' + i + '"><span class="opt-box">' + icon('check') + '</span><span class="opt-name">' + esc(e.n) + '</span><span class="opt-price">+ ' + money(e.p) + '</span></label>').join('');
    $('#ex-group').hidden = !it.ex.length;

    $('#item-note').value = '';
    qtyEl.value = 1;
    refreshItemPrice();
    openSheet(sheet);
  }

  function currentSelection() {
    return {
      id: current.id,
      removed: $$('input[name="ing"]', form).filter((c) => !c.checked).map((c) => c.value),
      extras: $$('input[name="ex"]', form).filter((c) => c.checked).map((c) => c.value),
      note: $('#item-note').value.trim().slice(0, 120),
      qty: Math.max(1, Math.min(20, parseInt(qtyEl.value, 10) || 1)),
    };
  }
  function refreshItemPrice() {
    if (!current) return;
    const s = currentSelection();
    $('#item-submit').innerHTML = icon('plus') + 'Aggiungi · ' + money(unitPrice(s) * s.qty);
  }
  form.addEventListener('change', refreshItemPrice);
  qtyEl.addEventListener('input', refreshItemPrice);
  $$('[data-qty]', form).forEach((b) => b.addEventListener('click', () => {
    qtyEl.value = Math.max(1, Math.min(20, (parseInt(qtyEl.value, 10) || 1) + Number(b.dataset.qty)));
    refreshItemPrice();
  }));
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const s = currentSelection();
    const existing = cart.find((l) => lineKey(l) === lineKey(s));
    if (existing) existing.qty = Math.min(20, existing.qty + s.qty);
    else cart.push(s);
    save(KEY_CART, cart);
    renderCart();
    sheet.close();
    window.fdsToast && window.fdsToast(current.n + ' aggiunto all\'ordine');
  });

  $$('[data-add]').forEach((b) => b.addEventListener('click', () => openItem(b.dataset.add)));

  /* ---------- Carrello ---------- */
  const cartSheet = $('#cart-sheet');
  function describe(l) {
    const it = ITEMS[l.id];
    const parts = [];
    l.removed.forEach((r) => parts.push('<span class="mod mod-minus">senza ' + esc(r.toLowerCase()) + '</span>'));
    it.ex.filter((e) => l.extras.includes(e.k)).forEach((e) => parts.push('<span class="mod mod-plus">+ ' + esc(e.n.toLowerCase()) + '</span>'));
    if (l.note) parts.push('<span class="mod">“' + esc(l.note) + '”</span>');
    return parts.join(' ');
  }
  function renderCart() {
    const count = cart.reduce((s, l) => s + l.qty, 0);
    const total = cart.reduce((s, l) => s + unitPrice(l) * l.qty, 0);
    $('#cartbar').hidden = count === 0;
    $('#cart-count').textContent = count;
    $('#cart-total').textContent = money(total);
    $('#cart-sum').textContent = money(total);
    $('#send-order').disabled = count === 0;
    const ul = $('#cart-lines');
    if (!cart.length) {
      ul.innerHTML = '<li class="cart-empty">Il carrello è vuoto. Aggiungi qualcosa dal menù!</li>';
      return;
    }
    ul.innerHTML = cart.map((l, i) => {
      const it = ITEMS[l.id];
      return '<li class="cart-line">' +
        '<div class="cart-line-main"><strong>' + esc(it.n) + '</strong><div class="mods">' + describe(l) + '</div></div>' +
        '<div class="cart-line-side"><span class="price">' + money(unitPrice(l) * l.qty) + '</span>' +
        '<div class="stepper stepper-sm"><button type="button" data-line="' + i + '" data-d="-1" aria-label="' + (l.qty === 1 ? 'Rimuovi ' : 'Diminuisci ') + esc(it.n) + '">' + icon(l.qty === 1 ? 'trash' : 'minus') + '</button>' +
        '<span class="qty" aria-label="Quantità">' + l.qty + '</span>' +
        '<button type="button" data-line="' + i + '" data-d="1" aria-label="Aumenta ' + esc(it.n) + '">' + icon('plus') + '</button></div></div></li>';
    }).join('');
  }
  $('#cart-lines').addEventListener('click', (e) => {
    const b = e.target.closest('[data-line]');
    if (!b) return;
    const i = Number(b.dataset.line);
    cart[i].qty += Number(b.dataset.d);
    if (cart[i].qty <= 0) cart.splice(i, 1);
    if (cart[i]) cart[i].qty = Math.min(20, cart[i].qty);
    save(KEY_CART, cart);
    renderCart();
  });
  $('#open-cart').addEventListener('click', () => { $('#cart-error').textContent = ''; openSheet(cartSheet); });

  const nameEl = $('#order-name');
  nameEl.value = load('fds_name', '') || '';

  $('#send-order').addEventListener('click', async () => {
    const btn = $('#send-order');
    const err = $('#cart-error');
    err.textContent = '';
    if (!cart.length) return;
    const label = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner" aria-hidden="true"></span>Invio in corso…';
    try {
      save('fds_name', nameEl.value.trim());
      const res = await fetch('/api/ordine.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          table: TABLE,
          name: nameEl.value.trim(),
          note: $('#order-note').value.trim(),
          items: cart.map((l) => ({ id: l.id, qty: l.qty, removed: l.removed, extras: l.extras, note: l.note })),
        }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || !data.ok) throw new Error(data.error || 'Invio non riuscito. Riprova o chiama un cameriere.');
      if (data.session && data.session !== session) {
        // il tavolo era passato a una nuova comitiva: gli ordini vecchi non sono più nostri
        session = data.session;
        save(KEY_SESSION, session);
        myOrders = [];
        orderData = {};
      }
      myOrders.push({ id: data.id, token: data.token, ts: Date.now() });
      save(KEY_ORDERS, myOrders);
      cart = [];
      save(KEY_CART, cart);
      $('#order-note').value = '';
      renderCart();
      cartSheet.close();
      $('#order-sent').hidden = false;
      await poll();
      openSheet(ordersSheet);
    } catch (e) {
      err.innerHTML = icon('alert') + esc(e.message);
    } finally {
      btn.innerHTML = label;
      btn.disabled = !cart.length;
    }
  });

  /* ---------- I miei ordini + stato in tempo reale ---------- */
  const ordersSheet = $('#orders-sheet');
  const STEPS = ['ricevuto', 'confermato', 'servito'];
  const STATUS_TEXT = {
    ricevuto: 'In attesa di conferma dallo staff',
    confermato: 'Confermato: lo stiamo preparando',
    servito: 'Servito. Buon appetito!',
    chiuso: 'Conto chiuso. Grazie!',
    annullato: 'Annullato dallo staff: chiedi al personale',
  };

  function renderOrders() {
    const list = $('#orders-list');
    const orders = myOrders.map((o) => orderData[o.id]).filter(Boolean).sort((a, b) => b.id - a.id);
    $('#open-orders').hidden = !myOrders.length;
    const active = orders.filter((o) => !['chiuso', 'annullato'].includes(o.status)).length;
    $('#orders-count').textContent = active || orders.length;
    if (!orders.length) { list.innerHTML = '<p class="muted">Nessun ordine inviato da questo telefono.</p>'; return; }
    list.innerHTML = orders.map((o) => {
      const time = new Date(o.created_at.replace(' ', 'T')).toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' });
      const stepIdx = STEPS.indexOf(o.status);
      const done = o.status === 'chiuso' ? 3 : stepIdx;
      const steps = o.status === 'annullato' ? '' :
        '<ol class="order-steps">' + STEPS.map((s, i) => '<li class="' + (i <= done ? 'is-done' : '') + (i === done ? ' is-current' : '') + '"><span>' + icon('check') + '</span>' + s.charAt(0).toUpperCase() + s.slice(1) + '</li>').join('') + '</ol>';
      return '<article class="my-order status-' + o.status + '">' +
        '<header><strong>Ordine #' + o.id + '</strong><span class="muted">ore ' + time + '</span><span class="status-pill s-' + o.status + '">' + esc(o.label) + '</span></header>' +
        '<p class="my-order-status">' + esc(STATUS_TEXT[o.status] || '') + '</p>' + steps +
        '<ul>' + o.items.map((i) => '<li><span>' + i.qty + '× ' + esc(i.name) +
          (i.removed.length ? ' <em class="mod-minus">senza ' + esc(i.removed.join(', ').toLowerCase()) + '</em>' : '') +
          (i.extras.length ? ' <em class="mod-plus">+ ' + esc(i.extras.join(', ').toLowerCase()) + '</em>' : '') + '</span></li>').join('') + '</ul>' +
        '<footer><span>Totale</span><strong>' + money(o.total) + '</strong></footer></article>';
    }).join('');
  }

  let pollTimer;
  async function poll() {
    clearTimeout(pollTimer);
    if (!myOrders.length) { renderOrders(); return; }
    try {
      const q = myOrders.map((o) => o.id + ':' + o.token).join(',');
      const res = await fetch('/api/ordine.php?t=' + encodeURIComponent(TABLE) + '&q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' }, cache: 'no-store' });
      const data = await res.json();
      if (data.ok && data.session && data.session !== session) {
        endSession(data.session, true);
        return;
      }
      if (data.ok) {
        data.orders.forEach((o) => {
          const prev = orderData[o.id];
          if (prev && prev.status !== o.status && window.fdsToast) window.fdsToast('Ordine #' + o.id + ': ' + o.label.toLowerCase());
          orderData[o.id] = o;
        });
      }
    } catch (e) { /* rete instabile: riprova al prossimo giro */ }
    renderOrders();
    const pending = Object.values(orderData).some((o) => !['chiuso', 'annullato'].includes(o.status));
    pollTimer = setTimeout(poll, document.hidden ? 30000 : (pending ? 6000 : 30000));
  }
  document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
  $('#open-orders').addEventListener('click', () => { $('#order-sent').hidden = true; renderOrders(); openSheet(ordersSheet); });

  /* ---------- Categoria attiva ---------- */
  const links = $$('.oa-cats .pill-link');
  if ('IntersectionObserver' in window) {
    const spy = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (!en.isIntersecting) return;
        links.forEach((l) => {
          const on = l.getAttribute('href') === '#' + en.target.id;
          l.classList.toggle('is-active', on);
          if (on && window.fdsCenterPill) window.fdsCenterPill(l);
        });
      });
    }, { rootMargin: '-35% 0px -60% 0px' });
    $$('.oa-section').forEach((s) => spy.observe(s));
  }

  renderCart();
  poll();
})();
