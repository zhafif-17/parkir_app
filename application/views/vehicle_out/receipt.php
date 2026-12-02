<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Bukti Pembayaran - <?= htmlspecialchars($trans->police_number) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f4f6f9; font-family: 'Inter', sans-serif; font-variant-numeric: tabular-nums; }
    button, input, select, textarea, .btn { font-family: 'Inter', sans-serif; }
    h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
    .receipt { max-width: 420px; margin: 30px auto; background: #fff; border-radius: 8px; padding: 24px; }
    .receipt hr { border-top: 1px dashed #999; }
    .row-line { display: flex; justify-content: space-between; }
    @media print { body { background: #fff; } .no-print { display: none; } }
</style>
</head>
<body>
<div class="receipt shadow-sm">
    <div class="text-center">
        <h5 class="mb-0">STRUK PARKIR KENDARAAN</h5>
        <small>Bukti Pembayaran Parkir</small>
    </div>
    <hr>
    <div class="row-line"><span>No. Transaksi</span><span>#<?= $trans->id ?></span></div>
    <div class="row-line"><span>No. Polisi</span><span><?= htmlspecialchars($trans->police_number) ?></span></div>
    <div class="row-line"><span>Jenis Kendaraan</span><span><?= htmlspecialchars($trans->vehicle_type_name) ?></span></div>
    <hr>
    <div class="row-line"><span>Waktu Masuk</span><span><?= $trans->time_in ?></span></div>
    <div class="row-line"><span>Waktu Keluar</span><span><?= $trans->time_out ?></span></div>
    <div class="row-line"><span>Durasi</span><span><?= $trans->duration_hours ?> jam</span></div>
    <hr>
    <div class="row-line"><span>Total Biaya</span><span><?= format_rupiah($trans->total_cost) ?></span></div>
    <div class="row-line"><span>Dibayar</span><span><?= format_rupiah($payment->amount_paid) ?></span></div>
    <div class="row-line"><strong>Kembalian</strong><strong><?= format_rupiah($payment->change_amount) ?></strong></div>
    <hr>
    <div class="text-center small">
        Dicatat oleh: <?= htmlspecialchars($trans->created_by_name) ?><br>
        Diproses keluar oleh: <?= htmlspecialchars($trans->closed_by_name) ?><br>
        <?= $payment->paid_at ?>
    </div>
    <hr>
    <p class="text-center small mb-0">Terima kasih telah menggunakan layanan parkir kami.</p>
</div>
<div class="text-center no-print mt-2">
    <button class="btn btn-dark btn-sm" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak</button>
    <a href="<?= site_url('transactions/detail/' . $trans->id) ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>
</body>
</html>
