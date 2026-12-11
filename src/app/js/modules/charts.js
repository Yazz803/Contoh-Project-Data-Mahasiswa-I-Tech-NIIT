/**
 * Modul Grafik Statistik (Chart.js)
 * ---------------------------------
 * Menginisialisasi dan memperbarui grafik sebaran Program Studi (Doughnut)
 * serta grafik sebaran Jenis Kelas (Bar) pada dashboard.
 */

let prodiChartInstance = null;
let kelasChartInstance = null;

export function updateCharts(ti, si, reg, kar) {
    if (typeof Chart === 'undefined') return;

    const prodiCanvas = document.getElementById('prodiChart');
    if (prodiCanvas) {
        if (prodiChartInstance) {
            prodiChartInstance.data.datasets[0].data = [ti, si];
            prodiChartInstance.update();
        } else {
            prodiChartInstance = new Chart(prodiCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['S1 Teknik Informatika', 'S1 Sistem Informasi'],
                    datasets: [{
                        data: [ti, si],
                        backgroundColor: ['#2563eb', '#60a5fa'],
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 4,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                        },
                    },
                },
            });
        }
    }

    const kelasCanvas = document.getElementById('kelasChart');
    if (kelasCanvas) {
        if (kelasChartInstance) {
            kelasChartInstance.data.datasets[0].data = [reg, kar];
            kelasChartInstance.update();
        } else {
            kelasChartInstance = new Chart(kelasCanvas, {
                type: 'bar',
                data: {
                    labels: ['Reguler / Hybrid', 'Karyawan'],
                    datasets: [{
                        label: 'Jumlah Mahasiswa',
                        data: [reg, kar],
                        backgroundColor: ['#2563eb', '#8b5cf6'],
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 56,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: {
                                color: '#64748b',
                                font: { size: 12, weight: '600' },
                            },
                        },
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: { color: '#eef2f7' },
                            ticks: {
                                precision: 0,
                                color: '#64748b',
                                font: { size: 11 },
                            },
                        },
                    },
                },
            });
        }
    }
}
