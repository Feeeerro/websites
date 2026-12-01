<?php
require __DIR__ . '/app/bootstrap.php';
$page = [
    'title' => 'Galleria foto',
    'description' => 'Le foto della Farmacia dei Sani a Chieti: i nostri burger, le birre alla spina, le serate con musica dal vivo e le tavolate tra amici.',
    'path' => '/galleria',
];
require APP . '/partials/header.php';
$sizes = ['burger-dark' => [900, 700], 'woman-burger' => [800, 1000], 'beer-tap' => [900, 1100], 'man-burger' => [800, 1000], 'hand-burger' => [800, 1000], 'group' => [1200, 800], 'pub-music' => [1200, 800], 'pub-interior' => [1200, 800]];
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Galleria</span></nav>
    <span class="chip">Una festa per gli <strong>occhi</strong></span>
    <h1 class="display h1">La <span class="accent">galleria</span></h1>
    <p class="lead">Burger, birre e serate in compagnia. Seguici su Instagram per le foto di ogni giorno.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="gallery-grid">
      <?php foreach (content('galleria') as $g):
        [$w, $h] = $sizes[$g['img']] ?? [900, 700]; ?>
        <button type="button" data-lightbox data-full="/assets/img/<?= e($g['img']) ?>.webp" data-alt="<?= e($g['alt']) ?>" data-caption="<?= e($g['titolo']) ?>" aria-label="Ingrandisci: <?= e($g['alt']) ?>">
          <?= img($g['img'], $g['alt'], $w, $h) ?>
          <span class="cap" aria-hidden="true"><?= e($g['titolo']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:40px">
      <a href="<?= e(cfg('site.instagram')) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('instagram') ?>Seguici su Instagram</a>
    </div>
  </div>
</section>

<dialog class="lightbox" id="lightbox" aria-label="Foto ingrandita">
  <button type="button" class="icon-btn lb-close" aria-label="Chiudi"><?= icon('x') ?></button>
  <button type="button" class="icon-btn lb-nav lb-prev" aria-label="Foto precedente"><?= icon('chevron-left') ?></button>
  <button type="button" class="icon-btn lb-nav lb-next" aria-label="Foto successiva"><?= icon('chevron-right') ?></button>
  <img src="" alt="">
  <p></p>
</dialog>

<?php require APP . '/partials/footer.php'; ?>
