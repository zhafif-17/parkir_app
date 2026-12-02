<?php
$has_active_filters = !empty($filters['police_number'])
    || !empty($filters['vehicle_type_id'])
    || !empty($filters['date_from'])
    || !empty($filters['date_to']);
?>

<div class="card stat-card mb-3">
    <div class="card-body">
        <button type="button"
                class="filter-toggle transaction-filter-toggle btn btn-outline-dark d-md-none w-100 mb-2 d-flex align-items-center"
                aria-expanded="<?= $has_active_filters ? 'true' : 'false' ?>"
                aria-controls="transactionFilterForm">
            <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>
            <span>Filter</span>
            <?php if ($has_active_filters): ?>
                <span class="badge bg-primary ms-2">Aktif</span>
            <?php endif; ?>
            <i class="fa-solid fa-chevron-down filter-chevron ms-auto" aria-hidden="true"></i>
        </button>
        <form id="transactionFilterForm" method="get" action="<?= site_url('transactions') ?>" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="police_number" class="form-control" placeholder="Nomor Polisi"
                       value="<?= htmlspecialchars($filters['police_number'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="vehicle_type_id" class="form-select">
                    <option value="">-- Semua Jenis Kendaraan --</option>
                    <?php foreach ($vehicle_types as $vt): ?>
                        <option value="<?= $vt->id ?>" <?= ($filters['vehicle_type_id'] ?? '') == $vt->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($vt->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const filterToggle = document.querySelector('.transaction-filter-toggle');
        const filterForm = document.getElementById('transactionFilterForm');
        const mobileViewport = window.matchMedia('(max-width: 767.98px)');

        let isOpen = filterToggle.getAttribute('aria-expanded') === 'true';

        function renderFilterPanel() {
            const isCollapsed = mobileViewport.matches && !isOpen;
            filterForm.hidden = isCollapsed;
            filterToggle.setAttribute('aria-expanded', String(!isCollapsed));

            if (isCollapsed && filterForm.contains(document.activeElement)) {
                filterToggle.focus();
            } else if (!mobileViewport.matches && document.activeElement === filterToggle) {
                const firstField = filterForm.querySelector('input, select, button');
                if (firstField) {
                    firstField.focus();
                }
            }
        }

        filterToggle.addEventListener('click', function () {
            isOpen = !isOpen;
            renderFilterPanel();
        });
        mobileViewport.addEventListener('change', renderFilterPanel);
        window.addEventListener('resize', renderFilterPanel);
        renderFilterPanel();
    }());
</script>

<div class="card stat-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-data">
                <thead class="table-light">
                    <tr>
                        <th>No. Polisi</th>
                        <th>Jenis</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Dicatat Oleh</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-3">Tidak ada transaksi ditemukan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($t->police_number) ?></strong></td>
                            <td><?= htmlspecialchars($t->vehicle_type_name) ?></td>
                            <td><?= $t->time_in ?></td>
                            <td><?= $t->time_out ?: '-' ?></td>
                            <td><?= $t->duration_hours ? $t->duration_hours . ' jam' : '-' ?></td>
                            <td><?= $t->total_cost !== NULL ? format_rupiah($t->total_cost) : '-' ?></td>
                            <td>
                                <?php if ($t->status === 'active'): ?>
                                    <span class="badge bg-warning text-dark">Sedang Parkir</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($t->created_by_name) ?></td>
                            <td><a href="<?= site_url('transactions/detail/' . $t->id) ?>" class="btn btn-sm btn-outline-dark">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
