<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth\AdminSession;
use App\Notifications\Outbox;
use App\Notifications\SmtpTransport;
use App\Requests\RequestInput;
use RuntimeException;

final class AdminNotificationsController
{
    public function __construct(private readonly Outbox $outbox)
    {
    }

    public function dispatch(string $method, array $navigation): void
    {
        [$catalogueNavigation, $aboutNavigation, $requestNavigation, $salesNavigation, $financeNavigation, $notificationsNavigation] = $navigation;
        $activeAdminPage = 'notifications';
        $csrf = AdminSession::token();
        $notice = null;
        if ($method === 'POST') {
            $id = RequestInput::id($_POST['id'] ?? null);
            $ok = $id !== null && match ($_POST['intent'] ?? '') {
                'retry' => $this->outbox->retry($id),
                'cancel' => $this->outbox->cancel($id),
                default => false,
            };
            if ($ok) {
                header('Location: /index.php?route=admin-notifications&saved=1', true, 303);
                return;
            }
            $notice = 'Cette notification a déjà changé d’état.';
            http_response_code(409);
        } elseif ($method === 'HEAD') {
            return;
        }

        $status = $_GET['status'] ?? '';
        $filter = is_string($status) && isset(Outbox::STATES[$status]) ? $status : '';
        try {
            $mode = SmtpTransport::fromEnvironment() === null ? 'Envoi désactivé' : 'SMTP configuré';
        } catch (RuntimeException) {
            $mode = 'Configuration SMTP à compléter';
        }
        $rows = $this->outbox->recent($filter);
        $saved = ($_GET['saved'] ?? '') === '1';
        $title = 'Notifications | Jeni Rose Couture';
        $contentView = dirname(__DIR__) . '/Views/admin/notifications.php';
        require dirname(__DIR__) . '/Views/partials/admin-shell.php';
    }
}
