<?php
/** @var string $role */
/** @var string $active_menu */
$active_menu = $active_menu ?? '';
function nav_active($menu, $active) { return $menu === $active ? 'active' : ''; }
?>
<nav id="appSidebar" class="sidebar no-print" style="width:230px;" aria-label="Navigasi utama">
    <div class="brand d-flex justify-content-between align-items-center">
        <span class="d-inline-flex align-items-center gap-2">
            <img class="sidebar-logo" src="<?= base_url('assets/images/parking-sign.png') ?>" width="36" height="36" alt="">
            Parkir
        </span>
        <button type="button" class="sidebar-close" aria-label="Tutup menu">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
    <div class="py-2">
        <a href="<?= site_url('dashboard') ?>" class="<?= nav_active('dashboard', $active_menu) ?>">
            <i class="fa-solid fa-gauge me-2"></i> Dashboard
        </a>

        <?php if ($role === 'admin'): ?>
            <a href="<?= site_url('users') ?>" class="<?= nav_active('users', $active_menu) ?>">
                <i class="fa-solid fa-user-shield me-2"></i> Akun Petugas
            </a>
            <a href="<?= site_url('vehicle-types') ?>" class="<?= nav_active('vehicle_types', $active_menu) ?>">
                <i class="fa-solid fa-motorcycle me-2"></i> Jenis & Tarif
            </a>
            <a href="<?= site_url('transactions') ?>" class="<?= nav_active('transactions', $active_menu) ?>">
                <i class="fa-solid fa-clock-rotate-left me-2"></i> Seluruh Transaksi
            </a>
            <a href="<?= site_url('reports') ?>" class="<?= nav_active('reports', $active_menu) ?>">
                <i class="fa-solid fa-chart-column me-2"></i> Laporan
            </a>
            <a href="<?= site_url('audit-log') ?>" class="<?= nav_active('audit_log', $active_menu) ?>">
                <i class="fa-solid fa-list-check me-2"></i> Audit Log
            </a>
        <?php else: ?>
            <a href="<?= site_url('vehicle-in') ?>" class="<?= nav_active('vehicle_in', $active_menu) ?>">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Kendaraan Masuk
            </a>
            <a href="<?= site_url('vehicle-out') ?>" class="<?= nav_active('vehicle_out', $active_menu) ?>">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Kendaraan Keluar
            </a>
            <a href="<?= site_url('transactions') ?>" class="<?= nav_active('transactions', $active_menu) ?>">
                <i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Transaksi
            </a>
        <?php endif; ?>

        <a href="<?= site_url('logout') ?>" class="mt-3" onclick="return confirm('Yakin ingin logout?');">
            <i class="fa-solid fa-power-off me-2"></i> Logout
        </a>
    </div>
</nav>

<div class="flex-grow-1">
    <?php
    $menu_labels = array(
        'dashboard'      => 'Dashboard',
        'users'          => 'Manajemen Akun Petugas',
        'vehicle_types'  => 'Jenis Kendaraan & Tarif',
        'vehicle_in'     => 'Kendaraan Masuk',
        'vehicle_out'    => 'Kendaraan Keluar & Pembayaran',
        'transactions'   => 'Riwayat Transaksi',
        'reports'        => 'Laporan',
        'audit_log'      => 'Audit Log',
    );
    ?>
    <div class="topbar no-print d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle btn btn-outline-dark" aria-label="Buka menu" aria-expanded="false" aria-controls="appSidebar">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
            <span class="page-title"><?= htmlspecialchars($menu_labels[$active_menu] ?? '') ?></span>
        </div>
        <div class="text-end">
            <strong><?= htmlspecialchars($this->session->userdata('full_name') ?? '') ?></strong>
            <span class="badge bg-secondary ms-1"><?= $role === 'admin' ? 'Administrator' : 'Petugas' ?></span>
        </div>
    </div>
    <div class="main-content">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success no-print"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger no-print"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
