<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle_in extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_petugas(); // fitur operasional khusus petugas
        $this->load->model('Transaction_model');
        $this->load->model('Vehicle_type_model');
        $this->load->model('Setting_model');
    }

    public function index()
    {
        $capacity = $this->Setting_model->get_capacity();
        $active   = $this->Transaction_model->count_active();

        $data = array(
            'vehicle_types'  => $this->Vehicle_type_model->get_active(),
            'capacity'       => $capacity,
            'active_count'   => $active,
            'remaining_slot' => max(0, $capacity - $active),
            'is_full'        => $active >= $capacity,
        );

        $this->load->view('templates/header', array('title' => 'Kendaraan Masuk', 'active_menu' => 'vehicle_in'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'vehicle_in'));
        $this->load->view('vehicle_in/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $this->form_validation->set_rules('police_number', 'Nomor Polisi', 'required|trim|max_length[20]|alpha_numeric_spaces');
        $this->form_validation->set_rules('vehicle_type_id', 'Jenis Kendaraan', 'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $this->redirect_with_message('vehicle-in', 'error', validation_errors());
        }

        $police_number = strtoupper(trim($this->input->post('police_number', TRUE)));
        $vehicle_type_id = $this->input->post('vehicle_type_id');

        // --- Aturan Bisnis #2: kapasitas tidak boleh terlampaui ---
        $capacity = $this->Setting_model->get_capacity();
        $active   = $this->Transaction_model->count_active();
        if ($active >= $capacity) {
            $this->log_activity('VEHICLE_IN_REJECTED', "Penolakan kendaraan masuk ({$police_number}): kapasitas penuh.");
            $this->redirect_with_message('vehicle-in', 'error', 'Kapasitas parkir penuh. Kendaraan tidak dapat masuk.');
        }

        // --- Aturan Bisnis #3: nomor polisi tidak boleh punya transaksi aktif ganda ---
        if ($this->Transaction_model->has_active_transaction($police_number)) {
            $this->redirect_with_message('vehicle-in', 'error', "Kendaraan dengan nomor polisi {$police_number} sudah tercatat sedang parkir.");
        }

        $vehicle_type = $this->Vehicle_type_model->get($vehicle_type_id);
        if (!$vehicle_type || $vehicle_type->status !== 'active') {
            $this->redirect_with_message('vehicle-in', 'error', 'Jenis kendaraan tidak valid atau tidak aktif.');
        }

        // --- Aturan Bisnis #6 & #7: tarif diambil dari master & disimpan sebagai snapshot ---
        $id = $this->Transaction_model->create_entry(array(
            'police_number'   => $police_number,
            'vehicle_type_id' => $vehicle_type->id,
            'rate_first_hour' => $vehicle_type->first_hour_rate,
            'rate_next_hour'  => $vehicle_type->next_hour_rate,
            'created_by'      => $this->user_id,
        ));

        $this->log_activity(
            'VEHICLE_IN',
            "Petugas {$this->username} mencatat kendaraan masuk: {$police_number} ({$vehicle_type->name}), transaksi #{$id}"
        );

        $this->redirect_with_message('vehicle-in', 'success', "Kendaraan {$police_number} berhasil dicatat masuk.");
    }
}
