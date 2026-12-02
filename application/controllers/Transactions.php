<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transactions extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login(); // admin: akses seluruh transaksi; petugas: riwayat operasional miliknya
        $this->load->model('Transaction_model');
        $this->load->model('Vehicle_type_model');
    }

    public function index()
    {
        $filters = array(
            'police_number'   => $this->input->get('police_number'),
            'vehicle_type_id' => $this->input->get('vehicle_type_id'),
            'date_from'       => $this->input->get('date_from'),
            'date_to'         => $this->input->get('date_to'),
        );

        // Petugas hanya melihat riwayat transaksi yang ia catat sendiri (operasional).
        // Administrator mengakses seluruh transaksi tanpa batasan ini.
        if ($this->role === 'petugas') {
            $filters['created_by'] = $this->user_id;
        }

        $data['transactions'] = $this->Transaction_model->get_history($filters);
        $data['vehicle_types'] = $this->Vehicle_type_model->get_all();
        $data['filters'] = $filters;

        $this->load->view('templates/header', array('title' => 'Riwayat Transaksi', 'active_menu' => 'transactions'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'transactions'));
        $this->load->view('transactions/index', $data);
        $this->load->view('templates/footer');
    }

    public function detail($id)
    {
        $trans = $this->Transaction_model->get($id);
        if (!$trans) {
            show_404();
            return;
        }

        // Petugas dapat melihat transaksi yang dicatat atau diselesaikannya.
        if (
            $this->role === 'petugas'
            && $trans->created_by != $this->user_id
            && $trans->closed_by != $this->user_id
        ) {
            show_error('Anda tidak memiliki hak akses untuk melihat transaksi ini.', 403, 'Akses Ditolak');
            return;
        }

        $data['trans'] = $trans;
        $this->load->view('templates/header', array('title' => 'Detail Transaksi', 'active_menu' => 'transactions'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'transactions'));
        $this->load->view('transactions/detail', $data);
        $this->load->view('templates/footer');
    }
}
