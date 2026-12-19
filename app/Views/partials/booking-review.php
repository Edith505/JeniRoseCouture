<?php use App\Requests\RequestInput; ?>
<section class="review">
    <p class="eyebrow">Dernière étape</p>
    <h2>Vérifiez votre rendez-vous</h2>
    <p>Le créneau sera réservé lors de votre confirmation, sous réserve de disponibilité.</p>
    <dl class="request-summary">
        <dt>Prestation</dt><dd><?= $escape($selected['name']) ?></dd>
        <dt>Date et heure</dt><dd><?= $escape(RequestInput::label($review['starts_utc'])) ?>, heure de Paris</dd>
        <dt>Lieu</dt><dd><?= $review['mode'] === 'home' ? 'À domicile' : 'En atelier' ?> · <?= $escape($review['location']) ?></dd>
        <dt>Contact</dt><dd><?= $value('name') ?> · <?= $value('email') ?></dd>
        <?php if ($value('phone') !== ''): ?><dt>Téléphone</dt><dd><?= $value('phone') ?></dd><?php endif; ?>
        <?php if ($value('preference') !== ''): ?><dt>Préférences</dt><dd><?= $value('preference') ?></dd><?php endif; ?>
        <?php if ($value('notes') !== ''): ?><dt>Informations</dt><dd><?= $value('notes') ?></dd><?php endif; ?>
    </dl>
    <p class="request-privacy">La confirmation réserve le créneau. <a href="<?= $publicBase ?>/confidentialite">Vos données et vos droits</a>.</p>
    <form method="post" class="request-buttons" action="<?= $escape($formPath) ?>">
        <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
        <input type="hidden" name="review_key" value="<?= $escape($reviewKey) ?>">
        <a class="text-link" href="<?= $escape($automaticUrl . '&edit=1') ?>">Modifier</a>
        <button class="action action-primary" type="submit" name="intent" value="confirm">Confirmer ce rendez-vous</button>
    </form>
</section>
