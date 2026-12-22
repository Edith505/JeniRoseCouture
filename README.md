# Jeni Rose Couture

[Recette et guide de livraison](docs/livraison.md) · [État du projet](PROJECT_STATUS.md) · [Historique](CHANGELOG.md)

Application PHP pour le site public et la gestion privée de Jeni Rose Couture.

## Sécurité et production

Consulter le [guide de sécurité, sauvegarde et restauration](docs/securite-production.md) et les modèles du dossier `deploy/`. Le contrôle `php tests/security.php` travaille uniquement sur des sessions temporaires. Les liens privés de téléchargement nécessitent la session qui a affiché la fiche.

## Démarrage local

Le poste de développement utilise Ubuntu 26.04, Apache et PHP 8.5. La cible de compatibilité est PHP 8.3.

Exécuter `composer install` depuis la racine du projet, puis ouvrir http://jeni-rose-couture.local/. Le VirtualHost Apache doit pointer vers le dossier `public/`. Créer le fichier local `.env` à partir de `.env.example` uniquement s’il est absent, puis configurer MySQL. Seul le mode explicite `APP_ENV=local` accepte HTTP.

Pour un contrôle sans Apache, exécuter depuis la racine du projet :

```sh
php -S 127.0.0.1:8080 -t public public/index.php
```

Ouvrir ensuite http://127.0.0.1:8080/. Ce serveur est réservé au développement.

## Référencement et performance

Le [guide de référencement](docs/referencement-performance.md) détaille les paramètres de publication, les tests et les mesures. L’indexation est désactivée par défaut. Sur le poste local, exécuter `php bin/seo-local.php` après modification du catalogue pour actualiser les copies du plan et des consignes aux robots. Les routes de production les génèrent à la demande. Lancer `php tests/seo.php` pour contrôler les règles d’indexation.

## Organisation

- `public/index.php` reçoit les requêtes et sélectionne le traitement.
- `app/Controllers/` contient les contrôleurs.
- `app/Views/` contient les gabarits HTML.
- Les modèles seront introduits avec les premiers besoins de persistance.

## Base MySQL locale

Copier `.env.example` vers `.env`, réserver le fichier à votre utilisateur et compléter `DB_PASSWORD` avec le mot de passe du compte applicatif local.

```sh
cp -n .env.example .env
chmod 600 .env
php bin/check-db.php
```

Le résultat attendu est `Connexion PDO : 1`. Ne pas ajouter `.env` au dépôt. L’accueil reste accessible sans base et le contrôle PDO s’exécute en ligne de commande.

## Administration locale

Appliquer les migrations dans l’ordre avec le compte de migration. Sur une base neuve, appliquer également les seeders dans l’ordre. La migration 001 a été vérifiée dans une base dédiée. Les commandes suivantes ciblent la base de développement `jeni_rose_couture` et supposent que les deux migrations y sont encore absentes.

```sh
sudo mysql jeni_rose_couture < database/migrations/001_comptes_et_permissions.sql &&
sudo mysql jeni_rose_couture < database/seeders/001_roles.sql &&
sudo mysql jeni_rose_couture < database/migrations/002_limitation_connexions.sql &&
sudo mysql jeni_rose_couture < database/seeders/002_permissions_administration.sql
```

Donner à Apache la lecture du fichier `.env` hors de `public/`. L’ACL cible son compte système uniquement.

```sh
sudo setfacl -m u:www-data:r-- .env
sudo -u www-data test -r .env
```

Choisir une adresse et un mot de passe propres au compte d’administration. Le mot de passe est saisi sans écho et transmis à PHP via l’entrée standard. Utiliser une phrase de passe de 14 à 72 octets.

```bash
(
  read -rp 'Adresse e-mail administrateur : ' email_admin
  read -rsp 'Mot de passe administrateur : ' mot_de_passe_admin
  printf '\n'
  printf '%s\n' "$mot_de_passe_admin" |
    php bin/create-admin.php "$email_admin" 'Administrateur'
)
```

Ouvrir http://jeni-rose-couture.local/index.php?route=admin-login. Vérifier qu’un accès direct à l’administration redirige vers le formulaire avant la connexion, que la connexion ouvre l’administration et que la déconnexion redirige vers le formulaire.

La session expire après 30 minutes d’inactivité ou 8 heures au total. Le formulaire limite les tentatives à 10 par adresse réseau sur 15 minutes. Le rôle admin reçoit la permission `admin.access`. En hébergement, configurer Apache pour servir l’administration en HTTPS et prévoir une purge périodique des compteurs anciens.

## Gestion de l’équipe

Après installation des permissions métier et création du premier administrateur, désigner le compte responsable depuis la racine du projet.

```bash
read -rp 'Adresse du compte responsable : ' email_admin
php bin/setup-team.php "$email_admin"
```

La commande initialise les droits dans les tables existantes. Elle peut être relancée pour le même compte et refuse de désigner un autre propriétaire. Se reconnecter puis ouvrir **Administration → Mon équipe**. Les comptes historiques autres que le propriétaire restent en lecture seule dans cette liste.

| Fonction | Modules disponibles |
| --- | --- |
| Accueil | Rendez-vous, devis et planning |
| Responsable d’atelier | Accueil, clients, commandes, prestations et tarifs |
| Comptabilité | Facturation, paiements, dépenses et rapports |
| Gestion du site | Prestations, tarifs et page À propos |
| Administrateur | Tous les modules métier et les notifications |

Chaque membre peut éditer son profil. Seul le super-administrateur peut créer des membres, modifier leurs fonctions, suspendre ou réactiver leurs comptes et réinitialiser leurs mots de passe. Chaque opération requiert son mot de passe personnel. Le mot de passe généré est affiché une fois. Le transmettre en privé et demander au membre de le changer dans **Mon profil**. Aucun courriel automatique n’est envoyé.

## Gabarits et ressources visuelles

Les éléments partagés se trouvent dans `app/Views/partials/`. La connexion et les écrans de gestion utilisent uniquement `public/assets/css/admin.css`, avec Inter et les icônes Lucide locales. Les pages publiques chargent `public/assets/css/atelier.css`, `public/assets/css/public.css` et `public/assets/js/public.js`. Les polices Inter et Playfair Display et leurs licences sont servies localement.

## Pages publiques

En local, les pages secondaires utilisent les chemins Apache sous `/index.php/`. Le modèle de production prend aussi en charge les URL courtes. L’accueil présente les trois premières prestations publiées selon l’ordre du catalogue. Le lien « Toutes les prestations » ouvre le catalogue complet. Les cartes masquent les montants de démonstration. Le type d’action détermine le lien vers la demande de devis, la réservation ou la fiche. Le portrait, le début de l’histoire et les compétences de l’accueil proviennent de la version publiée d’À propos.

Les visuels d’ambiance sont des illustrations générées. Pour remplacer le premier visuel, synchroniser les variantes WebP de `app/Views/home.php` avec le tableau de `setupScene` dans `public/assets/js/public.js`. La liste et les légendes de la galerie sont dans `app/Views/pages/galerie.php`. Avant de présenter de véritables réalisations, vérifier leurs droits de publication et adapter le texte d’attribution.

Pour contrôler la navigation, ouvrir le menu mobile avec Entrée puis le fermer avec Échap. Vérifier le retour du focus au bouton. Dans la galerie, agrandir une photo, utiliser les flèches et fermer avec Échap. Sans JavaScript, les liens du menu restent visibles et chaque photo ouvre son fichier. Vérifier aussi les liens des cartes avec les données locales, en contrôlant la prestation sélectionnée dans chaque formulaire.

Les coordonnées et horaires de Contact attendent confirmation. Les quatre documents accessibles depuis le pied de page sont des projets à relire. Voir la [cartographie et les décisions avant publication](docs/confidentialite-et-vente.md).

Les routes `/index.php/confidentialite`, `/index.php/mentions-legales`, `/index.php/cgv` et `/index.php/cookies` sont rendues sans accès à la base. Les vues alimentent le sommaire et les encadrés du composant `app/Views/partials/legal-document.php`. Les paragraphes autorisent des liens HTML statiques de confiance. Ne jamais y injecter de contenu issu des formulaires. Après validation, intégrer les renseignements professionnels autorisés, retirer les encadrés résolus et actualiser la date et le statut de chaque document. Aucun contrôle automatique ne bloque un déploiement de ces brouillons.

- [Mentions obligatoires sur un site professionnel](https://entreprendre.service-public.gouv.fr/vosdroits/F37351?lang=fr)
- [Information des personnes et transparence selon la CNIL](https://www.cnil.fr/fr/conformite-rgpd-information-des-personnes-et-transparence)

## Catalogue administrable

Pour un environnement local où les migrations 001 et 002 sont déjà appliquées, ajouter la migration et les permissions du catalogue, puis initialiser les données d’exemple.

```sh
sudo mysql jeni_rose_couture < database/migrations/003_catalogue.sql &&
sudo mysql jeni_rose_couture < database/seeders/003_permissions_catalogue.sql &&
php bin/seed-catalogue.php
```

Le seeder conserve les entrées déjà présentes et n’active pas le nettoyage. Depuis le tableau de bord, ouvrir **Prestations et tarifs**. La permission `catalog.manage` permet de gérer les catégories et les prestations. Masquer une catégorie retire ses prestations du site. Archiver une prestation la conserve dans la base.

Les photographies envoyées par l’administration sont redimensionnées et réencodées en WebP dans MySQL. L’image d’une prestation masquée ou archivée cesse d’être servie par la route publique du catalogue. Les fichiers d’illustration livrés avec le projet sont des ressources statiques.

Définir `APP_ENV=local` dans le fichier `.env` du poste de développement. Ce réglage permet l’aperçu avant migration et l’affichage des montants de démonstration. Ne pas exécuter le seeder d’exemple sur une base de production. En production, utiliser `APP_ENV=production` et saisir le catalogue confirmé.

## Page À propos

Après la phase catalogue, appliquer la migration et la permission du module :

```sh
sudo mysql jeni_rose_couture < database/migrations/004_a_propos.sql &&
sudo mysql jeni_rose_couture < database/seeders/004_permissions_a_propos.sql &&
php bin/seed-about.php
```

La dernière commande initialise uniquement l’environnement local. Si `storage/local/portrait-jeni-rose.webp` est présent, il devient le portrait initial. Ce fichier est ignoré par Git. Vous pouvez également ajouter le portrait depuis l’éditeur. Les exemples fictifs sont placés dans le brouillon.

Dans **Administration > Contenu du site · À propos**, enregistrer le brouillon, vérifier l’aperçu, puis publier. Les sections et leurs entrées ont des ordres indépendants. L’archivage d’une entrée modifie le brouillon. La page publique conserve sa dernière version jusqu’à la publication suivante. En production, le module refuse la publication d’une biographie ou d’entrées visibles signalées comme fictives.

## Rendez-vous et devis

Appliquer la migration et le seeder de permissions après la phase À propos.

```sh
sudo mysql jeni_rose_couture < database/migrations/005_reservations_devis.sql &&
sudo mysql jeni_rose_couture < database/seeders/005_permissions_demandes.sql
```

- **Site public.** `/index.php/reservation` propose une demande de rendez-vous et une réservation automatique avec récapitulatif. `/index.php/devis` enregistre le projet, les préférences de contact et jusqu’à trois photographies. Les photos sont réencodées en WebP et servies uniquement dans l’administration.
- **Parcours en étapes.** Les formulaires chargent `requests.css` et `requests.js`. Avec JavaScript, le visiteur peut revenir sur ses choix, vérifier sa demande et retirer des images de la sélection locale avant l’envoi. Sans JavaScript, les champs et le bouton d’envoi sont affichés ensemble. Après une erreur serveur, le navigateur impose de sélectionner à nouveau les fichiers.
- **Confirmation.** Une demande manuelle reste en attente. Pour une réservation automatique, le serveur prépare un récapitulatif valable 15 minutes. La disponibilité est contrôlée de nouveau lors de la confirmation. Si le créneau a été pris, le visiteur peut en sélectionner un autre ou demander une date à l’atelier. Le choix du lieu filtre les créneaux proposés quand les deux modes sont disponibles.
- **Disponibilités.** Dans **Rendez-vous et devis > Créneaux**, créer les créneaux en heure de Paris, avec une personne, un atelier ou une zone d’intervention. La réservation automatique nécessite une durée et un mode de prestation configurés dans le catalogue. Un créneau couvre un seul rendez-vous et peut être répété jusqu’à douze semaines.
- **Fermetures.** Fermer un créneau ou les créneaux d’une journée pour une ou toutes les personnes. Les rendez-vous déjà attribués restent visibles dans l’administration. Les changements de réservation et de disponibilité acquièrent le même verrou MySQL avant de vérifier les chevauchements.
- **Gestion.** Le rôle disposant de `requests.manage` peut proposer un créneau, confirmer, refuser ou annuler une demande. Une proposition réserve le créneau jusqu’à sa modification ou son annulation. Les statuts et changements de créneau sont historisés.
- **Devis.** L’administration permet de suivre le statut, le montant proposé, la réponse et les notes internes. La réponse peut être ouverte dans la messagerie du poste. Les notifications SMTP et la transformation d’un devis en commande seront raccordées dans les phases correspondantes.

## Tableau de bord

**Administration > Vue d’ensemble** affiche les données des rendez-vous et des devis. Aucune migration supplémentaire n’est nécessaire après la migration 005. L’affichage des données demande la permission `requests.manage`.

Les périodes sont calculées à l’heure de Paris. Un rendez-vous confirmé compte selon la date du créneau. Les demandes et devis comptent selon la date de dépôt. La liste des prochains rendez-vous reste indépendante du filtre de période.

Le graphique utilise Chart.js 4.5.1, servi localement, et les mêmes chiffres sont disponibles sous forme de tableau. Le code, la version et la licence de la bibliothèque se trouvent dans `public/assets/js/`. [Documentation Chart.js](https://www.chartjs.org/docs/latest/getting-started/integration.html)

## Clients et commandes

Appliquer la migration 006 et attribuer la permission du module :

```sh
sudo mysql jeni_rose_couture < database/migrations/006_clients_commandes.sql &&
sudo mysql jeni_rose_couture < database/seeders/006_permissions_ventes.sql
```

- **Clients.** La migration rattache l’historique des demandes à une fiche unique par adresse e-mail. Les nouveaux formulaires sont liés automatiquement à leur fiche. Une fiche contient les coordonnées, une adresse postale principale et des notes internes. L’archivage conserve son historique.
- **Commandes.** Depuis une fiche client ou la liste des commandes, créer une commande avec ses lignes, quantités et prix unitaires. Le total est calculé au centime côté serveur. L’historique contient un instantané des montants et des lignes à chaque enregistrement.
- **Devis acceptés.** Ouvrir le devis dans **Rendez-vous et devis**, préciser le montant accepté, puis utiliser **Convertir ou ouvrir la commande**. La commande reprend le montant accepté et garde le lien vers son devis d’origine. Une nouvelle conversion ouvre la même commande.
- **Acomptes.** Le champ de la commande indique l’acompte convenu. Le suivi des encaissements sera ajouté avec les paiements. L’affectation utilise provisoirement les personnes et équipes configurées dans le calendrier.

## Finances et factures

Appliquer la migration 007, puis ouvrir **Administration > Finances et factures**.

```sh
composer install
sudo mysql jeni_rose_couture < database/migrations/007_finances_factures.sql &&
sudo mysql jeni_rose_couture < database/seeders/007_permissions_finances.sql
```

- **Paiements.** Enregistrer les règlements et remboursements par commande. Les acomptes convenus dans le module Commandes restent visibles séparément des encaissements.
- **Dépenses.** Créer les catégories puis inscrire les dépenses TTC avec date, libellé et montant. La vue de suivi exporte une synthèse PDF et les registres de la période au format CSV.
- **Factures.** Compléter le profil de facturation avec les données légales confirmées. Depuis une commande, confirmer l’adresse de facturation et les dates. Le modèle couvre les prestations domestiques en euros, avec prix contractuels TTC et un taux de TVA par facture ou la franchise en base. L’émission archive le PDF et son instantané. Un avoir total, numéroté dans la même série, conserve le lien vers la facture corrigée. Enregistrer séparément les remboursements effectués.
- **Numérotation.** Une seule séquence est attribuée dans la même transaction que le stockage du document. Vérifier la série et les mentions applicables à l’entreprise avant toute émission réelle. Pour les opérations concernées par la réforme électronique, la transmission via une plateforme agréée reste à intégrer. [Mentions obligatoires sur une facture](https://entreprendre.service-public.gouv.fr/vosdroits/F31808) · [Facturation électronique et plateformes agréées](https://www.impots.gouv.fr/facturation-electronique-et-plateformes-agreees)

## Notifications

Après la migration financière, créer la file et attribuer l’accès au module.

```sh
composer install
sudo mysql jeni_rose_couture < database/migrations/008_notifications.sql &&
sudo mysql jeni_rose_couture < database/seeders/008_permissions_notifications.sql
```

Les événements sont ajoutés à la file avec la transaction métier qui les produit. Le traitement SMTP se fait depuis la ligne de commande, séparément des requêtes Apache. **Administration > Notifications** indique l’état de la file et permet de relancer un échec ou d’annuler un message en attente.

Pour activer les envois, renseigner le serveur, l’adresse d’expédition et les identifiants SMTP dans `.env` à partir de `.env.example`. Utiliser `MAIL_TRANSPORT=smtp` avec `MAIL_ENCRYPTION=tls` pour STARTTLS ou `smtps` pour TLS implicite, selon le fournisseur. Le mode `none` est réservé aux serveurs de test sur la boucle locale avec `APP_ENV=local`. `MAIL_TEAM_TO` peut recevoir les avis de nouvelle demande pour l’équipe.

```sh
php bin/send-notifications.php
```

Le traitement peut être appelé régulièrement par le planificateur de l’hébergement. Un échec SMTP est réessayé avec délai. En cas d’interruption après acceptation SMTP et avant l’écriture du statut, le serveur peut recevoir une nouvelle tentative avec le même identifiant de message.

Les rappels sont prévus 24 heures avant les rendez-vous confirmés lorsqu’il reste au moins ce délai. Un changement de créneau ou une annulation invalide les rappels en attente. Une réponse de devis est ajoutée à la file via le bouton dédié. Une fois la version correspondante acceptée par SMTP, le devis passe à **Devis envoyé**. Les factures et avoirs sont joints depuis leur archive privée. [Documentation PHPMailer](https://github.com/PHPMailer/PHPMailer)

## Mon profil

Dans le menu du compte en haut à droite, choisir **Mon profil**. Chaque personne habilitée à entrer dans l’administration peut modifier uniquement son propre nom, son e-mail de connexion, sa photo et son mot de passe. Le profil de facturation et le portrait public restent séparés.

Pour une base existante, appliquer la migration avec le compte de maintenance depuis la racine du dépôt. Exemple sous Ubuntu avec MySQL local :

```bash
sudo mysql jeni_rose_couture < database/migrations/009_avatars.sql
```

Sans la table, les initiales restent visibles et la gestion des photos est indisponible. La photo est facultative, privée, réencodée en WebP, limitée à 256 pixels sur son côté le plus long et incluse dans les sauvegardes MySQL. Elle est supprimée avec le compte ou depuis son profil. Les sauvegardes antérieures restent soumises à leur durée de conservation.

Les sessions ouvertes avant cette mise à jour nécessitent une nouvelle connexion. Pour changer d’identifiants, saisir le mot de passe actuel de l’application. Vérifier attentivement la nouvelle adresse, elle prend effet immédiatement sans envoi de confirmation. Les autres sessions seront refusées à leur prochaine requête. Le mot de passe doit respecter la limite de 14 à 72 octets du script de création de compte.
