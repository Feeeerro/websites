<?php
require __DIR__ . '/app/bootstrap.php';
$page = [
    'title' => 'Lavora con noi',
    'description' => 'Lavora con noi alla Farmacia dei Sani di Chieti: cerchiamo camerieri, addetti alla griglia e baristi. Invia la tua candidatura online.',
    'path' => '/lavora-con-noi',
    'scripts' => ['js/forms.js'],
];
require APP . '/partials/header.php';
$jobs = content('lavoro');
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Lavora con noi</span></nav>
    <span class="chip">Entra nella <strong>squadra</strong></span>
    <h1 class="display h1">Lavora <span class="accent">con noi</span></h1>
    <p class="lead">Cerchiamo persone solari, affidabili e con voglia di imparare. L'esperienza conta, l'atteggiamento di più.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container booking-layout">
    <div>
      <h2 class="display h3" style="margin-bottom:18px">Posizioni aperte</h2>
      <div class="job-list" style="margin-bottom:36px">
        <?php foreach ($jobs as $j): ?>
          <div class="job">
            <div>
              <h3><?= e($j['ruolo']) ?></h3>
              <p><?= e($j['tipo']) ?> · <?= e($j['testo']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="form-card">
        <form data-ajax-form action="/api/candidatura.php" novalidate>
          <h2 class="display h3" style="margin-bottom:20px">Invia la tua candidatura</h2>
          <div class="error-summary" tabindex="-1" role="alert" hidden><strong>Controlla questi campi:</strong><ul></ul></div>
          <div class="form-grid">
            <div class="field full">
              <label for="j-name">Nome e cognome<span class="req" aria-hidden="true">*</span></label>
              <input class="input" id="j-name" name="name" type="text" autocomplete="name" required minlength="2" maxlength="100" data-label="Nome e cognome">
              <p class="error-text"></p>
            </div>
            <div class="field">
              <label for="j-email">Email<span class="req" aria-hidden="true">*</span></label>
              <input class="input" id="j-email" name="email" type="email" autocomplete="email" required maxlength="150" data-label="Email">
              <p class="error-text"></p>
            </div>
            <div class="field">
              <label for="j-phone">Telefono<span class="req" aria-hidden="true">*</span></label>
              <input class="input" id="j-phone" name="phone" type="tel" autocomplete="tel" required minlength="6" maxlength="30" data-label="Telefono">
              <p class="error-text"></p>
            </div>
            <div class="field full">
              <label for="j-role">Posizione<span class="req" aria-hidden="true">*</span></label>
              <select class="select" id="j-role" name="role" required data-label="Posizione">
                <option value="">Scegli una posizione</option>
                <?php foreach ($jobs as $j): ?><option><?= e($j['ruolo']) ?></option><?php endforeach; ?>
                <option>Candidatura spontanea</option>
              </select>
              <p class="error-text"></p>
            </div>
            <div class="field full">
              <label for="j-msg">Parlaci di te<span class="req" aria-hidden="true">*</span></label>
              <textarea class="textarea" id="j-msg" name="message" required minlength="20" maxlength="2000" data-label="Presentazione" aria-describedby="j-msg-hint"></textarea>
              <p class="hint" id="j-msg-hint">Esperienze, disponibilità oraria, da quando puoi iniziare. Se hai un CV, potrai inviarcelo in risposta alla nostra email.</p>
              <p class="error-text"></p>
            </div>
            <div class="hp" aria-hidden="true"><label for="j-website">Lascia vuoto</label><input id="j-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
            <div class="field full">
              <label class="check"><input type="checkbox" id="j-privacy" name="privacy" required data-label="Consenso privacy"><span>Ho letto l'<a href="/privacy" target="_blank">informativa privacy</a> e acconsento al trattamento dei dati per la selezione del personale.<span class="req" aria-hidden="true">*</span></span></label>
              <p class="error-text"></p>
            </div>
            <div class="form-actions full">
              <button type="submit" class="btn btn-dark btn-lg"><?= icon('briefcase') ?>Invia candidatura</button>
            </div>
          </div>
        </form>
        <div class="success-panel" hidden tabindex="-1">
          <div class="badge-ok"><?= icon('check') ?></div>
          <h2 class="display h2">Candidatura <span class="accent">inviata!</span></h2>
          <p class="lead">Grazie! Leggiamo tutte le candidature e ti ricontattiamo se il tuo profilo fa al caso nostro.</p>
        </div>
      </div>
    </div>
    <aside class="booking-aside">
      <?= img('beer-tap', 'Barista che spilla una birra', 900, 1100, 'about-img') ?>
      <div class="notice"><?= icon('heart') ?><p>Offriamo un ambiente giovane, turni organizzati, formazione in sala e in cucina e… il pasto del personale è sempre un burger.</p></div>
    </aside>
  </div>
</section>

<?php require APP . '/partials/footer.php'; ?>
