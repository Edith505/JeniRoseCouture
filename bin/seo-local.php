<?php

declare(strict_types=1);

use App\Database\Connection;
use App\Http\PublicSite;

require dirname(__DIR__) . '/vendor/autoload.php';
Connection::environment();

if (PHP_SAPI !== 'cli' || !PublicSite::local() || PublicSite::prefix() === '') {
    throw new RuntimeException('Export réservé au serveur local sans URL courtes.');
}

// Le VirtualHost local ignore les fichiers .htaccess. Ne pas déployer ces copies.
foreach (['sitemap.xml' => PublicSite::sitemap(), 'robots.txt' => PublicSite::robots()] as $name => $contents) {
    $file = dirname(__DIR__) . '/public/' . $name;
    if (file_put_contents($file, $contents, LOCK_EX) !== strlen($contents)) {
        throw new RuntimeException('Export incomplet.');
    }
    echo $name . " actualisé.\n";
}
