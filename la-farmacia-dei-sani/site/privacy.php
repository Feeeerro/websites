<?php
require __DIR__ . '/app/bootstrap.php';
$page = [
    'title' => 'Privacy policy',
    'description' => 'Informativa sul trattamento dei dati personali del sito della Farmacia dei Sani (art. 13 Reg. UE 2016/679).',
    'path' => '/privacy',
];
require APP . '/partials/header.php';
$company = cfg('legal.company');
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Privacy policy</span></nav>
    <h1 class="display h2">Informativa <span class="accent">privacy</span></h1>
    <p class="lead">Ai sensi dell'art. 13 del Regolamento UE 2016/679 (GDPR). Ultimo aggiornamento: <?= date('d/m/Y', filemtime(__FILE__)) ?>.</p>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <?php if (cfg('demo')): ?>
      <div class="notice notice-yellow" style="margin-bottom:32px"><?= icon('alert') ?><p><strong>Testo modello:</strong> va verificato e completato con i dati del titolare (ragione sociale, P.IVA, sede, PEC) prima della pubblicazione, preferibilmente con un consulente privacy.</p></div>
    <?php endif; ?>
    <div class="prose">
      <h2>1. Titolare del trattamento</h2>
      <p><?= e($company) ?>, <?= e(cfg('legal.vat')) ?>, con sede in <?= e(cfg('legal.address')) ?>. Email: <a href="mailto:<?= e(cfg('site.email')) ?>"><?= e(cfg('site.email')) ?></a> · PEC: <?= e(cfg('legal.pec')) ?> · Tel. <?= e(cfg('site.phone')) ?>.</p>

      <h2>2. Dati trattati e finalità</h2>
      <ul>
        <li><strong>Prenotazioni:</strong> nome, telefono, email, data, orario, numero di persone ed eventuali note (anche relative ad allergie, se le comunichi). Finalità: gestire la richiesta e inviarti le comunicazioni di riepilogo e conferma. Base giuridica: esecuzione di misure precontrattuali richieste dall'interessato (art. 6.1.b GDPR); per i dati relativi alla salute (allergie) il tuo consenso esplicito (art. 9.2.a).</li>
        <li><strong>Ordini dal tavolo:</strong> numero del tavolo, piatti ordinati, nome facoltativo e note. Finalità: preparare e servire l'ordine. Base giuridica: esecuzione del contratto (art. 6.1.b).</li>
        <li><strong>Candidature:</strong> dati di contatto e informazioni che ci invii. Finalità: selezione del personale. Base giuridica: misure precontrattuali (art. 6.1.b).</li>
        <li><strong>Prenotazioni via WhatsApp:</strong> il messaggio viene inviato tramite il servizio WhatsApp (Meta Platforms Ireland Ltd.), soggetto alla relativa informativa.</li>
        <li><strong>Dati di navigazione e sicurezza:</strong> indirizzo IP e dati tecnici, conservati per il tempo strettamente necessario a prevenire abusi e spam. Base giuridica: legittimo interesse (art. 6.1.f).</li>
        <li><strong>Statistiche:</strong> solo previo consenso tramite il banner cookie (vedi <a href="/cookie">cookie policy</a>).</li>
      </ul>

      <h2>3. Conservazione</h2>
      <p>I dati delle prenotazioni e degli ordini sono conservati per un massimo di 12 mesi, salvo obblighi di legge (es. fiscali). Le candidature per un massimo di 12 mesi.</p>

      <h2>4. Destinatari</h2>
      <p>I dati sono trattati dal personale autorizzato e da fornitori che agiscono come responsabili del trattamento (hosting del sito e servizio email). Non vengono diffusi né venduti a terzi.</p>

      <h2>5. Trasferimenti extra UE</h2>
      <p>I dati sono ospitati su server nell'Unione Europea. Eventuali servizi di terze parti (Google, Meta) possono comportare trasferimenti verso paesi terzi con le garanzie previste dal GDPR.</p>

      <h2>6. I tuoi diritti</h2>
      <p>Puoi chiedere in qualsiasi momento accesso, rettifica, cancellazione, limitazione, portabilità dei dati e opposizione al trattamento, e revocare il consenso, scrivendo a <a href="mailto:<?= e(cfg('site.email')) ?>"><?= e(cfg('site.email')) ?></a>. Hai inoltre diritto di proporre reclamo al Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener">www.garanteprivacy.it</a>).</p>

      <h2>7. Obbligatorietà</h2>
      <p>Il conferimento dei dati contrassegnati come obbligatori è necessario per gestire la richiesta; in mancanza non potremo dare seguito alla prenotazione o alla candidatura.</p>
    </div>
  </div>
</section>
<?php require APP . '/partials/footer.php'; ?>
