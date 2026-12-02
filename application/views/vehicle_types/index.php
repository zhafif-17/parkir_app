<div class="d-flex justify-content-end mb-3">
    <a href="<?= site_url('vehicle-types/create') ?>" class="btn btn-dark btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Jenis</a>
</div>

<div class="card stat-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-data">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Tarif Jam Pertama</th>
                        <th>Tarif Jam Berikutnya</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($types as $i => $t): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($t->name) ?></td>
                            <td><?= format_rupiah($t->first_hour_rate) ?></td>
                            <td><?= format_rupiah($t->next_hour_rate) ?></td>
                            <td>
                                <?php if ($t->status === 'active'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-column flex-sm-row gap-2">
                                    <a href="<?= site_url('vehicle-types/edit/' . $t->id) ?>" class="btn btn-sm btn-outline-dark">Edit Tarif</a>
                                    <a href="<?= site_url('vehicle-types/toggle_status/' . $t->id) ?>" class="btn btn-sm btn-outline-secondary"
                                       onclick="return confirm('Ubah status jenis kendaraan ini?');">
                                        <?= $t->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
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
