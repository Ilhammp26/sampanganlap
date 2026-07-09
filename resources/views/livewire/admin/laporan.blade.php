<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')
    <main class="main-content px-4">
        <div class="mx-auto" style="max-width: 1400px;">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-h2 text-dark mb-1">Laporan &amp; Analisa ML</h2>
                    <p class="text-secondary mb-0">Pantau performa bisnis dan prediksi demand berbasis Machine Learning.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn border border-outline-variant bg-white text-secondary py-2">
                        <span class="material-symbols-outlined fs-5 me-2">download</span>
                        Ekspor PDF
                    </button>
                    <button class="btn btn-primary py-2 shadow-sm">
                        <span class="material-symbols-outlined fs-5 me-2">refresh</span>
                        Update Model
                    </button>
                </div>
            </div>
            <!-- Summary Metrics -->
            <div class="card p-0 overflow-hidden mb-4 border-0 shadow-sm">
                <div class="border-bottom d-flex bg-white px-3">
                    <button
                        class="btn rounded-0 border-bottom border-primary border-2 py-3 px-4 fw-bold text-primary">Mingguan</button>
                    <button class="btn rounded-0 border-0 py-3 px-4 text-secondary">Bulanan</button>
                    <button class="btn rounded-0 border-0 py-3 px-4 text-secondary">Tahunan</button>
                </div>
                <div class="p-3">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="metric-card">
                                <p class="text-label text-secondary mb-1">Total Pendapatan</p>
                                <h4 class="fw-bold mb-1">Rp 124,5M</h4>
                                <div class="d-flex align-items-center gap-1 text-success small fw-bold">
                                    <span class="material-symbols-outlined fs-6">trending_up</span>
                                    +12.4%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="metric-card">
                                <p class="text-label text-secondary mb-1">Pertumbuhan</p>
                                <h4 class="fw-bold mb-1">8.2%</h4>
                                <div class="d-flex align-items-center gap-1 text-success small fw-bold">
                                    <span class="material-symbols-outlined fs-6">check_circle</span>
                                    Stabil
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="metric-card">
                                <p class="text-label text-secondary mb-1">Jumlah Transaksi</p>
                                <h4 class="fw-bold mb-1">1,248</h4>
                                <div class="d-flex align-items-center gap-1 text-danger small fw-bold">
                                    <span class="material-symbols-outlined fs-6">trending_down</span>
                                    -2.1%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="metric-card">
                                <p class="text-label text-secondary mb-1">Rata-rata Nilai</p>
                                <h4 class="fw-bold mb-1">Rp 99.760</h4>
                                <div class="d-flex align-items-center gap-1 text-secondary small fw-bold">
                                    <span class="material-symbols-outlined fs-6">horizontal_rule</span>
                                    Tetap
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Analysis Grid -->
            <div class="row g-4 mb-4">
                <!-- Main Chart -->
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary">monitoring</span>
                                <h5 class="fw-bold mb-0">Demand Forecasting (Next 7 Days)</h5>
                            </div>
                            <span class="badge bg-light text-primary border border-primary-container">
                                <span class="material-symbols-outlined fs-6 me-1 align-middle">auto_awesome</span>
                                ML Generated
                            </span>
                        </div>
                        <div class="chart-container mb-4">
                            <svg class="area-chart-svg" preserveaspectratio="none" viewbox="0 0 700 250">
                                <line stroke="#e1e1e9" stroke-width="1" x1="0" x2="700" y1="50" y2="50"></line>
                                <line stroke="#e1e1e9" stroke-width="1" x1="0" x2="700" y1="100" y2="100"></line>
                                <line stroke="#e1e1e9" stroke-width="1" x1="0" x2="700" y1="150" y2="150"></line>
                                <line stroke="#e1e1e9" stroke-width="1" x1="0" x2="700" y1="200" y2="200"></line>
                                <path
                                    d="M0 200 L100 180 L200 195 L300 160 L400 80 L500 60 L600 110 L700 140 L700 250 L0 250 Z"
                                    fill="rgba(26, 115, 232, 0.1)"></path>
                                <path d="M0 200 L100 180 L200 195 L300 160 L400 80 L500 60 L600 110 L700 140"
                                    fill="none" stroke="#1a73e8" stroke-width="3"></path>
                                <circle cx="100" cy="180" fill="#1a73e8" r="4"></circle>
                                <circle cx="300" cy="160" fill="#1a73e8" r="4"></circle>
                                <circle cx="500" cy="60" fill="#1a73e8" r="4"></circle>
                                <text fill="#565e71" font-size="12" x="0" y="240">Sen</text>
                                <text fill="#565e71" font-size="12" x="100" y="240">Sel</text>
                                <text fill="#565e71" font-size="12" x="200" y="240">Rab</text>
                                <text fill="#565e71" font-size="12" x="300" y="240">Kam</text>
                                <text fill="#1a73e8" font-size="12" font-weight="bold" x="400" y="240">Jum</text>
                                <text fill="#1a73e8" font-size="12" font-weight="bold" x="500" y="240">Sab</text>
                                <text fill="#1a73e8" font-size="12" font-weight="bold" x="600" y="240">Min</text>
                            </svg>
                            <div class="position-absolute bg-dark text-white rounded px-2 py-1 small shadow-sm"
                                style="top: 35px; left: 470px;">
                                <span class="fw-bold">88% Peak</span>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded text-center border">
                                    <span class="material-symbols-outlined text-secondary mb-1">calendar_today</span>
                                    <p class="text-secondary small mb-0">Tipe Hari</p>
                                    <p class="fw-bold mb-0">Weekend</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded text-center border">
                                    <span class="material-symbols-outlined text-secondary mb-1">sell</span>
                                    <p class="text-secondary small mb-0">Diskon</p>
                                    <p class="fw-bold mb-0">10% Early</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded text-center border">
                                    <span class="material-symbols-outlined text-secondary mb-1">sports_soccer</span>
                                    <p class="text-secondary small mb-0">Event</p>
                                    <p class="fw-bold mb-0">Amateur League</p>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-light rounded text-center border">
                                    <span class="material-symbols-outlined text-secondary mb-1">wb_sunny</span>
                                    <p class="text-secondary small mb-0">Cuaca</p>
                                    <p class="fw-bold mb-0">Cerah (28°C)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Sidebar Widgets -->
                <div class="col-lg-4">
                    <div class="vstack gap-4">
                        <!-- Accuracy Card -->
                        <div class="card p-3">
                            <p class="text-label text-secondary mb-3 text-uppercase">Model Performance</p>
                            <div class="d-flex align-items-end justify-content-between">
                                <div>
                                    <h2 class="text-primary fw-bold mb-0">92.4%</h2>
                                    <p class="text-secondary small mb-0">Rata-rata Akurasi</p>
                                </div>
                                <span class="badge badge-success">Optimized</span>
                            </div>
                        </div>
                        <!-- Live Insights -->
                        <div class="card p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">Analisa Prediksi</h6>
                                <span class="badge bg-danger text-white py-1 px-2"
                                    style="font-size: 9px; letter-spacing: 1px;">LIVE</span>
                            </div>
                            <div class="bg-primary-container p-3 rounded mb-3 border-start border-primary border-4">
                                <p class="text-primary fw-bold small mb-1">Lonjakan Terdeteksi</p>
                                <p class="text-on-primary-container small mb-0">Demand diprediksi naik +25% mulai Jumat
                                    sore.</p>
                            </div>
                            <div class="vstack gap-3 mb-4">
                                <div class="d-flex gap-2">
                                    <span class="material-symbols-outlined text-success fs-5">check_circle</span>
                                    <div>
                                        <p class="fw-bold small mb-0">Tournament Regional</p>
                                        <p class="text-secondary x-small mb-0">Estimasi +150 peserta.</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <span class="material-symbols-outlined text-success fs-5">check_circle</span>
                                    <div>
                                        <p class="fw-bold small mb-0">Cuaca Kondusif</p>
                                        <p class="text-secondary x-small mb-0">Prediksi cerah 3 hari ke depan.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-3 border-top">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-label text-secondary small">Confidence Level</span>
                                    <span class="text-primary fw-bold small">94%</span>
                                </div>
                                <div class="heatmap-bar">
                                    <div class="heatmap-fill" style="width: 94%;"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Heatmap Widget -->
                        <div class="card p-3">
                            <h6 class="fw-bold mb-3">Demand Heatmap</h6>
                            <div class="vstack gap-3">
                                <div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="small text-secondary">Sore (15:00 - 19:00)</span>
                                        <span class="small fw-bold">88%</span>
                                    </div>
                                    <div class="heatmap-bar">
                                        <div class="heatmap-fill" style="width: 88%;"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="small text-secondary">Malam (19:00 - 23:00)</span>
                                        <span class="small fw-bold">95%</span>
                                    </div>
                                    <div class="heatmap-bar">
                                        <div class="heatmap-fill" style="width: 95%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Table Section -->
            <div class="card p-0 mb-4 overflow-hidden border-0 shadow-sm">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white">
                    <h5 class="fw-bold mb-0">Log Data Historis &amp; Akurasi Model</h5>
                    <button
                        class="btn btn-link text-primary text-decoration-none p-0 d-flex align-items-center gap-1 small">
                        <span class="material-symbols-outlined fs-5">filter_list</span> Filter
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe Hari</th>
                                <th>Diskon</th>
                                <th>Event</th>
                                <th>Cuaca</th>
                                <th class="text-end">Akurasi</th>
                                <th class="text-end">Aktual</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            <tr>
                                <td class="fw-medium">22 Mei 2024</td>
                                <td><span class="text-secondary small">Working Day</span></td>
                                <td>-</td>
                                <td>-</td>
                                <td>Cerah (31°C)</td>
                                <td class="text-end text-success fw-bold">98.8%</td>
                                <td class="text-end fw-bold">89%</td>
                            </tr>
                            <tr>
                                <td class="fw-medium">21 Mei 2024</td>
                                <td><span class="text-secondary small">Working Day</span></td>
                                <td>-</td>
                                <td>-</td>
                                <td>Berawan (29°C)</td>
                                <td class="text-end text-success fw-bold">98.4%</td>
                                <td class="text-end fw-bold">64%</td>
                            </tr>
                            <tr>
                                <td class="fw-medium">20 Mei 2024</td>
                                <td><span class="text-secondary small">Working Day</span></td>
                                <td>-</td>
                                <td>-</td>
                                <td>Hujan Ringan</td>
                                <td class="text-end text-success fw-bold">96.2%</td>
                                <td class="text-end fw-bold">81%</td>
                            </tr>
                            <tr>
                                <td class="fw-medium">19 Mei 2024</td>
                                <td><span class="badge badge-warning py-1" style="font-size: 10px;">Holiday</span></td>
                                <td><span class="text-primary small fw-bold">10% Flash</span></td>
                                <td>Final Liga</td>
                                <td>Cerah (32°C)</td>
                                <td class="text-end text-success fw-bold">95.8%</td>
                                <td class="text-end fw-bold">96%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-light border-top d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Menampilkan 5 data terakhir</span>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm border bg-white p-1"><span
                                class="material-symbols-outlined fs-5">chevron_left</span></button>
                        <button class="btn btn-sm border bg-white p-1"><span
                                class="material-symbols-outlined fs-5">chevron_right</span></button>
                    </div>
                </div>
            </div>
            <!-- Recommendation CTA -->
            <div class="cta-banner d-flex justify-content-between align-items-center">
                <div style="max-width: 65%;">
                    <h4 class="fw-bold mb-2">Optimalkan Operasional Anda</h4>
                    <p class="mb-0 opacity-75">Berdasarkan prediksi lonjakan, kami merekomendasikan penambahan 2 orang
                        staff maintenance dan pembukaan slot booking pukul 06:00 pagi.</p>
                </div>
                <button class="btn btn-primary bg-white text-primary px-4 py-3 shadow">
                    Terapkan Rekomendasi
                </button>
            </div>
        </div>
    </main>
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
