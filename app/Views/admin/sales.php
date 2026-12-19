<?php
use App\Sales\Money;
use App\Sales\Sales;

$escape = static fn (mixed $value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
$value = static fn (string $key, string $default = ''): string => $escape($values[$key] ?? $default);
?>
<div class="catalogue-toolbar">
    <h2><?= $clientPage ? 'Fiches clients' : 'Suivi des commandes' ?></h2>
    <?php if (!$editing): ?>
        <a class="action action-primary" href="<?= $escape($base . '&new=1') ?>"><?= $icon('plus') ?> <?= $clientPage ? 'Ajouter un client' : 'Créer une commande' ?></a>
    <?php endif; ?>
</div>
<?php if ($success): ?><p class="catalogue-success" role="status">Changements enregistrés.</p><?php endif; ?>
<?php if ($error !== null): ?><p class="form-message" role="alert"><?= $escape($error) ?></p><?php endif; ?>

<?php if ($editing): ?>
    <p><a class="text-link" href="<?= $escape($base) ?>">Retour à la liste</a></p>
    <?php require __DIR__ . ($clientPage ? '/client-form.php' : '/order-form.php'); ?>
<?php else: ?>
    <form class="request-filter" action="/index.php" method="get">
        <input type="hidden" name="route" value="<?= $escape($route) ?>">
        <label>Recherche
            <input class="field-input" name="search" type="search" maxlength="100" value="<?= $escape($search) ?>"
                placeholder="<?= $clientPage ? 'Nom, e-mail ou téléphone' : 'Nom du client ou n° de commande' ?>">
        </label>
        <label>Statut
            <select class="field-input" name="status">
                <?php $statuses = $clientPage ? ['active' => 'Actifs', 'archived' => 'Archivés', 'all' => 'Tous'] : ['' => 'Tous'] + Sales::STATES; ?>
                <?php foreach ($statuses as $status => $label): ?>
                    <option value="<?= $escape($status) ?>" <?= $filter === $status ? 'selected' : '' ?>><?= $escape($label) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="action action-outline" type="submit">Filtrer</button>
    </form>
    <?php if ($rows === []): ?>
        <p class="empty-state"><?= $icon('users') ?><?= $clientPage ? 'Aucun client pour ce filtre.' : 'Aucune commande pour ce filtre.' ?></p>
    <?php else: ?>
        <div class="catalogue-table-wrap" tabindex="0" role="region" aria-label="<?= $clientPage ? 'Clients' : 'Commandes' ?>">
            <table class="catalogue-table" data-paginate>
                <thead><tr>
                    <?php if ($clientPage): ?>
                        <th>Client</th><th>Adresse e-mail</th><th>Téléphone</th>
                    <?php else: ?>
                        <th>Commande</th><th>Client</th><th>Livraison</th><th class="amount">Montant</th>
                    <?php endif; ?>
                    <th>Statut</th><th>Action</th>
                </tr></thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php if ($clientPage): ?>
                                <th scope="row"><span class="person"><span class="avatar"><?= $escape($initials($row['name'])) ?></span><?= $escape($row['name']) ?></span></th>
                                <td><?= $escape($row['email']) ?></td>
                                <td><?= $escape($row['phone'] ?: 'Non renseigné') ?></td>
                                <td><?= $row['archived_at'] === null ? $badge('active', 'Active') : $badge('archived', 'Archivée') ?></td>
                            <?php else: ?>
                                <th scope="row">N° <?= (int) $row['id'] ?></th>
                                <td><?= $escape($row['client_name']) ?></td>
                                <td><?= $escape($row['due_on'] ?: 'À définir') ?></td>
                                <td class="amount"><?= $escape(Money::label($row['total_amount'])) ?></td>
                                <td><?= $badge($row['status'], Sales::STATES[$row['status']]) ?></td>
                            <?php endif; ?>
                            <td><a class="text-link" href="<?= $escape($base . '&id=' . $row['id']) ?>">Ouvrir <?= $icon('chevron-right') ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php endif; ?>
