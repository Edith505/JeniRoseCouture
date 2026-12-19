<?php

declare(strict_types=1);

namespace App\Notifications;

use PDO;
use Throwable;

final class Outbox
{
    public const STATES = ['pending' => 'En attente', 'sending' => 'En cours', 'sent' => 'Envoyée',
        'failed' => 'En échec', 'cancelled' => 'Annulée'];

    private ?bool $installed = null;

    public function __construct(private readonly PDO $db)
    {
    }

    public function available(): bool
    {
        return $this->installed ??= (bool) $this->db->query("SELECT 1 FROM information_schema.tables
            WHERE table_schema=DATABASE() AND table_name='notifications'")->fetchColumn();
    }

    public function add(string $event, string $email, string $subject, string $body, ?string $schedule = null,
        ?int $appointment = null, ?int $slot = null, ?int $invoice = null): void
    {
        if (!$this->available() || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        $this->query('INSERT INTO notifications (event_key,recipient,subject,body,available_at,created_at,
            reminder_appointment_id,reminder_slot_id,invoice_id) VALUES (?,?,?,?,COALESCE(?,UTC_TIMESTAMP()),UTC_TIMESTAMP(),?,?,?)
            ON DUPLICATE KEY UPDATE id=notifications.id',
            [$event, $email, $subject, $body, $schedule, $appointment, $slot, $invoice]);
    }

    public function cancelReminders(int $appointment): void
    {
        if ($this->available()) {
            $this->query("UPDATE notifications SET status='cancelled', claim_token=NULL, locked_until=NULL
                WHERE reminder_appointment_id=? AND status IN ('pending','sending')", [$appointment]);
        }
    }

    public function claim(): ?array
    {
        $this->db->beginTransaction();
        try {
            $this->db->exec("UPDATE notifications SET status='failed', error_code='lease_expired', claim_token=NULL, locked_until=NULL
                WHERE status='sending' AND locked_until<=UTC_TIMESTAMP() AND attempts>=5");
            $row = $this->db->query("SELECT * FROM notifications WHERE attempts<5
                AND ((status='pending' AND available_at<=UTC_TIMESTAMP()) OR (status='sending' AND locked_until<=UTC_TIMESTAMP()))
                ORDER BY available_at,id LIMIT 1 FOR UPDATE SKIP LOCKED")->fetch();
            if (!$row) {
                $this->db->commit();
                return null;
            }

            $token = bin2hex(random_bytes(32));
            $this->query("UPDATE notifications SET status='sending', attempts=attempts+1, claim_token=?,
                locked_until=UTC_TIMESTAMP()+INTERVAL 5 MINUTE WHERE id=?", [$token, $row['id']]);
            $this->db->commit();
            $row['claim_token'] = $token;
            $row['attempts'] = (int) $row['attempts'] + 1;

            return $row;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function allowedToSend(array $job): bool
    {
        $leased = (bool) $this->query("SELECT 1 FROM notifications n WHERE n.id=? AND n.claim_token=? AND n.status='sending'
            AND (n.reminder_appointment_id IS NULL OR EXISTS (
                SELECT 1 FROM appointments a JOIN availability_rules sl ON sl.id=a.slot_id
                WHERE a.id=n.reminder_appointment_id AND a.slot_id=n.reminder_slot_id
                AND a.status='confirmed' AND sl.starts_utc>UTC_TIMESTAMP()
            ))", [$job['id'], $job['claim_token']])->fetchColumn();
        $quote = self::quoteRevision($job);

        return $leased && ($quote === null || $this->query("SELECT 1 FROM quotes WHERE " . self::QUOTE_REVISION, $quote)->fetchColumn());
    }

    public function mark(array $job, string $state, ?string $error = null): void
    {
        $delay = match ((int) $job['attempts']) {1 => 300, 2 => 1800, 3 => 7200, default => 21600};
        $next = gmdate('Y-m-d H:i:s', time() + $delay);
        $quote = $state === 'sent' ? self::quoteRevision($job) : null;
        if ($quote !== null) {
            $this->db->beginTransaction();
        }
        try {
            if ($quote !== null) {
                $this->query('SELECT id FROM quotes WHERE id=? FOR UPDATE', [$quote[0]]);
            }
            $updated = $this->query("UPDATE notifications SET status=?, error_code=?, available_at=?, claim_token=NULL, locked_until=NULL,
                sent_at=IF(?='sent',UTC_TIMESTAMP(),NULL) WHERE id=? AND claim_token=? AND status='sending'",
                [$state, $error, $next, $state, $job['id'], $job['claim_token']]);
            if ($quote !== null) {
                if ($updated->rowCount() === 1) {
                    $this->query("UPDATE quotes SET status='sent' WHERE " . self::QUOTE_REVISION, $quote);
                }
                $this->db->commit();
            }
        } catch (Throwable $failure) {
            if ($quote !== null && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $failure;
        }
    }

    private const QUOTE_REVISION = "id=? AND status IN ('new','review','sent')
        AND SHA2(CONCAT(reply,CHAR(0),CAST(proposed_amount AS CHAR)),256)=?";

    private static function quoteRevision(array $job): ?array
    {
        return preg_match('/^quote:([0-9]+):reply:([a-f0-9]{64})$/D', $job['event_key'], $match) === 1
            ? [(int) $match[1], $match[2]] : null;
    }

    public function cancel(int $id): bool
    {
        return $this->query("UPDATE notifications SET status='cancelled', error_code=NULL
            WHERE id=? AND status IN ('pending','failed')", [$id])->rowCount() === 1;
    }

    public function retry(int $id): bool
    {
        return $this->query("UPDATE notifications SET status='pending', attempts=0, available_at=UTC_TIMESTAMP(), error_code=NULL
            WHERE id=? AND status='failed'", [$id])->rowCount() === 1;
    }

    public function recent(string $state): array
    {
        return $this->query("SELECT id,recipient,subject,status,attempts,available_at,sent_at,error_code
            FROM notifications WHERE (?='' OR status=?) ORDER BY id DESC LIMIT 100", [$state, $state])->fetchAll();
    }

    private function query(string $sql, array $values): \PDOStatement
    {
        $query = $this->db->prepare($sql);
        $query->execute($values);
        return $query;
    }
}
