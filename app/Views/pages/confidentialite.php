<?php
$chapters = [
    'responsable' => ['Qui est responsable de vos données ?', [
        'L’entreprise qui exploite Jeni Rose Couture détermine les usages de vos données. Son identité et son adresse professionnelle doivent figurer dans les <a href="' . $publicBase . '/mentions-legales">mentions légales</a>.',
    ], 'Identité juridique du responsable, adresse postale, contact dédié aux droits et coordonnées du délégué à la protection des données si un délégué est désigné.'],
    'demandes' => ['Rendez-vous et devis', [
        'Pour organiser un rendez-vous ou étudier un devis, nous avons besoin de votre nom, de votre adresse e-mail et de la prestation souhaitée. Un devis demande aussi une description du projet. Le téléphone est nécessaire si vous choisissez un rappel. Pour une réservation directe, vous devez choisir un créneau. Sans ces éléments, la demande concernée ne peut pas être enregistrée.',
        'Les préférences de lieu et de délai, les précisions sur le rendez-vous et les photos sont facultatives. Évitez de transmettre des renseignements médicaux ou des informations sur d’autres personnes.',
        'À l’enregistrement, votre adresse e-mail permet de créer ou de retrouver votre fiche client. L’atelier peut y retrouver vos demandes et suivre les propositions de créneaux et leur historique. Ces démarches préparent, à votre demande, une éventuelle commande. Leur base juridique est l’exécution de mesures précontractuelles.',
    ], ''],
    'photos' => ['Vos photographies', [
        'Vous pouvez joindre jusqu’à trois photos pour expliquer une coupe, un défaut ou une finition. Elles sont converties en WebP et associées au devis, dans un espace réservé aux personnes habilitées. Leur examen sert à préparer la proposition que vous demandez.',
        'L’envoi d’une photo ne donne aucune autorisation de la publier. Toute diffusion à titre d’exemple ou de publicité nécessiterait une démarche distincte. Pour demander le retrait d’une photo, indiquez la référence du devis et le cliché concerné.',
    ], ''],
    'commandes' => ['Commandes et paiements', [
        'Pour réaliser une commande, l’atelier peut utiliser vos coordonnées, votre adresse, les instructions de confection ou de retouche, les articles, quantités, prix, échéances, notes de suivi et échanges. Ce suivi repose sur l’exécution du contrat.',
        'Les factures et avoirs comprennent les coordonnées de facturation et les montants. L’atelier enregistre également les règlements, remboursements, moyens de paiement et références utiles. Les obligations comptables et fiscales justifient la conservation des justificatifs. Le site ne demande pas de numéro de carte bancaire.',
        'Les confirmations, rappels et réponses aux devis utilisent votre adresse e-mail et les informations utiles au dossier. La file d’envoi conserve le contenu et l’état de chaque message. Lorsque l’envoi par e-mail est activé, les factures et avoirs peuvent être joints au message et transiter par le prestataire de messagerie. Ces communications accompagnent votre demande ou votre commande. Les formulaires ne vous inscrivent à aucune liste publicitaire.',
    ], ''],
    'securite' => ['Comptes et sécurité', [
        'L’accès de l’équipe repose sur des comptes nominatifs, des mots de passe hachés et des permissions par rôle. Les connexions et déconnexions peuvent être journalisées avec l’identifiant interne. Les journaux du serveur peuvent contenir l’adresse IP, l’heure et la ressource demandée.',
        'Pour limiter les envois abusifs et les tentatives de connexion, l’application utilise une empreinte de l’adresse IP et un compteur. Cet usage et la gestion des accès reposent sur l’intérêt légitime de l’atelier à protéger les dossiers et le service.',
        'Les formulaires utilisent des jetons de sécurité. Les photos de devis et documents de facturation sont soumis à un contrôle d’accès. Le fonctionnement des <a href="' . $publicBase . '/cookies">cookies de session</a> est détaillé séparément.',
    ], ''],
    'destinataires' => ['Accès, prestataires et transferts', [
        'Les personnes habilitées de l’atelier accèdent aux informations utiles à leurs fonctions. Selon les services retenus, des prestataires d’hébergement, de sauvegarde et d’envoi d’e-mails peuvent traiter certaines données. Les justificatifs peuvent être communiqués aux professionnels comptables mandatés et aux autorités lorsque la loi le prévoit.',
    ], 'Prestataires réellement retenus, pays de stockage et d’accès, sous-traitants et sauvegardes. Pour chaque transfert hors Espace économique européen, préciser le pays, la décision d’adéquation ou les garanties applicables et le moyen d’en obtenir copie.'],
    'conservation' => ['Combien de temps ?', [
        'La durée utile d’un dossier dépend de sa finalité. Pour une demande sans suite, le point de départ à retenir est la clôture des échanges. Pour une commande, il faut distinguer le suivi de la prestation et l’archivage restreint des preuves nécessaires en cas de litige. Les photos doivent être réévaluées dès qu’elles ne sont plus utiles au chiffrage ou à la réalisation.',
        'Les factures et autres pièces justificatives comptables relevant du Code de commerce sont à conserver dix ans à compter de la clôture de l’exercice concerné. Cette obligation ne s’étend pas automatiquement aux photos et aux échanges.',
        'Les délais de validité des sessions et des compteurs ne constituent pas des délais de suppression des données enregistrées.',
    ], 'Durées effectives et purges des dossiers, photos, comptes, notifications, empreintes IP, journaux et sauvegardes. Vérifier les prescriptions et obligations propres à l’activité. Aucune purge générale automatisée n’est attestée.'],
    'droits' => ['Exercer vos droits', [
        'Vous pouvez demander l’accès à vos données, leur rectification et, selon les conditions prévues par le RGPD, leur effacement ou la limitation de leur utilisation. La portabilité peut s’appliquer aux données fournies et traitées automatiquement sur la base du contrat ou du consentement.',
        'Vous pouvez vous opposer aux traitements reposant sur l’intérêt légitime pour des raisons liées à votre situation et, à tout moment, à la prospection. Si un traitement repose sur votre consentement, vous pouvez le retirer pour l’avenir. Une obligation de conservation peut empêcher l’effacement de certaines pièces.',
        'Adressez votre demande au contact du responsable indiqué en début de page. Précisez le droit concerné et, si utile, la date ou la référence du dossier. Un justificatif adapté peut être demandé en cas de doute raisonnable sur votre identité. Une réponse est due en principe sous un mois. Si une prolongation est nécessaire, vous en serez informé dans ce délai. Vous pouvez aussi <a href="https://www.cnil.fr/fr/adresser-une-plainte">saisir la CNIL</a>.',
    ], ''],
    'versions' => ['Évolution de cette politique', [
        'La date en haut de page indique la dernière révision. Toute nouvelle utilisation des données devra être expliquée avant sa mise en œuvre et, si nécessaire, faire l’objet d’un accord distinct.',
    ], ''],
];
require dirname(__DIR__) . '/partials/legal-document.php';
