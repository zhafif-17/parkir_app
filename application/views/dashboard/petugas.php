<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Kendaraan Aktif</div>
                <div class="value text-primary"><?= $active_count ?></div>
                <div class="text-muted small">dari kapasitas <?= $capacity ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Sisa Kapasitas</div>
                <div class="value text-success"><?= $remaining_slot ?></div>
                <div class="text-muted small">slot tersedia</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Masuk / Keluar Hari Ini</div>
                <div class="value text-info"><?= $entries_today ?> / <?= $exits_today ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="dashboard-stat-title text-muted small">Pendapatan Hari Ini</div>
                <div class="value text-warning"><?= format_rupiah($revenue_today) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="dashboard-actions d-flex gap-2 mb-3">
    <a href="<?= site_url('vehicle-in') ?>" class="btn btn-dark"><i class="fa-solid fa-right-to-bracket me-1"></i> Catat Kendaraan Masuk</a>
    <a href="<?= site_url('vehicle-out') ?>" class="btn btn-outline-dark"><i class="fa-solid fa-right-from-bracket me-1"></i> Proses Kendaraan Keluar</a>
</div>

<div class="card stat-card">
    <div class="card-body">
        <h6 class="mb-3">Kendaraan Sedang Parkir</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle table-data">
                <thead class="table-light">
                    <tr>
                        <th>No. Polisi</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($active_list)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada kendaraan yang sedang parkir.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($active_list as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row->police_number) ?></strong></td>
                            <td><?= htmlspecialchars($row->vehicle_type_name) ?></td>
                            <td><?= $row->time_in ?></td>
                            <td><a href="<?= site_url('vehicle-out/process/' . $row->id) ?>" class="btn btn-sm btn-outline-dark">Proses Keluar</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
