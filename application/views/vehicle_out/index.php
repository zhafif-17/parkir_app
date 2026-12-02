<div class="card stat-card mb-3">
    <div class="card-body">
        <h5 class="mb-3">Cari Kendaraan Aktif</h5>
        <form method="get" action="<?= site_url('vehicle-out') ?>" class="d-flex gap-2">
            <input type="text" name="q" class="form-control" placeholder="Cari nomor polisi..." value="<?= htmlspecialchars($keyword ?? '') ?>">
            <button type="submit" class="btn btn-dark"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        </form>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-data">
                <thead class="table-light">
                    <tr>
                        <th>No. Polisi</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                <?= $keyword !== '' ? 'Tidak ditemukan kendaraan aktif dengan nomor polisi tersebut.' : 'Tidak ada kendaraan yang sedang parkir.' ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($results as $r): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($r->police_number) ?></strong></td>
                            <td><?= htmlspecialchars($r->vehicle_type_name) ?></td>
                            <td><?= $r->time_in ?></td>
                            <td class="text-end">
                                <a href="<?= site_url('vehicle-out/process/' . $r->id) ?>" class="btn btn-sm btn-dark">Proses Keluar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
