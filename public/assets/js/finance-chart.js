'use strict';

const canvas = document.querySelector('[data-finance-activity]');
if (canvas && typeof Chart === 'function') {
    const palette = getComputedStyle(document.documentElement);
    Chart.defaults.font.family = 'Inter, sans-serif';
    const rows = JSON.parse(canvas.dataset.financeActivity);
    const metrics = [
        ['invoiced_ht', 'Facturé HT', palette.getPropertyValue('--chart-main').trim()],
        ['net_received', 'Encaissement net', palette.getPropertyValue('--chart-income').trim()],
        ['expenses', 'Dépenses TTC', palette.getPropertyValue('--chart-second').trim()],
    ];
    const euros = new Intl.NumberFormat('fr-FR', {style: 'currency', currency: 'EUR'});
    canvas.parentElement.hidden = false;
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: rows.map(row => row.label),
            datasets: metrics.map(([key, label, color]) => ({
                label, tension: .28, borderWidth: 2, pointRadius: 2, pointHoverRadius: 5, data: rows.map(row => Number(row[key])), borderColor: color, backgroundColor: color,
            })),
        },
        options: {
            maintainAspectRatio: false,
            animation: matchMedia('(prefers-reduced-motion: reduce)').matches ? false : {duration: 320},
            scales: {
                x: {ticks: {maxTicksLimit: 8}, grid: {display: false}},
                y: {ticks: {callback: value => euros.format(value)}},
            },
            plugins: {legend: {position: 'bottom', labels: {usePointStyle: true, boxWidth: 8}}, tooltip: {cornerRadius: 9, padding: 12}},
        },
    });
    document.querySelector('.dashboard-data').open = false;
}
