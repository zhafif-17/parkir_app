<?php
$has_active_filters = !empty($filters['activity_type'])
    || !empty($filters['date_from'])
    || !empty($filters['date_to']);
?>

<div class="card stat-card mb-3">
    <div class="card-body">
        <button type="button"
                class="filter-toggle audit-filter-toggle btn btn-outline-dark d-md-none w-100 mb-2 d-flex align-items-center"
                aria-expanded="<?= $has_active_filters ? 'true' : 'false' ?>"
                aria-controls="auditFilterForm">
            <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>
            <span>Filter</span>
            <?php if ($has_active_filters): ?>
                <span class="badge bg-primary ms-2">Aktif</span>
            <?php endif; ?>
            <i class="fa-solid fa-chevron-down filter-chevron ms-auto" aria-hidden="true"></i>
        </button>
        <form id="auditFilterForm" method="get" action="<?= site_url('audit-log') ?>" class="row g-2">
            <div class="col-md-3">
                <select name="activity_type" class="form-select">
                    <option value="">-- Semua Jenis Aktivitas --</option>
                    <?php foreach (['LOGIN','LOGOUT','LOGIN_FAILED','VEHICLE_IN','VEHICLE_OUT','VEHICLE_IN_REJECTED','TARIFF_UPDATE','USER_CREATE','USER_UPDATE','USER_STATUS_CHANGE','VEHICLE_TYPE_CREATE','VEHICLE_TYPE_STATUS_CHANGE','REPORT_VIEW','REPORT_EXPORT','ACCESS_DENIED'] as $type): ?>
                        <option value="<?= $type ?>" <?= ($filters['activity_type'] ?? '') === $type ? 'selected' : '' ?>><?= $type ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const filterToggle = document.querySelector('.audit-filter-toggle');
        const filterForm = document.getElementById('auditFilterForm');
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

<ul class="nav nav-tabs" id="logTabs">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#activity-tab">Aktivitas Sistem</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#login-tab">Riwayat Login/Logout</button></li>
</ul>
<div class="tab-content mt-3">
    <div class="tab-pane fade show active" id="activity-tab">
        <div class="card stat-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-data">
                        <thead class="table-light"><tr><th>Waktu</th><th>Pengguna</th><th>Jenis</th><th>Deskripsi</th><th>IP</th></tr></thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada log ditemukan.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td class="text-nowrap"><?= $log->created_at ?></td>
                                    <td><?= $log->full_name ? htmlspecialchars($log->full_name) : '-' ?></td>
                                    <td><span class="badge bg-dark"><?= $log->activity_type ?></span></td>
                                    <td><?= htmlspecialchars($log->description) ?></td>
                                    <td><?= htmlspecialchars($log->ip_address ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="login-tab">
        <div class="card stat-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-data">
                        <thead class="table-light"><tr><th>Pengguna</th><th>Role</th><th>Login</th><th>Logout</th><th>IP</th></tr></thead>
                        <tbody>
                            <?php if (empty($login_logs)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada data.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($login_logs as $ll): ?>
                                <tr>
                                    <td><?= htmlspecialchars($ll->full_name ?? '-') ?></td>
                                    <td><?= htmlspecialchars($ll->role ?? '-') ?></td>
                                    <td><?= $ll->login_time ?></td>
                                    <td><?= $ll->logout_time ?: '<span class="text-muted">masih aktif</span>' ?></td>
                                    <td><?= htmlspecialchars($ll->ip_address ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
