<?php

declare(strict_types=1);

use App\Auth\Team;
use App\Database\Connection;

require dirname(__DIR__) . '/vendor/autoload.php';

$email = trim($argv[1] ?? '');
if (PHP_SAPI !== 'cli' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Indiquez l’adresse du compte administrateur existant.\n");
}
$db = Connection::open();
$db->beginTransaction();
try {
    $db->exec("INSERT INTO permissions (code) VALUES ('users.manage') ON DUPLICATE KEY UPDATE code=permissions.code");
    $roles = Team::ROLES + [Team::OWNER => ['Super-administration', [...array_keys(Team::MODULES), 'users.manage']]];
    foreach ($roles as $code => [, $rights]) {
        $db->prepare('INSERT INTO roles (code) VALUES (?) ON DUPLICATE KEY UPDATE code=roles.code')->execute([$code]);
        $read = $db->prepare('SELECT id FROM roles WHERE code=? FOR UPDATE');
        $read->execute([$code]);
        $roleId = (int) $read->fetchColumn();
        $rights[] = 'admin.access';
        $read = $db->prepare('SELECT p.code FROM permissions p JOIN role_permissions rp ON p.id=rp.permission_id WHERE rp.role_id=?');
        $read->execute([$roleId]);
        $actual = $read->fetchAll(PDO::FETCH_COLUMN);
        if (array_diff($actual, $rights)) {
            throw new RuntimeException('Ce rôle comporte des permissions imprévues.');
        }
        foreach (array_diff($rights, $actual) as $right) {
            $insert = $db->prepare('INSERT INTO role_permissions (role_id,permission_id) SELECT ?,id FROM permissions WHERE code=?');
            $insert->execute([$roleId, $right]);
            if ($insert->rowCount() !== 1) {
                throw new RuntimeException('Installez les permissions 001 à 008.');
            }
        }
    }
    $read = $db->prepare("SELECT u.id FROM users u JOIN roles r ON r.id=u.role_id
        WHERE u.email=? AND u.disabled_at IS NULL AND r.code IN ('admin','super_admin') FOR UPDATE");
    $read->execute([$email]);
    $id = $read->fetchColumn();
    $owners = $db->query("SELECT u.id FROM users u JOIN roles r ON r.id=u.role_id WHERE r.code='super_admin' FOR UPDATE");
    if (!$id || array_diff($owners->fetchAll(PDO::FETCH_COLUMN), [$id])) {
        throw new RuntimeException('Compte administrateur introuvable ou autre super-administrateur déjà désigné.');
    }
    $db->prepare("UPDATE users SET role_id=(SELECT id FROM roles WHERE code='super_admin') WHERE id=?")->execute([$id]);
    $db->commit();
    echo "Gestion de l’équipe activée.\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, get_class($e) === RuntimeException::class ? $e->getMessage()."\n" : "Activation impossible.\n");
    exit(1);
}
