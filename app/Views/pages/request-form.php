<?php
use App\Requests\RequestInput;

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$value = static fn (string $key): string => $escape($values[$key] ?? '');
$invalid = static fn (string $field): string => $invalidField === $field
    ? 'aria-invalid="true" aria-describedby="request-error"' : '';
$serviceParam = $selected ? rawurlencode($selected['slug']) : '';
$manualUrl = \App\Http\PublicSite::prefix() . '/reservation' . ($selected ? '?service=' . $serviceParam : '');
if ($automatic && $selected && $pending && $values && $pending['service'] === (int) $selected['id']) {
    $manualUrl .= '&edit=1';
}
$automaticUrl = \App\Http\PublicSite::prefix() . '/reservation?mode=automatic' . ($selected ? '&service=' . $serviceParam : '');
require dirname(__DIR__) . '/partials/document-start.php';
require dirname(__DIR__) . '/partials/public-header.php';
?>
<main id="contenu" class="request-page" tabindex="-1">
    <div class="site-width request-layout">
        <header class="request-intro">
            <p class="eyebrow">Marseille &amp; Pertuis</p>
            <h1><?= $quote ? 'Demander <em>un devis</em>' : 'Prendre <em>rendez-vous</em>' ?></h1>
            <p><?= $quote
                ? 'Décrivez votre pièce et les détails qui comptent pour vous. Une photo peut nous aider à comprendre la coupe ou la finition souhaitée.'
                : 'Indiquez vos disponibilités à l’atelier ou choisissez directement un créneau pour votre prestation.' ?></p>
            <img src="/assets/images/<?= $quote ? 'galerie-matieres' : 'galerie-geste' ?>.webp" width="960" height="640" loading="lazy" decoding="async" alt="">
            <a class="text-link" href="<?= $publicBase ?>/<?= $quote ? 'reservation' : 'devis' ?><?= $selected ? '?service=' . $serviceParam : '' ?>">
                <?= $quote ? 'Prendre rendez-vous' : 'Demander un devis' ?> <span aria-hidden="true">→</span>
            </a>
        </header>

        <div class="request-panel">
            <?php if ($done): ?>
                <section class="request-success" role="status">
                    <span aria-hidden="true">✓</span>
                    <?php if ($automatic): ?>
                        <h2>Votre rendez-vous est confirmé</h2>
                        <p><?= is_string($confirmedTime)
                            ? 'Votre créneau du ' . $escape(RequestInput::label($confirmedTime)) . ' est réservé (heure de Paris).'
                            : 'Votre créneau est réservé.' ?></p>
                    <?php elseif ($quote): ?>
                        <h2>Votre demande de devis est enregistrée</h2>
                        <p>L’atelier examinera votre projet et pourra vous joindre selon votre préférence de contact.</p>
                    <?php else: ?>
                        <h2>Votre demande de rendez-vous est enregistrée</h2>
                        <p>La date reste à convenir. Attendez la confirmation de l’atelier avant de vous déplacer.</p>
                    <?php endif; ?>
                    <a class="action action-primary" href="/">Retour à l’accueil</a>
                    <a class="text-link" href="<?= $escape($formPath) ?>">Faire une autre demande</a>
                </section>
            <?php else: ?>
                <?php if ($message !== null): ?>
                    <p class="form-message" id="request-error" role="alert" tabindex="-1" autofocus><?= $escape($message) ?></p>
                <?php endif; ?>
                <?php if ($review !== null): ?>
                    <?php require dirname(__DIR__) . '/partials/booking-review.php'; ?>
                <?php elseif ($services === []): ?>
                    <p>Aucune prestation disponible pour le moment.</p>
                    <a class="text-link" href="<?= $publicBase ?>/contact">Consulter la page Contact</a>
                <?php else: ?>
                    <?php if (!$quote): ?>
                        <nav class="booking-options" aria-label="Mode de rendez-vous">
                            <a href="<?= $escape($manualUrl) ?>" <?= !$automatic ? 'aria-current="page"' : '' ?>>Faire une demande</a>
                            <a href="<?= $escape($automaticUrl) ?>" <?= $automatic ? 'aria-current="page"' : '' ?>>Choisir un créneau</a>
                        </nav>
                    <?php endif; ?>
                    <?php if ($automatic && !$selected): ?>
                        <form method="get" class="request-fields" action="<?= $publicBase ?>/reservation">
                            <input type="hidden" name="mode" value="automatic">
                            <h2>Quelle prestation souhaitez-vous ?</h2>
                            <?php require dirname(__DIR__) . '/partials/request-service.php'; ?>
                            <button class="action action-primary" type="submit">Voir les disponibilités <span aria-hidden="true">→</span></button>
                        </form>
                    <?php else: ?>
                        <?php if ($automatic): ?>
                            <div class="selected-service">
                                <strong><?= $escape($selected['name']) ?></strong>
                                <a href="<?= $publicBase ?>/reservation?mode=automatic">Changer</a>
                            </div>
                        <?php endif; ?>
                        <?php if ($automatic && !$slots): ?>
                            <section class="no-slots">
                                <h2>Aucun créneau en ligne</h2>
                                <p>Indiquez vos disponibilités pour convenir d’une date avec l’atelier.</p>
                                <a class="action action-primary" href="<?= $escape($manualUrl) ?>">Demander un rendez-vous</a>
                            </section>
                        <?php else: ?>
                            <?php require dirname(__DIR__) . '/partials/request-fields.php'; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require dirname(__DIR__) . '/partials/public-footer.php'; ?>
</body>
</html>
