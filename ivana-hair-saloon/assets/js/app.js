/* Logica condivisa: header, footer, carrello, newsletter, componenti. */
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const euro = n => n.toLocaleString("it-IT", { style: "currency", currency: "EUR", minimumFractionDigits: Number.isInteger(n) ? 0 : 2 });
const esc = s => String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const store = {
  get(k, d) { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch { return d; } },
  set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch { /* storage non disponibile */ } }
};

/* ---------- Icone (stile Lucide, stroke 1.75) ---------- */
const P = {
  bag: '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
  menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
  x: '<path d="M18 6 6 18M6 6l12 12"/>',
  arrow: '<path d="M5 12h14M13 6l6 6-6 6"/>',
  left: '<path d="m15 18-6-6 6-6"/>',
  right: '<path d="m9 18 6-6-6-6"/>',
  phone: '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.100 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.900.7 2.800a2 2 0 0 1-.5 2.100L8.100 9.900a16 16 0 0 0 6 6l1.300-1.300a2 2 0 0 1 2.100-.4c.900.3 1.800.6 2.800.7a2 2 0 0 1 1.700 2Z"/>',
  pin: '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
  clock: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
  mail: '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
  star: '<path d="m12 2 3.100 6.300 6.900 1-5 4.900 1.200 6.800-6.200-3.200L5.800 21l1.200-6.800-5-4.900 6.900-1Z"/>',
  check: '<path d="M20 6 9 17l-5-5"/>',
  scissors: '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.100 15.900M14.500 14.500 20 20M8.100 8.100 12 12"/>',
  sparkles: '<path d="m12 3 1.900 5.100L19 10l-5.100 1.900L12 17l-1.900-5.100L5 10l5.100-1.900Z"/><path d="M19 3v4M21 5h-4M5 17v4M7 19H3"/>',
  heart: '<path d="M19 14c1.500-1.500 3-3.200 3-5.500A5.500 5.500 0 0 0 16.500 3c-1.800 0-3 .5-4.500 2-1.500-1.500-2.700-2-4.500-2A5.500 5.500 0 0 0 2 8.500c0 2.300 1.500 4 3 5.500l7 7Z"/>',
  hanger: '<path d="M12 8a2 2 0 1 0-2-2"/><path d="M12 8v2l9 6.500a1.500 1.500 0 0 1-.9 2.500H3.900a1.500 1.500 0 0 1-.9-2.500L12 10"/>',
  store: '<path d="M3 9 4.500 4h15L21 9"/><path d="M3 9v11h18V9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M9 20v-6h6v6"/>',
  gift: '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.500 8a2.500 2.500 0 0 1 0-5C10 3 12 8 12 8s2-5 4.500-5a2.500 2.500 0 0 1 0 5"/>',
  users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.900M16 3.100a4 4 0 0 1 0 7.800"/>',
  shield: '<path d="M20 13c0 5-3.500 7.500-8 9-4.500-1.500-8-4-8-9V5l8-3 8 3Z"/><path d="m9 12 2 2 4-4"/>',
  card: '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
  facebook: '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/>',
  instagram: '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.500 6.500h.01"/>'
};
const icon = n => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${P[n]}</svg>`;
const WA_SVG = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.600 15.100L2 22l5-1.300A10 10 0 1 0 12 2Zm0 18.200a8.200 8.200 0 0 1-4.200-1.200l-.3-.2-3 .8.800-2.900-.2-.3A8.200 8.200 0 1 1 12 20.200Zm4.500-6.100c-.2-.1-1.500-.7-1.700-.8-.2-.1-.4-.1-.6.100l-.8 1c-.1.2-.3.2-.5.1a6.700 6.700 0 0 1-3.300-2.900c-.3-.4.300-.4.700-1.400.1-.2 0-.3 0-.5l-.8-1.800c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.100-.7.300-.2.300-.9.900-.9 2.200s.9 2.500 1.100 2.700c.1.200 1.800 2.800 4.400 3.900 1.600.7 2.300.7 3.100.6.500-.1 1.500-.6 1.700-1.200.2-.6.2-1.100.2-1.200-.1-.2-.3-.200-.500-.400Z"/></svg>';
const stars = () => `<span class="stars" aria-hidden="true">${icon("star").repeat(5)}</span>`;
// Logo originale: versione bordeaux per i fondi chiari, bianca per i fondi scuri (scelta via CSS)
const logo = () => `<img class="logo-mark lm-dark" src="assets/img/logo.png" alt="" width="740" height="500"><img class="logo-mark lm-light" src="assets/img/logo-bianco.png" alt="" width="740" height="500"><span class="logo-text"><b>Ivana Martino</b><small>Parrucchieri &amp; Boutique</small></span>`;
const waLink = text => `https://wa.me/${SITE.whatsapp}?text=${encodeURIComponent(text)}`;

/* ---------- Carrello ---------- */
const Cart = {
  items: () => store.get("im_cart", []),
  save(items) { store.set("im_cart", items); Cart.badge(); },
  add(id, size = null, qty = 1) {
    const items = Cart.items();
    const hit = items.find(i => i.id === id && i.size === size);
    if (hit) hit.qty += qty; else items.push({ id, size, qty });
    Cart.save(items);
    const p = findProduct(id);
    toast(`${p.name} aggiunto al carrello`, { href: "carrello.html", label: "Vai al carrello" });
  },
  count: () => Cart.items().reduce((n, i) => n + i.qty, 0),
  badge() {
    const n = Cart.count();
    $$(".cart-count").forEach(b => { b.textContent = n; b.hidden = n === 0; });
    const live = $("#cart-live");
    if (live) live.textContent = n === 1 ? "1 articolo nel carrello" : `${n} articoli nel carrello`;
  }
};

/* ---------- Toast ---------- */
function toast(msg, action) {
  let wrap = $(".toast-wrap");
  if (!wrap) { wrap = document.createElement("div"); wrap.className = "toast-wrap"; wrap.setAttribute("aria-live", "polite"); document.body.append(wrap); }
  const t = document.createElement("div");
  t.className = "toast";
  t.innerHTML = `<span>${esc(msg)}</span>${action ? `<a href="${action.href}">${esc(action.label)}</a>` : ""}`;
  wrap.append(t);
  setTimeout(() => t.remove(), 4200);
}

/* ---------- Header / Footer ---------- */
const WORLD = document.body.dataset.world || "home";
const NAV = {
  salone: [["Servizi", "salone.html#servizi"], ["Team", "salone.html#team"], ["Prodotti", "shop.html?reparto=capelli"], ["Recensioni", "salone.html#recensioni"], ["Contatti", "#contatti"]],
  boutique: [["Novità", "boutique.html#novita"], ["Categorie", "boutique.html#categorie"], ["Shop", "shop.html?reparto=boutique"], ["Gift card", "gift-card.html"], ["Contatti", "#contatti"]],
  home: [["Salone", "salone.html"], ["Boutique", "boutique.html"], ["Shop", "shop.html"], ["Gift card", "gift-card.html"], ["Contatti", "#contatti"]]
};
// Pagina d'ingresso (index): solo barra superiore + le due sezioni, niente header/footer
const GATEWAY = document.body.dataset.page === "gateway";
const CTA = WORLD === "boutique" ? ["Vai allo shop", "shop.html?reparto=boutique"] : ["Prenota", "salone.html#prenota"];

function renderHeader() {
  const sw = `<div class="switch" role="group" aria-label="Scegli l'area del sito">
      <a href="salone.html" aria-current="${WORLD === "salone"}">Salone</a>
      <a href="boutique.html" aria-current="${WORLD === "boutique"}">Boutique</a></div>`;
  const links = NAV[WORLD].map(([t, h]) => `<a href="${h}">${t}</a>`).join("");
  const h = document.createElement("div");
  h.innerHTML = `
  <a class="skip" href="#main">Vai al contenuto</a>
  <div class="topbar"><div class="container">
    <span>Iscriviti alla newsletter: <a href="${GATEWAY ? "boutique.html#newsletter-box" : "#newsletter"}">−10% sul primo ordine</a></span>
    <span class="tb-right"><a href="tel:${SITE.phoneIntl}">${icon("phone")} ${SITE.phone}</a><a href="${SITE.maps}" target="_blank" rel="noopener">${icon("pin")} Viale Abruzzo 55, Chieti</a></span>
  </div></div>
  <header class="site-header"><div class="container">
    <a class="logo" href="index.html" aria-label="${SITE.name} — pagina iniziale">${logo()}</a>
    ${sw}
    <nav class="nav" aria-label="Menu principale">${links}</nav>
    <div class="header-actions">
      <a class="icon-btn" href="carrello.html" aria-label="Carrello">${icon("bag")}<span class="badge cart-count" hidden>0</span></a>
      <a class="btn btn-primary cta" href="${CTA[1]}">${CTA[0]}</a>
      <button class="icon-btn menu-btn" aria-label="Apri il menu" aria-expanded="false" aria-controls="drawer">${icon("menu")}</button>
    </div>
  </div></header>
  <div class="drawer" id="drawer" aria-hidden="true"><div class="scrim"></div>
    <div class="panel" role="dialog" aria-modal="true" aria-label="Menu">
      <button class="icon-btn close" aria-label="Chiudi il menu">${icon("x")}</button>
      ${sw}
      ${NAV[WORLD].map(([t, hr]) => `<a class="dl" href="${hr}">${t}</a>`).join("")}
      <a class="btn btn-primary btn-block" href="${CTA[1]}">${CTA[0]}</a>
      <a class="btn btn-outline btn-block" href="tel:${SITE.phoneIntl}">${icon("phone")} ${SITE.phone}</a>
    </div></div>
  <span id="cart-live" class="sr-only" role="status"></span>`;
  if (GATEWAY) { h.querySelectorAll(".site-header, .drawer").forEach(el => el.remove()); document.body.prepend(...h.childNodes); return; }
  document.body.prepend(...h.childNodes);

  const drawer = $("#drawer"), btn = $(".menu-btn");
  const toggle = open => {
    drawer.classList.toggle("open", open);
    drawer.setAttribute("aria-hidden", !open);
    btn.setAttribute("aria-expanded", open);
    document.body.style.overflow = open ? "hidden" : "";
    (open ? $(".close", drawer) : btn).focus();
  };
  btn.addEventListener("click", () => toggle(true));
  $(".close", drawer).addEventListener("click", () => toggle(false));
  $(".scrim", drawer).addEventListener("click", () => toggle(false));
  drawer.addEventListener("click", e => { if (e.target.closest("a")) toggle(false); });
  document.addEventListener("keydown", e => { if (e.key === "Escape" && drawer.classList.contains("open")) toggle(false); });
}

function newsletterForm(id) {
  return `<form class="nl-form" data-newsletter novalidate>
    <label class="sr-only" for="${id}">La tua email</label>
    <input id="${id}" type="email" name="email" placeholder="La tua email" autocomplete="email" required>
    <button class="btn btn-primary" type="submit" aria-label="Iscriviti alla newsletter">${id === "nl-footer" ? icon("arrow") : "Iscrivimi"}</button>
    <p class="msg ko" role="alert" style="flex-basis:100%"></p></form>`;
}

function renderFooter() {
  const f = document.createElement("footer");
  f.className = "footer"; f.id = "contatti";
  f.innerHTML = `<div class="container">
    <div class="footer-top">
      <div class="map-slot" id="map-slot"></div>
      <div class="col">
        <h3>Contatti</h3>
        <p><a href="tel:${SITE.phoneIntl}">${SITE.phone}</a><br><a href="mailto:${SITE.email}">${SITE.email}</a></p>
        <h3>Dove siamo</h3>
        <p>${SITE.address}<br><a href="${SITE.maps}" target="_blank" rel="noopener">Indicazioni stradali</a></p>
        <h3>Orari</h3>
        <ul class="hours-short">${SITE.hoursShort.map(([d, h]) => `<li><span>${d}</span><span>${h}</span></li>`).join("")}</ul>
      </div>
      <div class="col">
        <a class="logo" href="index.html" aria-label="${SITE.name}">${logo()}</a>
        <ul class="links" style="margin-top:18px">
          <li><a href="salone.html">Salone</a></li><li><a href="salone.html#prenota">Prenota un appuntamento</a></li>
          <li><a href="boutique.html">Boutique</a></li><li><a href="shop.html">Shop online</a></li><li><a href="gift-card.html">Gift card</a></li>
        </ul>
        <h3 id="newsletter">Newsletter: −10% di benvenuto</h3>
        ${newsletterForm("nl-footer")}
        <div class="socials">
          <a href="${SITE.facebook}" target="_blank" rel="noopener" aria-label="Facebook">${icon("facebook")}</a>
          <a href="${waLink("Ciao! Vorrei un'informazione.")}" target="_blank" rel="noopener" aria-label="WhatsApp">${WA_SVG.replace("<svg", '<svg fill="currentColor"')}</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© ${new Date().getFullYear()} ${SITE.name} · P. IVA 00000000000</span>
      <span>Sito dimostrativo: prezzi, prodotti e foto sono di esempio · <a href="privacy.html">Privacy e cookie</a> · <button type="button" class="link-btn" data-cookie-prefs>Preferenze cookie</button></span>
    </div></div>`;
  document.body.append(f);
  const wa = document.createElement("a");
  wa.className = "wa-fab"; wa.href = waLink("Ciao! Vorrei prenotare un appuntamento."); wa.target = "_blank"; wa.rel = "noopener";
  wa.setAttribute("aria-label", "Scrivici su WhatsApp"); wa.innerHTML = WA_SVG;
  document.body.append(wa);
}

/* ---------- Newsletter (simulata) ---------- */
document.addEventListener("submit", e => {
  const form = e.target.closest("[data-newsletter]");
  if (!form) return;
  e.preventDefault();
  const input = $("input", form), msg = $(".msg", form);
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(input.value.trim())) {
    msg.textContent = "Inserisci un indirizzo email valido, ad esempio nome@email.it";
    input.focus(); return;
  }
  store.set("im_newsletter", true);
  form.outerHTML = `<p class="nl-ok" role="status">Grazie! Il tuo codice sconto è <code>${SITE.coupon.code}</code>: inseriscilo nel carrello per il −${SITE.coupon.pct}%.</p>`;
});

/* ---------- Componenti ---------- */
function productCard(p) {
  const needsSize = !!p.sizes;
  return `<article class="product reveal">
    <a class="thumb" href="prodotto.html?id=${p.id}" tabindex="-1" aria-hidden="true">
      <img src="${img(p.img, 600)}" alt="" loading="lazy" width="600" height="672">
      ${p.tag ? `<span class="tag">${p.tag}</span>` : ""}
    </a>
    <button class="add" data-add="${p.id}" ${needsSize ? 'data-size="1"' : ""} aria-label="${needsSize ? "Scegli la taglia di" : "Aggiungi al carrello"}: ${esc(p.name)}">${icon("bag")}</button>
    <div class="meta"><span class="cat">${p.cat}</span>
      <h3><a href="prodotto.html?id=${p.id}">${esc(p.name)}</a></h3>
      <span class="price">${euro(p.price)}</span></div>
  </article>`;
}
document.addEventListener("click", e => {
  const b = e.target.closest("[data-add]");
  if (!b) return;
  if (b.dataset.size) location.href = `prodotto.html?id=${b.dataset.add}`;
  else Cart.add(b.dataset.add);
});

function reviewCard(r) {
  return `<figure class="review reveal" style="margin:0">
    <span role="img" aria-label="5 stelle su 5">${stars()}</span>
    <blockquote>“${esc(r.text)}”</blockquote>
    <footer><span class="avatar" aria-hidden="true">${esc(r.name[0])}</span><div><cite>${esc(r.name)}</cite><small>Recensione Google · ${r.when}</small></div></footer>
  </figure>`;
}
function renderReviews(sel, n = 3, from = 0) {
  const el = $(sel);
  if (el) el.innerHTML = REVIEWS.slice(from, from + n).map(reviewCard).join("");
}
function googleSummary() {
  return `<a class="g-summary" href="${SITE.maps}" target="_blank" rel="noopener"><b>${SITE.rating}</b> ${stars()} <span>${SITE.reviewsCount} recensioni su Google</span></a>`;
}

function observeReveal() {
  const els = $$(".reveal:not(.in)");
  if (!("IntersectionObserver" in window)) { els.forEach(el => el.classList.add("in")); return; }
  const io = new IntersectionObserver(entries => entries.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); }
  }), { rootMargin: "0px 0px -40px 0px" });
  els.forEach((el, i) => { el.style.transitionDelay = `${(i % 4) * 50}ms`; io.observe(el); });
}

/* ---------- Consenso cookie ----------
   Il sito usa solo memoria tecnica del browser (carrello, prenotazioni demo, iscrizione):
   non serve consenso. Unico contenuto di terze parti che può impostare cookie: la mappa
   Google, caricata solo dopo il consenso o su clic esplicito. */
const Consent = {
  get: () => store.get("im_consent", null),            // null = non ancora scelto
  set(v) { store.set("im_consent", { maps: !!v.maps, date: new Date().toISOString() }); },
  maps: () => !!(Consent.get() && Consent.get().maps)
};

function renderMap() {
  const slot = $("#map-slot");
  if (!slot) return;
  if (Consent.maps()) {
    slot.innerHTML = `<iframe title="Mappa: ${SITE.name}, Viale Abruzzo 55, Chieti" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="${SITE.mapsEmbed}"></iframe>`;
    return;
  }
  slot.innerHTML = `<div class="map-ph">
      ${icon("pin")}
      <p><b>${SITE.address}</b></p>
      <p class="small">La mappa è fornita da Google, che può impostare cookie. Si carica solo se lo scegli.</p>
      <div class="map-actions">
        <button type="button" class="btn btn-light" data-load-map>Mostra la mappa</button>
        <a class="btn btn-ghost-light" href="${SITE.maps}" target="_blank" rel="noopener">Apri in Google Maps</a>
      </div></div>`;
}

function cookieBanner(focus = false) {
  $(".cookie-banner")?.remove();
  const c = Consent.get();
  const b = document.createElement("section");
  b.className = "cookie-banner";
  b.setAttribute("aria-label", "Preferenze cookie");
  b.innerHTML = `
    <button type="button" class="cb-close" data-cb="reject" aria-label="Chiudi e rifiuta i cookie facoltativi">${icon("x")}</button>
    <h2>Rispettiamo la tua privacy</h2>
    <p>Usiamo solo strumenti tecnici necessari al funzionamento del sito, come il carrello. Con il tuo consenso carichiamo anche la mappa di Google, che può impostare cookie di terze parti. <a href="privacy.html">Leggi l'informativa</a>.</p>
    <details class="cb-more" ${focus ? "open" : ""}><summary>Personalizza</summary>
      <label class="check"><input type="checkbox" checked disabled><span><b>Tecnici</b>, sempre attivi: carrello, prenotazioni e preferenze.</span></label>
      <label class="check"><input type="checkbox" id="cb-maps" ${c && c.maps ? "checked" : ""}><span><b>Contenuti di terze parti</b>: mappa Google Maps.</span></label>
      <button type="button" class="btn btn-outline" data-cb="save">Salva le scelte</button>
    </details>
    <div class="cb-actions">
      <button type="button" class="btn btn-outline" data-cb="reject">Rifiuta</button>
      <button type="button" class="btn btn-outline" data-cb="accept">Accetta tutti</button>
    </div>`;
  document.body.append(b);
  if (focus) $("#cb-maps", b).focus();
  b.addEventListener("click", e => {
    const a = e.target.closest("[data-cb]");
    if (!a) return;
    const choice = a.dataset.cb === "accept" ? { maps: true } : a.dataset.cb === "save" ? { maps: $("#cb-maps", b).checked } : { maps: false };
    Consent.set(choice);
    b.remove();
    renderMap();
    toast(choice.maps ? "Preferenze salvate: mappa attivata" : "Preferenze salvate: solo cookie tecnici");
  });
}

document.addEventListener("click", e => {
  if (e.target.closest("[data-cookie-prefs]")) cookieBanner(true);
  if (e.target.closest("[data-load-map]")) {
    // Clic esplicito: carica la mappa solo per questa visita, senza salvare un consenso
    $("#map-slot").innerHTML = `<iframe title="Mappa: ${SITE.name}, Viale Abruzzo 55, Chieti" referrerpolicy="no-referrer-when-downgrade" src="${SITE.mapsEmbed}"></iframe>`;
  }
});

renderHeader();
if (!GATEWAY) { renderFooter(); renderMap(); }
Cart.badge();
if (Consent.get() === null) cookieBanner();
document.addEventListener("DOMContentLoaded", observeReveal);
window.addEventListener("load", observeReveal);
