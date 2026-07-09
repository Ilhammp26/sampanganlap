<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')
    <main class="main-content">
        <div class="container-fluid p-0" style="max-width: 1200px;">
            <!-- Page Header -->
            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="font-size: 0.8rem;">
                            <li class="breadcrumb-item"><a class="text-decoration-none text-secondary"
                                    href="#">Portal</a></li>
                            <li aria-current="page" class="breadcrumb-item active text-primary font-weight-bold">User
                                Management</li>
                        </ol>
                    </nav>
                    <h1 class="text-h2 m-0">Daftar Pengguna Sistem</h1>
                </div>
                <button class="btn btn-primary shadow-sm" style="gap: 8px;">
                    <span class="material-symbols-outlined">person_add</span>
                    Tambah Akun Staff
                </button>
            </div>
            <!-- Dashboard Analytics Quick Glance -->
            <div class="row g-4 mb-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="analytics-icon bg-primary-container text-primary">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">person</span>
                            </div>
                            <span class="badge badge-success d-flex align-items-center gap-1">+12% <span
                                    class="material-symbols-outlined" style="font-size: 14px;">trending_up</span></span>
                        </div>
                        <h4 class="text-label text-secondary text-uppercase fw-bold m-0"
                            style="font-size: 0.7rem; letter-spacing: 0.05em;">Total User</h4>
                        <p class="text-h3 m-0 mt-1">1,248</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="analytics-icon" style="background-color: #ffdbcb; color: #9e4300;">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">badge</span>
                            </div>
                            <span class="badge badge-success">Aktif</span>
                        </div>
                        <h4 class="text-label text-secondary text-uppercase fw-bold m-0"
                            style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Staff</h4>
                        <p class="text-h3 m-0 mt-1">42</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="analytics-icon bg-light text-secondary">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">verified_user</span>
                            </div>
                            <span class="text-label text-secondary">94%</span>
                        </div>
                        <h4 class="text-label text-secondary text-uppercase fw-bold m-0"
                            style="font-size: 0.7rem; letter-spacing: 0.05em;">Email Terverifikasi</h4>
                        <p class="text-h3 m-0 mt-1">1,172</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="analytics-icon" style="background-color: #ffdad6; color: #ba1a1a;">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">block</span>
                            </div>
                            <span class="badge badge-error">-2%</span>
                        </div>
                        <h4 class="text-label text-secondary text-uppercase fw-bold m-0"
                            style="font-size: 0.7rem; letter-spacing: 0.05em;">Akun Nonaktif</h4>
                        <p class="text-h3 m-0 mt-1">14</p>
                    </div>
                </div>
            </div>
            <!-- Filter Section -->
            <div class="card mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label class="text-label text-secondary mb-2 d-block ms-1">Cari Pengguna</label>
                        <div class="search-container">
                            <span class="material-symbols-outlined">search</span>
                            <input class="input-field" placeholder="Nama, email, atau ID..." type="text" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="text-label text-secondary mb-2 d-block ms-1">Filter Tampilan</label>
                        <select class="form-select input-field" id="role-filter">
                            <option value="all">Semua Data</option>
                            <option value="admin">Daftar Admin</option>
                            <option value="staff">Daftar Staff</option>
                            <option value="user">Daftar Pengguna</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="text-label text-secondary mb-2 d-block ms-1">Status</label>
                        <select class="form-select input-field">
                            <option>Semua Status</option>
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-light border p-2"
                            style="height: 44px; width: 44px; background-color: var(--surface-container-high);">
                            <span class="material-symbols-outlined">filter_list</span>
                        </button>
                    </div>
                </div>
            </div>
            <div id="table-container">
                <!-- Section: Admin -->
                <section class="mb-5" id="admin-section">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 rounded bg-primary-container text-primary d-flex align-items-center">
                                <span class="material-symbols-outlined">security</span>
                            </div>
                            <h3 class="text-h3 m-0">Daftar Admin</h3>
                        </div>
                        <span class="badge bg-light text-secondary border">1 Admin Terdaftar</span>
                    </div>
                    <div class="card p-0 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>NAMA ADMIN</th>
                                        <th>EMAIL</th>
                                        <th>STATUS</th>
                                        <th class="text-end">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img alt="Aditya" class="user-avatar"
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBuzfF-k8ZyOl0_e8iu_xuLX6A_g4y4JOyDVOYqNGnnjjEEs8XDXEHXc9JVdUMRTqgfx8kjP67hXqxJ8rfxLye4sA8ILmetlKk3bfbqDFrlg7m-10fzNukiLBX0PL3SwwV6qciBA-KDnWIsx2q1jvdLqUc7YkJMk5hlwCf7hd5i-Wc826APotOQWN4PyxTm0f2FDAjaNNjjEHsrFqcuwvLfgkt9nquxlS9VISaTTcckcSHRKmF-eImoV9KhpLOL2tjHHyqLHCgAXIzh" />
                                                <div>
                                                    <div class="text-label" style="font-weight: 600;">Aditya Pratama
                                                    </div>
                                                    <div
                                                        style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7;">
                                                        UID: MTR-001</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-body"
                                                style="font-size: 0.875rem;">aditya.pratama@mitra.id</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--success);"></span>
                                                <span class="text-label" style="color: var(--success);">Active</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="action-btn action-btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                            <button class="action-btn action-btn-delete"><span
                                                    class="material-symbols-outlined">delete</span></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                <!-- Section: Staff -->
                <section class="mb-5" id="staff-section">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 rounded bg-primary-container text-primary d-flex align-items-center">
                                <span class="material-symbols-outlined">badge</span>
                            </div>
                            <h3 class="text-h3 m-0">Daftar Staff</h3>
                        </div>
                        <span class="badge bg-light text-secondary border">42 Staff Terdaftar</span>
                    </div>
                    <div class="card p-0 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>NAMA STAFF</th>
                                        <th>EMAIL</th>
                                        <th>STATUS</th>
                                        <th class="text-end">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img alt="Siti" class="user-avatar"
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA8y4Wn2x4z2RWb1vWVrtgNSS4V35x-HYlaK1-aPcUdXMeeMrF5YLgQmC9DFDE0Y_PmAsI-MscCLz6Pesw1M5KmOAfIn1h2qvgFejfcDUvN821wDdDxHu5Yj9LvibhAypDJyPXFFy8g6yKeEK7_DV1hTPQXzv8QjkYc9fSU4pGy7dI1tORV3SfIXFweFvAK_qCo1Pf4ZD14HZBoaazPS0NwcR6gEQ7W3jSTBgV9LZYqsYrO7pfPsB7ijMTWLPQx8lp6aE9fuT-x-d2w" />
                                                <div>
                                                    <div class="text-label" style="font-weight: 600;">Siti Aminah</div>
                                                    <div
                                                        style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7;">
                                                        UID: MTR-014</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-body"
                                                style="font-size: 0.875rem;">siti.aminah@mitra.id</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--success);"></span>
                                                <span class="text-label" style="color: var(--success);">Active</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="action-btn action-btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                            <button class="action-btn action-btn-delete"><span
                                                    class="material-symbols-outlined">delete</span></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="user-initials">RD</div>
                                                <div>
                                                    <div class="text-label" style="font-weight: 600;">Rina Diana</div>
                                                    <div
                                                        style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7;">
                                                        UID: MTR-025</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-body"
                                                style="font-size: 0.875rem;">rina.diana@mitra.id</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--success);"></span>
                                                <span class="text-label" style="color: var(--success);">Active</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="action-btn action-btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                            <button class="action-btn action-btn-delete"><span
                                                    class="material-symbols-outlined">delete</span></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="user-initials">FS</div>
                                                <div>
                                                    <div class="text-label" style="font-weight: 600;">Fajri Setiawan
                                                    </div>
                                                    <div
                                                        style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7;">
                                                        UID: MTR-033</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-body" style="font-size: 0.875rem;">fajri.s@mitra.id</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--success);"></span>
                                                <span class="text-label" style="color: var(--success);">Active</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="action-btn action-btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                            <button class="action-btn action-btn-delete"><span
                                                    class="material-symbols-outlined">delete</span></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center p-3 border-top"
                            style="background-color: var(--surface-container-low);">
                            <div class="text-label text-secondary mb-2 mb-sm-0">Menampilkan <span
                                    class="text-on-surface fw-bold">1 - 3</span> dari <span
                                    class="text-on-surface fw-bold">42</span> Staff</div>
                            <nav>
                                <ul class="pagination pagination-sm m-0">
                                    <li class="page-item disabled"><a class="page-link" href="#"><span
                                                class="material-symbols-outlined"
                                                style="font-size: 16px;">chevron_left</span></a></li>
                                    <li class="page-item active"><a class="page-link" href="#"
                                            style="background-color: var(--primary); border-color: var(--primary);">1</a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#"><span
                                                class="material-symbols-outlined"
                                                style="font-size: 16px;">chevron_right</span></a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </section>
                <!-- Section: Users -->
                <section class="mb-5" id="user-section">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 rounded bg-surface-container text-secondary d-flex align-items-center">
                                <span class="material-symbols-outlined">group</span>
                            </div>
                            <h3 class="text-h3 m-0">Daftar Pengguna</h3>
                        </div>
                        <span class="badge bg-light text-secondary border">1,248 User Terdaftar</span>
                    </div>
                    <div class="card p-0 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>NAMA PENGGUNA</th>
                                        <th>EMAIL</th>
                                        <th>STATUS</th>
                                        <th class="text-end">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img alt="Budi" class="user-avatar"
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA5bp4WOUfhgJCB9uCwnNc_msx5HLYO3sCvm_PWMOLkmpzsZ3N9jq6aCDdDSh1lHdK1a4HzWLJpSt5BC1dr2rKyD2mRx6E9AgyWS4MzFLL_HFD82Y6r9EUbhlO6mZb3GBqbETGzkRm1AEJOz8jcL83r7vhGaXcocKvIBVCgNhfqEnFESQs8QbLuPBghdifgb5hGk1_5_1qnUr8RwdRmCWVntr4hBkSAVeLah_0Oy4A5icqSaOlsQqiRIO5_eMge5uwoO6NImDROjrQ" />
                                                <div>
                                                    <div class="text-label" style="font-weight: 600;">Budi Santoso</div>
                                                    <div
                                                        style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7;">
                                                        UID: MTR-128</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-body"
                                                style="font-size: 0.875rem;">budi.santoso@gmail.com</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--secondary); opacity: 0.5;"></span>
                                                <span class="text-label"
                                                    style="color: var(--secondary);">Inactive</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="action-btn action-btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                            <button class="action-btn action-btn-delete"><span
                                                    class="material-symbols-outlined">block</span></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="user-initials">DW</div>
                                                <div>
                                                    <div class="text-label" style="font-weight: 600;">Dedi Wijaya</div>
                                                    <div
                                                        style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7;">
                                                        UID: MTR-204</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-body"
                                                style="font-size: 0.875rem;">dedi_w@outlook.com</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--success);"></span>
                                                <span class="text-label" style="color: var(--success);">Active</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="action-btn action-btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                            <button class="action-btn action-btn-delete"><span
                                                    class="material-symbols-outlined">block</span></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="user-initials">IK</div>
                                                <div>
                                                    <div class="text-label" style="font-weight: 600;">Indah Kusuma</div>
                                                    <div
                                                        style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7;">
                                                        UID: MTR-089</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-body"
                                                style="font-size: 0.875rem;">indah.kusuma@gmail.com</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    style="width: 8px; height: 8px; border-radius: 50%; background-color: var(--success);"></span>
                                                <span class="text-label" style="color: var(--success);">Active</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="action-btn action-btn-edit"><span
                                                    class="material-symbols-outlined">edit</span></button>
                                            <button class="action-btn action-btn-delete"><span
                                                    class="material-symbols-outlined">block</span></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center p-3 border-top"
                            style="background-color: var(--surface-container-low);">
                            <div class="text-label text-secondary mb-2 mb-sm-0">Menampilkan <span
                                    class="text-on-surface fw-bold">1 - 3</span> dari <span
                                    class="text-on-surface fw-bold">1,248</span> Pengguna</div>
                            <nav>
                                <ul class="pagination pagination-sm m-0">
                                    <li class="page-item"><a class="page-link" href="#"><span
                                                class="material-symbols-outlined"
                                                style="font-size: 16px;">chevron_left</span></a></li>
                                    <li class="page-item active"><a class="page-link" href="#"
                                            style="background-color: var(--primary); border-color: var(--primary);">1</a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <li class="page-item"><a class="page-link" href="#"><span
                                                class="material-symbols-outlined"
                                                style="font-size: 16px;">chevron_right</span></a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </section>
            </div>            
        </div>
    </main>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const roleFilter = document.getElementById('role-filter');
        const container = document.getElementById('table-container');
        const adminSection = document.getElementById('admin-section');
        const staffSection = document.getElementById('staff-section');
        const userSection = document.getElementById('user-section');

        roleFilter.addEventListener('change', (e) => {
            const val = e.target.value;

            // Visual reset
            [adminSection, staffSection, userSection].forEach(sec => {
                sec.style.display = 'block';
                sec.querySelector('.card').style.borderColor = 'var(--outline-variant)';
                sec.querySelector('.card').style.backgroundColor = 'var(--surface-container-lowest)';
            });

            if (val === 'admin') {
                container.prepend(adminSection);
                adminSection.querySelector('.card').style.borderColor = 'var(--primary)';
                adminSection.querySelector('.card').style.backgroundColor = 'rgba(26, 115, 232, 0.02)';
                adminSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else if (val === 'staff') {
                container.prepend(staffSection);
                staffSection.querySelector('.card').style.borderColor = 'var(--primary)';
                staffSection.querySelector('.card').style.backgroundColor = 'rgba(26, 115, 232, 0.02)';
                staffSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else if (val === 'user') {
                container.prepend(userSection);
                userSection.querySelector('.card').style.borderColor = 'var(--primary)';
                userSection.querySelector('.card').style.backgroundColor = 'rgba(26, 115, 232, 0.02)';
                userSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                // Restore default order
                container.appendChild(adminSection);
                container.appendChild(staffSection);
                container.appendChild(userSection);
            }
        });
    </script>
</div>
