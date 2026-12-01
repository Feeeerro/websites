<?php
require __DIR__ . '/app/bootstrap.php';

$page = [
    'title' => 'Prenota un tavolo',
    'description' => 'Prenota online il tuo tavolo alla Farmacia dei Sani di Chieti: scegli giorno, orario e numero di persone. Conferma via email o prenota su WhatsApp.',
    'path' => '/prenota',
    'scripts' => ['js/prenota.js'],
];
$today = date('Y-m-d');
$maxDate = date('Y-m-d', strtotime('+' . (int) cfg('booking.max_days_ahead', 90) . ' days'));
$closedDays = [];
foreach (cfg('hours') as $d => $slots) { if (!$slots) { $closedDays[] = DAY_NAMES[$d]; } }

require APP . '/partials/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Prenota</span></nav>
    <span class="chip">Ci vuole <strong>un minuto</strong></span>
    <h1 class="display h1">Prenota il tuo <span class="accent">tavolo</span></h1>
    <p class="lead">Compila il modulo e ricevi subito una email di riepilogo: ti scriviamo di nuovo appena confermiamo. Se preferisci, invia la richiesta direttamente su WhatsApp.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container booking-layout">
    <div class="form-card" id="booking-card">
      <form id="booking-form" novalidate
            data-slots='<?= e(json_encode(booking_slots_by_dow())) ?>'
            data-wa="<?= e(cfg('site.whatsapp')) ?>">
        <div class="error-summary" id="error-summary" tabindex="-1" role="alert" hidden>
          <strong>Controlla questi campi:</strong>
          <ul></ul>
        </div>

        <div class="form-grid">
          <div class="field full">
            <label for="f-name">Nome e cognome<span class="req" aria-hidden="true">*</span></label>
            <input class="input" id="f-name" name="name" type="text" autocomplete="name" required maxlength="100" aria-describedby="e-name">
            <p class="error-text" id="e-name"></p>
          </div>

          <div class="field">
            <label for="f-phone">Telefono<span class="req" aria-hidden="true">*</span></label>
            <input class="input" id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="30" aria-describedby="e-phone">
            <p class="error-text" id="e-phone"></p>
          </div>

          <div class="field">
            <label for="f-email">Email<span class="req" aria-hidden="true">*</span></label>
            <input class="input" id="f-email" name="email" type="email" inputmode="email" autocomplete="email" required maxlength="150" aria-describedby="h-email e-email">
            <p class="hint" id="h-email">Qui ricevi il riepilogo e la conferma.</p>
            <p class="error-text" id="e-email"></p>
          </div>

          <div class="field">
            <label for="f-date">Giorno<span class="req" aria-hidden="true">*</span></label>
            <input class="input" id="f-date" name="date" type="date" required min="<?= $today ?>" max="<?= $maxDate ?>" aria-describedby="h-date e-date">
            <p class="hint" id="h-date"><?= $closedDays ? 'Giorno di chiusura: ' . e(implode(', ', $closedDays)) . '.' : '' ?></p>
            <p class="error-text" id="e-date"></p>
          </div>

          <div class="field">
            <label for="f-time">Orario<span class="req" aria-hidden="true">*</span></label>
            <select class="select" id="f-time" name="time" required aria-describedby="e-time" disabled>
              <option value="">Scegli prima il giorno</option>
            </select>
            <p class="error-text" id="e-time"></p>
          </div>

          <div class="field">
            <label for="f-people">Numero di persone<span class="req" aria-hidden="true">*</span></label>
            <div class="stepper stepper-wide">
              <button type="button" data-step="-1" aria-label="Una persona in meno"><?= icon('minus') ?></button>
              <input id="f-people" name="people" type="number" inputmode="numeric" min="1" max="500" value="2" required aria-describedby="e-people">
              <button type="button" data-step="1" aria-label="Una persona in più"><?= icon('plus') ?></button>
            </div>
            <p class="error-text" id="e-people"></p>
          </div>

          <fieldset class="segmented field">
            <legend>Dove preferisci sederti?</legend>
            <label><input type="radio" name="area" value="indifferente" checked><span>Indifferente</span></label>
            <label><input type="radio" name="area" value="interno"><span>Dentro</span></label>
            <label><input type="radio" name="area" value="esterno"><span>All'aperto</span></label>
          </fieldset>

          <div class="field full">
            <label for="f-notes">Note <span class="muted" style="font-weight:500">(facoltativo)</span></label>
            <textarea class="textarea" id="f-notes" name="notes" maxlength="800" aria-describedby="h-notes"></textarea>
            <p class="hint" id="h-notes">Compleanno, seggiolone, allergie, tavolo vicino allo schermo per la partita…</p>
          </div>

          <div class="hp" aria-hidden="true">
            <label for="f-website">Lascia vuoto</label>
            <input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>

          <div class="field full">
            <label class="check">
              <input type="checkbox" id="f-privacy" name="privacy" required aria-describedby="e-privacy">
              <span>Ho letto l'<a href="/privacy" target="_blank">informativa privacy</a> e acconsento al trattamento dei miei dati per gestire la prenotazione.<span class="req" aria-hidden="true">*</span></span>
            </label>
            <p class="error-text" id="e-privacy"></p>
          </div>

          <div class="form-actions full">
            <button type="submit" class="btn btn-dark btn-lg" id="btn-submit"><?= icon('mail') ?>Invia prenotazione</button>
            <span class="form-or">oppure</span>
            <button type="button" class="btn btn-whatsapp btn-lg" id="btn-wa"><?= icon('whatsapp') ?>Invia su WhatsApp</button>
          </div>
          <p class="hint full"><span class="req">*</span> Campi obbligatori. La prenotazione è confermata quando ricevi la nostra email di conferma (o la nostra risposta su WhatsApp).</p>
        </div>
      </form>

      <div class="success-panel" id="booking-success" hidden tabindex="-1">
        <div class="badge-ok"><?= icon('check') ?></div>
        <h2 class="display h2">Richiesta <span class="accent">inviata!</span></h2>
        <p class="lead" id="success-text">Ti abbiamo inviato una email di riepilogo. Riceverai la conferma appena il nostro staff controlla la disponibilità.</p>
        <div class="btn-row" style="justify-content:center">
          <a href="/menu" class="btn btn-dark">Intanto guarda il menù</a>
          <a href="/prenota" class="btn btn-outline">Nuova prenotazione</a>
        </div>
      </div>
    </div>

    <aside class="booking-aside">
      <div class="info-card">
        <h2 class="h3">Preferisci chiamare?</h2>
        <div class="info-list">
          <a href="<?= e(tel_link()) ?>"><?= icon('phone') ?><span><strong><?= e(cfg('site.phone')) ?></strong><br><span class="muted">Info e tavoli</span></span></a>
          <a href="<?= e(wa_link('Ciao! Vorrei prenotare un tavolo')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span>Scrivici su WhatsApp</span></a>
          <a href="<?= e(maps_link()) ?>" target="_blank" rel="noopener"><?= icon('pin') ?><span><?= e(full_address()) ?></span></a>
        </div>
      </div>
      <div class="info-card">
        <h2 class="h3">Orari</h2>
        <?php include APP . '/partials/hours.php'; ?>
      </div>
      <div class="notice">
        <?= icon('users') ?>
        <p><strong>Gruppi e feste:</strong> nessun limite di persone. Per tavolate numerose ti ricontattiamo per organizzare tutto al meglio.</p>
      </div>
    </aside>
  </div>
</section>

<?php require APP . '/partials/footer.php'; ?>
