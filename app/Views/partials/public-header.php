<?php
$navigation = [
    '/' => 'Accueil',
    '/a-propos' => 'À propos',
    '/prestations' => 'Prestations',
    '/tarifs' => 'Tarifs',
    '/galerie' => 'Galerie',
    '/contact' => 'Contact',
];
?>
<header class="site-header" id="haut">
    <div class="site-width header-inner">
        <?php require __DIR__ . '/brand.php'; ?>
        <button class="menu-toggle" type="button" aria-label="Menu" aria-controls="navigation" aria-expanded="false" hidden>
            <span class="menu-lines" aria-hidden="true"></span> Menu
        </button>
        <nav id="navigation" class="public-nav" aria-label="Navigation principale">
            <?php foreach ($navigation as $pagePath => $linkLabel): ?>
                <a href="<?= $pagePath === '/' ? '/' : '/index.php' . $pagePath ?>"
                    <?= $pagePath === ($activePage ?? null) ? 'aria-current="page"' : '' ?>><?= $linkLabel ?></a>
            <?php endforeach; ?>
        </nav>
        <a href="/index.php/reservation" class="action action-primary header-book"
            <?= ($activePage ?? null) === '/reservation' ? 'aria-current="page"' : '' ?>>
            <?php require __DIR__ . '/calendar.php'; ?>
            <span>Prendre rendez-vous</span>
        </a>
    </div>
</header>
