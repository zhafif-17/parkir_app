<div class="row">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="mb-3">Edit Akun Petugas: <?= htmlspecialchars($user->username) ?></h5>
                <?= form_open('users/edit/' . $user->id) ?>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user->username) ?>" disabled>
                        <div class="form-text">Username tidak dapat diubah.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars(set_value('full_name', $user->full_name)) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru (opsional)</label>
                        <input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirm" class="form-control" minlength="6">
                    </div>
                    <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                    <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary">Batal</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
