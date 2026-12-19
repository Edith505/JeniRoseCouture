<?php

declare(strict_types=1);

use App\Http\PublicSite;

require dirname(__DIR__) . '/vendor/autoload.php';

function checkSeo(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

$_ENV['APP_ENV'] = 'production';
$_ENV['SITE_INDEXABLE'] = '1';
$_SERVER['HTTP_HOST'] = 'autre.example';
foreach (['', 'http://atelier.example', 'https://atelier.example/contact', 'https://nom@atelier.example'] as $invalid) {
    $_ENV['SITE_URL'] = $invalid;
    checkSeo(!PublicSite::indexable() && str_contains(PublicSite::robots(), 'Disallow: /'), 'Domaine non validé');
}
$_ENV['SITE_URL'] = 'https://atelier.example/';
$_SERVER['JENI_CLEAN_URLS'] = '1';
checkSeo(PublicSite::indexable(), 'Site de test indexable');
checkSeo(str_contains(PublicSite::robots(), 'Sitemap: https://atelier.example/sitemap.xml'), 'Plan du site');
$service = [
    'name' => 'Reprise et retouches', 'slug' => 'retouches', 'description' => 'Ourlets et ajustements',
    'price_is_demo' => true, 'has_upload' => false, 'asset_name' => null,
];
$meta = PublicSite::metadata('/prestations', '', '', $service);
checkSeo($meta['canonical'] === 'https://atelier.example/prestations/retouches' && !$meta['index'], 'Démonstration');
$service['price_is_demo'] = false;
checkSeo(PublicSite::metadata('/prestations', '', '', $service)['index'], 'Prestation confirmée');
checkSeo(!PublicSite::metadata('/cgv', '', '', null)['index'], 'Document en validation');
$_ENV['SITE_INDEXABLE'] = '0';
checkSeo(!PublicSite::indexable() && !str_contains(PublicSite::sitemap(), '<loc>'), 'Préproduction');
$_ENV['APP_ENV'] = 'local';
$_SERVER['JENI_CLEAN_URLS'] = '0';
checkSeo(PublicSite::path('/devis') === '/index.php/devis' && !PublicSite::indexable(), 'Routes locales');

echo "Métadonnées, domaine, routes et règles d’indexation vérifiés.\n";
