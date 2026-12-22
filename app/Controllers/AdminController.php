<?php

declare(strict_types=1);

namespace App\Controllers;

use App\About\AboutContent;
use App\Auth\AdminAccess;
use App\Auth\Team;
use App\Auth\AccountProfile;
use App\Auth\AdminSession;
use App\Catalog\Catalogue;
use App\Dashboard\Overview;
use App\Dashboard\Period;
use App\Database\Connection;
use App\Finance\Billing;
use App\Finance\Ledger;
use App\Notifications\Outbox;
use DomainException;
use App\Requests\ClientRequests;
use App\Sales\Sales;
use Throwable;

final class AdminController
{
    private const LOGIN = '/index.php?route=admin-login';
    private string $scriptNonce;
    private const HOME = '/index.php?route=admin';

    public function dispatch(string $route, string $method): void
    {
        header('Cache-Control: no-store');
        $this->scriptNonce = base64_encode(random_bytes(18));
        $scripts = match ($route) {
            'admin-login', 'admin-logout' => '',
            default => "; script-src 'nonce-{$this->scriptNonce}'",
        };
        header("Content-Security-Policy: default-src 'none'; style-src 'self'; font-src 'self'; img-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'" . $scripts);
        header('Referrer-Policy: no-referrer');

        $allowed = match ($route) {
            'admin-login', 'admin-profil' => ['GET', 'HEAD', 'POST'],
            'admin-logout' => ['POST'],
            'admin', 'admin-avatar', 'admin-catalogue', 'admin-a-propos-apercu', 'admin-a-propos-image' => ['GET', 'HEAD'],
            'admin-prestation', 'admin-categorie', 'admin-a-propos', 'admin-a-propos-entree', 'admin-demandes', 'admin-clients', 'admin-commandes', 'admin-finances', 'admin-notifications', 'admin-equipe' => ['GET', 'HEAD', 'POST'],
        };

        if (!in_array($method, $allowed, true)) {
            http_response_code(405);
            header('Allow: ' . implode(', ', $allowed));
            return;
        }

        try {
            AdminSession::start();

            if ($method === 'POST' && !AdminSession::acceptsToken($_POST['csrf'] ?? null)) {
                http_response_code(403);
                $this->loginForm('Formulaire expiré. Réessayez.');
                return;
            }

            $id = AdminSession::userId();
            if ($id !== null && !in_array($route, ['admin-login', 'admin-logout'], true)
                && !(new AdminAccess(Connection::open()))->sessionValid($id)) {
                AdminSession::clear();
                self::redirect(self::LOGIN);
                return;
            }

            match ($route) {
                'admin-login' => $this->login($method),
                'admin-logout' => $this->logout(),
                'admin', 'admin-profil', 'admin-avatar' => $this->home($route, $method),
                'admin-catalogue', 'admin-prestation', 'admin-categorie',
                'admin-a-propos', 'admin-a-propos-entree', 'admin-a-propos-apercu', 'admin-a-propos-image',
                'admin-demandes', 'admin-clients', 'admin-commandes', 'admin-finances', 'admin-notifications', 'admin-equipe'
                    => $this->feature($route, $method),
            };
        } catch (Throwable $error) {
            error_log('Erreur de l’administration : ' . $error::class);
            http_response_code(503);
            if ($method !== 'HEAD') {
                echo 'Administration temporairement indisponible.';
            }
        }
    }

    private function login(string $method): void
    {
        if ($method === 'HEAD') {
            return;
        }

        if ($method === 'GET') {
            $this->loginForm();
            return;
        }

        $access = new AdminAccess(Connection::open());
        if (!$access->recordAttempt($_SERVER['REMOTE_ADDR'] ?? 'unknown')) {
            header('Retry-After: 900');
            http_response_code(429);
            $this->loginForm('Trop de tentatives. Réessayez dans quelques minutes.');
            return;
        }

        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;
        $identity = null;

        if (is_string($email) && is_string($password)
            && strlen($email) <= 254 && strlen($password) <= 72
            && !str_contains($password, "\0") && filter_var(trim($email), FILTER_VALIDATE_EMAIL)
        ) {
            $identity = $access->authenticate(trim($email), $password);
        }

        if ($identity === null) {
            http_response_code(401);
            $this->loginForm('Identifiants incorrects.');
            return;
        }

        $userId = $identity['id'];
        AdminSession::signIn($userId, $identity['stamp']);
        error_log("Connexion administration : utilisateur {$userId}");
        self::redirect(self::HOME);
    }

    private function home(string $route, string $method): void
    {
        $userId = AdminSession::userId();
        if ($userId === null) {
            self::redirect(self::LOGIN);
            return;
        }

        $database = Connection::open();
        $access = new AdminAccess($database);
        if (!$access->can($userId, 'admin.access')) {
            AdminSession::clear();
            self::redirect(self::LOGIN);
            return;
        }

        AdminSession::touch();
        if ($route === 'admin-avatar') {
            (new AccountProfile($database, $userId))->sendAvatar($method);
            return;
        }
        if ($route === 'admin-profil') {
            (new AccountController(new AccountProfile($database, $userId)))
                ->dispatch($method, $this->navigation($database, $access, $userId));
            return;
        }
        if ($method === 'GET') {
            $csrf = AdminSession::token();
            $navigation = $this->navigation($database, $access, $userId);
            [$catalogueNavigation, $aboutNavigation, $requestNavigation, $salesNavigation, $financeNavigation, $notificationsNavigation] = $navigation;
            $activeAdminPage = 'overview';
            $overview = $salesStats = $financeStats = null;
            $period = null;
            $periodError = null;
            if ($requestNavigation || $salesNavigation || $financeNavigation) {
                try {
                    $period = Period::fromQuery($_GET);
                } catch (DomainException $error) {
                    http_response_code(422);
                    $periodError = $error->getMessage();
                    $period = Period::fromQuery([]);
                }
                if ($requestNavigation) {
                    $overview = (new Overview($database))->load($period);
                }
                if ($salesNavigation) {
                    $salesStats = (new Sales($database))->totals($period->bounds());
                }
                if ($financeNavigation) {
                    $financeStats = (new Ledger($database))->totals($period);
                }
            }
            require dirname(__DIR__) . '/Views/admin/home.php';
        }
    }

    private function feature(string $route, string $method): void
    {
        $userId = AdminSession::userId();
        if ($userId === null) {
            self::redirect(self::LOGIN);
            return;
        }

        $database = Connection::open();
        $access = new AdminAccess($database);

        $permission = match (true) {
            str_starts_with($route, 'admin-a-propos') => 'about.manage',
            $route === 'admin-demandes' => 'requests.manage',
            $route === 'admin-finances' => 'finance.manage',
            $route === 'admin-equipe' => 'users.manage',
            $route === 'admin-notifications' => 'notifications.manage',
            $route === 'admin-clients' || $route === 'admin-commandes' => 'sales.manage',
            in_array($route, ['admin-catalogue', 'admin-categorie', 'admin-prestation'], true) => 'catalog.manage',
        };
        if (!$access->can($userId, 'admin.access') || !$access->can($userId, $permission)) {
            http_response_code(403);
            if ($method !== 'HEAD') {
                echo 'Accès à ce module refusé.';
            }
            return;
        }

        AdminSession::touch();
        $navigation = $this->navigation($database, $access, $userId);
        match ($permission) {
            'users.manage' => (new TeamController(new Team($database)))->dispatch($method, $userId, $navigation),
            'about.manage' => (new AdminAboutController(new AboutContent($database)))->dispatch($route, $method, $navigation),
            'requests.manage' => (new AdminRequestsController(new ClientRequests($database)))->dispatch($method, $userId, $navigation),
            'notifications.manage' => (new AdminNotificationsController(new Outbox($database)))->dispatch($method, $navigation),
            'finance.manage' => (new AdminFinanceController(new Ledger($database), new Billing($database), new Sales($database)))
                ->dispatch($method, $userId, $navigation),
            'sales.manage' => (new AdminSalesController(new Sales($database)))->dispatch($route, $method, $userId, $navigation),
            'catalog.manage' => (new AdminCatalogueController(new Catalogue($database)))->dispatch($route, $method, $navigation),
        };
    }

    private function navigation(\PDO $database, AdminAccess $access, int $userId): array
    {
        $profile = $database->prepare('SELECT display_name FROM users WHERE id = ?');
        $profile->execute([$userId]);
        return [
            $access->can($userId, 'catalog.manage'),
            $access->can($userId, 'about.manage'),
            $access->can($userId, 'requests.manage'),
            $access->can($userId, 'sales.manage'),
            $access->can($userId, 'finance.manage'),
            $access->can($userId, 'notifications.manage'),
            'team' => $access->can($userId, 'users.manage'),
            'name' => (string) $profile->fetchColumn(),
            'hasAvatar' => (new AccountProfile($database, $userId))->hasAvatar(),
            'nonce' => $this->scriptNonce,
        ];
    }

    private function logout(): void
    {
        $userId = AdminSession::userId();
        AdminSession::clear();

        if ($userId !== null) {
            error_log("Déconnexion administration : utilisateur {$userId}");
        }

        self::redirect(self::LOGIN);
    }

    private function loginForm(?string $message = null): void
    {
        $csrf = AdminSession::token();
        require dirname(__DIR__) . '/Views/admin/login.php';
    }

    private static function redirect(string $url): void
    {
        header('Location: ' . $url, true, 303);
    }
}
