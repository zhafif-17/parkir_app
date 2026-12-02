<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * parking_helper.php
 *
 * Fungsi inti perhitungan durasi dan biaya parkir.
 * Dipisah sebagai helper agar dapat diuji (unit-testable) secara independen
 * dari controller/model, dan dipakai ulang di Vehicle_out dan Reports.
 */

if (!function_exists('calculate_duration_hours')) {
    /**
     * Menghitung durasi parkir dalam jam, dibulatkan KE ATAS,
     * dengan durasi minimal 1 jam (Aturan Bisnis #4 dan #5).
     * Mendukung pergantian tanggal (Aturan Bisnis #12) karena menggunakan
     * DateTime yang menghitung selisih absolut dalam detik.
     *
     * @param string $time_in  format 'Y-m-d H:i:s'
     * @param string $time_out format 'Y-m-d H:i:s'
     * @return int jumlah jam (>= 1)
     */
    function calculate_duration_hours($time_in, $time_out)
    {
        $in  = new DateTime($time_in);
        $out = new DateTime($time_out);

        $diff_seconds = $out->getTimestamp() - $in->getTimestamp();

        if ($diff_seconds < 0) {
            // Jaga-jaga terhadap data tidak konsisten; jangan pernah negatif.
            $diff_seconds = 0;
        }

        $hours = (int) ceil($diff_seconds / 3600);

        return max(1, $hours); // minimal 1 jam
    }

    /**
     * Menghitung biaya parkir berdasarkan jumlah jam dan tarif snapshot.
     * Jam pertama dikenakan $first_rate, setiap jam berikutnya $next_rate.
     *
     * @param int   $hours
     * @param float $first_rate
     * @param float $next_rate
     * @return float
     */
    function calculate_parking_cost($hours, $first_rate, $next_rate)
    {
        $hours = max(1, (int) $hours);

        if ($hours <= 1) {
            return (float) $first_rate;
        }

        return (float) $first_rate + (($hours - 1) * (float) $next_rate);
    }

    /**
     * Format angka ke format Rupiah, contoh: 12000 -> "Rp12.000"
     *
     * @param float $amount
     * @return string
     */
    function format_rupiah($amount)
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }
}
