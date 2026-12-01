/* =========================================================
   Blari — interazioni del sito
   ========================================================= */
(function () {
  "use strict";
  document.documentElement.classList.add("js");

  var CFG = window.BLARI_CONFIG || {};
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  var ICON_ARROW = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>';
  var ICON_X = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';

  /* ---------- Anno nel footer ---------- */
  $$("[data-year]").forEach(function (el) { el.textContent = new Date().getFullYear(); });

  /* ---------- Link WhatsApp / email da config ---------- */
  function waLink(text) {
    return "https://wa.me/" + (CFG.whatsapp || "") + (text ? "?text=" + encodeURIComponent(text) : "");
  }
  $$("[data-wa]").forEach(function (a) {
    a.href = waLink(a.getAttribute("data-wa") || "Ciao Blari! Vorrei qualche informazione.");
    a.target = "_blank"; a.rel = "noopener";
  });
  $$("[data-mail]").forEach(function (a) {
    a.href = "mailto:" + CFG.email;
    if (a.hasAttribute("data-mail-text")) a.textContent = CFG.email;
  });

  /* ---------- Header: sfondo allo scroll ---------- */
  var header = $(".header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 24); };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---------- Menu mobile ---------- */
  var menu = $(".mobile-menu");
  var openBtn = $(".menu-toggle");
  if (menu && openBtn) {
    var closeBtn = $(".mobile-menu .menu-close");
    var setMenu = function (open) {
      menu.classList.toggle("is-open", open);
      openBtn.setAttribute("aria-expanded", String(open));
      menu.setAttribute("aria-hidden", String(!open));
      document.body.style.overflow = open ? "hidden" : "";
      if (open) { closeBtn.focus(); } else { openBtn.focus(); }
    };
    openBtn.addEventListener("click", function () { setMenu(true); });
    closeBtn.addEventListener("click", function () { setMenu(false); });
    menu.addEventListener("keydown", function (e) { if (e.key === "Escape") setMenu(false); });
    $$("a", menu).forEach(function (a) { a.addEventListener("click", function () { setMenu(false); }); });
  }

  /* ---------- Entrata hero ---------- */
  var hero = $(".hero");
  if (hero) requestAnimationFrame(function () { setTimeout(function () { hero.classList.add("is-in"); }, 60); });

  /* ---------- Hero: cambio colore ---------- */
  $$(".hero__colors button").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var img = $(".hero__product img");
      $$(".hero__colors button").forEach(function (b) { b.setAttribute("aria-pressed", "false"); });
      btn.setAttribute("aria-pressed", "true");
      img.src = btn.getAttribute("data-src");
      img.alt = btn.getAttribute("data-alt");
    });
  });

  /* ---------- Comparsa allo scroll ---------- */
  var revealEls = $$("[data-reveal]");
  if ("IntersectionObserver" in window && !reduceMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("is-visible"); io.unobserve(en.target); }
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add("is-visible"); });
  }

  /* ---------- Carosello curvo ---------- */
  var stage = $(".curve__stage");
  if (stage) {
    var track = $(".curve__track", stage);
    // duplico gli elementi per il loop continuo
    var originals = $$(".curve__item", track);
    originals.forEach(function (it) {
      var c = it.cloneNode(true); c.setAttribute("aria-hidden", "true"); track.appendChild(c);
    });
    var items = $$(".curve__item", track);
    var x = 0, speed = 0.45, paused = reduceMotion, hovering = false, half = 0;
    var measure = function () { half = track.scrollWidth / 2; };
    measure(); window.addEventListener("resize", measure);
    var bend = function () {
      var w = window.innerWidth, cx = w / 2;
      items.forEach(function (it) {
        var r = it.getBoundingClientRect();
        var d = (r.left + r.width / 2 - cx) / (w / 2); // -1 .. 1
        d = Math.max(-1.4, Math.min(1.4, d));
        var k = w < 720 ? 0.5 : 1; // curva più morbida su mobile, immagini più vicine
        var rot = d * -28 * k, z = Math.abs(d) * 90 * k, y = Math.abs(d) * Math.abs(d) * 22 * k;
        it.style.transform = "translateY(" + (-y) + "px) translateZ(" + z + "px) rotateY(" + rot + "deg)";
      });
    };
    var tick = function () {
      if (!paused && !hovering) { x -= speed; if (-x >= half) x += half; track.style.transform = "translateX(" + x + "px)"; }
      bend();
      raf = requestAnimationFrame(tick);
    };
    var raf;
    var visible = true;
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (en) {
        visible = en[0].isIntersecting;
        if (visible && !raf) raf = requestAnimationFrame(tick);
        if (!visible && raf) { cancelAnimationFrame(raf); raf = null; }
      }).observe(stage);
    } else { raf = requestAnimationFrame(tick); }
    stage.addEventListener("mouseenter", function () { hovering = true; });
    stage.addEventListener("mouseleave", function () { hovering = false; });
    stage.addEventListener("focusin", function () { hovering = true; });
    stage.addEventListener("focusout", function () { hovering = false; });
    var pauseBtn = $(".pause-btn");
    var renderPause = function () {
      pauseBtn.setAttribute("aria-pressed", String(paused));
      pauseBtn.innerHTML = paused
        ? '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4v16l13-8Z"/></svg> Riprendi'
        : '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg> Metti in pausa';
    };
    if (pauseBtn) { renderPause(); pauseBtn.addEventListener("click", function () { paused = !paused; renderPause(); }); }
  }

  /* ---------- Filtri collezione ---------- */
  var filters = $$(".filter");
  if (filters.length) {
    var cards = $$("[data-cat]");
    var count = $(".results-count");
    filters.forEach(function (f) {
      f.addEventListener("click", function () {
        var cat = f.getAttribute("data-filter");
        filters.forEach(function (b) { b.setAttribute("aria-pressed", String(b === f)); });
        var n = 0;
        cards.forEach(function (c) {
          var show = cat === "tutti" || c.getAttribute("data-cat").split(" ").indexOf(cat) > -1;
          c.classList.toggle("is-hidden", !show); if (show) n++;
        });
        if (count) count.textContent = n + (n === 1 ? " prodotto" : " prodotti");
      });
    });
  }

  /* ---------- Pagina prodotto: galleria e colore ---------- */
  var gallery = $(".gallery");
  var state = { color: "Verde Campo" };
  var COLORS = {
    "Verde Campo": { cut: "assets/img/zaino-verde.png", blank: "assets/img/zaino-verde-blank.png", alt: "Zaino Trasferta verde, vista frontale" },
    "Nero Notte": { cut: "assets/img/zaino-nero.png", blank: "assets/img/zaino-nero-blank.png", alt: "Zaino Trasferta nero, vista frontale" }
  };
  function showMain(src, alt, isPhoto) {
    var main = $(".gallery__main");
    var img = $("img", main);
    img.classList.add("is-hidden");
    setTimeout(function () {
      img.src = src; img.alt = alt;
      img.className = (isPhoto ? "photo" : "cutout") + " is-hidden";
      requestAnimationFrame(function () { img.classList.remove("is-hidden"); });
    }, reduceMotion ? 0 : 160);
  }
  if (gallery) {
    $$(".gallery__thumbs button").forEach(function (b) {
      b.addEventListener("click", function () {
        $$(".gallery__thumbs button").forEach(function (x) { x.setAttribute("aria-pressed", "false"); });
        b.setAttribute("aria-pressed", "true");
        var t = $("img", b);
        showMain(t.getAttribute("data-full") || t.src, t.alt, t.classList.contains("photo"));
        var c = b.getAttribute("data-color");
        if (c) setColor(c, true);
      });
    });
  }
  function setColor(name, fromThumb) {
    if (!COLORS[name]) return;
    state.color = name;
    $$(".color-option").forEach(function (o) { o.setAttribute("aria-pressed", String(o.getAttribute("data-color") === name)); });
    var label = $("[data-color-label]"); if (label) label.textContent = name;
    if (!fromThumb && gallery) {
      showMain(COLORS[name].cut, COLORS[name].alt, false);
      $$(".gallery__thumbs button").forEach(function (x) { x.setAttribute("aria-pressed", String(x.getAttribute("data-color") === name)); });
    }
    // sincronizzo anche l'anteprima personalizzazione
    var radio = $('input[name="bag-color"][value="' + name + '"]'); if (radio) radio.checked = true;
    var bagImg = $(".custom__bag img"); if (bagImg) { bagImg.src = COLORS[name].blank; bagImg.alt = "Anteprima personalizzazione su " + COLORS[name].alt.toLowerCase(); }
  }
  $$(".color-option").forEach(function (o) {
    o.addEventListener("click", function () { setColor(o.getAttribute("data-color")); });
  });

  /* ---------- Personalizzazione: anteprima live ---------- */
  var customForm = $("#custom-form");
  if (customForm) {
    var textInput = $("#custom-text");
    var out = $(".custom__text");
    var counter = $("#custom-count");
    var max = parseInt(textInput.getAttribute("maxlength"), 10) || 14;
    var update = function () {
      var style = customForm.querySelector('input[name="style"]:checked').value;
      var color = customForm.querySelector('input[name="thread"]:checked').value;
      var val = textInput.value;
      if (style === "number") {
        val = val.replace(/\D/g, "").slice(0, 2);
        if (textInput.value !== val) textInput.value = val;
      }
      out.textContent = val || (style === "number" ? "10" : "Il tuo nome");
      out.style.opacity = val ? "1" : ".45";
      out.setAttribute("data-style", style);
      out.setAttribute("data-color", color);
      counter.textContent = textInput.value.length + "/" + (style === "number" ? 2 : max);
      textInput.setAttribute("inputmode", style === "number" ? "numeric" : "text");
      $("#custom-text-label").textContent = style === "number" ? "Numero di maglia" : "Nome o iniziali";
      $("#custom-hint").textContent = style === "number" ? "Solo cifre, massimo 2." : "Lettere, numeri e punto. Massimo 14 caratteri.";
      textInput.setAttribute("maxlength", style === "number" ? "2" : String(max));
    };
    customForm.addEventListener("input", update);
    customForm.addEventListener("change", function (e) {
      if (e.target.name === "bag-color") setColor(e.target.value);
      update();
    });
    update();
    customForm.addEventListener("submit", function (e) {
      e.preventDefault();
      var style = customForm.querySelector('input[name="style"]:checked');
      var color = customForm.querySelector('input[name="thread"]:checked');
      openPreorder({
        product: "Zaino Trasferta",
        color: state.color,
        custom: textInput.value ? (textInput.value + " · " + style.getAttribute("data-label") + " · " + color.getAttribute("data-label")) : ""
      });
    });
  }

  /* ---------- Dialog pre-ordine ---------- */
  var PRODUCTS = {
    "Zaino Trasferta": { colors: ["Verde Campo", "Nero Notte"], img: { "Verde Campo": "assets/img/zaino-verde.png", "Nero Notte": "assets/img/zaino-nero.png" }, price: "79 €" },
    "Pochette Spogliatoio": { colors: ["Da definire"], price: "39 €" },
    "Borsone Ritiro": { colors: ["Da definire"], price: "89 €" },
    "Kit Prima Squadra": { colors: ["Da definire"], price: "139 €" }
  };
  var dialog;
  function buildDialog() {
    dialog = document.createElement("dialog");
    dialog.className = "preorder";
    dialog.setAttribute("aria-labelledby", "po-title");
    var opts = Object.keys(PRODUCTS).map(function (p) { return '<option value="' + p + '">' + p + " · " + PRODUCTS[p].price + "</option>"; }).join("");
    dialog.innerHTML =
      '<div class="preorder__head"><div><h2 id="po-title">Prenota in anteprima</h2>' +
      "<p>Nessun pagamento adesso. Ti ricontattiamo noi appena il prodotto è pronto, per confermare prezzo e consegna.</p></div>" +
      '<button type="button" class="preorder__close" aria-label="Chiudi">' + ICON_X + "</button></div>" +
      '<form novalidate>' +
      '<div class="summary"><img alt="" src="assets/img/zaino-verde.png"><div><strong data-po-name>Zaino Trasferta</strong><span data-po-meta>Verde Campo</span></div></div>' +
      '<div class="form-row"><div class="form-field"><label for="po-product">Prodotto</label><select id="po-product" name="prodotto">' + opts + "</select></div>" +
      '<div class="form-field"><label for="po-color">Colore</label><select id="po-color" name="colore"></select></div></div>' +
      '<div class="form-field"><label for="po-custom">Personalizzazione <span class="opt">(facoltativa)</span></label><input id="po-custom" name="personalizzazione" type="text" maxlength="60" placeholder="Es. FILIPPO D. · Firma · Tono su tono"></div>' +
      '<div class="form-row"><div class="form-field"><label for="po-name">Nome <span class="req" aria-hidden="true">*</span></label><input id="po-name" name="nome" type="text" autocomplete="name" required aria-describedby="po-name-err"><span class="field-error" id="po-name-err"></span></div>' +
      '<div class="form-field"><label for="po-email">Email <span class="req" aria-hidden="true">*</span></label><input id="po-email" name="email" type="email" autocomplete="email" required aria-describedby="po-email-err"><span class="field-error" id="po-email-err"></span></div></div>' +
      '<div class="form-field"><label for="po-phone">Telefono / WhatsApp <span class="opt">(facoltativo)</span></label><input id="po-phone" name="telefono" type="tel" autocomplete="tel"></div>' +
      '<label class="check"><input type="checkbox" name="privacy" required aria-describedby="po-priv-err"><span>Ho letto l\'<a href="#" data-privacy>informativa privacy</a> e acconsento a essere ricontattato per questo pre-ordine. <span class="req" aria-hidden="true">*</span></span></label>' +
      '<span class="field-error" id="po-priv-err" style="display:block;margin:-12px 0 12px"></span>' +
      '<button type="submit" class="btn btn--green btn--block">Invia la prenotazione <span class="btn__dot">' + ICON_ARROW + "</span></button>" +
      '<p class="form-status" role="status" aria-live="polite"></p></form>';
    document.body.appendChild(dialog);

    var sel = $("#po-product", dialog), colSel = $("#po-color", dialog);
    var refresh = function () {
      var p = PRODUCTS[sel.value];
      var keep = colSel.value;
      colSel.innerHTML = p.colors.map(function (c) { return "<option>" + c + "</option>"; }).join("");
      if (p.colors.indexOf(keep) > -1) colSel.value = keep;
      colSel.disabled = p.colors.length < 2;
      var img = $(".summary img", dialog);
      if (p.img) { img.src = p.img[colSel.value] || p.img[p.colors[0]]; img.style.visibility = "visible"; } else { img.style.visibility = "hidden"; }
      $("[data-po-name]", dialog).textContent = sel.value + " · " + p.price;
      $("[data-po-meta]", dialog).textContent = p.colors.length > 1 ? colSel.value : "In arrivo";
    };
    sel.addEventListener("change", refresh);
    colSel.addEventListener("change", refresh);
    dialog._refresh = refresh;
    $(".preorder__close", dialog).addEventListener("click", function () { dialog.close(); });
    dialog.addEventListener("click", function (e) { if (e.target === dialog) dialog.close(); });

    var form = $("form", dialog);
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate(form)) return;
      var data = formData(form);
      var msg = "Ciao Blari! Vorrei prenotare in anteprima:\n" +
        "• " + data.prodotto + " — " + data.colore + "\n" +
        (data.personalizzazione ? "• Personalizzazione: " + data.personalizzazione + "\n" : "") +
        "Nome: " + data.nome + "\nEmail: " + data.email + (data.telefono ? "\nTelefono: " + data.telefono : "");
      submitForm(form, "Pre-ordine", data, msg, "Prenotazione ricevuta! Ti scriviamo entro 48 ore.");
    });
  }
  function openPreorder(opts) {
    if (!dialog) buildDialog();
    opts = opts || {};
    var sel = $("#po-product", dialog);
    if (opts.product && PRODUCTS[opts.product]) sel.value = opts.product;
    dialog._refresh();
    if (opts.color) { $("#po-color", dialog).value = opts.color; dialog._refresh(); }
    $("#po-custom", dialog).value = opts.custom || "";
    $(".form-status", dialog).textContent = "";
    $(".form-status", dialog).className = "form-status";
    dialog.showModal();
    setTimeout(function () { $("#po-name", dialog).focus(); }, 50);
  }
  $$("[data-preorder]").forEach(function (b) {
    b.addEventListener("click", function (e) {
      e.preventDefault();
      var v = (b.getAttribute("data-preorder") || "").split("|");
      openPreorder({ product: v[0] || "Zaino Trasferta", color: v[1] === "current" ? state.color : v[1] });
    });
  });

  /* ---------- Validazione e invio moduli ---------- */
  function formData(form) {
    var o = {};
    $$("input, select, textarea", form).forEach(function (el) {
      if (!el.name || el.type === "checkbox") return;
      o[el.name] = el.value.trim();
    });
    return o;
  }
  function setError(el, msg) {
    var id = (el.getAttribute("aria-describedby") || "").split(" ")[0];
    var box = id && document.getElementById(id);
    if (msg) { el.setAttribute("aria-invalid", "true"); } else { el.removeAttribute("aria-invalid"); }
    if (box) box.textContent = msg || "";
  }
  function validate(form) {
    var firstBad = null;
    $$("[required]", form).forEach(function (el) {
      var msg = "";
      if (el.type === "checkbox" && !el.checked) msg = "Serve il tuo consenso per poterti ricontattare.";
      else if (el.type !== "checkbox" && !el.value.trim()) msg = "Questo campo è obbligatorio.";
      else if (el.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(el.value.trim())) msg = "Controlla l'email: manca qualcosa (es. nome@email.it).";
      setError(el, msg);
      if (msg && !firstBad) firstBad = el;
    });
    if (firstBad) firstBad.focus();
    return !firstBad;
  }
  // validazione al blur, non mentre si scrive
  document.addEventListener("blur", function (e) {
    var el = e.target;
    if (!el.matches || !el.matches("form [required]") || el.type === "checkbox") return;
    if (el.value.trim()) {
      var bad = el.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(el.value.trim());
      setError(el, bad ? "Controlla l'email: manca qualcosa (es. nome@email.it)." : "");
    }
  }, true);

  function submitForm(form, kind, data, waMessage, okText) {
    var status = $(".form-status", form);
    var btn = $('[type="submit"]', form);
    var done = function (ok, text) {
      btn.disabled = false;
      status.className = "form-status " + (ok ? "is-ok" : "is-error");
      status.textContent = text;
      if (ok) form.reset();
    };
    btn.disabled = true;
    status.className = "form-status"; status.textContent = "Invio in corso…";
    if (CFG.formEndpoint) {
      data._tipo = kind;
      fetch(CFG.formEndpoint, { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, body: JSON.stringify(data) })
        .then(function (r) { if (!r.ok) throw new Error(); done(true, okText); })
        .catch(function () { done(false, "Invio non riuscito. Riprova tra poco oppure scrivici su WhatsApp."); });
    } else if (waMessage) {
      window.open(waLink(waMessage), "_blank", "noopener");
      done(true, "Ti abbiamo aperto WhatsApp con il messaggio pronto: premi Invia per completare.");
    } else {
      setTimeout(function () { done(true, okText); }, 500);
    }
  }

  // Newsletter
  $$("form[data-newsletter]").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var input = $('input[type="email"]', form);
      var status = form.parentNode.querySelector(".form-status");
      var v = input.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) {
        status.className = "form-status is-error";
        status.textContent = v ? "Controlla l'email: manca qualcosa (es. nome@email.it)." : "Inserisci la tua email per iscriverti.";
        input.setAttribute("aria-invalid", "true"); input.focus(); return;
      }
      input.removeAttribute("aria-invalid");
      var btn = $('[type="submit"]', form); btn.disabled = true;
      status.className = "form-status"; status.textContent = "Iscrizione in corso…";
      var finish = function (ok) {
        btn.disabled = false;
        status.className = "form-status " + (ok ? "is-ok" : "is-error");
        status.textContent = ok ? "Sei in squadra! Ti scriviamo alla prossima uscita." : "Iscrizione non riuscita. Riprova tra poco.";
        if (ok) form.reset();
      };
      if (CFG.formEndpoint) {
        fetch(CFG.formEndpoint, { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, body: JSON.stringify({ _tipo: "Newsletter", email: v }) })
          .then(function (r) { finish(r.ok); }).catch(function () { finish(false); });
      } else { setTimeout(function () { finish(true); }, 500); }
    });
  });

  // Contatti
  var contactForm = $("#contact-form");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate(contactForm)) return;
      var d = formData(contactForm);
      var msg = "Ciao Blari! [" + d.motivo + "]\n" + d.messaggio + "\n\n" + d.nome + " — " + d.email + (d.telefono ? " — " + d.telefono : "");
      submitForm(contactForm, "Contatto", d, msg, "Messaggio inviato! Ti rispondiamo entro 48 ore.");
    });
  }
})();
