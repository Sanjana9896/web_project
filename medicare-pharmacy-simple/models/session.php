<?php
declare(strict_types=1);

 
final class UserSession
{
    public static function start(): void
    {
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        session_name('MEDICARE_SESSION');
        session_start([
            'use_strict_mode' => true,
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => self::secure(),
            'cookie_lifetime' => 0,
        ]);
        if (isset($_SESSION['last_activity']) && time() - (int) $_SESSION['last_activity'] > 28800) {
            self::clear();
        }
        $_SESSION['last_activity'] = time();
        $_SESSION['token'] ??= bin2hex(random_bytes(32));
    }

    public static function secure(): bool
    {
        return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    }

     
    public static function signIn(array $account): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $account['id'];
        $_SESSION['password_version'] = hash('sha256', $account['password_hash']);
        $_SESSION['last_activity'] = time();
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }

    public static function valid(array|false $account): bool
    {
        return $account !== false && hash_equals(
            hash('sha256', $account['password_hash']),
            (string) ($_SESSION['password_version'] ?? '')
        );
    }

     
    public static function clear(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function flash(string $message): void
    {
        $_SESSION['message'] = $message;
    }
}
