<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')
    <!-- Main Content -->
    <main class="main-content">
        <!-- Header Section -->
        <div class="row g-3 align-items-stretch mb-3">
            <div class="col-lg-4 d-flex flex-column justify-content-center">
                <h2 class="fw-bold mb-1" style="font-family: 'Hanken Grotesk';">Halo, Selamat Pagi!</h2>
                <p class="text-muted mb-0 small">Ringkasan operasional lapangan Anda hari ini, 24 Mei 2024.</p>
            </div>
            <div class="col-lg-4">

            </div>
            <div class="col-lg-4">
                <div class="card-custom p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0 small text-uppercase opacity-75">Ramalan Cuaca</h6>
                        <span class="material-symbols-outlined text-primary fs-5">partly_cloudy_day</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 border-end">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="material-symbols-outlined fs-2 text-warning">wb_sunny</span>
                                <div>
                                    <div class="fw-bold fs-4" style="line-height: 1;">29°C</div>
                                    <div class="small text-muted">Cerah</div>
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-1 mt-2">
                                <div class="d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined"
                                        style="font-size: 14px;">humidity_percentage</span>
                                    <span class="small" style="font-size: 11px;">Lembap: 65%</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined" style="font-size: 14px;">air</span>
                                    <span class="small" style="font-size: 11px;">Angin: 12 km/h</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 ps-3">
                            <div class="small fw-bold mb-2" style="font-size: 10px; letter-spacing: 0.5px;">PREDIKSI 3
                                JAM</div>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted" style="font-size: 11px;">10:00</span>
                                    <span class="material-symbols-outlined fs-6 text-warning">wb_sunny</span>
                                    <span class="small fw-medium" style="font-size: 11px;">31°C</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted" style="font-size: 11px;">11:00</span>
                                    <span class="material-symbols-outlined fs-6 text-primary">cloud</span>
                                    <span class="small fw-medium" style="font-size: 11px;">30°C</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted" style="font-size: 11px;">12:00</span>
                                    <span class="material-symbols-outlined fs-6 text-primary">rainy</span>
                                    <span class="small fw-medium" style="font-size: 11px;">28°C</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Summary Grid -->
        <div class="row g-3 mb-4">
            <div class="col-md-4 col-xl-2">
                <div class="card-custom">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 rounded-3 bg-primary bg-opacity-10 text-primary">
                            <span class="material-symbols-outlined">book_online</span>
                        </div>
                        <span class="text-success small fw-bold">+12%</span>
                    </div>
                    <div class="text-muted fw-bold mb-1" style="font-size: 11px;">Total Booking</div>
                    <h4 class="fw-bold mb-0">124</h4>
                </div>
            </div>
            <div class="col-md-4 col-xl-2">
                <div class="card-custom">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 rounded-3 bg-success bg-opacity-10 text-success">
                            <span class="material-symbols-outlined">check_circle</span>
                        </div>
                        <span class="text-success small fw-bold">+5%</span>
                    </div>
                    <div class="text-muted fw-bold mb-1" style="font-size: 11px;">Total Selesai</div>
                    <h4 class="fw-bold mb-0">98</h4>
                </div>
            </div>
            <div class="col-md-4 col-xl-2">
                <div class="card-custom">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 rounded-3 bg-danger bg-opacity-10 text-danger">
                            <span class="material-symbols-outlined">cancel</span>
                        </div>
                        <span class="text-danger small fw-bold">-2%</span>
                    </div>
                    <div class="text-muted fw-bold mb-1" style="font-size: 11px;">Total Cancel</div>
                    <h4 class="fw-bold mb-0">5</h4>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card-custom">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 rounded-3 bg-warning bg-opacity-10 text-warning">
                            <span class="material-symbols-outlined">sports</span>
                        </div>
                        <span class="text-muted small fw-bold">Tetap</span>
                    </div>
                    <div class="text-muted fw-bold mb-1" style="font-size: 11px;">Jumlah Event</div>
                    <h4 class="fw-bold mb-0">3</h4>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card-custom bg-primary text-white border-0">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 rounded-3 bg-white bg-opacity-20">
                            <span class="material-symbols-outlined">payments</span>
                        </div>
                        <span class="bg-white bg-opacity-25 rounded-pill px-2 py-1 small fw-bold"
                            style="font-size: 10px;">+18%</span>
                    </div>
                    <div class="text-white text-opacity-75 fw-bold mb-1" style="font-size: 11px;">Pendapatan Hari Ini
                    </div>
                    <h4 class="fw-bold mb-0">Rp 4.2M</h4>
                </div>
            </div>
        </div>
        <!-- Filling remaining space with dynamic content area placeholder -->
        <div class="row g-3">
            <div class="col-lg-9">
                <div class="card-custom">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0">Aktivitas Booking Terkini</h6>
                        <div class="d-flex gap-2">
                            <div class="search-container" style="max-width: 200px;">
                                <span class="material-symbols-outlined" style="font-size: 16px;">search</span>
                                <input class="form-control search-input" style="height: 32px; font-size: 12px;"
                                    placeholder="Cari booking..." type="text">
                            </div>
                            <button class="btn btn-sm btn-light px-3">Lihat Semua</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 small text-uppercase py-2">Waktu</th>
                                    <th class="border-0 small text-uppercase py-2">Pengguna</th>
                                    <th class="border-0 small text-uppercase py-2">Lapangan</th>
                                    <th class="border-0 small text-uppercase py-2">Layanan</th>
                                    <th class="border-0 small text-uppercase py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="small fw-medium">08:00 - 10:00</td>
                                    <td class="small">Aris Setiawan</td>
                                    <td class="small">Futsal A</td>
                                    <td class="small text-muted">Sewa Lapangan</td>
                                    <td class=""><span class="badge badge-success">Selesai</span></td>
                                </tr>
                                <tr>
                                    <td class="small fw-medium">10:00 - 12:00</td>
                                    <td class="small">Budi Darmawan</td>
                                    <td class="small">Badminton 1</td>
                                    <td class="small text-muted">Sewa + Raket</td>
                                    <td class=""><span class="badge badge-warning">Berlangsung</span></td>
                                </tr>
                                <tr>
                                    <td class="small fw-medium">14:00 - 16:00</td>
                                    <td class="small">Citra Lestari</td>
                                    <td class="small">Futsal B</td>
                                    <td class="small text-muted">Sewa Lapangan</td>
                                    <td class=""><span class="badge badge-success">Dikonfirmasi</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card-custom">
                    <h6 class="fw-bold mb-3">Statistik Penggunaan</h6>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-primary bg-opacity-10 p-2 rounded text-primary">
                            <span class="material-symbols-outlined fs-4">groups</span>
                        </div>
                        <div>
                            <div class="small text-muted" style="font-size: 11px;">Pengunjung Aktif</div>
                            <div class="fw-bold">1,240</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-success bg-opacity-10 p-2 rounded text-success">
                            <span class="material-symbols-outlined fs-4">schedule</span>
                        </div>
                        <div>
                            <div class="small text-muted" style="font-size: 11px;">Rata-rata Durasi</div>
                            <div class="fw-bold">120 Menit</div>
                        </div>
                    </div>
                    <div class="p-3 bg-light rounded-3">
                        <div class="small fw-bold mb-2">Okupansi Lapangan</div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%"
                                aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span class="text-muted" style="font-size: 10px;">75% Terisi</span>
                            <span class="text-primary fw-bold" style="font-size: 10px;">Tinggi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Floating Action Button -->
    <button class="btn-fab" title="Tambah Data Baru">
        <span class="material-symbols-outlined" style="font-size: 28px;">add</span>
    </button>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
