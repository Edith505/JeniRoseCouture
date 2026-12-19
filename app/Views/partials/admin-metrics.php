<div class="metrics">
    <?php foreach ($cards as [$symbol, $label, $number, $description, $routeName]): ?>
        <div class="metric">
            <span class="metric-icon"><?= $icon($symbol) ?></span>
            <div>
                <?php if ($routeName): ?>
                    <a href="/index.php?route=<?= $escape($routeName) ?>"><?= $escape($label) ?></a>
                <?php else: ?>
                    <span><?= $escape($label) ?></span>
                <?php endif; ?>
                <strong><?= $escape((string) $number) ?></strong>
                <small><?= $escape($description) ?></small>
            </div>
        </div>
    <?php endforeach; ?>
</div>
