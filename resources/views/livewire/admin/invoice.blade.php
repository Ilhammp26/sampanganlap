<div>
    @include('components.partials.admin.navbar')
    @include('components.partials.admin.sidebar')    
    <main class="main-content">
        <!-- Page Header -->
        <div class="row align-items-center mb-5 gy-3">
            <div class="col-md">
                <h1 class="h2 fw-bold mb-1">Digital Invoices</h1>
                <p class="text-muted mb-0">Financial oversight and automated billing management for all facilities.</p>
            </div>
            <div class="col-md-auto">
                <div class="d-flex gap-2">
                    <button class="btn btn-white border bg-white rounded-3 d-flex align-items-center gap-2 px-3 py-2">
                        <span class="material-symbols-outlined fs-5">calendar_month</span>
                        <span class="fw-bold">Last 30 Days</span>
                        <span class="material-symbols-outlined fs-5">expand_more</span>
                    </button>
                    <button class="btn btn-primary-custom d-flex align-items-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined fs-5">add_circle</span>
                        Create Invoice
                    </button>
                </div>
            </div>
        </div>
        <!-- Summary Metrics -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="summary-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="icon-circle"
                            style="background-color: var(--primary-container); color: var(--primary);">
                            <span class="material-symbols-outlined fs-3">receipt</span>
                        </div>
                        <span
                            class="badge rounded-pill bg-success-subtle text-success border border-success-subtle py-1 px-2 d-flex align-items-center gap-1">
                            +12% <span class="material-symbols-outlined" style="font-size: 10px;">trending_up</span>
                        </span>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em;">Total
                        Invoices</p>
                    <h2 class="mb-0 fw-bold">1,284</h2>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="icon-circle" style="background-color: #e8f5e9; color: var(--success);">
                            <span class="material-symbols-outlined fs-3">payments</span>
                        </div>
                        <span
                            class="badge rounded-pill bg-success-subtle text-success border border-success-subtle py-1 px-2 d-flex align-items-center gap-1">
                            +8.4% <span class="material-symbols-outlined" style="font-size: 10px;">trending_up</span>
                        </span>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em;">Total Paid
                    </p>
                    <h2 class="mb-0 fw-bold">$142,500</h2>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="icon-circle" style="background-color: #fffde7; color: var(--warning);">
                            <span class="material-symbols-outlined fs-3">pending_actions</span>
                        </div>
                        <span
                            class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle py-1 px-2 d-flex align-items-center gap-1">
                            -2.1% <span class="material-symbols-outlined" style="font-size: 10px;">trending_down</span>
                        </span>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em;">Pending
                        Payment</p>
                    <h2 class="mb-0 fw-bold">$24,180</h2>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="summary-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="icon-circle" style="background-color: #ffebee; color: var(--error);">
                            <span class="material-symbols-outlined fs-3">error_outline</span>
                        </div>
                        <span
                            class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle py-1 px-2 d-flex align-items-center gap-1">
                            +5% <span class="material-symbols-outlined" style="font-size: 10px;">trending_up</span>
                        </span>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.05em;">Overdue
                        Invoices</p>
                    <h2 class="mb-0 fw-bold">14</h2>
                </div>
            </div>
        </div>
        <!-- Table Section -->
        <div class="table-container mb-5">
            <div class="p-4 bg-white border-bottom">
                <div class="row align-items-center gy-3">
                    <div class="col-lg">
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <div class="input-group" style="max-width: 320px;">
                                <span class="input-group-text bg-white border-end-0"><span
                                        class="material-symbols-outlined text-muted fs-5">search</span></span>
                                <input class="form-control border-start-0 ps-0 fs-7 shadow-none"
                                    placeholder="Search by Client, ID..." type="text" />
                            </div>
                            <div class="btn-group p-1 bg-light rounded-pill">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 py-1">All</button>
                                <button
                                    class="btn btn-sm btn-link text-muted text-decoration-none rounded-pill px-3 py-1">Paid</button>
                                <button
                                    class="btn btn-sm btn-link text-muted text-decoration-none rounded-pill px-3 py-1">Pending</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-auto text-end">
                        <div class="d-flex gap-2 justify-content-lg-end">
                            <button
                                class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 px-3 border-light-subtle">
                                <span class="material-symbols-outlined fs-6">file_download</span> CSV Export
                            </button>
                            <button
                                class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 px-3 border-light-subtle">
                                <span class="material-symbols-outlined fs-6">filter_list</span> Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Invoice ID</th>
                            <th>Customer</th>
                            <th>Issue Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-primary">#INV-8821</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                        style="width: 36px; height: 36px; font-size: 11px;">JD</div>
                                    <div>
                                        <div class="fw-bold">Jordan Davies</div>
                                        <div class="text-muted" style="font-size: 11px;">jdavies@example.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">Oct 24, 2023</td>
                            <td class="fw-bold">$450.00</td>
                            <td>
                                <span class="badge-custom" style="background-color: #e8f5e9; color: var(--success);">
                                    <span class="material-symbols-outlined fs-6"
                                        style="font-variation-settings: 'FILL' 1;">circle</span> Paid
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-link text-dark p-1 border-0"><span
                                        class="material-symbols-outlined">more_horiz</span></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-primary">#INV-8822</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                        style="width: 36px; height: 36px; font-size: 11px;">AS</div>
                                    <div>
                                        <div class="fw-bold">Alice Sterling</div>
                                        <div class="text-muted" style="font-size: 11px;">alice.s@mail.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">Oct 25, 2023</td>
                            <td class="fw-bold">$1,200.00</td>
                            <td>
                                <span class="badge-custom" style="background-color: #fffde7; color: var(--warning);">
                                    <span class="material-symbols-outlined fs-6"
                                        style="font-variation-settings: 'FILL' 1;">circle</span> Pending
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-link text-dark p-1 border-0"><span
                                        class="material-symbols-outlined">more_horiz</span></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4"><span class="fw-bold text-primary">#INV-8823</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light text-muted rounded-circle d-flex align-items-center justify-content-center fw-bold border"
                                        style="width: 36px; height: 36px; font-size: 11px;">RB</div>
                                    <div>
                                        <div class="fw-bold">Robert Brown</div>
                                        <div class="text-muted" style="font-size: 11px;">rbrown@web.com</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">Oct 20, 2023</td>
                            <td class="fw-bold">$85.00</td>
                            <td>
                                <span class="badge-custom" style="background-color: #ffebee; color: var(--error);">
                                    <span class="material-symbols-outlined fs-6"
                                        style="font-variation-settings: 'FILL' 1;">circle</span> Overdue
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-link text-dark p-1 border-0"><span
                                        class="material-symbols-outlined">more_horiz</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center">
                <p class="small text-muted mb-0">Showing <strong>1 - 3</strong> of 1,284 invoices</p>
                <nav>
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item disabled"><a class="page-link border-0 rounded-2 bg-transparent"
                                href="#"><span class="material-symbols-outlined fs-6">chevron_left</span></a></li>
                        <li class="page-item active"><a class="page-link border-0 rounded-2 px-3" href="#">1</a></li>
                        <li class="page-item"><a class="page-link border-0 rounded-2 px-3 bg-transparent text-dark"
                                href="#">2</a></li>
                        <li class="page-item"><a class="page-link border-0 rounded-2 bg-transparent text-dark"
                                href="#"><span class="material-symbols-outlined fs-6">chevron_right</span></a></li>
                    </ul>
                </nav>
            </div>
        </div>
        <!-- Analytics Dashboard Row -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="summary-card h-100 bg-white border-0 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h5 class="fw-bold mb-1">Revenue Forecast</h5>
                            <p class="text-muted small mb-0">Predictive analysis based on historical seasonal data.</p>
                        </div>
                        <div
                            class="bg-primary-subtle text-primary px-3 py-1 rounded-pill d-flex align-items-center gap-2 small fw-bold border border-primary-subtle">
                            <span class="material-symbols-outlined fs-6">psychology</span> ML Insights
                        </div>
                    </div>
                    <div class="chart-frame">
                        <div class="chart-bar" style="height: 45%;"><span class="bar-label">JUL</span></div>
                        <div class="chart-bar" style="height: 60%;"><span class="bar-label">AUG</span></div>
                        <div class="chart-bar" style="height: 52%;"><span class="bar-label">SEP</span></div>
                        <div class="chart-bar" style="height: 70%;"><span class="bar-label">OCT</span></div>
                        <div class="chart-bar forecast" style="height: 85%;"><span
                                class="bar-label fw-bold text-primary">NOV (P)</span></div>
                        <div class="chart-bar forecast" style="height: 92%;"><span
                                class="bar-label fw-bold text-primary">DEC (P)</span></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="summary-card h-100 border-0 shadow-sm">
                    <h5 class="fw-bold mb-4">Key Insights</h5>
                    <div class="d-grid gap-3">
                        <div class="d-flex gap-3 p-3 rounded-3"
                            style="background-color: #e8f5e9; border: 1px solid #c8e6c9;">
                            <span class="material-symbols-outlined text-success">verified</span>
                            <div>
                                <p class="fw-bold small mb-1">94% Confidence</p>
                                <p class="text-muted mb-0" style="font-size: 11px;">The ML model suggests a high
                                    probability of meeting Nov targets.</p>
                            </div>
                        </div>
                        <div class="d-flex gap-3 p-3 rounded-3"
                            style="background-color: #e3f2fd; border: 1px solid #bbdefb;">
                            <span class="material-symbols-outlined text-primary">lightbulb</span>
                            <div>
                                <p class="fw-bold small mb-1">Payment Optimization</p>
                                <p class="text-muted mb-0" style="font-size: 11px;">Smart reminders could reduce
                                    "Pending" status by 15%.</p>
                            </div>
                        </div>
                        <div class="d-flex gap-3 p-3 rounded-3 border" style="background-color: #fafafa;">
                            <span class="material-symbols-outlined text-muted">trending_up</span>
                            <div>
                                <p class="fw-bold small mb-1">Growth Opportunity</p>
                                <p class="text-muted mb-0" style="font-size: 11px;">Indoor field demand is trending up
                                    20% compared to Q3.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-outline-primary w-100 rounded-pill fw-bold py-2 fs-7">Open Full ML
                            Report</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
