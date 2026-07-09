<div>
    <nav class="navbar navbar-expand-md fixed-top">
        <div class="container-xl px-3 px-md-4">
            <div class="d-flex align-items-center gap-4">
                <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                    <div class="bg-primary rounded-3 d-flex align-items-center justify-center p-2 text-white shadow-sm"
                        style="width: 40px; height: 40px;">
                        <span class="material-symbols-outlined fs-4"
                            style="font-variation-settings: 'FILL' 1;">sports_soccer</span>
                    </div>
                    <span class="text-primary fw-bolder fs-4 tracking-tighter"
                        style="font-family: 'Hanken Grotesk';">MITRA</span>
                </a>
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav gap-3">
                        <li class="nav-item"><a class="nav-link active" href="{{ route('beranda') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('events') }}">Event</a></li>
                        {{-- <li class="nav-item"><a class="nav-link" href="#">Booking</a></li> --}}
                        <li class="nav-item"><a class="nav-link" href="{{ route('riwayat') }}">Riwayat</a></li>
                    </ul>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link text-secondary p-2 position-relative rounded-circle hover-bg-light">
                    <span class="material-symbols-outlined" style="font-size: 22px;">notifications</span>
                    <span
                        class="position-absolute top-0 end-0 mt-2 me-2 p-1 bg-danger border border-white rounded-circle"
                        style="width: 8px; height: 8px;"></span>
                </button>
                <div class="vr mx-2 d-none d-sm-block opacity-25"></div>
                <div class="dropdown" id="profileDropdown">
                    <div aria-expanded="false" class="d-flex align-items-center gap-3 cursor-pointer avatar-wrapper"
                        data-bs-toggle="dropdown">
                        <div class="text-end d-none d-sm-block">
                            <div class="fw-bold small lh-1">Budi Santoso</div>
                            <div class="text-primary fw-bold" style="font-size: 10px; letter-spacing: 0.1em;">PRO PLAYER
                            </div>
                        </div>
                        <div class="position-relative">
                            <div class="avatar-ring">
                                <img alt="Profile" class="rounded-circle shadow-sm" height="40"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6ntQOzQH8hqiy975Is04zCun_p9797wPybFm6odQaY1dlgqEVb_9xzNe7dlYNpNH-LlSIKOiYj6uCcvjLevOBdpAvhDelLtfEKQJz9SK5XOjpn2guuJJvjRzc_MMYDeRmWOQOGpWqOtfc6dv8GtXdCCiF3aEtn_JZZftZV6wGq0gED0LXtvPvEpwlnBvYpliuJrw0xBpOuA8qMGVOhiJuilnyoThoqyfAfxdv0l-6A8Bgo5dC7Fj18AaWWNlPaMdTSaCauxKAbWgW"
                                    width="40" />
                            </div>
                            <span
                                class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle"
                                style="width: 10px; height: 10px;"></span>
                        </div>
                    </div>
                    <ul class="dropdown-menu profile-dropdown-menu">
                        <li><a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3" href="#"><span
                                    class="material-symbols-outlined text-secondary fs-5">person</span>
                                <span>Profil</span></a></li>
                        <li>
                            <hr class="dropdown-divider mx-2 opacity-50" />
                        </li>
                        <li>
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
        </div>
    </nav>
</div>
