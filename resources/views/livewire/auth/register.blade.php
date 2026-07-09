<div>
    <main class="container-fluid p-0 overflow-hidden">
        <div class="row g-0 vh-100">
            <!-- Left Side: Registration Form -->
            <section class="col-12 col-lg-5 vh-100-scroll bg-white">
                <div class="registration-container h-100 d-flex flex-column">
                    <!-- Brand Identity -->
                    <div class="mb-5">
                        <a class="brand-logo" href="{{ route('landing') }}">MITRA</a>
                        <h1 class="text-h2 mt-4 mb-2">Buat Akun Baru</h1>
                        <p class="text-secondary small">Lengkapi data diri Anda untuk mulai mengelola lapangan dan
                            booking olahraga.</p>
                    </div>
                    <!-- Registration Form -->
                    <form wire:submit.prevent="register">
                        <div class="row g-3">
                            <!-- Full Name -->
                            <div class="col-12">
                                <label class="text-label mb-2 d-block" for="fullName">Nama Lengkap</label>
                                <div class="input-icon-wrapper">
                                    <span class="material-symbols-outlined input-icon">person</span>
                                    <input class="form-control form-control-custom" name="name" id="fullName" 
                                    wire:model="name" placeholder="Contoh: Budi Santoso" type="text" required >
                                </div>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- Email -->
                            <div class="col-12">
                                <label class="text-label mb-2 d-block" for="email">Email</label>
                                <div class="input-icon-wrapper">
                                    <span class="material-symbols-outlined input-icon">mail</span>
                                    <input class="form-control form-control-custom" name="email" id="email" 
                                    wire:model="email" 
                                        placeholder="email@example.com" type="email" required >
                                </div>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- Phone Number -->
                            <div class="col-12">
                                <label class="text-label mb-2 d-block" for="phone">Nomor Telepon</label>
                                <div class="input-icon-wrapper">
                                    <span class="material-symbols-outlined input-icon">call</span>
                                    <input class="form-control form-control-custom" name="phone" id="phone" wire:model="phone" placeholder="0812XXXXXXX"
                                        type="tel" required>
                                </div>
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- Password -->
                            <div class="col-md-6">
                                <label class="text-label mb-2 d-block" for="password">Password</label>
                                <div class="input-icon-wrapper">
                                    <span class="material-symbols-outlined input-icon">lock</span>
                                    <input class="form-control form-control-custom pe-5" name="password" id="password"
                                        placeholder="Minimal 8 karakter" type="password" wire:model="password" required >
                                    <button class="password-toggle" onclick="togglePassword('password', this)"
                                        type="button">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- Confirm Password -->
                            <div class="col-md-6">
                                <label class="text-label mb-2 d-block" for="confirmPassword">Konfirmasi</label>
                                <div class="input-icon-wrapper">
                                    <span class="material-symbols-outlined input-icon">lock_clock</span>
                                    <input class="form-control form-control-custom pe-5" name="password_confirmation" id="confirmPassword" wire:model="password_confirmation"
                                        placeholder="Masukan Password" type="password" required >
                                    <button class="password-toggle" onclick="togglePassword('confirmPassword', this)"
                                        type="button">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                    @error('password_confirmation')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <!-- Action Buttons -->
                        <div class="mt-4">
                            <button class="btn btn-primary w-100 py-3 shadow" type="submit" wire:loading.attr="disabled">
                                Daftar Sekarang
                            </button>
                            
                            <div class="divider">atau</div>
                            <button
                                class="btn btn-google w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                                <svg class="bi" height="18" viewbox="0 0 24 24" width="18">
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
                                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                        fill="#EA4335"></path>
                                </svg>
                                Daftar dengan Google
                            </button>
                        </div>
                        <!-- Footer Link -->
                        <div class="text-center mt-4">
                            <p class="text-secondary small">
                                Sudah punya akun?
                                <a class="text-primary text-decoration-none fw-bold ms-1" href="{{ route('login') }}">Masuk</a>
                            </p>
                        </div>
                    </form>
                    <div class="mt-auto pt-5 text-center">
                        <span class="text-muted" style="font-size: 10px;">© 2024 MITRA Management System. All Rights
                            Reserved.</span>
                    </div>
                </div>
            </section>
            <!-- Right Side: Cinematic Image -->
            <section class="col-lg-7 d-none d-lg-block hero-section h-100">
                {{-- <img alt="Modern outdoor football field at sunset" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxFm2Dg2cDbtkaVd7zJFO2MrPxo-PjpO24I3L60kTJKPWfPt1U-etHEqabYphtdJyfbHyOihORSJNbfaJgxQlX3wqTcR2W3fTQKoQkKtWOMm_zhKlk2Erf2aDbGhM3WPVLjAc0agHv4SBUEgMfXAIXePqpXkSx0Mxyk3VTk1NAfIpFU_xePkl_90AZzIplGcIXzmLi3lF-nAChJ5vhwgRdyJ8MyF5JUBwOl5hc82RK-1BrJwcu5IZcxy6IZLRZkVJmY5FGjDw00m5G"/> --}}
                <div class="hero-overlay">
                    <div class="max-w-xl text-white">
                        <div class="badge-ml mb-4">
                            <span class="material-symbols-outlined fs-6">auto_awesome</span>
                            Optimized by ML
                        </div>
                        <h2 class="text-h1 mb-4">Mulai Transformasi Olahraga Digital Bersama Kami</h2>
                        <p class="fs-5 opacity-75">
                            Bergabunglah dengan ribuan pengelola lapangan yang telah beralih ke manajemen pintar dan
                            tingkatkan okupansi jadwal hingga 40%.
                        </p>
                    </div>
                    <!-- Floating Card -->
                    <div class="floating-card d-flex align-items-center gap-3">
                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white"
                            style="width: 48px; height: 48px;">
                            <span class="material-symbols-outlined">trending_up</span>
                        </div>
                        <div>
                            <div class="text-white-50 small text-label">Total Bookings Today</div>
                            <div class="text-white fs-5 fw-bold">+2,480 Match</div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('.material-symbols-outlined');

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerText = 'visibility_off';
            } else {
                input.type = 'password';
                icon.innerText = 'visibility';
            }
        }
    </script>
</div>
