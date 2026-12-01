<?php
/**
 * API prenotazioni: salva la richiesta, avvisa il locale e manda il riepilogo al cliente.
 */
require dirname(__DIR__) . '/app/bootstrap.php';
require APP . '/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Metodo non consentito', 405);
}
if (!db_ready()) {
    json_error('Il sito non è ancora stato installato.', 503);
}

$d = request_data();

// Honeypot anti-spam: i bot compilano anche i campi nascosti
if (str_field($d, 'website') !== '') {
    json_out(['ok' => true]);
}
if (rate_limited('booking:' . client_ip(), 6, 600)) {
    json_error('Hai inviato troppe richieste in poco tempo. Riprova tra qualche minuto o chiamaci.', 429);
}

$name = str_field($d, 'name', 100);
$phone = str_field($d, 'phone', 30);
$email = str_field($d, 'email', 150);
$date = str_field($d, 'date', 10);
$time = str_field($d, 'time', 5);
$people = (int) ($d['people'] ?? 0);
$area = in_array($d['area'] ?? '', ['interno', 'esterno', 'indifferente'], true) ? $d['area'] : 'indifferente';
$notes = str_field($d, 'notes', 800);

$errors = [];
if (mb_strlen($name) < 2) { $errors[] = 'nome mancante'; }
if (!preg_match('/^[+\d][\d\s.\/-]{5,}$/', $phone)) { $errors[] = 'telefono non valido'; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'email non valida'; }
if (empty($d['privacy'])) { $errors[] = 'consenso privacy mancante'; }
if ($people < 1 || $people > 500) { $errors[] = 'numero di persone non valido'; }

$dt = DateTime::createFromFormat('!Y-m-d', $date);
$maxDate = (new DateTime('today'))->modify('+' . (int) cfg('booking.max_days_ahead', 90) . ' days');
if (!$dt || $dt->format('Y-m-d') !== $date || $dt < new DateTime('today') || $dt > $maxDate) {
    $errors[] = 'data non valida';
} elseif (!in_array($time, booking_slots($date), true)) {
    $errors[] = 'orario non disponibile per il giorno scelto';
}

if ($errors) {
    json_error('Controlla i dati: ' . implode(', ', $errors) . '.', 422);
}

$st = db()->prepare('INSERT INTO reservations (name, email, phone, res_date, res_time, people, area, notes, status, ip, created_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, \'in_attesa\', ?, ?, ?)');
$st->execute([$name, $email, $phone, $date, $time, $people, $area, $notes, client_ip(), now(), now()]);
$id = (int) db()->lastInsertId();

$areaLabel = ['interno' => 'Dentro', 'esterno' => 'All\'aperto', 'indifferente' => 'Indifferente'][$area];
$dateLabel = DAY_NAMES[(int) $dt->format('w')] . ' ' . $dt->format('d/m/Y');
$rows = [
    'Nome' => $name,
    'Giorno' => $dateLabel,
    'Orario' => $time,
    'Persone' => (string) $people,
    'Posto' => $areaLabel,
    'Telefono' => $phone,
    'Email' => $email,
];
if ($notes !== '') { $rows['Note'] = $notes; }

// 1) Email al locale
send_mail(
    (string) cfg('mail.restaurant_to'),
    "Nuova prenotazione #$id — $dateLabel ore $time ($people pers.)",
    mail_layout('Nuova richiesta di prenotazione',
        '<p style="margin:0 0 16px">È arrivata una nuova richiesta dal sito. Confermala o rifiutala dall\'area staff: il cliente riceverà una email automatica.</p>' .
        mail_table($rows) .
        '<p style="margin:24px 0 0"><a href="' . e(abs_url('/staff/#prenotazioni')) . '" style="display:inline-block;background:#17140F;color:#FFC20E;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:bold">Apri l\'area staff</a></p>'),
    $email
);

// 2) Riepilogo al cliente
send_mail(
    $email,
    'Abbiamo ricevuto la tua richiesta di prenotazione — ' . cfg('site.name'),
    mail_layout('Grazie ' . e(explode(' ', $name)[0]) . ', richiesta ricevuta!',
        '<p style="margin:0 0 16px">Abbiamo ricevuto la tua richiesta di prenotazione. <strong>Non è ancora confermata</strong>: ti scriveremo appena il nostro staff controlla la disponibilità.</p>' .
        mail_table($rows) .
        '<p style="margin:20px 0 0">Per modifiche o disdette chiamaci al <a href="' . e(tel_link()) . '" style="color:#17140F">' . e(cfg('site.phone')) . '</a> o rispondi a questa email.</p>'),
    (string) cfg('mail.restaurant_to')
);

json_out(['ok' => true, 'id' => $id]);
