<?php
use App\Finance\InvoiceAmounts;
use App\Finance\Ledger;
use App\Sales\Money;

$e = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$value = static fn (string $key, mixed $default = ''): string => $e($form[$key] ?? $default);
$from = $period->start->format('Y-m-d');
$to = $period->end->modify('-1 day')->format('Y-m-d');
$queryPeriod = http_build_query(['period' => 'custom', 'from' => $from, 'to' => $to]);
$amount = static fn (string $value): string => $e(InvoiceAmounts::label($value));
?>
<?php if ($saved): ?><p class="catalogue-success" role="status">Changements enregistrés.</p><?php endif; ?>
<?php if ($error !== null): ?><p class="form-message" role="alert"><?= $e($error) ?></p><?php endif; ?>

<?php if ($view !== 'profile' && $invoice === null): ?>
    <form class="dashboard-dates finance-period" method="get" action="/index.php">
        <input type="hidden" name="route" value="admin-finances">
        <input type="hidden" name="view" value="<?= $view ?>">
        <?php if ($orderId !== null): ?><input type="hidden" name="order" value="<?= $orderId ?>"><?php endif; ?>
        <label>Période <select class="field-input" name="period">
            <?php foreach (['month' => 'Ce mois', 'year' => 'Cette année', 'custom' => 'Dates ci-contre'] as $choice => $label): ?>
                <option value="<?= $choice ?>" <?= $period->choice === $choice ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Du <input type="date" class="field-input" name="from" value="<?= $e($from) ?>"></label>
        <label>Au <input type="date" class="field-input" name="to" value="<?= $e($to) ?>"></label>
        <button class="action action-outline">Appliquer</button>
    </form>
<?php endif; ?>

<?php if ($view === 'reports'): ?>
    <section class="dashboard-panel">
        <div class="catalogue-toolbar">
            <h2>Du <?= $e($report['from']) ?> au <?= $e($report['until']) ?></h2>
            <div class="dashboard-shortcuts">
                <a class="action action-outline" href="<?= $e($base . '&format=csv&' . $queryPeriod) ?>">Exporter en CSV</a>
                <a class="action action-outline" href="<?= $e($base . '&format=pdf&' . $queryPeriod) ?>">Rapport PDF</a>
            </div>
        </div>
        <dl class="dashboard-counters dashboard-finance">
            <?php foreach ($report['labels'] as $metric => $label): ?>
                <div><dt><?= $e($label) ?></dt><dd><span><?= $amount($report['totals'][$metric]) ?></span>
                <?php if ($metric === 'outstanding'): ?><small>Toutes dates</small><?php endif; ?></dd></div>
            <?php endforeach; ?>
        </dl>
        <?php if (array_filter($financeActivity, static fn (array $row): bool
            => $row['invoiced_ht'] !== '0.00' || $row['net_received'] !== '0.00' || $row['expenses'] !== '0.00') !== []): ?>
            <h3>Évolution sur la période</h3>
            <div class="dashboard-chart" hidden>
                <canvas data-finance-activity="<?= $e(json_encode($financeActivity, JSON_THROW_ON_ERROR)) ?>" aria-hidden="true"></canvas>
            </div>
            <details class="dashboard-data" open>
                <summary>Consulter les chiffres par intervalle</summary>
                <div class="catalogue-table-wrap" tabindex="0" role="region" aria-label="Évolution financière">
                    <table class="catalogue-table">
                        <thead><tr><th scope="col">Intervalle</th><th scope="col">Facturé HT</th><th scope="col">Encaissement net</th><th scope="col">Dépenses TTC</th></tr></thead>
                        <tbody>
                            <?php foreach ($financeActivity as $activity): ?>
                                <tr><th scope="row"><?= $e($activity['label']) ?></th><td><?= $amount($activity['invoiced_ht']) ?></td>
                                <td><?= $amount($activity['net_received']) ?></td><td><?= $amount($activity['expenses']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </details>
            <script defer nonce="<?= $adminEscape($navigation['nonce']) ?>" src="/assets/js/chart.umd.min.js"></script>
            <script defer nonce="<?= $adminEscape($navigation['nonce']) ?>" src="/assets/js/finance-chart.js"></script>
        <?php endif; ?>
        <?php if ($report['categories'] !== []): ?>
            <h3>Dépenses par catégorie</h3>
            <ul class="catalogue-category-list" role="list">
                <?php foreach ($report['categories'] as $category): ?>
                    <li><strong><?= $e($category['category']) ?></strong><span><?= $amount($category['amount']) ?></span></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php elseif ($view === 'profile'): ?>
    <?php require __DIR__ . '/finance-profile.php'; ?>
<?php elseif ($view === 'invoices' && $invoice !== null): ?>
    <?php
    $doc = json_decode($invoice['snapshot'], true, flags: JSON_THROW_ON_ERROR);
    $credit = $invoice['kind'] === 'credit';
    ?>
    <section class="admin-card">
        <h2><?= $credit ? 'Avoir' : 'Facture' ?> <?= $e($invoice['number']) ?></h2>
        <p><?= $e($doc['details']['buyer_name']) ?> · <?= $e($doc['issue_on']) ?> · <?= $amount($invoice['total_ttc']) ?></p>
        <?php if ($credit): ?><p>Facture d’origine : <?= $e($doc['reference']) ?></p><?php endif; ?>
        <?php if ($invoice['credited_by']): ?><p>Avoir émis : <?= $e($invoice['credited_by']) ?></p><?php endif; ?>
        <div class="sales-inline">
            <a class="action action-primary" href="<?= $e($base . '&id=' . $invoice['id'] . '&format=pdf&access=' . \App\Auth\AdminSession::documentToken('invoice', (int) $invoice['id'])) ?>">Télécharger le PDF</a>
            <a class="text-link" href="/index.php?route=admin-finances&amp;view=payments&amp;order=<?= (int) $invoice['order_id'] ?>">Paiements de la commande</a>
        </div>
    </section>
    <?php if (!$credit && !$invoice['credited_by']): ?>
        <details class="catalogue-archive">
            <summary>Émettre un avoir total</summary>
            <form class="catalogue-form admin-card" method="post" action="<?= $e($base . '&id=' . $invoice['id']) ?>">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <p>L’avoir porte son propre numéro. Enregistrez séparément tout remboursement effectué.</p>
                <label>Motif <textarea class="field-input" name="reason" maxlength="450" rows="3" required><?= $value('reason') ?></textarea></label>
                <button class="action action-outline" name="intent" value="credit">Émettre l’avoir</button>
            </form>
        </details>
    <?php endif; ?>
<?php else: ?>
    <?php if ($view === 'payments' || $view === 'invoices'): ?>
        <form class="request-filter" method="get" action="/index.php">
            <input type="hidden" name="route" value="admin-finances"><input type="hidden" name="view" value="<?= $view ?>">
            <label>Commande
                <select class="field-input" name="order" required>
                    <option value="">Choisir une commande</option>
                    <?php foreach ($orderChoices as $choice): ?>
                        <option value="<?= (int) $choice['id'] ?>" <?= (int) $choice['id'] === $orderId ? 'selected' : '' ?>>
                            n° <?= (int) $choice['id'] ?> · <?= $e($choice['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="action action-outline">Ouvrir</button>
        </form>
        <?php if ($order !== null): ?>
            <div class="sales-inline">
                <strong>Commande n° <?= $orderId ?> · <?= $e($order['name']) ?></strong>
                <span>Total convenu : <?= $amount($order['total_amount']) ?></span>
                <span>Encaissement net : <?= $amount($order['net_paid']) ?></span>
                <?php
                $balance = Money::cents($order['total_amount'], 10) - Money::cents($order['net_paid'], 10);
                ?>
                <span><?= $balance < 0 ? 'Trop-perçu' : 'Solde de la commande' ?> : <?= $amount(Money::decimal(abs($balance))) ?></span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($view === 'payments' && $order !== null): ?>
        <form class="catalogue-form admin-card" method="post" action="<?= $e($base) ?>">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <input type="hidden" name="request_key" value="<?= $e($key) ?>">
            <h2>Enregistrer un mouvement</h2>
            <div class="catalogue-form-row">
                <label>Type <select name="direction" class="field-input"><option value="payment">Encaissement</option><option value="refund" <?= $value('direction') === 'refund' ? 'selected' : '' ?>>Remboursement</option></select></label>
                <label>Moyen <select class="field-input" name="method">
                    <?php foreach (Ledger::METHODS as $methodKey => $label): ?><option value="<?= $methodKey ?>" <?= $value('method') === $methodKey ? 'selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?>
                </select></label>
            </div>
            <div class="catalogue-form-row">
                <label>Date <input class="field-input" name="booked_on" type="date" max="<?= $today ?>" required value="<?= $value('booked_on', $today) ?>"></label>
                <label>Montant (euros) <input class="field-input" name="amount" inputmode="decimal" maxlength="13" required value="<?= $value('amount') ?>"></label>
            </div>
            <label>Référence (facultative) <input class="field-input" name="reference" maxlength="140" value="<?= $value('reference') ?>"></label>
            <button class="action action-primary" name="intent" value="payment">Enregistrer</button>
        </form>
    <?php elseif ($view === 'invoices' && $order !== null): ?>
        <?php if ($activeInvoice !== null): ?>
            <a class="action action-primary" href="/index.php?route=admin-finances&amp;view=invoices&amp;id=<?= $activeInvoice ?>">Ouvrir la facture émise</a>
        <?php elseif ($order['status'] === 'cancelled'): ?>
            <p>Cette commande est annulée.</p>
        <?php elseif ($profile === null): ?>
            <p>Complétez le <a href="/index.php?route=admin-finances&amp;view=profile">profil de facturation</a> avant d’émettre un document.</p>
        <?php else: ?>
            <?php require __DIR__ . '/invoice-form.php'; ?>
        <?php endif; ?>
    <?php elseif ($view === 'expenses'): ?>
        <form class="catalogue-form admin-card" method="post" action="<?= $e($base) ?>">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <label>Nouvelle catégorie <input class="field-input" name="category_name" maxlength="140" required value="<?= $value('category_name') ?>"></label>
            <button class="action action-outline" name="intent" value="category">Ajouter la catégorie</button>
        </form>
        <?php if ($categories !== []): ?>
            <form class="catalogue-form admin-card request-edit" method="post" action="<?= $e($base) ?>">
                <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
                <input type="hidden" name="request_key" value="<?= $e($key) ?>">
                <h2>Enregistrer une dépense</h2>
                <label>Catégorie <select name="category" class="field-input">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= $value('category') === (string) $category['id'] ? 'selected' : '' ?>><?= $e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select></label>
                <label>Description <input name="description" class="field-input" maxlength="180" required value="<?= $value('description') ?>"></label>
                <div class="catalogue-form-row">
                    <label>Date <input class="field-input" name="booked_on" type="date" max="<?= $today ?>" value="<?= $value('booked_on', $today) ?>" required></label>
                    <label>Montant TTC (euros) <input class="field-input" name="amount" inputmode="decimal" maxlength="13" required value="<?= $value('amount') ?>"></label>
                </div>
                <button class="action action-primary" name="intent" value="expense">Enregistrer</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>

    <section class="catalogue-categories">
        <h2>Historique de la période</h2>
        <?php if ($rows === []): ?>
            <div class="empty-state"><?= $icon('wallet') ?>Aucune opération pour les filtres sélectionnés.</div>
        <?php else: ?>
            <div class="catalogue-table-wrap" tabindex="0" role="region" aria-label="Historique de la période">
                <table class="catalogue-table" data-paginate>
                    <thead><tr>
                        <?php if ($view === 'invoices'): ?>
                            <th>Document</th><th>Date</th><th>Client</th><th>Statut</th><th class="amount">Total TTC</th><th>Action</th>
                        <?php elseif ($view === 'payments'): ?>
                            <th>Date</th><th>Client</th><th>Mouvement</th><th>Référence</th><th class="amount">Montant</th><th>Commande</th>
                        <?php else: ?>
                            <th>Date</th><th>Catégorie</th><th>Description</th><th class="amount">Montant</th>
                        <?php endif; ?>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php if ($view === 'invoices'): ?>
                                <?php
                                $status = $row['kind'] === 'credit' ? 'Avoir' : ($row['credited_by'] ? 'Créditée'
                                    : (Money::cents($row['net_paid'], 10) >= Money::cents($row['total_ttc'], 10) ? 'Réglée'
                                        : (Money::cents($row['net_paid'], 10) > 0 ? 'Partiellement réglée' : 'À régler')));
                                $state = match ($status) {
                                    'Réglée' => 'paid', 'Partiellement réglée' => 'partial', 'À régler' => 'unpaid', default => 'credit',
                                };
                                ?>
                                <th scope="row"><?= $e($row['number']) ?></th>
                                <td><?= $e($row['issue_on']) ?></td><td><?= $e($row['name']) ?></td>
                                <td><?= $badge($state, $status) ?></td>
                                <td class="amount"><?= $amount($row['total_ttc']) ?></td>
                                <td><a class="text-link" href="/index.php?route=admin-finances&amp;view=invoices&amp;id=<?= (int) $row['id'] ?>">Ouvrir <?= $icon('chevron-right') ?></a></td>
                            <?php elseif ($view === 'payments'): ?>
                                <th scope="row"><?= $e($row['booked_on']) ?></th>
                                <td><?= $e($row['name']) ?></td>
                                <td><?= $row['direction'] === 'refund' ? $badge('partial', 'Remboursement') : $badge('paid', 'Encaissement') ?> <?= $e(Ledger::METHODS[$row['method']]) ?></td>
                                <td><?= $e($row['reference']) ?></td>
                                <td class="amount"><?= $amount($row['amount']) ?></td>
                                <td><a class="text-link" href="/index.php?route=admin-finances&amp;view=payments&amp;order=<?= (int) $row['order_id'] ?>">N° <?= (int) $row['order_id'] ?></a></td>
                            <?php else: ?>
                                <th scope="row"><?= $e($row['booked_on']) ?></th><td><?= $e($row['category']) ?></td>
                                <td><?= $e($row['description']) ?></td><td class="amount"><?= $amount($row['amount']) ?></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
