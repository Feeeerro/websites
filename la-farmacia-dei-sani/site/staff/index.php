<?php
/**
 * Area riservata staff: login + pannello ordini, prenotazioni, tavoli e utenti.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

if (!db_ready()) {
    header('Location: /install.php');
    exit;
}

start_session();
$error = '';

// Logout
if (($_POST['action'] ?? '') === 'logout' && csrf_ok($_POST['csrf'] ?? null)) {
    $_SESSION = [];
    session_regenerate_id(true);
    header('Location: /staff/');
    exit;
}

// Login
if (($_POST['action'] ?? '') === 'login') {
    $username = strtolower(trim((string) ($_POST['username'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'Sessione scaduta, riprova.';
    } elseif (rate_limited('login:' . client_ip(), 10, 900)) {
        $error = 'Troppi tentativi. Attendi 15 minuti e riprova.';
    } else {
        $st = db()->prepare('SELECT id, password_hash, active FROM users WHERE username = ?');
        $st->execute([$username]);
        $u = $st->fetch();
        if ($u && (int) $u['active'] && password_verify($password, $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int) $u['id'];
            db()->prepare('UPDATE users SET last_login = ? WHERE id = ?')->execute([now(), $u['id']]);
            if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $u['id']]);
            }
            header('Location: /staff/');
            exit;
        }
        $error = 'Nome utente o password non corretti.';
    }
}

$user = current_user();
$csrf = csrf_token();
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Area staff | <?= e(cfg('site.name')) ?></title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#17140F">
  <meta name="csrf" content="<?= e($csrf) ?>">
  <link rel="icon" type="image/png" sizes="48x48" href="/assets/img/favicon-48.png">
  <link rel="stylesheet" href="<?= asset('fonts/fonts.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/ordina.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/staff.css') ?>">
</head>
<body class="staff">
<?php include APP . '/partials/icons.php'; ?>

<?php if (!$user): ?>
  <main class="login-wrap" id="contenuto">
    <form method="post" class="form-card login-card" autocomplete="on">
      <img src="/assets/img/logo.jpg" width="400" height="400" alt="<?= e(cfg('site.name')) ?>" class="login-logo">
      <h1 class="display h3" style="text-align:center">Area staff</h1>
      <p class="muted" style="text-align:center;margin:-6px 0 6px">Ordini, prenotazioni e tavoli</p>
      <?php if ($error): ?><div class="error-summary" role="alert"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="login">
      <div class="field">
        <label for="l-user">Nome utente</label>
        <input class="input" id="l-user" name="username" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required value="<?= e($_POST['username'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="l-pass">Password</label>
        <div class="pass-wrap">
          <input class="input" id="l-pass" name="password" type="password" autocomplete="current-password" required>
          <button type="button" class="pass-toggle" aria-label="Mostra password" aria-pressed="false" onclick="const i=document.getElementById('l-pass');const s=i.type==='password';i.type=s?'text':'password';this.setAttribute('aria-pressed',s);this.setAttribute('aria-label',s?'Nascondi password':'Mostra password')"><?= icon('lock') ?></button>
        </div>
      </div>
      <button type="submit" class="btn btn-dark btn-lg" style="width:100%">Accedi</button>
      <a href="/" class="text-link" style="justify-self:center">Torna al sito</a>
    </form>
  </main>
<?php else: ?>
  <header class="st-header">
    <div class="st-header-inner">
      <a href="/staff/" class="oa-brand" aria-label="Area staff"><img src="/assets/img/logo.jpg" width="400" height="400" alt=""></a>
      <div class="st-title"><strong>Area staff</strong><span id="st-clock" class="muted"></span></div>
      <div class="st-actions">
        <span class="st-live" id="st-live" title="Aggiornamento automatico"><span class="dot"></span><span class="st-live-text">Live</span></span>
        <button type="button" class="st-icon-btn" id="sound-toggle" aria-pressed="false" aria-label="Attiva avvisi sonori"><?= icon('volume-off', 'off') ?><?= icon('volume', 'on') ?></button>
        <span class="st-user"><?= icon('user') ?><span><?= e($user['name']) ?></span></span>
        <form method="post">
          <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
          <input type="hidden" name="action" value="logout">
          <button type="submit" class="st-icon-btn" aria-label="Esci"><?= icon('logout') ?></button>
        </form>
      </div>
    </div>
    <nav class="st-tabs" role="tablist" aria-label="Sezioni">
      <button role="tab" id="tab-ordini" aria-controls="panel-ordini" aria-selected="true" data-tab="ordini"><?= icon('receipt') ?>Ordini<span class="oa-badge" id="badge-ordini" hidden>0</span></button>
      <button role="tab" id="tab-prenotazioni" aria-controls="panel-prenotazioni" aria-selected="false" data-tab="prenotazioni" tabindex="-1"><?= icon('calendar') ?>Prenotazioni<span class="oa-badge" id="badge-prenotazioni" hidden>0</span></button>
      <button role="tab" id="tab-tavoli" aria-controls="panel-tavoli" aria-selected="false" data-tab="tavoli" tabindex="-1"><?= icon('table') ?>Tavoli</button>
      <?php if ($user['role'] === 'admin'): ?>
      <button role="tab" id="tab-staff" aria-controls="panel-staff" aria-selected="false" data-tab="staff" tabindex="-1"><?= icon('users') ?>Staff</button>
      <?php endif; ?>
      <button role="tab" id="tab-profilo" aria-controls="panel-profilo" aria-selected="false" data-tab="profilo" tabindex="-1"><?= icon('user') ?>Profilo</button>
    </nav>
  </header>

  <main class="st-main" id="contenuto" data-role="<?= e($user['role']) ?>" data-uid="<?= (int) $user['id'] ?>">

    <!-- ORDINI -->
    <section role="tabpanel" id="panel-ordini" aria-labelledby="tab-ordini" class="st-panel">
      <div class="st-filter" role="group" aria-label="Mostra ordini">
        <button type="button" class="pill-link" data-col="ricevuto" aria-pressed="true">Da confermare <span class="oa-badge" data-count="ricevuto">0</span></button>
        <button type="button" class="pill-link" data-col="confermato" aria-pressed="false">In preparazione <span class="oa-badge" data-count="confermato">0</span></button>
        <button type="button" class="pill-link" data-col="servito" aria-pressed="false">Serviti <span class="oa-badge" data-count="servito">0</span></button>
        <button type="button" class="pill-link" data-col="chiuso" aria-pressed="false">Chiusi oggi <span class="oa-badge" data-count="chiuso">0</span></button>
      </div>
      <div class="board" id="board">
        <div class="board-col" data-status="ricevuto"><h2 class="board-title"><span class="status-pill s-ricevuto">Da confermare</span><span class="oa-badge" data-count="ricevuto">0</span></h2><div class="board-list"></div></div>
        <div class="board-col" data-status="confermato"><h2 class="board-title"><span class="status-pill s-confermato">In preparazione</span><span class="oa-badge" data-count="confermato">0</span></h2><div class="board-list"></div></div>
        <div class="board-col" data-status="servito"><h2 class="board-title"><span class="status-pill s-servito">Serviti</span><span class="oa-badge" data-count="servito">0</span></h2><div class="board-list"></div></div>
        <div class="board-col" data-status="chiuso"><h2 class="board-title"><span class="status-pill s-chiuso">Chiusi oggi</span><span class="oa-badge" data-count="chiuso">0</span></h2><div class="board-list"></div></div>
      </div>
    </section>

    <!-- PRENOTAZIONI -->
    <section role="tabpanel" id="panel-prenotazioni" aria-labelledby="tab-prenotazioni" class="st-panel" hidden>
      <div class="st-toolbar">
        <div class="st-filter" role="group" aria-label="Filtra prenotazioni">
          <button type="button" class="pill-link" data-res="upcoming" aria-pressed="true">Prossime</button>
          <button type="button" class="pill-link" data-res="pending" aria-pressed="false">Da confermare</button>
          <button type="button" class="pill-link" data-res="past" aria-pressed="false">Passate</button>
        </div>
      </div>
      <div id="res-list" class="res-list"></div>
    </section>

    <!-- TAVOLI -->
    <section role="tabpanel" id="panel-tavoli" aria-labelledby="tab-tavoli" class="st-panel" hidden>
      <div class="st-toolbar">
        <p class="muted">Ogni tavolo ha un link unico da trasformare in QR code. “Chiudi conto e libera”, dopo il pagamento in cassa, chiude gli ordini serviti e prepara il tavolo per la comitiva successiva: chi si siede dopo non vede gli ordini precedenti.</p>
        <form class="st-inline-form" id="table-add">
          <label for="new-table" class="sr-only">Nome nuovo tavolo</label>
          <input class="input" id="new-table" placeholder="Es. Tavolo 12 o Esterno 3" maxlength="60" required>
          <button class="btn btn-dark btn-sm" type="submit"><?= icon('plus') ?>Aggiungi tavolo</button>
        </form>
      </div>
      <div id="tables-list" class="tables-grid"></div>
    </section>

    <?php if ($user['role'] === 'admin'): ?>
    <!-- STAFF -->
    <section role="tabpanel" id="panel-staff" aria-labelledby="tab-staff" class="st-panel" hidden>
      <div class="st-two">
        <div class="info-card">
          <h2 class="h3">Account dello staff</h2>
          <div id="users-list" class="users-list"></div>
        </div>
        <form class="info-card st-form" id="user-form" autocomplete="off">
          <h2 class="h3" id="user-form-title">Nuovo account</h2>
          <input type="hidden" name="id" value="">
          <div class="field"><label for="u-name">Nome visualizzato</label><input class="input" id="u-name" name="name" required maxlength="100"></div>
          <div class="field"><label for="u-username">Nome utente</label><input class="input" id="u-username" name="username" required maxlength="60" autocapitalize="none" spellcheck="false" pattern="[a-z0-9._\-]{3,60}" aria-describedby="u-username-h"><p class="hint" id="u-username-h">Minuscole, numeri, punto o trattino (min. 3).</p></div>
          <div class="field"><label for="u-pass">Password</label><input class="input" id="u-pass" name="password" type="password" minlength="8" maxlength="200" autocomplete="new-password" aria-describedby="u-pass-h"><p class="hint" id="u-pass-h">Minimo 8 caratteri. Lascia vuoto per non cambiarla.</p></div>
          <fieldset class="segmented field"><legend>Ruolo</legend>
            <label><input type="radio" name="role" value="staff" checked><span>Staff</span></label>
            <label><input type="radio" name="role" value="admin"><span>Amministratore</span></label>
          </fieldset>
          <p class="error-text" id="user-error" role="alert"></p>
          <div class="btn-row"><button class="btn btn-dark" type="submit">Salva account</button><button class="btn btn-ghost" type="reset" id="user-reset">Annulla</button></div>
        </form>
      </div>
    </section>
    <?php endif; ?>

    <!-- PROFILO -->
    <section role="tabpanel" id="panel-profilo" aria-labelledby="tab-profilo" class="st-panel" hidden>
      <form class="info-card st-form" id="pass-form" style="max-width:520px">
        <h2 class="h3">Cambia la tua password</h2>
        <input type="text" name="username" value="<?= e($user['username']) ?>" autocomplete="username" hidden>
        <div class="field"><label for="p-old">Password attuale</label><input class="input" id="p-old" name="current" type="password" autocomplete="current-password" required></div>
        <div class="field"><label for="p-new">Nuova password</label><input class="input" id="p-new" name="new" type="password" autocomplete="new-password" minlength="8" required aria-describedby="p-new-h"><p class="hint" id="p-new-h">Minimo 8 caratteri.</p></div>
        <p class="error-text" id="pass-error" role="alert"></p>
        <button class="btn btn-dark" type="submit">Aggiorna password</button>
      </form>
    </section>
  </main>

  <dialog class="sheet" id="confirm-dialog" aria-labelledby="confirm-title">
    <form method="dialog" class="sheet-inner">
      <div class="sheet-head"><h2 class="h3" id="confirm-title">Sei sicuro?</h2></div>
      <div class="sheet-body"><p id="confirm-text"></p>
        <div class="field" id="confirm-msg-wrap" hidden style="margin-top:14px"><label for="confirm-msg">Messaggio per il cliente (facoltativo)</label><textarea class="textarea" id="confirm-msg" maxlength="500"></textarea></div>
      </div>
      <div class="sheet-foot"><button class="btn btn-outline oa-grow" value="cancel">Annulla</button><button class="btn btn-dark oa-grow" value="ok" id="confirm-ok">Conferma</button></div>
    </form>
  </dialog>

  <script src="<?= asset('js/main.js') ?>" defer></script>
  <script src="<?= asset('js/staff.js') ?>" defer></script>
<?php endif; ?>
</body>
</html>
