<?php

declare(strict_types=1);

namespace App\Controllers;

use App\About\AboutContent;
use App\Catalog\Catalogue;
use App\Database\Connection;
use App\Http\PublicSite;

final class PublicPagesController
{
    private const PAGES = [
        '/a-propos' => ['À propos', 'Jeni Rose, créatrice passionnée', 'Création sur mesure, retouches et entretien textile.'],
        '/prestations' => ['Prestations', 'Nos prestations', 'De la première idée au dernier point, découvrez les possibilités pour vos vêtements et vos textiles.'],
        '/tarifs' => ['Tarifs', 'Tarifs indicatifs', 'Le prix dépend de la pièce, de la matière et du travail à réaliser.'],
        '/galerie' => ['Galerie', 'Regards sur la couture', 'Du drapé d’une robe à la précision d’un point, explorez l’univers de la couture.'],
        '/contact' => ['Contact', 'Parlons de votre projet', 'Pour une retouche ou une création, choisissez la façon de nous présenter votre pièce.'],
        '/faq' => ['FAQ', 'Questions fréquentes', 'Quelques repères avant de faire ajuster, réparer ou créer une pièce.'],
        '/mentions-legales' => ['Mentions légales', 'Mentions légales', 'Qui édite ce site, où il est hébergé et comment utiliser ses contenus.'],
        '/confidentialite' => ['Confidentialité', 'Politique de confidentialité', 'Comment l’atelier utilise vos informations, de votre première demande au suivi de votre commande.'],
        '/cookies' => ['Cookies', 'Cookies et sessions', 'Les témoins nécessaires aux formulaires et à la connexion de l’équipe.'],
        '/cgv' => ['Conditions générales de vente', 'Conditions générales de vente', 'Les informations à connaître avant de confier votre pièce à l’atelier.'],
    ];

    public function dispatch(string $path, string $method): bool
    {
        if (in_array($path, ['/robots.txt', '/sitemap.xml'], true)) {
            if (!in_array($method, ['GET', 'HEAD'], true)) {
                http_response_code(405);
                header('Allow: GET, HEAD');
                return true;
            }
            $robots = $path === '/robots.txt';
            $body = $robots ? PublicSite::robots() : PublicSite::sitemap();
            header('Content-Type: ' . ($robots ? 'text/plain' : 'application/xml') . '; charset=UTF-8');
            header('Cache-Control: no-cache');
            if ($method === 'GET') {
                echo $body;
            }
            return true;
        }

        if (preg_match('~^/prestations/([a-z0-9-]{1,140})$~D', $path, $match) === 1) {
            return $this->service($match[1], $method);
        }
        if (preg_match('~^/prestations-image/([1-9][0-9]{0,17})$~D', $path, $match) === 1) {
            return $this->image((int) $match[1], $method);
        }

        if (preg_match('~^/a-propos/photo/(portrait|[a-f0-9]{32})$~D', $path, $match) === 1) {
            return $this->aboutImage($match[1], $method);
        }

        $page = self::PAGES[$path] ?? null;
        if ($page === null) {
            return false;
        }

        if ($method !== 'GET' && $method !== 'HEAD') {
            http_response_code(405);
            header('Allow: GET, HEAD');
            return true;
        }

        if ($method === 'GET') {
            [$label, $heading, $intro] = $page;
            if ($path === '/prestations' || $path === '/tarifs') {
                $services = Catalogue::published();
            }
            $title = $label . ' | Jeni Rose Couture';
            $activePage = $path;
            $contentView = dirname(__DIR__) . '/Views/pages' . $path . '.php';
            if ($path === '/a-propos') {
                $content = AboutContent::published();
                if ($content !== null) {
                    $heading = $content['headline'];
                    $contentView = dirname(__DIR__) . '/Views/partials/about-content.php';
                }
            }
            require dirname(__DIR__) . '/Views/partials/public-page.php';
        }

        return true;
    }

    private function aboutImage(string $key, string $method): bool
    {
        if ($method !== 'GET' && $method !== 'HEAD') {
            http_response_code(405);
            header('Allow: GET, HEAD');
            return true;
        }

        try {
            $image = (new AboutContent(Connection::open()))->picture('published', $key);
        } catch (\PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1146) {
                return false;
            }
            throw $error;
        }

        if ($image === null) {
            return false;
        }

        $this->sendPublicImage($image, $method);

        return true;
    }

    private function service(string $slug, string $method): bool
    {
        $service = Catalogue::published($slug)[0] ?? null;
        if ($service === null) {
            return false;
        }

        if ($method !== 'GET' && $method !== 'HEAD') {
            http_response_code(405);
            header('Allow: GET, HEAD');
            return true;
        }

        if ($method === 'GET') {
            $title = $service['name'] . ' | Jeni Rose Couture';
            $heading = $service['name'];
            $intro = $service['description'];
            $activePage = '/prestations';
            $detailService = $service;
            $contentView = dirname(__DIR__) . '/Views/pages/detail-prestation.php';
            require dirname(__DIR__) . '/Views/partials/public-page.php';
        }

        return true;
    }

    private function sendPublicImage(string $image, string $method): void
    {
        // Vérifier la publication en base avant toute réponse, même un 304.
        $etag = '"' . hash('sha256', $image) . '"';
        header('Content-Type: image/webp');
        header('Cache-Control: public, no-cache');
        header('ETag: ' . $etag);
        if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
            http_response_code(304);
            return;
        }

        header('Content-Length: ' . strlen($image));
        if ($method === 'GET') {
            echo $image;
        }
    }

    private function image(int $id, string $method): bool
    {
        if ($method !== 'GET' && $method !== 'HEAD') {
            http_response_code(405);
            header('Allow: GET, HEAD');
            return true;
        }

        $image = (new Catalogue(Connection::open()))->publicImage($id);
        if ($image === null) {
            return false;
        }

        $this->sendPublicImage($image, $method);

        return true;
    }
}
