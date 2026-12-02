<div class="row">
    <div class="col-md-7">
        <div class="card stat-card mb-3">
            <div class="card-body">
                <h5 class="mb-3">Rincian Kendaraan</h5>
                <table class="table table-sm">
                    <tr><th style="width:180px;">No. Polisi</th><td><strong><?= htmlspecialchars($trans->police_number) ?></strong></td></tr>
                    <tr><th>Jenis Kendaraan</th><td><?= htmlspecialchars($trans->vehicle_type_name) ?></td></tr>
                    <tr><th>Waktu Masuk</th><td><?= $trans->time_in ?></td></tr>
                    <tr><th>Estimasi Waktu Keluar</th><td><?= $preview_time ?> <span class="text-muted small">(dihitung ulang otomatis saat Anda menyimpan pembayaran)</span></td></tr>
                    <tr><th>Durasi</th><td><?= $preview_hours ?> jam (dibulatkan ke atas, minimal 1 jam)</td></tr>
                    <tr><th>Tarif Jam Pertama</th><td><?= format_rupiah($trans->rate_first_hour) ?></td></tr>
                    <tr><th>Tarif Jam Berikutnya</th><td><?= format_rupiah($trans->rate_next_hour) ?></td></tr>
                    <tr class="table-light"><th>Total Biaya (estimasi saat ini)</th><td><strong class="fs-5" id="costDisplay"><?= format_rupiah($preview_cost) ?></strong></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card stat-card">
            <div class="card-body">
                <h5 class="mb-3">Pembayaran</h5>
                <?= form_open('vehicle-out/pay/' . $trans->id) ?>
                    <div class="mb-3">
                        <label class="form-label">Total Biaya</label>
                        <input type="text" class="form-control" value="<?= format_rupiah($preview_cost) ?>" disabled>
                        <div class="form-text">Biaya final akan dihitung ulang berdasarkan waktu saat tombol "Selesaikan" ditekan.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Dibayar (Rp)</label>
                        <input type="number" name="amount_paid" id="amount_paid" class="form-control" min="0" step="500" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kembalian (estimasi)</label>
                        <input type="text" id="changeDisplay" class="form-control" value="Rp0" disabled>
                    </div>
                    <button type="submit" class="btn btn-dark w-100" onclick="return confirm('Selesaikan transaksi ini?');">
                        <i class="fa-solid fa-check me-1"></i> Selesaikan & Cetak Bukti
                    </button>
                    <a href="<?= site_url('vehicle-out') ?>" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
const cost = <?= (float) $preview_cost ?>;
const amountInput = document.getElementById('amount_paid');
const changeDisplay = document.getElementById('changeDisplay');
function fmtRupiah(n) {
    return 'Rp' + Math.max(0, n).toLocaleString('id-ID');
}
amountInput.addEventListener('input', function () {
    const paid = parseFloat(this.value) || 0;
    changeDisplay.value = fmtRupiah(paid - cost);
});
</script>
