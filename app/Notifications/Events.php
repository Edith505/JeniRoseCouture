<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Requests\RequestInput;
use App\Sales\Money;
use DateTimeImmutable;
use DateTimeZone;
use PDO;

final class Events
{
    private readonly Outbox $outbox;

    public function __construct(private readonly PDO $db)
    {
        $this->outbox = new Outbox($db);
    }

    public function appointment(int $id, int $event, bool $created, bool $rescheduled = false): void
    {
        if (!$this->outbox->available()) {
            return;
        }
        $row = $this->fetch("SELECT a.status,a.contact_email,a.slot_id,s.name,sl.starts_utc,sl.location FROM appointments a
            JOIN services s ON s.id=a.service_id LEFT JOIN availability_rules sl ON sl.id=a.slot_id WHERE a.id=?", $id);
        $this->outbox->cancelReminders($id);
        [$subject, $message] = match ($row['status']) {
            'confirmed' => $rescheduled
                ? ['Rendez-vous modifié', 'Votre rendez-vous a été déplacé. Le nouveau créneau est indiqué ci-dessous.']
                : ['Rendez-vous confirmé', 'Votre rendez-vous est confirmé.'],
            'proposed' => ['Proposition de créneau', 'L’atelier vous propose le créneau ci-dessous. Répondez à ce message pour donner votre accord.'],
            'declined' => ['Votre demande de rendez-vous', 'L’atelier ne peut pas donner suite à cette demande.'],
            'cancelled' => ['Rendez-vous annulé', 'Votre rendez-vous a été annulé.'],
            default => ['Demande de rendez-vous reçue', 'Votre demande a été enregistrée. L’équipe vous recontactera.'],
        };
        $details = "Prestation : " . $row['name'];
        if ($row['starts_utc'] !== null) {
            $details .= "\nCréneau : " . RequestInput::label($row['starts_utc']) . " (heure de Paris)\nLieu ou zone : " . $row['location'];
        }
        $key = 'appointment:' . $id . ':event:' . $event;
        $this->outbox->add($key, $row['contact_email'], $subject, self::body($message, $details));
        if ($created) {
            $this->team($key . ':team', 'Nouveau rendez-vous', "Une nouvelle réservation ou demande est disponible dans l’administration.\nRéférence : " . $id);
        }
        if ($row['status'] === 'confirmed' && $row['starts_utc'] !== null) {
            $start = new DateTimeImmutable($row['starts_utc'], new DateTimeZone('UTC'));
            $reminder = $start->modify('-24 hours');
            if ($reminder->getTimestamp() > time()) {
                $this->outbox->add($key . ':reminder', $row['contact_email'], 'Rappel de rendez-vous',
                    self::body('Votre rendez-vous approche.', $details), $reminder->format('Y-m-d H:i:s'), $id, (int) $row['slot_id']);
            }
        }
    }

    public function quoteReceived(int $id, string $email): void
    {
        $key = 'quote:' . $id . ':received';
        $this->outbox->add($key, $email, 'Demande de devis reçue',
            self::body('Nous avons reçu votre demande de devis.', 'Référence de la demande : ' . $id));
        $this->team($key . ':team', 'Nouvelle demande de devis', 'Ouvrez le module Devis dans l’administration. Référence : ' . $id);
    }

    public function quoteReply(int $id, string $email, string $reply, string $amount): void
    {
        $amount = Money::decimal(Money::cents($amount));
        $key = 'quote:' . $id . ':reply:' . hash('sha256', $reply . "\0" . $amount);
        $this->outbox->add($key, $email, 'Votre proposition de devis',
            self::body($reply, 'Montant proposé : ' . Money::label($amount) . "\nRéférence du devis : " . $id));
    }

    public function order(int $id, bool $created, ?string $previous, string $status): void
    {
        if ((!$created && ($previous === $status || $status !== 'completed')) || !$this->outbox->available()) {
            return;
        }
        $row = $this->fetch('SELECT c.email FROM orders o JOIN clients c ON c.id=o.client_id WHERE o.id=?', $id);
        $event = $created ? 'created' : 'completed';
        $subject = $created ? 'Commande enregistrée' : 'Votre commande est terminée';
        $this->outbox->add('order:' . $id . ':' . $event, $row['email'], $subject,
            self::body($created ? 'Votre commande a été enregistrée.' : 'Votre commande est prête. Contactez l’atelier pour convenir de sa remise.',
                'Référence de la commande : ' . $id));
    }

    public function invoice(int $id, string $number, bool $credit): void
    {
        if (!$this->outbox->available()) {
            return;
        }
        $row = $this->fetch('SELECT c.email FROM invoices i JOIN orders o ON o.id=i.order_id
            JOIN clients c ON c.id=o.client_id WHERE i.id=?', $id);
        $this->outbox->add('invoice:' . $id . ':issued', $row['email'],
            $credit ? 'Votre avoir est disponible' : 'Votre facture est disponible',
            self::body($credit ? 'Votre avoir est joint à ce message.' : 'Votre facture est jointe à ce message.', 'Référence : ' . $number),
            invoice: $id);
    }

    private function team(string $key, string $subject, string $body): void
    {
        $email = SmtpTransport::environment('MAIL_TEAM_TO');
        if ($email !== '') {
            $this->outbox->add($key, $email, $subject, $body);
        }
    }

    private function fetch(string $sql, int $id): array
    {
        $q = $this->db->prepare($sql);
        $q->execute([$id]);

        return $q->fetch();
    }

    private static function body(string $message, string $details): string
    {
        return "Bonjour,\n\n" . $message . "\n\n" . $details . "\n\nJeni Rose Couture";
    }
}
