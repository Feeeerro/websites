/* Farmacia dei Sani — script comuni del sito pubblico */
(function () {
  'use strict';

  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const store = {
    get(k) { try { return JSON.parse(localStorage.getItem(k)); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* storage non disponibile */ } },
  };

  /* Centra un pulsante nella sua barra a scorrimento orizzontale SENZA muovere la pagina
     (scrollIntoView sposterebbe anche lo scroll verticale, causando un "salto"). */
  window.fdsCenterPill = function (el) {
    const bar = el.parentElement;
    if (!bar || bar.scrollWidth <= bar.clientWidth) return;
    const left = el.offsetLeft - bar.offsetLeft - (bar.clientWidth - el.offsetWidth) / 2;
    bar.scrollTo({ left: Math.max(0, left), behavior: reduceMotion ? 'auto' : 'smooth' });
  };

  /* ---------- Toast ---------- */
  let toastTimer;
  window.fdsToast = function (msg) {
    let t = $('.toast');
    if (!t) {
      t = document.createElement('div');
      t.className = 'toast';
      t.setAttribute('role', 'status');
      t.setAttribute('aria-live', 'polite');
      document.body.appendChild(t);
    }
    t.innerHTML = '<svg class="i" aria-hidden="true"><use href="#i-check"/></svg><span></span>';
    t.querySelector('span').textContent = msg;
    t.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => t.classList.remove('is-visible'), 3500);
  };

  /* ---------- Header ---------- */
  const header = $('.site-header');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  const toggle = $('.menu-toggle');
  const drawer = $('#mobile-menu');
  if (toggle && drawer) {
    const setOpen = (open) => {
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Chiudi il menu' : 'Apri il menu');
      drawer.hidden = !open;
      document.body.style.overflow = open ? 'hidden' : '';
    };
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') { setOpen(false); toggle.focus(); }
    });
    window.addEventListener('resize', () => { if (window.innerWidth > 960) setOpen(false); });
  }

  /* ---------- Comparsa allo scroll ---------- */
  const reveals = $$('.reveal');
  if (reveals.length && 'IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }

  /* ---------- Galleria a polaroid: frecce ---------- */
  $$('[data-track]').forEach((wrap) => {
    const track = $('.polaroid-track', wrap);
    const step = () => Math.max(240, track.clientWidth * 0.7);
    $('[data-track-prev]', wrap)?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: reduceMotion ? 'auto' : 'smooth' }));
    $('[data-track-next]', wrap)?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: reduceMotion ? 'auto' : 'smooth' }));
  });

  /* ---------- Mappa: caricata solo su richiesta (privacy) ---------- */
  $$('[data-load-map]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const box = btn.closest('.map-box');
      const iframe = document.createElement('iframe');
      iframe.src = box.dataset.src;
      iframe.title = 'Mappa: come raggiungerci';
      iframe.loading = 'lazy';
      iframe.referrerPolicy = 'no-referrer-when-downgrade';
      iframe.allowFullscreen = true;
      box.innerHTML = '';
      box.appendChild(iframe);
    });
  });

  /* ---------- Cookie banner + Google Analytics ---------- */
  const banner = $('#cookie-banner');
  const gaId = document.body.dataset.ga;
  const loadGA = () => {
    if (!gaId || window.__gaLoaded) return;
    window.__gaLoaded = true;
    const s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(gaId);
    document.head.appendChild(s);
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', gaId, { anonymize_ip: true });
  };
  if (banner) {
    const prefs = $('#cookie-prefs');
    const stats = $('#cookie-stats');
    const consent = store.get('fds_consent');
    const save = (s) => {
      store.set('fds_consent', { stats: !!s, ts: Date.now() });
      banner.hidden = true;
      if (s) loadGA();
    };
    if (!consent) banner.hidden = false;
    else if (consent.stats) loadGA();

    banner.addEventListener('click', (e) => {
      const b = e.target.closest('[data-cookie]');
      if (!b) return;
      const act = b.dataset.cookie;
      if (act === 'accept') save(true);
      else if (act === 'reject') save(false);
      else if (act === 'custom') {
        if (prefs.hidden) { prefs.hidden = false; b.textContent = 'Salva scelte'; stats.focus(); }
        else save(stats.checked);
      }
    });
    $$('[data-cookie-open]').forEach((b) => b.addEventListener('click', () => {
      const c = store.get('fds_consent');
      stats.checked = !!(c && c.stats);
      prefs.hidden = false;
      $('[data-cookie="custom"]', banner).textContent = 'Salva scelte';
      banner.hidden = false;
      stats.focus();
    }));
  }

  /* ---------- Pagina menù: filtri e categoria attiva ---------- */
  const menuNav = $('.menu-nav');
  if (menuNav) {
    const links = $$('.menu-nav .pill-link[href^="#"]');
    const sections = links.map((l) => $(l.getAttribute('href'))).filter(Boolean);
    if ('IntersectionObserver' in window) {
      const spy = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
          if (!en.isIntersecting) return;
          links.forEach((l) => {
            const on = l.getAttribute('href') === '#' + en.target.id;
            l.classList.toggle('is-active', on);
            if (on) window.fdsCenterPill(l);
          });
        });
      }, { rootMargin: '-40% 0px -55% 0px' });
      sections.forEach((s) => spy.observe(s));
    }
    const filterBtns = $$('[data-filter]');
    const status = $('#filter-status');
    filterBtns.forEach((btn) => btn.addEventListener('click', () => {
      const active = btn.getAttribute('aria-pressed') !== 'true';
      filterBtns.forEach((b) => b.setAttribute('aria-pressed', 'false'));
      btn.setAttribute('aria-pressed', String(active));
      const f = active ? btn.dataset.filter : '';
      let shown = 0;
      $$('.menu-item').forEach((it) => {
        const tags = (it.dataset.tags || '').split(' ');
        const ok = !f || tags.includes(f) || (f === 'gf' && tags.includes('gf_opt')) || (f === 'veg' && tags.includes('vegan'));
        it.hidden = !ok;
        if (ok) shown++;
      });
      $$('.menu-section').forEach((s) => { s.hidden = !$$('.menu-item:not([hidden])', s).length; });
      if (status) status.textContent = f ? shown + ' piatti mostrati' : 'Tutti i piatti mostrati';
    }));
  }

  /* ---------- Lightbox galleria ---------- */
  const lb = $('#lightbox');
  if (lb && typeof lb.showModal === 'function') {
    const items = $$('[data-lightbox]');
    const img = $('img', lb);
    const cap = $('p', lb);
    let idx = 0;
    const show = (i) => {
      idx = (i + items.length) % items.length;
      const b = items[idx];
      img.src = b.dataset.full;
      img.alt = b.dataset.alt || '';
      cap.textContent = b.dataset.caption || '';
    };
    items.forEach((b, i) => b.addEventListener('click', () => { show(i); lb.showModal(); }));
    $('.lb-close', lb).addEventListener('click', () => lb.close());
    $('.lb-prev', lb).addEventListener('click', () => show(idx - 1));
    $('.lb-next', lb).addEventListener('click', () => show(idx + 1));
    lb.addEventListener('click', (e) => { if (e.target === lb) lb.close(); });
    lb.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') show(idx - 1);
      if (e.key === 'ArrowRight') show(idx + 1);
    });
  }
})();
