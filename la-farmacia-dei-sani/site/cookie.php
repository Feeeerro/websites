<?php
require __DIR__ . '/app/bootstrap.php';
$page = [
    'title' => 'Cookie policy',
    'description' => 'Informativa sui cookie utilizzati dal sito della Farmacia dei Sani e su come gestire il consenso.',
    'path' => '/cookie',
];
require APP . '/partials/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Cookie policy</span></nav>
    <h1 class="display h2">Cookie <span class="accent">policy</span></h1>
    <p class="lead">Quali cookie usiamo, perché, e come puoi cambiare le tue scelte in qualsiasi momento.</p>
    <div class="btn-row" style="justify-content:center;margin-top:24px"><button type="button" class="btn btn-dark" data-cookie-open><?= icon('cookie') ?>Gestisci le preferenze</button></div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="prose">
      <h2>Cosa sono i cookie</h2>
      <p>I cookie sono piccoli file di testo che i siti salvano sul tuo dispositivo. Possono essere tecnici (necessari al funzionamento) oppure di profilazione/statistici (che richiedono il tuo consenso).</p>

      <h2>Cookie e archiviazione tecnica (sempre attivi)</h2>
      <ul>
        <li><strong>fds_consent</strong> (archiviazione locale del browser): ricorda le tue scelte sui cookie. Durata: fino a cancellazione.</li>
        <li><strong>Carrello ordini al tavolo</strong> (archiviazione locale): conserva i piatti scelti e gli ordini inviati dal tuo dispositivo durante la serata.</li>
        <li><strong>fds_staff</strong> (cookie di sessione): usato solo nell'area riservata al personale per mantenere l'accesso. Scade alla chiusura del browser.</li>
      </ul>

      <h2>Cookie statistici (solo con consenso)</h2>
      <ul>
        <li><strong>Google Analytics 4</strong> (Google Ireland Ltd.): statistiche aggregate e anonime sulle visite, con IP anonimizzato. Cookie <em>_ga</em>, <em>_ga_*</em>, durata fino a 24 mesi. <?= cfg('analytics.ga_id') ? '' : '<em>(Al momento non attivo.)</em>' ?></li>
      </ul>

      <h2>Contenuti di terze parti</h2>
      <ul>
        <li><strong>Google Maps:</strong> la mappa viene caricata solo se clicchi su “Mostra la mappa”. Da quel momento Google può impostare i propri cookie.</li>
        <li><strong>WhatsApp, Instagram, Facebook:</strong> i link aprono i rispettivi servizi, soggetti alle loro informative.</li>
      </ul>

      <h2>Come gestire i cookie</h2>
      <p>Puoi modificare le tue preferenze in ogni momento con il pulsante “Gestisci cookie” in fondo a ogni pagina, oppure cancellare i cookie dalle impostazioni del browser.</p>
      <p>Per tutte le informazioni sul trattamento dei dati consulta la <a href="/privacy">privacy policy</a>.</p>
    </div>
  </div>
</section>
<?php require APP . '/partials/footer.php'; ?>
