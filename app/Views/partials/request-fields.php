<?php use App\Requests\RequestInput; ?>
<form class="request-fields" method="post" action="<?= $escape($formPath) ?>" <?= $quote ? 'enctype="multipart/form-data"' : '' ?>>
    <input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
    <div class="request-website" aria-hidden="true">
        <label>Site Web <input name="website" tabindex="-1" autocomplete="off"></label>
    </div>
    <ol class="request-progress" hidden aria-label="Étapes">
        <li><?= $automatic ? 'Créneau' : 'Projet' ?></li>
        <li>Coordonnées</li>
        <li>Vérification</li>
    </ol>
    <section data-step="project">
        <?php if ($automatic): ?>
            <input type="hidden" name="service" value="<?= (int) $selected['id'] ?>">
            <h2 tabindex="-1">Choisissez votre créneau</h2>
            <?php if (count(array_unique(array_column($slots, 'mode'))) > 1): ?>
                <label hidden id="place-filter">Lieu du rendez-vous
                    <select class="field-input">
                        <option value="">Tous les lieux</option>
                        <option value="workshop">En atelier</option>
                        <option value="home">À domicile</option>
                    </select>
                </label>
            <?php endif; ?>
            <fieldset class="slots" <?= $invalid('slot') ?>>
                <legend>Disponibilités en heure de Paris</legend>
                <div>
                    <?php foreach ($slots as $slot): ?>
                        <label data-place="<?= $escape($slot['mode']) ?>">
                            <input type="radio" name="slot" value="<?= (int) $slot['id'] ?>" required
                                <?= (string) $slot['id'] === $value('slot') ? 'checked' : '' ?>>
                            <span><?= $escape(RequestInput::label($slot['starts_utc'])) ?>
                                <small><?= $slot['mode'] === 'home' ? 'À domicile' : 'En atelier' ?> · <?= $escape($slot['location']) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        <?php else: ?>
            <h2 tabindex="-1"><?= $quote ? 'Votre projet' : 'Votre rendez-vous' ?></h2>
            <?php require __DIR__ . '/request-service.php'; ?>
        <?php endif; ?>
        <label><?= $quote ? 'Description du projet' : 'Informations complémentaires' ?>
            <?php if (!$quote): ?><small>(facultatif)</small><?php endif; ?>
            <textarea class="field-input" name="notes" rows="<?= $quote ? 4 : 3 ?>" maxlength="3000"
                placeholder="<?= $quote ? 'Pièce, matière, retouches ou coupe souhaitée…' : 'Une précision sur votre vêtement ou votre projet…' ?>"
                <?= $quote ? 'required' : '' ?> <?= $invalid('notes') ?>><?= $value('notes') ?></textarea>
        </label>
        <label><?= $quote ? 'Préférences et délai souhaité' : ($automatic ? 'Précisions sur le lieu' : 'Disponibilités et commune') ?> <small>(facultatif)</small>
            <input class="field-input" name="preference" maxlength="450" value="<?= $value('preference') ?>" <?= $invalid('preference') ?>>
        </label>
        <?php if ($quote): ?>
            <div class="attachment">
                <label for="photos">Photos de votre pièce <small>(facultatif)</small></label>
                <small id="photo-help">Jusqu’à 3 images JPEG, PNG ou WebP de 2 Mio chacune. Cadrez la pièce seule, sans visage ni document personnel.</small>
                <input class="field-input" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple
                    <?= $invalidField === 'photos' ? 'aria-invalid="true" aria-describedby="photo-help request-error"' : 'aria-describedby="photo-help"' ?>>
                <p class="photo-status" role="status" aria-atomic="true"></p>
                <ul class="photo-previews" aria-label="Aperçu des photos"></ul>
            </div>
        <?php endif; ?>
    </section>
    <section data-step="contact">
        <h2 tabindex="-1">Vos coordonnées</h2>
        <label>Nom et prénom
            <input class="field-input" name="name" value="<?= $value('name') ?>" maxlength="140" autocomplete="name" required <?= $invalid('name') ?>>
        </label>
        <label>Adresse e-mail
            <input class="field-input" type="email" name="email" value="<?= $value('email') ?>" maxlength="254" autocomplete="email" required <?= $invalid('email') ?>>
        </label>
        <?php if ($quote): ?>
            <label>Mode de contact préféré
                <select class="field-input" name="channel" <?= $invalid('channel') ?>>
                    <option value="email">E-mail</option>
                    <option value="phone" <?= $value('channel') === 'phone' ? 'selected' : '' ?>>Téléphone</option>
                </select>
            </label>
        <?php endif; ?>
        <label>Téléphone <small id="phone-hint"><?= $quote ? '(requis pour un rappel)' : '(facultatif)' ?></small>
            <input class="field-input" type="tel" name="phone" aria-describedby="phone-hint<?= $invalidField === 'phone' ? ' request-error' : '' ?>" value="<?= $value('phone') ?>" maxlength="40" autocomplete="tel" <?= $invalidField === 'phone' ? 'aria-invalid="true"' : '' ?>>
        </label>
    </section>
    <?php if (!$automatic): ?>
        <section data-step="summary" hidden>
            <h2 tabindex="-1">Vérifiez votre demande</h2>
            <dl class="request-summary"></dl>
            <p><?= $quote ? 'L’atelier étudiera votre demande avant de proposer un tarif.' : 'L’atelier devra confirmer la date du rendez-vous avec vous.' ?></p>
        </section>
    <?php endif; ?>
    <p class="request-privacy">
        Jeni Rose Couture utilise vos coordonnées et les détails du projet pour <?= $quote ? 'préparer votre devis et vous répondre' : 'organiser votre rendez-vous et vous recontacter' ?>.
        Les champs obligatoires permettent de traiter votre demande.
        <?php if ($quote): ?>Vos photos sont facultatives et restent privées.<?php endif; ?>
        <a href="<?= $publicBase ?>/confidentialite">Utilisation des données et exercice de vos droits</a>.
    </p>
    <div class="request-buttons">
        <button type="button" class="text-link previous" hidden>← Retour</button>
        <button class="action action-primary next" type="button" hidden>Continuer <span aria-hidden="true">→</span></button>
        <button class="action action-primary" type="submit"><?= $automatic ? 'Vérifier le rendez-vous' : ($quote ? 'Envoyer ma demande de devis' : 'Envoyer ma demande') ?></button>
    </div>
</form>
