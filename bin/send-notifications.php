<?php

declare(strict_types=1);

use App\Database\Connection;
use App\Finance\Billing;
use App\Notifications\Outbox;
use App\Notifications\SmtpTransport;

require dirname(__DIR__) . '/vendor/autoload.php';

$limit = filter_var($argv[1] ?? '25', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
if ($limit === false) {
    fwrite(STDERR, "Le nombre de messages doit être compris entre 1 et 100.\n");
    exit(1);
}

try {
    $db = Connection::open();
    $transport = SmtpTransport::fromEnvironment();
    if ($transport === null) {
        echo "Envoi SMTP désactivé.\n";
        exit;
    }
    $outbox = new Outbox($db);
    if (!$outbox->available()) {
        throw new RuntimeException('Migration 008 requise.');
    }
    $counts = ['sent' => 0, 'pending' => 0, 'failed' => 0, 'cancelled' => 0];

    for ($i = 0; $i < $limit && ($job = $outbox->claim()) !== null; ++$i) {
        if (!$outbox->allowedToSend($job)) {
            $outbox->mark($job, 'cancelled', 'obsolete');
            ++$counts['cancelled'];
            continue;
        }

        try {
            $attachment = $job['invoice_id'] === null ? null : (new Billing($db))->pdf((int) $job['invoice_id']);
            if ($job['invoice_id'] !== null && $attachment === null) {
                $outbox->mark($job, 'failed', 'attachment_missing');
                ++$counts['failed'];
                continue;
            }
            $transport->send($job, $attachment);
        } catch (\PHPMailer\PHPMailer\Exception) {
            $status = $job['attempts'] >= 5 ? 'failed' : 'pending';
            $outbox->mark($job, $status, 'smtp_failed');
            ++$counts[$status];
            continue;
        }

        $outbox->mark($job, 'sent');
        ++$counts['sent'];
    }
    printf("Envoyées : %d | nouvelles tentatives : %d | en échec : %d | annulées : %d\n",
        $counts['sent'], $counts['pending'], $counts['failed'], $counts['cancelled']);
} catch (Throwable $error) {
    fwrite(STDERR, "Le traitement des notifications a échoué. Vérifiez la configuration et la migration 008.\n");
    exit(1);
}
