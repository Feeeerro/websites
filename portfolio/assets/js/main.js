/* =========================================================
   Portfolio v2 · interazioni e animazioni
   Dipendenze opzionali (caricate da CDN): GSAP + ScrollTrigger, Lenis.
   Se non si caricano, il sito funziona comunque senza animazioni.
   ========================================================= */
(function () {
  "use strict";

  /* ---------- Configurazione ---------- */
  var CONFIG = {
    formspreePlaceholder: "TUO_FORM_ID",   // sostituirlo nell'action del form con l'ID Formspree
    blinds: 14                              // numero di strisce nella transizione dell'hero
  };

  var root = document.documentElement;
  var dict = window.I18N || {};
  var currentLang = "it";
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var hasGSAP = !!(window.gsap && window.ScrollTrigger);
  var animate = hasGSAP && !reduceMotion;
  var lenis = null;

  if (hasGSAP) gsap.registerPlugin(ScrollTrigger);

  function t(key) {
    return (dict[currentLang] && dict[currentLang][key]) || (dict.it && dict.it[key]) || "";
  }
  function esc(s) {
    return s.replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; });
  }

  /* ---------- Split del testo (lettere / parole) ---------- */
  function splitChars(el) {
    var text = el.getAttribute("data-text") || el.textContent;
    el.setAttribute("data-text", text);
    el.innerHTML = text.split("").map(function (ch) {
      return '<span class="char">' + (ch === " " ? "&nbsp;" : esc(ch)) + "</span>";
    }).join("");
  }
  function splitWords(el) {
    var words = el.textContent.trim().split(/\s+/);
    el.innerHTML = words.map(function (w) { return '<span class="w">' + esc(w) + "</span>"; }).join(" ");
  }

  /* ---------- Nome gigante adattato alla larghezza ---------- */
  var giantNames = document.querySelectorAll(".giant-name");
  function fitText(el) {
    var span = el.querySelector(".giant-name__text");
    if (!span) return;
    el.style.fontSize = "100px";
    var w = span.getBoundingClientRect().width;
    var avail = el.clientWidth;
    if (w > 0 && avail > 0) el.style.fontSize = (100 * avail / w) * 0.995 + "px";
  }
  function fitAll() { giantNames.forEach(fitText); }

  document.querySelectorAll('[data-split="chars"]').forEach(splitChars);

  /* ---------- Lingua (IT / EN) ---------- */
  function applyLang(lang) {
    if (!dict[lang]) lang = "it";
    currentLang = lang;
    root.lang = lang;

    document.querySelectorAll("[data-i18n]").forEach(function (el) {
      var value = t(el.getAttribute("data-i18n"));
      if (value) el.textContent = value;
    });
    document.querySelectorAll("[data-i18n-attr]").forEach(function (el) {
      el.getAttribute("data-i18n-attr").split(";").forEach(function (pair) {
        var parts = pair.split(":");
        var value = t(parts[1]);
        if (parts[0] && value) el.setAttribute(parts[0].trim(), value);
      });
    });

    document.title = t("meta.title");
    var desc = document.querySelector('meta[name="description"]');
    if (desc) desc.setAttribute("content", t("meta.description"));

    document.querySelectorAll(".lang__btn").forEach(function (btn) {
      btn.setAttribute("aria-pressed", String(btn.dataset.lang === lang));
    });
    updateMenuLabel();
    buildStatements();
    try { localStorage.setItem("lang", lang); } catch (e) { /* ignora */ }
  }

  function initialLang() {
    try { var saved = localStorage.getItem("lang"); if (saved) return saved; } catch (e) { /* ignora */ }
    return (navigator.language || "it").toLowerCase().indexOf("it") === 0 ? "it" : "en";
  }

  document.querySelectorAll(".lang__btn").forEach(function (btn) {
    btn.addEventListener("click", function () { applyLang(btn.dataset.lang); });
  });

  /* ---------- Scroll morbido (Lenis) ---------- */
  if (!reduceMotion && window.Lenis) {
    lenis = new Lenis({ lerp: 0.1, wheelMultiplier: 1 });
    if (hasGSAP) {
      lenis.on("scroll", ScrollTrigger.update);
      gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
      gsap.ticker.lagSmoothing(0);
    } else {
      (function raf(time) { lenis.raf(time); requestAnimationFrame(raf); })(0);
    }
  }

  // Link interni: scroll morbido + focus sulla sezione (accessibilità)
  document.addEventListener("click", function (e) {
    var a = e.target.closest('a[href^="#"]');
    if (!a) return;
    var id = a.getAttribute("href");
    var target = id === "#top" ? document.body : document.querySelector(id);
    if (!target) return;
    e.preventDefault();
    if (menuOpen()) setMenu(false);
    if (lenis) lenis.scrollTo(id === "#top" ? 0 : target, { duration: 1.4 });
    else (id === "#top" ? window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" }) : target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" }));
    if (id !== "#top") {
      if (!target.hasAttribute("tabindex")) target.setAttribute("tabindex", "-1");
      target.focus({ preventScroll: true });
    }
    if (history.replaceState) history.replaceState(null, "", id === "#top" ? location.pathname : id);
  });

  /* ---------- Header: sfondo allo scroll e colore sulle sezioni scure ---------- */
  var header = document.getElementById("header");
  var darkSections = document.querySelectorAll('[data-theme="dark"]');
  var ticking = false;

  function updateHeader() {
    var y = window.scrollY;
    var probe = header.offsetHeight + 1; // colore della sezione appena sotto l'header
    var onDark = menuOpen();
    if (!onDark) {
      darkSections.forEach(function (s) {
        var r = s.getBoundingClientRect();
        if (r.top <= probe && r.bottom >= probe) onDark = true;
      });
    }
    header.classList.toggle("is-scrolled", y > 10);
    header.classList.toggle("is-dark", onDark);
    ticking = false;
  }
  window.addEventListener("scroll", function () {
    if (!ticking) { ticking = true; requestAnimationFrame(updateHeader); }
  }, { passive: true });

  /* ---------- Menu mobile ---------- */
  var menuBtn = document.querySelector(".menu-btn");
  var menu = document.getElementById("menu");
  function menuOpen() { return menuBtn && menuBtn.getAttribute("aria-expanded") === "true"; }
  function updateMenuLabel() {
    if (menuBtn) menuBtn.setAttribute("aria-label", t(menuOpen() ? "nav.close" : "nav.open"));
  }
  function setMenu(open) {
    if (!menuBtn) return;
    menuBtn.setAttribute("aria-expanded", String(open));
    menu.hidden = !open;
    document.body.classList.toggle("menu-open", open);
    if (lenis) { open ? lenis.stop() : lenis.start(); }
    updateMenuLabel();
    updateHeader();
    if (open) { var first = menu.querySelector("a"); if (first) first.focus(); }
  }
  if (menuBtn) {
    menuBtn.addEventListener("click", function () { setMenu(!menuOpen()); });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && menuOpen()) { setMenu(false); menuBtn.focus(); }
    });
    window.addEventListener("resize", function () { if (window.innerWidth > 760 && menuOpen()) setMenu(false); });
  }

  /* ---------- Competenze: voce attiva + scheda ---------- */
  var skillBtns = document.querySelectorAll(".skill");
  var skillCards = document.querySelectorAll(".skill-card");
  function setSkill(i) {
    skillBtns.forEach(function (b) { b.setAttribute("aria-pressed", String(b.dataset.skill === i)); });
    skillCards.forEach(function (c) { c.classList.toggle("is-active", c.dataset.skill === i); });
  }
  skillBtns.forEach(function (b) {
    b.addEventListener("click", function () { setSkill(b.dataset.skill); });
    b.addEventListener("focus", function () { setSkill(b.dataset.skill); });
    b.addEventListener("mouseenter", function () {
      if (window.matchMedia("(hover: hover)").matches) setSkill(b.dataset.skill);
    });
  });

  /* ---------- Frasi: split in parole + accensione allo scroll ---------- */
  var statementTweens = [];
  function buildStatements() {
    statementTweens.forEach(function (tw) { if (tw.scrollTrigger) tw.scrollTrigger.kill(); tw.kill(); });
    statementTweens = [];

    document.querySelectorAll('[data-split="words"]').forEach(function (p) {
      splitWords(p);
      if (!animate) return;
      var block = p.parentElement;
      var words = p.querySelectorAll(".w");
      statementTweens.push(gsap.fromTo(words, { opacity: 0.14 }, {
        opacity: 1, ease: "none", stagger: 0.1,
        scrollTrigger: { trigger: block, start: "top 70%", end: "center 52%", scrub: true }
      }));
      statementTweens.push(gsap.fromTo(p, { opacity: 1, y: 0 }, {
        opacity: 0, y: -40, ease: "none", immediateRender: false,
        scrollTrigger: { trigger: block, start: "center 30%", end: "bottom top", scrub: true }
      }));
    });
    if (animate) ScrollTrigger.refresh();
  }

  /* ---------- Animazioni GSAP ---------- */
  function initAnimations() {
    var heroChars = document.querySelectorAll(".hero .char");
    var intro = document.querySelectorAll('[data-anim="intro"]');
    var photo = document.querySelector(".hero__photo");

    // Stati iniziali impostati da GSAP, poi si toglie la classe di attesa
    // y: 0 azzera lo spostamento in px che GSAP leggerebbe dal CSS di attesa
    gsap.set(heroChars, { y: 0, yPercent: 105 });
    gsap.set(intro, { autoAlpha: 0, y: 24 });
    gsap.set(photo, { autoAlpha: 0, y: 40 });
    root.classList.remove("anim-pending");

    gsap.timeline({ defaults: { ease: "expo.out" } })
      .to(heroChars, { yPercent: 0, duration: 1.3, stagger: 0.035 }, 0.1)
      .to(photo, { autoAlpha: 1, y: 0, duration: 1.4 }, 0.35)
      .to(intro, { autoAlpha: 1, y: 0, duration: 1.1, stagger: 0.09 }, 0.55);

    // Strisce: la sezione scura "taglia" il nome mentre si scorre
    var blinds = document.querySelector(".blinds");
    if (blinds) {
      for (var i = 0; i < CONFIG.blinds; i++) blinds.appendChild(document.createElement("i"));
      gsap.to(blinds.children, {
        scaleY: 1, ease: "none",
        stagger: { each: 0.09, from: "end" },
        scrollTrigger: { trigger: ".hero", start: "top top", end: "bottom top", scrub: true }
      });
    }
    gsap.to(photo, {
      yPercent: -6, ease: "none",
      scrollTrigger: { trigger: ".hero", start: "top top", end: "bottom top", scrub: true }
    });

    // Progetti: immagine che si apre + testi che salgono
    document.querySelectorAll(".work").forEach(function (work) {
      var frame = work.querySelector(".work__frame");
      var info = work.querySelector(".work__info").children;

      // (niente parallasse sugli screenshot: hanno già l'effetto hover in CSS sul transform)
      gsap.fromTo(frame, { clipPath: "inset(14% 10% 14% 10%)" }, {
        clipPath: "inset(0% 0% 0% 0%)", ease: "power2.out",
        scrollTrigger: { trigger: work, start: "top 90%", end: "top 40%", scrub: 0.6 }
      });
      gsap.from(info, {
        autoAlpha: 0, y: 26, duration: 0.9, stagger: 0.07, ease: "power3.out",
        scrollTrigger: { trigger: work, start: "top 72%", once: true }
      });
    });

    // Competenze
    gsap.from(".skill", {
      autoAlpha: 0, y: 40, duration: 1, stagger: 0.08, ease: "power3.out",
      scrollTrigger: { trigger: ".skills__list", start: "top 80%", once: true }
    });
    gsap.from(".skills__panel", {
      autoAlpha: 0, y: 30, duration: 1, ease: "power3.out",
      scrollTrigger: { trigger: ".skills__grid", start: "top 80%", once: true }
    });

    // Elementi generici
    document.querySelectorAll('[data-anim="fade"], .skills__note p, .section-head').forEach(function (el) {
      gsap.from(el, {
        autoAlpha: 0, y: 30, duration: 1, ease: "power3.out",
        scrollTrigger: { trigger: el, start: "top 88%", once: true }
      });
    });

    // Contatti
    gsap.from(".contact__title span", {
      yPercent: 60, autoAlpha: 0, duration: 1.1, stagger: 0.12, ease: "expo.out",
      scrollTrigger: { trigger: ".contact", start: "top 70%", once: true }
    });
    gsap.from(".form > *", {
      autoAlpha: 0, y: 20, duration: 0.8, stagger: 0.06, ease: "power3.out",
      scrollTrigger: { trigger: ".form", start: "top 85%", once: true }
    });

    // Nome nel footer: lettere che salgono
    gsap.fromTo(".giant-name--footer .char", { yPercent: 105 }, {
      yPercent: 0, duration: 1.2, stagger: 0.03, ease: "expo.out",
      scrollTrigger: { trigger: ".giant-name--footer", start: "top 98%", once: true }
    });
  }

  /* ---------- Form contatti (Formspree) ---------- */
  var form = document.getElementById("contact-form");
  if (form) {
    var status = form.querySelector(".form-status");
    var submitBtn = form.querySelector('button[type="submit"]');
    var fields = [
      { el: form.elements.name, err: "f-name-err", valid: function (v) { return v.trim().length > 1; } },
      { el: form.elements.email, err: "f-email-err", valid: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()); } },
      { el: form.elements.message, err: "f-message-err", valid: function (v) { return v.trim().length > 4; } }
    ];
    var setStatus = function (msg, type) {
      status.textContent = msg;
      status.className = "form-status" + (type ? " is-" + type : "");
    };
    var check = function (f) {
      var ok = f.valid(f.el.value);
      f.el.setAttribute("aria-invalid", String(!ok));
      document.getElementById(f.err).hidden = ok;
      return ok;
    };
    fields.forEach(function (f) {
      f.el.addEventListener("blur", function () { if (f.el.value) check(f); });
      f.el.addEventListener("input", function () { if (f.el.getAttribute("aria-invalid") === "true") check(f); });
    });

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var firstInvalid = null;
      fields.forEach(function (f) { if (!check(f) && !firstInvalid) firstInvalid = f.el; });
      if (firstInvalid) { setStatus(t("contact.fixErrors"), "error"); firstInvalid.focus(); return; }

      // Formspree non ancora configurato: nessuna email esposta, solo un avviso
      if (form.action.indexOf(CONFIG.formspreePlaceholder) !== -1) {
        setStatus(t("contact.notReady"), "error");
        return;
      }

      submitBtn.setAttribute("aria-busy", "true");
      submitBtn.disabled = true;
      setStatus(t("contact.sending"));
      fetch(form.action, { method: "POST", body: new FormData(form), headers: { Accept: "application/json" } })
        .then(function (res) {
          if (!res.ok) throw new Error("HTTP " + res.status);
          form.reset();
          fields.forEach(function (f) { f.el.removeAttribute("aria-invalid"); });
          setStatus(t("contact.success"), "success");
        })
        .catch(function () { setStatus(t("contact.fail"), "error"); })
        .finally(function () { submitBtn.removeAttribute("aria-busy"); submitBtn.disabled = false; });
    });
  }

  /* ---------- Avvio ---------- */
  var year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();

  applyLang(initialLang());
  updateHeader();
  window.addEventListener("load", updateHeader);

  // Aspetta i font (max 1.5s) per misurare correttamente il nome gigante
  var fontsReady = document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve();
  Promise.race([fontsReady, new Promise(function (r) { setTimeout(r, 1500); })]).then(function () {
    fitAll();
    if (animate) {
      ScrollTrigger.addEventListener("refreshInit", fitAll);
      initAnimations();
      ScrollTrigger.refresh();
      updateHeader();
    } else {
      root.classList.remove("anim-pending");
      var to;
      window.addEventListener("resize", function () { clearTimeout(to); to = setTimeout(fitAll, 120); });
    }
  });
})();
