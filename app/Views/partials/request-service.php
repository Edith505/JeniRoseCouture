<label>Prestation
    <select class="field-input" name="service" required <?= $invalid('service') ?>>
        <option value="">Choisir une prestation</option>
        <?php foreach ($services as $service): ?>
            <option value="<?= (int) $service['id'] ?>" <?= $selected && $selected['id'] === $service['id'] ? 'selected' : '' ?>>
                <?= $escape($service['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</label>
