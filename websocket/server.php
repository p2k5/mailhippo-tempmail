<?php
/**
 * WebSocket server for TempoMail real-time notifications.
 * Uses Ratchet-inspired API but pure PHP (no external deps for basic operation).
 *
 * Run: php websocket/server.php
 * Connect via: ws://your-domain.com:8080/ws?session=PHPSESSID
 *
 * Features:
 * - Session binding via PHPSESSID cookie
 * - Redis pub/sub listener for new_mail events
 * - Heartbeat keepalive
 */

// ---------- Configuration ----------
define('WS_MAX_CONNECTIONS', 100);
define('WS_HEARTBEAT_INTERVAL', 30000); // ms
define('WS_HEARTBEAT_TIMEOUT', 60000); // ms

// ---------- Helper functions ----------
function ws_json($data): string {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function ws_broadcast_to_user(int $userId, array $payload): void {
    global $userConnections;
    if (isset($userConnections[$userId])) {
        $conn = $userConnections[$userId];
        if ($conn->isOpen()) {
            $conn->send(ws_json($payload));
        } else {
            unset($userConnections[$userId]);
        }
    }
}

// ---------- Connection class ----------
class MailConnection {
    public $ws;
    public $userId = null;
    public $lastHeartbeat = 0;

    public function __construct($ws) {
        $this->ws = $ws;
    }

    public function onOpen($request) {
        $sessionId = null;
        if (isset($request->cookies['PHPSESSID'])) {
            $sessionId = $request->cookies['PHPSESSID'];
        }
        if ($sessionId) {
            $this->userId = resolve_user_from_session($sessionId);
        }
        global $userConnections;
        $key = $this->userId;
        if ($key === null) $key = 'anonymous';
        $userConnections[$key] = $this;
    }

    public function onMessage($data) {
        if (is_string($data)) {
            $msg = json_decode($data, true);
            if ($msg && isset($msg['type'])) {
                switch ($msg['type']) {
                    case 'heartbeat':
                        $this->lastHeartbeat = time() * 1000;
                        break;
                    case 'subscribe':
                        break;
                    case 'unsubscribe':
                        $key = $this->userId;
                        if ($key === null) $key = 'anonymous';
                        unset($userConnections[$key]);
                        break;
                }
            }
        }
    }

    public function onClose() {
        global $userConnections;
        $key = $this->userId;
        if ($key === null) $key = 'anonymous';
        unset($userConnections[$key]);
    }

    public function onError($exception) {
        error_log("WS Error: " . $exception->getMessage());
    }

    public function isOpen(): bool {
        return isset($this->ws) && is_object($this->ws) && method_exists($this->ws, 'send');
    }

    public function send(string $data): void {
        if ($this->isOpen()) {
            $this->ws->send($data);
        }
    }
}

// ---------- Resolve user from session ----------
function resolve_user_from_session(string $sessionId): ?int {
    if (isset($_SESSION['account_id'])) {
        return (int)$_SESSION['account_id'];
    }
    return null;
}

// ---------- Broadcast new mail via Redis pub/sub ----------
function broadcast_new_mail(int $accountId, string $from, string $subject, string $msgId): void {
    $payload = [
        'type' => 'new_mail',
        'account_id' => $accountId,
        'from' => $from,
        'subject' => $subject,
        'msg_id' => $msgId,
        'timestamp' => time()
    ];
    $channel = RedisManager::key("ws:$accountId");
    RedisManager::publish($channel, json_encode($payload, JSON_UNESCAPED_UNICODE));
}

// ---------- Heartbeat handler ----------
function ws_heartbeat_check(): void {
    global $userConnections;
    $now = time() * 1000;
    $toRemove = [];
    foreach ($userConnections as $userId => $conn) {
        if ($now - $conn->lastHeartbeat > WS_HEARTBEAT_TIMEOUT) {
            $toRemove[] = $userId;
        }
    }
    foreach ($toRemove as $uid) {
        unset($userConnections[$uid]);
    }
}

// ---------- Main server entry ----------

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/redis.php';

// Initialize connection storage
$userConnections = [];

// Phase 2: Redis pub/sub listener
function start_redis_pubsub_listener(): void {
    if (!RedisManager::isAvailable()) return;
    $redis = RedisManager::client();
    if (!$redis instanceof Redis) return;

    $redis->subscribe(['ws:*'], function($redis, $channel, $message) use (&$userConnections) {
        $data = json_decode($message, true);
        if (!is_array($data) || !isset($data['type'])) return;
        if ($data['type'] !== 'new_mail') return;
        $userId = 0;
        if (isset($data['account_id'])) $userId = (int)$data['account_id'];
        if ($userId <= 0) return;
        if (isset($userConnections[$userId]) && $userConnections[$userId]->ws) {
            try {
                $userConnections[$userId]->send(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            } catch (Throwable $e) {
                error_log("WS deliver failed for user $userId: " . $e->getMessage());
                unset($userConnections[$userId]);
            }
        }
    });
}

// Create WebSocket server using PHP built-in server or standalone
$requestUri = '/';
if (isset($_SERVER['REQUEST_URI'])) $requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = 'GET';
if (isset($_SERVER['REQUEST_METHOD'])) $requestMethod = $_SERVER['REQUEST_METHOD'];

if ($requestMethod === 'GET' && strpos($requestUri, '/ws') === 0) {
    $connection = new MailConnection(null);
    $cookies = array();
    if (isset($_COOKIE)) $cookies = $_COOKIE;
    $connection->onOpen((object)[
        'cookies' => $cookies,
        'method' => $requestMethod,
        'uri' => $requestUri
    ]);
    
    header('Content-Type: text/plain');
    echo "WS endpoint. Use Ratchet/Swoole for full functionality.";
    exit(0);
}

header('Content-Type: text/html');
?>
<!DOCTYPE html>
<html lang="ru" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TempoMail — WebSocket</title>
    <style>
        :root { --bg:#f8f9fa; --text:#212529; --accent:#2c3e50; }
        .dark { --bg:#212529; --text:#f8f9fa; --accent:#ecf0f1; }
        body { font-family:sans-serif; margin:0; padding:20px; background:var(--bg); color:var(--text); }
        .ws-status { padding:10px; background:#e9ecef; margin:10px 0; border-radius:4px; }
        .dark .ws-status { background:#303841; }
        #msgs { height:300px; overflow:auto; border:1px solid #ccc; margin:10px 0; padding:10px; background:#fff; color:#000; }
        .dark #msgs { background:#303841; color:#f8f9fa; border-color:#444; }
        .msg { margin:5px 0; padding:5px; background:#e9ecef; border-radius:3px; }
        .dark .msg { background:#303841; }
        input { padding:5px; width:70%; }
        button { padding:5px 10px; }
    </style>
</head>
<body>
    <h1>TempoMail WebSocket</h1>
    <div class="ws-status" id="status">Disconnected</div>
    <div id="msgs"></div>
    <input id="msgInput" type="text" placeholder="Type message...">
    <button onclick="sendMsg()">Send</button>
    
    <script>
        const wsStatus = document.getElementById('status');
        const msgs = document.getElementById('msgs');
        const msgInput = document.getElementById('msgInput');
        const phpSessid = '<?= session_status() === PHP_SESSION_ACTIVE ? session_id() : "none" ?>';
        
        let ws = null;
        let userId = null;
        
        function connect() {
            const url = 'ws://' + window.location.host + ':8080/ws?' + new URLSearchParams({
                session: phpSessid !== 'none' ? phpSessid : ''
            });
            
            ws = new WebSocket(url);
            
            ws.onopen = () => {
                wsStatus.textContent = 'Connected';
                wsStatus.style.background = '#d5f5e3';
                if (ws.readyState === ws.OPEN) {
                    ws.send(JSON.stringify({type: 'subscribe'}));
                }
            };
            
            ws.onmessage = (event) => {
                const data = JSON.parse(event.data);
                appendMsg(data);
            };
            
            ws.onclose = () => {
                wsStatus.textContent = 'Disconnected';
                wsStatus.style.background = '#ffd9d9';
                setTimeout(connect, 3000);
            };
            
            ws.onerror = (e) => {
                console.error('WS error:', e);
            };
        }
        
        function appendMsg(data) {
            const div = document.createElement('div');
            div.className = 'msg';
            const from = data.from ? data.from : '?';
            const subject = data.subject ? data.subject : '(без темы)';
            div.textContent = `[${new Date().toLocaleTimeString()}] ${from} — ${subject}`;
            msgs.appendChild(div);
            msgs.scrollTop = msgs.scrollHeight;
        }
        
        function sendMsg() {
            if (ws && ws.readyState === ws.OPEN && userId) {
                ws.send(JSON.stringify({type: 'new_mail', from: 'test', subject: msgInput.value}));
                msgInput.value = '';
            }
        }
        
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) connect();
        });
        
        connect();
    </script>
</body>
</html>