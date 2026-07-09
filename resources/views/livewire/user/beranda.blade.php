<div>
    @include('components.partials.user.navbar')
    <main style="padding-top: 80px;">
        <!-- Main Content Grid -->
        <div class="container-xl py-5 px-4">
            <div class="row g-4">
                <!-- Left Side: Calendar -->
                <div class="col-lg-8">
                    <div class="card card-custom h-100 border-0">
                        <div class="card-body p-0">
                            <div
                                class="p-4 p-md-5 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-4">
                                <div>
                                    <h2 class="h4 fw-bold mb-1">Ketersediaan Lapangan</h2>
                                    <p class="text-secondary small mb-0">Pilih slot waktu untuk memulai booking baru</p>
                                </div>
                                <div class="d-flex gap-3 bg-light rounded-4 px-2 py-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle"
                                            style="width: 10px; height: 10px; background: #2e7d32;"></span>
                                        <span class="fw-bold text-secondary text-uppercase"
                                            style="font-size: 11px; letter-spacing: 0.05em;">Tersedia</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle"
                                            style="width: 10px; height: 10px; background: #ba1a1a;"></span>
                                        <span class="fw-bold text-secondary text-uppercase"
                                            style="font-size: 11px; letter-spacing: 0.05em;">Terisi</span>
                                    </div>
                                </div>
                            </div>
                            <div class="px-4 pb-5 calendar-scroll-area">
                                <div style="min-width: 680px;">
                                    <!-- Calendar Header -->
                                    <div class="d-flex align-items-center justify-content-between mb-4 px-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <h3 class="h5 fw-bold mb-0">Mei 2024</h3>
                                            <div class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1"
                                                style="font-size: 10px;">MINGGU INI</div>
                                        </div>
                                        <div class="d-flex gap-2 px-4"> 
                                            <button class="btn btn-light rounded-3 p-1 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <span class="material-symbols-outlined fs-5">chevron_left</span>
                                            </button>
                                            <button
                                                class="btn btn-light rounded-3 p-1 d-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px;">
                                                <span class="material-symbols-outlined fs-5">chevron_right</span>
                                            </button>
                                            <button
                                                class="btn btn-primary rounded-3 p-1 d-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px;"><span class="material-symbols-outlined fs-6">calendar_month</span>
                                                {{-- <span class="material-symbols-outlined fs-5">chevron_right</span> --}}
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row gx-3 mb-4 text-center">
                                        <div class="col-auto align-items-center" style="width: 60px;">
                                            {{-- <div class="text-uppercase fw-bold text-secondary opacity-50 mb-1"
                                                style="font-size: 11px;"></div> --}}
                                            {{-- <div class="text-uppercase fw-bold" style="font-size: 15px; align:center;">slot</div> --}}
                                        </div>
                                        <div class="col">
                                            <div class="text-uppercase fw-bold text-secondary opacity-50 mb-1"
                                                style="font-size: 11px;">Sen</div>
                                            <div class="fw-bold fs-5">12</div>
                                        </div>
                                        <div class="col">
                                            <div
                                                class="bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 py-2">
                                                <div class="text-uppercase fw-bold text-primary mb-1"
                                                    style="font-size: 11px;">Sel</div>
                                                <div class="fw-bold fs-5 text-primary">13</div>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="text-uppercase fw-bold text-secondary opacity-50 mb-1"
                                                style="font-size: 11px;">Rab</div>
                                            <div class="fw-bold fs-5">14</div>
                                        </div>
                                        <div class="col">
                                            <div class="text-uppercase fw-bold text-secondary opacity-50 mb-1"
                                                style="font-size: 11px;">Kam</div>
                                            <div class="fw-bold fs-5">15</div>
                                        </div>
                                        <div class="col">
                                            <div class="text-uppercase fw-bold text-secondary opacity-50 mb-1"
                                                style="font-size: 11px;">Jum</div>
                                            <div class="fw-bold fs-5">16</div>
                                        </div>
                                        <div class="col">
                                            <div class="text-uppercase fw-bold text-primary mb-1"
                                                style="font-size: 11px;">Sab</div>
                                            <div class="fw-bold fs-5 text-primary">17</div>
                                        </div>
                                        <div class="col">
                                            <div class="text-uppercase fw-bold text-primary mb-1"
                                                style="font-size: 11px;">Min</div>
                                            <div class="fw-bold fs-5 text-primary">18</div>
                                        </div>
                                    </div>
                                    <!-- Time Slots Rows -->
                                    <div class="d-flex flex-column gap-3">
                                        <!-- slot 1 -->
                                        <div class="row gx-3 align-items-center">
                                            <div class="col-auto fw-bold text-secondary opacity-75 small"
                                                style="width: 60px;">18:00 - 20.00</div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 150k')">Rp 150k</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-filled">Terisi</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 150k')">Rp 150k</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 150k')">Rp 150k</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-filled">Terisi</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 200k')">Rp 200k</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 200k')">Rp 200k</div>
                                            </div>
                                        </div>
                                        <!-- Slot 2 -->
                                        <div class="row gx-3 align-items-center">
                                            <div class="col-auto fw-bold text-secondary opacity-75 small"
                                                style="width: 60px;">20.00 - 22.00</div>
                                            <div class="col">
                                                <div class="slot-card slot-filled">Terisi</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-selected"
                                                    onclick="selectSlot(this, 'Rp 180k')">
                                                    <span>Pilihan</span>
                                                    <span class="opacity-75" style="font-size: 10px;">Rp 180k</span>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 180k')">Rp 180k</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-filled">Terisi</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 180k')">Rp 180k</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-available"
                                                    onclick="selectSlot(this, 'Rp 250k')">Rp 250k</div>
                                            </div>
                                            <div class="col">
                                                <div class="slot-card slot-filled">Terisi</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="p-4 p-md-5 pt-0 d-flex justify-content-end">
                                <button class="btn btn-primary-custom d-flex align-items-center gap-2 group">
                                    Lanjutkan Booking
                                    <span class="material-symbols-outlined fs-5">arrow_forward</span>
                                </button>
                            </div> --}}
                        </div>
                    </div>
                </div>
                <!-- Sidebar -->
                <div class="col-lg-4 d-flex flex-column gap-4">
                    <div class="card bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 shadow-sm">
                        <div class="text-uppercase fw-bold opacity-75"
                            style="font-size: 10px; letter-spacing: 0.1em;">Booking Selanjutnya</div>
                        <div class="fw-bold">Lapangan A, Besok pukul 18:00</div>
                    </div>
                    <!-- Forecast Widget -->
                    <div class="forecast-widget">
                        <img alt="Forecast"
                            src="https://lh3.googleusercontent.com/aida/ADBb0ug-_DH9KaD2gXlK9odHDnQHTez65oCiciokU_axGkKmfYYKznOzHoKzwnAMJaOER6BtW3L_aWplXgjlQSa2boztCZeTy11cCg1f8iAUqWVuiUG3OuBvnrma23I36Ey-cQH_jztEyCOQtVyiNiVbUZL7O-TUi0A9lTk9_pOzsXOHQQnjFtm7joThLIV3weGwjq7iNNpMyl8ruQTdPbSTKMyZo7Wa0yWGZxX26FXMYr6K-n3ZZb9vTk7eMeU" />
                        <div class="forecast-overlay"></div>
                        <div class="forecast-content">
                            <div class="d-flex align-items-center gap-2 mb-3"><span class="material-symbols-outlined fs-5 text-white-50"
                                    style="font-variation-settings: 'FILL' 1;">auto_awesome</span><span
                                    class="text-uppercase fw-bold tracking-widest text-white-50" style="font-size: 10px;">Intelligence
                                    Forecasting</span></div>
                            <div class="mb-4">
                                {{-- <div class="fw-bold small text-white-50 mb-2">Ramalan Cuaca per Slot</div> --}}
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="bg-white bg-opacity-10 rounded-3 p-2 border border-white border-opacity-10">
                                            <div class="small opacity-75 mb-1" style="font-size: 10px;">18.00 - 20.00</div>
                                            <div class="d-flex align-items-center gap-2">
                                            <span class="material-symbols-outlined fs-5">rainy</span>
                                            <span class="fw-bold small">Hujan</span></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bg-white bg-opacity-10 rounded-3 p-2 border border-white border-opacity-10">
                                            <div class="small opacity-75 mb-1" style="font-size: 10px;">20.00 - 22.00</div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="material-symbols-outlined fs-5">cloud</span>
                                                <span class="fw-bold small">Mendung</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="d-flex justify-content-between align-items-end">
                                <div class="flex-grow-1">
                                    <div class="fw-bold small text-white-50">Prediksi Okupansi</div>
                                    <div class="d-flex align-items-baseline gap-2"><span class="fs-3 fw-bolder">92%</span><span
                                            class="badge rounded-pill bg-white bg-opacity-25 text-uppercase fw-bold"
                                            style="font-size: 9px; padding: 2px 6px;">Sangat Tinggi</span></div>
                                </div>
                                <div class="text-end">
                                    <div class="small opacity-75 fw-medium">Saran: Slot 20:00 biasanya habis dalam 2 jam.</div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <!-- Events -->
                    <div class="card card-custom">
                        <div class="card-header bg-transparent border-bottom-0 p-4 pb-0">
                            <h3 class="h6 fw-bold mb-0">Event Mendatang</h3>
                        </div>
                        <div class="card-body p-4 d-flex flex-column gap-4">
                            <div class="cursor-pointer">
                                <div class="position-relative mb-3">
                                    <img alt="Event" class="event-card-img w-100 shadow-sm"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6ntQOzQH8hqiy975Is04zCun_p9797wPybFm6odQaY1dlgqEVb_9xzNe7dlYNpNH-LlSIKOiYj6uCcvjLevOBdpAvhDelLtfEKQJz9SK5XOjpn2guuJJvjRzc_MMYDeRmWOQOGpWqOtfc6dv8GtXdCCiF3aEtn_JZZftZV6wGq0gED0LXtvPvEpwlnBvYpliuJrw0xBpOuA8qMGVOhiJuilnyoThoqyfAfxdv0l-6A8Bgo5dC7Fj18AaWWNlPaMdTSaCauxKAbWgW" />
                                    <div class="position-absolute bottom-0 start-0 w-100 p-3 text-white"
                                        style="background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%); border-radius: 0 0 12px 12px;">
                                        <div class="small fw-bold opacity-75" style="font-size: 10px;">20 Nov 2024</div>
                                        <div class="fw-bold small">Mitra Champions League</div>
                                    </div>
                                    <span
                                        class="position-absolute top-0 start-0 m-3 badge rounded-2 bg-danger fw-bold text-uppercase"
                                        style="font-size: 9px; letter-spacing: 0.1em; background-color: #c55500 !important;">Turnamen</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2 text-secondary fw-bold"
                                        style="font-size: 11px;">
                                        <span class="material-symbols-outlined fs-6">groups</span> 8/16 Tim
                                    </div>
                                    <button
                                        class="btn btn-link text-primary p-0 fw-bold small text-decoration-none text-uppercase">Daftar</button>
                                </div>
                            </div>
                            <div class="cursor-pointer">
                                <div class="position-relative mb-3">
                                    <img alt="Event" class="event-card-img w-100 shadow-sm"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6ntQOzQH8hqiy975Is04zCun_p9797wPybFm6odQaY1dlgqEVb_9xzNe7dlYNpNH-LlSIKOiYj6uCcvjLevOBdpAvhDelLtfEKQJz9SK5XOjpn2guuJJvjRzc_MMYDeRmWOQOGpWqOtfc6dv8GtXdCCiF3aEtn_JZZftZV6wGq0gED0LXtvPvEpwlnBvYpliuJrw0xBpOuA8qMGVOhiJuilnyoThoqyfAfxdv0l-6A8Bgo5dC7Fj18AaWWNlPaMdTSaCauxKAbWgW" />
                                    <div class="position-absolute bottom-0 start-0 w-100 p-3 text-white"
                                        style="background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%); border-radius: 0 0 12px 12px;">
                                        <div class="small fw-bold opacity-75" style="font-size: 10px;">25 Nov 2024</div>
                                        <div class="fw-bold small">Fun Football Sunday</div>
                                    </div>
                                    <span
                                        class="position-absolute top-0 start-0 m-3 badge rounded-2 bg-primary fw-bold text-uppercase"
                                        style="font-size: 9px; letter-spacing: 0.1em;">Social</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2 text-secondary fw-bold"
                                        style="font-size: 11px;">
                                        <span class="material-symbols-outlined fs-6">person</span> 12/22 Pemain
                                    </div>
                                    <button
                                        class="btn btn-link text-primary p-0 fw-bold small text-decoration-none text-uppercase">Join</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('components.partials.user.footer')
    @include('components.partials.user.nav_mobile')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectSlot(element, price) {
            if (element.classList.contains('slot-filled')) return;

            // Toggle logic
            const isSelected = element.classList.contains('slot-selected');

            // Deselect all others
            document.querySelectorAll('.slot-selected').forEach(s => {
                s.classList.remove('slot-selected');
                s.classList.add('slot-available');
                const priceVal = s.getAttribute('data-price') || "Rp 150k";
                s.innerHTML = priceVal;
            });

            if (!isSelected) {
                element.classList.remove('slot-available');
                element.classList.add('slot-selected');
                element.setAttribute('data-price', price);
                element.innerHTML = `<span>Pilihan</span><span class="opacity-75" style="font-size: 10px;">${price}</span>`;
            } else {
                element.classList.remove('slot-selected');
                element.classList.add('slot-available');
                element.innerHTML = price;
            }
        }
    </script>
</div>
