<?php
/** API candidature "Lavora con noi": inoltra la candidatura via email al locale. */
require dirname(__DIR__) . '/app/bootstrap.php';
require APP . '/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_error('Metodo non consentito', 405); }
if (!db_ready()) { json_error('Il sito non è ancora stato installato.', 503); }

$d = request_data();
if (str_field($d, 'website') !== '') { json_out(['ok' => true]); }
if (rate_limited('job:' . client_ip(), 3, 3600)) { json_error('Hai già inviato una candidatura di recente. Riprova più tardi.', 429); }

$name = str_field($d, 'name', 100);
$email = str_field($d, 'email', 150);
$phone = str_field($d, 'phone', 30);
$role = str_field($d, 'role', 80);
$message = str_field($d, 'message', 2000);

if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($phone) < 6 || $role === '' || mb_strlen($message) < 20 || empty($d['privacy'])) {
    json_error('Compila tutti i campi obbligatori.', 422);
}

$ok = send_mail(
    (string) cfg('mail.restaurant_to'),
    "Candidatura: $role — $name",
    mail_layout('Nuova candidatura dal sito', mail_table([
        'Nome' => $name, 'Email' => $email, 'Telefono' => $phone, 'Posizione' => $role, 'Presentazione' => $message,
    ])),
    $email
);
if (!$ok) { json_error('Non è stato possibile inviare la candidatura. Riprova più tardi.', 500); }
json_out(['ok' => true]);
