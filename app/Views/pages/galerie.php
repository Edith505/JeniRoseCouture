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
    <?php foreach ($illustrations as $position => [$image, $caption]): ?>
        <a href="/assets/images/<?= $image ?>.webp" aria-label="Agrandir la photo : <?= $caption ?>">
            <?php [$width, $height] = match ($image) {
                'atelier-hero' => [1120, 900],
                'atelier-lumiere' => [1440, 768],
                'service-reparation' => [480, 360],
                default => [960, 640],
            }; ?>
            <img src="/assets/images/<?= $image ?>.webp" alt="<?= $caption ?>"
                <?php if ($width > 480): ?>
                    srcset="/assets/images/<?= $image ?>-480.webp 480w, /assets/images/<?= $image ?>.webp <?= $width ?>w"
                    sizes="<?= $position === 4 ? '(min-width: 761px) 86vw, ' : '' ?>(max-width: 760px) <?= $position === 0 ? '90vw' : '44vw' ?>, (max-width: 1500px) 29vw, 432px"
                <?php endif; ?>
                width="<?= $width ?>" height="<?= $height ?>"
                loading="<?= $position === 0 && $activePage === '/galerie' ? 'eager' : 'lazy' ?>" decoding="async">
            <span aria-hidden="true">⤢</span>
        </a>
    <?php endforeach; ?>
</div>
<p class="gallery-note">Images d’illustration générées pour évoquer l’univers de la couture.</p>
<dialog class="photo-viewer" aria-label="Galerie d’illustrations">
    <button type="button" class="viewer-close" aria-label="Fermer la galerie" autofocus>×</button>
    <img width="960" height="640" alt="">
    <div>
        <button type="button" data-step="-1" aria-label="Photo précédente">←</button>
        <p aria-live="polite"></p>
        <button type="button" data-step="1" aria-label="Photo suivante">→</button>
    </div>
</dialog>
