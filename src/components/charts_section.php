<!-- Grafik Sebaran Program Studi & Jenis Kelas (Chart.js) -->
<section class="breakdown-grid" aria-label="Sebaran Mahasiswa">
    <article class="panel-card chart-card">
        <div class="chart-card-head">
            <h2 class="panel-title">Sebaran Program Studi</h2>
            <span class="chart-subtitle">Perbandingan prodi</span>
        </div>
        <div class="chart-canvas-wrap chart-canvas-wrap--doughnut">
            <canvas id="prodiChart" aria-label="Grafik Sebaran Program Studi"></canvas>
        </div>
        <div class="chart-legend-list">
            <div class="chart-legend-item">
                <span class="legend-dot legend-dot--cobalt" aria-hidden="true"></span>
                <span class="legend-label">S1 Teknik Informatika</span>
                <strong class="legend-value" id="prodiTiCount">0 (0%)</strong>
            </div>
            <div class="chart-legend-item">
                <span class="legend-dot legend-dot--sky" aria-hidden="true"></span>
                <span class="legend-label">S1 Sistem Informasi</span>
                <strong class="legend-value" id="prodiSiCount">0 (0%)</strong>
            </div>
        </div>
    </article>

    <article class="panel-card chart-card">
        <div class="chart-card-head">
            <h2 class="panel-title">Sebaran Jenis Kelas</h2>
            <span class="chart-subtitle">Reguler/Hybrid vs Karyawan</span>
        </div>
        <div class="chart-canvas-wrap">
            <canvas id="kelasChart" aria-label="Grafik Sebaran Jenis Kelas"></canvas>
        </div>
        <div class="chart-legend-list">
            <div class="chart-legend-item">
                <span class="legend-dot legend-dot--cobalt" aria-hidden="true"></span>
                <span class="legend-label">Kelas Reguler / Hybrid</span>
                <strong class="legend-value" id="kelasRegCount">0 (0%)</strong>
            </div>
            <div class="chart-legend-item">
                <span class="legend-dot legend-dot--lavender" aria-hidden="true"></span>
                <span class="legend-label">Kelas Karyawan</span>
                <strong class="legend-value" id="kelasKarCount">0 (0%)</strong>
            </div>
        </div>
    </article>
</section>
