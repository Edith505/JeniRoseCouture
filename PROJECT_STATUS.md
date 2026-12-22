# État du projet

**Refonte en phase 8, en attente de validation.** [Résultats de la recette et conditions de mise en ligne](docs/livraison.md). Les sections qui suivent retracent les étapes dans leur ordre historique.

- Phases 1 à 3 validées. Apache exécute PHP 8.5 sur le domaine local. La connexion PDO à MySQL et le débogage Xdebug en ligne de commande ont été testés.
- Phase 4 validée. Le socle MVC comprend le point d’entrée public, le contrôleur, la vue d’accueil et le traitement des requêtes non prises en charge.
- Phase 5 validée. L’autoload Composer et la fabrique PDO sont intégrés. Le contrôle sur la base locale a renvoyé `Connexion PDO : 1`.

## Vérifications de la phase 4

- PHP 8.5.4 : contrôle de syntaxe réussi sur les quatre fichiers PHP.
- Point d’entrée exercé en ligne de commande avec six requêtes simulées : accueil, accès direct à l’index avec paramètres, HEAD, POST (405) et route inconnue (404).
- Contrôle HTTP de l’accueil via Apache confirmé sur le poste.
- La compatibilité PHP 8.3 reste à tester.

## Vérifications de la phase 5

- Dépendances installées et exigences de plateforme vérifiées sous PHP 8.5.4.
- Accueil vérifié via Apache après le passage à l’autoload Composer.

## Phase 6 vérifiée

- Modèle relationnel documenté dans `docs/modele-relationnel.md`.
- Migration 001 appliquée sans erreur sur la base MySQL de test selon le retour utilisateur. Les trois rôles attendus apparaissent après deux exécutions du seeder.
- Les migrations métier seront ajoutées avec les modules qui les utilisent.

## Phase 7 vérifiée en local

- Authentification, permission `admin.access`, sessions, CSRF et limitation des tentatives implémentés.
- Vérifié via Apache : accueil public, formulaire, redirection pour les visiteurs, rejet d’un formulaire sans jeton, refus de la déconnexion par GET et en-têtes de session et de cache.
- Les migrations et la création du premier compte ont été vérifiées par son accès aux pages protégées via Apache. Les identifiants de session changent à la connexion et à la déconnexion. Une ancienne session est refusée après déconnexion. Le rejet des identifiants inconnus et la limitation des tentatives ont été vérifiés sur la base locale.
- La réinitialisation du mot de passe par e-mail dépendra du module de notifications.

## Phase 8 validée

- Gabarits adaptatifs pour l’accueil, la connexion, l’administration et les erreurs publiques.
- Bootstrap 5.3.8 et polices Inter et Playfair Display servis localement. La photographie d’ambiance de l’accueil est une illustration originale générée, optimisée en WebP pour deux tailles d’écran.
- Contrôles sous Chrome à 320, 768 et 1440 px : absence de défilement horizontal, chargement des polices, choix du bon fichier image, connexion et déconnexion.
- La navigation publique renvoie aux sections disponibles. Les pages publiques détaillées et les modules du tableau de bord seront introduits dans leurs phases.

## Phase 9 validée

- Accueil et huit pages publiques disponibles avec le gabarit partagé et la navigation fonctionnelle.
- Tarifs identifiés comme démonstration. Galerie composée de visuels d’illustration.
- Coordonnées et mentions de publication à compléter après confirmation. Réservations et devis restent prévus à la phase 12.
- Réponses HTTP, ressources et accès anonyme à l’administration vérifiés via Apache.
- Les neuf pages ont été contrôlées dans Chrome à 320, 768 et 1440 px. Les images de la galerie se chargent et les questions de la FAQ s’ouvrent avec Entrée.
- Affinage du design effectué avant validation de la phase 9. Bootstrap n’est plus chargé. Les neuf pages publiques et le formulaire de connexion ont été vérifiés sous Chrome à 320, 390, 768 et 1440 px avec les nouveaux styles.
- Nouvelle variante visuelle intégrée à la phase 9. Accueil, pages publiques et formulaire vérifiés sous Chrome aux quatre largeurs prévues. Contraste des accents, boutons et textes de pied de page contrôlé.

## Phase 10 vérifiée en local

- Catalogue MySQL, formulaire de gestion, permission `catalog.manage` et fiches publiques réalisés.
- Vérifications locales avant migration : affichage des six exemples, fiches individuelles, prix de démonstration, nettoyage absent du catalogue, contrôle d’accès et CSRF.
- Migration 003 appliquée. Création, modification, publication, téléversement WebP, rejet d’un fichier texte, masquage par catégorie et archivage vérifiés via Apache. La prestation de test et sa catégorie ont été retirées après les essais.
- Le seeder a été relancé sans modifier les entrées existantes. Les formulaires d’administration et la fiche publique ont été vérifiés dans Chrome à 320, 768 et 1440 px.

## Phase 11 vérifiée en local

- Éditeur, aperçu privé, publication transactionnelle et gestion des photographies développés.
- Portrait optimisé et conservé hors du dépôt. Biographie et parcours fictifs disponibles dans le brouillon après initialisation.
- Migration 004 appliquée. Portrait publié, aperçu privé, téléversement, archivage, restauration et séparation du brouillon ont été vérifiés via Apache. Le refus de publier une biographie fictive en mode production a été vérifié.

## Phase 12 vérifiée en local

- Migration 005 appliquée. Réservation automatique et demande de rendez-vous testées via Apache, y compris la concurrence sur un créneau.
- Créneaux, fermeture de journée, réaffectation et historique vérifiés. Les créneaux de rendez-vous futurs utilisent l’heure de Paris à l’écran et UTC en base.
- Devis avec photographie, protection de son accès, montant décimal et réponse administrateur vérifiés. Les données fonctionnelles de test ont été retirées.
- La conversion du devis en commande et les envois SMTP sont prévus dans les phases Commandes et Notifications.
- Formulaires publics, liste des rendez-vous et écrans de créneaux contrôlés dans Chrome à 320, 768 et 1440 px.

## Phase 13 vérifiée en local

- Tableau de bord alimenté par MySQL et protégé par la permission du module. Aucun changement de schéma.
- Vérifiés sur des données temporaires : quatre compteurs, agrégation aux bornes d’un changement d’heure, filtres, protection des données, classement et prochains rendez-vous.
- Graphique Chart.js et rendu contrôlés dans Chrome à 320, 768 et 1440 px. Les données temporaires ont été retirées.
- Clients, commandes et indicateurs financiers seront raccordés dans leurs phases respectives.

## Phase 14 vérifiée en local

- Fiches clients, historique, création et modification de commandes, et conversion des devis développés.
- Contrôles de syntaxe, calcul exact des montants et regroupement des contacts vérifiés.
- Migration 006 appliquée. Via Apache, le rattachement des rendez-vous et devis à une fiche unique, l’archivage, la réactivation, les commandes multilignes et la conservation des prix ont été vérifiés. Deux conversions simultanées d’un devis accepté ont produit une seule commande. Les données de test ont été retirées.

## Phase 15 vérifiée en local

- Registres, synthèses, exports, factures et avoirs développés. L’accès est protégé par la permission `finance.manage`.
- Calcul de la TVA et PDF de démonstration vérifiés, dont une facture de 25 lignes sur deux pages.
- Migration 007 appliquée. Numérotation, archivage, avoirs, paiements partiels et remboursements vérifiés en transaction annulée. Les cinq écrans et les exports PDF et CSV ont été vérifiés via Apache. Les mentions propres à l’entreprise restent à renseigner et à vérifier avant utilisation réelle.

## Phase 16 vérifiée en local

- Migration 008 appliquée. Déclenchement des événements, remplacement et annulation des rappels, passage du devis au statut envoyé et relances vérifiés en base dans une transaction annulée.
- PHPMailer et pièces jointes vérifiés avec un serveur SMTP simulé sur la boucle locale. Accès à l’administration, filtre et protection CSRF vérifiés via Apache.
- Les envois réels sont désactivés. Le serveur SMTP de l’entreprise et l’exécution périodique restent à configurer lors de la mise en service.

## Refonte du site public · phase 2

- Base de travail locale de la phase 16 (`5e301f0`). Accueil, catalogue, navigation, présentation de l’atelier, galerie, FAQ et contact intégrés. Les formulaires continuent d’utiliser les parcours existants.
- Apache et MySQL locaux, PHP 8.5.4. Syntaxe vérifiée sur 84 fichiers, connexion PDO réussie, 39 liens et ressources internes en HTTP 200, page inconnue en 404 et trois routes privées redirigées vers la connexion.
- Chrome à 320, 390, 768, 1024 et 1440 px. Quatorze pages ou variantes par largeur, dont les deux modes de réservation et la connexion. Aucune barre de défilement horizontale. Menu mobile, retour du focus, galerie au clavier, FAQ, navigation du bandeau et présélection des prestations contrôlés. Vérifications complémentaires avec animations réduites et JavaScript désactivé.
- Les essais de cette phase s’arrêtent avant la soumission de demandes. Les tests d’écriture des parcours clients relèvent de la phase 3. Exécution sous PHP 8.3 à vérifier. La galerie utilise des illustrations. Coordonnées professionnelles à confirmer.

## Refonte des parcours clients · phase 3

- La version publiée sur GitHub à la fin de la phase 2 (`0f5fe0a`) intègre les notifications de la phase 16. Le contenu a été comparé au commit local `67c5f3d`.
- Parcours de rendez-vous et de devis, aperçu local des photos, récapitulatifs et messages de confirmation intégrés. Les six prestations de la base locale ont un lieu à confirmer et une durée à renseigner. Pour proposer des créneaux, vérifier le paramétrage du catalogue et du planning avec l’atelier.
- PHP 8.5.4, 88 fichiers vérifiés. Apache et Chrome à 320, 390, 768, 1024 et 1440 px. Affichage, présélection, progression, retour, validation conditionnelle du téléphone, limite de trois photos, aperçu et retrait vérifiés. Les champs du devis sont accessibles sans JavaScript.
- Tests d’écriture avec données fictives et MySQL 8.4 isolé. Demande manuelle en attente, devis et photos WebP, filtre du lieu, modification avant confirmation, date en heure de Paris, demandes concurrentes, reprise après conflit, accès anonyme à une pièce jointe, rejet CSRF, fichier incorrect et limitation HTTP 429 vérifiés. Deux séries concurrentes ont abouti chacune à une réservation unique. Notifications uniquement mises en file.
- Prochaine étape après validation de la phase 3, modernisation de l’administration. La compatibilité en exécution sous PHP 8.3 reste à vérifier.

## Refonte de l’administration · phase 4

- Phase 3 validée et publiée sur master au commit 515704a. Phase 4 locale en attente de validation.
- Navigation par permission, compte, indicateurs, périodes, graphiques et listes modernisés. Les listes sont découpées en pages de dix au sein des résultats déjà renvoyés par le serveur. Sans JavaScript, les résultats restent visibles et les tableaux détaillent les graphiques.
- PHP 8.5.4, contrôle de syntaxe des 89 fichiers PHP. Connexion disponible sous Apache. Tests fonctionnels sur serveur PHP et MySQL 8.4 isolé avec données fictives. Accès anonyme, trois rôles avec droits distincts, refus HTTP 403, CSRF, création de client, déconnexion, indicateur de dépense et exports CSV et PDF vérifiés.
- Chrome, 21 vues ou variantes à 320, 390, 768, 1024 et 1440 px sans débordement global. Contrôles du volet mobile au clavier, de la pagination, des périodes, des graphiques, du refus d’archivage et du menu utilisateur.
- Exécution sous PHP 8.3 et cycle complet d’émission des factures et avoirs à revérifier. Aucune modification des calculs, règles de réservation ou tables applicatives.

## Refonte · phase 5 · confidentialité et informations légales

- Phase 4 validée et publiée sur master sous 5736f78. Arbre Git identique à b05a7aa.
- Quatre projets de documents reliés au pied de page. Voir la cartographie et les validations dans [confidentialité et vente](docs/confidentialite-et-vente.md). Aucun déploiement, changement de base ou envoi de notification.
- PHP 8.5.4, syntaxe des 93 fichiers vérifiée. Contrôle de 51 liens locaux et ancres. Apache local et Chrome, neuf pages à 320, 390, 768, 1024 et 1440 px. Contrôle des sommaires, liens de pied de page, notices et largeur. GET et HEAD acceptés sur les quatre documents, POST refusé avec 405. Deux cookies de session observés selon le parcours. Aucun cookie émis à la consultation des documents.
- Restent à valider les données professionnelles, les prestataires, les durées, les conditions de vente, les droits sur les images et les paramètres de production. La phase 6 attend la validation de la phase 5.

## Refonte · phase 6 · sécurité

- Phase 5 validée et publiée sur master au commit 6d95594. Arbre identique au commit local 651604d.
- Phase 6 locale en attente de validation. [Contrôles, résultats et procédure de reprise](docs/securite-production.md). Aucun déploiement ni opération sur les données réelles.
- PHP 8.5.4, MySQL 8.4 et Apache local en HTTPS de test. Exercices des permissions, sessions, formulaires, documents, commandes, réservations concurrentes, SMTP local et restauration chiffrée. Après mise à jour des deux dépendances concernées, aucun avis dans le nouvel audit Composer du verrou.
- À vérifier sur la cible PHP 8.3 et l’hébergement définitif. Actualiser l’outil Composer du poste par le canal de maintenance Ubuntu, renouveler les secrets déjà partagés, définir la gestion des clés et la planification des sauvegardes. Phase 7 après validation.

## Refonte · phase 7 · référencement, performances et accessibilité

- Phase 6 validée et publiée sur master au commit a5fa623. Arbre identique à 136264b.
- Phase 7 locale. 99 fichiers PHP vérifiés sous PHP 8.5.4. Tests de sécurité et de référencement réussis. Plan local de 15 URL et contrôle de 45 destinations. Les routes courtes et historiques ont été testées dans une copie sous Apache HTTPS avec MySQL isolé.
- [Mesures et vérifications détaillées](docs/referencement-performance.md). Accueil à 1 440 px, environ 18 % de ressources transférées en moins. Vérifications automatiques d’accessibilité sur 20 pages à deux largeurs, interactions sur cinq largeurs. Aucun déploiement ni activation d’indexation.
- Validation de la phase 7 attendue avant la phase 8. Restent notamment la confirmation du domaine et des contenus, l’audit manuel d’accessibilité, les mesures de terrain et la vérification sur PHP 8.3.

## Refonte · phase 8 · validation et livraison

- Phase 7 validée et publiée sur master au commit 18c0ffc. Arbre identique à a74999e.
- Recette isolée réussie avec Apache, PHP 8.3.6 et 8.5.4, MySQL 8.4.13, 100 fichiers PHP par version. Concurrence, administration, prix, règlements, documents, SMTP local et restauration vérifiés. Chrome testé à cinq largeurs.
- [Rapport et procédure de déploiement](docs/livraison.md). Aucun déploiement. Restent à confirmer les contenus, les textes légaux, le domaine, les secrets, l’hébergement, les tâches, le SMTP externe et les sauvegardes réelles. Mettre Composer à jour avant livraison.

## Thème clair de la vitrine · 21 décembre 2026

- Accueil en deux volets, liens vers les tarifs, la réservation et le contact, cartes de prestations blanches. Styles limités au site public. Aucun changement de données, de tarif ni de traitement métier.
- Tests PHP de sécurité et de référencement réussis. Chrome sur Apache local à 320, 390, 768, 1 024 et 1 440 px pour les parcours clients, le menu et la galerie. Contrôles automatiques axe sur 20 pages à 390 et 1 440 px sans violation signalée. Ces contrôles ne remplacent pas un audit manuel.
- Version locale à valider. L’archive de livraison 73dfec6 reste celle de la phase 8.

## Thème clair de l’administration · 21 décembre 2026

- Vitrine validée et publiée sur master au commit 6c4c833, contenu identique à ca1c806.
- Administration locale à valider. Logo de la vitrine, cartes blanches, navigation et boutons corail, graphiques et écran de connexion harmonisés. Les droits, les calculs et le schéma restent inchangés.
- Chrome avec données fictives sous Apache HTTPS et MySQL isolé. Les 14 entrées de navigation et 7 variantes ont été ouvertes à 320, 390, 768, 1 024 et 1 440 px sans débordement horizontal global. Menu mobile, retour du focus, changement de période, graphiques et déconnexion vérifiés.
- Contrôles axe après correction des libellés du profil et des dates. Aucune violation détectée sur la connexion, le tableau de bord, les clients, le catalogue et les rapports contrôlés. Tests PHP de sécurité et de référencement et recette de livraison réussis. Aucun déploiement.

## Menus sans trait latéral · 21 décembre 2026

- Vérification Chrome sur les 14 rubriques administratives et les 4 pages légales à 390 et 1 440 px. Fond rose et texte corail conservés, sans bordure ni ombre latérale. Recette isolée réussie.

## Profil personnel · 21 décembre 2026

- Page locale accessible depuis le menu du compte. Aucun droit supplémentaire ni modification du profil de facturation. La migration 009 est nécessaire pour les photos.
- Recette sur base MySQL isolée avec PHP 8.3 et 8.5. Vérification de la séparation des comptes, des entrées invalides, des doublons d’e-mail, de la photo privée, des anciens identifiants et de la révocation des autres sessions. Chrome à 320, 390, 768, 1 024 et 1 440 px. Contrôles automatisés axe à 390 et 1 440 px.

## Champs soulignés dans l’administration

- Style commun à l’administration et à sa page de connexion. Les boutons, cases à cocher, boutons radio et formulaires publics conservent leur présentation.
- Chrome sur serveur de test isolé avec données fictives. Contrôle de 119 champs sur 22 vues aux largeurs de 320, 390 et 1 440 px, plus la connexion. Recette de livraison réussie.

## Mon équipe

- Le compte administrateur local existant a reçu le rôle de super-administration. Aucun compte supplémentaire n’a été créé sur la base locale. Une nouvelle connexion est nécessaire.
- Recette isolée réussie sous PHP 8.3 et 8.5 avec MySQL. Vérifications des cinq fonctions, des accès directs GET, HEAD et POST, de la protection du propriétaire et des sessions après changement des droits. Tests de sécurité et SEO réussis.
- Chrome à 320, 390 et 1 440 px pour la liste, la création et la gestion d’un membre. Aucun débordement horizontal ni violation signalée par axe aux deux largeurs auditées (390 et 1 440 px).

## Fond blanc dans l’administration

- Contrôle de la feuille de style commune. Les dégradés restants sont réservés à la page de connexion.

## Rétablissement des bordures des formulaires

- Retour au style des champs antérieur au soulignement. Contrôle Chrome sur 118 champs dans 22 vues à 320, 390 et 1 440 px, ainsi que sur la connexion. Vérification du contour au focus sur le profil. Recette de livraison réussie.
