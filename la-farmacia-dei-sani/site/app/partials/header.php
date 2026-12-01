<?php
/**
 * Intestazione comune. Prima di includerla definire $page:
 *   title, description, path (es. '/menu'), opzionali: noindex, schema (array JSON-LD), body_class, og_image
 */
$page = ($page ?? []) + [
    'title' => cfg('site.name'),
    'description' => '',
    'path' => '/',
    'noindex' => false,
    'schema' => [],
    'body_class' => '',
    'og_image' => '/assets/img/og-image.jpg',
];
$siteName = cfg('site.name');
$fullTitle = $page['path'] === '/' ? $page['title'] : $page['title'] . ' | ' . $siteName . ' Chieti';
$canonical = abs_url($page['path']);

$nav = [
    ['/', 'Home'],
    ['/menu', 'Menù'],
    ['/chi-siamo', 'Chi siamo'],
    ['/galleria', 'Galleria'],
    ['/eventi', 'Eventi'],
    ['/contatti', 'Contatti'],
];
$navLeft = array_slice($nav, 0, 3);
$navRight = array_slice($nav, 3);

// Dati strutturati Restaurant (SEO locale) presenti su tutte le pagine
$dayMap = [0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];
$opening = [];
foreach (cfg('hours') as $d => $slots) {
    foreach ($slots as [$o, $c]) {
        $opening[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $dayMap[$d], 'opens' => $o, 'closes' => $c];
    }
}
$restaurantSchema = [
    '@context' => 'https://schema.org',
    '@type' => ['Restaurant', 'BarOrPub'],
    '@id' => abs_url('/#ristorante'),
    'name' => $siteName,
    'description' => 'Pub e hamburgeria a Chieti: burger di Scottona, fritti, arrosticini e birre alla spina.',
    'url' => abs_url('/'),
    'logo' => abs_url('/assets/img/icon-512.png'),
    'image' => [abs_url('/assets/img/og-image.jpg'), abs_url('/assets/img/hero.webp')],
    'telephone' => cfg('site.phone_raw'),
    'email' => cfg('site.email'),
    'priceRange' => cfg('site.price_range'),
    'servesCuisine' => ['Hamburger', 'Pub', 'Cucina abruzzese', 'Americana'],
    'acceptsReservations' => true,
    'menu' => abs_url('/menu'),
    'hasMenu' => abs_url('/menu'),
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => cfg('site.street'),
        'addressLocality' => cfg('site.city'),
        'postalCode' => cfg('site.zip'),
        'addressRegion' => cfg('site.province'),
        'addressCountry' => cfg('site.country'),
    ],
    'openingHoursSpecification' => $opening,
    'sameAs' => array_values(array_filter([cfg('site.facebook'), cfg('site.instagram')])),
    'amenityFeature' => [
        ['@type' => 'LocationFeatureSpecification', 'name' => 'Posti a sedere all\'aperto', 'value' => true],
    ],
];
$schemas = array_merge([$restaurantSchema], $page['schema']);
$isActive = fn(string $href) => $href === '/' ? $page['path'] === '/' : str_starts_with($page['path'], $href);
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
  <?php if ($page['noindex']): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta name="theme-color" content="#17140F">

  <meta property="og:type" content="restaurant">
  <meta property="og:locale" content="it_IT">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($fullTitle) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e(abs_url($page['og_image'])) ?>">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" type="image/png" sizes="48x48" href="/assets/img/favicon-48.png">
  <link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
  <link rel="manifest" href="/site.webmanifest">

  <script>document.documentElement.classList.add('js')</script>
  <link rel="preload" href="/assets/fonts/archivo-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= asset('fonts/fonts.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <?php foreach ($schemas as $s): ?>
  <script type="application/ld+json"><?= json_encode($s, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <?php endforeach; ?>
</head>
<body class="<?= e($page['body_class']) ?>" data-ga="<?= e(cfg('analytics.ga_id')) ?>">
<?php include APP . '/partials/icons.php'; ?>
<a class="skip-link" href="#contenuto">Vai al contenuto</a>

<header class="site-header" id="top">
  <div class="container header-inner">
    <nav class="nav nav-left" aria-label="Navigazione principale">
      <?php foreach ($navLeft as [$href, $label]): ?>
        <a href="<?= $href ?>" class="nav-link<?= $isActive($href) ? ' is-active' : '' ?>"<?= $isActive($href) ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="brand-cell">
      <a href="/" class="brand" aria-label="<?= e($siteName) ?> – Home">
        <img src="/assets/img/logo.jpg" width="400" height="400" alt="Logo <?= e($siteName) ?>">
      </a>
    </div>

    <nav class="nav nav-right" aria-label="Navigazione secondaria">
      <?php foreach ($navRight as [$href, $label]): ?>
        <a href="<?= $href ?>" class="nav-link<?= $isActive($href) ? ' is-active' : '' ?>"<?= $isActive($href) ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="header-mobile">
      <a href="/prenota" class="btn btn-dark btn-sm"><?= icon('calendar') ?>Prenota</a>
      <button class="icon-btn menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Apri il menu">
        <?= icon('menu', 'icon-open') ?><?= icon('x', 'icon-close') ?>
      </button>
    </div>
  </div>

  <div class="mobile-menu" id="mobile-menu" hidden>
    <nav class="container" aria-label="Menu mobile">
      <?php foreach (array_merge($nav, [['/prenota', 'Prenota un tavolo'], ['/faq', 'Domande frequenti'], ['/lavora-con-noi', 'Lavora con noi']]) as [$href, $label]): ?>
        <a href="<?= $href ?>" class="mobile-link<?= $isActive($href) ? ' is-active' : '' ?>"<?= $isActive($href) ? ' aria-current="page"' : '' ?>><?= e($label) ?><?= icon('arrow-right') ?></a>
      <?php endforeach; ?>
      <div class="mobile-menu-contacts">
        <a href="<?= e(tel_link()) ?>"><?= icon('phone') ?><?= e(cfg('site.phone')) ?></a>
        <a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener"><?= icon('pin') ?><?= e(cfg('site.street')) ?>, <?= e(cfg('site.city')) ?></a>
      </div>
    </nav>
  </div>
</header>

<main id="contenuto" tabindex="-1">
