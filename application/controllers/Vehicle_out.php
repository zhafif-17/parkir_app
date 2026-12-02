<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle_out extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('Transaction_model');
        $this->load->model('Payment_model');
    }

    /**
     * Form pencarian kendaraan aktif.
     */
    public function index()
    {
        $this->require_petugas();

        $keyword = trim((string) $this->input->get('q'));
        $data['results'] = $this->Transaction_model->get_active_list($keyword);
        $data['keyword'] = $keyword;

        $this->load->view('templates/header', array('title' => 'Kendaraan Keluar', 'active_menu' => 'vehicle_out'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'vehicle_out'));
        $this->load->view('vehicle_out/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Menampilkan rincian perhitungan durasi & biaya sebelum pembayaran.
     * (Aturan Bisnis #8: hanya transaksi berstatus active yang dapat diproses.)
     */
    public function process($id)
    {
        $this->require_petugas();

        $trans = $this->Transaction_model->get($id);

        if (!$trans) {
            show_404();
            return;
        }
        if ($trans->status !== 'active') {
            $this->redirect_with_message('vehicle-out', 'error', 'Transaksi ini sudah selesai dan tidak dapat diproses ulang.');
        }

        $now = date('Y-m-d H:i:s');
        $hours = calculate_duration_hours($trans->time_in, $now);
        $cost  = calculate_parking_cost($hours, $trans->rate_first_hour, $trans->rate_next_hour);

        $data = array(
            'trans'          => $trans,
            'preview_time'   => $now,
            'preview_hours'  => $hours,
            'preview_cost'   => $cost,
        );

        $this->load->view('templates/header', array('title' => 'Proses Pembayaran', 'active_menu' => 'vehicle_out'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'vehicle_out'));
        $this->load->view('vehicle_out/process', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Memproses pembayaran & menyelesaikan transaksi.
     */
    public function pay($id)
    {
        $this->require_petugas();

        $this->form_validation->set_rules('amount_paid', 'Jumlah Bayar', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() === FALSE) {
            $this->redirect_with_message('vehicle-out/process/' . $id, 'error', validation_errors());
        }

        $trans = $this->Transaction_model->get($id);
        if (!$trans) {
            show_404();
            return;
        }

        // --- Aturan Bisnis #8 & #11: harus aktif, tidak boleh diproses ulang ---
        if ($trans->status !== 'active') {
            $this->redirect_with_message('vehicle-out', 'error', 'Transaksi ini sudah selesai dan tidak dapat diproses ulang.');
        }

        $time_out = date('Y-m-d H:i:s');
        $hours    = calculate_duration_hours($trans->time_in, $time_out); // mendukung pergantian tanggal
        $cost     = calculate_parking_cost($hours, $trans->rate_first_hour, $trans->rate_next_hour);
        $paid     = (float) $this->input->post('amount_paid');

        // --- Aturan Bisnis #9 & #10: pembayaran harus >= total biaya ---
        if ($paid < $cost) {
            $this->redirect_with_message(
                'vehicle-out/process/' . $id,
                'error',
                'Jumlah pembayaran kurang. Total biaya: ' . format_rupiah($cost) . ', dibayar: ' . format_rupiah($paid)
            );
        }

        $change = $paid - $cost;

        // Tutup transaksi (guarded: hanya berhasil jika status masih 'active')
        $updated = $this->Transaction_model->close_transaction($id, array(
            'time_out'        => $time_out,
            'duration_hours'  => $hours,
            'total_cost'      => $cost,
            'status'          => 'completed',
            'closed_by'       => $this->user_id,
        ));

        if (!$updated) {
            // Kemungkinan race condition: transaksi sudah ditutup oleh proses lain.
            $this->redirect_with_message('vehicle-out', 'error', 'Transaksi tidak dapat diproses (mungkin sudah selesai).');
        }

        $this->Payment_model->create(array(
            'transaction_id' => $id,
            'total_cost'     => $cost,
            'amount_paid'    => $paid,
            'change_amount'  => $change,
            'processed_by'   => $this->user_id,
        ));

        $this->log_activity(
            'VEHICLE_OUT',
            "Petugas {$this->username} memproses kendaraan keluar: {$trans->police_number}, " .
            "durasi {$hours} jam, biaya " . format_rupiah($cost) . ", bayar " . format_rupiah($paid) . ", kembalian " . format_rupiah($change)
        );

        $this->session->set_flashdata('success', 'Pembayaran berhasil. Kendaraan dapat keluar.');
        redirect('vehicle-out/receipt/' . $id);
    }

    /**
     * Bukti pembayaran (view cetak).
     */
    public function receipt($id)
    {
        $this->require_role(array('admin', 'petugas'));

        $trans = $this->Transaction_model->get($id);
        if (!$trans || $trans->status !== 'completed') {
            show_404();
            return;
        }

        $data['trans']   = $trans;
        $data['payment'] = $this->Payment_model->get_by_transaction($id);

        $this->load->view('vehicle_out/receipt', $data);
    }
}
