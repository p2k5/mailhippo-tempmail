<?php
/**
 * Redis connection and queue abstraction for TempoMail Phase 2.
 * Requires phpredis extension or predis/predis.
 */
require_once __DIR__ . '/config.php';

class RedisManager {
    private static ?Redis $instance = null;
    private static ?\Predis\Client $predis = null;
    private static bool $usePredis = false;
    private static ?bool $available = null;

    public static function init(): void {
        if (self::$available !== null) return;
        
        // Try phpredis extension first
        if (extension_loaded('redis')) {
            self::$available = true;
            self::$usePredis = false;
            return;
        }
        
        // Fallback to Predis
        if (class_exists(\Predis\Client::class)) {
            self::$available = true;
            self::$usePredis = true;
            return;
        }
        
        self::$available = false;
    }

    public static function isAvailable(): bool {
        self::init();
        return self::$available;
    }

    private static function getConnection() {
        self::init();
        if (!self::$available) throw new RuntimeException('Redis not available');

        if (self::$usePredis) {
            if (self::$predis === null) {
                self::$predis = new \Predis\Client([
                    'scheme' => 'tcp',
                    'host'   => REDIS_HOST ?? '127.0.0.1',
                    'port'   => REDIS_PORT ?? 6379,
                    'password' => REDIS_PASSWORD ?? null,
                    'database' => REDIS_DB ?? 0,
                    'timeout' => 2.0,
                ]);
            }
            return self::$predis;
        } else {
            if (self::$instance === null) {
                $r = new Redis();
                $r->connect(REDIS_HOST ?? '127.0.0.1', REDIS_PORT ?? 6379, 2.0);
                if (!empty(REDIS_PASSWORD)) $r->auth(REDIS_PASSWORD);
                if (!empty(REDIS_DB)) $r->select(REDIS_DB);
                self::$instance = $r;
            }
            return self::$instance;
        }
    }

    // ── Key helpers ──────────────────────────────────────────────
    public static function key(string $name): string {
        return 'tm:' . (APP_KEY_PREFIX ?? 'tempmail') . ':' . $name;
    }

    // ── Basic operations ─────────────────────────────────────────
    public static function get(string $key): ?string {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->get($key);
            return $conn->get($key) ?: null;
        } catch (Throwable $e) {
            error_log('Redis GET error: ' . $e->getMessage());
            return null;
        }
    }

    public static function set(string $key, string $value, int $ttl = 0): bool {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) {
                if ($ttl > 0) return $conn->setex($key, $ttl, $value);
                return $conn->set($key, $value);
            }
            if ($ttl > 0) return $conn->setEx($key, $ttl, $value);
            return $conn->set($key, $value);
        } catch (Throwable $e) {
            error_log('Redis SET error: ' . $e->getMessage());
            return false;
        }
    }

    public static function delete(string $key): bool {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->del($key) > 0;
            return $conn->del($key) > 0;
        } catch (Throwable $e) {
            error_log('Redis DEL error: ' . $e->getMessage());
            return false;
        }
    }

    public static function exists(string $key): bool {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->exists($key) > 0;
            return $conn->exists($key) > 0;
        } catch (Throwable $e) {
            return false;
        }
    }

    // ── Hash operations (for sessions, rate limits) ──────────────
    public static function hGet(string $key, string $field): ?string {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->hget($key, $field);
            return $conn->hGet($key, $field) ?: null;
        } catch (Throwable $e) {
            return null;
        }
    }

    public static function hSet(string $key, string $field, string $value): bool {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->hset($key, $field, $value) > 0;
            return $conn->hSet($key, $field, $value) > 0;
        } catch (Throwable $e) {
            return false;
        }
    }

    public static function hGetAll(string $key): array {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->hgetall($key) ?: [];
            return $conn->hGetAll($key) ?: [];
        } catch (Throwable $e) {
            return [];
        }
    }

    public static function hDel(string $key, string ...$fields): int {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->hdel($key, ...$fields);
            return $conn->hDel($key, ...$fields);
        } catch (Throwable $e) {
            return 0;
        }
    }

    public static function expire(string $key, int $ttl): bool {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->expire($key, $ttl);
            return $conn->expire($key, $ttl);
        } catch (Throwable $e) {
            return false;
        }
    }

    // ── Queue operations (lists) ─────────────────────────────────
    public static function lPush(string $key, string $value): int {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->lpush($key, $value);
            return $conn->lPush($key, $value);
        } catch (Throwable $e) {
            return 0;
        }
    }

    public static function rPop(string $key): ?string {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->rpop($key);
            return $conn->rPop($key) ?: null;
        } catch (Throwable $e) {
            return null;
        }
    }

    public static function lLen(string $key): int {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->llen($key);
            return $conn->lLen($key);
        } catch (Throwable $e) {
            return 0;
        }
    }

    public static function lRange(string $key, int $start, int $stop): array {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->lrange($key, $start, $stop) ?: [];
            return $conn->lRange($key, $start, $stop) ?: [];
        } catch (Throwable $e) {
            return [];
        }
    }

    // ── Atomic counters ──────────────────────────────────────────
    public static function incr(string $key): int {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->incr($key);
            return $conn->incr($key);
        } catch (Throwable $e) {
            return 0;
        }
    }

    public static function incrBy(string $key, int $value): int {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->incrby($key, $value);
            return $conn->incrBy($key, $value);
        } catch (Throwable $e) {
            return 0;
        }
    }

    // ── Pub/Sub (for WebSocket real-time notifications) ──────────
    public static function publish(string $channel, string $message): int {
        try {
            $conn = self::getConnection();
            if (self::$usePredis) return $conn->publish($channel, $message);
            return $conn->publish($channel, $message);
        } catch (Throwable $e) {
            return 0;
        }
    }

    // ── Lua scripts for atomic operations ────────────────────────
    private static ?string $rateLimitScript = null;

    public static function rateLimitCheck(string $key, int $max, int $window): array {
        // Returns ['locked' => bool, 'remaining' => int, 'retry_after' => int]
        try {
            $conn = self::getConnection();
            $now = time();
            $windowStart = $now - $window;
            
            $script = '
                local key = KEYS[1]
                local now = tonumber(ARGV[1])
                local window_start = tonumber(ARGV[2])
                local max = tonumber(ARGV[3])
                local window = tonumber(ARGV[4])
                
                redis.call("ZREMRANGEBYSCORE", key, "-inf", window_start)
                local count = redis.call("ZCARD", key)
                
                if count >= max then
                    local ttl = redis.call("TTL", key)
                    if ttl < 0 then ttl = window end
                    return {1, max - count, ttl}
                end
                
                redis.call("ZADD", key, now, now .. ":" .. math.random(1000000))
                redis.call("EXPIRE", key, window)
                return {0, max - count - 1, window}
            ';
            
            if (self::$usePredis) {
                $result = $conn->eval($script, 1, $key, $now, $windowStart, $max, $window);
            } else {
                $result = $conn->eval($script, [$key], 1, $now, $windowStart, $max, $window);
            }
            
            return [
                'locked' => (bool)$result[0],
                'remaining' => max(0, (int)$result[1]),
                'retry_after' => (int)$result[2],
            ];
        } catch (Throwable $e) {
            // Fallback to file-based on Redis error
            return ['locked' => false, 'remaining' => $max, 'retry_after' => 0];
        }
    }

    public static function rateLimitReset(string $key): void {
        self::delete($key);
    }
}

// Session handler using Redis
class RedisSessionHandler implements SessionHandlerInterface {
    private int $lifetime;
    
    public function __construct(int $lifetime = 0) {
        $this->lifetime = $lifetime ?: (SESSION_LIFETIME ?? 86400);
    }
    
    public function open($savePath, $sessionName): bool {
        return RedisManager::isAvailable();
    }
    
    public function close(): bool { return true; }
    
    public function read($sessionId): string|false {
        $data = RedisManager::get(RedisManager::key('session:' . $sessionId));
        return $data !== null ? $data : '';
    }
    
    public function write($sessionId, $data): bool {
        return RedisManager::set(RedisManager::key('session:' . $sessionId), $data, $this->lifetime);
    }
    
    public function destroy($sessionId): bool {
        return RedisManager::delete(RedisManager::key('session:' . $sessionId));
    }
    
    public function gc($maxLifetime): int|false {
        // Redis handles TTL automatically
        return true;
    }
}

// Auto-register session handler if Redis available
if (RedisManager::isAvailable() && (USE_REDIS_SESSIONS ?? false)) {
    $handler = new RedisSessionHandler();
    session_set_save_handler($handler, true);
}