'use strict';

function setupPhotos(input) {
    const list = document.querySelector('.photo-previews');
    const status = document.querySelector('.photo-status');

    const clear = document.createElement('button');
    clear.className = 'text-link clear-selection';
    clear.type = 'button';
    clear.textContent = 'Retirer la sélection';
    clear.addEventListener('click', () => {
        input.value = '';
        refresh();
        input.focus();
    });
    status.after(clear);

    function refresh() {
        list.querySelectorAll('img').forEach(image => URL.revokeObjectURL(image.src));
        list.replaceChildren();
        const files = Array.from(input.files);
        let error = '';
        if (files.length > 3) {
            error = 'Choisissez trois photos au maximum.';
        } else if (files.some(file => file.size > 2 * 1024 * 1024)) {
            error = 'Chaque photo doit peser 2 Mio au maximum.';
        } else if (files.some(file => file.type && !['image/jpeg', 'image/png', 'image/webp'].includes(file.type))) {
            error = 'Choisissez des images JPEG, PNG ou WebP.';
        }
        input.setCustomValidity(error);
        status.textContent = error;
        clear.hidden = !error;
        if (error) return;
        files.forEach((file, index) => {
            const item = document.createElement('li');
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = file.name;
            image.width = image.height = 120;
            item.append(image);
            if (typeof DataTransfer === 'function') {
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = '×';
                remove.setAttribute('aria-label', 'Retirer ' + file.name);
                remove.addEventListener('click', () => {
                    const transfer = new DataTransfer();
                    files.forEach((other, position) => {
                        if (position !== index) transfer.items.add(other);
                    });
                    input.files = transfer.files;
                    refresh();
                    input.focus();
                });
                item.append(remove);
            }
            list.append(item);
        });
    }

    input.addEventListener('change', refresh);
    refresh();
}

function setupPlaceFilter(filter) {
    const menu = filter.querySelector('select');
    const options = document.querySelectorAll('[data-place]');
    function applyFilter() {
        for (const option of options) {
            const radio = option.querySelector('input');
            option.hidden = menu.value !== '' && menu.value !== option.dataset.place;
            radio.disabled = option.hidden;
            if (option.hidden) radio.checked = false;
        }
    }
    filter.hidden = false;
    menu.addEventListener('change', applyFilter);
    applyFilter();
}

function fillSummary(form, summary) {
    const fields = {
        service: 'Prestation', notes: 'Projet', preference: 'Préférences', 'photos[]': 'Photos',
        name: 'Nom', email: 'E-mail', phone: 'Téléphone', channel: 'Contact préféré',
    };
    summary.replaceChildren();
    for (const [key, label] of Object.entries(fields)) {
        const field = form.elements.namedItem(key);
        if (!field || !field.value.trim()) continue;
        const term = document.createElement('dt');
        term.textContent = label;
        const value = document.createElement('dd');
        if (field.type === 'file') {
            value.textContent = Array.from(field.files, file => file.name).join(', ');
        } else if (field.tagName === 'SELECT') {
            value.textContent = field.selectedOptions[0].textContent.trim();
        } else {
            value.textContent = field.value.trim();
        }
        summary.append(term, value);
    }
}

function setupSteps(form) {
    const steps = Array.from(form.querySelectorAll('section[data-step]'));
    const progress = form.querySelector('.request-progress');
    const previous = form.querySelector('.previous');
    const next = form.querySelector('.next');
    const submit = form.querySelector('[type="submit"]');
    const channel = form.elements.namedItem('channel');
    const phone = form.elements.namedItem('phone');
    const service = form.querySelector('select[name="service"]');
    const automaticLink = document.querySelector('.booking-options a:last-child');
    let current = 0;

    if (service && automaticLink) {
        service.addEventListener('change', () => {
            const url = new URL(automaticLink.href);
            if (service.value) url.searchParams.set('service', service.value);
            else url.searchParams.delete('service');
            automaticLink.href = url.href;
        });
    }
    if (channel) {
        function updatePhone() {
            phone.required = channel.value === 'phone';
            phone.setCustomValidity('');
            document.getElementById('phone-hint').textContent = phone.required ? '(obligatoire)' : '(facultatif)';
        }
        channel.addEventListener('change', updatePhone);
        updatePhone();
    }

    function show(index, focus = true) {
        current = index;
        steps.forEach((step, position) => { step.hidden = position !== current; });
        Array.from(progress.children).forEach((item, position) => {
            if (position === current) item.setAttribute('aria-current', 'step');
            else item.removeAttribute('aria-current');
        });
        previous.hidden = current === 0;
        next.hidden = current === steps.length - 1;
        submit.hidden = !next.hidden;
        if (steps[current].dataset.step === 'summary') fillSummary(form, steps[current].querySelector('dl'));
        if (focus) steps[current].querySelector('h2').focus();
    }

    function validate(step) {
        for (const field of step.querySelectorAll('input, select, textarea')) {
            if (field === phone && phone.value.trim()) {
                const number = phone.value.trim();
                const valid = /^\+?[0-9 .()\-]{6,39}$/.test(number) && number.replace(/\D/g, '').length >= 6;
                phone.setCustomValidity(valid ? '' : 'Saisissez un numéro de téléphone valide.');
            } else if (field.required && field.type !== 'radio') {
                field.setCustomValidity(field.value.trim() ? '' : 'Veuillez remplir ce champ.');
            }
            if (!field.checkValidity()) {
                if (steps[current] !== step) show(steps.indexOf(step));
                field.reportValidity();
                return false;
            }
        }
        return true;
    }

    function advance() {
        if (validate(steps[current])) show(current + 1);
    }

    previous.addEventListener('click', () => show(current - 1));
    next.addEventListener('click', advance);
    form.addEventListener('input', event => {
        if (event.target.type !== 'file') event.target.setCustomValidity('');
        event.target.removeAttribute('aria-invalid');
    });
    form.addEventListener('submit', event => {
        if (current < steps.length - 1) {
            event.preventDefault();
            advance();
        } else if (!steps.every(validate)) {
            event.preventDefault();
        }
    });
    const invalid = steps.findIndex(step => step.querySelector('[aria-invalid="true"]'));
    show(Math.max(0, invalid), false);
    progress.hidden = false;
    form.noValidate = true;
}

document.querySelectorAll('#photos').forEach(setupPhotos);
document.querySelectorAll('#place-filter').forEach(setupPlaceFilter);
document.querySelectorAll('.request-fields[method="post"]').forEach(setupSteps);
document.querySelectorAll('.request-panel form').forEach(form => {
    form.addEventListener('submit', event => {
        if (event.defaultPrevented) return;
        if (form.getAttribute('aria-busy') === 'true') {
            event.preventDefault();
            return;
        }
        form.setAttribute('aria-busy', 'true');
    });
    window.addEventListener('pageshow', () => form.removeAttribute('aria-busy'));
});
