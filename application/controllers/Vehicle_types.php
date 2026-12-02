<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle_types extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_admin();
        $this->load->model('Vehicle_type_model');
    }

    public function index()
    {
        $data['types'] = $this->Vehicle_type_model->get_all();

        $this->load->view('templates/header', array('title' => 'Jenis Kendaraan & Tarif', 'active_menu' => 'vehicle_types'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'vehicle_types'));
        $this->load->view('vehicle_types/index', $data);
        $this->load->view('templates/footer');
    }

    public function create()
    {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nama Jenis Kendaraan', 'required|trim|max_length[50]');
            $this->form_validation->set_rules('first_hour_rate', 'Tarif Jam Pertama', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('next_hour_rate', 'Tarif Jam Berikutnya', 'required|numeric|greater_than_equal_to[0]');

            $name = $this->input->post('name', TRUE);

            if ($this->form_validation->run() !== FALSE) {
                if ($this->Vehicle_type_model->name_exists($name)) {
                    $this->session->set_flashdata('error', 'Jenis kendaraan dengan nama tersebut sudah ada.');
                } else {
                    $id = $this->Vehicle_type_model->create(array(
                        'name'            => $name,
                        'first_hour_rate' => $this->input->post('first_hour_rate'),
                        'next_hour_rate'  => $this->input->post('next_hour_rate'),
                        'status'          => 'active',
                    ));
                    $this->log_activity('VEHICLE_TYPE_CREATE', "Admin {$this->username} menambah jenis kendaraan: {$name} (ID #{$id})");
                    $this->redirect_with_message('vehicle-types', 'success', 'Jenis kendaraan berhasil ditambahkan.');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }

        $this->load->view('templates/header', array('title' => 'Tambah Jenis Kendaraan', 'active_menu' => 'vehicle_types'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'vehicle_types'));
        $this->load->view('vehicle_types/create');
        $this->load->view('templates/footer');
    }

    public function edit($id)
    {
        $type = $this->Vehicle_type_model->get($id);
        if (!$type) {
            show_404();
            return;
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('first_hour_rate', 'Tarif Jam Pertama', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('next_hour_rate', 'Tarif Jam Berikutnya', 'required|numeric|greater_than_equal_to[0]');

            if ($this->form_validation->run() !== FALSE) {
                $old_first = $type->first_hour_rate;
                $old_next  = $type->next_hour_rate;
                $new_first = $this->input->post('first_hour_rate');
                $new_next  = $this->input->post('next_hour_rate');

                $this->Vehicle_type_model->update($id, array(
                    'first_hour_rate' => $new_first,
                    'next_hour_rate'  => $new_next,
                ));

                // Catat perubahan tarif secara eksplisit ke audit log (fitur H).
                $this->log_activity(
                    'TARIFF_UPDATE',
                    "Admin {$this->username} mengubah tarif {$type->name}: " .
                    "jam pertama Rp{$old_first} -> Rp{$new_first}, " .
                    "jam berikutnya Rp{$old_next} -> Rp{$new_next}"
                );

                $this->redirect_with_message('vehicle-types', 'success', 'Tarif berhasil diperbarui. Transaksi yang sudah berjalan tidak terpengaruh.');
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }

        $data['type'] = $type;
        $this->load->view('templates/header', array('title' => 'Edit Tarif', 'active_menu' => 'vehicle_types'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'vehicle_types'));
        $this->load->view('vehicle_types/edit', $data);
        $this->load->view('templates/footer');
    }

    public function toggle_status($id)
    {
        $type = $this->Vehicle_type_model->get($id);
        if (!$type) {
            show_404();
            return;
        }

        $new_status = ($type->status === 'active') ? 'inactive' : 'active';
        $this->Vehicle_type_model->set_status($id, $new_status);
        $this->log_activity('VEHICLE_TYPE_STATUS_CHANGE', "Admin {$this->username} mengubah status jenis kendaraan {$type->name} menjadi {$new_status}");
        $this->redirect_with_message('vehicle-types', 'success', 'Status jenis kendaraan berhasil diubah.');
    }
}
