<div class="row">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="mb-3">Tambah Akun Petugas</h5>
                <?= form_open('users/create') ?>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= set_value('username') ?>" required>
                        <div class="form-text">Minimal 4 karakter, huruf/angka/underscore/strip.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control" value="<?= set_value('full_name') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirm" class="form-control" required minlength="6">
                    </div>
                    <button type="submit" class="btn btn-dark">Simpan</button>
                    <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary">Batal</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
