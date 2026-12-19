<?php

declare(strict_types=1);

namespace App\Http;

use App\Catalog\Catalogue;

final class PublicSite
{
    private const PAGES = [
        '/' => ['Couture et retouches à Marseille et Pertuis', 'Créations sur mesure, retouches et réparation de vêtements à Marseille et Pertuis. Découvrez le travail de Jeni Rose Couture et demandez un devis.'],
        '/a-propos' => ['L’atelier de Jeni Rose à Marseille et Pertuis', 'Découvrez Jeni Rose, sa façon de travailler et les étapes d’une création sur mesure ou d’une retouche adaptée à votre vêtement.'],
        '/prestations' => ['Couture sur mesure et retouches', 'De la reprise d’un ourlet à la création d’une pièce sur mesure, explorez les prestations de couture proposées à Marseille et Pertuis.'],
        '/tarifs' => ['Tarifs de couture et de retouches', 'Consultez les tarifs indicatifs et les prestations sur devis. Le prix tient compte de votre pièce, de sa matière et des finitions souhaitées.'],
        '/galerie' => ['Galerie de couture, matières et finitions', 'Tissus, drapés et gestes de couture en images. Parcourez les illustrations de l’univers de Jeni Rose Couture.'],
        '/contact' => ['Contacter l’atelier à Marseille et Pertuis', 'Une pièce à ajuster ou une création à chiffrer ? Contactez Jeni Rose Couture pour préparer votre projet à Marseille ou à Pertuis.'],
        '/faq' => ['Questions sur les retouches et le sur-mesure', 'Comment préparer un ourlet, choisir une finition ou estimer le prix d’une retouche ? Retrouvez les réponses de l’atelier.'],
        '/reservation' => ['Rendez-vous couture à Marseille et Pertuis', 'Choisissez votre prestation et un créneau disponible ou indiquez vos préférences pour organiser un rendez-vous avec Jeni Rose Couture.'],
        '/devis' => ['Demander un devis de couture', 'Décrivez votre projet de retouche, de réparation ou de création sur mesure. Vous pouvez joindre des photos de votre pièce pour préparer le devis.'],
    ];

    public static function prefix(): string
    {
        return ($_SERVER['JENI_CLEAN_URLS'] ?? $_ENV['JENI_CLEAN_URLS'] ?? '') === '1' ? '' : '/index.php';
    }

    public static function path(string $path): string
    {
        return $path === '/' ? '/' : self::prefix() . $path;
    }

    public static function origin(): ?string
    {
        // Ne jamais construire une URL canonique à partir de l’en-tête Host.
        if (self::local()) {
            return 'http://jeni-rose-couture.local';
        }
        $url = rtrim($_ENV['SITE_URL'] ?? $_SERVER['SITE_URL'] ?? '', '/');
        if (!preg_match('~^https://[a-z0-9.-]+$~iD', $url)
            || !filter_var(substr($url, 8), FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
        ) {
            return null;
        }

        return strtolower($url);
    }

    public static function local(): bool
    {
        return ($_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? '') === 'local';
    }

    public static function indexable(): bool
    {
        return ($_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? '') === 'production'
            && self::origin() !== null && ($_ENV['SITE_INDEXABLE'] ?? $_SERVER['SITE_INDEXABLE'] ?? '') === '1';
    }

    public static function metadata(string $path, string $title, string $intro, ?array $service): array
    {
        $known = isset(self::PAGES[$path]);
        $image = '/assets/images/atelier-hero.webp';
        if ($service !== null) {
            $path = '/prestations/' . rawurlencode($service['slug']);
            $title = $service['name'] . ' à Marseille et Pertuis | Jeni Rose Couture';
            $intro = $service['description'];
            $image = Catalogue::imageUrl($service) ?? $image;
            $known = !$service['price_is_demo'];
        } elseif ($known) {
            [$name, $intro] = self::PAGES[$path];
            $title = $name . ' | Jeni Rose Couture';
        }
        $origin = self::origin();
        $description = trim(preg_replace('/\s+/u', ' ', $intro));
        if (mb_strlen($description) > 165) {
            $description = rtrim(mb_substr($description, 0, 160)) . '…';
        }

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $origin !== null && $path !== '' ? $origin . self::path($path) : null,
            'image' => $origin !== null ? $origin . $image : null,
            'index' => $known && self::indexable(),
        ];
    }

    public static function robots(): string
    {
        if (!self::indexable()) {
            return "User-agent: *\nDisallow: /\n";
        }

        return "User-agent: *\nAllow: /\nSitemap: " . self::origin() . self::path('/sitemap.xml') . "\n";
    }

    public static function sitemap(): string
    {
        $origin = self::origin();
        $paths = [];
        if ($origin !== null && (self::local() || self::indexable())) {
            $paths = array_keys(self::PAGES);
            foreach (Catalogue::published() as $service) {
                if (self::local() || !$service['price_is_demo']) {
                    $paths[] = '/prestations/' . rawurlencode($service['slug']);
                }
            }
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($paths as $path) {
            $url = htmlspecialchars($origin . self::path($path), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml .= "  <url><loc>$url</loc></url>\n";
        }

        return $xml . "</urlset>\n";
    }
}
