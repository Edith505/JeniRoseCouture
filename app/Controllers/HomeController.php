<?php

declare(strict_types=1);

namespace App\Controllers;

use App\About\AboutContent;
use App\Catalog\Catalogue;
use App\Database\Connection;

final class HomeController
{
    public function index(): void
    {
        $db = Connection::open();
        $services = Catalogue::published(connection: $db, featured: true);
        $atelier = AboutContent::published($db);
        $storyIntro = '';
        $skills = [];
        if ($atelier && !$atelier['is_demo']) {
            if ($atelier['sections']['story']['visible']) {
                $paragraph = preg_split('/\R\s*\R/u', trim($atelier['story']), 2)[0];
                $storyIntro = mb_strlen($paragraph) <= 400
                    ? $paragraph
                    : preg_replace('/\s+\S*$/u', '', mb_substr($paragraph, 0, 400)) . '…';
            }
            if ($atelier['sections']['skill']['visible']) {
                foreach ($atelier['entries'] as $entry) {
                    if ($entry['kind'] === 'skill' && $entry['visible'] && !$entry['archived'] && !$entry['is_demo']) {
                        $skills[] = $entry['title'];
                    }
                }
            }
        }
        require dirname(__DIR__) . '/Views/home.php';
    }
}
