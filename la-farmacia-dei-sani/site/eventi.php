<?php
require __DIR__ . '/app/bootstrap.php';
$page = [
    'title' => 'Eventi: partite, live music e quiz',
    'description' => 'Gli eventi della Farmacia dei Sani a Chieti: partite di Serie A e Champions sul maxischermo, live music ogni venerdì, quiz night e feste private.',
    'path' => '/eventi',
];
require APP . '/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Eventi</span></nav>
    <span class="chip">Non solo <strong>burger</strong></span>
    <h1 class="display h1">Serate da <span class="accent">non perdere</span></h1>
    <p class="lead">Partite, musica dal vivo e quiz: il programma cambia spesso, segui i nostri social per non perdere le date.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="event-grid">
      <?php foreach (content('eventi') as $i => $ev): ?>
        <article class="event-card reveal reveal-d<?= $i ?>">
          <?= img($ev['img'], $ev['titolo'], 1200, 800) ?>
          <div class="event-body">
            <span class="event-when"><?= icon($ev['icona']) ?><?= e($ev['quando']) ?></span>
            <h2 class="h3" style="text-transform:uppercase;font-weight:900"><?= e($ev['titolo']) ?></h2>
            <p><?= e($ev['testo']) ?></p>
            <a href="/prenota" class="text-link" style="margin-top:auto;align-self:flex-start">Prenota il tavolo<?= icon('arrow-right') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section on-dark dark-band">
  <div class="container split">
    <div class="reveal">
      <span class="chip">Feste private</span>
      <h2 class="display h2" style="margin:18px 0">Compleanni, lauree e <span class="accent">cene di gruppo</span></h2>
      <p class="lead">Organizziamo feste su misura con menù dedicati, torta e tutto lo spazio che serve. Raccontaci cosa hai in mente e ti prepariamo una proposta.</p>
      <div class="btn-row" style="margin-top:26px">
        <a href="<?= e(wa_link('Ciao! Vorrei organizzare una festa da voi')) ?>" class="btn btn-yellow" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Scrivici su WhatsApp</a>
        <a href="<?= e(tel_link()) ?>" class="btn btn-outline-light"><?= icon('phone') ?>Chiama</a>
      </div>
    </div>
    <?= img('beer-glasses', 'Brindisi con birre artigianali', 900, 700, 'reveal reveal-d1') ?>
  </div>
</section>

<?php require APP . '/partials/footer.php'; ?>
