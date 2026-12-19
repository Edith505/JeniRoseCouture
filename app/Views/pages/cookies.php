<?php
$chapters = [
    'usage' => ['Quand un cookie est-il créé ?', [
        'Un cookie de session contient un identifiant qui relie votre navigateur à des informations temporaires conservées sur le serveur. La consultation des pages de présentation ne nécessite pas de session. L’application utilise deux cookies distincts, selon la page que vous ouvrez.',
    ], ''],
    'demandes' => ['Rendez-vous et devis', [
        '<code>jeni_requests</code> protège les formulaires, aide à éviter les envois en double et permet de vérifier une réservation avant confirmation. Le récapitulatif d’une réservation directe reste valide quinze minutes. Ce délai concerne la confirmation, indépendamment de la durée du cookie.',
    ], ''],
    'equipe' => ['Accès de l’équipe', [
        '<code>jeni_admin</code> sert à authentifier les membres de l’équipe et à sécuriser les actions de gestion. L’accès authentifié expire après trente minutes d’inactivité ou huit heures après la connexion, au plus tard. La déconnexion met fin à cet accès.',
    ], ''],
    'choix' => ['Durée et réglages', [
        'Dans la configuration vérifiée, ces cookies n’ont pas de date d’expiration persistante. Ils prennent normalement fin avec la session du navigateur, qui peut être restaurée selon vos réglages. Vous pouvez les supprimer ou les bloquer dans votre navigateur. Cela peut interrompre une demande ou empêcher la connexion.',
        'Ces cookies sont nécessaires au fonctionnement des services demandés. Aucun traceur publicitaire ni outil de mesure d’audience externe n’a été identifié dans cette version. Aucun choix publicitaire n’est donc demandé. Consultez aussi la <a href="' . $publicBase . '/confidentialite">politique de confidentialité</a>.',
    ], 'Contrôler les réglages du serveur définitif et les éventuels traceurs ajoutés par l’hébergement. Bloquer tout futur traceur soumis au consentement tant qu’un choix valable n’a pas été recueilli.'],
];
require dirname(__DIR__) . '/partials/legal-document.php';
