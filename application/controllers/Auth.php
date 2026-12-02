<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_log_model');
    }

    /**
     * GET /login - menampilkan form login.
     * Jika sudah login, langsung arahkan ke dashboard.
     */
    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
            return;
        }
        $this->load->view('auth/login');
    }

    /**
     * POST /auth/login - proses autentikasi.
     */
    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
            return;
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('login');
            return;
        }

        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');

        $user = $this->User_model->get_by_username($username);

        // Pesan error digeneralisasi (tidak membedakan "user tidak ada" vs
        // "password salah") untuk mencegah username enumeration.
        if (!$user || !$this->User_model->verify_password($password, $user->password)) {
            $this->log_activity('LOGIN_FAILED', "Percobaan login gagal untuk username: {$username}");
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('login');
            return;
        }

        if ($user->status !== 'active') {
            $this->session->set_flashdata('error', 'Akun Anda tidak aktif. Hubungi administrator.');
            redirect('login');
            return;
        }

        $login_log_id = $this->Login_log_model->record_login($user->id, $this->input->ip_address());

        $this->session->set_userdata(array(
            'logged_in'    => TRUE,
            'user_id'      => $user->id,
            'username'     => $user->username,
            'full_name'    => $user->full_name,
            'role'         => $user->role,
            'login_log_id' => $login_log_id,
        ));

        $this->user_id = $user->id; // untuk log_activity di bawah ini
        $this->log_activity('LOGIN', "User {$user->username} ({$user->role}) berhasil login.");

        redirect('dashboard');
    }

    /**
     * Logout: catat waktu logout, hancurkan session.
     */
    public function logout()
    {
        if ($this->session->userdata('logged_in')) {
            $this->log_activity('LOGOUT', "User {$this->username} ({$this->role}) logout.");

            $login_log_id = $this->session->userdata('login_log_id');
            if ($login_log_id) {
                $this->Login_log_model->record_logout($login_log_id);
            }
        }

        $this->session->sess_destroy();
        redirect('login');
    }
}
