<?php
/**
 * Export all user messages as MBOX file (RFC 4155).
 * GET /api/export_mbox.php?account_id=123
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

function json_out($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_error(string $msg, int $code = 400): void {
    json_out(['ok' => false, 'error' => $msg], $code);
}

session_boot();
$user = current_user();
if (!$user) json_error('unauthorized', 401);

$account_id = (int)($_GET['account_id'] ?? $user['id']);

// Admin can export any account, users only their own
if ($account_id !== $user['id'] && $user['role'] !== 'admin') {
    json_error('forbidden', 403);
}

$stmt = db()->prepare("SELECT * FROM messages WHERE account_id = ? AND folder = 'inbox' ORDER BY created_at ASC");
$stmt->execute([$account_id]);
$messages = $stmt->fetchAll();

if (!$messages) json_error('no messages to export', 404);

// Build MBOX
$mbox = '';
foreach ($messages as $m) {
    $atts = db()->prepare("SELECT * FROM attachments WHERE message_id = ?");
    $atts->execute([$m['id']]);
    $atts = $atts->fetchAll();
    
    // MBOX From_ line
    $from_line = 'From ' . $m['from_addr'] . ' ' . date('D M d H:i:s Y', strtotime($m['created_at'])) . "\n";
    
    $headers = [
        'From: ' . $m['from_addr'],
        'To: ' . $m['to_addr'],
        'Subject: ' . mb_encode_mimeheader($m['subject'] ?: '(no subject)', 'UTF-8', 'B', "\r\n"),
        'Date: ' . date('r', strtotime($m['created_at'])),
        'Message-ID: ' . ($m['dedupe_key'] ? '<' . $m['dedupe_key'] . '@tempmail>' : '<msg-' . $m['id'] . '@tempmail>'),
        'MIME-Version: 1.0',
        'X-Mailer: TempoMail export',
    ];
    
    $body = (string)($m['body_text'] ?? '');
    
    if (!$atts) {
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        $headers[] = 'Content-Transfer-Encoding: base64';
        $eml = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($body));
    } else {
        $boundary = '=_tm' . bin2hex(random_bytes(10));
        $headers[] = "Content-Type: multipart/mixed; boundary=\"$boundary\"";
        $parts = [];
        $parts[] = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                 . chunk_split(base64_encode($body));
        foreach ($atts as $a) {
            $data = @file_get_contents(STORAGE_DIR . '/' . $a['file_path']);
            if ($data === false) continue;
            $fname = mb_encode_mimeheader($a['filename'], 'UTF-8', 'B');
            $parts[] = "--$boundary\r\nContent-Type: {$a['mime']}; name=\"$fname\"\r\n"
                     . "Content-Transfer-Encoding: base64\r\n"
                     . "Content-Disposition: attachment; filename=\"$fname\"\r\n\r\n"
                     . chunk_split(base64_encode($data));
        }
        $parts[] = "--$boundary--";
        $eml = implode("\r\n", $headers) . "\r\n\r\n" . implode("\r\n", $parts);
    }
    
    $mbox .= $from_line . $eml . "\n\n";
}

$fname = 'tempo-mail-' . $account_id . '-' . date('Y-m-d') . '.mbox';
header('Content-Type: application/mbox; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $fname . '"');
header('Content-Length: ' . strlen($mbox));
echo $mbox;