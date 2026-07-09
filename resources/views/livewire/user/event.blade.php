<div>
    @include('components.partials.user.navbar')
    <main class="container-xl py-5 px-4">
        <!-- Hero Section -->
        <header class="mt-5">
            <h1 class="display-5 fw-bold mb-3">Daftar Event</h1>
            <p class="lead text-secondary col-lg-8">
                Temukan turnamen kompetitif, fun game komunitas, dan liga sepak bola profesional di sekitarmu. Jadilah
                bagian dari ekosistem sepak bola terbaik.
            </p>
        </header>
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <aside class="col-lg-3">
                <div class="sidebar-filter">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0">Filter</h5>
                        <button class="btn btn-link btn-sm p-0 text-decoration-none fw-bold">Reset</button>
                    </div>
                    <!-- Category -->
                    <div class="mb-4">
                        <span class="filter-label">Kategori</span>
                        <div class="form-check mb-2">
                            <input checked="" class="form-check-input" id="cat1" type="checkbox" />
                            <label class="form-check-label" for="cat1">Sepak Bola</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" id="cat2" type="checkbox" />
                            <label class="form-check-label" for="cat2">Community</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" id="cat3" type="checkbox" />
                            <label class="form-check-label" for="cat3">Academy</label>
                        </div>
                    </div>
                    <!-- Event Type -->
                    <div class="mb-4">
                        <span class="filter-label">Tipe Event</span>
                        <div class="form-check mb-2">
                            <input checked="" class="form-check-input" id="type1" name="evType" type="radio" />
                            <label class="form-check-label" for="type1">Semua Tipe</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" id="type2" name="evType" type="radio" />
                            <label class="form-check-label" for="type2">Tournament</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" id="type3" name="evType" type="radio" />
                            <label class="form-check-label" for="type3">Fun Game</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" id="type4" name="evType" type="radio" />
                            <label class="form-check-label" for="type4">League</label>
                        </div>
                    </div>
                    <!-- Date Range -->
                    <div class="mb-2">
                        <span class="filter-label">Rentang Waktu</span>
                        <div class="mb-2">
                            <input class="form-control form-control-sm" placeholder="Dari" type="date" />
                        </div>
                        <div>
                            <input class="form-control form-control-sm" placeholder="Sampai" type="date" />
                        </div>
                    </div>
                </div>
            </aside>
            <!-- Event Grid -->
            <div class="col-lg-9">
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <!-- Event Card 1 -->
                    <div class="col">
                        <div class="event-card card h-100 position-relative">
                            <span class="badge-type badge-tournament">Tournament</span>
                            <img alt="Stadion GBK" class="card-img-top"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuA13kz276Hwvwu5AdtSfA8aJFEwlYDhyOYhNRDvjRGxEeQffEk4G0Y-mUvGA3sAvS85jdS2_MGSkXuJmkxiC_p6ammghKsN2KchOJOV5Kht83tlpzNCL3Grpk88TSNDqdNpDCWZ0odFJFsPTCzSseCDMkoSSZ2o_pNtpiWS_TGE4HPOk4I6fCkl4dP2dl1IFowmEJ6u2ZwJwelHEg32goi2DFE3GSHFDWL4CrQItIxP6s6bWfmM9hAlnQaFVM8h2qyjT1RtAH0AlnQK" />
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-1">Liga Mahasiswa GBK 2024</h5>
                                <div class="d-flex align-items-center text-secondary small mb-3">
                                    <span class="material-symbols-outlined fs-6 me-1">location_on</span>
                                    Stadion Utama GBK, Jakarta
                                </div>
                                <hr class="my-3 opacity-25" />
                                <div class="row g-0 align-items-center mb-4">
                                    <div class="col-7 text-secondary">
                                        <div class="d-flex align-items-center small mb-1">
                                            <span class="material-symbols-outlined fs-6 me-1">calendar_month</span>
                                            24 Nov 2024
                                        </div>
                                        <div class="d-flex align-items-center small">
                                            <span class="material-symbols-outlined fs-6 me-1">schedule</span>
                                            08:00 - 17:00
                                        </div>
                                    </div>
                                    <div class="col-5 text-end">
                                        <div class="fw-bold text-primary fs-5">Rp 500k</div>
                                        <div class="small text-secondary">/ Tim</div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between small fw-bold mb-1">
                                        <span>Pendaftaran Tim</span>
                                        <span class="text-primary">16 / 32 Tim</span>
                                    </div>
                                    <div class="progress rounded-pill">
                                        <div class="progress-bar w-50" role="progressbar"></div>
                                    </div>
                                </div>
                                <button
                                    class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                                    Daftar Sekarang
                                    <span class="material-symbols-outlined fs-6">arrow_forward</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Event Card 2 -->
                    <div class="col">
                        <div class="event-card card h-100 position-relative">
                            <span class="badge-type badge-fungame">Fun Game</span>
                            <img alt="Community Match" class="card-img-top"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAPez8dn2fiZj6oQja60I7Q5qK3xrmzawLTh5BmwvZP7JMr97knoyi_b6D5G8DrIDZetaXQzfvzpkhJBOA1wFNZ2iWRVxvq_kbp8nb0QGpL7KEcbCUc0cp25gg1tEt6Ac7q3VMrv2ffL-PblYYx6N4EJvqylmJk5XcLVRhFSNOVcaTi9sGG5fF6wuti_LNTc9aHhfYTRgWv61HOotCD0Iv5tRn5JIgGI0Cedys8hR_miyRzTk3O7aEA241PtuIrGr31A3rQSNL22LJe" />
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-1">Monday Night Football Jakarta</h5>
                                <div class="d-flex align-items-center text-secondary small mb-3">
                                    <span class="material-symbols-outlined fs-6 me-1">location_on</span>
                                    Lapangan ABC Senayan
                                </div>
                                <hr class="my-3 opacity-25" />
                                <div class="row g-0 align-items-center mb-4">
                                    <div class="col-7 text-secondary">
                                        <div class="d-flex align-items-center small mb-1">
                                            <span class="material-symbols-outlined fs-6 me-1">calendar_month</span>
                                            25 Nov 2024
                                        </div>
                                        <div class="d-flex align-items-center small">
                                            <span class="material-symbols-outlined fs-6 me-1">schedule</span>
                                            19:00 - 21:00
                                        </div>
                                    </div>
                                    <div class="col-5 text-end">
                                        <div class="fw-bold text-primary fs-5">Rp 75k</div>
                                        <div class="small text-secondary">/ Pemain</div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between small fw-bold mb-1">
                                        <span>Kuota Pemain</span>
                                        <span class="text-primary">20 / 22 Pemain</span>
                                    </div>
                                    <div class="progress rounded-pill">
                                        <div class="progress-bar w-75" role="progressbar"></div>
                                    </div>
                                </div>
                                <button
                                    class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                                    Daftar Sekarang
                                    <span class="material-symbols-outlined fs-6">arrow_forward</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Event Card 3 (Coming Soon) -->
                    <div class="col">
                        <div class="event-card card h-100 position-relative opacity-75">
                            <span class="badge-type bg-dark text-white">Coming Soon</span>
                            <img alt="Future Match" class="card-img-top grayscale"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmDP6-JjpLeeGNMtnkWhgDNwjLIQKxB4wBHUYJV_fc66ARqXrIoi9v_ZVPsKs_7b8xxuMAq7h34hZz6P3hPgI19aI5iYBVt6OfWgTCclYW8I5Xf8a2nHHb2OgrXARe3vp6nXHzm5wXI_nSlUe1iM9NecVquUmlrh7o2jYnvrhm5eSsv6o1fsUn-Fk9rjqQt30qs_2VkXmkfEoXa1XKeDe_vfY73kgTNvZQpW2CVbGu_egIqdu812YYTfy3HTF_iiA9oudXYZCZB2ln" />
                            <div class="card-body p-4">
                                <div class="mb-2">
                                    <span class="badge bg-light text-primary border border-primary-subtle fw-bold"
                                        style="font-size: 0.65rem;">
                                        <span class="material-symbols-outlined align-middle"
                                            style="font-size: 10px;">auto_awesome</span> ML PREDICTED POPULARITY
                                    </span>
                                </div>
                                <h5 class="card-title fw-bold mb-1">MITRA League Season 2</h5>
                                <div class="d-flex align-items-center text-secondary small mb-3">
                                    <span class="material-symbols-outlined fs-6 me-1">location_on</span>
                                    Jakarta International Stadium
                                </div>
                                <hr class="my-3 opacity-25" />
                                <div class="row g-0 align-items-center mb-4">
                                    <div class="col-7 text-secondary">
                                        <div class="d-flex align-items-center small mb-1">
                                            <span class="material-symbols-outlined fs-6 me-1">calendar_month</span>
                                            15 Des 2024
                                        </div>
                                        <div class="d-flex align-items-center small italic">
                                            <span class="material-symbols-outlined fs-6 me-1 text-danger">lock</span>
                                            Belum Dibuka
                                        </div>
                                    </div>
                                    <div class="col-5 text-end">
                                        <div class="fw-bold text-secondary fs-5">TBA</div>
                                        <div class="small text-secondary">Pendaftaran</div>
                                    </div>
                                </div>
                                <button
                                    class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
                                    <span class="material-symbols-outlined fs-6">notifications_active</span>
                                    Ingatkan Saya
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Event Card 4 (Hampir Penuh) -->
                    <div class="col">
                        <div class="event-card card h-100 position-relative">
                            <span class="badge-type bg-danger text-white">Hampir Penuh</span>
                            <img alt="Training Camp" class="card-img-top"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDFTWKFxscJqeHgzy6vANTTwfpa8rUrMGqhmq-sJTm6eWLJKbOWNjKPlDDDhBjbuonceXIvtz9UVTod-T-nb3E4o-Lj4UZ0djsV47vIhKu-Y0Sp0Q4UlPDgoUub_YT6Tw3AUwkRbWB2uc1cG-2kljrjx3vQxEXypA9q0OwsuiSk54PUSi1-ZT1vrDXgxFHeJzWQSPxOHjHv8afckVr6JFrA-a4ca9gTxFVSNI6Ss5al-z1VfZQMj-YenH_gnbV9_G3mtpruf8_2MAE1" />
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-1">Weekend Warriors Training Camp</h5>
                                <div class="d-flex align-items-center text-secondary small mb-3">
                                    <span class="material-symbols-outlined fs-6 me-1">location_on</span>
                                    Pro Arena Senayan
                                </div>
                                <hr class="my-3 opacity-25" />
                                <div class="row g-0 align-items-center mb-4">
                                    <div class="col-7 text-secondary">
                                        <div class="d-flex align-items-center small mb-1">
                                            <span class="material-symbols-outlined fs-6 me-1">calendar_month</span>
                                            30 Nov 2024
                                        </div>
                                        <div class="d-flex align-items-center small">
                                            <span class="material-symbols-outlined fs-6 me-1">schedule</span>
                                            16:00 - 20:00
                                        </div>
                                    </div>
                                    <div class="col-5 text-end">
                                        <div class="fw-bold text-primary fs-5">Rp 150k</div>
                                        <div class="small text-secondary">/ Pemain</div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between small fw-bold mb-1">
                                        <span>Sisa Slot</span>
                                        <span class="text-danger">2 / 20 Pemain</span>
                                    </div>
                                    <div class="progress rounded-pill">
                                        <div class="progress-bar bg-danger w-75" role="progressbar"></div>
                                    </div>
                                </div>
                                <button
                                    class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                                    Daftar Segera
                                    <span class="material-symbols-outlined fs-6">bolt</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Pagination -->
                <div class="text-center mt-5">
                    <button class="btn btn-outline-primary px-5 rounded-pill mb-3">Tampilkan Lebih Banyak</button>
                    <p class="small text-secondary">Menampilkan 4 dari 28 Event aktif</p>
                </div>
            </div>
        </div>
    </main>
    @include('components.partials.user.footer')
</div>
