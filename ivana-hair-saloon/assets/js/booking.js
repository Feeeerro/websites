/* Prenotazione con orari disponibili.
   DEMO: la disponibilità è simulata nel browser (orari reali del salone, alcuni slot
   "occupati" generati in modo stabile, prenotazioni salvate in localStorage).
   In produzione questa logica va collegata a un calendario reale. */
(function () {
  const root = $("#booking");
  if (!root) return;

  const selService = $("#bk-service"), selStylist = $("#bk-stylist");
  const calTitle = $("#cal-title"), calGrid = $("#cal-grid"), slotsEl = $("#slots"), slotsTitle = $("#slots-title");
  const prev = $("#cal-prev"), next = $("#cal-next");
  const form = $("#bk-form"), summary = $("#bk-summary");

  const today = new Date(); today.setHours(0, 0, 0, 0);
  const maxDate = new Date(today); maxDate.setDate(maxDate.getDate() + 60);
  const state = { service: null, stylist: "any", date: null, time: null, month: new Date(today.getFullYear(), today.getMonth(), 1) };
  const key = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
  const hhmm = m => `${String(Math.floor(m / 60)).padStart(2, "0")}:${String(m % 60).padStart(2, "0")}`;
  const longDate = d => d.toLocaleDateString("it-IT", { weekday: "long", day: "numeric", month: "long" });
  const hash = s => { let h = 7; for (const c of s) h = (h * 31 + c.charCodeAt(0)) >>> 0; return h; };

  // Popola i select
  selService.innerHTML = SERVICE_CATS.map(c => `<optgroup label="${c.name}">${SERVICES.filter(s => s.cat === c.id).map(s =>
    `<option value="${s.id}">${s.name} · ${s.min} min · ${s.price ? "da " + euro(s.price) : "gratuita"}</option>`).join("")}</optgroup>`).join("");
  selService.value = "taglio-piega";
  selStylist.innerHTML = `<option value="any">Prima disponibile</option>` + TEAM.filter(t => t.books).map(t => `<option value="${t.id}">${t.name}</option>`).join("");
  state.service = SERVICES.find(s => s.id === selService.value);

  function freeSlots(date) {
    const booked = store.get("im_bookings", []);
    const now = new Date(), out = [];
    for (const [open, close] of SITE.hours[date.getDay()]) {
      for (let m = open * 60; m + state.service.min <= close * 60; m += 30) {
        const t = hhmm(m), id = `${key(date)} ${t}`;
        const dt = new Date(date); dt.setHours(0, m, 0, 0);
        if (dt < new Date(now.getTime() + 60 * 60000)) continue;                 // almeno 1 ora di preavviso
        if (hash(id + state.stylist) % 10 < 4) continue;                        // slot già occupato (simulato)
        if (booked.some(b => b.slot === id && (state.stylist === "any" || b.stylist === state.stylist || b.stylist === "any"))) continue;
        out.push(t);
      }
    }
    return out;
  }

  function renderCalendar() {
    const y = state.month.getFullYear(), mo = state.month.getMonth();
    calTitle.textContent = state.month.toLocaleDateString("it-IT", { month: "long", year: "numeric" });
    prev.disabled = y === today.getFullYear() && mo === today.getMonth();
    next.disabled = new Date(y, mo + 1, 1) > maxDate;
    let html = ["Lun", "Mar", "Mer", "Gio", "Ven", "Sab", "Dom"].map(d => `<div class="dow" aria-hidden="true">${d}</div>`).join("");
    const offset = (new Date(y, mo, 1).getDay() + 6) % 7;
    html += "<span></span>".repeat(offset);
    const days = new Date(y, mo + 1, 0).getDate();
    for (let d = 1; d <= days; d++) {
      const date = new Date(y, mo, d);
      const closed = SITE.hours[date.getDay()].length === 0;
      const off = date < today || date > maxDate || closed || freeSlots(date).length === 0;
      const sel = state.date && key(state.date) === key(date);
      html += `<button type="button" data-day="${d}" ${off ? "disabled" : ""} aria-pressed="${!!sel}" class="${key(date) === key(today) ? "today" : ""}"
        aria-label="${longDate(date)}${closed ? ", chiuso" : off ? ", non disponibile" : ""}">${d}</button>`;
    }
    calGrid.innerHTML = html;
  }

  function renderSlots() {
    if (!state.date) {
      slotsTitle.textContent = "Orari disponibili";
      slotsEl.innerHTML = `<p class="empty">Scegli un giorno dal calendario per vedere gli orari liberi.</p>`;
      return;
    }
    const free = freeSlots(state.date);
    slotsTitle.textContent = `Orari liberi · ${longDate(state.date)}`;
    if (state.time && !free.includes(state.time)) state.time = null;
    slotsEl.innerHTML = free.length
      ? free.map(t => `<button type="button" data-time="${t}" aria-pressed="${state.time === t}">${t}</button>`).join("")
      : `<p class="empty">Nessun orario libero per questo servizio: prova un altro giorno o scrivici su WhatsApp.</p>`;
  }

  function renderSummary() {
    const who = state.stylist === "any" ? "Prima disponibile" : TEAM.find(t => t.id === state.stylist).name;
    summary.innerHTML = `
      <div><span>Servizio</span><b>${state.service.name}</b></div>
      <div><span>Con</span><b>${who}</b></div>
      <div><span>Quando</span><b>${state.date && state.time ? `${longDate(state.date)}, ${state.time}` : "Da scegliere"}</b></div>
      <div><span>Durata</span><b>${state.service.min} min</b></div>`;
    $("#bk-wa").href = waLink(`Ciao! Vorrei prenotare: ${state.service.name}${state.date && state.time ? ` per ${longDate(state.date)} alle ${state.time}` : ""}.`);
  }

  const refresh = () => { renderCalendar(); renderSlots(); renderSummary(); };

  selService.addEventListener("change", () => { state.service = SERVICES.find(s => s.id === selService.value); refresh(); });
  selStylist.addEventListener("change", () => { state.stylist = selStylist.value; refresh(); });
  prev.addEventListener("click", () => { state.month.setMonth(state.month.getMonth() - 1); renderCalendar(); });
  next.addEventListener("click", () => { state.month.setMonth(state.month.getMonth() + 1); renderCalendar(); });
  calGrid.addEventListener("click", e => {
    const b = e.target.closest("button[data-day]");
    if (!b || b.disabled) return;
    state.date = new Date(state.month.getFullYear(), state.month.getMonth(), Number(b.dataset.day));
    state.time = null; refresh();
    $(`button[data-day="${b.dataset.day}"]`, calGrid)?.focus();
  });
  slotsEl.addEventListener("click", e => {
    const b = e.target.closest("button[data-time]");
    if (!b) return;
    state.time = b.dataset.time; renderSlots(); renderSummary();
    $(`button[data-time="${state.time}"]`, slotsEl)?.focus();
  });

  // Validazione: errori vicino al campo, focus sul primo non valido
  const rules = {
    "bk-name": v => v.trim().length >= 2 || "Inserisci nome e cognome.",
    "bk-phone": v => /^[+\d][\d\s]{7,14}$/.test(v.trim()) || "Inserisci un numero valido, ad esempio 340 123 4567.",
    "bk-email": v => !v.trim() || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || "Controlla l'indirizzo email."
  };
  function validate(id) {
    const input = $("#" + id), res = rules[id](input.value), field = input.closest(".field");
    field.classList.toggle("invalid", res !== true);
    $(".err", field).textContent = res === true ? "" : res;
    input.setAttribute("aria-invalid", res !== true);
    return res === true;
  }
  Object.keys(rules).forEach(id => $("#" + id).addEventListener("blur", () => validate(id)));

  form.addEventListener("submit", e => {
    e.preventDefault();
    const general = $("#bk-error");
    general.textContent = "";
    const bad = Object.keys(rules).filter(id => !validate(id));
    if (bad.length) { $("#" + bad[0]).focus(); return; }
    if (!state.date || !state.time) { general.textContent = "Scegli giorno e orario dal calendario prima di confermare."; $("#cal-grid button:not([disabled])")?.focus(); return; }
    if (!$("#bk-privacy").checked) { general.textContent = "Per procedere serve il consenso al trattamento dei dati."; $("#bk-privacy").focus(); return; }

    const btn = $("button[type=submit]", form);
    btn.disabled = true; btn.textContent = "Invio in corso…";
    setTimeout(() => {
      const code = "IM-" + String(hash(key(state.date) + state.time + Date.now())).slice(-5);
      const bookings = store.get("im_bookings", []);
      bookings.push({ slot: `${key(state.date)} ${state.time}`, stylist: state.stylist, service: state.service.id, code });
      store.set("im_bookings", bookings);
      const when = `${longDate(state.date)} alle ${state.time}`;
      const name = $("#bk-name").value.trim().split(" ")[0];
      $("#bk-panel").innerHTML = `<div class="done" role="status" tabindex="-1">
        <div class="tick">${icon("check")}</div>
        <h3>Appuntamento confermato</h3>
        <p>Grazie ${esc(name)}! Ti aspettiamo <b>${when}</b> per <b>${state.service.name}</b>.</p>
        <p>Codice prenotazione: <b>${code}</b></p>
        <a class="btn btn-light btn-block" style="margin-top:20px" target="_blank" rel="noopener" href="${waLink(`Ciao! Ho prenotato ${state.service.name} per ${when} (codice ${code}).`)}">Invia promemoria su WhatsApp</a>
        <button class="btn btn-ghost-light btn-block" style="margin-top:10px" type="button" onclick="location.reload()">Nuova prenotazione</button>
      </div>`;
      $("#bk-panel .done").focus();
      state.date = null; state.time = null; renderCalendar(); renderSlots();
    }, 700);
  });

  // Preselezione del servizio da link (?servizio=colore-base)
  const pre = new URLSearchParams(location.search).get("servizio");
  if (pre && SERVICES.some(s => s.id === pre)) { selService.value = pre; state.service = SERVICES.find(s => s.id === pre); }
  refresh();
})();
