<?php
/**
 * Thetis Rehab — Gestione del modulo di contatto
 * ------------------------------------------------
 * Invia la richiesta all'email dell'operatore scelto usando la funzione mail()
 * di PHP, disponibile sugli hosting Hostinger.
 *
 * PRIMA DI PUBBLICARE:
 *  1. Crea su Hostinger le caselle email indicate qui sotto (o sostituiscile con quelle reali).
 *  2. $MITTENTE deve essere una casella esistente del TUO dominio, altrimenti le email
 *     potrebbero finire in spam o essere rifiutate.
 */

declare(strict_types=1);

// ============ CONFIGURAZIONE ============
$OPERATORI = [
    'giorgia' => ['nome' => 'Dott.ssa Giorgia De Luca', 'email' => 'giorgia.deluca@thetisrehab.it'],
    'lorenzo' => ['nome' => 'Dott. Lorenzo Ricucci',    'email' => 'lorenzo.ricucci@thetisrehab.it'],
    // "Nessuna preferenza": la richiesta arriva a entrambi i fisioterapisti
    'studio'  => ['nome' => 'Nessuna preferenza (entrambi i fisioterapisti)', 'email' => 'giorgia.deluca@thetisrehab.it, lorenzo.ricucci@thetisrehab.it'],
];
$MITTENTE      = 'noreply@thetisrehab.it';   // casella del dominio usata come mittente
$NOME_SITO     = 'Thetis Rehab';
$PAGINA_FORM   = 'contatti.html';
$TRATTAMENTI = [
    'trattamenti-manuali'       => 'Trattamenti manuali',
    'riatletizzazione-sportiva' => 'Riatletizzazione sportiva',
    'rieducazione-posturale'    => 'Rieducazione posturale',
    'kinesio-taping'            => 'Kinesio taping',
    'terapia-strumentale'       => 'Terapia strumentale',
    'manipolazione-articolare'  => 'Manipolazione articolare',
];
// ========================================

$vuoleJson = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

function rispondi(bool $ok, string $messaggio, array $errori = []): void
{
    global $vuoleJson, $PAGINA_FORM;
    if ($vuoleJson) {
        http_response_code($ok ? 200 : 422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $messaggio, 'errors' => (object) $errori], JSON_UNESCAPED_UNICODE);
    } else {
        header('Location: ' . $PAGINA_FORM . '?esito=' . ($ok ? 'ok' : 'errore') . '#prenota', true, 303);
    }
    exit;
}

/** Rimuove a capo e caratteri di controllo (protezione da header injection). */
function pulisciRiga(string $v): string
{
    return trim(preg_replace('/[\r\n\t\x00-\x1F\x7F]+/u', ' ', $v) ?? '');
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ' . $PAGINA_FORM, true, 303);
    exit;
}

// --- Anti-spam: campo trappola e tempo minimo di compilazione
if (!empty($_POST['sito_web'])) {
    rispondi(true, 'Richiesta inviata.'); // fingiamo successo con i bot
}
$ts = isset($_POST['form_ts']) ? (int) $_POST['form_ts'] : 0;
if ($ts > 0 && (round(microtime(true) * 1000) - $ts) < 3000) {
    rispondi(true, 'Richiesta inviata.');
}

// --- Lettura e validazione
$nome        = pulisciRiga((string) ($_POST['nome'] ?? ''));
$cognome     = pulisciRiga((string) ($_POST['cognome'] ?? ''));
$email       = pulisciRiga((string) ($_POST['email'] ?? ''));
$telefono    = pulisciRiga((string) ($_POST['telefono'] ?? ''));
$operatore   = (string) ($_POST['operatore'] ?? '');
$trattamento = (string) ($_POST['trattamento'] ?? '');
$messaggio   = trim((string) ($_POST['messaggio'] ?? ''));
$privacy     = !empty($_POST['privacy']);

$errori = [];
if (mb_strlen($nome) < 2 || mb_strlen($nome) > 80)        $errori['nome'] = 'Inserisci il tuo nome.';
if (mb_strlen($cognome) < 2 || mb_strlen($cognome) > 80)  $errori['cognome'] = 'Inserisci il tuo cognome.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))           $errori['email'] = 'Inserisci un indirizzo email valido.';
if ($telefono !== '' && !preg_match('/^[+\d][\d\s.\/-]{5,20}$/', $telefono)) $errori['telefono'] = 'Numero di telefono non valido.';
if (!isset($OPERATORI[$operatore]))                       $errori['operatore'] = 'Scegli con chi vuoi essere ricontattato.';
if (mb_strlen($messaggio) < 10 || mb_strlen($messaggio) > 5000) $errori['messaggio'] = 'Scrivi un messaggio (da 10 a 5000 caratteri).';
if (!$privacy)                                            $errori['privacy'] = 'È necessario accettare l’informativa privacy.';

if ($errori) {
    rispondi(false, 'Controlla i campi evidenziati.', $errori);
}

// --- Composizione email
$dest       = $OPERATORI[$operatore];
$nomeTratt  = $TRATTAMENTI[$trattamento] ?? 'Non specificato / prima valutazione';
$oggetto    = 'Nuova richiesta dal sito – ' . $nome . ' ' . $cognome;
$corpo  = "Nuova richiesta di appuntamento dal sito {$NOME_SITO}\n";
$corpo .= str_repeat('-', 48) . "\n";
$corpo .= "Nome:          {$nome} {$cognome}\n";
$corpo .= "Email:         {$email}\n";
$corpo .= "Telefono:      " . ($telefono !== '' ? $telefono : '—') . "\n";
$corpo .= "Fisioterapista: {$dest['nome']}\n";
$corpo .= "Trattamento:   {$nomeTratt}\n";
$corpo .= str_repeat('-', 48) . "\n";
$corpo .= "Messaggio:\n" . $messaggio . "\n\n";
$corpo .= str_repeat('-', 48) . "\n";
$corpo .= "Consenso privacy: sì · Inviato il " . date('d/m/Y H:i') . "\n";
$corpo .= "Rispondi direttamente a questa email per contattare il paziente.\n";

$headers  = 'From: =?UTF-8?B?' . base64_encode($NOME_SITO . ' – Sito web') . "?= <{$MITTENTE}>\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "Content-Transfer-Encoding: 8bit\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

$inviata = @mail(
    $dest['email'],
    '=?UTF-8?B?' . base64_encode($oggetto) . '?=',
    $corpo,
    $headers,
    '-f' . $MITTENTE
);

if ($inviata) {
    rispondi(true, 'Richiesta inviata.');
}
rispondi(false, 'Invio non riuscito.');
