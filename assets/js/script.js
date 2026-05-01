document.addEventListener("DOMContentLoaded", function () {

    const canvas = document.getElementById("myChart");

    if (!canvas) {
        console.error("Canvas tidak ditemukan");
        return;
    }

    const ctx = canvas.getContext("2d");

    let chart;

    async function loadData() {
        try {
            const res = await fetch("chart-data.php");

            if (!res.ok) throw new Error("Gagal ambil data");

            const data = await res.json();

            const labels = [
                "Jan","Feb","Mar","Apr","Mei",
                "Jun","Jul","Agu","Sep","Okt","Nov","Des"
            ];

            if (chart) {
                chart.data.datasets[0].data = data;
                chart.update();
            } else {
                chart = new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: labels,
                        datasets: [{
                            label: "Peminjaman Buku",
                            data: data,
                            backgroundColor: "#6366f1",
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
            }

        } catch (err) {
            console.error("Error load chart:", err);
        }
    }

    loadData();
    setInterval(loadData, 10000);

});
