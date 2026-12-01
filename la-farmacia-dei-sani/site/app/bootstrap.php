<?php
/**
 * Bootstrap comune a tutte le pagine: configurazione, database, sessione e funzioni di utilità.
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);
define('DATA', ROOT . '/data');

$GLOBALS['CONFIG'] = require APP . '/config.php';

date_default_timezone_set('Europe/Rome');
mb_internal_encoding('UTF-8');
ini_set('display_errors', cfg('demo') ? '1' : '0');
error_reporting(E_ALL);

if (!is_dir(DATA)) {
    @mkdir(DATA, 0755, true);
}

/* ---------------------------------------------------------------
 *  Configurazione e utilità di base
 * ------------------------------------------------------------- */

/** Legge un valore di configurazione con notazione a punti: cfg('site.phone') */
function cfg(string $path, $default = null)
{
    $value = $GLOBALS['CONFIG'];
    foreach (explode('.', $path) as $key) {
        if (!is_array($value) || !array_key_exists($key, $value)) {
            return $default;
        }
        $value = $value[$key];
    }
    return $value;
}

/** Escape HTML */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL assoluto per SEO (canonical, sitemap, email) */
function abs_url(string $path = '/'): string
{
    return rtrim((string) cfg('base_url'), '/') . '/' . ltrim($path, '/');
}

/** Percorso di un asset con versione (cache-busting) */
function asset(string $path): string
{
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : 1;
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

/** Prezzo in centesimi → "9,50 €" */
function money(int $cents): string
{
    return number_format($cents / 100, 2, ',', '.') . ' €';
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function client_ip(): string
{
    return substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45);
}

function wa_link(string $text = ''): string
{
    $url = 'https://wa.me/' . cfg('site.whatsapp');
    return $text === '' ? $url : $url . '?text=' . rawurlencode($text);
}

function tel_link(): string
{
    return 'tel:' . cfg('site.phone_raw');
}

function maps_link(): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode((string) cfg('site.maps_query'));
}

function full_address(): string
{
    return cfg('site.street') . ', ' . cfg('site.zip') . ' ' . cfg('site.city') . ' (' . cfg('site.province') . ')';
}

/* ---------------------------------------------------------------
 *  Orari di apertura
 * ------------------------------------------------------------- */

const DAY_NAMES = ['Domenica', 'Lunedì', 'Martedì', 'Mercoledì', 'Giovedì', 'Venerdì', 'Sabato'];

/** Righe orari raggruppate per la visualizzazione, da lunedì a domenica */
function hours_rows(): array
{
    $rows = [];
    foreach ([1, 2, 3, 4, 5, 6, 0] as $d) {
        $slots = cfg('hours')[$d] ?? [];
        $text = $slots
            ? implode(' · ', array_map(fn($s) => $s[0] . '–' . $s[1], $slots))
            : 'Chiuso';
        $rows[] = ['day' => DAY_NAMES[$d], 'text' => $text, 'dow' => $d];
    }
    return $rows;
}

/** Converte "HH:MM" in minuti */
function hm(string $t): int
{
    [$h, $m] = array_map('intval', explode(':', $t));
    return $h * 60 + $m;
}

/** Il locale è aperto ora? Gestisce le chiusure dopo mezzanotte. */
function is_open_now(?int $ts = null): bool
{
    $ts = $ts ?? time();
    $dow = (int) date('w', $ts);
    $min = (int) date('G', $ts) * 60 + (int) date('i', $ts);
    $hours = cfg('hours');
    foreach ($hours[$dow] ?? [] as [$o, $c]) {
        $om = hm($o); $cm = hm($c);
        if ($cm <= $om) { $cm += 1440; }
        if ($min >= $om && $min < $cm) { return true; }
    }
    // fascia del giorno precedente che sfora dopo la mezzanotte
    $prev = ($dow + 6) % 7;
    foreach ($hours[$prev] ?? [] as [$o, $c]) {
        $om = hm($o); $cm = hm($c);
        if ($cm <= $om && $min < $cm) { return true; }
    }
    return false;
}

/** Orari prenotabili per una data (Y-m-d) */
function booking_slots(string $date): array
{
    $ts = strtotime($date . ' 12:00:00');
    if ($ts === false) { return []; }
    $dow = (int) date('w', $ts);
    $step = (int) cfg('booking.slot_minutes', 30);
    $before = (int) cfg('booking.last_slot_before', 60);
    $out = [];
    foreach (cfg('hours')[$dow] ?? [] as [$o, $c]) {
        $om = hm($o); $cm = hm($c);
        if ($cm <= $om) { $cm += 1440; }
        for ($m = $om; $m <= $cm - $before; $m += $step) {
            $mm = $m % 1440;
            $out[] = sprintf('%02d:%02d', intdiv($mm, 60), $mm % 60);
        }
    }
    return $out;
}

/** Mappa giorno-della-settimana → slot, per il form di prenotazione lato client */
function booking_slots_by_dow(): array
{
    $map = [];
    // 2024-01-07 è una domenica: generiamo gli slot per ogni giorno della settimana
    for ($d = 0; $d < 7; $d++) {
        $map[$d] = booking_slots(date('Y-m-d', strtotime('2024-01-07 +' . $d . ' days')));
    }
    return $map;
}

/* ---------------------------------------------------------------
 *  Database (SQLite o MySQL via PDO)
 * ------------------------------------------------------------- */

function db(): PDO
{
    static $pdo = null;
    if ($pdo) { return $pdo; }
    $c = cfg('db');
    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    if ($c['driver'] === 'mysql') {
        $pdo = new PDO('mysql:host=' . $c['host'] . ';dbname=' . $c['name'] . ';charset=utf8mb4', $c['user'], $c['pass'], $opts);
        $pdo->exec("SET time_zone = '" . date('P') . "'");
    } else {
        $pdo = new PDO('sqlite:' . $c['sqlite_path'], null, null, $opts);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('PRAGMA busy_timeout = 5000');
    }
    return $pdo;
}

/** Il database è stato installato? */
function db_ready(): bool
{
    try {
        db()->query('SELECT 1 FROM users LIMIT 1');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

/** Schema del database, compatibile SQLite/MySQL */
function db_schema(): array
{
    $mysql = cfg('db.driver') === 'mysql';
    $id = $mysql ? 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $fk = $mysql ? 'INT UNSIGNED' : 'INTEGER';
    $tail = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    return [
        "CREATE TABLE IF NOT EXISTS users (
            id $id,
            username VARCHAR(60) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'staff',
            active TINYINT NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL,
            last_login DATETIME NULL
        )$tail",
        "CREATE TABLE IF NOT EXISTS dining_tables (
            id $id,
            name VARCHAR(60) NOT NULL,
            code VARCHAR(16) NOT NULL UNIQUE,
            sort INT NOT NULL DEFAULT 0,
            active TINYINT NOT NULL DEFAULT 1,
            session_id VARCHAR(24) NULL,
            session_started DATETIME NULL,
            created_at DATETIME NOT NULL
        )$tail",
        "CREATE TABLE IF NOT EXISTS orders (
            id $id,
            table_id $fk NULL,
            table_name VARCHAR(60) NOT NULL,
            customer_name VARCHAR(80) NULL,
            note TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'ricevuto',
            total_cents INT NOT NULL DEFAULT 0,
            token VARCHAR(40) NOT NULL,
            ip VARCHAR(45) NULL,
            handled_by VARCHAR(100) NULL,
            session_id VARCHAR(24) NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        )$tail",
        "CREATE TABLE IF NOT EXISTS order_items (
            id $id,
            order_id $fk NOT NULL,
            item_id VARCHAR(60) NOT NULL,
            name VARCHAR(120) NOT NULL,
            qty INT NOT NULL,
            unit_cents INT NOT NULL,
            removed TEXT NULL,
            extras TEXT NULL,
            note VARCHAR(255) NULL
        )$tail",
        "CREATE TABLE IF NOT EXISTS reservations (
            id $id,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            phone VARCHAR(40) NOT NULL,
            res_date DATE NOT NULL,
            res_time VARCHAR(5) NOT NULL,
            people INT NOT NULL,
            area VARCHAR(20) NOT NULL DEFAULT 'indifferente',
            notes TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'in_attesa',
            handled_by VARCHAR(100) NULL,
            ip VARCHAR(45) NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        )$tail",
        "CREATE TABLE IF NOT EXISTS rate_limits (
            id $id,
            k VARCHAR(120) NOT NULL,
            at INT NOT NULL
        )$tail",
        'CREATE INDEX ' . ($mysql ? '' : 'IF NOT EXISTS ') . 'idx_orders_status ON orders (status)',
        'CREATE INDEX ' . ($mysql ? '' : 'IF NOT EXISTS ') . 'idx_items_order ON order_items (order_id)',
        'CREATE INDEX ' . ($mysql ? '' : 'IF NOT EXISTS ') . 'idx_res_date ON reservations (res_date)',
        'CREATE INDEX ' . ($mysql ? '' : 'IF NOT EXISTS ') . 'idx_rl_k ON rate_limits (k)',
    ];
}

/**
 * Aggiorna un database installato con una versione precedente del sito
 * (aggiunge le colonne delle sessioni dei tavoli). Si esegue in automatico.
 */
function db_migrate(): void
{
    static $done = false;
    if ($done) { return; }
    $done = true;
    $pdo = db();
    try {
        $pdo->query('SELECT session_id FROM dining_tables LIMIT 1');
    } catch (Throwable $e) {
        $pdo->exec('ALTER TABLE dining_tables ADD COLUMN session_id VARCHAR(24) NULL');
        $pdo->exec('ALTER TABLE dining_tables ADD COLUMN session_started DATETIME NULL');
    }
    try {
        $pdo->query('SELECT session_id FROM orders LIMIT 1');
    } catch (Throwable $e) {
        $pdo->exec('ALTER TABLE orders ADD COLUMN session_id VARCHAR(24) NULL');
    }
}

/* ---------------------------------------------------------------
 *  Sessioni dei tavoli
 *  Ogni comitiva seduta a un tavolo ha una "sessione". Gli ordini sono legati alla
 *  sessione: quando arriva un nuovo gruppo, i telefoni non vedono gli ordini precedenti.
 *  La sessione si chiude (e ne parte una nuova) quando:
 *   1) lo staff chiude il conto del tavolo;
 *   2) viene chiuso l'ultimo ordine ancora aperto del tavolo;
 *   3) il tavolo resta senza nuovi ordini per più di 'ordering.session_timeout_hours'.
 * ------------------------------------------------------------- */

/** Avvia una nuova sessione per il tavolo e restituisce il suo id */
function rotate_table_session(int $tableId): string
{
    $sid = bin2hex(random_bytes(8));
    db()->prepare('UPDATE dining_tables SET session_id = ?, session_started = ? WHERE id = ?')
        ->execute([$sid, now(), $tableId]);
    return $sid;
}

/** Sessione corrente del tavolo (ne crea una nuova se assente o scaduta per inattività) */
function current_table_session(int $tableId): string
{
    db_migrate();
    $st = db()->prepare('SELECT session_id, session_started FROM dining_tables WHERE id = ?');
    $st->execute([$tableId]);
    $t = $st->fetch();
    if (!$t || empty($t['session_id'])) {
        return rotate_table_session($tableId);
    }
    $hours = (float) cfg('ordering.session_timeout_hours', 3);
    $last = db()->prepare('SELECT MAX(created_at) FROM orders WHERE table_id = ? AND session_id = ?');
    $last->execute([$tableId, $t['session_id']]);
    $lastOrder = $last->fetchColumn();
    if ($lastOrder && strtotime((string) $lastOrder) < time() - (int) ($hours * 3600)) {
        return rotate_table_session($tableId);
    }
    return $t['session_id'];
}

/**
 * Dopo che un ordine è stato chiuso: se il tavolo non ha più ordini aperti
 * nella sessione corrente, la comitiva ha finito → nuova sessione.
 */
function maybe_end_table_session(int $tableId): bool
{
    $st = db()->prepare('SELECT session_id FROM dining_tables WHERE id = ?');
    $st->execute([$tableId]);
    $sid = $st->fetchColumn();
    if (!$sid) { return false; }
    $open = db()->prepare("SELECT COUNT(*) FROM orders WHERE table_id = ? AND session_id = ? AND status IN ('ricevuto','confermato','servito')");
    $open->execute([$tableId, $sid]);
    if ((int) $open->fetchColumn() > 0) { return false; }
    $closed = db()->prepare("SELECT COUNT(*) FROM orders WHERE table_id = ? AND session_id = ? AND status = 'chiuso'");
    $closed->execute([$tableId, $sid]);
    if ((int) $closed->fetchColumn() === 0) { return false; }
    rotate_table_session($tableId);
    return true;
}

/** Limita le richieste: max $max eventi per chiave in $window secondi. */
function rate_limited(string $key, int $max, int $window): bool
{
    $pdo = db();
    $t = time();
    $pdo->prepare('DELETE FROM rate_limits WHERE at < ?')->execute([$t - 86400]);
    $st = $pdo->prepare('SELECT COUNT(*) FROM rate_limits WHERE k = ? AND at > ?');
    $st->execute([$key, $t - $window]);
    if ((int) $st->fetchColumn() >= $max) { return true; }
    $pdo->prepare('INSERT INTO rate_limits (k, at) VALUES (?, ?)')->execute([$key, $t]);
    return false;
}

function random_code(int $len = 8): string
{
    $alphabet = 'abcdefghjkmnpqrstuvwxyz23456789';
    $s = '';
    for ($i = 0; $i < $len; $i++) { $s .= $alphabet[random_int(0, strlen($alphabet) - 1)]; }
    return $s;
}

/* ---------------------------------------------------------------
 *  Sessione, CSRF, autenticazione staff
 * ------------------------------------------------------------- */

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) { return; }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('fds_staff');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}

function csrf_ok(?string $token): bool
{
    start_session();
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function current_user(): ?array
{
    start_session();
    if (empty($_SESSION['uid'])) { return null; }
    static $cache = null;
    if ($cache !== null) { return $cache; }
    $st = db()->prepare('SELECT id, username, name, role, active FROM users WHERE id = ?');
    $st->execute([$_SESSION['uid']]);
    $u = $st->fetch();
    if (!$u || !(int) $u['active']) {
        $_SESSION = [];
        return null;
    }
    return $cache = $u;
}

/* ---------------------------------------------------------------
 *  Risposte JSON
 * ------------------------------------------------------------- */

function json_out($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_error(string $message, int $status = 400, array $extra = []): void
{
    json_out(['ok' => false, 'error' => $message] + $extra, $status);
}

/** Legge il body JSON della richiesta (o i campi POST classici) */
function request_data(): array
{
    $ct = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($ct, 'application/json') !== false) {
        $d = json_decode((string) file_get_contents('php://input'), true);
        return is_array($d) ? $d : [];
    }
    return $_POST;
}

function str_field(array $d, string $k, int $max = 255): string
{
    $v = isset($d[$k]) && is_scalar($d[$k]) ? trim((string) $d[$k]) : '';
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
    return mb_substr($v, 0, $max);
}

/* ---------------------------------------------------------------
 *  Menù
 * ------------------------------------------------------------- */

function menu_data(): array
{
    static $menu = null;
    return $menu ??= require APP . '/menu.php';
}

/** Indice id-piatto → dati del piatto (con la categoria) */
function menu_index(): array
{
    static $idx = null;
    if ($idx !== null) { return $idx; }
    $idx = [];
    foreach (menu_data()['categorie'] as $cat) {
        foreach ($cat['voci'] as $v) {
            $v['categoria'] = $cat['id'];
            $idx[$v['id']] = $v;
        }
    }
    return $idx;
}

/** Icona SVG dallo sprite */
function icon(string $name, string $class = ''): string
{
    return '<svg class="i ' . e($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"/></svg>';
}

function content(string $key): array
{
    static $c = null;
    $c ??= require APP . '/content.php';
    return $c[$key] ?? [];
}

/** Etichette (vegetariano, senza glutine, ecc.) di un piatto */
function render_tags(array $tags, array $only = []): string
{
    $labels = menu_data()['tag_labels'];
    $icons = ['veg' => 'leaf', 'vegan' => 'leaf', 'gf' => 'wheat', 'gf_opt' => 'wheat', 'spicy' => 'flame', 'best' => 'heart', 'local' => 'mountain'];
    $out = '';
    foreach ($tags as $t) {
        if ($only && !in_array($t, $only, true)) { continue; }
        if (!isset($labels[$t])) { continue; }
        $out .= '<span class="tag tag-' . e($t) . '">' . icon($icons[$t] ?? 'check') . e($labels[$t]) . '</span>';
    }
    return $out ? '<div class="tags">' . $out . '</div>' : '';
}

/** Immagine responsive con dimensioni dichiarate (evita spostamenti di layout) */
function img(string $name, string $alt, int $w = 900, int $h = 700, string $class = '', bool $lazy = true): string
{
    return '<img src="/assets/img/' . e($name) . '.webp" alt="' . e($alt) . '" width="' . $w . '" height="' . $h . '"' .
        ($class ? ' class="' . e($class) . '"' : '') . ($lazy ? ' loading="lazy" decoding="async"' : '') . '>';
}
