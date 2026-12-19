<?php $headingTag = ($serviceHeading ?? null) === 'h2' ? 'h2' : 'h3'; ?>
<?php if ($services === []): ?>
    <p>Les prestations seront affichées dès leur publication.</p>
<?php else: ?>
    <ul class="service-grid" role="list">
        <?php foreach ($services as $service): ?>
            <?php
            $imageUrl = \App\Catalog\Catalogue::imageUrl($service);
            $slug = rawurlencode($service['slug']);
            $detailUrl = $publicBase . '/prestations/' . $slug;
            $name = htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8');
            ?>
            <li class="service-card">
                <a class="service-detail" href="<?= $detailUrl ?>">
                    <?php if ($imageUrl !== null): ?>
                        <div class="service-photo">
                            <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                                width="480" height="360" loading="<?= $activePage === '/prestations' && $service === $services[0] ? 'eager' : 'lazy' ?>" decoding="async" alt="">
                        </div>
                    <?php endif; ?>
                    <<?= $headingTag ?>><?= $name ?> <span aria-hidden="true">↗</span></<?= $headingTag ?>>
                </a>
                <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php if (!$service['price_is_demo']): ?>
                    <strong><?php require __DIR__ . '/service-price.php'; ?></strong>
                <?php endif; ?>
                <?php if ($service['id'] !== null && $service['action_intent'] === 'appointment'): ?>
                    <a class="text-link" href="<?= $publicBase ?>/reservation?service=<?= $slug ?>" aria-label="Prendre rendez-vous pour <?= $name ?>">Prendre rendez-vous</a>
                <?php elseif ($service['id'] !== null && $service['action_intent'] === 'quote'): ?>
                    <a class="text-link" href="<?= $publicBase ?>/devis?service=<?= $slug ?>" aria-label="Demander un devis pour <?= $name ?>">Demander un devis</a>
                <?php else: ?>
                    <a class="text-link" href="<?= $detailUrl ?>" aria-label="En savoir plus sur <?= $name ?>">En savoir plus</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
