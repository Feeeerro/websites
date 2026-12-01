<?php
/**
 * Invio email: 'log' (demo), 'mail' (PHP mail()) oppure 'smtp' (consigliato su Hostinger).
 */
declare(strict_types=1);

function send_mail(string $to, string $subject, string $html, ?string $replyTo = null): bool
{
    $transport = cfg('mail.transport', 'log');
    $from = (string) cfg('mail.from');
    $fromName = (string) cfg('mail.from_name');
    // Versione solo testo dell'email (per i client che non mostrano l'HTML)
    $t = preg_replace('#<head.*?</head>#is', '', $html) ?? '';
    $t = preg_replace('#</td>\s*<td[^>]*>#i', ': ', $t) ?? '';
    $t = preg_replace('/<br\s*\/?>|<\/p>|<\/tr>|<\/h\d>|<\/td>/i', "\n", $t) ?? '';
    $t = html_entity_decode(strip_tags($t), ENT_QUOTES, 'UTF-8');
    $t = implode("\n", array_map('trim', explode("\n", $t)));
    $text = trim(preg_replace("/\n{3,}/", "\n\n", $t) ?? '');

    if ($transport === 'log' || cfg('demo')) {
        $entry = str_repeat('=', 70) . "\n" . date('Y-m-d H:i:s') . "\nA: $to\nOggetto: $subject\n" .
            ($replyTo ? "Rispondi a: $replyTo\n" : '') . "\n" . preg_replace("/\n{3,}/", "\n\n", $text) . "\n";
        file_put_contents(DATA . '/mail.log', $entry, FILE_APPEND | LOCK_EX);
        return true;
    }

    $boundary = 'b' . bin2hex(random_bytes(12));
    $encSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $encFrom = '=?UTF-8?B?' . base64_encode($fromName) . "?= <$from>";
    $headers = [
        'MIME-Version: 1.0',
        "From: $encFrom",
        'Date: ' . date('r'),
        'Message-ID: <' . bin2hex(random_bytes(10)) . '@' . (substr(strrchr($from, '@') ?: '@localhost', 1)) . '>',
        "Content-Type: multipart/alternative; boundary=\"$boundary\"",
    ];
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = "Reply-To: $replyTo";
    }
    $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" .
        chunk_split(base64_encode($text)) .
        "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" .
        chunk_split(base64_encode($html)) .
        "--$boundary--\r\n";

    try {
        if ($transport === 'smtp') {
            return smtp_send($to, $encSubject, $headers, $body);
        }
        return mail($to, $encSubject, $body, implode("\r\n", $headers), '-f' . $from);
    } catch (Throwable $e) {
        error_log('Errore invio email: ' . $e->getMessage());
        return false;
    }
}

/** Client SMTP minimale (SSL porta 465 oppure STARTTLS porta 587) con AUTH LOGIN */
function smtp_send(string $to, string $encSubject, array $headers, string $body): bool
{
    $c = cfg('mail.smtp');
    $port = (int) $c['port'];
    $host = ($port === 465 ? 'ssl://' : 'tcp://') . $c['host'] . ':' . $port;
    $fp = stream_socket_client($host, $errno, $errstr, 15);
    if (!$fp) { throw new RuntimeException("SMTP: $errstr ($errno)"); }
    stream_set_timeout($fp, 15);

    $read = function () use ($fp): string {
        $data = '';
        while (($line = fgets($fp, 515)) !== false) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') { break; }
        }
        return $data;
    };
    $cmd = function (string $command, array $okCodes) use ($fp, $read): string {
        if ($command !== '') { fwrite($fp, $command . "\r\n"); }
        $resp = $read();
        if (!in_array((int) substr($resp, 0, 3), $okCodes, true)) {
            throw new RuntimeException('SMTP errore: ' . trim($resp));
        }
        return $resp;
    };

    $hostname = parse_url((string) cfg('base_url'), PHP_URL_HOST) ?: 'localhost';
    $cmd('', [220]);
    $cmd("EHLO $hostname", [250]);
    if ($port === 587) {
        $cmd('STARTTLS', [220]);
        stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        $cmd("EHLO $hostname", [250]);
    }
    $cmd('AUTH LOGIN', [334]);
    $cmd(base64_encode((string) $c['user']), [334]);
    $cmd(base64_encode((string) $c['pass']), [235]);
    $cmd('MAIL FROM:<' . cfg('mail.from') . '>', [250]);
    $cmd("RCPT TO:<$to>", [250, 251]);
    $cmd('DATA', [354]);
    $msg = implode("\r\n", array_merge(["To: <$to>", "Subject: $encSubject"], $headers)) . "\r\n\r\n" . $body;
    $msg = preg_replace('/^\./m', '..', $msg); // dot-stuffing
    fwrite($fp, $msg . "\r\n.\r\n");
    $cmd('', [250]);
    $cmd('QUIT', [221]);
    fclose($fp);
    return true;
}

/** Layout HTML delle email, con i colori del locale */
function mail_layout(string $title, string $content): string
{
    $name = e(cfg('site.name'));
    $addr = e(full_address());
    $phone = e(cfg('site.phone'));
    $site = e(cfg('base_url'));
    return <<<HTML
<!doctype html>
<html lang="it"><head><meta charset="utf-8"><title>{$title}</title></head>
<body style="margin:0;background:#FFF4DC;font-family:Arial,Helvetica,sans-serif;color:#17140F">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FFF4DC;padding:24px 12px">
    <tr><td align="center">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:2px solid #17140F;border-radius:16px;overflow:hidden">
        <tr><td style="background:#17140F;padding:22px 28px;color:#FFC20E;font-weight:900;font-size:22px;letter-spacing:.5px;text-transform:uppercase">{$name}</td></tr>
        <tr><td style="padding:28px">
          <h1 style="margin:0 0 16px;font-size:22px;line-height:1.25">{$title}</h1>
          {$content}
        </td></tr>
        <tr><td style="background:#FFC20E;padding:16px 28px;font-size:13px;line-height:1.5;color:#17140F">
          {$addr} · Tel. {$phone}<br><a href="{$site}" style="color:#17140F">{$site}</a>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body></html>
HTML;
}

/** Tabella riepilogo campi per le email */
function mail_table(array $rows): string
{
    $html = '<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:15px">';
    foreach ($rows as $label => $value) {
        $html .= '<tr><td style="padding:8px 0;border-bottom:1px solid #eee;color:#6b6257;width:38%">' . e($label) .
            '</td><td style="padding:8px 0;border-bottom:1px solid #eee;font-weight:bold">' . nl2br(e($value)) . '</td></tr>';
    }
    return $html . '</table>';
}
