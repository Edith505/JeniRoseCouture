'use strict';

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
    let trigger;
    viewer.addEventListener('close', () => trigger?.focus({preventScroll: true}));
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
            trigger = link;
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

document.querySelectorAll('.hero-scene').forEach(setupScene);
document.querySelectorAll('.photo-viewer').forEach(setupViewer);
