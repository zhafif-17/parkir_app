<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Kapasitas Terisi</div>
                <div class="value text-primary"><?= $active_count ?> / <?= $capacity ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Sisa Slot</div>
                <div class="value <?= $remaining_slot > 0 ? 'text-success' : 'text-danger' ?>"><?= $remaining_slot ?></div>
            </div>
        </div>
    </div>
</div>

<?php if ($is_full): ?>
    <div class="alert alert-danger">
        <i class="fa-solid fa-triangle-exclamation me-1"></i>
        Kapasitas parkir penuh (<?= $capacity ?> kendaraan). Kendaraan baru tidak dapat dicatat masuk sampai ada slot tersedia.
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="mb-3">Catat Kendaraan Masuk</h5>
                <?= form_open('vehicle-in/store') ?>
                    <div class="mb-3">
                        <label class="form-label">Nomor Polisi</label>
                        <input type="text" name="police_number" class="form-control text-uppercase" placeholder="Contoh: B 1234 ABC"
                               required <?= $is_full ? 'disabled' : '' ?>>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kendaraan</label>
                        <select name="vehicle_type_id" class="form-select" required <?= $is_full ? 'disabled' : '' ?>>
                            <option value="">-- Pilih Jenis Kendaraan --</option>
                            <?php foreach ($vehicle_types as $vt): ?>
                                <option value="<?= $vt->id ?>">
                                    <?= htmlspecialchars($vt->name) ?>
                                    (Jam pertama <?= format_rupiah($vt->first_hour_rate) ?>, berikutnya <?= format_rupiah($vt->next_hour_rate) ?>/jam)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu Masuk</label>
                        <input type="text" class="form-control" value="Otomatis (waktu server saat disimpan)" disabled>
                    </div>
                    <button type="submit" class="btn btn-dark" <?= $is_full ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-check me-1"></i> Simpan Kendaraan Masuk
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
