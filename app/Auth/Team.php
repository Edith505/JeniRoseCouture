<?php

declare(strict_types=1);

namespace App\Auth;

use App\Requests\RequestInput;
use DomainException;
use PDO;
use PDOException;
use Throwable;

final class Team
{
    public const OWNER = 'super_admin';
    public const MODULES = [
        'requests.manage' => 'Rendez-vous, devis et planning',
        'sales.manage' => 'Clients et commandes',
        'catalog.manage' => 'Prestations et tarifs',
        'about.manage' => 'Page À propos',
        'finance.manage' => 'Facturation, paiements et rapports',
        'notifications.manage' => 'Notifications',
    ];
    public const ROLES = [
        'team_reception' => ['Accueil', ['requests.manage']],
        'team_workshop' => ['Responsable d’atelier', ['requests.manage', 'sales.manage', 'catalog.manage']],
        'team_finance' => ['Comptabilité', ['finance.manage']],
        'team_content' => ['Gestion du site', ['catalog.manage', 'about.manage']],
        'team_admin' => ['Administrateur', ['requests.manage', 'sales.manage', 'catalog.manage', 'about.manage', 'finance.manage', 'notifications.manage']],
    ];

    public function __construct(private readonly PDO $db)
    {
    }

    public function members(): array
    {
        return $this->db->query('SELECT u.id, u.display_name, u.email, u.disabled_at, r.code
            FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.disabled_at IS NOT NULL, u.display_name')->fetchAll();
    }

    public function save(int $actor, array $post): ?string
    {
        $action = $post['action'] ?? '';
        $id = RequestInput::id($post['member'] ?? null);
        $role = $post['role'] ?? '';
        if (!in_array($action, ['create','assign','disable','enable','reset'], true)
            || ($action !== 'create' && (!$id || $id === $actor))
            || (in_array($action, ['create','assign'], true) && (!is_string($role) || !isset(self::ROLES[$role])))) {
            throw new DomainException('Choisissez un membre et une fonction autorisés.');
        }
        if ($action === 'create') {
            $name = RequestInput::text($post, 'name', 150, 'Nom', true);
            $email = RequestInput::text($post, 'email', 254, 'Adresse e-mail', true);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[[:cntrl:]]/u', $name)) {
                throw new DomainException('Vérifiez le nom et l’adresse e-mail.');
            }
        }
        $password = $post['current_password'] ?? null;
        if (!is_string($password) || $password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
            throw new DomainException('Saisissez votre mot de passe actuel.');
        }
        if (!(new AttemptLimiter($this->db))->recordAttempt('team:' . $actor, 20)) {
            throw new DomainException('Trop de tentatives. Réessayez dans 15 minutes.');
        }
        $secret = in_array($action, ['create','enable','reset'], true)
            ? strtr(base64_encode(random_bytes(18)), '+/', '-_') : null;
        $this->db->beginTransaction();
        try {
            $owner = $this->db->prepare("SELECT u.role_id,u.email,u.password_hash FROM users u JOIN roles r ON u.role_id=r.id
                WHERE u.id=? AND u.disabled_at IS NULL AND r.code='super_admin' FOR UPDATE");
            $owner->execute([$actor]);
            $user = $owner->fetch();
            if (!$user || !AdminSession::matchesStamp(AdminAccess::stamp($user))
                || !password_verify($password, $user['password_hash'])) {
                throw new DomainException('Vérifiez votre mot de passe actuel.');
            }
            if ($action !== 'create') {
                $read = $this->db->prepare('SELECT r.code,u.disabled_at FROM users u JOIN roles r ON r.id=u.role_id
                    WHERE u.id=? FOR UPDATE');
                $read->execute([$id]);
                $member = $read->fetch();
                if (!$member || !isset(self::ROLES[$member['code']])
                    || ($member['disabled_at'] !== null) !== ($action === 'enable')) {
                    throw new DomainException('Ce compte est protégé ou son état a changé. Actualisez la liste.');
                }
            }
            if ($action === 'create' || $action === 'assign') {
                $roleId = $this->roleId($role);
            }
            if ($action === 'create') {
                $this->db->prepare('INSERT INTO users (role_id,display_name,email,password_hash) VALUES (?,?,?,?)')
                    ->execute([$roleId, $name, $email, password_hash($secret, PASSWORD_DEFAULT)]);
                $id = (int) $this->db->lastInsertId();
            } elseif ($action === 'assign') {
                $this->db->prepare('UPDATE users SET role_id=? WHERE id=?')->execute([$roleId, $id]);
            } elseif ($action === 'disable') {
                $this->db->prepare('UPDATE users SET disabled_at=UTC_TIMESTAMP(6) WHERE id=?')->execute([$id]);
            } else {
                $this->db->prepare('UPDATE users SET disabled_at=NULL,password_hash=? WHERE id=?')
                    ->execute([password_hash($secret, PASSWORD_DEFAULT), $id]);
            }
            $this->db->commit();
            error_log("Équipe : {$action}, utilisateur {$id}, responsable {$actor}");
            return $secret;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if ($error instanceof PDOException && ($error->errorInfo[1] ?? null) === 1062) {
                throw new DomainException('Cette adresse e-mail est déjà utilisée.');
            }
            throw $error;
        }
    }

    private function roleId(string $code): int
    {
        $query = $this->db->prepare('SELECT r.id,p.code FROM roles r JOIN role_permissions rp ON r.id=rp.role_id
            JOIN permissions p ON p.id=rp.permission_id WHERE r.code=?');
        $query->execute([$code]);
        $rows = $query->fetchAll();
        $expected = ['admin.access', ...self::ROLES[$code][1]];
        $actual = array_column($rows, 'code');
        sort($actual);
        sort($expected);
        if ($actual !== $expected) {
            throw new DomainException('Les permissions de cette fonction doivent être vérifiées.');
        }
        return (int) $rows[0]['id'];
    }
}
