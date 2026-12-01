<?php
/** Sezione orari + contatti + mappa (home e contatti) */
$mapSrc = 'https://www.google.com/maps?q=' . rawurlencode((string) cfg('site.maps_query')) . '&output=embed';
?>
<div class="info-grid">
  <div class="info-card reveal">
    <h2 class="h3">Orari di apertura</h2>
    <?php include APP . '/partials/hours.php'; ?>
    <div class="info-list" style="margin-top:24px">
      <a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener"><?= icon('pin') ?><span><?= e(full_address()) ?></span></a>
      <a href="<?= e(tel_link()) ?>"><?= icon('phone') ?><span><?= e(cfg('site.phone')) ?> — info e tavoli</span></a>
      <a href="<?= e(wa_link('Ciao! Vorrei informazioni')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span>Scrivici su WhatsApp</span></a>
    </div>
  </div>
  <div class="map-box reveal reveal-d1" data-src="<?= e($mapSrc) ?>">
    <div class="map-consent">
      <?= icon('pin', 'big') ?>
      <strong class="h3">Come raggiungerci</strong>
      <p>La mappa è fornita da Google: caricandola accetti che Google riceva alcuni dati di navigazione.</p>
      <div class="btn-row" style="justify-content:center">
        <button type="button" class="btn btn-yellow btn-sm" data-load-map>Mostra la mappa</button>
        <a href="<?= e(maps_link()) ?>" class="btn btn-outline-light btn-sm" target="_blank" rel="noopener">Apri in Maps<?= icon('external') ?></a>
      </div>
    </div>
  </div>
</div>
