<?php

declare(strict_types=1);

use App\Auth\AdminSession;
use App\Http\WebSecurity;
use App\Requests\RequestInput;

require dirname(__DIR__) . '/vendor/autoload.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}

function checkSecurity(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

$directory = sys_get_temp_dir() . '/jeni-test-' . bin2hex(random_bytes(12));
if (!mkdir($directory, 0700)) {
    throw new RuntimeException('Dossier de test indisponible.');
}
session_save_path($directory);
try {
    $_SERVER['HTTPS'] = 'on';
    AdminSession::start();
    $params = session_get_cookie_params();
    checkSecurity($params['secure'] && $params['httponly'] && $params['samesite'] === 'Lax', 'Cookie HTTPS');
    $guest = session_id();
    $csrf = AdminSession::token();
    AdminSession::signIn(1, 'test');
    checkSecurity(session_id() !== $guest && !AdminSession::acceptsToken($csrf), 'Renouvellement après connexion');
    checkSecurity(AdminSession::acceptsToken(AdminSession::token()) && !AdminSession::acceptsToken([]), 'CSRF');
    $photo = AdminSession::documentToken('photo', 2);
    checkSecurity(AdminSession::acceptsDocument('photo', 2, $photo), 'Photo de la session');
    checkSecurity(!AdminSession::acceptsDocument('photo', 3, $photo)
        && !AdminSession::acceptsDocument('invoice', 2, $photo), 'Lien réservé à un document');

    foreach (['last_seen' => 1800, 'signed_in_at' => 28800] as $key => $seconds) {
        AdminSession::signIn(1, 'test');
        $_SESSION[$key] = time() - $seconds;
        session_write_close();
        AdminSession::start();
        checkSecurity(AdminSession::userId() === null, 'Expiration ' . $key);
    }
    AdminSession::signIn(1, 'test');
    checkSecurity(!AdminSession::acceptsDocument('photo', 2, $photo), 'Lien de la session précédente');
    session_write_close();
    WebSecurity::startSession('jeni_requests');
    checkSecurity(!isset($_SESSION['user_id']), 'Séparation des sessions');
    foreach (['', 0, '-1', ' 1', '+1', '1.1', [], true, null] as $value) {
        checkSecurity(RequestInput::id($value) === null, 'Identifiant non valide');
    }
    checkSecurity(RequestInput::id('42') === 42, 'Identifiant valide');
} finally {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    foreach (glob($directory . '/sess_*') as $path) {
        unlink($path);
    }
    rmdir($directory);
}
echo "Sessions, CSRF, documents et identifiants vérifiés.\n";
