# Référencement, performance et accessibilité

## Comportement du site

Les informations destinées aux moteurs et aux réseaux sociaux sont définies dans `app/Http/PublicSite.php` et rendues par `app/Views/partials/metadata.php`. Les prestations ont un titre, une description et une URL propres. Les paramètres de présélection et de suivi sont absents des URL canoniques. Aucun nom de client ni détail saisi dans un formulaire ne sert à décrire une page.

Le site local utilise le domaine Apache de développement. L’indexation y reste désactivée. Le plan local permet de parcourir les pages et les prestations de démonstration. Les routes dynamiques sont `/index.php/sitemap.xml` et `/index.php/robots.txt`. Apache local ignore les fichiers de réécriture. Pour actualiser leurs copies à la racine après un changement du catalogue, exécuter `php bin/seo-local.php`. Ces deux copies locales sont ignorées par Git et doivent rester hors de la livraison.

## Mise en service après validation

1. Déployer les fichiers suivis par Git depuis une copie propre, sans les deux exports locaux. Vérifier que le seul répertoire web est `public/`.
2. Adapter le [modèle Apache](../deploy/apache-production.conf.example). La directive FallbackResource transmet les URL courtes à PHP et JENI_CLEAN_URLS active ces mêmes chemins dans la navigation. Vérifier les modules dir, env, headers, ssl et alias, ainsi que filter et deflate pour la compression. Avec PHP-FPM, vérifier la transmission des variables. Conserver les adresses historiques en `/index.php/`, notamment pour les liens déjà partagés.
3. Définir `APP_ENV=production` et `SITE_URL` avec l’origine HTTPS réelle, sans chemin, paramètres ni identifiants. Le domaine ne provient jamais de l’en-tête Host. Garder `SITE_INDEXABLE=0` en préproduction. Sans domaine valide ou autorisation explicite, le plan de production reste vide et les robots reçoivent une consigne d’exclusion. Cela ne constitue pas une protection d’accès.
4. Vérifier les textes, les villes desservies, les tarifs, le statut des prestations, les photos et les documents légaux. Une fois la publication autorisée, passer à `SITE_INDEXABLE=1`. Les pages légales en révision, les prestations marquées comme exemples, les demandes déjà remplies et les pages privées restent hors index. Pour les services réels, vérifier que la case de tarif de démonstration est désactivée. Les prestations masquées, archivées ou rattachées à une catégorie inactive ne figurent pas au plan.
5. Vérifier depuis le domaine définitif le plan XML, les consignes aux robots, la canonique de chaque fiche et les aperçus de partage. La page d’accueil indexable décrit uniquement l’organisation, son nom, son URL et les deux villes desservies. Compléter les données d’établissement après confirmation des adresses et horaires. Aucun avis ni point géographique n’a été ajouté.

## Optimisations

- Le serveur réutilise le chargement de la configuration pendant la requête. L’accueil limite à trois les prestations lues et partage sa connexion avec la présentation de l’atelier. Les formulaires réutilisent leur connexion pour le catalogue. Aucun index ni schéma SQL modifié.
- Le navigateur précharge l’image principale adaptée à la largeur. Les vignettes WebP de 480 pixels évitent le transfert systématique des originaux de la galerie. Les liens ouvrent les grands formats. Le portrait et les images du catalogue gérés en base utilisent une validation ETag après contrôle de publication. Ce cache ne concerne pas les photos privées.
- Les polices WOFF2 locales continuent à utiliser font-display swap. Le préchargement simultané de deux polices a été écarté car il retardait l’image principale au test mobile. Le script de galerie est réservé à l’accueil et à la galerie. Les anciens styles de gestion ont été retirés de la feuille publique.
- Le modèle Apache prévoit la compression des textes et la revalidation des feuilles de style et scripts. Les images statiques et polices ont un cache de sept jours. Changer le nom de la ressource si un remplacement immédiat est nécessaire.

## Mesures du 19 décembre 2026

Accueil sous Apache local. Chrome sans interface, hauteur de 940 px, cache désactivé, latence simulée de 80 ms, débit descendant de 500 000 octets/s, processeur ralenti quatre fois. Médiane de trois chargements par largeur et par version. Les octets sont la somme des transferts de ressources hors document HTML autour du premier clic, sur le menu mobile ou le carrousel selon la largeur.

| Largeur | LCP avant | LCP après | Décalages cumulés avant | Après | Ressources avant | Après |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| 390 px | 432 ms | 432 ms | 0,090 | 0,014 | 216 455 o | 215 131 o |
| 1 440 px | 672 ms | 636 ms | 0,004 | 0,004 | 710 801 o | 582 357 o |

Le LCP correspond ici à l’image principale. Les décalages visibles correspondent à la somme des entrées LayoutShift sans action récente durant ce court scénario. Les événements mesurés au premier clic après optimisation ont duré au maximum 32 ms. Ces essais de laboratoire ne permettent pas d’établir l’INP réel ni le 75e percentile des visites. Vérifier les objectifs LCP, CLS et INP en conditions de production.

## Contrôles

- `php tests/seo.php` vérifie les règles d’URL, de domaine, d’indexation et de démonstration sans base. `php tests/security.php` contrôle les sessions et les documents privés.
- Contrôle local de 15 pages, 45 destinations, dimensions des images, titres, descriptions, balises Open Graph, canonique et revalidation du portrait. Apache HTTPS de test avec MySQL isolé et catalogue fictif, vérification des deux formats d’URL, exclusions du plan, données structurées, compression, accès privé hors index et envoi d’un devis fictif.
- Chrome à 320, 390, 768, 1 024 et 1 440 px pour les formulaires et la galerie. Vérification au clavier de la fermeture, du retour du focus, de la navigation entre photos et du lien d’évitement. Réduction des mouvements et présence des liens et boutons dans l’arbre d’accessibilité sans JavaScript.
- Axe-core 4.14.1 sur 20 pages à 390 et 1 440 px. Aucune violation détectée pour les règles automatiques WCAG A et AA sélectionnées. Un audit complet avec technologies d’assistance, une mesure du trafic réel et une analyse SQL sur des volumes de production restent nécessaires.
