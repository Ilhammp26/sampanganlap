<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')
    <main class="main-content px-5">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
            <div>
                <h1 class="h2 fw-bold text-dark mb-1">Manajemen Feedback &amp; Ulasan</h1>
                <p class="text-secondary mb-0">Kelola suara pelanggan dan tingkatkan reputasi fasilitas Anda.</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 20px;">download</span>
                    Export PDF
                </button>
                <button class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined" style="font-size: 20px;">analytics</span>
                    Laporan Analitik
                </button>
            </div>
        </div>
        <!-- Summary Stats -->
        <div class="row g-4 mb-5">
            <!-- Rating -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card bento-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="p-2 bg-warning bg-opacity-10 rounded-3">
                            <span class="material-symbols-outlined text-warning fill-1">star</span>
                        </div>
                        <span class="text-success small fw-bold d-flex align-items-center gap-1">
                            +0.2 <span class="material-symbols-outlined" style="font-size: 14px;">trending_up</span>
                        </span>
                    </div>
                    <p class="text-muted fw-semibold small mb-1">Rating Rata-rata</p>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="h2 fw-bold mb-0">4.8</span>
                        <span class="text-muted small">/ 5.0</span>
                    </div>
                </div>
            </div>
            <!-- Total Reviews -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card bento-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="p-2 bg-primary bg-opacity-10 rounded-3">
                            <span class="material-symbols-outlined text-primary">reviews</span>
                        </div>
                        <span class="text-success small fw-bold d-flex align-items-center gap-1">
                            +12% <span class="material-symbols-outlined" style="font-size: 14px;">trending_up</span>
                        </span>
                    </div>
                    <p class="text-muted fw-semibold small mb-1">Total Ulasan</p>
                    <div class="d-flex flex-column">
                        <span class="h2 fw-bold mb-0">1,248</span>
                        <span class="text-muted small mt-1">Bulan ini: 156</span>
                    </div>
                </div>
            </div>
            <!-- Unanswered -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card bento-card p-4 h-100" style="border-left: 4px solid #ef6c00; min-height: 180px;">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="p-2 bg-warning bg-opacity-10 rounded-3">
                            <span class="material-symbols-outlined" style="color: #ef6c00;">pending_actions</span>
                        </div>
                        <span class="text-danger small fw-bold">Perlu Respon</span>
                    </div>
                    <p class="text-muted fw-semibold small mb-1">Ulasan Belum Dibalas</p>
                    <div class="d-flex flex-column">
                        <span class="h2 fw-bold mb-0" style="color: #ef6c00;">24</span>
                        <span class="text-muted small mt-1">Waktu respon rata-rata: 4j</span>
                    </div>
                </div>
            </div>
            <!-- Featured -->
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card bento-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="p-2 bg-info bg-opacity-10 rounded-3">
                            <span class="material-symbols-outlined text-info">web_traffic</span>
                        </div>
                        <span class="text-muted small">Landing Page</span>
                    </div>
                    <p class="text-muted fw-semibold small mb-1">Ulasan Ditampilkan</p>
                    <div class="d-flex flex-column">
                        <span class="h2 fw-bold mb-0">12</span>
                        <span class="text-muted small mt-1">Kapasitas maksimal: 20</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Feedback Table Card -->
        <div class="card border-0 shadow-sm overflow-hidden mb-5">
            <!-- Controls -->
            <div
                class="p-4 bg-white border-bottom d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 align-items-center">
                <div class="d-flex flex-wrap gap-2">
                    <select class="form-select form-select-sm border-0 bg-light fw-bold"
                        style="width: auto; height: 44px; padding-right: 40px; border-radius: 12px;">
                        <option>Semua Rating</option>
                        <option>5 Bintang</option>
                        <option>4 Bintang</option>
                    </select>
                    <select class="form-select form-select-sm border-0 bg-light fw-bold"
                        style="width: auto; height: 44px; padding-right: 40px; border-radius: 12px;">
                        <option>Semua Status</option>
                        <option>Sudah Dibalas</option>
                        <option>Belum Dibalas</option>
                    </select>
                    <button class="btn bg-light d-flex align-items-center justify-content-center"
                        style="width: 44px; height: 44px; border-radius: 12px; border: 1px solid var(--outline-variant);">
                        <span class="material-symbols-outlined text-secondary">filter_list</span>
                    </button>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Urutkan:</span>
                    <button
                        class="btn btn-link p-0 text-primary fw-bold text-decoration-none d-flex align-items-center gap-1">
                        Terbaru <span class="material-symbols-outlined" style="font-size: 18px;">arrow_downward</span>
                    </button>
                </div>
            </div>
            <!-- Table Responsive -->
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle py-3">
                    <thead>
                        <tr>
                            <th class="border-0">Pelanggan</th>
                            <th class="border-0">Rating</th>
                            <th class="border-0" style="min-width: 200px;">Komentar</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Tampilkan</th>
                            <th class="border-0 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Row 1 -->
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="User" class="rounded-circle" height="40"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQZ9_mHV0roP0H86QzYj4Zydjuire6_sws5khU9M6F2ylX3tc6eGsfjyYWFz7LP1NQp71tdduKHaQ-MRdbxByVJL4sNOD9QiBfH1ZIR5KyJTRaAtpQieppH7dwkJtgRdRUpFqXJ35YWJ70ZR7oJIZt35oWRPntG3ZKo9OALhoMTJnyVBPz8VBejNqlcqF4KqTh7HqjhFvgkwXX93Y6ebeFO2ttIWpKjhowRZogIzup2n7g8BAQH-jzTwbcrlC-9yXnDufASMs07Umd"
                                        width="40" />
                                    <div>
                                        <p class="mb-0 fw-bold small text-dark">Ahmad Faisal</p>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">12 Okt 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex text-warning gap-0.5">
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 small text-dark text-truncate" style="max-width: 280px;">Layanan sangat
                                    memuaskan, lapangan bersih dan pencahayaan sangat baik untuk main malam hari. Sangat
                                    direkomendasikan!</p>
                            </td>
                            <td>
                                <span class="badge-pill-custom badge-dibalas">Dibalas</span>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input checked="" class="form-check-input" style="width: 40px; height: 20px;"
                                        type="checkbox" />
                                </div>
                            </td>
                            <td class="text-end align-middle">
                                <div class="d-flex justify-content-end gap-1">
                                    <button class="action-btn reply" onclick="openReplyModal('Ahmad Faisal')"
                                        title="Balas">
                                        <span class="material-symbols-outlined">reply</span>
                                    </button>
                                    <button class="action-btn delete" title="Hapus">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="User" class="rounded-circle" height="40"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVgGAV8KLyrKkJfYxp7CHWTADSG-LBJHIFzBtZPbXW_YBh1kBExzgJ2sTs41E-Kp9ch4O3bUL8q1CedbQpXvG7mm6RunkElcDvX-xndgw_-qezzo3TG6-Po3r583L8BK7jQ9AuTtitbbT0Aqn0X4LNweNzj6Ig-JG-XUrbYksQv_VFldfMxMwo_othyL3VY8HB_uJZHeY6gJN9-aLBfYgbyioI8mUVKe7KqDyQlJxRNZz5UW0-v0MvutjR40D6wv1RV0j8f6wpF5_G"
                                        width="40" />
                                    <div>
                                        <p class="mb-0 fw-bold small text-dark">Siti Aminah</p>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">11 Okt 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex text-warning gap-0.5">
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined" style="font-size: 18px;">star</span>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 small text-dark text-truncate" style="max-width: 280px;">Ganti baju dan
                                    toilet perlu ditingkatkan kebersihannya, tapi lapangan sudah oke sekali.</p>
                            </td>
                            <td>
                                <span class="badge-pill-custom badge-pending">Pending</span>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" style="width: 40px; height: 20px;"
                                        type="checkbox" />
                                </div>
                            </td>
                            <td class="text-end align-middle">
                                <div class="d-flex justify-content-end gap-1">
                                    <button class="action-btn reply" onclick="openReplyModal('Siti Aminah')"
                                        title="Balas">
                                        <span class="material-symbols-outlined">reply</span>
                                    </button>
                                    <button class="action-btn delete" title="Hapus">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="User" class="rounded-circle" height="40"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCusiHHw_trbTy3uYt29Wo7Y-4WXizhLcDAZaXtxcFqCghYl39l8c4lHfFYfvAhtCX4YF5nQiIJy0wWvUJNOGQsWKRN7NAa25sj2U2cmMMmJAnhILDBL6ctPZgz3NxuYrXwpyvhqsCWFwJ9DCzXJQMpiF15RvTKr4bsCGuGCTPWe4X8X4rR9J3Ck6Ggdy9E5Dz1ABiQL9o3cb3ppfDSxCh9CeuRlSZ5RsaFXFr3c8MbjKDMuwCLWizxBMBQ3Esxmd02F0Q9suyM0pJH"
                                        width="40" />
                                    <div>
                                        <p class="mb-0 fw-bold small text-dark">Budi Santoso</p>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">10 Okt 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex text-warning gap-0.5">
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined fill-1" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined" style="font-size: 18px;">star</span>
                                    <span class="material-symbols-outlined" style="font-size: 18px;">star</span>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 small text-dark text-truncate" style="max-width: 280px;">Agak telat
                                    mulainya karena tim sebelumnya belum keluar, tolong manajemen waktu lebih tegas.</p>
                            </td>
                            <td>
                                <span class="badge-pill-custom badge-dibalas">Dibalas</span>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" style="width: 40px; height: 20px;"
                                        type="checkbox" />
                                </div>
                            </td>
                            <td class="text-end align-middle">
                                <div class="d-flex justify-content-end gap-1">
                                    <button class="action-btn reply" onclick="openReplyModal('Budi Santoso')"
                                        title="Balas">
                                        <span class="material-symbols-outlined">reply</span>
                                    </button>
                                    <button class="action-btn delete" title="Hapus">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Footer Pagination -->
            <div class="p-4 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <span class="text-muted small">Menampilkan 1-10 dari 1,248 ulasan</span>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item disabled">
                            <a class="page-link border-0 bg-light rounded-2 text-dark px-3 py-2" href="#"><span
                                    class="material-symbols-outlined" style="font-size: 18px;">chevron_left</span></a>
                        </li>
                        <li class="page-item active"><a class="page-link border-0 rounded-2 px-3 py-2 fw-bold" href="#"
                                style="background-color: var(--primary);">1</a></li>
                        <li class="page-item"><a class="page-link border-0 bg-transparent rounded-2 text-dark px-3 py-2"
                                href="#">2</a></li>
                        <li class="page-item"><a class="page-link border-0 bg-transparent rounded-2 text-dark px-3 py-2"
                                href="#">3</a></li>
                        <li class="page-item disabled"><span class="page-link border-0 bg-transparent">...</span></li>
                        <li class="page-item"><a class="page-link border-0 bg-transparent rounded-2 text-dark px-3 py-2"
                                href="#">125</a></li>
                        <li class="page-item">
                            <a class="page-link border-0 bg-light rounded-2 text-dark px-3 py-2" href="#"><span
                                    class="material-symbols-outlined" style="font-size: 18px;">chevron_right</span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <!-- ML Widget -->
        <div class="card border-0 shadow-sm p-4 d-flex flex-row align-items-center gap-4"
            style="border: 1px dashed rgba(26, 115, 232, 0.4) !important;">
            <div class="p-3 rounded-4" style="background-color: var(--primary-container);"><span
                    class="material-symbols-outlined text-primary" style="font-size: 32px;">psychology</span></div>
            <div>
                <h3 class="h6 fw-bold text-primary mb-1 d-flex align-items-center gap-2">Prediksi ML: Kepuasan Pelanggan
                </h3>
                <p class="mb-0 text-muted small">Berdasarkan tren ulasan 30 hari terakhir, tingkat kepuasan pelanggan
                    diprediksi naik sebesar <span class="fw-bold text-success">4.5%</span> bulan depan jika fasilitas
                    kebersihan diperbaiki.</p>
            </div>
        </div>
    </main>
    <!-- Reply Modal (Bootstrap Modal) -->
    <div aria-hidden="true" class="modal fade" id="replyModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom bg-light px-4 py-3">
                    <h5 class="modal-title fw-bold">Balas Ulasan</h5>
                    <button aria-label="Close" class="btn-close shadow-none" data-bs-dismiss="modal"
                        type="button"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="text-uppercase text-muted fw-bold"
                            style="font-size: 10px; letter-spacing: 1px;">Membalas ulasan dari:</label>
                        <p class="h5 fw-bold mb-0 text-dark" id="replyToName">Nama Pelanggan</p>
                    </div>
                    <div class="mb-4">
                        <label class="fw-bold small mb-2">Pesan Balasan</label>
                        <textarea class="form-control bg-light border-0 rounded-3 p-3 shadow-none"
                            placeholder="Tulis tanggapan resmi Anda di sini..." rows="5"></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" id="markFeatured" type="checkbox" />
                        <label class="form-check-label text-muted small" for="markFeatured">
                            Tandai sebagai ulasan unggulan setelah dibalas
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light p-3 px-4">
                    <button class="btn btn-link text-dark fw-bold text-decoration-none" data-bs-dismiss="modal"
                        type="button">Batal</button>
                    <button class="btn btn-primary px-4 py-2" type="button">Kirim Balasan</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const replyModalEl = document.getElementById('replyModal');
        const replyModal = new bootstrap.Modal(replyModalEl);

        function openReplyModal(name) {
            document.getElementById('replyToName').innerText = name;
            replyModal.show();
        }
    </script>
</div>
