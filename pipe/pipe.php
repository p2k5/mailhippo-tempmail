#!/usr/local/bin/php -q
<?php
/** Email pipe — wired to "Default Address" (catch-all) of mailhippo.ru in cPanel.
 * Reads the raw message on STDIN, parses it with the shared parser, and
 * delivers to the local account whose username matches the recipient local part.
 */
if (PHP_SAPI !== 'cli') exit(1);

$home = __DIR__ . '/..';
require_once $home . '/includes/config.php';
require_once $home . '/includes/db.php';
require_once $home . '/includes/mail_parser.php';

$raw = stream_get_contents(STDIN);
if ($raw === false || $raw === '') exit(0);

// Find recipient from envelope headers (same priority as imap_poll.php)
$toEmail = null;
foreach (['Delivered-To', 'X-Original-To', 'X-Envelope-To', 'Envelope-To'] as $hk) {
    if (preg_match('/^' . $hk . ':\s*(\S+)/mi', $raw, $m)) {
        $cand = strtolower(trim($m[1]));
        if ($cand && $cand !== strtolower(CATCHALL_USER)) { $toEmail = $cand; break; }
    }
}
if (!$toEmail && preg_match('/^To:\s*((?:[^\r\n]|\r?\n\s)+)/mi', $raw, $m)) {
    $line = preg_replace('/\s+/', ' ', $m[1]);
    if (preg_match('/[\w.+-]+@[\w.-]+/u', $line, $mm)) $toEmail = strtolower($mm[0]);
}
if (!$toEmail || !str_ends_with($toEmail, '@' . MAIL_DOMAIN)) exit(0);

// Parse and deliver using the shared engine
$parsed = mp_parse_mail($raw);
$r = mp_deliver($parsed, $toEmail, $raw);

// mp_deliver returns: 'ok' | 'unknown' | 'daemon' | 'error:<msg>'
// All non-'ok' results are silently dropped (unknown recipient, daemon mail)
exit(0);