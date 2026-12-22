<?php
$endpoint = '/index.php?route=admin-profil';
$token = '<input type="hidden" name="csrf" value="' . $adminEscape($csrf) . '">';
?>
<?php if ($message): ?><p class="catalogue-success" role="status"><?= $adminEscape($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="form-message" role="alert"><?= $adminEscape($error) ?></p><?php endif; ?>

<section class="admin-card account-identity" aria-label="Votre compte">
    <?php if ($navigation['hasAvatar']): ?>
        <img class="avatar" src="/index.php?route=admin-avatar" alt="Votre photo de profil" width="92" height="92">
    <?php else: ?>
        <span class="avatar" aria-hidden="true"><?= $adminEscape($initials($adminName)) ?></span>
    <?php endif; ?>
    <div>
        <h2><?= $adminEscape($adminName) ?></h2>
        <p><?= $adminEscape($email) ?></p>
    </div>
    <?php if ($navigation['hasAvatar'] === null): ?>
        <p class="catalogue-note">La photo de profil sera disponible après l’installation de la migration 009.</p>
    <?php else: ?>
        <form method="post" action="<?= $endpoint ?>" enctype="multipart/form-data" class="avatar-form">
            <?= $token ?>
            <label>Photo de profil
                <input class="field-input" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required aria-describedby="photo-limit">
            </label>
            <p id="photo-limit" class="catalogue-note">JPEG, PNG ou WebP · 2 Mio maximum</p>
            <div class="page-actions">
                <button class="action action-outline" name="action" value="avatar">Enregistrer la photo</button>
                <?php if ($navigation['hasAvatar']): ?>
                    <button class="text-link" name="action" value="remove" formnovalidate>Supprimer la photo</button>
                <?php endif; ?>
            </div>
        </form>
    <?php endif; ?>
</section>

<div class="account-grid">
    <section class="admin-card">
        <h2><?= $icon('users') ?> Informations personnelles</h2>
        <form class="catalogue-form" method="post" action="<?= $endpoint ?>">
            <?= $token ?>
            <label>Nom affiché
                <input class="field-input" name="display_name" autocomplete="name" maxlength="150" value="<?= $adminEscape($adminName) ?>" required>
            </label>
            <button class="action action-primary" name="action" value="name">Enregistrer le nom</button>
        </form>
        <form class="catalogue-form" method="post" action="<?= $endpoint ?>">
            <?= $token ?>
            <label>Adresse e-mail de connexion
                <input class="field-input" type="email" name="email" autocomplete="username" maxlength="254" value="<?= $adminEscape($email) ?>" required>
            </label>
            <label>Mot de passe actuel
                <input class="field-input" type="password" name="current_password" autocomplete="current-password" required>
            </label>
            <button class="action action-primary" name="action" value="email">Modifier l’adresse e-mail</button>
        </form>
    </section>
    <section class="admin-card">
        <h2><?= $icon('settings') ?> Sécurité du compte</h2>
        <form class="catalogue-form" method="post" action="<?= $endpoint ?>">
            <?= $token ?>
            <input type="hidden" name="username" autocomplete="username" value="<?= $adminEscape($email) ?>">
            <label>Mot de passe actuel
                <input class="field-input" type="password" name="current_password" autocomplete="current-password" required>
            </label>
            <label>Nouveau mot de passe
                <input class="field-input" type="password" name="new_password" autocomplete="new-password" aria-describedby="password-help" required>
            </label>
            <p class="catalogue-note" id="password-help">14 à 72 octets. Les caractères accentués peuvent compter pour plusieurs octets.</p>
            <label>Confirmer le nouveau mot de passe
                <input class="field-input" type="password" name="confirmation" autocomplete="new-password" required>
            </label>
            <button class="action action-primary" name="action" value="password">Modifier le mot de passe</button>
        </form>
        <p class="catalogue-note">Si vous changez votre adresse e-mail ou votre mot de passe, vos autres sessions seront déconnectées.</p>
    </section>
</div>
