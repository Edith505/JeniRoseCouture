<?php
$chapters = [
    'champ' => ['Avant de commander', [
        'Ce document de travail concerne les prestations de Jeni Rose Couture destinées aux particuliers. Il doit être complété avant toute utilisation contractuelle. Sur ce site, vous pouvez demander un devis ou convenir d’un rendez-vous. Ces formulaires ne permettent pas de payer une commande en ligne.',
        'Les conditions applicables et les informations propres à votre pièce doivent vous être communiquées avant votre engagement, par exemple avec le devis sur un support que vous pouvez conserver.',
    ], 'Identité et coordonnées du vendeur, prestations et zones couvertes, nature des rendez-vous et éventuelles conditions distinctes pour la clientèle professionnelle.'],
    'devis' => ['Devis et accord', [
        'Pour savoir ce qui sera réalisé, vérifiez la description du vêtement, les fournitures, les mesures, les finitions, les essayages et la date envisagée. Signalez les particularités du tissu ou les défauts connus avant toute intervention.',
    ], 'Caractère gratuit ou payant du devis, durée de validité, mode d’acceptation, instant de formation du contrat et remise d’une copie de l’accord. Préciser les règles selon que la commande est conclue à l’atelier, à distance ou à domicile.'],
    'prix' => ['Prix et règlement', [
        'Le prix total à payer par le particulier doit être annoncé toutes taxes comprises, avec les frais éventuels. Si le prix exact dépend de l’examen de la pièce, le mode de calcul et les coûts supplémentaires possibles doivent être expliqués avant l’accord.',
    ], 'Régime de TVA, fournitures, déplacement, moyens et échéances de paiement. Préciser si une avance est demandée, sa nature, arrhes ou acompte, son montant, son traitement et les conditions de règlement du solde.'],
    'delais' => ['Délais, changements et annulation', [
        'La date ou le délai d’exécution doit être communiqué avant l’engagement. Si vous souhaitez modifier la coupe, ajouter une finition ou décaler la remise, demandez à l’atelier de préciser l’incidence sur le prix et le calendrier avant de donner votre accord.',
    ], 'Essayages, dépôt et retrait des pièces, retard, modifications, annulation et éventuels remboursements dans le respect des droits légaux. Ne déduire aucun frais du présent projet.'],
    'retractation' => ['Droit de rétractation', [
        'Pour un contrat conclu à distance ou hors établissement, le consommateur dispose en principe de quatorze jours pour se rétracter, à compter de la conclusion pour un service ou de la réception pour une vente de bien. Le droit légal de rétractation lié à ces modes de conclusion ne s’applique pas automatiquement à un achat en atelier.',
        'Une exception peut concerner la fourniture d’un bien confectionné selon vos spécifications ou nettement personnalisé. Une retouche ou un service sur mesure ne relève pas automatiquement de cette exception.',
        'Pour une prestation payante commencée avant la fin du délai, une demande expresse est nécessaire. En cas de rétractation après le début des travaux, un montant proportionnel peut être dû si les conditions légales sont réunies. La perte du droit pour un service entièrement exécuté suppose notamment un accord préalable exprès et la reconnaissance de cette perte une fois la prestation terminée.',
    ], 'Qualifier chaque offre et chaque canal. Fournir les modalités, le destinataire, le formulaire type et les règles de remboursement lorsque le droit existe. Vérifier les formalités hors établissement et la fonctionnalité de rétractation si des contrats sont conclus en ligne.'],
    'garanties' => ['Garanties et responsabilité', [
        'Les garanties légales de conformité et des vices cachés s’appliquent aux ventes qui entrent dans leur champ. Pour une prestation, la responsabilité de l’atelier peut être engagée en cas de manquement à ses obligations. Les droits impératifs du consommateur restent applicables.',
    ], 'Préciser les garanties, délais, recours et mentions obligatoires selon les biens vendus et les services fournis, ainsi que les modalités de prise en charge d’une pièce confiée.'],
    'reclamations' => ['Réclamation et médiation', [
        'Si une difficulté survient, adressez une réclamation écrite à l’atelier avec la référence de la commande et une description du problème. Conservez une copie de vos échanges. Après une tentative écrite de résolution restée sans solution, vous pouvez saisir gratuitement le médiateur de la consommation compétent dans les conditions légales, sans renoncer à vos recours en justice.',
    ], 'Adresse postale et e-mail pour les réclamations, nom, adresse et site du médiateur auquel l’entreprise a effectivement adhéré. Faire valider l’ensemble de ces conditions avant leur remise aux clients.'],
];
require dirname(__DIR__) . '/partials/legal-document.php';
