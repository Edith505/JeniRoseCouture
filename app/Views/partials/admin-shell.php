<?php
$bodyClass = 'admin-page';
require __DIR__ . '/document-start.php';

$adminEscape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
$icon = static fn (string $name): string => '<svg class="icon" aria-hidden="true"><use href="/assets/admin-icons.svg#'
    . $adminEscape($name) . '"></use></svg>';
$badge = static function (string $state, string $text) use ($adminEscape): string {
    $tone = match ($state) {
        'active', 'confirmed', 'accepted', 'completed', 'delivered', 'paid', 'published', 'sent' => 'green',
        'pending', 'new', 'received', 'unpaid', 'partial' => 'amber',
        'review', 'proposed', 'in_progress', 'sending' => 'blue',
        'failed', 'cancelled', 'declined', 'expired' => 'red',
        default => 'neutral',
    };
    return '<span class="status ' . $tone . '">' . $adminEscape($text) . '</span>';
};
$current = in_array($activeAdminPage, ['requests', 'finance'], true) ? $view : $activeAdminPage;
$sections = [
    'Vue d’ensemble' => ['overview' => ['layout-dashboard', 'Tableau de bord', 'admin']],
];
if ($requestNavigation) {
    $sections['Gestion de l’atelier']['appointments'] = ['calendar-days', 'Rendez-vous', 'admin-demandes&view=appointments'];
    $sections['Gestion de l’atelier']['quotes'] = ['file-text', 'Demandes de devis', 'admin-demandes&view=quotes'];
}
if ($salesNavigation) {
    $sections['Gestion de l’atelier']['clients'] = ['users', 'Clients', 'admin-clients'];
    $sections['Gestion de l’atelier']['orders'] = ['shopping-bag', 'Commandes', 'admin-commandes'];
}
if ($catalogueNavigation) {
    $sections['Gestion de l’atelier']['catalogue'] = ['scissors', 'Prestations et tarifs', 'admin-catalogue'];
}
if ($requestNavigation) {
    $sections['Gestion de l’atelier']['agenda'] = ['calendar-range', 'Planning', 'admin-demandes&view=agenda'];
}
if ($financeNavigation) {
    $sections['Finances'] = [
        'invoices' => ['receipt', 'Factures et avoirs', 'admin-finances&view=invoices'],
        'payments' => ['credit-card', 'Paiements', 'admin-finances&view=payments'],
        'expenses' => ['wallet', 'Dépenses', 'admin-finances&view=expenses'],
        'reports' => ['chart-no-axes-combined', 'Rapports', 'admin-finances&view=reports'],
        'profile' => ['settings', 'Profil de facturation', 'admin-finances&view=profile'],
    ];
}
if ($aboutNavigation) {
    $sections['Contenu du site']['about'] = ['panels-top-left', 'À propos', 'admin-a-propos'];
}
if ($navigation['team']) {
    $sections['Administration']['team'] = ['users', 'Mon équipe', 'admin-equipe'];
}
if ($notificationsNavigation) {
    $sections['Administration']['notifications'] = ['bell', 'Notifications', 'admin-notifications'];
}
$pageTitle = match ($activeAdminPage) {
    'overview' => 'Tableau de bord',
    'catalogue' => $heading ?? 'Prestations et tarifs',
    'about' => isset($kind) ? \App\About\AboutContent::KINDS[$kind] : explode(' | ', $title)[0],
    default => explode(' | ', $title)[0],
};
$subtitle = match ($current) {
    'team' => 'Membres de l’atelier et droits d’accès',
    'account' => 'Vos informations personnelles et votre sécurité',
    'overview' => 'Suivez l’activité de votre atelier',
    'appointments' => 'Demandes, confirmations et suivi des rendez-vous',
    'quotes' => 'Projets, réponses et suivi des devis',
    'agenda' => 'Disponibilités et fermetures en heure de Paris',
    'catalogue' => 'Gérez le catalogue et les tarifs du site',
    'clients' => 'Coordonnées et historique des clients',
    'orders' => 'Suivi des commandes et des livraisons',
    'notifications' => 'Suivi de la file d’envoi des e-mails',
    'about' => 'Contenu et publication de la page À propos',
    'invoices' => 'Émission et historique des documents',
    'payments' => 'Encaissements et remboursements',
    'expenses' => 'Catégories et dépenses de l’atelier',
    'profile' => 'Informations de l’entreprise sur les factures',
    default => 'Suivi financier de l’atelier',
};
$adminName = $navigation['name'];
$initials = static function (string $name): string {
    $parts = preg_split('/\s+/u', trim($name));
    return mb_strtoupper(mb_substr($parts[0], 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : ''));
};
?>
<div class="admin-shell">
    <aside class="admin-sidebar" id="sidebar" aria-label="Menu de l’atelier">
        <div class="sidebar-top">
            <a class="admin-logo" href="/index.php?route=admin">
                <?php require __DIR__ . '/atelier-mark.php'; ?>
                <strong>Jeni Rose<small>Couture</small></strong>
            </a>
            <button class="icon-button close-menu" type="button" aria-label="Fermer le menu" hidden><?= $icon('x') ?></button>
        </div>
        <nav aria-label="Navigation de l’administration">
            <?php foreach ($sections as $group => $links): ?>
                <h2><?= $adminEscape($group) ?></h2>
                <?php foreach ($links as $navKey => [$symbol, $label, $destination]): ?>
                    <a href="/index.php?route=<?= $adminEscape($destination) ?>" <?= $current === $navKey ? 'aria-current="page"' : '' ?>>
                        <?= $icon($symbol) ?> <?= $adminEscape($label) ?>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </nav>
        <form id="logout" method="post" action="/index.php?route=admin-logout">
            <input type="hidden" name="csrf" value="<?= $adminEscape($csrf) ?>">
            <button type="submit"><?= $icon('log-out') ?> Déconnexion</button>
        </form>
    </aside>
    <div class="drawer-shade" hidden></div>
    <div class="admin-content">
        <header class="admin-bar">
            <button type="button" class="icon-button open-menu" aria-controls="sidebar" aria-expanded="false" aria-label="Ouvrir le menu" hidden><?= $icon('menu') ?></button>
            <div class="page-title">
                <h1><?= $adminEscape($pageTitle) ?></h1>
                <p><?= $adminEscape($subtitle) ?></p>
            </div>
            <a class="site-access icon-button" href="/" aria-label="Voir le site"><?= $icon('external-link') ?><span>Voir le site</span></a>
            <?php if ($notificationsNavigation): ?>
                <a class="icon-button" href="/index.php?route=admin-notifications" aria-label="Notifications" title="Notifications"><?= $icon('bell') ?></a>
            <?php endif; ?>
            <details class="profile-menu">
                <summary>
                    <?php if ($navigation['hasAvatar']): ?>
                        <img class="avatar" src="/index.php?route=admin-avatar" alt="" width="34" height="34">
                    <?php else: ?>
                        <span class="avatar" aria-hidden="true"><?= $adminEscape($initials($adminName)) ?></span>
                    <?php endif; ?>
                    <span class="visually-hidden">Menu de </span>
                    <span class="profile-name"><?= $adminEscape($adminName) ?></span><?= $icon('chevron-down') ?>
                </summary>
                <div class="popover">
                    <strong><?= $adminEscape($adminName) ?></strong>
                    <a href="/index.php?route=admin-profil" <?= $current === 'account' ? 'aria-current="page"' : '' ?>><?= $icon('settings') ?> Mon profil</a>
                    <a href="/"><?= $icon('external-link') ?> Voir le site</a>
                    <button type="submit" form="logout"><?= $icon('log-out') ?> Se déconnecter</button>
                </div>
            </details>
        </header>
        <main id="contenu" tabindex="-1" class="admin-main">
            <?php require $contentView; ?>
        </main>
    </div>
</div>
</body>
</html>
