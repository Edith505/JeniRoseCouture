<?php

declare(strict_types=1);

namespace App\Notifications;

use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

final class SmtpTransport
{
    private function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $encryption,
        private readonly string $from,
        private readonly string $name,
        private readonly string $user,
        private readonly string $password,
    ) {
    }

    public static function environment(string $key, string $default = ''): string
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? $default;

        return is_string($value) ? $value : $default;
    }

    public static function fromEnvironment(): ?self
    {
        $transport = self::environment('MAIL_TRANSPORT', 'disabled');
        if ($transport === 'disabled') {
            return null;
        }
        if ($transport !== 'smtp') {
            throw new RuntimeException('Transport e-mail inconnu.');
        }
        $host = self::environment('MAIL_HOST');
        $port = filter_var(self::environment('MAIL_PORT', '587'), FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        $encryption = self::environment('MAIL_ENCRYPTION', 'tls');
        $sender = self::environment('MAIL_FROM');
        $name = self::environment('MAIL_FROM_NAME', 'Jeni Rose Couture');
        $user = self::environment('MAIL_USERNAME');
        $password = self::environment('MAIL_PASSWORD');
        $loopback = in_array($host, ['localhost','127.0.0.1','::1'], true);
        if ((!$loopback && !preg_match('/^[A-Za-z0-9.-]+$/D', $host))
            || $port === false || !in_array($encryption, ['tls','smtps','none'], true)
            || ($encryption === 'none' && (!$loopback || self::environment('APP_ENV') !== 'local'))
            || !filter_var($sender, FILTER_VALIDATE_EMAIL) || (($user === '') !== ($password === ''))
        ) {
            throw new RuntimeException('Configuration SMTP incomplète ou invalide.');
        }

        return new self($host, $port, $encryption, $sender, $name, $user, $password);
    }

    public function send(array $job, ?array $attachment): void
    {
        $mailer = new PHPMailer(true);
        $mailer->isSMTP();
        $mailer->CharSet = PHPMailer::CHARSET_UTF8;
        $mailer->Host = $this->host;
        $mailer->Port = $this->port;
        $mailer->Timeout = 15;
        $mailer->SMTPAutoTLS = $this->encryption !== 'none';
        $mailer->SMTPSecure = match ($this->encryption) {
            'tls' => PHPMailer::ENCRYPTION_STARTTLS,
            'smtps' => PHPMailer::ENCRYPTION_SMTPS,
            default => '',
        };
        $mailer->SMTPAuth = $this->user !== '';
        $mailer->Username = $this->user;
        $mailer->Password = $this->password;
        $mailer->setFrom($this->from, $this->name, false);
        $mailer->addAddress($job['recipient']);
        $domain = substr(strrchr($this->from, '@'), 1);
        $mailer->MessageID = '<jeni-' . hash('sha256', $job['event_key']) . '@' . $domain . '>';
        $mailer->Subject = $job['subject'];
        $mailer->Body = $job['body'];
        if ($attachment !== null) {
            $mailer->addStringAttachment($attachment['pdf'], $attachment['number'] . '.pdf',
                PHPMailer::ENCODING_BASE64, 'application/pdf');
        }

        $mailer->send();
    }
}
