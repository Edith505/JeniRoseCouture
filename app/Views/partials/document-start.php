<?php
$bodyClass ??= 'public-site';
$publicBase = \App\Http\PublicSite::prefix();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
    <?php if ($bodyClass === 'public-site'): ?>
        <?php require __DIR__ . '/metadata.php'; ?>
    <?php else: ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <?php if ($bodyClass === 'public-site'): ?>
        <link rel="stylesheet" href="/assets/css/atelier.css">
        <link rel="stylesheet" href="/assets/css/public.css">
        <script src="/assets/js/public.js" defer></script>
        <?php if (in_array($activePage ?? '', ['/', '/galerie'], true)): ?>
            <script src="/assets/js/gallery.js" defer></script>
        <?php endif; ?>
        <?php if (in_array($activePage ?? '', ['/reservation', '/devis'], true)): ?>
            <link rel="stylesheet" href="/assets/css/requests.css">
            <script src="/assets/js/requests.js" defer></script>
        <?php endif; ?>
    <?php else: ?>
        <link rel="stylesheet" href="/assets/css/admin.css">
        <?php if ($bodyClass === 'admin-page'): ?>
            <script defer src="/assets/js/admin.js" nonce="<?= htmlspecialchars($navigation['nonce'], ENT_QUOTES, 'UTF-8') ?>"></script>
        <?php endif; ?>
    <?php endif; ?>
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
<a class="skip-link" href="#contenu">Aller au contenu</a>
