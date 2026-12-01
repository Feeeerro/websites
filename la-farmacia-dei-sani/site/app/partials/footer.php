<?php $openNow = is_open_now(); ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <p class="footer-wordmark" aria-hidden="true">Farmacia<br>dei Sani<span>.</span></p>
      <div class="footer-cta">
        <p class="footer-cta-title">Ti aspettiamo per una dose di gusto.</p>
        <p>Prenota online in un minuto o scrivici su WhatsApp: ti rispondiamo subito.</p>
        <div class="btn-row">
          <a href="/prenota" class="btn btn-yellow"><?= icon('calendar') ?>Prenota un tavolo</a>
          <a href="<?= e(wa_link('Ciao! Vorrei informazioni')) ?>" class="btn btn-outline-light" target="_blank" rel="noopener"><?= icon('whatsapp') ?>WhatsApp</a>
        </div>
      </div>
    </div>

    <div class="footer-grid">
      <div>
        <h2 class="footer-title">Dove siamo</h2>
        <address>
          <a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener" class="footer-link"><?= icon('pin') ?><span><?= e(cfg('site.street')) ?><br><?= e(cfg('site.zip')) ?> <?= e(cfg('site.city')) ?> (<?= e(cfg('site.province')) ?>)</span></a>
          <a href="<?= e(tel_link()) ?>" class="footer-link"><?= icon('phone') ?><span><?= e(cfg('site.phone')) ?></span></a>
          <a href="mailto:<?= e(cfg('site.email')) ?>" class="footer-link"><?= icon('mail') ?><span><?= e(cfg('site.email')) ?></span></a>
        </address>
      </div>
      <div>
        <h2 class="footer-title">Orari
          <span class="open-badge <?= $openNow ? 'is-open' : 'is-closed' ?>"><?= $openNow ? 'Aperto ora' : 'Chiuso ora' ?></span>
        </h2>
        <dl class="hours-list">
          <?php foreach (hours_rows() as $r): ?>
            <div class="<?= (int) date('w') === $r['dow'] ? 'is-today' : '' ?>"><dt><?= e($r['day']) ?></dt><dd><?= e($r['text']) ?></dd></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div>
        <h2 class="footer-title">Esplora</h2>
        <ul class="footer-links">
          <li><a href="/menu">Menù</a></li>
          <li><a href="/prenota">Prenota un tavolo</a></li>
          <li><a href="/chi-siamo">Chi siamo</a></li>
          <li><a href="/galleria">Galleria</a></li>
          <li><a href="/eventi">Eventi</a></li>
          <li><a href="/faq">Domande frequenti</a></li>
          <li><a href="/lavora-con-noi">Lavora con noi</a></li>
          <li><a href="/contatti">Contatti</a></li>
        </ul>
      </div>
      <div>
        <h2 class="footer-title">Seguici</h2>
        <div class="social-row">
          <a href="<?= e(cfg('site.instagram')) ?>" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram"><?= icon('instagram') ?></a>
          <a href="<?= e(cfg('site.facebook')) ?>" target="_blank" rel="noopener" class="social-btn" aria-label="Facebook"><?= icon('facebook') ?></a>
          <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="social-btn" aria-label="WhatsApp"><?= icon('whatsapp') ?></a>
        </div>
        <p class="footer-note">Novità, eventi e piatti del giorno li trovi prima di tutto sui nostri social.</p>
      </div>
    </div>

    <div class="footer-legal">
      <p>© <?= date('Y') ?> <?= e(cfg('legal.company')) ?> · <?= e(cfg('legal.vat')) ?> · <?= e(cfg('legal.address')) ?></p>
      <p class="footer-legal-links">
        <a href="/privacy">Privacy policy</a>
        <a href="/cookie">Cookie policy</a>
        <button type="button" class="link-btn" data-cookie-open>Gestisci cookie</button>
        <a href="/staff/" rel="nofollow">Area staff</a>
      </p>
    </div>
  </div>
</footer>

<!-- Barra rapida mobile: chiama, WhatsApp, prenota -->
<nav class="quick-bar" aria-label="Azioni rapide">
  <a href="<?= e(tel_link()) ?>"><?= icon('phone') ?><span>Chiama</span></a>
  <a href="<?= e(wa_link('Ciao! Vorrei prenotare un tavolo')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span>WhatsApp</span></a>
  <a href="/prenota" class="is-primary"><?= icon('calendar') ?><span>Prenota</span></a>
</nav>

<!-- Banner cookie (GDPR) -->
<div class="cookie-banner" id="cookie-banner" role="dialog" aria-modal="false" aria-labelledby="cookie-title" hidden>
  <div class="cookie-inner">
    <div class="cookie-text">
      <p class="cookie-title" id="cookie-title"><?= icon('cookie') ?>Un biscotto prima del burger?</p>
      <p>Usiamo cookie tecnici necessari al funzionamento del sito e, solo con il tuo consenso, cookie statistici per capire come migliorarlo. Dettagli nella <a href="/cookie">cookie policy</a>.</p>
      <div class="cookie-prefs" id="cookie-prefs" hidden>
        <label class="check"><input type="checkbox" checked disabled> <span><strong>Necessari</strong> — sempre attivi</span></label>
        <label class="check"><input type="checkbox" id="cookie-stats"> <span><strong>Statistici</strong> — Google Analytics, in forma anonima</span></label>
      </div>
    </div>
    <div class="cookie-actions">
      <button type="button" class="btn btn-ghost btn-sm" data-cookie="custom">Personalizza</button>
      <button type="button" class="btn btn-outline btn-sm" data-cookie="reject">Rifiuta</button>
      <button type="button" class="btn btn-dark btn-sm" data-cookie="accept">Accetta tutti</button>
    </div>
  </div>
</div>

<script src="<?= asset('js/main.js') ?>" defer></script>
<?php foreach (($page['scripts'] ?? []) as $s): ?>
<script src="<?= asset($s) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
