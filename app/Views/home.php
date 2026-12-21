<?php
$activePage = '/';
$title = 'Jeni Rose Couture | Création sur mesure et retouches à Marseille et Pertuis';
require __DIR__ . '/partials/document-start.php';
require __DIR__ . '/partials/public-header.php';
?>
<main id="contenu" tabindex="-1">
    <section class="showcase" aria-labelledby="accueil-titre">
        <div class="site-width showcase-grid">
            <div class="hero">
                <div class="hero-copy">
                    <p class="eyebrow">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                        Marseille &amp; Pertuis
                    </p>
                    <h1 id="accueil-titre">La couture<br><em>à votre mesure.</em></h1>
                    <p class="hero-description">Créations sur mesure, retouches et entretien de vos vêtements.</p>
                    <a class="action" href="<?= $publicBase ?>/prestations">Découvrir nos prestations <span aria-hidden="true">→</span></a>
                </div>
                <div class="hero-scene" aria-label="Illustrations de l’univers de la couture" role="group">
                    <picture class="hero-visual">
                        <source media="(max-width: 760px)" srcset="/assets/images/atelier-hero-mobile.webp">
                        <img src="/assets/images/atelier-hero.webp" width="1120" height="900" fetchpriority="high"
                            alt="Illustration d’une robe rose drapée à la main sur un mannequin">
                    </picture>
                    <div class="scene-controls" hidden>
                        <button type="button" aria-label="Illustration précédente" data-step="-1">←</button>
                        <span aria-live="polite" aria-atomic="true"></span>
                        <button type="button" aria-label="Illustration suivante" data-step="1">→</button>
                    </div>
                </div>
            </div>
            <a class="quote-feature" href="<?= $publicBase ?>/devis">
                <span>Un projet en tête ?</span>
                <strong>Votre devis <br>en ligne</strong>
                <span class="action">Demander un devis <span aria-hidden="true">↗</span></span>
                <img src="/assets/images/galerie-matieres-480.webp" width="480" height="320" alt="">
            </a>
            <nav class="shortcuts" aria-label="Accès rapides">
                <a href="<?= $publicBase ?>/tarifs">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h9l9 9a2 2 0 0 1 0 3l-6 6a2 2 0 0 1-3 0l-9-9Z"/><circle cx="8" cy="8" r="1.5"/></svg>
                    <span>Nos tarifs<small>Consulter les prix</small></span>
                </a>
                <a href="<?= $publicBase ?>/reservation">
                    <?php require __DIR__ . '/partials/calendar.php'; ?>
                    <span>Rendez-vous<small>Réserver un créneau</small></span>
                </a>
                <a href="<?= $publicBase ?>/contact">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.5 11.5a9.5 9.5 0 0 1-13.7 8.6L2.5 22l1.6-5.3a9.5 9.5 0 1 1 17.4-5.2Z"/><path d="M8 10h8m-8 4h5"/></svg>
                    <span>Contact<small>Écrire à l’atelier</small></span>
                </a>
            </nav>
        </div>
    </section>

    <section class="section site-width home-services" aria-labelledby="prestations-titre">
        <header class="section-heading">
            <h2 id="prestations-titre">Nos prestations</h2>
            <a class="text-link" href="<?= $publicBase ?>/prestations">Toutes les prestations <span aria-hidden="true">→</span></a>
        </header>
        <?php require __DIR__ . '/partials/service-list.php'; ?>
    </section>

    <?php if ($atelier && !$atelier['is_demo']): ?>
        <section class="atelier-section" aria-labelledby="atelier-titre">
            <div class="site-width section atelier-intro">
                <?php if ($atelier['has_portrait']): ?>
                    <img src="<?= $publicBase ?>/a-propos/photo/portrait" width="480" height="480" loading="lazy" decoding="async"
                        alt="Portrait de <?= htmlspecialchars($atelier['display_name'], ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <div>
                    <p class="eyebrow">L’atelier</p>
                    <h2 id="atelier-titre"><?= htmlspecialchars($atelier['headline'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <?php if ($storyIntro !== ''): ?>
                        <p><?= htmlspecialchars($storyIntro, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <?php if ($skills !== []): ?>
                        <p class="expertise"><?= htmlspecialchars(implode(' · ', $skills), ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <a class="text-link" href="<?= $publicBase ?>/a-propos">Découvrir l’atelier <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="section site-width" aria-labelledby="galerie-titre">
        <header class="section-heading">
            <h2 id="galerie-titre">Dans le détail</h2>
            <a class="text-link" href="<?= $publicBase ?>/galerie">Voir la galerie <span aria-hidden="true">→</span></a>
        </header>
        <?php require __DIR__ . '/pages/galerie.php'; ?>
    </section>

    <section class="section site-width process" aria-labelledby="etapes">
        <h2 id="etapes">Comment ça marche ?</h2>
        <ol>
            <li><h3>Décrivez votre besoin</h3><p>Choisissez une prestation ou joignez des photos de votre pièce à une demande de devis.</p></li>
            <li><h3>Échangez avec l’atelier</h3><p>Réservez un créneau disponible ou attendez notre réponse pour convenir d’un rendez-vous ou d’un tarif.</p></li>
            <li><h3>Validez les détails</h3><p>Avant le premier point, nous convenons ensemble des ajustements, du prix et du délai.</p></li>
        </ol>
    </section>
    <section class="section project-invite">
        <h2>Un projet de couture en tête ?</h2>
        <?php require __DIR__ . '/partials/project-actions.php'; ?>
    </section>
</main>
<?php require __DIR__ . '/partials/public-footer.php'; ?>
</body>
</html>
