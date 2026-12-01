<?php
require __DIR__ . '/app/bootstrap.php';
$faq = content('faq');
$page = [
    'title' => 'Domande frequenti',
    'description' => 'Domande frequenti sulla Farmacia dei Sani di Chieti: prenotazioni, opzioni vegetariane e senza glutine, allergeni, ordini dal tavolo con QR code, pagamenti.',
    'path' => '/faq',
    'schema' => [[
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($q) => [
            '@type' => 'Question',
            'name' => $q['d'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q['r']],
        ], $faq),
    ]],
];
require APP . '/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Domande frequenti</span></nav>
    <span class="chip">Il <strong>bugiardino</strong></span>
    <h1 class="display h1">Domande <span class="accent">frequenti</span></h1>
    <p class="lead">Leggere attentamente le avvertenze prima dell'uso. Se non trovi la risposta, scrivici!</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="faq-list">
      <?php foreach ($faq as $i => $q): ?>
        <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
          <summary><h2 style="font-size:inherit;font-weight:inherit;line-height:1.3"><?= e($q['d']) ?></h2><?= icon('chevron-down') ?></summary>
          <div class="faq-body"><p><?= e($q['r']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:40px">
      <p class="lead" style="margin-bottom:18px">Hai un'altra domanda?</p>
      <div class="btn-row" style="justify-content:center">
        <a href="<?= e(wa_link('Ciao! Ho una domanda')) ?>" class="btn btn-dark" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Chiedi su WhatsApp</a>
        <a href="<?= e(tel_link()) ?>" class="btn btn-outline"><?= icon('phone') ?>Chiama</a>
      </div>
    </div>
  </div>
</section>

<?php require APP . '/partials/footer.php'; ?>
