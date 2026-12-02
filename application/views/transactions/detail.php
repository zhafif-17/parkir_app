<div class="card stat-card">
    <div class="card-body">
        <h5 class="mb-3">Detail Transaksi #<?= $trans->id ?></h5>
        <table class="table table-sm">
            <tr><th style="width:220px;">No. Polisi</th><td><strong><?= htmlspecialchars($trans->police_number) ?></strong></td></tr>
            <tr><th>Jenis Kendaraan</th><td><?= htmlspecialchars($trans->vehicle_type_name) ?></td></tr>
            <tr><th>Waktu Masuk</th><td><?= $trans->time_in ?></td></tr>
            <tr><th>Waktu Keluar</th><td><?= $trans->time_out ?: '-' ?></td></tr>
            <tr><th>Durasi</th><td><?= $trans->duration_hours ? $trans->duration_hours . ' jam' : '-' ?></td></tr>
            <tr><th>Tarif Jam Pertama (snapshot)</th><td><?= format_rupiah($trans->rate_first_hour) ?></td></tr>
            <tr><th>Tarif Jam Berikutnya (snapshot)</th><td><?= format_rupiah($trans->rate_next_hour) ?></td></tr>
            <tr><th>Total Biaya</th><td><?= $trans->total_cost !== NULL ? format_rupiah($trans->total_cost) : '-' ?></td></tr>
            <tr><th>Status</th><td>
                <?php if ($trans->status === 'active'): ?>
                    <span class="badge bg-warning text-dark">Sedang Parkir</span>
                <?php else: ?>
                    <span class="badge bg-success">Selesai</span>
                <?php endif; ?>
            </td></tr>
            <tr><th>Dicatat Oleh (Masuk)</th><td><?= htmlspecialchars($trans->created_by_name) ?></td></tr>
            <tr><th>Diproses Oleh (Keluar)</th><td><?= $trans->closed_by_name ? htmlspecialchars($trans->closed_by_name) : '-' ?></td></tr>
        </table>

        <?php if ($trans->status === 'completed'): ?>
            <a href="<?= site_url('vehicle-out/receipt/' . $trans->id) ?>" class="btn btn-outline-dark" target="_blank">
                <i class="fa-solid fa-receipt me-1"></i> Lihat Bukti Pembayaran
            </a>
        <?php endif; ?>
        <a href="<?= site_url('transactions') ?>" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

