<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth\AccountProfile;
use App\Auth\AdminSession;
use DomainException;

final class AccountController
{
    public function __construct(private readonly AccountProfile $profile)
    {
    }

    public function dispatch(string $method, array $navigation): void
    {
        if ($method === 'HEAD') {
            return;
        }
        $message = $_SESSION['profile_notice'] ?? null;
        unset($_SESSION['profile_notice']);
        $error = null;
        if ($method === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                match ($action) {
                    'name' => $this->profile->rename($_POST),
                    'email', 'password' => $this->profile->changeLogin($_POST, $action === 'password'),
                    'avatar', 'remove' => $this->profile->avatar($action === 'remove', $_FILES['avatar'] ?? null),
                    default => throw new DomainException('Action inconnue.'),
                };
                $_SESSION['profile_notice'] = match ($action) {
                    'name' => 'Nom mis à jour.',
                    'email' => 'Adresse modifiée. Utilisez la nouvelle adresse pour vous connecter.',
                    'password' => 'Mot de passe modifié. Vos autres sessions ont été déconnectées.',
                    'avatar' => 'Photo enregistrée.',
                    'remove' => 'Photo supprimée.',
                };
                header('Location: /index.php?route=admin-profil', true, 303);
                return;
            } catch (DomainException $exception) {
                http_response_code(422);
                $message = null;
                $error = $exception->getMessage();
            }
        }
        $email = $this->profile->email();
        $csrf = AdminSession::token();
        [$catalogueNavigation, $aboutNavigation, $requestNavigation, $salesNavigation, $financeNavigation, $notificationsNavigation] = $navigation;
        $activeAdminPage = 'account';
        $title = 'Mon profil | Jeni Rose Couture';
        $contentView = dirname(__DIR__) . '/Views/admin/account.php';
        require dirname(__DIR__) . '/Views/partials/admin-shell.php';
    }
}
