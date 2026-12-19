<?php
$chapters = [
    'editeur' => ['Édition du site', [
        'Jeni Rose Couture est le nom utilisé par l’atelier pour présenter ses prestations de couture, de retouche et d’entretien textile à Marseille et à Pertuis.',
    ], 'Forme juridique. Pour une entreprise individuelle, nom et prénom suivis de la mention EI ou entrepreneur individuel. Pour une société, dénomination, forme juridique et montant du capital social. Indiquer l’adresse de domiciliation ou du siège, le téléphone et l’adresse électronique professionnels.'],
    'identification' => ['Immatriculation et publication', [

    ], 'SIREN, SIRET de l’établissement concerné, immatriculation au RNE et, le cas échéant, RCS et ville du greffe. Préciser le numéro de TVA intracommunautaire si applicable et l’identité de la personne responsable de la direction de la publication.'],
    'hebergement' => ['Hébergement', [

    ], 'Nom ou dénomination sociale, adresse complète et numéro de téléphone de l’hébergeur du site en production.'],
    'credits' => ['Textes, images et crédits', [
        'Les textes, illustrations et photographies peuvent être protégés par le droit d’auteur. En dehors des usages autorisés par la loi ou par une licence, demandez l’accord du titulaire des droits avant toute réutilisation.',
        'Les polices <a href="/assets/fonts/inter-OFL.txt">Inter</a> et <a href="/assets/fonts/playfair-display-OFL.txt">Playfair Display</a> sont distribuées sous licence Open Font License. Les icônes de gestion proviennent de <a href="/assets/lucide-LICENSE.txt">Lucide</a>.',
    ], 'Auteurs et licences des visuels et du logo, crédits requis, droits de diffusion du portrait et autorisations des personnes représentées.'],
    'contact' => ['Demandes et réclamations', [
        'Pour une question sur vos données, consultez la rubrique <a href="' . $publicBase . '/confidentialite#droits">Exercer vos droits</a>. Pour une difficulté liée à une prestation, consultez les <a href="' . $publicBase . '/cgv#reclamations">modalités de réclamation et de médiation</a>.',
    ], 'Coordonnées du service chargé des réclamations et du médiateur compétent.'],
];
require dirname(__DIR__) . '/partials/legal-document.php';
