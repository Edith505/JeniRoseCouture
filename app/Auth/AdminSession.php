<?php

declare(strict_types=1);

namespace App\Auth;

use App\Http\WebSecurity;
use RuntimeException;

final class AdminSession
{
    private const IDLE_SECONDS = 1800;
    private const LIFETIME_SECONDS = 28800;

    public static function start(): void
    {
        WebSecurity::startSession('jeni_admin');

        if (isset($_SESSION['user_id']) && (
            time() - ($_SESSION['last_seen'] ?? 0) >= self::IDLE_SECONDS
            || time() - ($_SESSION['signed_in_at'] ?? 0) >= self::LIFETIME_SECONDS
        )) {
            self::clear();
        }
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function acceptsToken(mixed $token): bool
    {
        return is_string($token) && isset($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $token);
    }

    // Une URL copiée ne donne aucun accès dans une autre session.
    public static function documentToken(string $type, int $id): string
    {
        $secret = $_SESSION['document_secret'] ??= random_bytes(32);

        return hash_hmac('sha256', $type . ':' . $id, $secret);
    }

    public static function acceptsDocument(string $type, int $id, mixed $token): bool
    {
        return self::userId() !== null && is_string($token)
            && hash_equals(self::documentToken($type, $id), $token);
    }

    public static function matchesStamp(string $stamp): bool
    {
        return isset($_SESSION['account_stamp']) && hash_equals($_SESSION['account_stamp'], $stamp);
    }

    public static function signIn(int $userId, string $stamp): void
    {
        self::clear();
        $_SESSION['user_id'] = $userId;
        $_SESSION['account_stamp'] = $stamp;
        $_SESSION['signed_in_at'] = time();
        self::touch();
    }

    public static function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function touch(): void
    {
        $_SESSION['last_seen'] = time();
    }

    public static function clear(): void
    {
        $_SESSION = ['scope' => 'jeni_admin'];
        if (!session_regenerate_id(true)) {
            throw new RuntimeException('Impossible de renouveler la session.');
        }
    }
}
