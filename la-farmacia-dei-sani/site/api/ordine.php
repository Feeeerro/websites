<?php
/**
 * API ordini dal tavolo
 *  POST  -> crea un ordine: { table, items:[{id, qty, removed[], extras[], note}], name, note }
 *  GET   -> stato degli ordini del cliente: ?q=ID:TOKEN,ID:TOKEN
 * I prezzi vengono SEMPRE ricalcolati lato server dal file del menù.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

if (!db_ready()) { json_error('Il sito non è ancora stato installato.', 503); }
db_migrate();

const STATUS_LABELS = [
    'ricevuto' => 'Ricevuto',
    'confermato' => 'Confermato',
    'servito' => 'Servito',
    'chiuso' => 'Chiuso',
    'annullato' => 'Annullato',
];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $pairs = array_slice(array_filter(explode(',', (string) ($_GET['q'] ?? ''))), 0, 30);
    $out = [];
    $st = db()->prepare('SELECT id, status, total_cents, created_at, updated_at, token FROM orders WHERE id = ?');
    $it = db()->prepare('SELECT name, qty, removed, extras, note FROM order_items WHERE order_id = ? ORDER BY id');
    foreach ($pairs as $p) {
        [$id, $token] = array_pad(explode(':', $p, 2), 2, '');
        $st->execute([(int) $id]);
        $o = $st->fetch();
        if (!$o || !hash_equals($o['token'], $token)) { continue; }
        $it->execute([$o['id']]);
        $items = array_map(fn($r) => [
            'name' => $r['name'], 'qty' => (int) $r['qty'],
            'removed' => json_decode((string) $r['removed'], true) ?: [],
            'extras' => json_decode((string) $r['extras'], true) ?: [],
            'note' => $r['note'],
        ], $it->fetchAll());
        $out[] = [
            'id' => (int) $o['id'],
            'status' => $o['status'],
            'label' => STATUS_LABELS[$o['status']] ?? $o['status'],
            'total' => (int) $o['total_cents'],
            'created_at' => $o['created_at'],
            'items' => $items,
        ];
    }
    // Sessione corrente del tavolo: se è cambiata, il telefono sa che la comitiva è finita
    $session = null;
    $code = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($_GET['t'] ?? '')));
    if ($code !== '') {
        $ts = db()->prepare('SELECT id FROM dining_tables WHERE code = ? AND active = 1');
        $ts->execute([$code]);
        $tid = $ts->fetchColumn();
        if ($tid) { $session = current_table_session((int) $tid); }
    }
    json_out(['ok' => true, 'orders' => $out, 'session' => $session]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_error('Metodo non consentito', 405); }

$d = request_data();
$code = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($d['table'] ?? '')));
$st = db()->prepare('SELECT id, name FROM dining_tables WHERE code = ? AND active = 1');
$st->execute([$code]);
$table = $st->fetch();
if (!$table) { json_error('Tavolo non riconosciuto: scansiona di nuovo il QR code.', 404); }

if (rate_limited('order:' . client_ip(), 20, 600) || rate_limited('order-table:' . $table['id'], 30, 600)) {
    json_error('Troppi ordini in poco tempo. Chiedi al personale.', 429);
}

$menu = menu_data();
$index = menu_index();
$rawItems = is_array($d['items'] ?? null) ? array_slice($d['items'], 0, 40) : [];
if (!$rawItems) { json_error('Il carrello è vuoto.', 422); }

$lines = [];
$total = 0;
foreach ($rawItems as $ri) {
    $id = is_string($ri['id'] ?? null) ? $ri['id'] : '';
    $item = $index[$id] ?? null;
    if (!$item || ($item['disponibile'] ?? true) === false) {
        json_error('Uno dei piatti non è più disponibile. Aggiorna la pagina.', 422);
    }
    $qty = max(1, min(20, (int) ($ri['qty'] ?? 1)));
    $removed = array_values(array_intersect($item['ingredienti'], is_array($ri['removed'] ?? null) ? $ri['removed'] : []));
    $extraKeys = array_values(array_unique(array_intersect($item['extra'], is_array($ri['extras'] ?? null) ? $ri['extras'] : [])));
    $unit = (int) $item['prezzo'];
    $extras = [];
    foreach ($extraKeys as $k) {
        if (!isset($menu['extra'][$k])) { continue; }
        $unit += (int) $menu['extra'][$k]['prezzo'];
        $extras[] = $menu['extra'][$k]['nome'];
    }
    $note = str_field($ri, 'note', 120);
    $lines[] = [$id, $item['nome'], $qty, $unit, $removed, $extras, $note];
    $total += $unit * $qty;
}

$name = str_field($d, 'name', 60);
$note = str_field($d, 'note', 300);
$token = bin2hex(random_bytes(12));
$session = current_table_session((int) $table['id']);

$pdo = db();
$pdo->beginTransaction();
try {
    $pdo->prepare('INSERT INTO orders (table_id, table_name, customer_name, note, status, total_cents, token, ip, session_id, created_at, updated_at)
                   VALUES (?, ?, ?, ?, \'ricevuto\', ?, ?, ?, ?, ?, ?)')
        ->execute([$table['id'], $table['name'], $name ?: null, $note ?: null, $total, $token, client_ip(), $session, now(), now()]);
    $orderId = (int) $pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO order_items (order_id, item_id, name, qty, unit_cents, removed, extras, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($lines as [$id, $nm, $qty, $unit, $removed, $extras, $n]) {
        $ins->execute([$orderId, $id, $nm, $qty, $unit,
            $removed ? json_encode($removed, JSON_UNESCAPED_UNICODE) : null,
            $extras ? json_encode($extras, JSON_UNESCAPED_UNICODE) : null,
            $n ?: null]);
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    json_error('Errore nel salvataggio dell\'ordine. Riprova.', 500);
}

json_out(['ok' => true, 'id' => $orderId, 'token' => $token, 'total' => $total, 'session' => $session]);
