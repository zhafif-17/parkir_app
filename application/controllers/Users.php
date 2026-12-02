<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_admin(); // Seluruh method di controller ini khusus admin
    }

    public function index()
    {
        $data['users'] = $this->User_model->get_all_petugas();

        $this->load->view('templates/header', array('title' => 'Manajemen Petugas', 'active_menu' => 'users'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'users'));
        $this->load->view('users/index', $data);
        $this->load->view('templates/footer');
    }

    public function create()
    {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|max_length[50]|alpha_dash');
            $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required|trim|max_length[100]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');

            $username = $this->input->post('username', TRUE);

            if ($this->form_validation->run() !== FALSE) {
                if ($this->User_model->username_exists($username)) {
                    $this->session->set_flashdata('error', 'Username sudah digunakan.');
                } else {
                    $id = $this->User_model->create(array(
                        'username'  => $username,
                        'password'  => $this->input->post('password'),
                        'full_name' => $this->input->post('full_name', TRUE),
                        'role'      => 'petugas',
                        'status'    => 'active',
                    ));
                    $this->log_activity('USER_CREATE', "Admin {$this->username} membuat akun petugas baru: {$username} (ID #{$id})");
                    $this->redirect_with_message('users', 'success', 'Akun petugas berhasil ditambahkan.');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }

        $this->load->view('templates/header', array('title' => 'Tambah Petugas', 'active_menu' => 'users'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'users'));
        $this->load->view('users/create');
        $this->load->view('templates/footer');
    }

    public function edit($id)
    {
        $user = $this->User_model->get($id);
        if (!$user || $user->role !== 'petugas') {
            show_404();
            return;
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required|trim|max_length[100]');

            $new_password = $this->input->post('password');
            if (!empty($new_password)) {
                $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
                $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'matches[password]');
            }

            if ($this->form_validation->run() !== FALSE) {
                $update = array('full_name' => $this->input->post('full_name', TRUE));
                if (!empty($new_password)) {
                    $update['password'] = $new_password;
                }
                $this->User_model->update($id, $update);
                $this->log_activity('USER_UPDATE', "Admin {$this->username} memperbarui akun petugas: {$user->username} (ID #{$id})");
                $this->redirect_with_message('users', 'success', 'Data petugas berhasil diperbarui.');
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
        }

        $data['user'] = $user;
        $this->load->view('templates/header', array('title' => 'Edit Petugas', 'active_menu' => 'users'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'users'));
        $this->load->view('users/edit', $data);
        $this->load->view('templates/footer');
    }

    public function toggle_status($id)
    {
        $user = $this->User_model->get($id);
        if (!$user || $user->role !== 'petugas') {
            show_404();
            return;
        }

        $new_status = ($user->status === 'active') ? 'inactive' : 'active';
        $this->User_model->set_status($id, $new_status);
        $this->log_activity('USER_STATUS_CHANGE', "Admin {$this->username} mengubah status petugas {$user->username} menjadi {$new_status}");
        $this->redirect_with_message('users', 'success', 'Status akun petugas berhasil diubah.');
    }
}
