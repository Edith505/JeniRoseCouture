# Sécurité et préparation du serveur

Revue du 19 décembre 2026. Les tests ont utilisé des données fictives dans une copie de l’application. Ils ne certifient ni l’hébergement définitif ni la conformité juridique.

## Contrôles applicatifs

- Le point d’entrée limite les méthodes et les routes. En dehors de `APP_ENV=local`, le transport HTTPS est obligatoire avant ouverture d’une session. PHP se fie au signal HTTPS de son serveur. Un en-tête envoyé par le client ne suffit pas.
- `WebSecurity` sépare les sessions des demandes et de l’administration. Cookies limités à l’hôte, HttpOnly, SameSite=Lax, Secure en HTTPS. Renouvellement à la connexion et à la déconnexion. Expiration de l’accès après 30 minutes sans activité ou 8 heures au total. Lors de la mise à jour, les anciennes sessions sans marqueur sont renouvelées. Terminer les saisies en cours avant la bascule.
- Les mots de passe sont vérifiés avec password_verify. Le compte doit être actif et autorisé. Le formulaire répond de manière générique. Les compteurs par empreinte IP des connexions et des demandes sont distincts, avec une fenêtre de 15 minutes. Sur un réseau partagé, plusieurs utilisateurs peuvent atteindre la même limite. Contrôler la gestion des adresses si un proxy est ajouté.
- Les POST de gestion exigent un jeton CSRF de la session. La création manuelle d’une commande possède aussi une clé propre à chaque formulaire, consommée après succès. Les 20 derniers formulaires de création encore ouverts sont conservés. Les demandes publiques ont leurs jetons et clés de soumission propres. Les contrôles de concurrence des réservations et les transactions financières restent en place.
- Le serveur valide les champs et les identifiants. Les paramètres de données passent par PDO et les requêtes préparées avec émulation désactivée. Les vues encodent les valeurs dynamiques. Le script d’administration et les graphiques exigent un nonce CSP à chaque réponse. Les aperçus locaux des photos de devis nécessitent les URL blob dans la politique des images.
- Les photos sont contrôlées sur le fichier transféré et le contenu décodable en JPEG, PNG ou WebP. Maximum 2 Mio par fichier, trois photos par devis, 4 096 pixels par côté et 10 millions de pixels. Le réencodage crée une nouvelle image WebP de 1 200 pixels au plus par côté, sans recopier les métadonnées du fichier original.

## Droits à vérifier à chaque changement de rôle

Le droit `admin.access` et un compte actif sont nécessaires. Le serveur vérifie ensuite les permissions de chaque fonctionnalité, y compris pour les téléchargements et les requêtes HEAD.

| Droit supplémentaire | Périmètre |
| --- | --- |
| catalog.manage | Catalogue, tarifs et catégories |
| about.manage | Brouillon, aperçu, images et publication À propos |
| requests.manage | Rendez-vous, créneaux, devis et photos privées |
| sales.manage | Clients et commandes. L’historique des demandes et la conversion d’un devis exigent aussi requests.manage |
| finance.manage | Rapports, montants, factures, avoirs et coordonnées utiles à la facturation |
| notifications.manage | File de messages, destinataires et relances. La mise en file manuelle d’une réponse au devis exige aussi requests.manage |

Les permissions couvrent l’ensemble du module pour cet atelier. Elles ne filtrent pas les dossiers par employé. Les liens des photos, factures et avoirs sont associés au type de document, à son numéro interne et à la session qui a affiché la fiche. Réouvrir la fiche après une reconnexion. Ces liens ne sont pas des liens de partage. Les rapports CSV et PDF sont générés pour la personne habilitée aux finances. Les téléchargements déjà enregistrés sur un poste doivent être protégés sur ce poste.

## Déploiement à préparer

1. Utiliser une version maintenue de PHP avec les extensions du projet et une version corrigée de Composer. Installer depuis le verrou avec `composer install --no-dev --prefer-dist --optimize-autoloader`. Vérifier `composer check-platform-reqs --no-dev`, `composer audit --locked --no-dev` et `php tests/security.php`. Tester aussi sur PHP 8.3 avant de choisir cette version.
2. Adapter [le modèle Apache](../deploy/apache-production.conf.example) et [les réglages PHP](../deploy/php-production.ini.example) au domaine, aux certificats et au SAPI réels. Le modèle suppose une terminaison TLS directe. Avec PHP-FPM, configurer le pool et vérifier la transmission effective de HTTPS et APP_ENV. Vérifier les redirections, le certificat, son renouvellement et le fonctionnement intégral en HTTPS avant d’activer HSTS pour un an. Ne jamais ouvrir un répertoire parent de public. Définir ServerTokens Prod et ServerSignature Off au niveau global. Vérifier la configuration avec apache2ctl configtest avant rechargement.
3. Séparer les comptes d’administration SQL, de sauvegarde et d’exécution. Accorder les seuls droits nécessaires. Placer les secrets hors de public et de Git, lisibles uniquement par les processus concernés. Définir APP_ENV=production sans valeur contradictoire. Renouveler les secrets déjà communiqués, restreindre les accès aux journaux et définir une rotation. Ne jamais journaliser les paramètres de requête, corps, cookies ou jetons. Vérifier aussi les journaux des intermédiaires. Ne pas activer Xdebug sur le serveur public.
4. Choisir un dossier privé de sessions et de fichiers temporaires. Tester l’expiration et le nettoyage. N’autoriser aucune écriture de l’application dans public. Vérifier les politiques d’archivage, les sauvegardes et les droits de lecture des exports. Utiliser TLS pour le SMTP et valider le prestataire avant activation.
5. Refaire les tests de rôle, de réservation, d’aperçu des photos, de gestion et d’export en préproduction. Confirmer la configuration et les coordonnées avec l’atelier avant toute mise en ligne.

## Sauvegarde et restauration

Les pièces jointes, photos administrées, instantanés et PDF sont en base. Les ressources statiques, le code versionné, les réglages et les secrets se restaurent séparément. La sauvegarde porte sur les tables InnoDB du schéma actuel. Ne pas la lancer pendant une migration.

Sur le serveur de sauvegarde, préparer un fichier client MySQL réservé à son propriétaire (mode 600), un répertoire privé hors projet et la clé publique GnuPG dont l’empreinte et la confiance ont été vérifiées. Garder la clé privée de restauration séparément. Exemple avec des variables à renseigner dans le terminal :

```bash
bin/backup-mysql.sh "$MYSQL_CNF" "$DB_NAME" "$BACKUP_DIR" "$GPG_FINGERPRINT"
```

Le script produit une archive compressée et chiffrée sans écrire de SQL en clair. Conserver une copie hors site avec contrôle d’accès et protection contre l’écrasement. Décider avec l’atelier de la fréquence, de la rétention, du responsable et des alertes en cas d’échec. Aucune planification n’est activée.

Sur une machine de reprise isolée, créer une base **vide et distincte**, désactiver les envois SMTP et arrêter les tâches de file. Vérifier la provenance et l’intégrité de l’archive puis, avec Bash :

```bash
set -o pipefail
gpg --decrypt "$ARCHIVE" | gzip -dc | mysql --defaults-file="$RESTORE_CNF" "$EMPTY_RESTORE_DB"
```

En cas d’échec, écarter la base partielle. Comparer les tables, les effectifs, la séquence de facturation et les empreintes des documents avec le relevé de référence. Tester les droits, la consultation de dossiers et les PDF avant une éventuelle bascule. Réconcilier la file restaurée avec les e-mails déjà envoyés. Répéter cet exercice après tout changement de schéma et avant la mise en service.

## Vérifications effectuées

- Apache 2.4, certificat de test, MySQL 8.4 et PHP 8.5.4. Modèle Apache adapté aux ports de la boucle locale. Contrôles du HTTPS, de la redirection, des cookies, des en-têtes et de l’absence de paramètres dans le journal d’accès. Le fichier PHP de production est un modèle à adapter.
- Utilisateurs fictifs avec droits distincts, 17 routes, authentification, sessions renouvelées, expiration, CSRF, compteur prérempli, retrait d’accès, historique limité, protection des documents et refus de réutilisation après déconnexion.
- Deux demandes concurrentes pour le même créneau, une seule confirmation. Validation des champs, formats de photos, limites, réencodage WebP et répétition. Création d’une commande, contrôle de double envoi, émission de facture puis d’avoir, téléchargement, rapports PDF et CSV.
- Chrome sur 14 rubriques de gestion et cinq parcours publics, graphiques et aperçu local des photos sous CSP. Essai SMTP en boucle locale avec pièce jointe, sans prestataire externe.
- Sauvegarde chiffrée puis restauration dans une seconde base. Comparaison des nombres de tables, commandes et notifications, ainsi que des empreintes des six photos et deux PDF de test.
- Audit du verrou Composer après correction de PHPMailer et phpdotenv. Chart.js 4.5.1 comparé octet pour octet par empreinte avec la distribution npm. Aucun avis retourné par OSV pour cette version lors du contrôle. Les icônes Lucide sont un fichier SVG statique. Les avis de sécurité évoluent, refaire ces contrôles avant diffusion.
