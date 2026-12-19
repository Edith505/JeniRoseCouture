<?php
use App\Http\PublicSite;

$metaEscape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$meta = PublicSite::metadata($activePage ?? '', $title, $intro ?? '', $detailService ?? null);
$title = $meta['title'];
$privateState = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' || !empty($done)
    || !empty($review) || !empty($values) || http_response_code() >= 400;
?>
    <?php if (!$meta['index'] || $privateState): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <?php if ($meta['description'] !== ''): ?>
        <meta name="description" content="<?= $metaEscape($meta['description']) ?>">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:site_name" content="Jeni Rose Couture">
        <meta property="og:title" content="<?= $metaEscape($title) ?>">
        <meta property="og:description" content="<?= $metaEscape($meta['description']) ?>">
    <?php endif; ?>
    <?php if ($meta['canonical'] !== null): ?>
        <link rel="canonical" href="<?= $metaEscape($meta['canonical']) ?>">
        <meta property="og:url" content="<?= $metaEscape($meta['canonical']) ?>">
        <meta property="og:image" content="<?= $metaEscape($meta['image']) ?>">
        <meta property="og:image:alt" content="<?= $metaEscape($detailService['name'] ?? 'Robe drapée sur un mannequin de couture') ?>">
        <?php if ($activePage === '/' && $meta['index']): ?>
            <script type="application/ld+json"><?= json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'Jeni Rose Couture',
                'url' => $meta['canonical'],
                'areaServed' => [['@type' => 'City', 'name' => 'Marseille'], ['@type' => 'City', 'name' => 'Pertuis']],
            ], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) ?></script>
        <?php endif; ?>
    <?php endif; ?>
    <?php if (($activePage ?? '') === '/'): ?>
        <link rel="preload" href="/assets/images/atelier-hero-mobile.webp" as="image" media="(max-width: 760px)" fetchpriority="high">
        <link rel="preload" href="/assets/images/atelier-hero.webp" as="image" media="(width > 760px)" fetchpriority="high">
    <?php endif; ?>
