<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller
 *
 * Base controller untuk seluruh controller aplikasi.
 * Menyediakan:
 *  - Pengecekan status login (session based auth)
 *  - Pembatasan akses berdasarkan role (administrator / petugas)
 *  - Helper pencatatan activity log
 *
 * Semua pembatasan akses diterapkan di sisi BACKEND (server-side),
 * bukan hanya menyembunyikan menu di tampilan.
 */
class MY_Controller extends CI_Controller
{
    /** @var int|null */
    protected $user_id;

    /** @var string|null */
    protected $username;

    /** @var string|null */
    protected $full_name;

    /** @var string|null 'admin' | 'petugas' */
    protected $role;

    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
        $this->load->model('User_model');
        $this->load->model('Activity_log_model');

        $this->user_id   = $this->session->userdata('user_id');
        $this->username  = $this->session->userdata('username');
        $this->full_name = $this->session->userdata('full_name');
        $this->role      = $this->session->userdata('role');
    }

    /**
     * Wajib login untuk mengakses controller/method ini.
     * Dipanggil di awal constructor controller turunan.
     */
    protected function require_login()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
            exit;
        }
    }

    /**
     * Wajib login DAN memiliki salah satu role yang diizinkan.
     * Jika tidak memenuhi, tampilkan 403 (bukan hanya redirect diam-diam)
     * agar percobaan akses tidak sah dapat diaudit.
     *
     * @param string|array $roles
     */
    protected function require_role($roles)
    {
        $this->require_login();

        $roles = (array) $roles;

        if (!in_array($this->role, $roles, TRUE)) {
            $this->log_activity(
                'ACCESS_DENIED',
                "Percobaan akses tanpa hak: {$this->username} ({$this->role}) mencoba mengakses " . uri_string()
            );
            show_error('Anda tidak memiliki hak akses untuk membuka halaman ini.', 403, 'Akses Ditolak');
            exit;
        }
    }

    /**
     * Mempersingkat penulisan: hanya admin yang boleh akses.
     */
    protected function require_admin()
    {
        $this->require_role('admin');
    }

    /**
     * Mempersingkat penulisan: hanya petugas yang boleh akses.
     */
    protected function require_petugas()
    {
        $this->require_role('petugas');
    }

    /**
     * Mencatat aktivitas ke tabel activity_logs.
     *
     * @param string $type        contoh: LOGIN, LOGOUT, VEHICLE_IN, VEHICLE_OUT, TARIFF_UPDATE
     * @param string $description deskripsi human-readable
     */
    protected function log_activity($type, $description)
    {
        $this->Activity_log_model->add(array(
            'user_id'       => $this->user_id ?: NULL,
            'activity_type' => $type,
            'description'   => $description,
            'ip_address'    => $this->input->ip_address(),
        ));
    }

    /**
     * Helper standar untuk flashdata notifikasi lalu redirect.
     */
    protected function redirect_with_message($url, $type, $message)
    {
        $this->session->set_flashdata($type, $message);
        redirect($url);
        exit;
    }
}
