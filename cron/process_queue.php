#!/usr/local/bin/php -q
<?php
/**
 * Phase 2: Redis Mail Queue Worker.
 * Polls the Redis list queue:tm:tempmail:queue:mail and processes jobs.
 * Run via cron every minute:
 *   * * * * * php /path/to/cron/process_queue.php
 *
 * Job format (JSON):
 * {
 *   "mail": {"from": "...", "to": "...", "subject": "...", "body": "..."},
 *   "attachments": [],
 *   "queued_at": 1234567890,
 *   "retries": 0
 * }
 *
 * On failure retries < 3 then discards.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/redis.php';

$result = process_mail_queue();

// Append to queue processing log
$logFile = STATE_DIR . '/queue_worker.log';
$logLine = date('c') . ' processed=' . (int)$result . ' queue_len=' . mail_queue_len() . "\n";
file_put_contents($logFile, $logLine, FILE_APPEND);

exit(0);
