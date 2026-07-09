<div>
    @include('components.partials.navbar')
    <main>
        <!-- Hero Section -->
        <section class="hero-section">
        <img alt="Professional football field" class="hero-img" src="https://lh3.googleusercontent.com/aida/AP1WRLtd6hFJ6b1Es5gyBrGJ4SfOJVVuapX_rkyFA9jqgil3Hj5Ofmw7mriEN_X3mtvSrTrx8NFeHS0CAPXFv5Vwml8ndZFSGbDBLGXAfhT-HF3hUqjOt-e6MVk5trNUoI9Y2zGT6gtHau-193F4zzW-XwSByVCwsVfrAGl5jZAqHaP32YqZfUjyhGpZ5SGg4KfkLHtIBppdrKilVpTcWxSNNemChD6BjWFqIYABkzX6u-RqrnqKLzjl_UUTlsU"/>
        <div class="hero-overlay"></div>
        <div class="container position-relative z-3">
        <div class="row">
        <div class="col-lg-7 text-white">
        <span class="badge badge-primary mb-3 bg-primary text-white" style="letter-spacing: 1px;">#1 FOOTBALL BOOKING</span>
        <h1 class="text-h1 mb-4" style="font-size: 3.5rem;">Peminjaman Lapangan Jadi Lebih Mudah</h1>
        <p class="text-h3 fw-normal mb-5 opacity-75">Booking lapangan favoritmu dalam hitungan detik dengan sistem MITRA yang transparan dan terpercaya.</p>
        <div class="d-flex gap-3">
        <a class="btn btn-primary btn-lg px-5 py-3 shadow-lg" href="#jadwal">
                                    Pesan Sekarang
                                    <span class="material-symbols-outlined ms-2">calendar_today</span>
        </a>
        <a class="btn btn-outline-light btn-lg px-4 py-3 border-2" href="#event">
                                    Lihat Event
                                </a>
        </div>
        </div>
        </div>
        </div>
        </section>
        <!-- ML Widget -->
        <div class="container">
        <div class="glass-widget rounded-xl p-4 p-lg-5 shadow-lg">
        <div class="row align-items-center g-4">
        <div class="col-lg-4">
        <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
        <span class="material-symbols-outlined fs-2">insights</span>
        </div>
        <div>
        <div class="text-label text-primary text-uppercase fw-bold ls-1">Prediksi MITRA</div>
        <div class="text-h3 mb-0">Minat Besok</div>
        </div>
        </div>
        </div>
        <div class="col-lg-5">
        <div class="row g-0">
        <div class="col-6 border-end text-center">
        <div class="text-h2 text-success mb-0 fw-bold">85%</div>
        <div class="text-label opacity-75">Peluang Full</div>
        </div>
        <div class="col-6 text-center">
        <div class="text-h2 text-warning mb-0 fw-bold">Cerah</div>
        <div class="text-label opacity-75">Kondisi Cuaca</div>
        </div>
        </div>
        </div>
        <div class="col-lg-3">
        <button class="btn btn-primary w-100 py-3 text-uppercase" style="letter-spacing: 0.5px;">Cek Slot Tersedia</button>
        </div>
        </div>
        </div>
        </div>
        <!-- Highlights Section -->
        <section class="py-5 my-5">
        <div class="container">
        <div class="text-center mb-5 pb-3">
        <span class="text-label text-primary text-uppercase fw-bold ls-1">KEUNGGULAN KAMI</span>
        <h2 class="text-h1 mt-2">Mengapa Memilih MITRA?</h2>
        <div class="bg-primary mx-auto mt-3" style="width: 60px; height: 4px; border-radius: 2px;"></div>
        </div>
        <div class="row g-4">
        <div class="col-md-4">
        <div class="card feature-card p-4 p-xl-5">
        <div class="feature-icon-wrapper">
        <span class="material-symbols-outlined fs-1">bolt</span>
        </div>
        <h3 class="text-h3 mb-3">Booking FCFS</h3>
        <p class="text-body text-secondary mb-0">Sistem First Come First Served menjamin transparansi mutlak. Siapa cepat dia dapat tanpa campur tangan manual.</p>
        </div>
        </div>
        <div class="col-md-4">
        <div class="card feature-card p-4 p-xl-5">
        <div class="feature-icon-wrapper">
        <span class="material-symbols-outlined fs-1">update</span>
        </div>
        <h3 class="text-h3 mb-3">Jadwal Real-time</h3>
        <p class="text-body text-secondary mb-0">Ketersediaan lapangan diperbarui tiap detik. Hindari konflik jadwal dengan sinkronisasi otomatis kami.</p>
        </div>
        </div>
        <div class="col-md-4">
        <div class="card feature-card p-4 p-xl-5">
        <div class="feature-icon-wrapper">
        <span class="material-symbols-outlined fs-1">query_stats</span>
        </div>
        <h3 class="text-h3 mb-3">Analisis Pintar</h3>
        <p class="text-body text-secondary mb-0">Gunakan data historis dan prediksi cuaca untuk menentukan waktu bermain paling nyaman bagi tim Anda.</p>
        </div>
        </div>
        </div>
        </div>
        </section>
        <!-- Jadwal Section -->
        <section class="py-5 bg-light" id="jadwal">
        <div class="container">
        <div class="row align-items-end mb-5">
        <div class="col-md-6">
        <span class="text-label text-primary text-uppercase fw-bold ls-1">CEK KETERSEDIAAN</span>
        <h2 class="text-h2 mt-2">Jadwal Lapangan</h2>
        </div>
        <div class="col-md-6 text-md-end">
        <div class="d-inline-flex gap-4 bg-white p-3 rounded-pill shadow-sm border">
        <div class="d-flex align-items-center gap-2">
        <span class="bg-success rounded-circle" style="width:12px; height:12px;"></span>
        <span class="text-label fw-bold">Tersedia</span>
        </div>
        <div class="d-flex align-items-center gap-2">
        <span class="bg-danger rounded-circle" style="width:12px; height:12px;"></span>
        <span class="text-label fw-bold">Penuh</span>
        </div>
        </div>
        </div>
        </div>
        <div class="card p-0 border-0 shadow-lg overflow-hidden" style="border-radius: var(--radius-xl);">
        <div class="row g-0">
        <div class="col-lg-3 bg-white border-end p-4">
        <h4 class="text-label mb-4 opacity-50 fw-bold">PILIH TANGGAL</h4>
        <div class="d-grid gap-2">
        <button class="btn btn-primary text-start px-3 py-3 justify-content-between">
        <span>Besok, 22 Mei</span>
        <span class="material-symbols-outlined fs-5">chevron_right</span>
        </button>
        <button class="btn btn-light text-start px-3 py-3 bg-transparent border-0">Kamis, 23 Mei</button>
        <button class="btn btn-light text-start px-3 py-3 bg-transparent border-0">Jumat, 24 Mei</button>
        <button class="btn btn-light text-start px-3 py-3 bg-transparent border-0">Sabtu, 25 Mei</button>
        </div>
        </div>
        <div class="col-lg-9 p-4 p-xl-5 bg-white">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
        <div class="col">
        <div class="card slot-card p-4 rounded-xl">
        <div class="text-label text-primary fw-bold mb-2">08:00 - 10:00</div>
        <h4 class="text-h3 mb-3">Slot A1</h4>
        <span class="badge badge-success">Tersedia</span>
        </div>
        </div>
        <div class="col">
        <div class="card slot-card booked p-4 rounded-xl">
        <div class="text-label opacity-50 mb-2">10:00 - 12:00</div>
        <h4 class="text-h3 mb-3">Slot A2</h4>
        <span class="badge badge-error">Dipesan</span>
        </div>
        </div>
        <div class="col">
        <div class="card slot-card p-4 rounded-xl">
        <div class="text-label text-primary fw-bold mb-2">13:00 - 15:00</div>
        <h4 class="text-h3 mb-3">Slot B1</h4>
        <span class="badge badge-success">Tersedia</span>
        </div>
        </div>
        <div class="col">
        <div class="card slot-card p-4 rounded-xl">
        <div class="text-label text-primary fw-bold mb-2">15:00 - 17:00</div>
        <h4 class="text-h3 mb-3">Slot B2</h4>
        <span class="badge badge-success">Tersedia</span>
        </div>
        </div>
        <div class="col">
        <div class="card slot-card booked p-4 rounded-xl">
        <div class="text-label opacity-50 mb-2">18:00 - 20:00</div>
        <h4 class="text-h3 mb-3">Slot C1</h4>
        <span class="badge badge-error">Dipesan</span>
        </div>
        </div>
        <div class="col">
        <div class="card slot-card p-4 rounded-xl">
        <div class="text-label text-primary fw-bold mb-2">20:00 - 22:00</div>
        <h4 class="text-h3 mb-3">Slot C2</h4>
        <span class="badge badge-success">Tersedia</span>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </section>
        <!-- Event Section -->
        <section class="py-5" id="event">
        <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
        <span class="text-label text-primary text-uppercase fw-bold ls-1">TURNAMEN &amp; KOMUNITAS</span>
        <h2 class="text-h2 mt-2">Event Mendatang</h2>
        </div>
        <a class="text-primary text-label fw-bold text-decoration-none d-none d-md-flex align-items-center" href="#">
                            Lihat Semua Event
                            <span class="material-symbols-outlined ms-1">arrow_right_alt</span>
        </a>
        </div>
        <div class="row g-4">
        <div class="col-lg-4">
        <div class="card event-card p-0 shadow-sm h-100 bg-white">
        <div class="position-relative overflow-hidden">
        <img alt="Community Cup" class="w-100" src="https://lh3.googleusercontent.com/aida/AP1WRLtd6hFJ6b1Es5gyBrGJ4SfOJVVuapX_rkyFA9jqgil3Hj5Ofmw7mriEN_X3mtvSrTrx8NFeHS0CAPXFv5Vwml8ndZFSGbDBLGXAfhT-HF3hUqjOt-e6MVk5trNUoI9Y2zGT6gtHau-193F4zzW-XwSByVCwsVfrAGl5jZAqHaP32YqZfUjyhGpZ5SGg4KfkLHtIBppdrKilVpTcWxSNNemChD6BjWFqIYABkzX6u-RqrnqKLzjl_UUTlsU"/>
        <div class="position-absolute top-0 start-0 m-3">
        <span class="badge bg-primary py-2 px-3">25 Mei 2024</span>
        </div>
        </div>
        <div class="p-4">
        <h3 class="text-h3 mb-2">MITRA Community Cup I</h3>
        <p class="text-body text-secondary mb-4">Turnamen persahabatan antar komunitas lokal. Rekatkan persaudaraan lewat sepak bola!</p>
        <div class="d-flex justify-content-between align-items-center mt-auto">
        <div class="text-label d-flex align-items-center">
        <span class="material-symbols-outlined text-primary me-2 fs-5">groups</span>
        <span class="text-primary fw-bold">4</span> / 16 Tim
                                        </div>
        <button class="btn btn-outline-primary px-4">Daftar</button>
        </div>
        </div>
        </div>
        </div>
        <div class="col-lg-4">
        <div class="card event-card p-0 shadow-sm h-100 bg-white">
        <div class="position-relative overflow-hidden">
        <img alt="Coaching Clinic" class="w-100" src="https://lh3.googleusercontent.com/aida/AP1WRLtd6hFJ6b1Es5gyBrGJ4SfOJVVuapX_rkyFA9jqgil3Hj5Ofmw7mriEN_X3mtvSrTrx8NFeHS0CAPXFv5Vwml8ndZFSGbDBLGXAfhT-HF3hUqjOt-e6MVk5trNUoI9Y2zGT6gtHau-193F4zzW-XwSByVCwsVfrAGl5jZAqHaP32YqZfUjyhGpZ5SGg4KfkLHtIBppdrKilVpTcWxSNNemChD6BjWFqIYABkzX6u-RqrnqKLzjl_UUTlsU"/>
        <div class="position-absolute top-0 start-0 m-3">
        <span class="badge bg-primary py-2 px-3">02 Jun 2024</span>
        </div>
        </div>
        <div class="p-4">
        <h3 class="text-h3 mb-2">Youth Coaching Clinic</h3>
        <p class="text-body text-secondary mb-4">Pelatihan dasar sepak bola untuk anak usia dini bersama mantan pemain profesional nasional.</p>
        <div class="d-flex justify-content-between align-items-center mt-auto">
        <div class="text-label d-flex align-items-center">
        <span class="material-symbols-outlined text-primary me-2 fs-5">person</span>
        <span class="text-primary fw-bold">12</span> / 30 Peserta
                                        </div>
        <button class="btn btn-outline-primary px-4">Daftar</button>
        </div>
        </div>
        </div>
        </div>
        <div class="col-lg-4">
        <div class="card event-card p-0 shadow-sm h-100 bg-white">
        <div class="position-relative overflow-hidden">
        <img alt="Midnight League" class="w-100" src="https://lh3.googleusercontent.com/aida/AP1WRLtd6hFJ6b1Es5gyBrGJ4SfOJVVuapX_rkyFA9jqgil3Hj5Ofmw7mriEN_X3mtvSrTrx8NFeHS0CAPXFv5Vwml8ndZFSGbDBLGXAfhT-HF3hUqjOt-e6MVk5trNUoI9Y2zGT6gtHau-193F4zzW-XwSByVCwsVfrAGl5jZAqHaP32YqZfUjyhGpZ5SGg4KfkLHtIBppdrKilVpTcWxSNNemChD6BjWFqIYABkzX6u-RqrnqKLzjl_UUTlsU"/>
        <div class="position-absolute top-0 start-0 m-3">
        <span class="badge bg-primary py-2 px-3">15 Jun 2024</span>
        </div>
        </div>
        <div class="p-4">
        <h3 class="text-h3 mb-2">Midnight Fun League</h3>
        <p class="text-body text-secondary mb-4">Rasakan sensasi bermain di bawah sorotan lampu stadion kelas dunia pada malam hari.</p>
        <div class="d-flex justify-content-between align-items-center mt-auto">
        <div class="text-label d-flex align-items-center">
        <span class="material-symbols-outlined text-primary me-2 fs-5">sports_soccer</span>
        <span class="text-primary fw-bold">2</span> / 8 Slot
                                        </div>
        <button class="btn btn-outline-primary px-4">Daftar</button>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </section>
        <!-- FAQ Section -->
        <section class="py-5 bg-light" id="faq">
        <div class="container py-5">
        <div class="row justify-content-center">
        <div class="col-lg-8">
        <div class="text-center mb-5">
        <span class="text-label text-primary text-uppercase fw-bold ls-1">FAQ</span>
        <h2 class="text-h2 mt-2">Pertanyaan Umum</h2>
        </div>
        <div class="accordion accordion-flush bg-transparent" id="faqAccordion">
        <div class="accordion-item border-0 mb-3 rounded-xl shadow-sm overflow-hidden">
        <h2 class="accordion-header">
        <button class="accordion-button collapsed py-4 px-4 text-h3 fw-bold" data-bs-target="#faq1" data-bs-toggle="collapse" type="button">
                                            Bagaimana cara memesan lapangan?
                                        </button>
        </h2>
        <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq1">
        <div class="accordion-body text-body text-secondary px-4 pb-4">
                                            Pilih tanggal dan slot jam di halaman Jadwal, klik slot yang tersedia, lalu lakukan pembayaran instan untuk mengamankan pesanan Anda.
                                        </div>
        </div>
        </div>
        <div class="accordion-item border-0 mb-3 rounded-xl shadow-sm overflow-hidden">
        <h2 class="accordion-header">
        <button class="accordion-button collapsed py-4 px-4 text-h3 fw-bold" data-bs-target="#faq2" data-bs-toggle="collapse" type="button">
                                            Apa itu sistem FCFS?
                                        </button>
        </h2>
        <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq2">
        <div class="accordion-body text-body text-secondary px-4 pb-4">
                                            First Come First Served artinya sistem secara otomatis memberikan slot kepada siapa pun yang menyelesaikan pembayaran terlebih dahulu. Transparansi adalah prioritas kami.
                                        </div>
        </div>
        </div>
        <div class="accordion-item border-0 mb-3 rounded-xl shadow-sm overflow-hidden">
        <h2 class="accordion-header">
        <button class="accordion-button collapsed py-4 px-4 text-h3 fw-bold" data-bs-target="#faq3" data-bs-toggle="collapse" type="button">
                                            Dapatkah saya membatalkan pesanan?
                                        </button>
        </h2>
        <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq3">
        <div class="accordion-body text-body text-secondary px-4 pb-4">
                                            Ya, pembatalan dapat dilakukan minimal 24 jam sebelum jadwal. Pengembalian dana mengikuti syarat dan ketentuan yang berlaku di menu profil Anda.
                                        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </section>
    </main>
    <!-- Footer -->
    <footer class="bg-white pt-5 border-top" id="kontak">
        <div class="container pb-5">
        <div class="row g-5">
        <div class="col-lg-4">
        <div class="text-h2 text-primary mb-4 fw-bold" style="letter-spacing: -0.5px;">MITRA</div>
        <p class="text-body text-secondary mb-4 pe-lg-4">Solusi ekosistem sepak bola digital untuk pengelolaan dan pemesanan lapangan yang efisien, transparan, dan modern.</p>
        <div class="d-flex gap-3">
        <a class="btn btn-surface-container rounded-circle p-0 d-flex align-items-center justify-content-center bg-light border" href="#" style="width: 44px; height: 44px;">
        <span class="material-symbols-outlined text-primary fs-5">public</span>
        </a>
        <a class="btn btn-surface-container rounded-circle p-0 d-flex align-items-center justify-content-center bg-light border" href="#" style="width: 44px; height: 44px;">
        <span class="material-symbols-outlined text-primary fs-5">share</span>
        </a>
        </div>
        </div>
        <div class="col-lg-5">
        <h4 class="text-label text-uppercase fw-bold mb-4 ls-1">Kontak &amp; Informasi</h4>
        <div class="row g-4">
        <div class="col-md-6">
        <div class="d-flex gap-3 mb-4">
        <div class="bg-primary-container text-primary rounded-xl d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
        <span class="material-symbols-outlined">location_on</span>
        </div>
        <div>
        <div class="fw-bold text-label">Lokasi Utama</div>
        <div class="text-label opacity-75">Jl. Olahraga No. 123, Komplek Stadion Utama, Jakarta</div>
        </div>
        </div>
        <div class="d-flex gap-3">
        <div class="bg-primary-container text-primary rounded-xl d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
        <span class="material-symbols-outlined">schedule</span>
        </div>
        <div>
        <div class="fw-bold text-label">Jam Buka</div>
        <div class="text-label opacity-75">Setiap Hari<br/>06:00 - 24:00 WIB</div>
        </div>
        </div>
        </div>
        <div class="col-md-6">
        <div class="d-flex gap-3 mb-4">
        <div class="bg-primary-container text-primary rounded-xl d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
        <span class="material-symbols-outlined">support_agent</span>
        </div>
        <div>
        <div class="fw-bold text-label">Bantuan 24/7</div>
        <div class="text-label opacity-75">info@mitra-football.id<br/>+62 812-3456-7890</div>
        </div>
        </div>
        <div class="position-relative rounded-xl overflow-hidden border shadow-sm" style="height: 120px;">
        <img alt="map" class="w-100 h-100 object-fit-cover grayscale opacity-25" src="https://lh3.googleusercontent.com/aida/AP1WRLtd6hFJ6b1Es5gyBrGJ4SfOJVVuapX_rkyFA9jqgil3Hj5Ofmw7mriEN_X3mtvSrTrx8NFeHS0CAPXFv5Vwml8ndZFSGbDBLGXAfhT-HF3hUqjOt-e6MVk5trNUoI9Y2zGT6gtHau-193F4zzW-XwSByVCwsVfrAGl5jZAqHaP32YqZfUjyhGpZ5SGg4KfkLHtIBppdrKilVpTcWxSNNemChD6BjWFqIYABkzX6u-RqrnqKLzjl_UUTlsU"/>
        <a class="position-absolute inset-0 d-flex align-items-center justify-content-center text-primary text-decoration-none fw-bold text-label" href="#">
        <span class="material-symbols-outlined me-1">map</span> Buka di Google Maps
                                    </a>
        </div>
        </div>
        </div>
        </div>
        <div class="col-lg-3">
        <h4 class="text-label text-uppercase fw-bold mb-4 ls-1">Legalitas</h4>
        <ul class="list-unstyled d-grid gap-3">
        <li><a class="text-secondary text-decoration-none text-label hover-primary" href="#">Syarat &amp; Ketentuan Layanan</a></li>
        <li><a class="text-secondary text-decoration-none text-label hover-primary" href="#">Kebijakan Privasi Pengguna</a></li>
        <li><a class="text-secondary text-decoration-none text-label hover-primary" href="#">Panduan &amp; FAQ Booking</a></li>
        <li><a class="text-secondary text-decoration-none text-label hover-primary" href="#">Laporan Masalah Sistem</a></li>
        </ul>
        </div>
        </div>
        </div>
        <div class="bg-light py-4 border-top">
        <div class="container">
        <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
        <p class="text-label text-secondary mb-0">© 2024 MITRA Football. Built for Athletic Precision.</p>
        </div>
        <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
        <span class="text-label text-secondary me-4 opacity-50">v1.0.4 - Production</span>
        <span class="text-label text-success fw-bold d-inline-flex align-items-center">
        <span class="bg-success rounded-circle me-2 d-inline-block" style="width:8px; height:8px; animation: pulse 2s infinite;"></span> 
                                Random Forest Engine Live
                            </span>
        </div>
        </div>
        </div>
        </div>
    </footer>
    <!-- FAB -->
    <div class="hidden-fab" id="fab">
        <a class="btn btn-primary rounded-pill shadow-lg px-4 py-3 d-flex align-items-center gap-2" href="#jadwal">
        <span class="material-symbols-outlined">event_available</span>
        <span class="text-label text-uppercase fw-bold" style="letter-spacing: 0.5px;">Booking Lapangan</span>
        </a>
    </div>
    <script>
        // Scroll listener for FAB
        window.addEventListener('scroll', () => {
            const fab = document.getElementById('fab');
            if (window.scrollY > 500) {
                fab.classList.remove('hidden-fab');
            } else {
                fab.classList.add('hidden-fab');
            }
        });

        // Smooth scroll for anchors
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</div>
