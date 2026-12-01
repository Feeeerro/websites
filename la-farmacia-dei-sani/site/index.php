<?php
require __DIR__ . '/app/bootstrap.php';

$page = [
    'title' => 'Farmacia dei Sani | Pub, Hamburgeria e Birreria a Chieti',
    'description' => 'Pub e hamburgeria a Chieti in Piazzale Marconi: burger di Scottona, fritti, arrosticini, birre alla spina, partite e live music. Prenota il tuo tavolo online.',
    'path' => '/',
];
$menu = menu_data();
$idx = menu_index();
$signature = array_map(fn($id) => $idx[$id], ['dose-doppia', 'sciroppo-della-nonna', 'pollo-sano', 'antidoto-veg']);
$openNow = is_open_now();
$todayHours = hours_rows()[((int) date('w') + 6) % 7]['text'];

require APP . '/partials/header.php';
?>

<!-- HERO -->
<section class="hero" aria-labelledby="hero-title">
  <div class="container">
    <span class="chip reveal">Fatto <strong>a mano</strong>, servito con <strong>gusto</strong></span>
    <h1 id="hero-title" class="display h1 reveal reveal-d1">La ricetta per <span class="accent">stare bene</span></h1>
    <p class="lead reveal reveal-d2">Burger di Scottona, fritti croccanti, arrosticini e birre sempre fresche. Il pub di Chieti dove si viene per mangiare e si resta per la compagnia.</p>
  </div>
  <div class="container-wide hero-media reveal reveal-d3">
    <picture>
      <source media="(max-width: 720px)" srcset="/assets/img/hero-m.webp" width="900" height="700">
      <img class="hero-img" src="/assets/img/hero.webp" width="1920" height="900" alt="Serata al pub con amici al bancone e birre alla spina" fetchpriority="high">
    </picture>
    <a href="/prenota" class="hero-badge" aria-label="Prenota un tavolo">
      <svg class="ring" viewBox="0 0 120 120" aria-hidden="true">
        <defs><path id="ring-path" d="M60,60 m-48,0 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/></defs>
        <text><textPath href="#ring-path" textLength="296" lengthAdjust="spacing">Prenota un tavolo • Prenota un tavolo •</textPath></text>
      </svg>
      <?= icon('arrow-down') ?>
    </a>
    <div class="hero-facts">
      <span class="fact"><span class="dot <?= $openNow ? '' : 'is-closed' ?>"></span><?= $openNow ? 'Aperto ora · oggi ' . e($todayHours) : ($todayHours === 'Chiuso' ? 'Oggi giorno di chiusura' : 'Chiuso ora · oggi ' . e($todayHours)) ?></span>
      <a class="fact" href="<?= e(maps_link()) ?>" target="_blank" rel="noopener"><?= icon('pin') ?><?= e(cfg('site.street')) ?></a>
      <a class="fact" href="<?= e(tel_link()) ?>"><?= icon('phone') ?><?= e(cfg('site.phone')) ?></a>
    </div>
  </div>
</section>

<!-- CHI SIAMO -->
<section class="section" aria-labelledby="about-title">
  <div class="container about-grid">
    <div class="reveal">
      <span class="chip">Chi siamo</span>
      <h2 id="about-title" class="display h2">Una farmacia dove <span class="accent">l'unica cura</span> è il buon cibo</h2>
      <p class="lead">Dal <?= e(cfg('site.founded')) ?> prescriviamo burger fatti a mano, birra alla spina e serate in compagnia. Carne macinata ogni giorno, pane sfornato per noi e prodotti abruzzesi dove possiamo: niente scorciatoie, solo dosi abbondanti.</p>
      <div class="btn-row" style="margin-top:28px">
        <a href="/chi-siamo" class="btn btn-dark">La nostra storia<?= icon('arrow-right') ?></a>
        <a href="/menu" class="btn btn-outline">Guarda il menù</a>
      </div>
      <div class="proof">
        <div class="avatars" aria-hidden="true">
          <?= img('woman-burger', '', 92, 92, '', true) ?>
          <?= img('man-burger', '', 92, 92, '', true) ?>
          <?= img('hand-burger', '', 92, 92, '', true) ?>
        </div>
        <div class="proof-text">
          <strong><?= e(cfg('site.followers')) ?>+ Sani ci seguono</strong>
          <span>e ogni sera riempiono i nostri tavoli</span>
        </div>
      </div>
    </div>
    <div class="about-side reveal reveal-d1">
      <p class="kicker">Il gusto di stare insieme, ogni sera.</p>
      <?= img('about', 'Amici a tavola con burger, patatine e contorni', 900, 1000, 'about-img') ?>
    </div>
  </div>
</section>

<!-- MENÙ -->
<section class="section" style="padding-top:0" aria-labelledby="menu-title">
  <div class="container">
    <div class="menu-teaser">
      <aside class="menu-feature reveal">
        <?= icon('burger') ?>
        <h3 class="h3">Le nostre ricette</h3>
        <p class="muted">Carne di Scottona, pane brioche e salse fatte da noi.</p>
        <ol>
          <li>Ricetta Classica</li>
          <li>Dose Doppia</li>
          <li>Il Ricostituente</li>
          <li>Sciroppo della Nonna</li>
          <li>Antidoto Veg</li>
        </ol>
        <a href="/menu#burger" class="text-link">Tutti i burger<?= icon('arrow-right') ?></a>
      </aside>
      <div>
        <div class="menu-teaser-head reveal">
          <h2 id="menu-title" class="display h2">Il tuo prossimo <span class="accent">burger preferito</span> ti aspetta</h2>
          <a href="/menu" class="chip">Sfoglia il menù <?= icon('arrow-right') ?></a>
        </div>
        <div class="cat-grid">
          <?php
          $styles = ['', '', 'is-dark', '', 'is-yellow', ''];
          foreach (array_slice($menu['categorie'], 1) as $i => $cat): ?>
            <a href="/menu#<?= e($cat['id']) ?>" class="cat-card reveal reveal-d<?= $i % 3 ?> <?= $styles[$i] ?? '' ?>">
              <?= icon($cat['icona']) ?>
              <h3><?= e($cat['nome']) ?></h3>
              <p><?= e($cat['sottotitolo']) ?> · <?= count($cat['voci']) ?> proposte</p>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <h3 class="display h3" style="margin:64px 0 24px">I più ordinati</h3>
    <div class="dish-grid">
      <?php foreach ($signature as $i => $d): ?>
        <article class="dish-card reveal reveal-d<?= $i % 4 ?>">
          <?= img($d['img'], $d['nome'] . ': ' . $d['desc'], 900, 700) ?>
          <span class="price-tag"><?= money($d['prezzo']) ?></span>
          <div class="dish-body">
            <h4 class="h3" style="font-size:1.2rem"><?= e($d['nome']) ?></h4>
            <p><?= e($d['desc']) ?></p>
            <?= render_tags($d['tag']) ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PRENOTA -->
<section class="section" style="padding-top:0" aria-labelledby="reserve-title">
  <div class="container reserve-grid">
    <div class="reveal">
      <span class="chip">Prenota il tuo tavolo</span>
      <h2 id="reserve-title" class="display h2">Prenota ora, <span class="accent">la cura migliore</span> è in compagnia</h2>
      <p class="lead">Scegli giorno, orario e quante persone siete: ricevi subito la conferma della richiesta via email. Preferisci la chat? Scrivici su WhatsApp.</p>
      <div class="btn-row">
        <a href="/prenota" class="btn btn-dark btn-lg"><?= icon('calendar') ?>Prenota un tavolo</a>
        <a href="<?= e(wa_link('Ciao! Vorrei prenotare un tavolo')) ?>" class="btn btn-outline btn-lg" target="_blank" rel="noopener"><?= icon('whatsapp') ?>WhatsApp</a>
      </div>
    </div>
    <div class="collage reveal reveal-d1">
      <?= img('pub-bar', 'Persone al bancone del pub durante una serata', 1200, 800) ?>
      <?= img('beer-tap', 'Birra spillata alla spina', 900, 1100) ?>
      <?= img('tray', 'Vassoio con hamburger, patatine e bibite', 900, 700) ?>
    </div>
  </div>
</section>

<!-- GALLERIA -->
<section class="section on-dark dark-band" aria-labelledby="gallery-title">
  <div class="container" data-track>
    <div class="section-head section-head-center reveal">
      <span class="chip">Una festa per gli occhi</span>
      <h2 id="gallery-title" class="display h2">Il gusto, <span class="accent">in foto</span></h2>
    </div>
    <div class="polaroid-track" tabindex="0" aria-label="Galleria fotografica, scorri orizzontalmente">
      <?php foreach (array_slice(content('galleria'), 0, 9) as $g): ?>
        <figure class="polaroid">
          <?= img($g['img'], $g['alt'], 900, 700) ?>
          <figcaption><?= e($g['titolo']) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <div class="track-controls">
      <button type="button" class="icon-btn" data-track-prev aria-label="Foto precedenti"><?= icon('chevron-left') ?></button>
      <a href="/galleria" class="btn btn-outline-light btn-sm">Tutta la galleria</a>
      <button type="button" class="icon-btn" data-track-next aria-label="Foto successive"><?= icon('chevron-right') ?></button>
    </div>
  </div>
</section>

<!-- EVENTI -->
<section class="section" aria-labelledby="events-title">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <span class="chip">Non solo burger</span>
        <h2 id="events-title" class="display h2">Serate da <span class="accent">non perdere</span></h2>
      </div>
      <a href="/eventi" class="text-link">Tutti gli eventi<?= icon('arrow-right') ?></a>
    </div>
    <div class="event-grid">
      <?php foreach (content('eventi') as $i => $ev): ?>
        <article class="event-card reveal reveal-d<?= $i ?>">
          <?= img($ev['img'], $ev['titolo'], 1200, 800) ?>
          <div class="event-body">
            <span class="event-when"><?= icon($ev['icona']) ?><?= e($ev['quando']) ?></span>
            <h3><?= e($ev['titolo']) ?></h3>
            <p><?= e($ev['testo']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- RECENSIONI -->
<section class="section" style="padding-top:0" aria-labelledby="reviews-title">
  <div class="container reviews-grid">
    <div class="reveal">
      <span class="chip">Dicono di noi</span>
      <h2 id="reviews-title" class="display h2">Ogni visita diventa <span class="accent">un ricordo</span></h2>
      <div class="google-score">
        <span class="big"><?= e(cfg('site.google_rating')) ?></span>
        <div>
          <span class="stars" aria-label="Valutazione 5 stelle su 5"><?= str_repeat(icon('star'), 5) ?></span>
          <div class="muted" style="font-size:.9rem"><?= e(cfg('site.google_reviews')) ?> recensioni su Google</div>
        </div>
      </div>
      <a href="<?= e(cfg('site.google_review_url')) ?>" class="text-link" style="margin-top:20px" target="_blank" rel="noopener">Lascia la tua recensione<?= icon('external') ?></a>
    </div>
    <div class="reviews">
      <?php foreach (content('recensioni') as $i => $r): ?>
        <figure class="review reveal reveal-d<?= $i ?> <?= $i === 1 ? 'is-dark' : '' ?>">
          <svg class="i i-quote" aria-hidden="true"><use href="#i-quote"/></svg>
          <blockquote>“<?= e($r['testo']) ?>”</blockquote>
          <figcaption>
            <div><strong><?= e($r['nome']) ?></strong><span><?= e($r['luogo']) ?></span></div>
            <span class="stars" aria-label="<?= (int) $r['voto'] ?> stelle su 5"><?= str_repeat(icon('star'), (int) $r['voto']) ?></span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
  <?php if (cfg('demo')): ?>
    <p class="container demo-note">Recensioni e valutazione di esempio: prima della pubblicazione verranno sostituite con quelle reali della scheda Google.</p>
  <?php endif; ?>
</section>

<!-- LAVORA CON NOI -->
<section class="section-tight" aria-labelledby="jobs-title">
  <div class="container">
    <div class="jobs-band reveal">
      <span class="float-tag" style="top:18%;left:8%;--r:-10deg">Energia</span>
      <span class="float-tag" style="top:30%;right:9%;--r:8deg">Sorriso</span>
      <span class="float-tag" style="bottom:22%;left:12%;--r:6deg">Passione</span>
      <span class="float-tag" style="bottom:16%;right:14%;--r:-6deg">Squadra</span>
      <span class="chip">Lavora con noi</span>
      <h2 id="jobs-title" class="display h2">Cerchiamo persone <span class="accent">appassionate</span> per la nostra squadra</h2>
      <p class="lead center">Sala, griglia o bancone: se ami l'ospitalità e i ritmi del pub, mandaci la tua candidatura.</p>
      <a href="/lavora-con-noi" class="btn btn-dark">Candidati ora<?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<!-- ORARI E MAPPA -->
<section class="section" aria-labelledby="info-title">
  <div class="container">
    <div class="section-head reveal">
      <div>
        <span class="chip">Vieni a trovarci</span>
        <h2 id="info-title" class="display h2">Siamo a <span class="accent">Chieti</span></h2>
      </div>
      <a href="/contatti" class="text-link">Tutti i contatti<?= icon('arrow-right') ?></a>
    </div>
    <?php include APP . '/partials/info-section.php'; ?>
  </div>
</section>

<?php require APP . '/partials/footer.php'; ?>
