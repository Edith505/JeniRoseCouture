<footer class="site-footer">
    <div class="site-width footer-inner">
        <div class="footer-brand">
            <?php require __DIR__ . '/brand.php'; ?>
            <p>Marseille et Pertuis</p>
        </div>
        <nav class="footer-nav" aria-label="Découvrir Jeni Rose Couture">
            <a href="/index.php/a-propos">À propos</a>
            <a href="/index.php/prestations">Prestations</a>
            <a href="/index.php/tarifs">Tarifs</a>
            <a href="/index.php/galerie">Galerie</a>
        </nav>
        <nav class="footer-nav" aria-label="Informations pratiques">
            <a href="/index.php/reservation">Prendre rendez-vous</a>
            <a href="/index.php/devis">Demander un devis</a>
            <a href="/index.php/contact">Contact</a>
            <a href="/index.php/faq">FAQ</a>
        </nav>
        <nav class="footer-nav" aria-label="Informations légales">
            <?php require __DIR__ . '/legal-links.php'; ?>
        </nav>
    </div>
    <div class="footer-base">
        <div class="site-width"><small>© <?= date('Y') ?> Jeni Rose Couture</small><a href="#haut">Retour en haut ↑</a></div>
    </div>
</footer>
