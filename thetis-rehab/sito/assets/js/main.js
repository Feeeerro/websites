/* ==========================================================================
   Thetis Rehab — Script principale (vanilla JS, nessuna dipendenza)
   ========================================================================== */
(function () {
  "use strict";

  document.documentElement.classList.remove("no-js");
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- Storage sicuro ---------- */
  const store = {
    get(key) { try { return JSON.parse(localStorage.getItem(key)); } catch (e) { return null; } },
    set(key, val) { try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) { /* storage non disponibile */ } }
  };

  /* ---------- Header: stato allo scroll ---------- */
  const header = document.querySelector(".site-header");
  const fab = document.querySelector(".fab-whatsapp");
  const footer = document.querySelector(".site-footer");
  let ticking = false;
  function onScroll() {
    const y = window.scrollY;
    if (header) header.classList.toggle("is-scrolled", y > 24);
    if (fab && footer) {
      const nearFooter = footer.getBoundingClientRect().top < window.innerHeight - 40;
      fab.classList.toggle("is-hidden", nearFooter);
    }
    ticking = false;
  }
  window.addEventListener("scroll", () => {
    if (!ticking) { window.requestAnimationFrame(onScroll); ticking = true; }
  }, { passive: true });
  onScroll();

  /* ---------- Menu mobile ---------- */
  const menu = document.getElementById("mobile-menu");
  const toggle = document.querySelector(".menu-toggle");
  if (menu && toggle) {
    const closeBtn = menu.querySelector(".mobile-menu__close");
    const focusables = () => menu.querySelectorAll("a[href], button:not([disabled])");
    let lastFocus = null;

    const open = () => {
      lastFocus = document.activeElement;
      menu.classList.add("is-open");
      menu.removeAttribute("inert");
      menu.setAttribute("aria-hidden", "false");
      toggle.setAttribute("aria-expanded", "true");
      document.body.style.overflow = "hidden";
      setTimeout(() => closeBtn && closeBtn.focus(), 50);
    };
    const close = () => {
      menu.classList.remove("is-open");
      menu.setAttribute("inert", "");
      menu.setAttribute("aria-hidden", "true");
      toggle.setAttribute("aria-expanded", "false");
      document.body.style.overflow = "";
      if (lastFocus) lastFocus.focus();
    };
    toggle.addEventListener("click", open);
    closeBtn && closeBtn.addEventListener("click", close);
    menu.addEventListener("click", (e) => { if (e.target === menu) close(); });
    menu.querySelectorAll("a").forEach((a) => a.addEventListener("click", close));
    document.addEventListener("keydown", (e) => {
      if (!menu.classList.contains("is-open")) return;
      if (e.key === "Escape") close();
      if (e.key === "Tab") {
        const f = focusables();
        const first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    window.matchMedia("(min-width: 961px)").addEventListener("change", (m) => { if (m.matches && menu.classList.contains("is-open")) close(); });
  }

  /* ---------- Comparsa elementi allo scroll ---------- */
  const reveals = document.querySelectorAll(".reveal");
  if (reveals.length && "IntersectionObserver" in window && !reduceMotion) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) { entry.target.classList.add("is-visible"); io.unobserve(entry.target); }
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add("is-visible"));
  }

  /* ---------- Tab patologie per zona ---------- */
  document.querySelectorAll("[data-tabs]").forEach((root) => {
    const tabs = Array.from(root.querySelectorAll('[role="tab"]'));
    const picker = root.querySelector(".zones__select");
    const select = (tab, focus) => {
      if (picker) picker.value = tab.getAttribute("aria-controls");
      tabs.forEach((t) => {
        const on = t === tab;
        t.setAttribute("aria-selected", String(on));
        t.tabIndex = on ? 0 : -1;
        const panel = document.getElementById(t.getAttribute("aria-controls"));
        if (panel) {
          panel.hidden = !on;
          if (on) { panel.classList.remove("is-entering"); void panel.offsetWidth; panel.classList.add("is-entering"); }
        }
      });
      if (focus) tab.focus();
    };
    if (picker) {
      picker.addEventListener("change", () => {
        const tab = tabs.find((t) => t.getAttribute("aria-controls") === picker.value);
        if (tab) select(tab, false);
      });
    }
    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => select(tab, false));
      tab.addEventListener("keydown", (e) => {
        let next = null;
        if (e.key === "ArrowDown" || e.key === "ArrowRight") next = tabs[(i + 1) % tabs.length];
        if (e.key === "ArrowUp" || e.key === "ArrowLeft") next = tabs[(i - 1 + tabs.length) % tabs.length];
        if (e.key === "Home") next = tabs[0];
        if (e.key === "End") next = tabs[tabs.length - 1];
        if (next) { e.preventDefault(); select(next, true); }
      });
    });
  });

  /* ---------- Card operatori: flip su touch ---------- */
  document.querySelectorAll(".flip-card").forEach((card) => {
    const btn = card.querySelector(".flip-card__toggle");
    if (!btn) return;
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const flipped = card.classList.toggle("is-flipped");
      btn.setAttribute("aria-pressed", String(flipped));
      btn.setAttribute("aria-label", flipped ? btn.dataset.labelFront : btn.dataset.labelBack);
      btn.innerHTML = flipped
        ? '<svg class="ico" aria-hidden="true"><use href="#i-rotate"/></svg>'
        : '<svg class="ico" aria-hidden="true"><use href="#i-info"/></svg>';
    });
  });

  /* ---------- Carosello galleria ---------- */
  document.querySelectorAll("[data-carousel]").forEach((root) => {
    const track = root.querySelector(".carousel__track");
    const slides = Array.from(track.children);
    const prev = root.querySelector("[data-prev]");
    const next = root.querySelector("[data-next]");
    const status = root.querySelector(".carousel__status");
    const bar = root.querySelector(".carousel__progress span");
    const step = () => (slides[1] ? slides[1].offsetLeft - slides[0].offsetLeft : track.clientWidth);
    const update = () => {
      const max = track.scrollWidth - track.clientWidth - 2;
      prev.disabled = track.scrollLeft <= 2;
      next.disabled = track.scrollLeft >= max;
      const perView = Math.max(1, Math.round(track.clientWidth / step()));
      const first = Math.round(track.scrollLeft / step()) + 1;
      const last = Math.min(slides.length, first + perView - 1);
      if (status) status.textContent = (first === last ? first : first + "–" + last) + " di " + slides.length;
      if (bar) bar.style.width = (last / slides.length) * 100 + "%";
    };
    prev.addEventListener("click", () => track.scrollBy({ left: -step(), behavior: reduceMotion ? "auto" : "smooth" }));
    next.addEventListener("click", () => track.scrollBy({ left: step(), behavior: reduceMotion ? "auto" : "smooth" }));
    track.addEventListener("scroll", () => window.requestAnimationFrame(update), { passive: true });
    track.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight") { e.preventDefault(); next.click(); }
      if (e.key === "ArrowLeft") { e.preventDefault(); prev.click(); }
    });
    window.addEventListener("resize", update);
    update();
  });

  /* ---------- Filtro blog ---------- */
  const filterRoot = document.querySelector("[data-filter-root]");
  if (filterRoot) {
    const buttons = filterRoot.querySelectorAll("[data-filter]");
    const items = document.querySelectorAll("[data-cat]");
    const empty = document.querySelector("[data-filter-empty]");
    buttons.forEach((b) => b.addEventListener("click", () => {
      const cat = b.dataset.filter;
      buttons.forEach((x) => x.setAttribute("aria-pressed", String(x === b)));
      let shown = 0;
      items.forEach((it) => {
        const ok = cat === "tutti" || it.dataset.cat === cat;
        it.hidden = !ok;
        if (ok) shown++;
      });
      if (empty) empty.hidden = shown > 0;
    }));
  }

  /* ---------- Indice articolo: voce attiva ---------- */
  const tocLinks = document.querySelectorAll(".toc a");
  if (tocLinks.length && "IntersectionObserver" in window) {
    const map = new Map();
    tocLinks.forEach((a) => { const t = document.querySelector(a.getAttribute("href")); if (t) map.set(t, a); });
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) {
          tocLinks.forEach((l) => l.classList.remove("is-active"));
          const a = map.get(en.target); if (a) a.classList.add("is-active");
        }
      });
    }, { rootMargin: "-20% 0px -70% 0px" });
    map.forEach((_, el) => io.observe(el));
  }

  /* ---------- Consenso cookie ---------- */
  const CONSENT_KEY = "thetis_cookie_consent_v1";
  const banner = document.getElementById("cookie-banner");
  const getConsent = () => store.get(CONSENT_KEY);
  const applyConsent = (c) => {
    if (c && c.maps) loadMaps();
  };
  const saveConsent = (maps) => {
    const c = { necessary: true, maps: !!maps, date: new Date().toISOString() };
    store.set(CONSENT_KEY, c);
    applyConsent(c);
    closeBanner();
  };
  function openBanner(withPrefs) {
    if (!banner) return;
    const c = getConsent();
    const mapsInput = banner.querySelector("#cookie-maps");
    if (mapsInput) mapsInput.checked = !!(c && c.maps);
    banner.classList.toggle("show-prefs", !!withPrefs);
    banner.classList.add("is-open");
    banner.removeAttribute("inert");
  }
  function closeBanner() {
    if (!banner) return;
    banner.classList.remove("is-open");
    banner.setAttribute("inert", "");
  }
  if (banner) {
    banner.querySelector("[data-cookie-accept]").addEventListener("click", () => saveConsent(true));
    banner.querySelector("[data-cookie-reject]").addEventListener("click", () => saveConsent(false));
    banner.querySelector("[data-cookie-close]").addEventListener("click", () => saveConsent(false));
    const prefsBtn = banner.querySelector("[data-cookie-prefs]");
    prefsBtn.addEventListener("click", () => {
      if (banner.classList.contains("show-prefs")) {
        saveConsent(banner.querySelector("#cookie-maps").checked);
      } else {
        banner.classList.add("show-prefs");
        prefsBtn.textContent = "Salva preferenze";
      }
    });
    if (!getConsent()) setTimeout(() => openBanner(false), 600);
    else applyConsent(getConsent());
  }
  document.querySelectorAll("[data-cookie-open]").forEach((b) => b.addEventListener("click", () => {
    const prefsBtn = banner && banner.querySelector("[data-cookie-prefs]");
    if (prefsBtn) prefsBtn.textContent = "Salva preferenze";
    openBanner(true);
  }));

  /* ---------- Mappa Google (caricata solo con consenso) ---------- */
  function loadMaps() {
    document.querySelectorAll(".map-embed[data-src]").forEach((box) => {
      if (box.querySelector("iframe")) return;
      const iframe = document.createElement("iframe");
      iframe.src = box.dataset.src;
      iframe.title = box.dataset.title || "Mappa";
      iframe.loading = "lazy";
      iframe.referrerPolicy = "no-referrer-when-downgrade";
      iframe.allowFullscreen = true;
      const ph = box.querySelector(".map-embed__placeholder");
      if (ph) ph.remove();
      box.appendChild(iframe);
    });
  }
  document.querySelectorAll("[data-load-map]").forEach((b) => b.addEventListener("click", () => {
    const c = getConsent() || {};
    store.set(CONSENT_KEY, { necessary: true, maps: true, date: new Date().toISOString() });
    loadMaps();
    closeBanner();
  }));

  /* ---------- Form contatti ---------- */
  const form = document.getElementById("contact-form");
  if (form) {
    const params = new URLSearchParams(window.location.search);
    const op = params.get("operatore");
    const tr = params.get("trattamento");
    if (op && form.operatore) form.operatore.value = op;
    if (tr && form.trattamento) form.trattamento.value = tr;
    const ts = form.querySelector('[name="form_ts"]');
    if (ts) ts.value = String(Date.now());

    const statusOk = document.getElementById("form-status-ok");
    const statusErr = document.getElementById("form-status-err");
    if (params.get("esito") === "ok" && statusOk) statusOk.classList.add("is-visible");
    if (params.get("esito") === "errore" && statusErr) statusErr.classList.add("is-visible");

    const rules = {
      nome: (v) => v.trim().length >= 2 || "Inserisci il tuo nome.",
      cognome: (v) => v.trim().length >= 2 || "Inserisci il tuo cognome.",
      email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || "Inserisci un indirizzo email valido, ad esempio nome@esempio.it.",
      telefono: (v) => v.trim() === "" || /^[+\d][\d\s./-]{5,}$/.test(v.trim()) || "Il numero può contenere solo cifre, spazi e il prefisso +39.",
      operatore: (v) => v !== "" || "Scegli con chi vuoi essere ricontattato.",
      messaggio: (v) => v.trim().length >= 10 || "Scrivi almeno qualche parola (minimo 10 caratteri).",
      privacy: (_, el) => el.checked || "Per inviare la richiesta è necessario accettare l’informativa privacy."
    };
    const setError = (name, msg) => {
      const el = form.elements[name];
      if (!el) return;
      const field = el.closest(".form-field");
      const err = document.getElementById("err-" + name);
      if (field) field.classList.toggle("has-error", !!msg);
      el.setAttribute("aria-invalid", msg ? "true" : "false");
      if (err) err.textContent = msg || "";
    };
    const validateField = (name) => {
      const el = form.elements[name];
      if (!el || !rules[name]) return true;
      const res = rules[name](el.value || "", el);
      setError(name, res === true ? "" : res);
      return res === true;
    };
    Object.keys(rules).forEach((name) => {
      const el = form.elements[name];
      if (!el) return;
      el.addEventListener("blur", () => { if (el.value !== "" || el.type === "checkbox") validateField(name); });
      el.addEventListener("input", () => { if (el.getAttribute("aria-invalid") === "true") validateField(name); });
      el.addEventListener("change", () => { if (el.getAttribute("aria-invalid") === "true" || el.type === "checkbox") validateField(name); });
    });

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      statusOk && statusOk.classList.remove("is-visible");
      statusErr && statusErr.classList.remove("is-visible");
      let firstInvalid = null;
      Object.keys(rules).forEach((name) => {
        if (!validateField(name) && !firstInvalid) firstInvalid = form.elements[name];
      });
      if (firstInvalid) { firstInvalid.focus(); return; }

      const btn = form.querySelector('[type="submit"]');
      btn.setAttribute("aria-busy", "true");
      btn.disabled = true;
      try {
        const res = await fetch(form.action, {
          method: "POST",
          body: new FormData(form),
          headers: { Accept: "application/json" }
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          form.reset();
          if (ts) ts.value = String(Date.now());
          statusOk.classList.add("is-visible");
          statusOk.focus();
        } else {
          if (data.errors) Object.entries(data.errors).forEach(([k, v]) => setError(k, v));
          statusErr.classList.add("is-visible");
          statusErr.focus();
        }
      } catch (err) {
        statusErr.classList.add("is-visible");
        statusErr.focus();
      } finally {
        btn.removeAttribute("aria-busy");
        btn.disabled = false;
      }
    });
  }

  /* ---------- Anno corrente nel footer ---------- */
  document.querySelectorAll("[data-year]").forEach((el) => { el.textContent = new Date().getFullYear(); });
})();
