<?php
require_once __DIR__ . '/app/bootstrap.php';
http_response_code(404);
$page = [
    'title' => 'Pagina non trovata',
    'description' => 'La pagina che cerchi non esiste.',
    'path' => '/404',
    'noindex' => true,
];
require APP . '/partials/header.php';
?>
<section class="page-hero section">
  <div class="container">
    <span class="chip">Errore 404</span>
    <h1 class="display h1">Questa ricetta <span class="accent">non esiste</span></h1>
    <p class="lead">La pagina che cerchi è stata spostata o non c'è mai stata. Nessun problema: il menù è sempre al suo posto.</p>
    <div class="btn-row" style="justify-content:center;margin-top:28px">
      <a href="/" class="btn btn-dark">Torna alla home</a>
      <a href="/menu" class="btn btn-outline">Vai al menù</a>
    </div>
  </div>
</section>
<?php require APP . '/partials/footer.php'; ?>
