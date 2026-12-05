<?php
/**
 * Health check script for TempoMail deployment verification.
 * Run: php /root/tempmail/healthcheck.php
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

$results = [];
$ok = 0; $fail = 0;
function check(string $name, bool $cond, string $detail = ''): void {
    global $results, $ok, $fail;
    if ($cond) { $ok++; $results[] = "  [OK]   $name" . ($detail ? " — $detail" : ""); }
    else       { $fail++; $results[] = "  [FAIL] $name" . ($detail ? " — $detail" : ""); }
}

echo "TempoMail Health Check\n";
echo str_repeat('=', 60) . '\n';

// 1. Config
$configExists = file_exists(__DIR__ . '/includes/config.php');
check('config.php exists', $configExists);
if ($configExists) {
    require_once __DIR__ . '/includes/config.php';
}

// 2. PHP version
check('PHP >= 8.2', PHP_VERSION_ID >= 80200, PHP_VERSION);

// 3. Extensions
foreach (['pdo_mysql','mbstring','gd','zip','openssl','redis'] as $ext) {
    check("ext: $ext", extension_loaded($ext));
}

// 4. DB connection
if (defined('DB_HOST')) {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        check('MySQL connection', true, DB_HOST . '/' . DB_NAME);
        // Check tables
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        check('DB tables exist', count($tables) > 0, count($tables) . ' tables');
        $required = ['accounts','messages','attachments','settings'];
        $missing = array_diff($required, $tables);
        check('Required tables present', empty($missing), empty($missing) ? 'all present' : 'missing: ' . implode(',', $missing));
    } catch (Throwable $e) {
        check('MySQL connection', false, $e->getMessage());
    }
}

// 5. Redis
if (defined('REDIS_HOST')) {
    try {
        $r = new Redis();
        $r->connect(REDIS_HOST, REDIS_PORT, 2.0);
        $pong = $r->ping();
        check('Redis connection', $pong === true || $pong === '+PONG', 'PONG');
        $r->set('tm:healthcheck', 'ok', 10);
        $val = $r->get('tm:healthcheck');
        check('Redis read/write', $val === 'ok');
        $r->del('tm:healthcheck');
    } catch (Throwable $e) {
        check('Redis connection', false, $e->getMessage());
    }
}

// 6. Dirs writable
foreach (['state','storage','storage/att'] as $dir) {
    $p = __DIR__ . '/' . $dir;
    check("dir writable: $dir", is_dir($p) && is_writable($p));
}

// 7. Storage .htaccess protection
check('storage/att/.htaccess exists', file_exists(__DIR__ . '/storage/att/.htaccess'));

// 8. WebSocket port
$sock = @fsockopen('127.0.0.1', 8080, $errno, $errstr, 1);
check('WebSocket :8080 listening', $sock !== false, $sock ? 'open' : ($errstr ?? 'closed'));
if ($sock) fclose($sock);

// 9. Cron file
check('/etc/cron.d/tempmail exists', file_exists('/etc/cron.d/tempmail'));

// 10. File permissions
$htaccess = __DIR__ . '/.htaccess';
check('.htaccess present', file_exists($htaccess));

// 11. Admin account
if (isset($pdo)) {
    try {
        $admin = $pdo->query("SELECT email FROM accounts WHERE role='admin' LIMIT 1")->fetch();
        check('Admin account exists', $admin !== false, $admin ? $admin['email'] : 'none');
    } catch (Throwable $e) {
        check('Admin account exists', false, $e->getMessage());
    }
}

echo implode("\n", $results) . "\n";
echo str_repeat('=', 60) . "\n";
echo "RESULT: $ok OK, $fail FAIL\n";
exit($fail > 0 ? 1 : 0);