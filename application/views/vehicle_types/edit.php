<div class="row">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="mb-3">Edit Tarif: <?= htmlspecialchars($type->name) ?></h5>
                <div class="alert alert-info small">
                    Perubahan tarif hanya berlaku untuk transaksi <strong>baru</strong>. Transaksi yang sedang
                    berjalan tetap menggunakan tarif snapshot saat kendaraan masuk.
                </div>
                <?= form_open('vehicle-types/edit/' . $type->id) ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Jenis Kendaraan</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($type->name) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif Jam Pertama (Rp)</label>
                        <input type="number" name="first_hour_rate" class="form-control" min="0" step="100"
                               value="<?= set_value('first_hour_rate', $type->first_hour_rate) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif Setiap Jam Berikutnya (Rp)</label>
                        <input type="number" name="next_hour_rate" class="form-control" min="0" step="100"
                               value="<?= set_value('next_hour_rate', $type->next_hour_rate) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                    <a href="<?= site_url('vehicle-types') ?>" class="btn btn-outline-secondary">Batal</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
