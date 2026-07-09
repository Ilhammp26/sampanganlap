<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')
    <main class="main-content px-lg-5">
        <!-- Header Section -->
        <div class="row align-items-center mb-5 gy-3">
            <div class="col-md">
                <h2 class="mb-1">Manajemen Event</h2>
                <p class="text-secondary mb-0">Kelola turnamen, kompetisi individu, dan fun games sepak bola.</p>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-primary-custom d-flex align-items-center gap-2" data-bs-target="#eventPanel"
                    data-bs-toggle="offcanvas" type="button">
                    <span class="material-symbols-outlined">add</span>
                    Tambah Event Baru
                </button>
            </div>
        </div>
        <!-- Summary Stats -->
        {{-- <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="glass-panel d-flex justify-content-between align-items-center shadow-sm h-100">
                    <div>
                        <small class="text-secondary fw-semibold">Total Event</small>
                        <h3 class="mb-0 mt-1">42</h3>
                    </div>
                    <div class="bg-primary-subtle p-3 rounded-circle text-primary d-flex align-items-center justify-content-center"
                        style="width: 56px; height: 56px;">
                        <span class="material-symbols-outlined">event_note</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="glass-panel d-flex justify-content-between align-items-center shadow-sm h-100">
                    <div>
                        <small class="text-secondary fw-semibold">Event Aktif</small>
                        <h3 class="mb-0 mt-1 text-success">12</h3>
                    </div>
                    <div class="bg-success-subtle p-3 rounded-circle text-success d-flex align-items-center justify-content-center"
                        style="width: 56px; height: 56px;">
                        <span class="material-symbols-outlined">play_circle</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="glass-panel d-flex justify-content-between align-items-center shadow-sm h-100">
                    <div>
                        <small class="text-secondary fw-semibold">Peserta Terdaftar</small>
                        <h3 class="mb-0 mt-1">1,204</h3>
                    </div>
                    <div class="bg-secondary-subtle p-3 rounded-circle text-secondary d-flex align-items-center justify-content-center"
                        style="width: 56px; height: 56px;">
                        <span class="material-symbols-outlined">group</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="glass-panel d-flex justify-content-between align-items-center shadow-sm border-start border-4 border-warning h-100">
                    <div>
                        <small class="text-secondary fw-semibold">Selesai</small>
                        <h3 class="mb-0 mt-1">30</h3>
                    </div>
                    <div class="bg-warning-subtle p-3 rounded-circle text-warning d-flex align-items-center justify-content-center"
                        style="width: 56px; height: 56px;">
                        <span class="material-symbols-outlined">task_alt</span>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- Event Table Card -->
        <div class="card-custom overflow-hidden">
            <div class="p-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
                <h5 class="mb-0 fw-bold">Daftar Event Sepak Bola</h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" style="width: 160px;">
                        <option>Semua Status</option>
                        <option>Aktif</option>
                        <option>Mendatang</option>
                        <option>Selesai</option>
                    </select>
                    <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">filter_list</span> Filter
                    </button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-secondary small fw-bold">EVENT</th>
                            <th class="py-3 text-secondary small fw-bold">WAKTU &amp; LOKASI</th>
                            <th class="py-3 text-secondary small fw-bold">PESERTA</th>
                            <th class="py-3 text-secondary small fw-bold">TIPE</th>
                            <th class="py-3 text-secondary small fw-bold">STATUS</th>
                            <th class="pe-4 py-3 text-end text-secondary small fw-bold">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <!-- Row 1 -->
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Event" class="rounded-3" height="48"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBQKEKgzTTTKebLhsqDNKj694MzQT_guD2OV0KFTEut-oYt01ImoY-gbIZ7tepDOcAjyi2i8rwOQ0cehGDqiMIJg1B4u06Bs24-UW5GhGsGoaq7ER6Wh9LXJJDI6jzgkUCvYUZEfQQFtsBzKsqwKlbI6rkawrOG65RdemadzHPLyPhsEInbj0TQj1jZfQqsBbsQWCEuafsw3a6CD4P5_Se6HCiMushHL8cJsiEPQugnqBico_f9QxsjSHBTG88EbLyEg9fU6Zuk6vNy"
                                        style="object-fit: cover;" width="48">
                                    <div>
                                        <p class="mb-0 fw-bold small">Piala Kemerdekaan 2024</p>
                                        <small class="text-secondary">Tournament Utama</small>
                                    </div>
                                </div>
                            </td>
                            <td class="">
                                <div class="small">
                                    <p class="mb-0 fw-semibold text-secondary">17 Agustus 2024</p>
                                    <small class="text-muted">Stadion GBK - 08:00 WIB</small>
                                </div>
                            </td>
                            <td style="min-width: 140px;" class="">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold" style="font-size: 11px;">24/32</span>
                                    <span class="text-secondary" style="font-size: 11px;">75%</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 75%"></div>
                                </div>
                            </td>
                            <td class="">
                                <span class="badge rounded-pill bg-primary-subtle text-primary text-uppercase px-3 py-1"
                                    style="font-size: 10px;">Tournament</span>
                            </td>
                            <td class="">
                                <span class="status-badge status-aktif">
                                    <span class="d-inline-block rounded-circle bg-success me-1"
                                        style="width: 6px; height: 6px;"></span>
                                    AKTIF
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <button class="btn btn-light btn-sm text-secondary"><span
                                            class="material-symbols-outlined fs-5">edit</span></button>
                                    <button class="btn btn-light btn-sm text-secondary"><span
                                            class="material-symbols-outlined fs-5">groups</span></button>
                                    <button class="btn btn-light btn-sm text-danger"><span
                                            class="material-symbols-outlined fs-5">delete</span></button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Event" class="rounded-3" height="48"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuANbQ545afJ4HnMN0nP36CtJmYGVIlAqSH-S2Zul6JXT_xqBsGad8g6hSVsUZrQcK5wrKj7V3z6wWIyNe55p8_KQVFeA1QytexB01J21Amygiem-3V94cRNwo_tXof8Sx6A3epgb4Oy2IqFgcmCklm3oOT6mp0KhkSvYflCMDUfDvBlF9NtbkVaQ9YsRTA526YG6_qq9WhRGm8tWFBVFASAx4JU11wcwxa7d_yrWbmkpS9MnU_YAxBOajMlXBn2Yc8yka_ppskInNBG"
                                        style="object-fit: cover;" width="48">
                                    <div>
                                        <p class="mb-0 fw-bold small">Fun Game Weekend</p>
                                        <small class="text-secondary">Komunitas Minggu</small>
                                    </div>
                                </div>
                            </td>
                            <td class="">
                                <div class="small">
                                    <p class="mb-0 fw-semibold text-secondary">25 Agustus 2024</p>
                                    <small class="text-muted">Futsal Arena Park - 16:00 WIB</small>
                                </div>
                            </td>
                            <td style="min-width: 140px;" class="">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold" style="font-size: 11px;">12/12</span>
                                    <span class="text-danger fw-bold" style="font-size: 10px;">FULL</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-secondary" role="progressbar" style="width: 100%"></div>
                                </div>
                            </td>
                            <td class="">
                                <span
                                    class="badge rounded-pill bg-secondary-subtle text-secondary text-uppercase px-3 py-1"
                                    style="font-size: 10px;">Individu</span>
                            </td>
                            <td class="">
                                <span class="status-badge status-mendatang">
                                    <span class="d-inline-block rounded-circle bg-secondary me-1"
                                        style="width: 6px; height: 6px;"></span>
                                    MENDATANG
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <button class="btn btn-light btn-sm text-secondary"><span
                                            class="material-symbols-outlined fs-5">edit</span></button>
                                    <button class="btn btn-light btn-sm text-secondary"><span
                                            class="material-symbols-outlined fs-5">groups</span></button>
                                    <button class="btn btn-light btn-sm text-danger"><span
                                            class="material-symbols-outlined fs-5">delete</span></button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center gap-3 opacity-60">
                                    <img alt="Event" class="rounded-3" height="48"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCiJUzwaBqbzqcS5VaR6-VEIOwPkYZIGRqg3FA58UF9efS9qdXv0UdFPI8NzMDA3630yCH8fOnBRKS8luunoEjKMLN-NiNRgu4llz1DcWFVS7BIWEQvz9o8WjqMkcWZ6IaMb7oXhcPolpf7wD7S5jWKjQo1tG846GElT4T2buO4KtSWyBqV2aSpy5b2CiCurg4T9xe4FdmWbrlDuYbQKEYVnNIa8TtUH3d1_4kP-WopvevMJ70XuRkZMDnu_-7SSjHzfUz_5ra1W5Ul"
                                        style="object-fit: cover;" width="48">
                                    <div>
                                        <p class="mb-0 fw-bold small">Inter-School League</p>
                                        <small class="text-secondary">Turnamen Pelajar</small>
                                    </div>
                                </div>
                            </td>
                            <td class="">
                                <div class="small opacity-60">
                                    <p class="mb-0 fw-semibold text-secondary">10 Juli 2024</p>
                                    <small class="text-muted">Stadion Madya</small>
                                </div>
                            </td>
                            <td class="">
                                <span class="small text-secondary opacity-60">128 Peserta</span>
                            </td>
                            <td class="">
                                <span
                                    class="badge rounded-pill bg-light text-secondary border text-uppercase px-3 py-1 opacity-60"
                                    style="font-size: 10px;">Tournament</span>
                            </td>
                            <td class="">
                                <span class="status-badge status-selesai">SELESAI</span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <button class="btn btn-light btn-sm text-secondary"><span
                                            class="material-symbols-outlined fs-5">visibility</span></button>
                                    <button class="btn btn-light btn-sm text-secondary"><span
                                            class="material-symbols-outlined fs-5">analytics</span></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-top d-flex align-items-center justify-content-between bg-light-subtle">
                <small class="text-secondary">Menampilkan 1-10 dari 42 event</small>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link border-0 rounded-3 me-1" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_left</span></a>
                        </li>
                        <li class="page-item active"><a class="page-link border-0 rounded-3 me-1" href="#">1</a></li>
                        <li class="page-item"><a class="page-link border-0 rounded-3 me-1" href="#">2</a></li>
                        <li class="page-item"><a class="page-link border-0 rounded-3 me-1" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link border-0 rounded-3" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_right</span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
    <!-- Slide-over Event Panel (Bootstrap Offcanvas) -->
    <div aria-labelledby="eventPanelLabel" class="offcanvas offcanvas-end" id="eventPanel" tabindex="-1">
        <div class="offcanvas-header border-bottom p-4">
            <h5 class="offcanvas-title fw-bold" id="eventPanelLabel">Tambah / Edit Event</h5>
            <button aria-label="Close" class="btn-close" data-bs-dismiss="offcanvas" type="button"></button>
        </div>
        <div class="offcanvas-body p-4">
            <div class="mb-4">
                <label class="form-label">Judul Event</label>
                <input class="form-control" placeholder="Contoh: Liga Komunitas Jakarta" type="text">
            </div>
            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" placeholder="Jelaskan detail event, peraturan, dan lainnya..."
                    rows="4"></textarea>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label">Tanggal</label>
                    <input class="form-control" type="date">
                </div>
                <div class="col-6">
                    <label class="form-label">Kuota (Tim/Orang)</label>
                    <input class="form-control" placeholder="0" type="number">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Tipe Event</label>
                <div class="d-flex gap-2">
                    <input autocomplete="off" checked="" class="btn-check" id="etype1" name="etype" type="radio">
                    <label class="btn btn-outline-secondary w-100 py-3 rounded-4 fw-bold small"
                        for="etype1">Tournament</label>
                    <input autocomplete="off" class="btn-check" id="etype2" name="etype" type="radio">
                    <label class="btn btn-outline-secondary w-100 py-3 rounded-4 fw-bold small" for="etype2">Individu
                        (Fun)</label>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Upload Poster / Gambar</label>
                <div class="upload-area">
                    <span class="material-symbols-outlined text-secondary mb-2"
                        style="font-size: 48px;">upload_file</span>
                    <p class="mb-1 small fw-bold">Klik atau seret gambar ke sini</p>
                    <p class="text-muted mb-0" style="font-size: 10px; text-transform: uppercase;">PNG, JPG, up to 5MB
                    </p>
                </div>
            </div>
        </div>
        <div class="offcanvas-footer p-4 border-top bg-light">
            <div class="d-flex gap-3">
                <button class="btn btn-light w-100 py-3 rounded-4 fw-bold" data-bs-dismiss="offcanvas">Batal</button>
                <button class="btn btn-primary-custom w-100 py-3 rounded-4 shadow-sm">Simpan Event</button>
            </div>
        </div>
    </div>
    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
