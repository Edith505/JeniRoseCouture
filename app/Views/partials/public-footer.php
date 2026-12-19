<footer class="site-footer">
    <div class="site-width footer-inner">
        <div class="footer-brand">
            <?php require __DIR__ . '/brand.php'; ?>
            <p>Marseille et Pertuis</p>
        </div>
        <nav class="footer-nav" aria-label="Découvrir Jeni Rose Couture">
            <a href="<?= $publicBase ?>/a-propos">À propos</a>
            <a href="<?= $publicBase ?>/prestations">Prestations</a>
            <a href="<?= $publicBase ?>/tarifs">Tarifs</a>
            <a href="<?= $publicBase ?>/galerie">Galerie</a>
        </nav>
        <nav class="footer-nav" aria-label="Informations pratiques">
            <a href="<?= $publicBase ?>/reservation">Prendre rendez-vous</a>
            <a href="<?= $publicBase ?>/devis">Demander un devis</a>
            <a href="<?= $publicBase ?>/contact">Contact</a>
            <a href="<?= $publicBase ?>/faq">FAQ</a>
        </nav>
        <nav class="footer-nav" aria-label="Informations légales">
            <?php require __DIR__ . '/legal-links.php'; ?>
        </nav>
    </div>
    <div class="footer-base">
        <div class="site-width"><small>© <?= date('Y') ?> Jeni Rose Couture</small><a href="#haut">Retour en haut ↑</a></div>
    </div>
</footer>
