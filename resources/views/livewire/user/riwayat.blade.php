<div>
    @include('components.partials.user.navbar')
    <main class="main-content-wrapper">
        <!-- Header Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h1 class="text-h1 mb-2">Riwayat Booking</h1>
                <p class="text-secondary text-body mb-0">Kelola dan tinjau riwayat penyewaan lapangan Anda dengan mudah.
                </p>
            </div>
        </div>
        <!-- Summary Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon icon-bg-primary">
                        <span class="material-symbols-outlined fs-3">event_note</span>
                    </div>
                    <div>
                        <div class="text-label text-secondary text-uppercase mb-1" style="letter-spacing: 0.05em;">Total
                            Booking</div>
                        <div class="text-h3 mb-0">24</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon icon-bg-success">
                        <span class="material-symbols-outlined fs-3">task_alt</span>
                    </div>
                    <div>
                        <div class="text-label text-secondary text-uppercase mb-1" style="letter-spacing: 0.05em;">
                            Selesai</div>
                        <div class="text-h3 mb-0">21</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon icon-bg-error">
                        <span class="material-symbols-outlined fs-3">block</span>
                    </div>
                    <div>
                        <div class="text-label text-secondary text-uppercase mb-1" style="letter-spacing: 0.05em;">
                            Dibatalkan</div>
                        <div class="text-h3 mb-0">3</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Table Header / Filters -->
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center gap-4 mb-4">
            <div class="btn-group filter-group" role="group">
                <input checked="" class="btn-check" id="all" name="status" type="radio" />
                <label class="btn btn-outline-primary px-4" for="all">Semua</label>
                <input class="btn-check" id="completed" name="status" type="radio" />
                <label class="btn btn-outline-primary px-4" for="completed">Selesai</label>
                <input class="btn-check" id="cancelled" name="status" type="radio" />
                <label class="btn btn-outline-primary px-4" for="cancelled">Dibatalkan</label>
            </div>
            <div class="search-container w-100">
                <span class="material-symbols-outlined">search</span>
                <input class="form-control" placeholder="Cari berdasarkan ID atau Lapangan..." type="text" />
            </div>
        </div>
        <!-- Booking Table -->
        <div class="table-wrapper mb-5 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Row 1 -->
                        <tr>
                            <td><span class="text-secondary fw-medium">#BK-00124</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Field" class="field-thumb"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCV4XcCIWN8Ls5GWpLFCk1tJ1R_RAd4I-y085NpW8ms0e2Lk0KwVXTHi8e7Y0iGDTNfZ06XIdh0tG9HTV58xXnOPAHKf9dRi9A2zzh7Wxh1uRCPhT4BYLaqZm4RNRIVEN8hTpOoY9QRJ_9gsRwPvqLyRuBo748ThI4Wy4ZX1ZYJwmMQEBa5VRgtM8mwBGkyk_Pwt2RMrQCdx-BnmJ2ZSqAEdfqJOMp1bmXZLsy0n_XCbklMCiCo5OheVd_FRcjpvVKUnjzJAPjGCQJR" />
                                    <span class="fw-bold">Stadion Utama Senayan</span>
                                </div>
                            </td>
                            <td class="text-secondary">15 Okt 2023</td>
                            <td class="text-secondary">19:00 - 21:00</td>
                            <td><span class="fw-bold text-primary">Rp 450.000</span></td>
                            <td><span class="status-pill status-pill-success">Selesai</span></td>
                            <td class="text-end">
                                <button class="btn btn-primary btn-sm px-4">Beri Ulasan</button>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr>
                            <td><span class="text-secondary fw-medium">#BK-00122</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Field" class="field-thumb"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDdjC3JKXgFykY4DQZ-LvCKAHlgdxK9eiFDzItpx2PEBKkCHZnVAyc0goB88piajVpIb25oqIIYiMhA9nWWtUDMrzA9c0KB5WSUmTX9ZDhpn6UPyh-4u4Acg2XBkDZIsQXkwM1wdq1Kf8bJXVycoQB2BSn14FNkQXmSiIR1VgtcLRQKAb0-CnGgNqyHZrXlEf3YD6XJ3q_0V5LhNaTAhL1wIRCh_h254bMJjSedKdQwMkhODwfZXDPXkVv8eQxqNa7CE04xw7jhP8rB" />
                                    <span class="fw-bold">Indo Futsal Arena</span>
                                </div>
                            </td>
                            <td class="text-secondary">12 Okt 2023</td>
                            <td class="text-secondary">17:00 - 18:00</td>
                            <td><span class="fw-bold text-primary">Rp 150.000</span></td>
                            <td><span class="status-pill status-pill-danger">Dibatalkan</span></td>
                            <td class="text-end">
                                <button class="btn btn-link text-secondary p-1">
                                    <span class="material-symbols-outlined">more_vert</span>
                                </button>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr>
                            <td><span class="text-secondary fw-medium">#BK-00119</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Field" class="field-thumb"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCBh70QTaKthR4pB2cESE9T9IUF9DWn2rHfXEZr-VXM_aXCtzZbyrXPLEwJ4_96PtvWuVqLmtYYi8R6upi7csR8HbelltH0LEM2w_jzbbddXtUkIT5ZgeGSomYwS_YTvpvS_k03x-DhQpkQ4n3cMwBaFJGhPI0MNqtv0MVoEE4FlXj17o1VmI2DFySu3urCAdB09mD4Je7sNF0R1HRe3DeFop2C810-x-6DDgKto-CduYcrZlJMhbHyHUwT5kJsnFrRfZJ5vwEtyhdw" />
                                    <span class="fw-bold">Green Turf Center</span>
                                </div>
                            </td>
                            <td class="text-secondary">08 Okt 2023</td>
                            <td class="text-secondary">20:00 - 22:00</td>
                            <td><span class="fw-bold text-primary">Rp 300.000</span></td>
                            <td><span class="status-pill status-pill-success">Selesai</span></td>
                            <td class="text-end">
                                <button class="btn btn-primary btn-sm px-4">Beri Ulasan</button>
                            </td>
                        </tr>
                        <!-- Row 4 -->
                        <tr>
                            <td><span class="text-secondary fw-medium">#BK-00115</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img alt="Field" class="field-thumb"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuButKmM7Wey_tBs-OQWKtoYFTdthRZZ1LnuSpnBozYQ9wmPZiIB6g11u5brzod0DgE0VJXvU-QP2nCnRJObh_frCBU3-terZPalm4vKG_3kyVworkvbHWEqiQhXmYeMiRMDLDIJU7HxNYWGGzYje6HSt8N5RBz6uw6T6H92j2x9n1qhTkFBsFAfWJtacTyDzZ57F40NHMDy09J5YUAPxBo5Nwfn-tt8wgyK0PR_x37Xhbs5VyXmEb99qtkYtqzIhcrSyYLn4KtHLO3z" />
                                    <span class="fw-bold">Premier Sport Hub</span>
                                </div>
                            </td>
                            <td class="text-secondary">05 Okt 2023</td>
                            <td class="text-secondary">15:00 - 17:00</td>
                            <td><span class="fw-bold text-primary">Rp 400.000</span></td>
                            <td><span class="status-pill status-pill-success">Selesai</span></td>
                            <td class="text-end">
                                <button class="btn btn-primary btn-sm px-4">Beri Ulasan</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Table Footer -->
            <div
                class="bg-light border-top px-4 py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                <span class="text-secondary small fw-medium">Menampilkan 1-4 dari 24 riwayat</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_left</span></a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#"><span
                                    class="material-symbols-outlined fs-6">chevron_right</span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
    @include('components.partials.user.footer')
</div>
