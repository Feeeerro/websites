<?php
require __DIR__ . '/app/bootstrap.php';

$menu = menu_data();

// Dati strutturati Menu per Google
$menuSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Menu',
    'name' => 'Menù ' . cfg('site.name'),
    'inLanguage' => 'it',
    'hasMenuSection' => array_map(fn($cat) => [
        '@type' => 'MenuSection',
        'name' => $cat['nome'],
        'description' => $cat['descrizione'],
        'hasMenuItem' => array_map(fn($v) => array_filter([
            '@type' => 'MenuItem',
            'name' => $v['nome'],
            'description' => $v['desc'],
            'offers' => ['@type' => 'Offer', 'price' => number_format($v['prezzo'] / 100, 2, '.', ''), 'priceCurrency' => 'EUR'],
            'suitableForDiet' => in_array('vegan', $v['tag'], true) ? 'https://schema.org/VeganDiet'
                : (in_array('veg', $v['tag'], true) ? 'https://schema.org/VegetarianDiet'
                : (in_array('gf', $v['tag'], true) ? 'https://schema.org/GlutenFreeDiet' : null)),
        ]), $cat['voci']),
    ], $menu['categorie']),
];

$page = [
    'title' => 'Menù: burger, fritti, arrosticini e birre',
    'description' => 'Il menù della Farmacia dei Sani a Chieti: burger di Scottona, chicken, fritti, arrosticini, insalate, dolci fatti in casa e birre alla spina. Opzioni vegetariane e senza glutine.',
    'path' => '/menu',
    'schema' => [$menuSchema, [
        '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => abs_url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Menù', 'item' => abs_url('/menu')],
        ],
    ]],
];
require APP . '/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Menù</span></nav>
    <span class="chip">La nostra <strong>ricetta</strong></span>
    <h1 class="display h1">Il <span class="accent">menù</span></h1>
    <p class="lead">Burger fatti a mano, fritti croccanti, sapori d'Abruzzo e birre sempre fresche. Le dosi? Abbondanti, come piace a noi.</p>
    <div class="menu-filters" role="group" aria-label="Filtra i piatti">
      <span class="label">Filtra:</span>
      <button type="button" class="pill-link" data-filter="veg" aria-pressed="false"><?= icon('leaf') ?>Vegetariano</button>
      <button type="button" class="pill-link" data-filter="vegan" aria-pressed="false"><?= icon('leaf') ?>Vegano</button>
      <button type="button" class="pill-link" data-filter="gf" aria-pressed="false"><?= icon('wheat') ?>Senza glutine</button>
      <button type="button" class="pill-link" data-filter="local" aria-pressed="false"><?= icon('mountain') ?>Tipico abruzzese</button>
    </div>
    <p id="filter-status" class="sr-only" aria-live="polite"></p>
  </div>
</section>

<nav class="menu-nav" aria-label="Categorie del menù">
  <div class="container menu-nav-inner">
    <?php foreach ($menu['categorie'] as $cat): ?>
      <a class="pill-link" href="#<?= e($cat['id']) ?>"><?= icon($cat['icona']) ?><?= e($cat['nome']) ?></a>
    <?php endforeach; ?>
  </div>
</nav>

<div class="container">
  <?php foreach ($menu['categorie'] as $n => $cat): ?>
    <section class="menu-section" id="<?= e($cat['id']) ?>" aria-labelledby="h-<?= e($cat['id']) ?>">
      <div class="menu-section-head">
        <span class="num" aria-hidden="true"><?= sprintf('%02d', $n + 1) ?></span>
        <p class="sub"><?= e($cat['sottotitolo']) ?></p>
        <h2 id="h-<?= e($cat['id']) ?>" class="display"><?= e($cat['nome']) ?></h2>
      </div>
      <p class="muted" style="margin:-8px 0 12px;max-width:70ch"><?= e($cat['descrizione']) ?></p>
      <div class="menu-list">
        <?php foreach ($cat['voci'] as $v): ?>
          <article class="menu-item <?= $v['img'] ? '' : 'no-img' ?>" data-tags="<?= e(implode(' ', $v['tag'])) ?>">
            <?php if ($v['img']): ?><?= img($v['img'], $v['nome'], 184, 184) ?><?php endif; ?>
            <div>
              <div class="menu-item-top">
                <h3><?= e($v['nome']) ?></h3>
                <span class="leader" aria-hidden="true"></span>
                <span class="price"><?= money($v['prezzo']) ?></span>
              </div>
              <p><?= e($v['desc']) ?></p>
              <?= render_tags($v['tag']) ?>
              <?php if ($v['allergeni']): ?>
                <div class="allergens" style="margin-top:8px">
                  <span>Allergeni:</span>
                  <?php foreach ($v['allergeni'] as $a): ?>
                    <span class="allergen" title="<?= e($menu['allergeni'][$a]) ?>"><span aria-hidden="true"><?= (int) $a ?></span><span class="sr-only"><?= e($menu['allergeni'][$a]) ?></span></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <section class="section-tight" aria-labelledby="allergeni-title">
    <div class="notice notice-yellow">
      <?= icon('info') ?>
      <div>
        <h2 id="allergeni-title" class="h3" style="font-size:1.2rem;margin-bottom:6px">Allergeni e intolleranze</h2>
        <p>I numeri accanto a ogni piatto indicano gli allergeni presenti secondo il Reg. UE 1169/2011. In cucina utilizziamo anche glutine, frutta a guscio e altri allergeni: non possiamo escludere contaminazioni crociate. <strong>Segnala sempre allergie e intolleranze al personale</strong> prima di ordinare. Alcuni prodotti possono essere surgelati all'origine o abbattuti in loco.</p>
      </div>
    </div>
    <ul class="allergen-legend">
      <?php foreach ($menu['allergeni'] as $n => $label): ?>
        <li><span class="allergen" aria-hidden="true"><?= $n ?></span><?= e($label) ?></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="section-tight center">
    <h2 class="display h2" style="margin-bottom:20px">Hai già l'acquolina?</h2>
    <div class="btn-row" style="justify-content:center">
      <a href="/prenota" class="btn btn-dark btn-lg"><?= icon('calendar') ?>Prenota un tavolo</a>
      <a href="<?= e(tel_link()) ?>" class="btn btn-outline btn-lg"><?= icon('phone') ?>Chiama</a>
    </div>
  </section>
</div>

<?php require APP . '/partials/footer.php'; ?>
