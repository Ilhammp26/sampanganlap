<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')
    <main class="main-content">
        <!-- Summary Widgets -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6 col-lg-3">
                <div class="card p-4 h-100 border-0 shadow-sm d-flex flex-column">
                    <p class="text-muted small fw-bold mb-3">TOTAL TRANSAKSI</p>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h3 class="fw-bold mb-0">1,284</h3>
                            <p class="text-success small mb-0 fw-medium"><span class="fw-bold">+12%</span> vs bulan lalu
                            </p>
                        </div>
                        <div class="summary-card-icon bg-primary bg-opacity-10 text-primary"><span
                                class="material-symbols-outlined">receipt_long</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-lg-3">
                <div class="card p-4 h-100 border-0 shadow-sm d-flex flex-column">
                    <p class="text-muted small fw-bold mb-3">MENUNGGU PEMBAYARAN</p>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h3 class="fw-bold mb-0">42</h3>
                            <p class="text-muted small mb-0">Rata-rata 15 menit/konf.</p>
                        </div>
                        <div class="summary-card-icon bg-warning bg-opacity-10 text-warning"><span
                                class="material-symbols-outlined">pending_actions</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-lg-3">
                <div class="card p-4 h-100 border-0 shadow-sm d-flex flex-column">
                    <p class="text-muted small fw-bold mb-3">DIKONFIRMASI</p>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h3 class="fw-bold mb-0">1,190</h3>
                            <p class="text-success small mb-0 fw-medium"><span class="fw-bold">92%</span> Success Rate
                            </p>
                        </div>
                        <div class="summary-card-icon bg-success bg-opacity-10 text-success"><span
                                class="material-symbols-outlined">check_circle</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-lg-3">
                <div class="card p-4 h-100 border-0 shadow-sm d-flex flex-column">
                    <p class="text-muted small fw-bold mb-3">DIBATALKAN</p>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h3 class="fw-bold mb-0">52</h3>
                            <p class="text-danger small mb-0 fw-medium"><span class="fw-bold">-3%</span> Penurunan</p>
                        </div>
                        <div class="summary-card-icon bg-danger bg-opacity-10 text-danger"><span
                                class="material-symbols-outlined">cancel</span></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Predictive Insight & Filters -->
        <div class="row g-4 mb-4">
            <!-- Filter Section -->
            <div class="col-lg-9">
                <div class="card p-4 border-0"
                    style="opacity: 1; transform: translateY(0px); transition: 0.4s ease-out 200ms;">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Cari Booking</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0">
                                    <span class="material-symbols-outlined text-muted"
                                        style="font-size: 18px;">search</span>
                                </span>
                                <input class="form-control border-start-0" placeholder="ID atau Nama Tim..."
                                    type="text">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Rentang Tanggal</label>
                            <input class="form-control" type="date">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Status</label>
                            <select class="form-select">
                                <option>Semua Status</option>
                                <option>Menunggu</option>
                                <option>Berhasil</option>
                                <option>Gagal</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-primary w-100 py-2">Filter</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Intelligent Forecasting Widget -->
            <div class="col-lg-3">
                <div class="card insight-widget p-4 h-100 shadow-sm"
                    style="opacity: 1; transform: translateY(0px); transition: 0.4s ease-out 250ms;">
                    <div class="d-flex align-items-center mb-3">
                        <span class="material-symbols-outlined me-2">auto_graph</span>
                        <h6 class="mb-0 fw-bold">Prediksi ML <span class="ml-tag ms-1">Active</span></h6>
                    </div>
                    <p class="extra-small mb-3" style="opacity: 0.9;">Estimasi booking minggu depan akan meningkat
                        sebesar 18% di jam malam.</p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-end">
                            <div>
                                <p class="mb-0 extra-small" style="opacity: 0.8;">Forecast Revenue</p>
                                <h4 class="mb-0 fw-bold">Rp 24.5M</h4>
                            </div>
                            <span class="material-symbols-outlined fs-2 opacity-25">trending_up</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Transaction Table -->
        <div class="card border-0 overflow-hidden shadow-sm"
            style="opacity: 1; transform: translateY(0px); transition: 0.4s ease-out 300ms;">
            <div class="card-header bg-white p-4 border-bottom-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Transaksi Terbaru</h5>
                <button class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                    <span class="material-symbols-outlined me-1" style="font-size: 18px;">download</span>
                    Export PDF
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID Booking</th>
                            <th class="">Nama User / Tim</th>
                            <th class="">Nama Lapangan</th>
                            <th class="">Tanggal &amp; Jam</th>
                            <th class="">Nominal</th>
                            <th class="">Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Row 1 -->
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-dark">#BK-88219</span></td>
                            <td class="">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle me-3 d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; font-size: 11px; font-weight: 700;">FC</div>
                                    <div>
                                        <p class="mb-0 fw-bold">Garuda United FC</p>
                                        <p class="mb-0 text-muted extra-small">Andi Wijaya</p>
                                    </div>
                                </div>
                            </td>
                            <td class="">Lapangan Futsal A</td>
                            <td class="">
                                <p class="mb-0">24 Okt 2023</p>
                                <p class="mb-0 text-muted extra-small">19:00 - 21:00</p>
                            </td>
                            <td class=""><span class="fw-bold">Rp 350,000</span></td>
                            <td class=""><span class="status-badge badge-success">Berhasil</span></td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-light border me-1"><span
                                        class="material-symbols-outlined fs-6 align-middle">visibility</span></button>
                                <button class="btn btn-sm btn-light border text-danger"><span
                                        class="material-symbols-outlined fs-6 align-middle">delete</span></button>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-dark">#BK-88220</span></td>
                            <td class="">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-secondary rounded-circle me-3 d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; font-size: 11px; font-weight: 700;">MS</div>
                                    <div>
                                        <p class="mb-0 fw-bold">Maung Soccer</p>
                                        <p class="mb-0 text-muted extra-small">Budi Santoso</p>
                                    </div>
                                </div>
                            </td>
                            <td class="">Mini Soccer North</td>
                            <td class="">
                                <p class="mb-0">24 Okt 2023</p>
                                <p class="mb-0 text-muted extra-small">20:00 - 22:00</p>
                            </td>
                            <td class=""><span class="fw-bold">Rp 850,000</span></td>
                            <td class=""><span class="status-badge badge-warning">Menunggu</span></td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-light border me-1"><span
                                        class="material-symbols-outlined fs-6 align-middle">visibility</span></button>
                                <button class="btn btn-sm btn-light border text-danger"><span
                                        class="material-symbols-outlined fs-6 align-middle">delete</span></button>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-dark">#BK-88221</span></td>
                            <td class="">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-dark rounded-circle me-3 d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; font-size: 11px; font-weight: 700;">JC</div>
                                    <div>
                                        <p class="mb-0 fw-bold">Jakarta Ceria</p>
                                        <p class="mb-0 text-muted extra-small">Siti Aminah</p>
                                    </div>
                                </div>
                            </td>
                            <td class="">Lapangan Basket B</td>
                            <td class="">
                                <p class="mb-0">25 Okt 2023</p>
                                <p class="mb-0 text-muted extra-small">16:00 - 18:00</p>
                            </td>
                            <td class=""><span class="fw-bold">Rp 200,000</span></td>
                            <td class=""><span class="status-badge badge-error">Gagal</span></td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-light border me-1"><span
                                        class="material-symbols-outlined fs-6 align-middle">visibility</span></button>
                                <button class="btn btn-sm btn-light border text-danger"><span
                                        class="material-symbols-outlined fs-6 align-middle">delete</span></button>
                            </td>
                        </tr>
                        <!-- Row 4 -->
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-dark">#BK-88222</span></td>
                            <td class="">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-primary rounded-circle me-3 d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; font-size: 11px; font-weight: 700;">PT</div>
                                    <div>
                                        <p class="mb-0 fw-bold">Perwira Tangkas</p>
                                        <p class="mb-0 text-muted extra-small">Doni Hermawan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="">Lapangan Futsal A</td>
                            <td class="">
                                <p class="mb-0">25 Okt 2023</p>
                                <p class="mb-0 text-muted extra-small">21:00 - 22:00</p>
                            </td>
                            <td class=""><span class="fw-bold">Rp 175,000</span></td>
                            <td class=""><span class="status-badge badge-success">Berhasil</span></td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-light border me-1"><span
                                        class="material-symbols-outlined fs-6 align-middle">visibility</span></button>
                                <button class="btn btn-sm btn-light border text-danger"><span
                                        class="material-symbols-outlined fs-6 align-middle">delete</span></button>
                            </td>
                        </tr>
                        <!-- Row 5 -->
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-dark">#BK-88223</span></td>
                            <td class="">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light text-warning rounded-circle me-3 d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; font-size: 11px; font-weight: 700;">SF</div>
                                    <div>
                                        <p class="mb-0 fw-bold">Spartan Five</p>
                                        <p class="mb-0 text-muted extra-small">Rian Pratama</p>
                                    </div>
                                </div>
                            </td>
                            <td class="">Lapangan Bulutangkis 3</td>
                            <td class="">
                                <p class="mb-0">26 Okt 2023</p>
                                <p class="mb-0 text-muted extra-small">08:00 - 10:00</p>
                            </td>
                            <td class=""><span class="fw-bold">Rp 120,000</span></td>
                            <td class=""><span class="status-badge badge-success">Berhasil</span></td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-light border me-1"><span
                                        class="material-symbols-outlined fs-6 align-middle">visibility</span></button>
                                <button class="btn btn-sm btn-light border text-danger"><span
                                        class="material-symbols-outlined fs-6 align-middle">delete</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white p-4 border-top">
                <nav class="d-flex justify-content-between align-items-center">
                    <p class="mb-0 text-muted small">Menampilkan 5 dari 1,284 transaksi</p>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Micro-interaction: Active Sidebar Link
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', function (e) {
                if (this.getAttribute('href') !== '#') return;
                e.preventDefault();
                document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Simple animation on load for cards using native CSS transitions
        window.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.4s ease-out';
                card.style.transitionDelay = `${index * 50}ms`;

                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            });
        });
    </script>
</div>
