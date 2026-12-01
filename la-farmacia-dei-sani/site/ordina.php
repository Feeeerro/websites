<?php
/**
 * Ordinazione dal tavolo. Ogni tavolo ha un QR code che punta a /ordina?t=CODICE
 * (i codici si vedono e si copiano dall'area staff > Tavoli).
 */
require __DIR__ . '/app/bootstrap.php';

$code = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($_GET['t'] ?? '')));
$table = null;
if ($code !== '' && db_ready()) {
    $st = db()->prepare('SELECT id, name, code FROM dining_tables WHERE code = ? AND active = 1');
    $st->execute([$code]);
    $table = $st->fetch() ?: null;
}
// Comitiva attualmente seduta al tavolo (vedi "Sessioni dei tavoli" in app/bootstrap.php)
$session = $table ? current_table_session((int) $table['id']) : '';

// Menù per il client: solo i piatti disponibili, extra già risolti con nome e prezzo
$menu = menu_data();
$clientMenu = [];
foreach ($menu['categorie'] as $cat) {
    $items = [];
    foreach ($cat['voci'] as $v) {
        if (($v['disponibile'] ?? true) === false) { continue; }
        $items[] = [
            'id' => $v['id'],
            'n' => $v['nome'],
            'd' => $v['desc'],
            'p' => $v['prezzo'],
            'img' => $v['img'],
            'ing' => $v['ingredienti'],
            'ex' => array_values(array_map(fn($k) => ['k' => $k, 'n' => $menu['extra'][$k]['nome'], 'p' => $menu['extra'][$k]['prezzo']],
                array_filter($v['extra'], fn($k) => isset($menu['extra'][$k])))),
            'al' => array_map(fn($a) => $menu['allergeni'][$a], $v['allergeni']),
            'tags' => $v['tag'],
        ];
    }
    if ($items) {
        $clientMenu[] = ['id' => $cat['id'], 'n' => $cat['nome'], 'icon' => $cat['icona'], 'items' => $items];
    }
}
$tagLabels = $menu['tag_labels'];
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= $table ? 'Ordina dal ' . e($table['name']) : 'Ordina dal tavolo' ?> | <?= e(cfg('site.name')) ?></title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#17140F">
  <link rel="icon" type="image/png" sizes="48x48" href="/assets/img/favicon-48.png">
  <link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
  <script>document.documentElement.classList.add('js')</script>
  <link rel="stylesheet" href="<?= asset('fonts/fonts.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/ordina.css') ?>">
</head>
<body class="order-app">
<?php include APP . '/partials/icons.php'; ?>

<header class="oa-header">
  <div class="oa-header-inner">
    <a href="/" class="oa-brand" aria-label="<?= e(cfg('site.name')) ?> – sito"><img src="/assets/img/logo.jpg" width="400" height="400" alt=""></a>
    <?php if ($table): ?>
      <div class="oa-table"><span class="muted">Stai ordinando dal</span><strong><?= e($table['name']) ?></strong></div>
      <button type="button" class="oa-orders-btn" id="open-orders" hidden>
        <?= icon('receipt') ?><span>I miei ordini</span><span class="oa-badge" id="orders-count">0</span>
      </button>
    <?php endif; ?>
  </div>
</header>

<?php if (!$table): ?>
  <main class="oa-empty" id="contenuto">
    <div class="badge-ok" style="background:var(--paper)"><?= icon('table') ?></div>
    <h1 class="display h2">Scansiona il <span class="accent">QR code</span> del tuo tavolo</h1>
    <p class="lead">Per ordinare dal telefono inquadra il QR code che trovi sul tavolo: così sappiamo dove portarti i piatti.</p>
    <div class="btn-row" style="justify-content:center">
      <a href="/menu" class="btn btn-dark">Guarda il menù</a>
      <a href="<?= e(tel_link()) ?>" class="btn btn-outline"><?= icon('phone') ?>Chiama</a>
    </div>
  </main>
<?php else: ?>

<main id="contenuto" class="oa-main"
      data-table="<?= e($table['code']) ?>"
      data-table-name="<?= e($table['name']) ?>"
      data-session="<?= e($session) ?>">
  <section class="oa-intro">
    <h1 class="display">Cosa ti <span class="accent">prescriviamo</span> oggi?</h1>
    <p class="muted">Scegli i piatti, personalizzali e invia l'ordine: lo staff lo conferma e lo porta al tavolo. Puoi ordinare più volte. <strong>Il conto si paga alla cassa.</strong></p>
  </section>

  <nav class="oa-cats" aria-label="Categorie">
    <div class="oa-cats-inner">
      <?php foreach ($clientMenu as $c): ?>
        <a class="pill-link" href="#cat-<?= e($c['id']) ?>"><?= icon($c['icon']) ?><?= e($c['n']) ?></a>
      <?php endforeach; ?>
    </div>
  </nav>

  <div class="oa-list">
    <?php foreach ($clientMenu as $c): ?>
      <section id="cat-<?= e($c['id']) ?>" class="oa-section" aria-labelledby="h-<?= e($c['id']) ?>">
        <h2 id="h-<?= e($c['id']) ?>" class="display oa-section-title"><?= e($c['n']) ?></h2>
        <?php foreach ($c['items'] as $it): ?>
          <article class="oa-item">
            <button type="button" class="oa-item-btn" data-add="<?= e($it['id']) ?>" aria-label="Aggiungi <?= e($it['n']) ?>, <?= e(money($it['p'])) ?>">
              <div class="oa-item-text">
                <h3><?= e($it['n']) ?></h3>
                <p><?= e($it['d']) ?></p>
                <div class="oa-item-meta">
                  <span class="price"><?= money($it['p']) ?></span>
                  <?= render_tags($it['tags'], ['veg', 'vegan', 'gf', 'gf_opt', 'spicy']) ?>
                </div>
              </div>
              <?php if ($it['img']): ?>
                <?= img($it['img'], '', 184, 184, 'oa-item-img') ?>
              <?php endif; ?>
              <span class="oa-add" aria-hidden="true"><?= icon('plus') ?></span>
            </button>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endforeach; ?>
    <p class="oa-allergen-note"><?= icon('info') ?> Allergie o intolleranze? Indicale nelle note dell'ordine o chiedi al personale. Elenco allergeni nella scheda di ogni piatto.</p>
  </div>
</main>

<!-- Barra carrello -->
<div class="oa-cartbar" id="cartbar" hidden>
  <button type="button" class="oa-cartbar-btn" id="open-cart">
    <span class="oa-cart-count" id="cart-count">0</span>
    <span>Vedi il tuo ordine</span>
    <strong id="cart-total">0,00 €</strong>
  </button>
</div>

<!-- Scheda piatto -->
<dialog class="sheet" id="item-sheet" aria-labelledby="sheet-title">
  <form method="dialog" class="sheet-inner" id="item-form">
    <div class="sheet-head">
      <h2 id="sheet-title" class="h3"></h2>
      <button type="button" class="icon-btn sheet-close" data-close aria-label="Chiudi"><?= icon('x') ?></button>
    </div>
    <div class="sheet-body">
      <img class="sheet-img" alt="" width="900" height="700" hidden>
      <p class="sheet-desc muted"></p>
      <p class="sheet-allergens"></p>
      <fieldset class="opt-group" id="ing-group">
        <legend>Ingredienti <span class="muted">— togli quelli che non vuoi</span></legend>
        <div class="opt-list" id="ing-list"></div>
      </fieldset>
      <fieldset class="opt-group" id="ex-group">
        <legend>Aggiunte</legend>
        <div class="opt-list" id="ex-list"></div>
      </fieldset>
      <div class="field">
        <label for="item-note">Note per la cucina <span class="muted" style="font-weight:500">(facoltativo)</span></label>
        <input class="input" id="item-note" type="text" maxlength="120" placeholder="Es. cottura ben cotta, salsa a parte">
      </div>
    </div>
    <div class="sheet-foot">
      <div class="stepper" aria-label="Quantità">
        <button type="button" data-qty="-1" aria-label="Diminuisci quantità"><?= icon('minus') ?></button>
        <input type="number" id="item-qty" value="1" min="1" max="20" inputmode="numeric" aria-label="Quantità">
        <button type="button" data-qty="1" aria-label="Aumenta quantità"><?= icon('plus') ?></button>
      </div>
      <button type="submit" class="btn btn-dark oa-grow" id="item-submit">Aggiungi</button>
    </div>
  </form>
</dialog>

<!-- Carrello -->
<dialog class="sheet" id="cart-sheet" aria-labelledby="cart-title">
  <div class="sheet-inner">
    <div class="sheet-head">
      <h2 id="cart-title" class="h3">Il tuo ordine · <?= e($table['name']) ?></h2>
      <button type="button" class="icon-btn sheet-close" data-close aria-label="Chiudi"><?= icon('x') ?></button>
    </div>
    <div class="sheet-body">
      <ul class="cart-lines" id="cart-lines"></ul>
      <div class="field">
        <label for="order-name">Il tuo nome <span class="muted" style="font-weight:500">(facoltativo)</span></label>
        <input class="input" id="order-name" type="text" maxlength="60" autocomplete="given-name" placeholder="Così sappiamo a chi portare cosa">
      </div>
      <div class="field" style="margin-top:14px">
        <label for="order-note">Note per lo staff <span class="muted" style="font-weight:500">(facoltativo)</span></label>
        <textarea class="textarea" id="order-note" maxlength="300" placeholder="Allergie, tempi di uscita, ecc." style="min-height:80px"></textarea>
      </div>
      <p class="notice" style="margin-top:16px;font-size:.92rem"><?= icon('info') ?><span>L'ordine viene <strong>confermato dallo staff</strong> prima della preparazione. Il pagamento si effettua <strong>alla cassa</strong>.</span></p>
      <p class="error-text" id="cart-error" role="alert" style="margin-top:12px"></p>
    </div>
    <div class="sheet-foot">
      <div class="cart-total"><span>Totale</span><strong id="cart-sum">0,00 €</strong></div>
      <button type="button" class="btn btn-dark oa-grow" id="send-order"><?= icon('check') ?>Invia ordine</button>
    </div>
  </div>
</dialog>

<!-- I miei ordini -->
<dialog class="sheet" id="orders-sheet" aria-labelledby="orders-title">
  <div class="sheet-inner">
    <div class="sheet-head">
      <h2 id="orders-title" class="h3">I miei ordini</h2>
      <button type="button" class="icon-btn sheet-close" data-close aria-label="Chiudi"><?= icon('x') ?></button>
    </div>
    <div class="sheet-body">
      <div id="order-sent" class="order-sent" hidden>
        <div class="badge-ok"><?= icon('check') ?></div>
        <p><strong>Ordine inviato!</strong> Lo staff lo sta controllando: qui sotto vedi lo stato aggiornato in tempo reale.</p>
      </div>
      <div id="orders-list" aria-live="polite"></div>
    </div>
    <div class="sheet-foot">
      <button type="button" class="btn btn-outline oa-grow" data-close>Ordina altro</button>
    </div>
  </div>
</dialog>

<script>window.FDS_MENU = <?= json_encode($clientMenu, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
<script src="<?= asset('js/main.js') ?>" defer></script>
<script src="<?= asset('js/ordina.js') ?>" defer></script>
<?php endif; ?>
</body>
</html>
