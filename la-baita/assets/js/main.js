/* ==========================================================================
   La Baita — script condiviso
   Nessuna dipendenza. Ogni modulo si attiva solo se trova i suoi elementi.
   ========================================================================== */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* Orari di apertura: 0 = domenica … 6 = sabato. null = chiuso.
     Valori in minuti dalla mezzanotte; 1440 = mezzanotte. */
  var HOURS = {
    0: [19 * 60 + 30, 1440],
    1: null,
    2: [19 * 60 + 30, 1440],
    3: [19 * 60 + 30, 1440],
    4: [19 * 60 + 30, 1440],
    5: [19 * 60 + 30, 1440],
    6: [19 * 60 + 30, 1440]
  };
  var DAY_NAMES = ["domenica", "lunedì", "martedì", "mercoledì", "giovedì", "venerdì", "sabato"];
  var MONTHS = ["gennaio", "febbraio", "marzo", "aprile", "maggio", "giugno", "luglio", "agosto", "settembre", "ottobre", "novembre", "dicembre"];

  function $(sel, ctx) { return (ctx || document).querySelector(sel); }
  function $$(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }
  function pad(n) { return (n < 10 ? "0" : "") + n; }
  function toISODate(d) { return d.getFullYear() + "-" + pad(d.getMonth() + 1) + "-" + pad(d.getDate()); }
  function fromISODate(s) {
    var p = s.split("-");
    return new Date(+p[0], +p[1] - 1, +p[2]);
  }
  function fmtMinutes(m) { return pad(Math.floor(m / 60) % 24) + ":" + pad(m % 60); }
  function fmtDateLong(d) { return DAY_NAMES[d.getDay()] + " " + d.getDate() + " " + MONTHS[d.getMonth()]; }

  /* ---------- Header: stato allo scroll ---------- */
  var header = $(".site-header");
  if (header) {
    var onScroll = function () {
      header.classList.toggle("is-scrolled", window.scrollY > 24);
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---------- Drawer mobile ---------- */
  var toggle = $(".nav-toggle");
  var drawer = $("#mobile-menu");
  if (toggle && drawer) {
    var closeBtn = $(".drawer__close", drawer);
    var lastFocus = null;

    var focusables = function () {
      return $$("a[href], button:not([disabled])", drawer);
    };
    var openDrawer = function () {
      lastFocus = document.activeElement;
      drawer.classList.add("is-open");
      drawer.removeAttribute("inert");
      drawer.setAttribute("aria-hidden", "false");
      toggle.setAttribute("aria-expanded", "true");
      document.body.classList.add("no-scroll");
      setTimeout(function () { (closeBtn || focusables()[0]).focus(); }, 50);
    };
    var closeDrawer = function (restore) {
      drawer.classList.remove("is-open");
      drawer.setAttribute("inert", "");
      drawer.setAttribute("aria-hidden", "true");
      toggle.setAttribute("aria-expanded", "false");
      document.body.classList.remove("no-scroll");
      if (restore !== false && lastFocus) lastFocus.focus();
    };

    toggle.addEventListener("click", openDrawer);
    if (closeBtn) closeBtn.addEventListener("click", function () { closeDrawer(); });
    drawer.addEventListener("keydown", function (e) {
      if (e.key === "Escape") { closeDrawer(); return; }
      if (e.key !== "Tab") return;
      var f = focusables();
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    $$("a", drawer).forEach(function (a) {
      a.addEventListener("click", function () { closeDrawer(false); });
    });
    window.addEventListener("resize", function () {
      if (window.innerWidth >= 960 && drawer.classList.contains("is-open")) closeDrawer(false);
    });
  }

  /* ---------- Barra azioni mobile: si nasconde su footer e campi attivi ---------- */
  var actionBar = $(".action-bar");
  if (actionBar) {
    var footerVisible = false;
    var fieldFocused = false;
    var update = function () {
      actionBar.classList.toggle("is-hidden", footerVisible || fieldFocused);
    };
    var footer = $(".footer-bottom");
    if (footer && "IntersectionObserver" in window) {
      new IntersectionObserver(function (entries) {
        footerVisible = entries[0].isIntersecting;
        update();
      }).observe(footer);
    }
    document.addEventListener("focusin", function (e) {
      fieldFocused = /^(INPUT|SELECT|TEXTAREA)$/.test(e.target.tagName);
      update();
    });
    document.addEventListener("focusout", function () {
      fieldFocused = false;
      setTimeout(update, 100);
    });
  }

  /* ---------- Animazioni in entrata ---------- */
  var reveals = $$(".reveal");
  if (reveals.length) {
    if (reduceMotion || !("IntersectionObserver" in window)) {
      reveals.forEach(function (el) { el.classList.add("is-visible"); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        });
      }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
      reveals.forEach(function (el) { io.observe(el); });
    }
  }

  /* ---------- Schede (piatti in evidenza) ---------- */
  $$("[data-tabs]").forEach(function (root) {
    var tabs = $$('[role="tab"]', root);
    var select = function (tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.setAttribute("aria-selected", on ? "true" : "false");
        t.tabIndex = on ? 0 : -1;
        var panel = document.getElementById(t.getAttribute("aria-controls"));
        if (panel) panel.hidden = !on;
      });
      if (focus) tab.focus();
    };
    tabs.forEach(function (tab, i) {
      tab.addEventListener("click", function () { select(tab); });
      tab.addEventListener("keydown", function (e) {
        var next = null;
        if (e.key === "ArrowRight") next = tabs[(i + 1) % tabs.length];
        if (e.key === "ArrowLeft") next = tabs[(i - 1 + tabs.length) % tabs.length];
        if (e.key === "Home") next = tabs[0];
        if (e.key === "End") next = tabs[tabs.length - 1];
        if (next) { e.preventDefault(); select(next, true); }
      });
    });
  });

  /* ---------- Galleria + lightbox ---------- */
  var lightbox = $("#lightbox");
  var galleryItems = $$("[data-lightbox]");
  if (lightbox && galleryItems.length && typeof lightbox.showModal === "function") {
    var lbImg = $(".lightbox__img", lightbox);
    var lbCap = $(".lightbox__caption", lightbox);
    var current = 0;
    var show = function (i) {
      current = (i + galleryItems.length) % galleryItems.length;
      var item = galleryItems[current];
      var img = $("img", item);
      lbImg.src = item.getAttribute("data-lightbox");
      lbImg.alt = img ? img.alt : "";
      lbCap.textContent = item.getAttribute("data-caption") || (img ? img.alt : "");
    };
    galleryItems.forEach(function (item, i) {
      item.addEventListener("click", function () {
        show(i);
        lightbox.showModal();
      });
    });
    $(".lightbox__close", lightbox).addEventListener("click", function () { lightbox.close(); });
    $(".lightbox__prev", lightbox).addEventListener("click", function () { show(current - 1); });
    $(".lightbox__next", lightbox).addEventListener("click", function () { show(current + 1); });
    lightbox.addEventListener("keydown", function (e) {
      if (e.key === "ArrowLeft") show(current - 1);
      if (e.key === "ArrowRight") show(current + 1);
    });
    lightbox.addEventListener("click", function (e) {
      if (e.target === lightbox) lightbox.close();
    });
  }

  /* ---------- Carosello recensioni ---------- */
  $$("[data-carousel]").forEach(function (root) {
    var track = $(".carousel__track", root.closest("section") || root);
    var prev = $("[data-prev]", root.closest("section") || root);
    var next = $("[data-next]", root.closest("section") || root);
    if (!track || !prev || !next) return;
    var step = function () {
      var card = track.firstElementChild;
      return card ? card.getBoundingClientRect().width + 16 : track.clientWidth;
    };
    var sync = function () {
      prev.disabled = track.scrollLeft < 8;
      next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
    };
    prev.addEventListener("click", function () { track.scrollBy({ left: -step(), behavior: reduceMotion ? "auto" : "smooth" }); });
    next.addEventListener("click", function () { track.scrollBy({ left: step(), behavior: reduceMotion ? "auto" : "smooth" }); });
    track.addEventListener("scroll", function () { window.requestAnimationFrame(sync); }, { passive: true });
    window.addEventListener("resize", sync);
    sync();
  });

  /* ---------- Orari: giorno corrente e stato aperto/chiuso ---------- */
  var now = new Date();
  $$("[data-hours]").forEach(function (table) {
    var row = $('tr[data-day="' + now.getDay() + '"]', table);
    if (row) {
      row.classList.add("is-today");
      var th = $("th", row);
      if (th) {
        var b = document.createElement("span");
        b.className = "today-badge";
        b.textContent = "oggi";
        th.appendChild(b);
      }
    }
  });
  $$("[data-open-status]").forEach(function (el) {
    var mins = now.getHours() * 60 + now.getMinutes();
    var today = HOURS[now.getDay()];
    var open = today && mins >= today[0] && mins < today[1];
    // Dopo mezzanotte non siamo aperti (orario fino alle 24:00)
    var text;
    if (open) {
      text = "Aperto ora · chiude alle " + fmtMinutes(today[1]);
    } else if (today && mins < today[0]) {
      text = "Chiuso ora · apre oggi alle " + fmtMinutes(today[0]);
    } else {
      var d = 1;
      while (d < 8 && !HOURS[(now.getDay() + d) % 7]) d++;
      var nextDay = (now.getDay() + d) % 7;
      text = "Chiuso ora · riapre " + (d === 1 ? "domani" : DAY_NAMES[nextDay]) + " alle " + fmtMinutes(HOURS[nextDay][0]);
    }
    el.textContent = text;
    el.classList.toggle("is-closed", !open);
  });

  /* ---------- Mappa: caricata solo su richiesta ---------- */
  $$("[data-map]").forEach(function (wrap) {
    var btn = $("button", wrap);
    if (!btn) return;
    btn.addEventListener("click", function () {
      var iframe = document.createElement("iframe");
      iframe.src = wrap.getAttribute("data-map");
      iframe.title = "Mappa: La Baita, Via Giuseppe Toniolo 16, Chieti Scalo";
      iframe.loading = "lazy";
      iframe.referrerPolicy = "no-referrer-when-downgrade";
      iframe.setAttribute("allowfullscreen", "");
      wrap.innerHTML = "";
      wrap.appendChild(iframe);
    });
  });

  /* ---------- Prenotazione (solo interfaccia, nessun invio reale) ---------- */
  $$("[data-booking]").forEach(initBooking);

  function initBooking(root) {
    var form = $("form", root);
    var steps = $$(".booking__step", root);
    var stepLabels = $$(".steps li", root);
    var dateInput = $('[name="date"]', root);
    var guestsOut = $(".stepper output", root);
    var guestsInput = $('[name="guests"]', root);
    var minus = $("[data-minus]", root);
    var plus = $("[data-plus]", root);
    var slotsWrap = $(".slots", root);
    var summary = $(".booking__summary", root);
    var timeInput = $('[name="time"]', root);
    var groupHint = $("[data-group-hint]", root);
    var MIN_G = 1, MAX_G = 20;

    var today = new Date();
    today.setHours(0, 0, 0, 0);
    var max = new Date(today);
    max.setDate(max.getDate() + 90);
    dateInput.min = toISODate(today);
    dateInput.max = toISODate(max);

    // Primo giorno utile (salta il lunedì)
    var first = new Date(today);
    while (!HOURS[first.getDay()]) first.setDate(first.getDate() + 1);
    dateInput.value = toISODate(first);

    var setGuests = function (n) {
      n = Math.max(MIN_G, Math.min(MAX_G, n));
      guestsInput.value = n;
      guestsOut.textContent = n + (n === 1 ? " persona" : " persone");
      minus.disabled = n <= MIN_G;
      plus.disabled = n >= MAX_G;
      if (groupHint) groupHint.hidden = n < 10;
    };
    setGuests(+guestsInput.value || 2);
    minus.addEventListener("click", function () { setGuests(+guestsInput.value - 1); });
    plus.addEventListener("click", function () { setGuests(+guestsInput.value + 1); });

    var goTo = function (i) {
      steps.forEach(function (s, k) { s.hidden = k !== i; });
      stepLabels.forEach(function (l, k) {
        l.classList.toggle("is-active", k === i);
        l.classList.toggle("is-done", k < i);
        if (k === i) l.setAttribute("aria-current", "step"); else l.removeAttribute("aria-current");
      });
      var heading = $("[data-step-focus]", steps[i]);
      if (heading) heading.focus({ preventScroll: true });
      var top = root.getBoundingClientRect().top + window.scrollY - 110;
      if (root.getBoundingClientRect().top < 80) window.scrollTo({ top: top, behavior: reduceMotion ? "auto" : "smooth" });
    };

    var setError = function (field, msg) {
      var wrap = field.closest(".field");
      if (!wrap) return;
      var err = $(".field__error span", wrap);
      if (msg) {
        wrap.classList.add("has-error");
        if (err) err.textContent = msg;
        field.setAttribute("aria-invalid", "true");
      } else {
        wrap.classList.remove("has-error");
        field.removeAttribute("aria-invalid");
      }
    };

    var validateDate = function () {
      var v = dateInput.value;
      if (!v) { setError(dateInput, "Scegli una data."); return false; }
      var d = fromISODate(v);
      if (d < today) { setError(dateInput, "La data è già passata: scegline una a partire da oggi."); return false; }
      if (d > max) { setError(dateInput, "Accettiamo prenotazioni fino a 90 giorni in anticipo."); return false; }
      if (!HOURS[d.getDay()]) { setError(dateInput, "Il lunedì siamo chiusi. Scegli un altro giorno."); return false; }
      setError(dateInput, null);
      return true;
    };
    dateInput.addEventListener("change", validateDate);

    // Disponibilità simulata e stabile per ogni data
    var buildSlots = function (d, guests) {
      var hours = HOURS[d.getDay()];
      var seed = d.getFullYear() * 400 + d.getMonth() * 31 + d.getDate() + guests * 7;
      var isToday = d.getTime() === today.getTime();
      var nowMins = new Date().getHours() * 60 + new Date().getMinutes();
      var list = [];
      for (var m = hours[0]; m <= 22 * 60 + 30; m += 30) {
        seed = (seed * 9301 + 49297) % 233280;
        var full = seed / 233280 < (d.getDay() === 6 || d.getDay() === 5 ? 0.38 : 0.2);
        if (isToday && m < nowMins + 60) full = true;
        list.push({ m: m, full: full });
      }
      return list;
    };

    var renderSlots = function () {
      var d = fromISODate(dateInput.value);
      var list = buildSlots(d, +guestsInput.value);
      slotsWrap.innerHTML = "";
      timeInput.value = "";
      var anyFree = false;
      list.forEach(function (s) {
        var b = document.createElement("button");
        b.type = "button";
        b.className = "slot";
        b.textContent = fmtMinutes(s.m);
        b.setAttribute("aria-pressed", "false");
        if (s.full) {
          b.disabled = true;
          b.setAttribute("aria-label", fmtMinutes(s.m) + ", non disponibile");
        } else {
          anyFree = true;
        }
        b.addEventListener("click", function () {
          $$(".slot", slotsWrap).forEach(function (x) { x.setAttribute("aria-pressed", "false"); });
          b.setAttribute("aria-pressed", "true");
          timeInput.value = fmtMinutes(s.m);
          var err = $("[data-slot-error]", root);
          if (err) err.hidden = true;
        });
        slotsWrap.appendChild(b);
      });
      var none = $("[data-no-slots]", root);
      if (none) none.hidden = anyFree;
      summary.innerHTML =
        '<span class="chip"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg>' + fmtDateLong(d) + "</span>" +
        '<span class="chip"><svg class="icon" aria-hidden="true"><use href="#i-users"/></svg>' + guestsOut.textContent + "</span>";
    };

    var checkBtn = $("[data-check]", root);
    checkBtn.addEventListener("click", function () {
      if (!validateDate()) { dateInput.focus(); return; }
      // Breve attesa simulata per dare un riscontro visivo
      var label = checkBtn.innerHTML;
      checkBtn.disabled = true;
      checkBtn.innerHTML = '<span class="spinner" aria-hidden="true"></span> Verifico…';
      setTimeout(function () {
        checkBtn.disabled = false;
        checkBtn.innerHTML = label;
        renderSlots();
        goTo(1);
      }, reduceMotion ? 0 : 650);
    });

    $("[data-to-details]", root).addEventListener("click", function () {
      if (!timeInput.value) {
        var err = $("[data-slot-error]", root);
        if (err) err.hidden = false;
        var firstFree = $(".slot:not(:disabled)", slotsWrap);
        if (firstFree) firstFree.focus();
        return;
      }
      var chips = summary.innerHTML + '<span class="chip"><svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg>ore ' + timeInput.value + "</span>";
      $(".booking__summary--final", root).innerHTML = chips;
      goTo(2);
    });
    $$("[data-back]", root).forEach(function (b) {
      b.addEventListener("click", function () { goTo(+b.getAttribute("data-back")); });
    });

    var nameI = $('[name="name"]', root);
    var phoneI = $('[name="phone"]', root);
    var emailI = $('[name="email"]', root);
    var privacyI = $('[name="privacy"]', root);

    var validators = {
      name: function () {
        var ok = nameI.value.trim().length >= 2;
        setError(nameI, ok ? null : "Inserisci nome e cognome.");
        return ok;
      },
      phone: function () {
        var digits = phoneI.value.replace(/[^\d]/g, "");
        var ok = digits.length >= 8 && digits.length <= 15;
        setError(phoneI, ok ? null : "Inserisci un numero valido, ad esempio 351 123 4567.");
        return ok;
      },
      email: function () {
        var v = emailI.value.trim();
        var ok = !v || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
        setError(emailI, ok ? null : "Controlla l'email: manca la @ o il dominio.");
        return ok;
      },
      privacy: function () {
        var ok = privacyI.checked;
        setError(privacyI, ok ? null : "Serve il consenso per gestire la prenotazione.");
        return ok;
      }
    };
    [nameI, phoneI, emailI].forEach(function (el) {
      el.addEventListener("blur", function () { if (el.value) validators[el.name](); });
      el.addEventListener("input", function () {
        if (el.closest(".field").classList.contains("has-error")) validators[el.name]();
      });
    });
    privacyI.addEventListener("change", validators.privacy);

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var order = ["name", "phone", "email", "privacy"];
      var firstBad = null;
      order.forEach(function (k) {
        if (!validators[k]() && !firstBad) firstBad = { name: nameI, phone: phoneI, email: emailI, privacy: privacyI }[k];
      });
      if (firstBad) { firstBad.focus(); return; }

      var submit = $('[type="submit"]', form);
      var label = submit.innerHTML;
      submit.disabled = true;
      submit.innerHTML = '<span class="spinner" aria-hidden="true"></span> Invio in corso…';
      setTimeout(function () {
        submit.disabled = false;
        submit.innerHTML = label;
        var d = fromISODate(dateInput.value);
        $("[data-success-text]", root).textContent =
          "Grazie " + nameI.value.trim().split(" ")[0] + "! Abbiamo ricevuto la richiesta per " +
          guestsOut.textContent + " " + fmtDateLong(d) + " alle " + timeInput.value +
          ". Ti confermiamo il tavolo con una chiamata o un messaggio al " + phoneI.value.trim() + ".";
        stepLabels.forEach(function (l) { l.classList.add("is-done"); l.classList.remove("is-active"); });
        goTo(3);
        stepLabels.forEach(function (l) { l.classList.add("is-done"); l.classList.remove("is-active"); l.removeAttribute("aria-current"); });
      }, reduceMotion ? 0 : 900);
    });

    var again = $("[data-again]", root);
    if (again) {
      again.addEventListener("click", function () {
        form.reset();
        dateInput.value = toISODate(first);
        setGuests(2);
        goTo(0);
      });
    }
  }

  /* ---------- Modulo eventi (solo interfaccia) ---------- */
  $$("[data-simple-form]").forEach(function (form) {
    var status = $("[data-form-status]", form);
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var firstBad = null;
      $$("[required]", form).forEach(function (el) {
        var wrap = el.closest(".field");
        var ok = el.type === "checkbox" ? el.checked : el.value.trim() !== "";
        if (ok && el.type === "tel") ok = el.value.replace(/[^\d]/g, "").length >= 8;
        if (wrap) wrap.classList.toggle("has-error", !ok);
        if (ok) el.removeAttribute("aria-invalid"); else el.setAttribute("aria-invalid", "true");
        if (!ok && !firstBad) firstBad = el;
      });
      if (firstBad) { firstBad.focus(); return; }
      var btn = $('[type="submit"]', form);
      var label = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner" aria-hidden="true"></span> Invio in corso…';
      setTimeout(function () {
        btn.disabled = false;
        btn.innerHTML = label;
        form.reset();
        if (status) {
          status.hidden = false;
          status.focus();
        }
      }, reduceMotion ? 0 : 900);
    });
  });

  /* ---------- Menu: categoria attiva durante lo scroll ---------- */
  var menuLinks = $$(".menu-nav a.tab");
  if (menuLinks.length && "IntersectionObserver" in window) {
    var byId = {};
    menuLinks.forEach(function (a) { byId[a.getAttribute("href").slice(1)] = a; });
    var setActive = function (id) {
      menuLinks.forEach(function (a) {
        var on = a === byId[id];
        a.classList.toggle("is-active", on);
        if (on) {
          a.setAttribute("aria-current", "true");
          var bar = a.parentElement;
          var left = a.offsetLeft - bar.clientWidth / 2 + a.clientWidth / 2;
          bar.scrollTo({ left: left, behavior: reduceMotion ? "auto" : "smooth" });
        } else {
          a.removeAttribute("aria-current");
        }
      });
    };
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) setActive(e.target.id); });
    }, { rootMargin: "-35% 0px -60% 0px" });
    $$(".menu-section").forEach(function (s) { spy.observe(s); });
  }

  /* ---------- Anno nel footer ---------- */
  $$("[data-year]").forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
