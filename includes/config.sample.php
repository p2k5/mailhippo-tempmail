<?php
/**
 * TempMail — Configuration
 * Copy config.sample.php to config.php and fill in your environment.
 */

// ── Database ─────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'temposerv');
define('DB_USER', 'temposerv');
define('DB_PASS', 'CHANGE_ME_DB_PASSWORD');
define('DB_CHARSET', 'utf8mb4');

// ── Domain / App ─────────────────────────────────────────
define('APP_DOMAIN', 'yourdomain.com');       // your main domain
define('MAIL_DOMAIN', 'yourdomain.com');        // domain used for the temp addresses
define('APP_URL', 'https://yourdomain.com');
define('APP_NAME', 'TempoMail');

// ── Limits (free tier) ───────────────────────────────────
define('MAX_UPLOAD_MB', 2);               // max attachment size
define('MAX_UPLOAD_BYTES', MAX_UPLOAD_MB * 1048576);
define('INBOX_LIMIT_FREE', 50);           // stored received mails per account
define('SEND_LIMIT_FREE', 10);            // outgoing mails per 6h cycle
define('ATTACH_LIMIT_FREE', 1);           // attachments per mail (free)
define('PREMIUM_PRICE', 10);              // USD

// Premium (admin/premium) gets: unlimited inbox, 100 sends/cycle, 5 attachments
define('INBOX_LIMIT_PREMIUM', 500);
define('SEND_LIMIT_PREMIUM', 100);
define('ATTACH_LIMIT_PREMIUM', 5);

// ── Lifecycles ───────────────────────────────────────────
define('TTL_DAYS', 10);                   // account inactivity before deletion
define('RESET_HOURS', 6);                 // database reset cycle

// ── Admin ────────────────────────────────────────────────
// Account created/seeded by setup. Password must be changed after first login
// (installer refuses to run when the seed password is still active).
define('ADMIN_EMAIL', 'admin@mailhippo.ru');
define('ADMIN_SEED_PASSWORD', 'CHANGE_ME_ON_FIRST_LOGIN');
define('SUPPORT_TELEGRAM', '');
define('SUPPORT_PHONE', '');

// ── Sessions ─────────────────────────────────────────────
define('SESSION_NAME', 'TMSESS');
define('SESSION_LIFETIME', 0);            // until browser closes

// ── Security ─────────────────────────────────────────────
define('PEPPER', 'CHANGE_ME_PEPPER');          // extra static secret — CHANGE THIS
define('BCRYPT_COST', 11);

// ── Cron bookkeeping (written by cron jobs) ──────────────
define('STATE_DIR', __DIR__ . '/../state');

// ── Local mail storage ───────────────────────────────────
define('STORAGE_DIR', __DIR__ . '/../storage');

// ── Catch-all mailbox (IMAP polling for incoming mail) ───
// The domain's Default Address must forward to this mailbox.
define('CATCHALL_USER', 'tempmail@mailhippo.ru');
define('CATCHALL_PASS', 'change-me-mailbox-password');

// ── Redis (Phase 2: caching, queues, sessions) ───────────
define('REDIS_HOST', '127.0.0.1');
define('REDIS_PORT', 6379);
define('REDIS_PASSWORD', '');           // empty = no auth
define('REDIS_DB', 0);                  // database number
define('APP_KEY_PREFIX', 'tempmail');   // key namespace
define('USE_REDIS_SESSIONS', false);    // set true after Redis confirmed working
define('USE_REDIS_QUEUES', false);      // set true to enable async mail queue
