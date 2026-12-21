<?php
use App\Dashboard\Period;
use App\Finance\InvoiceAmounts;
use App\Requests\ClientRequests;
use App\Requests\RequestInput;

$escape = $adminEscape;
?>
<?php if ($period === null): ?>
    <p class="dashboard-panel">Retrouvez vos rubriques dans le menu de l’atelier.</p>
<?php else: ?>
    <?php $lastDay = $period->end->modify('-1 day'); ?>
    <div class="dashboard-period">
        <h2>Vue d’ensemble</h2>
        <nav class="dashboard-presets" aria-label="Période des indicateurs">
            <?php foreach (array_diff_key(Period::CHOICES, ['custom' => true]) as $choice => $label): ?>
                <a href="/index.php?route=admin&amp;period=<?= $choice ?>" <?= $period->choice === $choice ? 'aria-current="page"' : '' ?>><?= $escape($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <details class="range-picker">
            <summary class="action action-outline">
                <span class="visually-hidden">Choisir des dates personnalisées, période actuelle </span>
                <?= $icon('calendar-days') ?>
                <?= $period->start->format('d/m/Y') ?><?= $lastDay != $period->start ? ' au ' . $lastDay->format('d/m/Y') : '' ?>
                <?= $icon('chevron-down') ?>
            </summary>
            <form action="/index.php" method="get" class="popover">
                <input type="hidden" name="route" value="admin">
                <input type="hidden" name="period" value="custom">
                <strong>Heure de Paris</strong>
                <label>Du <input class="field-input" name="from" type="date" required value="<?= $period->start->format('Y-m-d') ?>"></label>
                <label>Au <input class="field-input" name="to" type="date" required value="<?= $lastDay->format('Y-m-d') ?>"></label>
                <button class="action action-primary">Appliquer</button>
            </form>
        </details>
    </div>
    <?php if ($periodError !== null): ?>
        <p class="form-message" role="alert"><?= $escape($periodError) ?> Les données affichées concernent ce mois.</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($overview !== null): ?>
    <?php
    $summary = $overview['summary'];
    $cards = [
        ['calendar-check', 'Rendez-vous confirmés', $summary['scheduled'], 'Créneaux de la période', 'admin-demandes&view=appointments&status=confirmed'],
        ['calendar-days', 'Demandes de RDV', $summary['manual'], 'Demandes manuelles reçues', 'admin-demandes&view=appointments'],
        ['file-text', 'Demandes de devis', $summary['quotes'], 'Devis reçus sur la période', 'admin-demandes&view=quotes'],
        ['clock-3', 'Demandes à traiter', $summary['pending'], 'Rendez-vous et devis reçus', null],
    ];
    require dirname(__DIR__) . '/partials/admin-metrics.php';
    ?>
    <div class="dashboard-grid">
        <section class="dashboard-panel" aria-labelledby="activity-title">
            <div class="panel-heading">
                <h2 id="activity-title">Demandes reçues</h2>
                <div class="chart-key"><span>Rendez-vous</span><span>Devis</span></div>
            </div>
            <div class="dashboard-chart" hidden>
                <canvas data-activity="<?= $escape(json_encode($overview['activity'], JSON_THROW_ON_ERROR)) ?>" aria-hidden="true"></canvas>
            </div>
            <?php if ($summary['manual'] + $summary['quotes'] === 0): ?>
                <p class="chart-note">Aucune demande manuelle ni devis sur cette période.</p>
            <?php endif; ?>
            <details class="dashboard-data" open>
                <summary>Consulter les chiffres</summary>
                <div class="catalogue-table-wrap" tabindex="0" role="region" aria-label="Chiffres par intervalle">
                    <table class="catalogue-table">
                        <thead><tr><th scope="col">Intervalle</th><th scope="col">Rendez-vous</th><th scope="col">Devis</th></tr></thead>
                        <tbody>
                            <?php foreach ($overview['activity'] as $row): ?>
                                <tr><th scope="row"><?= $escape($row['label']) ?></th><td><?= $row['appointments'] ?></td><td><?= $row['quotes'] ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </details>
        </section>
        <section class="dashboard-panel popular" aria-labelledby="popular-title">
            <h2 id="popular-title">Prestations les plus demandées</h2>
            <?php if ($overview['popular'] === []): ?>
                <div class="empty-state"><?= $icon('chart-pie') ?>Aucune prestation demandée sur la période.</div>
            <?php else: ?>
                <div class="donut" hidden>
                    <canvas aria-hidden="true" data-popular="<?= $escape(json_encode($overview['popular'], JSON_THROW_ON_ERROR)) ?>"></canvas>
                    <div><strong><?= array_sum(array_column($overview['popular'], 'total')) ?></strong>Demandes</div>
                </div>
                <ol class="dashboard-rank">
                    <?php foreach ($overview['popular'] as $item): ?>
                        <li><span><?= $escape($item['name']) ?></span><strong><?= (int) $item['total'] ?></strong></li>
                    <?php endforeach; ?>
                </ol>
                <p class="chart-note">Rendez-vous et devis, tous statuts. Cinq prestations maximum.</p>
            <?php endif; ?>
        </section>
    </div>
    <script defer nonce="<?= $adminEscape($navigation['nonce']) ?>" src="/assets/js/chart.umd.min.js"></script>
    <script defer nonce="<?= $adminEscape($navigation['nonce']) ?>" src="/assets/js/dashboard.js"></script>

    <section class="dashboard-panel agenda-panel">
        <div class="panel-heading">
            <h2>Prochains rendez-vous</h2>
            <a class="text-link" href="/index.php?route=admin-demandes&amp;view=agenda">Voir le planning <?= $icon('arrow-right') ?></a>
        </div>
        <?php if ($overview['upcoming'] === []): ?>
            <div class="empty-state"><?= $icon('calendar-days') ?>Aucun rendez-vous à venir.</div>
        <?php else: ?>
            <div class="catalogue-table-wrap" tabindex="0" role="region" aria-label="Prochains rendez-vous">
                <table class="catalogue-table">
                    <thead><tr><th>Client</th><th>Prestation</th><th>Date et heure</th><th>Lieu</th><th>Statut</th><th>Fiche</th></tr></thead>
                    <tbody>
                        <?php foreach ($overview['upcoming'] as $appointment): ?>
                            <tr>
                                <th scope="row"><span class="person"><span class="avatar"><?= $escape($initials($appointment['contact_name'])) ?></span><?= $escape($appointment['contact_name']) ?></span></th>
                                <td><?= $escape($appointment['service_name']) ?></td>
                                <td><?= $escape(RequestInput::label($appointment['starts_utc'])) ?></td>
                                <td><?= $escape($appointment['location']) ?></td>
                                <td><?= $badge($appointment['status'], ClientRequests::APPOINTMENT_STATES[$appointment['status']]) ?></td>
                                <td><a class="icon-button" aria-label="Ouvrir le rendez-vous de <?= $escape($appointment['contact_name']) ?>" href="/index.php?route=admin-demandes&amp;view=appointments&amp;id=<?= (int) $appointment['id'] ?>"><?= $icon('chevron-right') ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php if ($salesStats !== null): ?>
    <div class="panel-heading">
        <h2>Clients et commandes</h2>
        <a class="action action-primary" href="/index.php?route=admin-commandes&amp;new=1"><?= $icon('plus') ?> Créer une commande</a>
    </div>
    <?php
    $cards = [
        ['users', 'Nouveaux clients', $salesStats['clients'], 'Fiches créées sur la période', 'admin-clients'],
        ['shopping-bag', 'Nouvelles commandes', $salesStats['new_orders'], 'Créées sur la période', 'admin-commandes'],
        ['clock-3', 'Commandes à traiter', $salesStats['open_orders'], 'Reçues ou en cours, toutes dates', 'admin-commandes'],
    ];
    require dirname(__DIR__) . '/partials/admin-metrics.php';
    ?>
<?php endif; ?>
<?php if ($financeStats !== null): ?>
    <?php $financeUrl = 'admin-finances&period=custom&from=' . $period->start->format('Y-m-d') . '&to=' . $lastDay->format('Y-m-d'); ?>
    <div class="panel-heading">
        <h2>Finances</h2>
        <a class="text-link" href="/index.php?route=<?= $escape($financeUrl) ?>">Voir le rapport <?= $icon('arrow-right') ?></a>
    </div>
    <?php
    $cards = [
        ['receipt', 'Facturé HT', InvoiceAmounts::label($financeStats['invoiced_ht']), 'Net des avoirs sur la période', $financeUrl . '&view=invoices'],
        ['wallet', 'Encaissements', InvoiceAmounts::label($financeStats['received']), 'Sommes reçues sur la période', $financeUrl . '&view=payments'],
        ['credit-card', 'Dépenses TTC', InvoiceAmounts::label($financeStats['expenses']), 'Sur la période', $financeUrl . '&view=expenses'],
        ['clock-3', 'Reste à encaisser', InvoiceAmounts::label($financeStats['outstanding']), 'Factures ouvertes, toutes dates', 'admin-finances&view=invoices'],
    ];
    require dirname(__DIR__) . '/partials/admin-metrics.php';
    ?>
<?php endif; ?>
