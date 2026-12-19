'use strict';

const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');

function setupNavigation() {
    const header = document.querySelector('.site-header');
    const toggle = header.querySelector('.menu-toggle');
    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
    const compact = window.matchMedia('(max-width: 1020px)');

    function setOpen(open) {
        toggle.setAttribute('aria-expanded', String(open));
        menu.inert = compact.matches && !open;
    }

    function resizeMenu() {
        toggle.hidden = !compact.matches;
        if (compact.matches && menu.contains(document.activeElement)) toggle.focus();
        setOpen(false);
    }

    header.classList.add('menu-ready');
    resizeMenu();
    compact.addEventListener('change', resizeMenu);
    toggle.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        setOpen(open);
        if (open) menu.querySelector('a').focus({preventScroll: true});
    });
    header.addEventListener('keydown', event => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });
    menu.addEventListener('click', event => {
        if (event.target.closest('a')) setOpen(false);
    });
    function closeOutside(event) {
        if (toggle.getAttribute('aria-expanded') === 'true'
            && !menu.contains(event.target) && !toggle.contains(event.target)) {
            setOpen(false);
        }
    }
    document.addEventListener('click', closeOutside);
    document.addEventListener('focusin', closeOutside);
}

function changePhoto(image) {
    if (motion.matches) image.animate([{opacity: .55}, {opacity: 1}], {duration: 320});
}

function setupScene(scene) {
    const image = scene.querySelector('img');
    const source = scene.querySelector('source');
    const controls = scene.querySelector('.scene-controls');
    const count = controls.querySelector('span');
    const photos = [
        {file: 'atelier-hero', mobile: 'atelier-hero-mobile', alt: image.alt},
        {file: 'galerie-geste', alt: 'Illustration de points cousus à la main'},
        {file: 'atelier-lumiere', mobile: 'atelier-lumiere-mobile', alt: 'Illustration d’un mannequin et de tissus pastel'},
    ];
    let index = 0;
    count.textContent = '1 / ' + photos.length;
    controls.hidden = false;
    controls.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        index = (index + Number(button.dataset.step) + photos.length) % photos.length;
        const photo = photos[index];
        source.srcset = '/assets/images/' + (photo.mobile || photo.file) + '.webp';
        image.src = '/assets/images/' + photo.file + '.webp';
        image.alt = photo.alt;
        count.textContent = (index + 1) + ' / ' + photos.length;
        changePhoto(image);
    });
}

function setupViewer(viewer) {
    if (!viewer.showModal) return;
    const links = Array.from(document.querySelectorAll('.gallery-grid a'));
    const photo = viewer.querySelector('img');
    const caption = viewer.querySelector('p');
    let index = 0;

    function display(position) {
        index = (position + links.length) % links.length;
        photo.src = links[index].href;
        photo.alt = links[index].querySelector('img').alt;
        caption.textContent = (index + 1) + ' / ' + links.length + ' · ' + photo.alt;
        changePhoto(photo);
    }

    links.forEach((link, position) => {
        link.setAttribute('aria-haspopup', 'dialog');
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            display(position);
            viewer.showModal();
        });
    });
    viewer.querySelector('.viewer-close').addEventListener('click', () => viewer.close());
    viewer.querySelectorAll('[data-step]').forEach(button => {
        button.addEventListener('click', () => display(index + Number(button.dataset.step)));
    });
    viewer.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft') display(index - 1);
        if (event.key === 'ArrowRight') display(index + 1);
    });
    viewer.addEventListener('click', event => {
        if (event.target === viewer) viewer.close();
    });
}

setupNavigation();
document.querySelectorAll('.hero-scene').forEach(setupScene);
document.querySelectorAll('.photo-viewer').forEach(setupViewer);

if (motion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('reveal');
            observer.unobserve(entry.target);
        }
    });
    document.querySelectorAll('main > .section, .atelier-intro').forEach(section => {
        if (section.getBoundingClientRect().top > window.innerHeight) observer.observe(section);
    });
}
