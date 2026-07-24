/** Dashboard principal (Admin/Gérant/Comptable) — initialise les graphiques Chart.js (CA et dépenses). */
import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', function () {
    const dataEl = document.getElementById('dashboard-data');
    if (!dataEl) return;

    // Récupère les données du dashboard injectées dans le DOM
    const data = JSON.parse(dataEl.textContent);

    // Graphique en ligne du chiffre d'affaires
    const ctx = document.getElementById('caChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.ventesLabels,
            datasets: [{
                label: 'CA (FCFA)',
                data: data.ventesData,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#007bff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return ctx.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) { return (v/1000000).toFixed(0) + 'M'; }
                    },
                    grid: { borderDash: [3, 3] }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Dépenses par catégorie — Doughnut
    if (data.depensesLabels && data.depensesData) {
        const depColors = ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#6f42c1', '#007bff'];
        const depCtx = document.getElementById('depensesChart').getContext('2d');
        new Chart(depCtx, {
            type: 'doughnut',
            data: {
                labels: data.depensesLabels,
                datasets: [{
                    data: data.depensesData,
                    backgroundColor: depColors.slice(0, data.depensesLabels.length),
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.label + ': ' + ctx.parsed.toLocaleString('fr-FR') + ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    }
});
