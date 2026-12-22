<?php
use App\Auth\Team;

$e = $adminEscape;
$input = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
?>
<?php if ($error): ?><p class="form-message" role="alert"><?= $e($error) ?></p><?php endif; ?>
<?php if ($notice): ?>
    <section class="catalogue-success" role="status">
        <strong><?= $e($notice) ?></strong>
        <?php if ($secret !== null): ?>
            <p>Voici le mot de passe de connexion. Il ne sera affiché qu’une fois.</p>
            <code class="team-secret"><?= $e($secret) ?></code>
            <p>Transmettez-le en privé au membre et demandez-lui de le changer dans « Mon profil ».</p>
            <a class="text-link" href="<?= $base ?>">Fermer et revenir à la liste</a>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php if ($create || $editing): ?>
    <div class="panel-heading">
        <h2><?= $create ? 'Ajouter un membre' : $e($editing['display_name']) ?></h2>
        <a class="text-link" href="<?= $base ?>">Retour à l’équipe</a>
    </div>
    <form action="<?= $base ?>" method="post" class="admin-card catalogue-form team-form">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <?php if ($create): ?>
            <div class="catalogue-form-row">
                <label>Nom et prénom
                    <input class="field-input" name="name" value="<?= $e($input('name')) ?>" maxlength="150" required autocomplete="off">
                </label>
                <label>Adresse e-mail de connexion
                    <input type="email" class="field-input" name="email" value="<?= $e($input('email')) ?>" maxlength="254" required autocomplete="off">
                </label>
            </div>
        <?php else: ?>
            <input type="hidden" name="member" value="<?= (int) $editing['id'] ?>">
            <p><?= $e($editing['email']) ?> · <?= $e(Team::ROLES[$editing['code']][0]) ?></p>
        <?php endif; ?>
        <?php if ($create || !$editing['disabled_at']): ?>
            <fieldset class="team-options">
                <legend>Fonction et accès autorisés</legend>
                <p>Chacun peut modifier son profil. Seul le super-administrateur gère les comptes de l’équipe.</p>
                <div>
                    <?php foreach (Team::ROLES as $code => [$label, $rights]): ?>
                        <label>
                            <input type="radio" name="role" value="<?= $e($code) ?>" required
                                <?= ($input('role') ?: ($editing['code'] ?? '')) === $code ? 'checked' : '' ?>>
                            <span><strong><?= $e($label) ?></strong>
                                <small><?= $e(implode(' · ', array_map(static fn ($right) => Team::MODULES[$right], $rights))) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        <?php else: ?>
            <p>Ce compte est suspendu. La réactivation conserve sa fonction et génère un nouveau mot de passe.</p>
        <?php endif; ?>
        <label class="team-password">Votre mot de passe de super-administrateur
            <input type="password" class="field-input" name="current_password" autocomplete="current-password" required>
        </label>
        <?php if ($create): ?>
            <p class="catalogue-note">Un mot de passe sera généré et affiché après la création. Aucun e-mail ne sera envoyé.</p>
            <button class="action action-primary" name="action" value="create"><?= $icon('plus') ?> Créer le compte</button>
        <?php elseif ($editing['disabled_at']): ?>
            <button class="action action-primary" name="action" value="enable">Réactiver le compte</button>
        <?php else: ?>
            <div class="page-actions">
                <button class="action action-primary" name="action" value="assign">Enregistrer la fonction</button>
                <button class="action action-outline" name="action" value="reset">Réinitialiser le mot de passe</button>
                <button class="action action-outline" name="action" value="disable">Suspendre l’accès</button>
            </div>
        <?php endif; ?>
    </form>
<?php else: ?>
    <div class="team-heading panel-heading">
        <div><h2>Membres de l’équipe</h2><p>Vous seul pouvez créer des comptes et gérer leurs accès.</p></div>
        <a class="action action-primary" href="<?= $base ?>&amp;new=1"><?= $icon('plus') ?> Ajouter un membre</a>
    </div>
    <ul class="admin-card team-list" role="list">
        <?php foreach ($members as $member): ?>
            <?php $mine = (int) $member['id'] === $userId; ?>
            <li>
                <div class="team-person">
                    <span class="avatar" aria-hidden="true"><?= $e($initials($member['display_name'])) ?></span>
                    <div><strong><?= $e($member['display_name']) ?><?= $mine ? ' (vous)' : '' ?></strong>
                        <small><?= $e($member['email']) ?></small></div>
                </div>
                <span><?= $e($mine ? 'Super-administrateur' : (Team::ROLES[$member['code']][0] ?? $member['code'])) ?></span>
                <?= $member['disabled_at'] ? $badge('disabled', 'Suspendu') : $badge('active', 'Actif') ?>
                <?php if ($mine): ?>
                    <a class="text-link" href="/index.php?route=admin-profil">Mon profil</a>
                <?php elseif (isset(Team::ROLES[$member['code']])): ?>
                    <a class="text-link" href="<?= $base ?>&amp;id=<?= (int) $member['id'] ?>">Gérer<span class="visually-hidden"> les accès de <?= $e($member['display_name']) ?></span><?= $icon('chevron-right') ?></a>
                <?php else: ?>
                    <span>Compte existant</span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
