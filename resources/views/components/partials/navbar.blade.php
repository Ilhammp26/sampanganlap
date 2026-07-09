<div class="sticky-top bg-white shadow-sm">
    <nav class="navbar navbar-expand-lg top-nav sticky-top">
        <div class="container">
        <a class="navbar-brand fw-bold text-h3 mb-0" href="#" style="color: var(--primary); letter-spacing: -0.5px;">MITRA</a>
        <button class="navbar-toggler border-0" data-bs-target="#navbarNav" data-bs-toggle="collapse" type="button">
        <span class="material-symbols-outlined">menu</span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav gap-lg-4">
        <li class="nav-item"><a class="nav-link active text-primary" href="#">Beranda</a></li>
        <li class="nav-item"><a class="nav-link text-label" href="#jadwal">Jadwal</a></li>
        <li class="nav-item"><a class="nav-link text-label" href="#event">Event</a></li>
        <li class="nav-item"><a class="nav-link text-label" href="#faq">FAQ</a></li>
        <li class="nav-item"><a class="nav-link text-label" href="#kontak">Kontak</a></li>
        </ul>
        </div>
        <div class="d-none d-lg-block">
        {{-- <button class="btn btn-primary px-4" herf="{{ route('login') }}">Login</button> --}}
        <a href="{{ route('login') }}" class="btn btn-primary px-4">
            Login
        </a>
        </div>
        </div>
    </nav>
</div>
