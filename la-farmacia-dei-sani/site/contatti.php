<?php
require __DIR__ . '/app/bootstrap.php';
$page = [
    'title' => 'Contatti, orari e come raggiungerci',
    'description' => 'Contatti della Farmacia dei Sani: Piazzale Guglielmo Marconi 65, Chieti. Telefono e WhatsApp 327 067 1600, orari di apertura e mappa.',
    'path' => '/contatti',
];
require APP . '/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Contatti</span></nav>
    <span class="chip">Ci trovi <strong>qui</strong></span>
    <h1 class="display h1">Contatti e <span class="accent">orari</span></h1>
    <p class="lead">Per prenotare, chiedere informazioni o organizzare una festa: chiamaci, scrivici su WhatsApp o passa a trovarci.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="value-grid" style="margin-bottom:20px">
      <a class="value-card reveal" href="<?= e(tel_link()) ?>" style="text-decoration:none">
        <?= icon('phone') ?><h2 class="h3">Telefono</h2><p><?= e(cfg('site.phone')) ?><br>Info e tavoli</p>
      </a>
      <a class="value-card is-dark reveal reveal-d1" href="<?= e(wa_link('Ciao! Vorrei informazioni')) ?>" target="_blank" rel="noopener" style="text-decoration:none">
        <?= icon('whatsapp') ?><h2 class="h3">WhatsApp</h2><p>Scrivici quando vuoi:<br>rispondiamo il prima possibile</p>
      </a>
      <a class="value-card reveal reveal-d2" href="mailto:<?= e(cfg('site.email')) ?>" style="text-decoration:none">
        <?= icon('mail') ?><h2 class="h3">Email</h2><p style="overflow-wrap:anywhere"><?= e(cfg('site.email')) ?></p>
      </a>
    </div>
    <?php include APP . '/partials/info-section.php'; ?>
    <div class="btn-row" style="justify-content:center;margin-top:36px">
      <a href="<?= e(cfg('site.instagram')) ?>" class="btn btn-outline" target="_blank" rel="noopener"><?= icon('instagram') ?>Instagram</a>
      <a href="<?= e(cfg('site.facebook')) ?>" class="btn btn-outline" target="_blank" rel="noopener"><?= icon('facebook') ?>Facebook</a>
      <a href="/prenota" class="btn btn-dark"><?= icon('calendar') ?>Prenota un tavolo</a>
    </div>
  </div>
</section>

<?php require APP . '/partials/footer.php'; ?>
