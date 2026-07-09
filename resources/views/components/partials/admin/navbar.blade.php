<div>
    <!-- Top Navigation -->
    <header class="top-nav">
        <div class="d-flex align-items-center" style="width: 236px;">
            <div class="bg-primary rounded-2 p-1 text-white d-flex align-items-center me-2">
                <span class="material-symbols-outlined"
                    style="font-variation-settings: 'FILL' 1; font-size: 20px;">sports_soccer</span>
            </div>
            <h5 class="m-0 fw-bold text-primary" style="font-family: 'Hanken Grotesk'; letter-spacing: -0.5px;">MITRA
            </h5>
        </div>
        <div class="flex-grow-1 px-4">
            <div class="search-container">
                <span class="material-symbols-outlined">search</span>
                <input class="form-control search-input" placeholder="Cari data, transaksi, atau tim..." type="text">
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex gap-1">
                <button class="btn btn-light rounded-circle p-2" title="Notifikasi">
                    <div class="position-relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span
                            class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"
                            style="margin-top: 2px; margin-left: -2px;"></span>
                    </div>
                </button>
                <button class="btn btn-light rounded-circle p-2"><span
                        class="material-symbols-outlined">mail</span></button>
            </div>
            <div class="vr mx-2 opacity-10" style="height: 24px;"></div>
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none d-flex align-items-center gap-2 p-0 dropdown-toggle"
                    data-bs-toggle="dropdown" type="button">
                    <div class="text-end d-none d-md-block">
                        <div class="fw-bold text-dark" style="font-size: 13px; line-height: 1;">Admin Utama</div>
                        <div class="text-primary text-uppercase" style="font-size: 10px; font-weight: 700;">Superuser
                        </div>
                    </div>
                    <img class="rounded-circle border"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAxBAFcUTJNSS4im0iZ0H5_kSbfMUTro4dvY8mcA0Z9BEvMLlJnYSaKKPVImQgowIYC6OFfSO87Clx1TWw-RL_l4EsDrKi8LZmHFZ8dMJ-m6M9KQiP-eRvvbq8nC6_OX5fuZ03ss96PBYNJXNFrtkYPaYokjWSRqWLbHoc9osEYlSYPHwRn3WXnzdUg6a1bPp9GPZWBQlcMbhfFhpo_msEqH5jysWK1NoQB62L8bJX6FsQIlGJl_4E-RxaHNvMjrrL5C1hX-f-ZojBH"
                        style="width: 36px; height: 36px; object-fit: cover;">
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li class=""><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"><span
                                class="material-symbols-outlined fs-5">person</span> Profile</a></li>
                    <li class=""><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"><span
                                class="material-symbols-outlined fs-5">settings</span> Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li class="">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger logout-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="material-symbols-outlined fs-5">
                                logout
                            </span> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>
</div>
