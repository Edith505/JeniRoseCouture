'use strict';

const sidebar = document.querySelector('#sidebar');
const content = document.querySelector('.admin-content');
const shade = document.querySelector('.drawer-shade');
const openerButton = document.querySelector('.open-menu');
const closer = document.querySelector('.close-menu');
const mobile = matchMedia('(max-width:900px)');
document.body.classList.add('enhanced');

function drawer(open) {
    sidebar.hidden = mobile.matches && !open;
    shade.hidden = !open;
    content.inert = open;
    openerButton.hidden = closer.hidden = !mobile.matches;
    openerButton.setAttribute('aria-expanded', String(open));
    if (open) closer.focus();
}
function closeDrawer() {
    drawer(false);
    openerButton.focus();
}
drawer(false);
mobile.addEventListener('change', () => drawer(false));
openerButton.onclick = () => drawer(true);
shade.onclick = closer.onclick = closeDrawer;
const menus = document.querySelectorAll('.profile-menu, .range-picker');
document.addEventListener('click', event => {
    for (const menu of menus) if (!menu.contains(event.target)) menu.open = false;
});
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (!shade.hidden) closeDrawer();
    for (const menu of menus) {
        if (menu.open) {
            menu.open = false;
            menu.querySelector('summary').focus();
        }
    }
});

const confirmations = {
    'close-day': 'Fermer cette journée aux nouvelles réservations ?',
    close: 'Fermer ce créneau aux nouvelles réservations ?',
    archive: 'Confirmer l’archivage ?',
    invoice: 'Émettre et archiver définitivement cette facture ?',
    credit: 'Confirmer l’émission de cet avoir ?',
    payment: 'Confirmer ce mouvement de paiement ?',
    expense: 'Enregistrer cette dépense ?',
    convert: 'Convertir le devis ou ouvrir sa commande ?',
    'send-quote': 'Enregistrer et mettre le devis en file d’envoi ?',
    publish: 'Publier le brouillon sur le site public ?',
    retry: 'Relancer cet envoi ?',
    cancel: 'Annuler cet envoi ?',
};
document.addEventListener('submit', event => {
    const form = event.target;
    if (form.method !== 'post' || event.submitter?.formNoValidate) return;
    const intent = event.submitter?.name === 'intent' ? event.submitter.value : '';
    let message = confirmations[intent];
    if (form.classList.contains('team-form')) {
        if (event.submitter?.value === 'disable') message = 'Suspendre immédiatement l’accès de ce membre ?';
        if (event.submitter?.value === 'reset') message = 'Remplacer le mot de passe du membre et fermer ses sessions ?';
    }
    const state = form.querySelector('select[name=status]');
    if (!message && state && ['cancelled', 'declined'].includes(state.value) && !state.selectedOptions[0].defaultSelected) {
        message = 'Confirmer le passage au statut « ' + state.selectedOptions[0].text.trim() + ' » ?';
    }
    if (form.querySelector('[name=remove_image]:checked')) message = 'Confirmer le retrait de la photo ?';
    if (message && !window.confirm(message)) event.preventDefault();
});

// Les filtres et les limites de résultats restent gérés côté serveur.
for (const list of document.querySelectorAll('[data-paginate]')) {
    const rows = Array.from(list.querySelectorAll('tbody > tr, :scope > li'));
    const size = 10;
    if (rows.length <= size) continue;
    const pages = Math.ceil(rows.length / size);
    const nav = document.createElement('nav');
    nav.className = 'pagination';
    nav.setAttribute('aria-label', 'Pages des résultats');
    const info = document.createElement('span');
    info.setAttribute('role', 'status');
    const buttons = ['Précédent', 'Suivant'].map(label => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'action action-outline';
        button.textContent = label;
        return button;
    });
    nav.append(buttons[0], info, buttons[1]);
    const region = list.closest('.catalogue-table-wrap') || list;
    region.after(nav);
    let page = 0;
    function displayPage(delta) {
        page += delta;
        rows.forEach((row, index) => { row.hidden = Math.floor(index / size) !== page; });
        info.textContent = 'Page ' + (page + 1) + ' sur ' + pages;
        buttons[0].disabled = page === 0;
        buttons[1].disabled = page === pages - 1;
        if (delta) {
            region.tabIndex = 0;
            region.focus({preventScroll:true});
            region.scrollIntoView({block:'start'});
        }
    }
    buttons[0].onclick = () => displayPage(-1);
    buttons[1].onclick = () => displayPage(1);
    displayPage(0);
}
