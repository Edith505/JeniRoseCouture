<?php foreach ([
    '/mentions-legales' => 'Mentions légales',
    '/confidentialite' => 'Confidentialité',
    '/cookies' => 'Cookies et sessions',
    '/cgv' => 'Conditions de vente',
] as $legalPath => $legalLabel): ?>
    <a href="/index.php<?= $legalPath ?>"<?= ($activePage ?? '') === $legalPath ? ' aria-current="page"' : '' ?>><?= $legalLabel ?></a>
<?php endforeach; ?>
