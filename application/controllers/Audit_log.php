<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_log extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_admin();
        $this->load->model('Login_log_model');
    }

    public function index()
    {
        $filters = array(
            'activity_type' => $this->input->get('activity_type'),
            'date_from'     => $this->input->get('date_from'),
            'date_to'       => $this->input->get('date_to'),
        );

        $data['logs']    = $this->Activity_log_model->get_logs($filters);
        $data['filters'] = $filters;
        $data['login_logs'] = $this->Login_log_model->get_logs(array(
            'date_from' => $filters['date_from'],
            'date_to'   => $filters['date_to'],
        ));

        $this->load->view('templates/header', array('title' => 'Audit Log', 'active_menu' => 'audit_log'));
        $this->load->view('templates/sidebar', array('role' => $this->role, 'active_menu' => 'audit_log'));
        $this->load->view('audit_log/index', $data);
        $this->load->view('templates/footer');
    }
}
