<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="get" action="<?= site_url('reports') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Jenis Periode</label>
                <select name="period_type" id="period_type" class="form-select" onchange="toggleCustom()">
                    <option value="daily" <?= $period_type === 'daily' ? 'selected' : '' ?>>Harian (Hari Ini)</option>
                    <option value="monthly" <?= $period_type === 'monthly' ? 'selected' : '' ?>>Bulanan (Bulan Ini)</option>
                    <option value="custom" <?= $period_type === 'custom' ? 'selected' : '' ?>>Kustom (Pilih Tanggal)</option>
                </select>
            </div>
            <div class="col-md-2 custom-range" style="<?= $period_type === 'custom' ? '' : 'display:none;' ?>">
                <label class="form-label small">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="<?= $date_from ?>">
            </div>
            <div class="col-md-2 custom-range" style="<?= $period_type === 'custom' ? '' : 'display:none;' ?>">
                <label class="form-label small">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control" value="<?= $date_to ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Jenis Kendaraan</label>
                <select name="vehicle_type_id" class="form-select">
                    <option value="">-- Semua --</option>
                    <?php foreach ($vehicle_types as $vt): ?>
                        <option value="<?= $vt->id ?>" <?= $vehicle_type_id == $vt->id ? 'selected' : '' ?>><?= htmlspecialchars($vt->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Tampilkan</button>
            </div>
        </form>
        <div class="mt-2">
            <a class="btn btn-sm btn-outline-success"
               href="<?= site_url('reports/export') ?>?date_from=<?= $date_from ?>&date_to=<?= $date_to ?>&vehicle_type_id=<?= $vehicle_type_id ?>">
                <i class="fa-solid fa-file-csv me-1"></i> Export CSV / Excel
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted small">Periode</div>
            <div class="fw-bold"><?= $date_from ?> s.d. <?= $date_to ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted small">Total Transaksi Selesai</div>
            <div class="value text-primary"><?= $total_transactions ?></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card"><div class="card-body">
            <div class="text-muted small">Total Pendapatan</div>
            <div class="value text-success"><?= format_rupiah($total_revenue) ?></div>
        </div></div>
    </div>
</div>

<div class="card stat-card mb-3">
    <div class="card-body">
        <h6 class="mb-3">Rekap per Jenis Kendaraan</h6>
        <div class="table-responsive">
            <table class="table table-data">
                <thead class="table-light"><tr><th>Jenis Kendaraan</th><th>Jumlah Transaksi</th><th>Total Pendapatan</th></tr></thead>
                <tbody>
                    <?php if (empty($recap)): ?>
                        <tr><td colspan="3" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($recap as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r->vehicle_type_name) ?></td>
                            <td><?= $r->total_transactions ?></td>
                            <td><?= format_rupiah($r->total_revenue) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body">
        <h6 class="mb-3">Daftar Transaksi Selesai</h6>
        <div class="table-responsive">
            <table class="table table-hover table-data">
                <thead class="table-light">
                    <tr>
                        <th>No. Polisi</th><th>Jenis</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada transaksi pada periode ini.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td><?= htmlspecialchars($t->police_number) ?></td>
                            <td><?= htmlspecialchars($t->vehicle_type_name) ?></td>
                            <td><?= $t->time_in ?></td>
                            <td><?= $t->time_out ?></td>
                            <td><?= $t->duration_hours ?> jam</td>
                            <td><?= format_rupiah($t->total_cost) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleCustom() {
    const isCustom = document.getElementById('period_type').value === 'custom';
    document.querySelectorAll('.custom-range').forEach(el => el.style.display = isCustom ? '' : 'none');
}
</script>
