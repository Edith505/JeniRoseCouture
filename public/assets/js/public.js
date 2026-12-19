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

setupNavigation();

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
