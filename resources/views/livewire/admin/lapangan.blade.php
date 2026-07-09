<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')
    <main class="main-content bg-light p-margin-desktop px-5">
        <div class="container-fluid p-0">
            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <h2 class="text-h2 mb-1">Manajemen Lapangan</h2>
                    <p class="text-muted mb-0">Kelola ketersediaan, harga, dan operasional lapangan Anda secara
                        real-time.</p>
                </div>
                <button class="btn btn-primary gap-2" style="padding: 14px 24px;">
                    <span class="material-symbols-outlined">add_circle</span>
                    Tambah Lapangan Baru
                </button>
            </div>
            <!-- Stats Grid -->
            <div class="row g-4 mt-1 mb-5">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 48px; height: 48px; background-color: #e8f5e9; color: var(--success);">
                            <span class="material-symbols-outlined">check_circle</span>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold text-muted"
                                style="font-size: 10px; letter-spacing: 1px;">Aktif</div>
                            <div class="text-h3 mb-0">12 Lapangan</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 48px; height: 48px; background-color: var(--surface-container); color: var(--outline);">
                            <span class="material-symbols-outlined">build</span>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold text-muted"
                                style="font-size: 10px; letter-spacing: 1px;">Maintenance</div>
                            <div class="text-h3 mb-0">2 Lapangan</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 48px; height: 48px; background-color: var(--primary-container); color: var(--primary);">
                            <span class="material-symbols-outlined">payments</span>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold text-muted"
                                style="font-size: 10px; letter-spacing: 1px;">Revenue/Day</div>
                            <div class="text-h3 mb-0">Rp 4.2M</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width: 48px; height: 48px; background-color: #fffde7; color: var(--warning);">
                            <span class="material-symbols-outlined">bolt</span>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold text-muted"
                                style="font-size: 10px; letter-spacing: 1px;">Utilisasi</div>
                            <div class="text-h3 mb-0">84%</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <!-- Field List Section -->
                <div class="col-12 col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-h3 mb-0">Daftar Lapangan</h3>
                        <div class="btn-group bg-white p-1 rounded shadow-sm">
                            <button class="btn btn-light btn-sm text-muted"><span
                                    class="material-symbols-outlined fs-6">filter_list</span></button>
                            <button class="btn btn-white btn-sm text-primary shadow-sm"><span
                                    class="material-symbols-outlined fs-6">grid_view</span></button>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <!-- Field Card 1 -->
                        <div class="card p-0 border-0 overflow-hidden shadow-sm hover-shadow transition mt-1">
                            <div class="d-flex flex-column flex-md-row">
                                <div class="position-relative">
                                    <img alt="Field Preview" class="field-card-img"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDbpPCP5pohZ_iec8rAw5Y5s2cySCchAB6s37x1qqLfU6SHC2O6FO--CJOxUFc_YGRZ-nK0ujc5wYlukwIUY-TJsZovFJ_kT5CVcvtDPBxxVzTQkX7qqiL3NnSp7i3pUe1r3OD4u2HVJwXzOhusEgqWvVJN7jQfNbCjIbvxow0mxHjHZ7nzdGljleEBXQx1MBNW2D_jJpGW2kbb2Rd9y3yFiaf-A0kX96qCcu9TSpVCCeTo3oHEWs9b4mGGyEh9HfMKr8oWkFaFloIg" />
                                    <span
                                        class="badge badge-success position-absolute top-0 start-0 m-3 shadow-sm">AKTIF</span>
                                </div>
                                <div class="flex-grow-1 d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="fw-bold mb-1" style="font-size: 18px;">Lapangan A - FIFA Standard
                                            </h4>
                                            <div class="d-flex align-items-center gap-2 text-muted"
                                                style="font-size: 14px;">
                                                <span class="material-symbols-outlined fs-6">schedule</span>
                                                <span>08:00 - 23:00 WIB</span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-muted text-decoration-line-through"
                                                style="font-size: 12px;">Rp 250.000</div>
                                            <div class="text-primary fw-bold fs-4">Rp 200.000<span
                                                    class="text-muted fw-normal" style="font-size: 12px;">/jam</span>
                                            </div>
                                            <span class="badge bg-warning text-dark" style="font-size: 10px;">Disc.
                                                20%</span>
                                        </div>
                                    </div>
                                    <div class="mt-4 d-flex gap-2">
                                        <button class="btn btn-light flex-grow-1 gap-2 text-primary"
                                            style="background-color: var(--surface-container-low);">
                                            <span class="material-symbols-outlined fs-6">edit</span> Edit Lapangan
                                        </button>
                                        <button class="btn btn-light gap-2"
                                            style="background-color: var(--surface-container-low);">
                                            <span class="material-symbols-outlined fs-6">event_note</span> Kelola Slot
                                        </button>
                                        <button class="btn btn-outline-danger border-0">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Field Card 2 -->
                        <div class="card p-0 border-0 overflow-hidden shadow-sm mt-1">
                            <div class="d-flex flex-column flex-md-row">
                                <div class="position-relative">
                                    <img alt="Field Preview" class="field-card-img"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2B3nP92fayAWgeDyEWJkoNB90L2abbF0RcwI-TW6rktSnLbog80Q4zH9F0s9hhGnppgoOs1XH40RePr_lyGKi4TWGOPmxjrc9b21cpANw6MrCBOsu9jO4h1QMdYc5OuQX_bXCtfBXWN6V6-Zz-OJa1cwxBuuy3RpCNxYJFCbt7wVuXVWyjmY5MQEmZBpEPvWRt3aSaRq7lq3Bj7D52rE4rWA35bHEXBPiXxGF_WoZUTy1gk3kV6t2hB4rNGtD0JA1kqdjko2THidh" />
                                    <span
                                        class="badge badge-warning position-absolute top-0 start-0 m-3 shadow-sm">MAINTENANCE</span>
                                </div>
                                <div class="flex-grow-1 d-flex flex-column justify-content-between p-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="fw-bold mb-1" style="font-size: 18px;">Lapangan B - Outdoor Blue
                                            </h4>
                                            <div class="d-flex align-items-center gap-2 text-muted"
                                                style="font-size: 14px;">
                                                <span class="material-symbols-outlined fs-6">schedule</span>
                                                <span>06:00 - 22:00 WIB</span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-primary fw-bold fs-4">Rp 150.000<span
                                                    class="text-muted fw-normal" style="font-size: 12px;">/jam</span>
                                            </div>
                                            <span class="text-uppercase fw-bold text-muted" style="font-size: 10px;">No
                                                Discount</span>
                                        </div>
                                    </div>
                                    <div class="mt-4 d-flex gap-2">
                                        <button class="btn btn-light flex-grow-1 gap-2 text-primary"
                                            style="background-color: var(--surface-container-low);">
                                            <span class="material-symbols-outlined fs-6">edit</span> Edit Lapangan
                                        </button>
                                        <button class="btn btn-light gap-2"
                                            style="background-color: var(--surface-container-low);">
                                            <span class="material-symbols-outlined fs-6">event_note</span> Kelola Slot
                                        </button>
                                        <button class="btn btn-outline-danger border-0">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Secondary List -->
                    </div>
                </div>
                <!-- Edit Panel & Widgets -->
                <div class="col-12 col-lg-4">
                    <div class="sticky-top" style="top: 80px;">
                        <!-- Edit Form Card -->
                        <div class="card p-0 border-0 shadow-sm mb-4 overflow-hidden" id="edit-section">
                            <div class="bg-primary p-3 d-flex justify-content-between align-items-center">
                                <h3 class="text-white mb-0" style="font-size: 16px;">Edit Lapangan A</h3>
                                <button class="btn btn-link text-white p-0"><span
                                        class="material-symbols-outlined fs-5">close</span></button>
                            </div>
                            <div class="p-4">
                                <form class="space-y-4">
                                    <div class="mb-4">
                                        <label class="text-uppercase fw-bold text-muted mb-2 d-block"
                                            style="font-size: 11px; letter-spacing: 1px;">Foto Lapangan</label>
                                        <div
                                            class="border border-2 border-dashed rounded-3 p-4 text-center bg-light cursor-pointer">
                                            <span
                                                class="material-symbols-outlined text-muted fs-1 mb-2">add_a_photo</span>
                                            <p class="text-muted mb-0" style="font-size: 11px;">Click to upload
                                                high-quality photo</p>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="text-uppercase fw-bold text-muted mb-2 d-block"
                                            style="font-size: 11px;">Nama Lapangan</label>
                                        <input class="input-field" type="text" value="Lapangan A - FIFA Standard" />
                                    </div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-6">
                                            <label class="text-uppercase fw-bold text-muted mb-2 d-block"
                                                style="font-size: 11px;">Harga Dasar</label>
                                            <input class="input-field fw-bold text-primary" type="number"
                                                value="250000" />
                                        </div>
                                        <div class="col-6">
                                            <label class="text-uppercase fw-bold text-muted mb-2 d-block"
                                                style="font-size: 11px;">Diskon (%)</label>
                                            <input class="input-field" type="number" value="20" />
                                        </div>
                                    </div>
                                    <div
                                        class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center mb-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="material-symbols-outlined text-success"
                                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                            <span class="fw-bold" style="font-size: 14px;">Status Lapangan Aktif</span>
                                        </div>
                                        <div class="form-check form-switch p-0 m-0">
                                            <input checked="" class="form-check-input" role="switch"
                                                style="width: 40px; height: 20px; cursor: pointer;" type="checkbox" />
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="text-uppercase fw-bold text-muted mb-2 d-block"
                                            style="font-size: 11px;">Jam Operasional</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input class="input-field p-2 py-2" type="time" value="08:00" />
                                            <span class="fw-bold text-muted px-1">SD</span>
                                            <input class="input-field p-2 py-2" type="time" value="23:00" />
                                        </div>
                                    </div>
                                    <div class="border-top pt-4">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <label class="text-uppercase fw-bold text-muted m-0"
                                                style="font-size: 11px;">Konfigurasi Slot</label>
                                            <button class="btn btn-link p-0 text-primary fw-bold text-decoration-none"
                                                style="font-size: 12px;" type="button">+ Tambah</button>
                                        </div>
                                        <ul class="list-group gap-2 border-0">
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center bg-light border-0 rounded-3 py-2">
                                                <span class="fw-bold" style="font-size: 13px;">08:00 - 10:00</span>
                                                <button class="btn btn-link p-0 text-muted" type="button"><span
                                                        class="material-symbols-outlined fs-6">delete</span></button>
                                            </li>
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center bg-light border-0 rounded-3 py-2">
                                                <span class="fw-bold" style="font-size: 13px;">10:00 - 12:00</span>
                                                <button class="btn btn-link p-0 text-muted" type="button"><span
                                                        class="material-symbols-outlined fs-6">delete</span></button>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="d-flex gap-2 mt-5">
                                        <button class="btn btn-primary flex-grow-1 py-3" type="button">Simpan
                                            Perubahan</button>
                                        <button class="btn btn-light px-4"
                                            style="background-color: var(--surface-container-high);"
                                            type="button">Batal</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Forecasting Widget -->
                        <div class="card p-4 border-0 forecast-widget shadow-sm">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="material-symbols-outlined text-white-50"
                                    style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                                <span class="text-uppercase fw-bold"
                                    style="font-size: 10px; letter-spacing: 2px; color: rgba(255,255,255,0.7);">Intelligence
                                    Forecasting</span>
                            </div>
                            <div>
                                <div class="fw-bold mb-1" style="font-size: 14px; color: rgba(255,255,255,0.9);">
                                    Prediksi Okupansi</div>
                                <div class="d-flex align-items-end gap-2 mb-1">
                                    <span class="fw-bold display-5 mb-0">92%</span>
                                    <span class="badge bg-white bg-opacity-20 text-white mb-2"
                                        style="font-size: 10px;">SANGAT TINGGI</span>
                                </div>
                                <div class="text-uppercase fw-bold text-white-50 mb-3"
                                    style="font-size: 10px; letter-spacing: 1px;">Untuk Minggu Depan</div>
                            </div>
                            <p class="mb-4" style="font-size: 13px; line-height: 1.6; color: rgba(255,255,255,0.9);">
                                Saran: Pertahankan harga dasar Lapangan A untuk periode weekend pukul 18:00-21:00.</p>
                            <button class="btn btn-light bg-white bg-opacity-20 border-0 text-white w-100 fw-bold"
                                style="font-size: 13px; padding: 12px;">Buka Laporan Lengkap</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <footer class="mt-5 pt-5 pb-4 border-top">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-4 text-muted"
                style="font-size: 13px;">
                <p class="mb-0">© 2024 ArenaManager v2.4.0 • Athletic Precision System</p>
                <div class="d-flex gap-4">
                    <a class="text-decoration-none text-muted hover-primary" href="#">Documentation</a>
                    <a class="text-decoration-none text-muted hover-primary" href="#">Support Mitra</a>
                    <a class="text-decoration-none text-muted hover-primary" href="#">Privacy Policy</a>
                </div>
            </div>
        </footer>
    </main>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
