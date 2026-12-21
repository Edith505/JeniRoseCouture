'use strict';

if (typeof Chart === 'function') {
    const activity = document.querySelector('[data-activity]');
    const rows = JSON.parse(activity.dataset.activity);
    const animation = matchMedia('(prefers-reduced-motion: reduce)').matches ? false : {duration: 320};
    const palette = getComputedStyle(document.documentElement);
    const tooltip = {backgroundColor: palette.getPropertyValue('--ink').trim(), cornerRadius: 9, padding: 12, usePointStyle: true};
    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.color = palette.getPropertyValue('--muted').trim();
    activity.parentElement.hidden = false;

    new Chart(activity, {
        type: 'bar',
        data: {
            labels: rows.map(row => row.label),
            datasets: [
                {label: 'Rendez-vous', data: rows.map(row => row.appointments), backgroundColor: palette.getPropertyValue('--chart-main').trim()},
                {label: 'Devis', data: rows.map(row => row.quotes), backgroundColor: palette.getPropertyValue('--chart-second').trim()},
            ],
        },
        options: {
            animation, maintainAspectRatio: false,
            datasets: {bar: {borderRadius: 5, maxBarThickness: 36, categoryPercentage: .86}},
            interaction: {mode: 'index', intersect: false},
            scales: {
                x: {grid: {display: false}, ticks: {maxTicksLimit: 8, maxRotation: 0}},
                y: {beginAtZero: true, suggestedMax: 4, ticks: {precision: 0, maxTicksLimit: 7}, border: {display: false, dash: [4, 4]}, grid: {color: palette.getPropertyValue('--line').trim()}},
            },
            plugins: {legend: {display: false}, tooltip},
        },
    });
    document.querySelector('.dashboard-data').open = false;

    const popular = document.querySelector('[data-popular]');
    if (popular) {
        const services = JSON.parse(popular.dataset.popular);
        const colors = Array.from(document.querySelectorAll('.dashboard-rank li'),
            item => getComputedStyle(item, '::before').backgroundColor);
        popular.parentElement.hidden = false;
        new Chart(popular, {
            type: 'doughnut',
            data: {
                labels: services.map(item => item.name),
                datasets: [{data: services.map(item => item.total), backgroundColor: colors, borderWidth: 2, borderRadius: 4}],
            },
            options: {
                animation, maintainAspectRatio: false, cutout: '74%',
                plugins: {legend: {display: false}, tooltip},
            },
        });
    }
}
