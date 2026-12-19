<?php
$illustrations = [
    ['galerie-geste', 'Points cousus à la main sur un tissu clair'],
    ['galerie-matieres', 'Étoffes, bobines et dé de couture'],
    ['atelier-lumiere', 'Mannequin et mètre ruban dans un atelier lumineux'],
    ['service-reparation', 'Détail d’une réparation textile'],
    ['atelier-hero', 'Drapé d’une robe rose sur un mannequin'],
];
if ($activePage === '/') {
    $illustrations = array_slice($illustrations, 0, 3);
}
?>
<div class="gallery-grid">
    <?php foreach ($illustrations as [$image, $caption]): ?>
        <a href="/assets/images/<?= $image ?>.webp" aria-label="Agrandir la photo : <?= $caption ?>">
            <img src="/assets/images/<?= $image ?>.webp" alt="<?= $caption ?>" loading="lazy" decoding="async">
            <span aria-hidden="true">⤢</span>
        </a>
    <?php endforeach; ?>
</div>
<p class="gallery-note">Images d’illustration générées pour évoquer l’univers de la couture.</p>
<dialog class="photo-viewer" aria-label="Galerie d’illustrations">
    <button type="button" class="viewer-close" aria-label="Fermer la galerie" autofocus>×</button>
    <img alt="">
    <div>
        <button type="button" data-step="-1" aria-label="Photo précédente">←</button>
        <p aria-live="polite"></p>
        <button type="button" data-step="1" aria-label="Photo suivante">→</button>
    </div>
</dialog>
