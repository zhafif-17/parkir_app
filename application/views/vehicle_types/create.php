<div class="row">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="mb-3">Tambah Jenis Kendaraan</h5>
                <?= form_open('vehicle-types/create') ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Jenis Kendaraan</label>
                        <input type="text" name="name" class="form-control" value="<?= set_value('name') ?>" required placeholder="Contoh: Motor, Mobil, Truk">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif Jam Pertama (Rp)</label>
                        <input type="number" name="first_hour_rate" class="form-control" min="0" step="100" value="<?= set_value('first_hour_rate') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif Setiap Jam Berikutnya (Rp)</label>
                        <input type="number" name="next_hour_rate" class="form-control" min="0" step="100" value="<?= set_value('next_hour_rate') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-dark">Simpan</button>
                    <a href="<?= site_url('vehicle-types') ?>" class="btn btn-outline-secondary">Batal</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
