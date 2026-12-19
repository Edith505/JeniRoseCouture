<?php

declare(strict_types=1);

namespace App\Http;

use RuntimeException;

final class WebSecurity
{
    public static function https(): bool
    {
        return in_array(strtolower((string) ($_SERVER['HTTPS'] ?? '')), ['on', '1'], true);
    }

    public static function headers(): void
    {
        header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: no-referrer');
        header('Cross-Origin-Resource-Policy: same-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        // Les aperçus locaux des photos de devis utilisent des URL blob.
        header("Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'self'; "
            . "font-src 'self'; img-src 'self' blob:; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
        if (self::https()) {
            header('Strict-Transport-Security: max-age=31536000');
        }
    }

    public static function startSession(string $name): void
    {
        if (!session_start([
            'name' => $name,
            'use_strict_mode' => 1,
            'use_only_cookies' => 1,
            'cookie_path' => '/',
            'cookie_domain' => '',
            'cookie_lifetime' => 0,
            'cookie_httponly' => true,
            'cookie_secure' => self::https(),
            'cookie_samesite' => 'Lax',
            'cache_limiter' => '',
        ])) {
            throw new RuntimeException('Session indisponible.');
        }
        header('Cache-Control: private, no-store');
        // Les deux noms de cookie peuvent partager le même stockage PHP.
        if (($_SESSION['scope'] ?? null) !== $name) {
            $_SESSION = ['scope' => $name];
            if (!session_regenerate_id(true)) {
                throw new RuntimeException('Renouvellement de session impossible.');
            }
        }
    }
}
