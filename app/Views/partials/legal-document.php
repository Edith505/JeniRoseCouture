<div class="legal-layout">
    <aside class="legal-menu">
        <p class="eyebrow">Informations légales</p>
        <nav aria-label="Autres informations légales">
            <?php require __DIR__ . '/legal-links.php'; ?>
        </nav>
    </aside>
    <article class="legal-copy prose" aria-label="<?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?>">
        <p class="legal-version">Projet à valider avant publication · Mise à jour du <time datetime="2026-12-19">19 décembre 2026</time></p>
        <nav class="legal-index" aria-label="Sur cette page">
            <?php foreach ($chapters as $anchor => [$chapter]): ?>
                <a href="#<?= $anchor ?>"><?= htmlspecialchars($chapter, ENT_QUOTES, 'UTF-8') ?></a>
            <?php endforeach; ?>
        </nav>
        <?php foreach ($chapters as $anchor => [$chapter, $paragraphs, $pending]): ?>
            <section aria-labelledby="<?= $anchor ?>">
                <h2 id="<?= $anchor ?>" tabindex="-1"><?= htmlspecialchars($chapter, ENT_QUOTES, 'UTF-8') ?></h2>
                <?php foreach ($paragraphs as $paragraph): ?>
                    <?php // Contenu rédactionnel statique, sans saisie utilisateur. ?>
                    <p><?= $paragraph ?></p>
                <?php endforeach; ?>
                <?php if ($pending !== ''): ?>
                    <p class="legal-pending"><strong>À valider avant publication</strong> <?= htmlspecialchars($pending, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </article>
</div>
