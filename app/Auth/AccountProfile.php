<?php

declare(strict_types=1);

namespace App\Auth;

use App\Media\WebpUpload;
use App\Requests\RequestInput;
use DomainException;
use PDO;
use PDOException;

final class AccountProfile
{
    public function __construct(private readonly PDO $db, private readonly int $id)
    {
    }

    public function email(): string
    {
        $stmt = $this->db->prepare('SELECT email FROM users WHERE id = ?');
        $stmt->execute([$this->id]);
        return (string) $stmt->fetchColumn();
    }

    // null signale que la migration n’a pas encore été installée.
    public function hasAvatar(): ?bool
    {
        try {
            $stmt = $this->db->prepare('SELECT 1 FROM user_avatars WHERE user_id = ?');
            $stmt->execute([$this->id]);
            return (bool) $stmt->fetchColumn();
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) !== 1146) {
                throw $error;
            }
            return null;
        }
    }

    public function sendAvatar(string $method): void
    {
        if (!$this->hasAvatar()) {
            http_response_code(404);
            return;
        }
        header('Content-Type: image/webp');
        if ($method === 'GET') {
            $stmt = $this->db->prepare('SELECT photo_webp FROM user_avatars WHERE user_id = ?');
            $stmt->execute([$this->id]);
            echo $stmt->fetchColumn();
        }
    }

    public function avatar(bool $remove, ?array $file): void
    {
        if ($this->hasAvatar() === null) {
            throw new DomainException('La photo de profil nécessite la migration 009.');
        }
        if ($remove) {
            $stmt = $this->db->prepare('DELETE FROM user_avatars WHERE user_id = ?');
            $stmt->execute([$this->id]);
            return;
        }
        $photo = WebpUpload::fromRequest($file, 256);
        if ($photo === null) {
            throw new DomainException('Choisissez une photo.');
        }
        $stmt = $this->db->prepare('INSERT INTO user_avatars (user_id, photo_webp) VALUES (?, ?)
            ON DUPLICATE KEY UPDATE photo_webp = ?');
        $stmt->execute([$this->id, $photo, $photo]);
    }

    public function rename(array $post): void
    {
        $name = RequestInput::text($post, 'display_name', 150, 'Nom affiché', true);
        if (preg_match('/[[:cntrl:]]/u', $name)) {
            throw new DomainException('Saisissez le nom sur une seule ligne.');
        }
        $stmt = $this->db->prepare('UPDATE users SET display_name = ? WHERE id = ? AND disabled_at IS NULL');
        $stmt->execute([$name, $this->id]);
    }

    public function changeLogin(array $post, bool $passwordChange): void
    {
        $current = $post['current_password'] ?? null;
        if (!is_string($current) || $current === '' || strlen($current) > 72 || str_contains($current, "\0")) {
            throw new DomainException('Vérifiez votre mot de passe actuel.');
        }
        if (!(new AttemptLimiter($this->db))->recordAttempt('account:' . $this->id)) {
            throw new DomainException('Trop de tentatives. Réessayez dans 15 minutes.');
        }
        $stmt = $this->db->prepare('SELECT role_id, email, password_hash FROM users WHERE id = ? AND disabled_at IS NULL');
        $stmt->execute([$this->id]);
        $user = $stmt->fetch();
        if (!$user || !AdminSession::matchesStamp(AdminAccess::stamp($user))
            || !password_verify($current, $user['password_hash'])) {
            throw new DomainException('Vérifiez votre mot de passe actuel.');
        }
        $email = $user['email'];
        $hash = $user['password_hash'];
        if ($passwordChange) {
            $new = $post['new_password'] ?? null;
            if (!is_string($new) || strlen($new) < 14 || strlen($new) > 72 || str_contains($new, "\0") || trim($new) === '') {
                throw new DomainException('Le nouveau mot de passe doit contenir entre 14 et 72 octets.');
            }
            if ($new !== ($post['confirmation'] ?? null)) {
                throw new DomainException('Les deux nouveaux mots de passe ne correspondent pas.');
            }
            if ($current === $new) {
                throw new DomainException('Choisissez un mot de passe différent du mot de passe actuel.');
            }
            $hash = password_hash($new, PASSWORD_DEFAULT);
        } else {
            $email = RequestInput::text($post, 'email', 254, 'Adresse e-mail', true);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $email === $user['email']) {
                throw new DomainException('Saisissez une nouvelle adresse e-mail valide.');
            }
            // Une ancienne session reste révoquée même si la précédente adresse est rétablie.
            $hash = password_hash($current, PASSWORD_DEFAULT);
        }
        // Ne pas écraser une modification simultanée des identifiants.
        $save = $this->db->prepare('UPDATE users SET email = ?, password_hash = ?
            WHERE id = ? AND disabled_at IS NULL AND BINARY email = ? AND BINARY password_hash = ?');
        try {
            $save->execute([$email, $hash, $this->id, $user['email'], $user['password_hash']]);
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                throw new DomainException('Cette adresse e-mail est déjà utilisée.');
            }
            throw $error;
        }
        if ($save->rowCount() !== 1) {
            throw new DomainException('Le compte a changé. Reconnectez-vous avant de réessayer.');
        }
        AdminSession::signIn($this->id, AdminAccess::stamp(['role_id' => $user['role_id'], 'email' => $email, 'password_hash' => $hash]));
    }
}
