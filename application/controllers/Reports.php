<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_admin();
        $this->load->model('Transaction_model');
        $this->load->model('Vehicle_type_model');
    }

    public function index()
    {
        $period_type = $this->input->get('period_type') ?: 'daily';
        $vehicle_type_id = $this->input->get('vehicle_type_id');

        list($date_from, $date_to) = $this->resolve_period($period_type);

        $data['period_type']     = $period_type;
        $data['date_from']       = $this->input->get('date_from') ?: $date_from;
        $data['date_to']         = $this->input->get('date_to') ?: $date_to;
        $data['vehicle_type_id'] = $vehicle_type_id;
        $data['vehicle_types']   = $this->Vehicle_type_model->get_all();

        $data['transactions'] = $this->Transaction_model->get_completed_for_report($data['date_from'], $data['date_to'], $vehicle_type_id);
        $data['recap']        = $this->Transaction_model->recap_by_vehicle_type($data['date_from'], $data['date_to']);

        $total_revenue = 0;
        foreach ($data['transactions'] as $t) {
            $total_revenue += (float) $t->total_cost;
        }
        $data['total_revenue']     = $total_revenue;
        $data['total_transactions'] = count($data['transactions']);

        $this->log_activity('REPORT_VIEW', "Admin {$this->username} melihat laporan periode {$data['date_from']} s.d. {$data['date_to']}");

        $this->load->view('templates/header', array('title' => 'Laporan', 'active_menu' => 'reports'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'reports'));
        $this->load->view('reports/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Export laporan ke CSV (dapat dibuka langsung oleh Microsoft Excel).
     */
    public function export()
    {
        $date_from = $this->input->get('date_from') ?: date('Y-m-01');
        $date_to   = $this->input->get('date_to') ?: date('Y-m-d');
        $vehicle_type_id = $this->input->get('vehicle_type_id');

        $transactions = $this->Transaction_model->get_completed_for_report($date_from, $date_to, $vehicle_type_id);

        $filename = 'laporan_parkir_' . $date_from . '_sd_' . $date_to . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fputs($out, "\xEF\xBB\xBF"); // BOM agar karakter Excel terbaca benar

        fputcsv($out, array('No', 'No. Polisi', 'Jenis Kendaraan', 'Waktu Masuk', 'Waktu Keluar', 'Durasi (jam)', 'Total Biaya', 'Dicatat Oleh', 'Diproses Keluar Oleh'));

        $no = 1;
        foreach ($transactions as $t) {
            fputcsv($out, array(
                $no++,
                $t->police_number,
                $t->vehicle_type_name,
                $t->time_in,
                $t->time_out,
                $t->duration_hours,
                $t->total_cost,
                $t->created_by_name,
                $t->closed_by_name,
            ));
        }

        fclose($out);

        $this->log_activity('REPORT_EXPORT', "Admin {$this->username} mengekspor laporan periode {$date_from} s.d. {$date_to} (CSV)");
        exit;
    }

    /**
     * Menentukan rentang tanggal default berdasarkan jenis periode.
     */
    private function resolve_period($period_type)
    {
        switch ($period_type) {
            case 'monthly':
                return array(date('Y-m-01'), date('Y-m-t'));
            case 'custom':
                return array(
                    $this->input->get('date_from') ?: date('Y-m-d'),
                    $this->input->get('date_to') ?: date('Y-m-d'),
                );
            case 'daily':
            default:
                return array(date('Y-m-d'), date('Y-m-d'));
        }
    }
}
