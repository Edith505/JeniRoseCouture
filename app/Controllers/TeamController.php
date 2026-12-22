<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth\AdminSession;
use App\Auth\Team;
use App\Requests\RequestInput;
use DomainException;

final class TeamController
{
    public function __construct(private readonly Team $team)
    {
    }

    public function dispatch(string $method, int $userId, array $navigation): void
    {
        if ($method === 'HEAD') {
            return;
        }
        $base = '/index.php?route=admin-equipe';
        $secret = $error = null;
        $notice = $_SESSION['team_notice'] ?? null;
        unset($_SESSION['team_notice']);
        $action = $_POST['action'] ?? '';
        $create = isset($_GET['new']) || $action === 'create';
        $editId = RequestInput::id($method === 'POST' ? ($_POST['member'] ?? null) : ($_GET['id'] ?? null));
        if ($method === 'POST') {
            try {
                $secret = $this->team->save($userId, $_POST);
                $notice = match ($action) {
                    'create' => 'Compte créé.',
                    'assign' => 'Fonction enregistrée.',
                    'disable' => 'Accès suspendu.',
                    'enable' => 'Compte réactivé.',
                    'reset' => 'Mot de passe réinitialisé.',
                };
                if ($secret === null) {
                    $_SESSION['team_notice'] = $notice;
                    header('Location: ' . $base, true, 303);
                    return;
                }
                $create = false;
                $editId = null;
            } catch (DomainException $e) {
                http_response_code(422);
                $error = $e->getMessage();
            }
        }
        $members = $this->team->members();
        $editing = null;
        foreach ($members as $row) {
            if ((int) $row['id'] === $editId && $editId !== $userId && isset(Team::ROLES[$row['code']])) {
                $editing = $row;
            }
        }
        if ($method === 'GET' && isset($_GET['id']) && !$editing) {
            http_response_code(404);
            return;
        }
        $csrf = AdminSession::token();
        [$catalogueNavigation, $aboutNavigation, $requestNavigation, $salesNavigation, $financeNavigation, $notificationsNavigation] = $navigation;
        $activeAdminPage = 'team';
        $title = 'Mon équipe | Jeni Rose Couture';
        $contentView = dirname(__DIR__) . '/Views/admin/team.php';
        require dirname(__DIR__) . '/Views/partials/admin-shell.php';
    }
}
