<div class="d-flex justify-content-end mb-3">
    <a href="<?= site_url('users/create') ?>" class="btn btn-dark btn-sm text-nowrap flex-shrink-0"><i class="fa-solid fa-plus me-1"></i> Tambah Petugas</a>
</div>

<div class="card stat-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-data">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada akun petugas.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($users as $i => $u): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($u->username) ?></td>
                            <td><?= htmlspecialchars($u->full_name) ?></td>
                            <td>
                                <?php if ($u->status === 'active'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $u->created_at ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-column flex-sm-row gap-2">
                                    <a href="<?= site_url('users/edit/' . $u->id) ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                                    <a href="<?= site_url('users/toggle_status/' . $u->id) ?>" class="btn btn-sm btn-outline-secondary"
                                       onclick="return confirm('Ubah status akun ini?');">
                                        <?= $u->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
