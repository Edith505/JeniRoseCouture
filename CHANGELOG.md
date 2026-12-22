# Journal des changements

## Phase 4

- Ajout du point d’entrée PHP, du premier contrôleur et des vues d’accueil et d’erreur.
- Ajout de la documentation du projet et des exclusions Git pour les fichiers locaux.

## Phase 5

- Ajout de l’autoload PSR-4 et du verrou Composer.
- Ajout de la configuration locale via `.env` et d’un contrôle PDO en ligne de commande.

## Phase 6

- Documentation du modèle relationnel et des transactions métier.
- Ajout de la migration initiale des comptes et des permissions et du seeder des rôles.

## Phase 7

- Ajout du formulaire de connexion, de la déconnexion et du contrôle des permissions.
- Ajout de la migration de limitation des tentatives et du script de création du premier compte administrateur.

## Phase 8

- Ajout de la charte et des gabarits PHP partagés pour le site et l’administration.
- Ajout d’une photographie d’ambiance optimisée et de ressources de style servies localement.

## Phase 9

- Ajout des pages À propos, Prestations, Tarifs, Galerie, Contact et FAQ.
- Ajout des versions locales de préparation des mentions légales et de la confidentialité.
- Ajout d’une navigation publique commune et de deux illustrations WebP pour la galerie.
- Affinage de la direction éditoriale de l’accueil, ajout de six illustrations de prestations et passage à une feuille de style autonome.
- Ajustement de la palette selon la nouvelle maquette. Rose plus vif, cartes lilas et bleu poudré, photographie lumineuse et pied de page bleu nuit.

## Phase 10

- Catalogue MySQL avec gestion des catégories, tarifs, statuts et photographies.
- Fiches publiques par prestation et publication conditionnée par le statut de la catégorie et de la prestation.
- Migration et seeder du catalogue local, avec nettoyage désactivé.

## Phase 11

- Ajout de l’éditeur À propos avec aperçu, ordre, visibilité et archivage.
- Intégration du portrait dans l’initialisation locale, avec séparation du brouillon et de la version publiée.

## Phase 12

- Ajout de la réservation automatique avec récapitulatif et des demandes de rendez-vous.
- Ajout des créneaux administrables, des répétitions hebdomadaires, des fermetures et de l’historique des rendez-vous.
- Ajout du dépôt de devis avec photographies privées ainsi que du suivi du montant, de la réponse et du statut.

## Phase 13

- Remplacement de la vue d’ensemble par un tableau de bord alimenté par les rendez-vous et les devis.
- Ajout des périodes, d’un graphique avec équivalent tabulaire, du classement des prestations et de la liste des rendez-vous à venir.

## Phase 14

- Ajout des fiches clients, de l’archivage et de l’historique lié aux demandes.
- Ajout des commandes, de leurs lignes, statuts, prix et historique.
- Ajout de la conversion d’un devis accepté en commande et du suivi clients et commandes dans la vue d’ensemble.

## Phase 15

- Ajout des registres de paiements, remboursements et dépenses.
- Ajout de la facturation numérotée, des PDF archivés, du profil émetteur et des avoirs.
- Ajout des synthèses, du graphique financier et des exports CSV et PDF.

## Phase 16

- Ajout d’une file de notifications pour les rendez-vous, devis, commandes, factures et avoirs.
- Ajout des rappels, de la relance SMTP avec délai et de l’historique de traitement.
- Ajout de l’écran d’administration et d’un traitement SMTP en ligne de commande.

## Refonte · phase 2

- Nouvel accueil avec bandeau à navigation manuelle, trois prestations issues du catalogue, portrait et présentation publiés, étapes du projet et accès au rendez-vous et au devis.
- Nouveau menu mobile et galerie accessible avec navigation au clavier, réduction des animations et liens utilisables sans JavaScript.
- Cartes photographiques, tarifs confirmés et liens contextualisés vers les formulaires. Mise à jour des gabarits publics, de la FAQ, de la page Contact et du pied de page.
- Correction du focus à l’ouverture du menu et du repli de la navigation sans JavaScript, vérifiée dans Chrome.

## Refonte · phase 3

- Formulaires publics par étapes, contrôle des champs et récapitulatif avant envoi. La sélection d’une prestation est reprise lors du passage à la consultation des disponibilités.
- Filtrage des créneaux par lieu, résumé modifiable et conservation des coordonnées après un conflit à la confirmation.
- Aperçu et retrait des photographies de devis avant l’envoi, indication du champ à corriger et confirmations distinctes selon le type de demande.

## Refonte · phase 4

- Séparation des styles de la vitrine et de l’administration, y compris la connexion. Inter et icônes Lucide locales, navigation par permission, menu mobile et compte connecté.
- Cartes d’activité et financières, périodes, histogramme et anneau Chart.js avec données textuelles. Nouvelle présentation du planning et des prochains rendez-vous.
- Harmonisation des formulaires, confirmations, tableaux, statuts et navigation par pages dans les résultats. Maintien des filtres et exports existants.

## Refonte · phase 5

- Politique de confidentialité, mentions légales, informations sur les cookies et projet de CGV. Sommaires, navigation croisée et encadrés de validation.
- Notices à la collecte sur les demandes et la connexion. Cartographie des traitements et points à confirmer avant publication.

## Refonte · phase 6

- Sessions distinctes, HTTPS obligatoire hors du mode local, protections HTTP et CSP des graphiques. Accès aux PDF et photos lié à la session et au document.
- Filtrage de l’historique client par permission, lecture des seules coordonnées utiles à la facturation, contrôle des fichiers et des identifiants, protection contre les doubles créations de commandes.
- PHPMailer 7.5.0 et phpdotenv 5.8.1. Ajout du test de sécurité, des exemples de configuration de production et d’une sauvegarde MySQL chiffrée.

## Refonte · phase 7

- Titres et descriptions par page, Open Graph, favicon, URL canoniques, données structurées et plan XML des pages publiques. URL courtes activables dans Apache, anciennes routes conservées.
- Vignettes WebP, chargement conditionnel de la galerie, allègement de la feuille publique, stabilisation du menu mobile et restitution du focus après consultation d’une image.
- Réutilisation de la configuration et des connexions publiques, sélection limitée sur l’accueil et revalidation des images publiques. Guide et tests de référencement.

## Refonte · phase 8 · recette et livraison

- Ajout de tests isolés sous Apache et MySQL, avec scénarios PHP concurrents, vérification des droits, des règlements et des PDF, simulation SMTP et restauration chiffrée.
- Documentation de la compatibilité PHP 8.3 et 8.5, des résultats, des décisions en attente et du retour arrière. Aucune modification du schéma ou des calculs métier.

## 21 décembre 2026 · Thème clair

- Vitrine sur fond clair, accents corail, titres sans empattement et cartes de prestations blanches. Conservation du logo, du catalogue et du carrousel.
- Accueil avec accès direct au devis en ligne, aux prestations, aux tarifs, aux rendez-vous et au contact. Disposition adaptée aux petits écrans.

## 21 décembre 2026 · Administration claire

- Logo et palette de la vitrine sur la connexion et les écrans de gestion. Les graphiques partagent les couleurs de leurs légendes avec les styles de l’administration.
- Mise en évidence des demandes à traiter et amélioration des noms accessibles du menu du compte et du sélecteur de dates.

## 21 décembre 2026 · Menus

- Retrait du trait gauche des liens actifs dans les menus administratifs et légaux.

## 21 décembre 2026 · Mon profil

- Ajout du profil personnel dans le menu du compte. Modification du nom, de l’adresse de connexion et du mot de passe, avec confirmation du secret actuel pour les changements d’identifiants et renouvellement de la session.
- Photo personnelle privée et facultative, avec retour aux initiales après suppression. La migration 009 crée la table des avatars. Les sessions antérieures à cette version demandent une reconnexion.

## Formulaires de l’administration

- Les champs de saisie, listes de sélection, zones de texte et sélecteurs de fichier utilisent une bordure inférieure unique. Le trait devient plus épais et corail au focus.

## Gestion des membres de l’atelier

- Ajout de « Mon équipe » et de cinq fonctions aux droits prédéfinis. Le compte responsable est désigné en ligne de commande.
- Contrôle côté serveur des accès, vérification du mot de passe du responsable et révocation des sessions lors des changements de fonction, suspensions et réinitialisations.

## Fond du tableau de bord

- Fond blanc commun aux pages administratives et au bloc du profil. Les indicateurs et les commandes conservent leurs couleurs.

## Retour aux champs encadrés

- Rétablissement des bordures arrondies sur les quatre côtés des champs administratifs et du contour au focus. Le fond blanc du tableau de bord est conservé.
