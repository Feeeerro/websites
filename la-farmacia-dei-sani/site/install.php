<?php
/**
 * Installazione guidata: crea le tabelle del database, il primo amministratore e i tavoli di esempio.
 * Dopo l'installazione questa pagina si blocca da sola (puoi comunque eliminarla dal server).
 */
require __DIR__ . '/app/bootstrap.php';
start_session();

$done = false;
$error = '';
$alreadyInstalled = false;
try {
    $alreadyInstalled = db_ready() && (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
} catch (Throwable $e) {
    $error = 'Impossibile collegarsi al database: ' . $e->getMessage() . ' — controlla la sezione "db" in app/config.php.';
}

if (!$alreadyInstalled && !$error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $username = strtolower(trim((string) ($_POST['username'] ?? '')));
    $pass = (string) ($_POST['password'] ?? '');
    $pass2 = (string) ($_POST['password2'] ?? '');
    $tables = max(0, min(80, (int) ($_POST['tables'] ?? 10)));
    $outdoor = max(0, min(40, (int) ($_POST['outdoor'] ?? 0)));

    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'Sessione scaduta, riprova.';
    } elseif ($name === '' || !preg_match('/^[a-z0-9._-]{3,60}$/', $username)) {
        $error = 'Inserisci un nome e un nome utente valido (min. 3 caratteri: minuscole, numeri, . _ -).';
    } elseif (mb_strlen($pass) < 8) {
        $error = 'La password deve avere almeno 8 caratteri.';
    } elseif ($pass !== $pass2) {
        $error = 'Le due password non coincidono.';
    } else {
        try {
            $pdo = db();
            foreach (db_schema() as $sql) {
                try { $pdo->exec($sql); } catch (PDOException $e) {
                    // MySQL: l'indice esiste già → ignora
                    if (stripos($e->getMessage(), 'Duplicate key name') === false) { throw $e; }
                }
            }
            $pdo->prepare('INSERT INTO users (username, name, password_hash, role, active, created_at) VALUES (?, ?, ?, \'admin\', 1, ?)')
                ->execute([$username, $name, password_hash($pass, PASSWORD_DEFAULT), now()]);
            if ((int) $pdo->query('SELECT COUNT(*) FROM dining_tables')->fetchColumn() === 0) {
                $ins = $pdo->prepare('INSERT INTO dining_tables (name, code, sort, active, created_at) VALUES (?, ?, ?, 1, ?)');
                $s = 0;
                for ($i = 1; $i <= $tables; $i++) { $ins->execute(['Tavolo ' . $i, random_code(8), ++$s, now()]); }
                for ($i = 1; $i <= $outdoor; $i++) { $ins->execute(['Esterno ' . $i, random_code(8), ++$s, now()]); }
            }
            $done = true;
        } catch (Throwable $e) {
            $error = 'Errore durante l\'installazione: ' . $e->getMessage();
        }
    }
}
$csrf = csrf_token();
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Installazione | <?= e(cfg('site.name')) ?></title>
  <link rel="stylesheet" href="<?= asset('fonts/fonts.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/staff.css') ?>">
</head>
<body class="staff">
<?php include APP . '/partials/icons.php'; ?>
<main class="login-wrap">
  <div class="form-card login-card" style="max-width:520px">
    <img src="/assets/img/logo.jpg" width="400" height="400" alt="" class="login-logo">
    <h1 class="display h3" style="text-align:center">Installazione</h1>

    <?php if ($done || $alreadyInstalled): ?>
      <div class="notice notice-yellow"><?= icon('check') ?><p><?= $done ? '<strong>Installazione completata!</strong> Il database è pronto e il tuo account amministratore è stato creato.' : 'Il sito è già installato.' ?> Per sicurezza puoi eliminare il file <code>install.php</code> dal server.</p></div>
      <a href="/staff/" class="btn btn-dark btn-lg" style="width:100%">Vai all'area staff</a>
      <a href="/" class="text-link" style="justify-self:center">Vai al sito</a>
    <?php else: ?>
      <p class="muted" style="text-align:center">Crea l'account dell'amministratore: potrà aggiungere gli altri addetti, gestire tavoli, ordini e prenotazioni.</p>
      <?php if ($error): ?><div class="error-summary" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form method="post" class="st-form" autocomplete="off">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <div class="field"><label for="i-name">Il tuo nome</label><input class="input" id="i-name" name="name" required maxlength="100" value="<?= e($_POST['name'] ?? '') ?>"></div>
        <div class="field"><label for="i-user">Nome utente</label><input class="input" id="i-user" name="username" required autocapitalize="none" spellcheck="false" autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>"></div>
        <div class="field"><label for="i-pass">Password (min. 8 caratteri)</label><input class="input" id="i-pass" name="password" type="password" minlength="8" required autocomplete="new-password"></div>
        <div class="field"><label for="i-pass2">Ripeti la password</label><input class="input" id="i-pass2" name="password2" type="password" minlength="8" required autocomplete="new-password"></div>
        <div class="form-grid">
          <div class="field"><label for="i-tables">Tavoli interni</label><input class="input" id="i-tables" name="tables" type="number" min="0" max="80" value="10"></div>
          <div class="field"><label for="i-outdoor">Tavoli all'aperto</label><input class="input" id="i-outdoor" name="outdoor" type="number" min="0" max="40" value="4"></div>
        </div>
        <p class="hint">I tavoli si possono rinominare, aggiungere o eliminare in qualsiasi momento dall'area staff.</p>
        <button type="submit" class="btn btn-dark btn-lg">Installa</button>
      </form>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
