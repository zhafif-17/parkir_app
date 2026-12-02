<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login(); // admin maupun petugas boleh akses, bedanya hanya isi view
        $this->load->model('Transaction_model');
        $this->load->model('Setting_model');
    }

    public function index()
    {
        $capacity   = $this->Setting_model->get_capacity();
        $active     = $this->Transaction_model->count_active();

        $data = array(
            'capacity'       => $capacity,
            'active_count'   => $active,
            'remaining_slot' => max(0, $capacity - $active),
            'entries_today'  => $this->Transaction_model->count_entries_on_date(),
            'exits_today'    => $this->Transaction_model->count_exits_on_date(),
            'revenue_today'  => $this->Transaction_model->revenue_on_date(),
        );

        if ($this->role === 'admin') {
            // Grafik pendapatan 14 hari terakhir sebagai tampilan default.
            $date_to   = date('Y-m-d');
            $date_from = date('Y-m-d', strtotime('-13 days'));
            $data['chart_from']   = $date_from;
            $data['chart_to']     = $date_to;
            $data['total_trans']  = $this->Transaction_model->total_transactions_count();

            $this->load->view('templates/header', array('title' => 'Dashboard Admin', 'active_menu' => 'dashboard'));
            $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'dashboard'));
            $this->load->view('dashboard/admin', $data);
            $this->load->view('templates/footer');
        } else {
            $data['active_list'] = $this->Transaction_model->get_active_list();

            $this->load->view('templates/header', array('title' => 'Dashboard Operasional', 'active_menu' => 'dashboard'));
            $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'dashboard'));
            $this->load->view('dashboard/petugas', $data);
            $this->load->view('templates/footer');
        }
    }

    /**
     * Endpoint AJAX (JSON) untuk grafik pendapatan berdasarkan periode.
     * GET /dashboard/chart_data?from=YYYY-MM-DD&to=YYYY-MM-DD
     */
    public function chart_data()
    {
        $this->require_admin();

        $date_from = $this->input->get('from') ?: date('Y-m-d', strtotime('-13 days'));
        $date_to   = $this->input->get('to') ?: date('Y-m-d');

        $raw = $this->Transaction_model->revenue_by_period($date_from, $date_to);

        // Isi tanggal yang kosong dengan 0 agar grafik kontinu.
        $labels = array();
        $values = array();
        $period = new DatePeriod(
            new DateTime($date_from),
            new DateInterval('P1D'),
            (new DateTime($date_to))->modify('+1 day')
        );
        foreach ($period as $date) {
            $key = $date->format('Y-m-d');
            $labels[] = $date->format('d/m');
            $values[] = isset($raw[$key]) ? $raw[$key] : 0;
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode(array('labels' => $labels, 'values' => $values)));
    }
}
