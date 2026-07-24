/** Dashboard Pompiste — graphique Chart.js des ventes personnelles du pompiste. */
import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', function () {
    const dataEl = document.getElementById('dashboard-data');
    if (!dataEl) return;

    // Récupère les données du dashboard injectées dans le DOM
    const data = JSON.parse(dataEl.textContent);

    // Graphique en ligne des ventes personnelles
    const ctx = document.getElementById('caChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.ventesLabels,
            datasets: [{
                label: 'Mes ventes (FCFA)',
                data: data.ventesData,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#28a745',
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
                        callback: function(v) { return v.toLocaleString('fr-FR'); }
                    },
                    grid: { borderDash: [3, 3] }
                },
                x: { grid: { display: false } }
            }
        }
    });
});
