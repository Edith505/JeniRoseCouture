<?php $bodyClass ??= 'public-site'; ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/atelier.css">
    <?php if ($bodyClass === 'public-site'): ?>
        <link rel="stylesheet" href="/assets/css/public.css">
        <script src="/assets/js/public.js" defer></script>
        <?php if (in_array($activePage ?? '', ['/reservation', '/devis'], true)): ?>
            <link rel="stylesheet" href="/assets/css/requests.css">
            <script src="/assets/js/requests.js" defer></script>
        <?php endif; ?>
    <?php endif; ?>
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
<a class="skip-link" href="#contenu">Aller au contenu</a>
