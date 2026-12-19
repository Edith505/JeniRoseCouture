<?php
use App\Notifications\Outbox;
use App\Requests\RequestInput;

$e = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$errors = ['lease_expired' => 'Délai de traitement dépassé', 'smtp_failed' => 'Échec SMTP',
    'attachment_missing' => 'Pièce jointe introuvable', 'obsolete' => 'Message devenu obsolète'];
?>
<p><strong><?= $e($mode) ?></strong> · <?= count($rows) ?> résultat<?= count($rows) === 1 ? '' : 's' ?> dans les 100 derniers messages du filtre.</p>
<?php if ($saved): ?><p class="catalogue-success" role="status">Changement enregistré.</p><?php endif; ?>
<?php if ($notice !== null): ?><p class="form-message" role="alert"><?= $e($notice) ?></p><?php endif; ?>
<form class="request-filter" method="get" action="/index.php">
    <input type="hidden" name="route" value="admin-notifications">
    <label>Statut
        <select class="field-input" name="status">
            <option value="">Tous les statuts</option>
            <?php foreach (Outbox::STATES as $state => $label): ?>
                <option value="<?= $state ?>" <?= $state === $filter ? 'selected' : '' ?>><?= $e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="action action-outline">Filtrer</button>
</form>
<?php if ($rows === []): ?>
    <p class="empty-state">Aucune notification pour ce filtre.</p>
<?php else: ?>
    <ul class="catalogue-category-list sales-list notification-list" data-paginate role="list">
        <?php foreach ($rows as $row): ?>
            <li>
                <div>
                    <strong><?= $e($row['subject']) ?></strong><br>
                    <span><?= $e($row['recipient']) ?></span>
                </div>
                <div>
                    <?= $badge($row['status'], Outbox::STATES[$row['status']]) ?> · <?= (int) $row['attempts'] ?> tentative(s)<br>
                    <small><?= $e($row['sent_at'] === null ? 'Disponible à partir du ' . RequestInput::label($row['available_at'])
                        : 'Envoyée le ' . RequestInput::label($row['sent_at'])) ?></small>
                    <?php if (isset($errors[$row['error_code']])): ?><br><small><?= $errors[$row['error_code']] ?></small><?php endif; ?>
                </div>
                <?php if (in_array($row['status'], ['pending','failed'], true)): ?>
                    <form class="notification-actions" method="post" action="/index.php?route=admin-notifications">
                        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <?php if ($row['status'] === 'failed'): ?><button class="action action-outline" name="intent" value="retry">Relancer</button><?php endif; ?>
                        <button class="action action-outline" name="intent" value="cancel">Annuler l’envoi</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
