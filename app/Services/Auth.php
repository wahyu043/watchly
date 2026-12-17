<?php

declare(strict_types=1);

class Auth
{
    private const MAX_FAILS = 5;
    private const LOCK_SECONDS = 900; // 15 menit

    public static function start(): void
    {
        ini_set('session.use_strict_mode', '1');
        session_set_cookie_params([
            'httponly' => true,
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function attempt(PDO $pdo, string $username, string $password): bool
    {
        if (self::isLocked()) {
            return false;
        }

        $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            self::recordFail();
            sleep(1);
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        self::clearFails();

        return true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function verifyCsrf(mixed $token): bool
    {
        return is_string($token) && hash_equals(self::csrfToken(), $token);
    }

    public static function isLocked(): bool
    {
        return self::readFails()[0] >= self::MAX_FAILS;
    }

    private static function failFile(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
        return __DIR__ . '/../../storage/login_' . hash('sha256', $ip) . '.json';
    }

    private static function readFails(): array
    {
        $file = self::failFile();
        $data = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;

        if (!$data || time() - $data[1] >= self::LOCK_SECONDS) {
            return [0, time()];
        }

        return $data;
    }

    private static function recordFail(): void
    {
        [$count, $since] = self::readFails();
        file_put_contents(self::failFile(), json_encode([$count + 1, $since]), LOCK_EX);
    }

    private static function clearFails(): void
    {
        if (is_file(self::failFile())) {
            unlink(self::failFile());
        }
    }
}
