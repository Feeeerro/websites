<?php
/**
 * API dell'area staff. Tutte le richieste richiedono login; quelle in scrittura anche il token CSRF.
 */
require dirname(__DIR__) . '/app/bootstrap.php';
require APP . '/mailer.php';

if (!db_ready()) { json_error('Sito non installato', 503); }
$user = current_user();
if (!$user) { json_error('Sessione scaduta: effettua di nuovo l\'accesso.', 401); }

$method = $_SERVER['REQUEST_METHOD'];
$action = (string) ($_GET['action'] ?? '');
$d = $method === 'POST' ? request_data() : [];
if ($method === 'POST' && !csrf_ok($_SERVER['HTTP_X_CSRF'] ?? null)) {
    json_error('Token di sicurezza non valido: ricarica la pagina.', 419);
}
$isAdmin = $user['role'] === 'admin';
$pdo = db();
db_migrate();

/** Ordini con i loro piatti */
function load_orders(PDO $pdo, string $where, array $params): array
{
    $st = $pdo->prepare("SELECT * FROM orders WHERE $where ORDER BY created_at ASC, id ASC LIMIT 300");
    $st->execute($params);
    $orders = $st->fetchAll();
    if (!$orders) { return []; }
    $ids = array_column($orders, 'id');
    $in = implode(',', array_fill(0, count($ids), '?'));
    $it = $pdo->prepare("SELECT * FROM order_items WHERE order_id IN ($in) ORDER BY id");
    $it->execute($ids);
    $byOrder = [];
    foreach ($it->fetchAll() as $r) {
        $byOrder[$r['order_id']][] = [
            'name' => $r['name'], 'qty' => (int) $r['qty'], 'unit' => (int) $r['unit_cents'],
            'removed' => json_decode((string) $r['removed'], true) ?: [],
            'extras' => json_decode((string) $r['extras'], true) ?: [],
            'note' => $r['note'],
        ];
    }
    return array_map(fn($o) => [
        'id' => (int) $o['id'],
        'table_id' => $o['table_id'] !== null ? (int) $o['table_id'] : null,
        'table' => $o['table_name'],
        'customer' => $o['customer_name'],
        'note' => $o['note'],
        'status' => $o['status'],
        'total' => (int) $o['total_cents'],
        'handled_by' => $o['handled_by'],
        'created_at' => $o['created_at'],
        'updated_at' => $o['updated_at'],
        'items' => $byOrder[$o['id']] ?? [],
    ], $orders);
}

switch ($action) {

    /* ---------- Stato generale (polling) ---------- */
    case 'state':
        $startOfDay = date('Y-m-d 05:00:00', time() - 5 * 3600); // la "giornata" del pub finisce alle 5 di mattina
        $orders = load_orders($pdo,
            "status IN ('ricevuto','confermato','servito') OR (status IN ('chiuso','annullato') AND updated_at >= ?)",
            [$startOfDay]);
        $pending = (int) $pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'in_attesa' AND res_date >= '" . date('Y-m-d') . "'")->fetchColumn();
        json_out(['ok' => true, 'orders' => $orders, 'pending_reservations' => $pending, 'now' => now()]);

    /* ---------- Cambio stato ordine ---------- */
    case 'order_status':
        $id = (int) ($d['id'] ?? 0);
        $to = (string) ($d['status'] ?? '');
        $allowed = [
            'ricevuto' => ['confermato', 'annullato'],
            'confermato' => ['servito', 'annullato', 'ricevuto'],
            'servito' => ['chiuso', 'confermato'],
            'chiuso' => ['servito'],
            'annullato' => ['ricevuto'],
        ];
        $st = $pdo->prepare('SELECT status, table_id FROM orders WHERE id = ?');
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) { json_error('Ordine non trovato', 404); }
        $from = $row['status'];
        if (!in_array($to, $allowed[$from] ?? [], true)) { json_error("Passaggio da \"$from\" a \"$to\" non consentito. Aggiorna la pagina.", 409); }
        $pdo->prepare('UPDATE orders SET status = ?, handled_by = ?, updated_at = ? WHERE id = ? AND status = ?')
            ->execute([$to, $user['name'], now(), $id, $from]);
        // Chiuso l'ultimo ordine aperto del tavolo → la comitiva ha finito, il tavolo è libero
        $freed = $to === 'chiuso' && $row['table_id'] !== null && maybe_end_table_session((int) $row['table_id']);
        json_out(['ok' => true, 'table_freed' => $freed]);

    /* ---------- Chiudi il conto di un tavolo e liberalo per la prossima comitiva ---------- */
    case 'table_close':
        $tid = (int) ($d['table_id'] ?? 0);
        $st = $pdo->prepare("UPDATE orders SET status = 'chiuso', handled_by = ?, updated_at = ? WHERE table_id = ? AND status = 'servito'");
        $st->execute([$user['name'], now(), $tid]);
        rotate_table_session($tid);
        json_out(['ok' => true, 'closed' => $st->rowCount()]);

    /* ---------- Prenotazioni ---------- */
    case 'reservations':
        $scope = (string) ($_GET['scope'] ?? 'upcoming');
        $today = date('Y-m-d');
        if ($scope === 'past') {
            $st = $pdo->prepare('SELECT * FROM reservations WHERE res_date < ? ORDER BY res_date DESC, res_time DESC LIMIT 200');
        } elseif ($scope === 'pending') {
            $st = $pdo->prepare("SELECT * FROM reservations WHERE res_date >= ? AND status = 'in_attesa' ORDER BY res_date, res_time LIMIT 300");
        } else {
            $st = $pdo->prepare('SELECT * FROM reservations WHERE res_date >= ? ORDER BY res_date, res_time LIMIT 300');
        }
        $st->execute([$today]);
        $rows = array_map(function ($r) {
            unset($r['ip']);
            $r['id'] = (int) $r['id'];
            $r['people'] = (int) $r['people'];
            return $r;
        }, $st->fetchAll());
        json_out(['ok' => true, 'reservations' => $rows]);

    case 'reservation_status':
        $id = (int) ($d['id'] ?? 0);
        $to = (string) ($d['status'] ?? '');
        $msg = str_field($d, 'message', 500);
        if (!in_array($to, ['confermata', 'rifiutata', 'in_attesa'], true)) { json_error('Stato non valido'); }
        $st = $pdo->prepare('SELECT * FROM reservations WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        if (!$r) { json_error('Prenotazione non trovata', 404); }
        $pdo->prepare('UPDATE reservations SET status = ?, handled_by = ?, updated_at = ? WHERE id = ?')
            ->execute([$to, $user['name'], now(), $id]);

        $mailed = false;
        if ($to !== 'in_attesa' && $to !== $r['status']) {
            $dt = new DateTime($r['res_date']);
            $dateLabel = DAY_NAMES[(int) $dt->format('w')] . ' ' . $dt->format('d/m/Y');
            $first = e(explode(' ', $r['name'])[0]);
            $extra = $msg !== '' ? '<p style="margin:16px 0 0;padding:14px;background:#FFF4DC;border-radius:10px"><strong>Messaggio dallo staff:</strong><br>' . nl2br(e($msg)) . '</p>' : '';
            if ($to === 'confermata') {
                $mailed = send_mail($r['email'], 'Prenotazione confermata — ' . cfg('site.name'),
                    mail_layout("Ciao $first, la tua prenotazione è confermata!",
                        '<p style="margin:0 0 16px">Ti aspettiamo! Ecco il riepilogo:</p>' .
                        mail_table(['Giorno' => $dateLabel, 'Orario' => $r['res_time'], 'Persone' => (string) $r['people']]) . $extra .
                        '<p style="margin:20px 0 0">Se non riesci a venire avvisaci al ' . e(cfg('site.phone')) . ': libereremo il tavolo per altri Sani.</p>'),
                    (string) cfg('mail.restaurant_to'));
            } else {
                $mailed = send_mail($r['email'], 'Prenotazione non disponibile — ' . cfg('site.name'),
                    mail_layout("Ciao $first, ci dispiace!",
                        '<p style="margin:0 0 16px">Purtroppo per ' . e($dateLabel) . ' alle ' . e($r['res_time']) . ' non abbiamo più tavoli disponibili per ' . (int) $r['people'] . ' persone.</p>' . $extra .
                        '<p style="margin:20px 0 0">Prova un altro orario su <a href="' . e(abs_url('/prenota')) . '" style="color:#17140F">' . e(abs_url('/prenota')) . '</a> o chiamaci al ' . e(cfg('site.phone')) . '.</p>'),
                    (string) cfg('mail.restaurant_to'));
            }
        }
        json_out(['ok' => true, 'mailed' => $mailed]);

    /* ---------- Tavoli ---------- */
    case 'tables':
        $tables = $pdo->query('SELECT id, name, code, active, sort, session_id, session_started FROM dining_tables ORDER BY sort, id')->fetchAll();
        $open = $pdo->query("SELECT table_id, status, COUNT(*) n, SUM(total_cents) t FROM orders WHERE status IN ('ricevuto','confermato','servito') GROUP BY table_id, status")->fetchAll();
        $agg = [];
        foreach ($open as $o) {
            $agg[$o['table_id']][$o['status']] = ['n' => (int) $o['n'], 't' => (int) $o['t']];
        }
        // Conto della comitiva attuale (tutti gli ordini non annullati della sessione corrente)
        $bills = [];
        foreach ($pdo->query("SELECT o.table_id, COUNT(*) n, SUM(o.total_cents) t FROM orders o JOIN dining_tables d ON d.id = o.table_id AND d.session_id = o.session_id WHERE o.status <> 'annullato' GROUP BY o.table_id")->fetchAll() as $b) {
            $bills[$b['table_id']] = ['n' => (int) $b['n'], 't' => (int) $b['t']];
        }
        json_out(['ok' => true, 'tables' => array_map(fn($t) => [
            'id' => (int) $t['id'], 'name' => $t['name'], 'code' => $t['code'], 'active' => (int) $t['active'],
            'url' => abs_url('/ordina?t=' . $t['code']),
            'open' => $agg[$t['id']] ?? new stdClass(),
            'bill' => $bills[$t['id']] ?? null,
        ], $tables)]);

    case 'table_save':
        $name = str_field($d, 'name', 60);
        if ($name === '') { json_error('Inserisci il nome del tavolo'); }
        $id = (int) ($d['id'] ?? 0);
        if ($id) {
            $pdo->prepare('UPDATE dining_tables SET name = ? WHERE id = ?')->execute([$name, $id]);
        } else {
            $sort = (int) $pdo->query('SELECT COALESCE(MAX(sort), 0) + 1 FROM dining_tables')->fetchColumn();
            $pdo->prepare('INSERT INTO dining_tables (name, code, sort, active, created_at) VALUES (?, ?, ?, 1, ?)')
                ->execute([$name, random_code(8), $sort, now()]);
        }
        json_out(['ok' => true]);

    case 'table_toggle':
        $pdo->prepare('UPDATE dining_tables SET active = 1 - active WHERE id = ?')->execute([(int) ($d['id'] ?? 0)]);
        json_out(['ok' => true]);

    case 'table_regen':
        $pdo->prepare('UPDATE dining_tables SET code = ? WHERE id = ?')->execute([random_code(8), (int) ($d['id'] ?? 0)]);
        json_out(['ok' => true]);

    case 'table_delete':
        if (!$isAdmin) { json_error('Solo un amministratore può eliminare i tavoli', 403); }
        $pdo->prepare('DELETE FROM dining_tables WHERE id = ?')->execute([(int) ($d['id'] ?? 0)]);
        json_out(['ok' => true]);

    /* ---------- Utenti (solo admin) ---------- */
    case 'users':
        if (!$isAdmin) { json_error('Non autorizzato', 403); }
        $rows = $pdo->query('SELECT id, username, name, role, active, last_login FROM users ORDER BY name')->fetchAll();
        json_out(['ok' => true, 'users' => array_map(fn($u) => ['id' => (int) $u['id'], 'active' => (int) $u['active']] + $u, $rows)]);

    case 'user_save':
        if (!$isAdmin) { json_error('Non autorizzato', 403); }
        $id = (int) ($d['id'] ?? 0);
        $name = str_field($d, 'name', 100);
        $username = strtolower(str_field($d, 'username', 60));
        $password = (string) ($d['password'] ?? '');
        $role = ($d['role'] ?? '') === 'admin' ? 'admin' : 'staff';
        if ($name === '' || !preg_match('/^[a-z0-9._-]{3,60}$/', $username)) { json_error('Controlla nome e nome utente (min. 3 caratteri: minuscole, numeri, . _ -).'); }
        if ((!$id || $password !== '') && mb_strlen($password) < 8) { json_error('La password deve avere almeno 8 caratteri.'); }
        $st = $pdo->prepare('SELECT id FROM users WHERE username = ? AND id <> ?');
        $st->execute([$username, $id]);
        if ($st->fetch()) { json_error('Nome utente già in uso.'); }
        if ($id === (int) $user['id'] && $role !== 'admin') { json_error('Non puoi togliere a te stesso il ruolo di amministratore.'); }
        if ($id) {
            $pdo->prepare('UPDATE users SET name = ?, username = ?, role = ? WHERE id = ?')->execute([$name, $username, $role, $id]);
            if ($password !== '') {
                $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
            }
        } else {
            $pdo->prepare('INSERT INTO users (username, name, password_hash, role, active, created_at) VALUES (?, ?, ?, ?, 1, ?)')
                ->execute([$username, $name, password_hash($password, PASSWORD_DEFAULT), $role, now()]);
        }
        json_out(['ok' => true]);

    case 'user_toggle':
    case 'user_delete':
        if (!$isAdmin) { json_error('Non autorizzato', 403); }
        $id = (int) ($d['id'] ?? 0);
        if ($id === (int) $user['id']) { json_error('Non puoi disattivare o eliminare il tuo account.'); }
        if ($action === 'user_toggle') {
            $pdo->prepare('UPDATE users SET active = 1 - active WHERE id = ?')->execute([$id]);
        } else {
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        }
        json_out(['ok' => true]);

    /* ---------- Profilo ---------- */
    case 'password':
        $st = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
        $st->execute([$user['id']]);
        if (!password_verify((string) ($d['current'] ?? ''), (string) $st->fetchColumn())) { json_error('La password attuale non è corretta.'); }
        $new = (string) ($d['new'] ?? '');
        if (mb_strlen($new) < 8) { json_error('La nuova password deve avere almeno 8 caratteri.'); }
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
        json_out(['ok' => true]);

    default:
        json_error('Azione sconosciuta', 404);
}
