<div>
    <main class="container-fluid p-0">
        <div class="row g-0 login-container">
            <!-- Left Side: Form Section -->
            <div class="col-12 col-lg-6 form-section bg-white">
                <div class="mx-auto w-100" style="max-width: 440px;">
                    <!-- Brand Logo -->
                    {{-- <div class="brand-logo" herf="{{ route('landing') }}">MITRA</div> --}}
                    <header class="mb-4">
                        <a class="brand-logo" href="{{ route('landing') }}">MITRA</a>
                        <h1 class="display-5 fw-bold mb-3">Selamat Datang</h1>
                        <p class="lead text-secondary">Masuk ke akun Anda untuk mulai mengelola jadwal dan pemesanan
                            lapangan.</p>
                    </header>
                    <form wire:submit="login">
                        <!-- Email Input -->
                        @csrf
                        @if (session()->has('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted" for="email">Email</label>
                            <input class="form-control form-control-lg" id="email" name="email" placeholder="nama@email.com" type="email" wire:model="email" required />
                        </div>
                        <!-- Password Input -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-bold text-muted mb-0" for="password">Kata
                                    Sandi</label>
                                <a class="small text-decoration-none" href="#" style="color: var(--primary);">Lupa
                                    Sandi?</a>
                            </div>
                            <div class="input-group">
                                <input class="form-control form-control-lg border-end-0" id="password" name="password"
                                    placeholder="Masukkan kata sandi"type="password" wire:model="password" required />
                                <button class="btn border border-start-0 text-muted" id="togglePassword" type="button">
                                    <span class="material-symbols-outlined" id="passwordIcon">visibility</span>
                                </button>
                            </div>
                        </div>
                        <!-- Login Button -->
                        <button class="btn btn-primary-custom w-100 mb-3" type="submit" wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                Login
                            </span>    
                            <span wire:loading>
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Memproses...
                            </span>
                        </button>
                        <!-- Divider -->
                        <div class="divider small fw-bold text-muted text-uppercase ls-wide">Atau</div>
                        <!-- Google Login -->
                        <button class="btn btn-google w-100 mb-4" type="button">
                            <svg class="w-5 h-5" height="20" viewbox="0 0 24 24" width="20">
                                <path
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                    fill="#4285F4"></path>
                                <path
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                    fill="#34A853"></path>
                                <path
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"
                                    fill="#FBBC05"></path>
                                <path
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                    fill="#EA4335"></path>
                            </svg>
                            <span>Masuk dengan Google</span>
                        </button>
                    </form>
                    <footer class="text-center">
                        <p class="text-secondary">
                            Belum punya akun?
                            <a class="fw-bold text-decoration-none" href="{{ route('register') }}" style="color: var(--primary);">
                                Daftar Sekarang
                            </a>
                        </p>
                    </footer>
                </div>
            </div>
            <!-- Right Side: Decorative Section -->
            <div class="col-lg-6 d-none d-lg-block image-section">
                <img alt="Modern outdoor football field at sunset" id="bgImage"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxFm2Dg2cDbtkaVd7zJFO2MrPxo-PjpO24I3L60kTJKPWfPt1U-etHEqabYphtdJyfbHyOihORSJNbfaJgxQlX3wqTcR2W3fTQKoQkKtWOMm_zhKlk2Erf2aDbGhM3WPVLjAc0agHv4SBUEgMfXAIXePqpXkSx0Mxyk3VTk1NAfIpFU_xePkl_90AZzIplGcIXzmLi3lF-nAChJ5vhwgRdyJ8MyF5JUBwOl5hc82RK-1BrJwcu5IZcxy6IZLRZkVJmY5FGjDw00m5G" />
                <!-- Decorative Elements -->
                <div class="decorative-circles">
                    <svg fill="none" height="200" viewbox="0 0 200 200" width="200" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="100" cy="100" r="99.5" stroke="white" stroke-dasharray="10 10"></circle>
                        <circle cx="100" cy="100" r="69.5" stroke="white" stroke-dasharray="5 5"></circle>
                    </svg>
                </div>
                <!-- Floating Brand Card -->
                <div class="glass-panel">
                    <div class="d-flex align-items-start gap-4">
                        <div class="stadium-icon-box flex-shrink-0">
                            <span class="material-symbols-outlined fs-2">stadium</span>
                        </div>
                        <div>
                            <h3 class="h4 fw-bold mb-2">Performa Maksimal, Pemesanan Tanpa Batas.</h3>
                            <p class="mb-0 text-secondary">
                                Sistem manajemen lapangan tercanggih untuk mendukung gaya hidup aktif Anda. Efisien,
                                transparan, dan terpercaya.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password Visibility Toggle
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');

        toggleBtn.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            passwordIcon.textContent = type === 'password' ? 'visibility' : 'visibility_off';
        });

        // Form Submit Interaction
        

        // Background interaction
        const bgImage = document.getElementById('bgImage');
        document.addEventListener('mousemove', (e) => {
            if (window.innerWidth >= 992) {
                const moveX = (e.clientX - window.innerWidth / 2) * 0.01;
                const moveY = (e.clientY - window.innerHeight / 2) * 0.01;
                bgImage.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
            }
        });
    </script>
</div>
