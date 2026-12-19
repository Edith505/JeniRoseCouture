# Recette et préparation de la livraison

**19 décembre 2026 · Version testée 18c0ffc · Décision proposée : validation locale, ouverture publique en attente.**

La phase 8 ajoute des tests et ce guide. Elle conserve les écrans, les calculs et les huit migrations. Les données de recette sont fictives. Aucune intervention sur une base client ni aucun envoi externe.

## Bilan de la refonte

| Périmètre | Évolution et principaux fichiers |
| --- | --- |
| Vitrine et formulaires | Typographie, palette rose et pastel, navigation mobile, galerie au clavier, récapitulatifs de réservation et photos de devis. Voir `app/Views/pages/`, `app/Views/partials/` et `public/assets/`. |
| Administration | Navigation par permission, graphiques, listes, filtres et actions sur mobile dans `app/Views/admin/` et `app/Views/partials/admin-shell.php`. Les dossiers clients, commandes, règlements, documents et notifications restent dans les modules MVC existants. |
| Accès et données | Sessions, CSRF, contrôle des documents dans `app/Auth/` et `app/Controllers/`. [Précautions de sécurité](securite-production.md) et [inventaire des traitements et validations](confidentialite-et-vente.md). |
| Visibilité | Métadonnées, plan dynamique, exclusion des brouillons, vignettes et cache. Voir `app/Http/PublicSite.php`, `public/index.php` et [les mesures de performance](referencement-performance.md). |

## Résultats de recette

Tests réussis sous PHP 8.3.6 et 8.5.4 en ligne de commande et avec Apache mod_php, MySQL 8.4.13 isolé. Ces versions décrivent le banc de test. Utiliser des versions maintenues et corrigées sur le serveur.

| Vérification | Résultat observé |
| --- | --- |
| Compatibilité | Syntaxe des 100 fichiers PHP du projet hors dépendances, tests de sécurité et SEO réussis avec les deux versions. |
| HTTPS | Configuration Apache de test valide, redirection 301, HSTS, cookies sécurisés, erreurs 403 ou 404 hors racine publique. Certificat de test uniquement. |
| Vitrine | 11 URL dans le plan de production simulé, anciennes routes conservées. Accueil, prestations, tarifs, contact, FAQ, galerie, réservation et documents légaux accessibles. Les CGV restent un projet exclu de l’indexation. |
| Devis et contenu | Fichier invalide rejeté puis WebP accepté, un seul devis et une pièce jointe. Publication de la page À propos vérifiée sur la copie. |
| Concurrence | Deux processus PHP synchronisés sur le même créneau ont produit une réservation confirmée et un refus. Deux conversions du même devis ont renvoyé la même commande. |
| Finances | Le prix convenu reste à 120 € après passage du catalogue à 150 €. Facture de 100 € HT et 20 € de TVA, avoir total unique, PDF initial inchangé après changement du profil. Paiement de 80,05 € rejoué sans doublon, remboursement de 20,10 €, net de 59,95 €. Dépassements refusés. |
| Administration | Connexion, ouverture du tableau de bord, catalogue, contenu, agenda, clients, commandes, finances et notifications. Exports CSV et PDF, lecture autorisée de la photo et de la facture, refus après déconnexion et avec un rôle limité. |
| Notifications | Transport désactivé vérifié, puis un message traité et reçu par un serveur SMTP local sans relais. Aucun fournisseur réel ni planificateur testé. |
| Reprise | Sauvegarde MySQL chiffrée avec une clé éphémère, déchiffrement et restauration dans une seconde base. Effectifs de toutes les tables et empreintes SHA-256 des PDF et photos de devis identiques. |

Sur le site local, 15 pages avec titres et descriptions uniques, 45 destinations contrôlées. Chrome a exercé les formulaires, la navigation et la galerie à 320, 390, 768, 1 024 et 1 440 pixels. Les contrôles mobiles sont distincts de la suite Python. Ils ne remplacent ni les essais sur appareils réels ni un audit manuel d’accessibilité.

**Écarts constatés.** Le premier test supposait des montants négatifs pour les avoirs. Le schéma stocke des montants positifs avec un type de document distinct. Le contrôle a été corrigé sans modifier la comptabilité. L’initialisation du serveur MySQL système dans un dossier temporaire est restée bloquée. La recette a utilisé une instance autonome du même binaire via QA_MYSQLD. Composer a validé le manifeste avec un avertissement de licence absente. L’audit du verrou n’a signalé aucun avis de vulnérabilité. Packagist a signalé des correctifs manquants dans Composer lui-même. Mettre à jour l’outil avant livraison et confirmer la licence avec la propriétaire.

## Rejouer la recette hors production

Utiliser un compte sans privilèges dans une machine de test Linux dédiée, avec la structure de paquets Ubuntu, Python 3 et requests, Apache 2.4 prefork et mod_php, PHP CLI avec les extensions Composer, MySQL 8.4 serveur et clients, OpenSSL, gzip et GnuPG. Prévoir les ports de boucle locale 8378 et 8478 libres, un répertoire temporaire privé utilisable par le serveur SQL et un accès aux modules Apache. Ne pas lancer cette suite sur le serveur de production.

```bash
set -euo pipefail
composer install --no-dev --prefer-dist --optimize-autoloader
composer validate --no-check-publish
composer check-platform-reqs --no-dev
composer audit --locked --no-dev
find app bin public tests -name '*.php' -print0 | xargs -0 -n1 php -l
php tests/security.php
php tests/seo.php
python3 tests/livraison.py
```

Le script utilise par défaut /usr/sbin/mysqld et libphp8.5.so. Définir QA_MYSQLD et QA_MODPHP avec les chemins absolus des binaires de test si nécessaire. Aligner le PHP du PATH et le module Apache. La suite crée une copie temporaire sans le fichier .env du projet et une instance MySQL sur socket privé sans écoute réseau. Les scénarios PHP de concurrence et facturation sont lancés par Python. Un échec interrompt la recette. Ne jamais remplacer le socket de test par celui du site.

## Passage en production après accord explicite

1. **Valider les contenus.** Confirmer avec l’atelier l’identité légale, les coordonnées, les lieux et horaires, les tarifs définitifs, les prestations actives, leurs durées, les ressources du planning et les droits des images. Vérifier le portrait. Ne publier aucun exemple ou avis fictif. Confirmer le régime de TVA, les mentions des factures, la numérotation et les conditions de vente avec les professionnels compétents.
2. **Valider les traitements.** Identifier hébergeur, messagerie et autres prestataires, destinataires, conservation, droits, cookies et contacts. Faire relire les mentions légales, la confidentialité, les CGV et les conditions d’annulation. Les textes disponibles ne constituent pas une validation juridique.
3. **Préparer la version.** Conserver la version précédente et une sauvegarde restaurable. Extraire le commit approuvé dans un répertoire neuf. Exécuter les quatre commandes Composer ci-dessus avec un outil corrigé. Ne copier ni configuration locale, ni sauvegardes, ni fichiers robots.txt et sitemap.xml locaux.
4. **Initialiser la base.** Sur une base vide uniquement, définir MYSQL_CNF et DB_NAME pour un compte de migration et exécuter le bloc ci-dessous depuis la racine. Sur une base existante, comparer le schéma, tester la mise à niveau sur une copie et appliquer uniquement les scripts manquants. En cas d’erreur, arrêter et examiner la base partielle. Aucune migration supplémentaire pour cette phase.

```bash
set -euo pipefail
for script in database/migrations/*.sql database/seeders/*.sql; do
  mysql --defaults-file="${MYSQL_CNF:?}" "${DB_NAME:?}" < "$script"
done
```

5. **Configurer les accès.** Utiliser un compte SQL d’exécution distinct. Renseigner les variables de .env.example dans un emplacement privé avec APP_ENV=production, SITE_URL sur le domaine HTTPS confirmé, SITE_INDEXABLE=0 et MAIL_TRANSPORT=disabled. Renouveler les secrets déjà communiqués. Vérifier avec `php bin/check-db.php`. Créer le premier administrateur selon le README si nécessaire. Ne pas exécuter les scripts de démonstration.
6. **Configurer Apache.** Adapter [le VirtualHost](../deploy/apache-production.conf.example) et [les paramètres PHP](../deploy/php-production.ini.example). Limiter la racine Web à public, réserver les écritures aux dossiers privés requis, protéger la préproduction par authentification et contrôler les journaux. Tester le certificat, son renouvellement, la redirection et HSTS avant ouverture. Lancer `apache2ctl configtest` avant rechargement.
7. **Recette chez l’hébergeur.** Contrôler sessions, rôles, documents privés, réservation, devis, exports, erreurs et sauvegarde hors site. Vérifier les réglages SMTP TLS sur une boîte de test, sans remettre en file des données de démonstration. Configurer le planificateur avec un compte dédié, par exemple toutes les cinq minutes pour `php bin/send-notifications.php 25` depuis la racine, avec verrou, journal privé et alerte sur échec. Tester une restauration selon [la procédure de reprise](securite-production.md).
8. **Ouvrir après décision.** Vérifier les contenus et droits une dernière fois. Activer uniquement les services validés. Passer SITE_INDEXABLE à 1 après approbation du domaine et contrôler robots.txt, sitemap.xml et les URL canoniques. Surveiller les erreurs, les notifications et les performances réelles.
9. **Retour arrière.** En cas d’erreur critique, suspendre les écritures et les tâches, conserver les journaux privés et réactiver la version précédente compatible. Ne pas écraser les nouvelles commandes. Si une restauration est indispensable, travailler dans une base distincte et réconcilier les écritures, numéros de facture et messages avant bascule.
