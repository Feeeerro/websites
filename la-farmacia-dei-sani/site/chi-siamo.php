<?php
require __DIR__ . '/app/bootstrap.php';
$page = [
    'title' => 'Chi siamo: la storia del pub',
    'description' => 'La storia della Farmacia dei Sani, il pub e hamburgeria di Chieti: burger fatti a mano, prodotti abruzzesi, birre alla spina e tanta compagnia.',
    'path' => '/chi-siamo',
];
require APP . '/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Chi siamo</span></nav>
    <span class="chip">La nostra <strong>storia</strong></span>
    <h1 class="display h1">Sani, ma <span class="accent">golosi</span></h1>
    <p class="lead">Un nome che fa sorridere e una promessa semplice: qui non si curano malanni, si cura il buonumore.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container split">
    <div class="prose reveal">
      <h2 class="display h2" style="margin:0 0 20px">Perché “Farmacia dei Sani”?</h2>
      <p>Tutto è nato nel <?= e(cfg('site.founded')) ?> da un'idea tra amici: un posto a Chieti dove ritrovarsi dopo il lavoro o l'università, mangiare un burger fatto come si deve e bere una birra fresca senza pensieri. Ci serviva un nome, e la battuta venne da sé: <em>se la farmacia è per chi sta male, noi saremo la farmacia di chi sta bene.</em></p>
      <p>Da allora il nostro bancone è diventato una specie di “banco dei medicinali”: le ricette sono i nostri burger, le dosi sono abbondanti e l'unico effetto collaterale è la voglia di tornare.</p>
      <p>Ogni giorno maciniamo la carne di Scottona, prepariamo le salse e tagliamo le patate. Dove possiamo scegliamo prodotti abruzzesi: la porchetta, la scamorza, gli arrosticini, la Centerba per il brindisi finale.</p>
    </div>
    <?= img('pub-bar', 'Il bancone del pub durante una serata', 1200, 800, 'reveal reveal-d1') ?>
  </div>
</section>

<section class="section on-dark dark-band">
  <div class="container">
    <div class="stats reveal">
      <div class="stat"><strong><?= e(cfg('site.founded')) ?></strong><span>anno di apertura</span></div>
      <div class="stat"><strong>180 g</strong><span>di Scottona in ogni burger</span></div>
      <div class="stat"><strong>6</strong><span>spine sempre fresche</span></div>
      <div class="stat"><strong><?= e(cfg('site.followers')) ?>+</strong><span>Sani che ci seguono</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head section-head-center reveal">
      <span class="chip">In cosa crediamo</span>
      <h2 class="display h2">Il nostro <span class="accent">bugiardino</span></h2>
      <p class="lead">Le “indicazioni terapeutiche” della casa.</p>
    </div>
    <div class="value-grid">
      <div class="value-card reveal"><?= icon('burger') ?><h3>Fatto a mano</h3><p>Carne macinata ogni giorno, salse preparate da noi, patate tagliate in cucina. Niente prodotti pronti, solo materie prime che conosciamo.</p></div>
      <div class="value-card is-dark reveal reveal-d1"><?= icon('mountain') ?><h3>Cuore abruzzese</h3><p>Lavoriamo con produttori della zona: porchetta, formaggi, arrosticini e liquori della tradizione accanto ai classici americani.</p></div>
      <div class="value-card reveal reveal-d2"><?= icon('heart') ?><h3>Per tutti</h3><p>Proposte vegetariane e vegane, pane senza glutine e allergeni sempre indicati. A tavola nessuno deve restare a guardare.</p></div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container split">
    <?= img('group', 'Tavolata di amici con burger e contorni', 1200, 800, 'reveal') ?>
    <div class="reveal reveal-d1">
      <h2 class="display h2" style="margin-bottom:18px">Più di un pub, un <span class="accent">punto d'incontro</span></h2>
      <p class="lead">Le partite sul maxischermo, la musica dal vivo del venerdì, i quiz, i compleanni. E da oggi anche l'ordinazione dal tavolo con il QR code, per non perdere neanche un minuto di serata.</p>
      <div class="btn-row" style="margin-top:26px">
        <a href="/prenota" class="btn btn-dark"><?= icon('calendar') ?>Prenota un tavolo</a>
        <a href="/eventi" class="btn btn-outline">Scopri gli eventi</a>
      </div>
    </div>
  </div>
</section>

<?php require APP . '/partials/footer.php'; ?>
