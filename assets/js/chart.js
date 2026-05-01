const canvas = document.getElementById('myChart');

if (canvas) {
    setTimeout(() => {
        const ctx = canvas.getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: window.chartLabels,
                datasets: [{
                    label: 'Peminjaman Buku',
                    data: window.chartData,
                    backgroundColor: [
                        '#ec4899',
                        '#f97316',
                        '#6366f1',
                        '#10b981',
                        '#facc15'
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

    }, 300);
}
