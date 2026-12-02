<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_log_model extends CI_Model
{
    protected $table = 'login_logs';

    public function __construct()
    {
        parent::__construct();
    }

    public function record_login($user_id, $ip_address)
    {
        $this->db->insert($this->table, array(
            'user_id'    => $user_id,
            'login_time' => date('Y-m-d H:i:s'),
            'ip_address' => $ip_address,
        ));
        return $this->db->insert_id();
    }

    public function record_logout($log_id)
    {
        return $this->db->where('id', $log_id)->update($this->table, array(
            'logout_time' => date('Y-m-d H:i:s'),
        ));
    }

    public function get_logs($filters = array())
    {
        $this->db->select('login_logs.*, users.username, users.full_name, users.role')
                  ->from($this->table)
                  ->join('users', 'users.id = login_logs.user_id', 'left');

        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(login_logs.login_time) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(login_logs.login_time) <=', $filters['date_to']);
        }
        if (!empty($filters['user_id'])) {
            $this->db->where('login_logs.user_id', $filters['user_id']);
        }

        $this->db->order_by('login_logs.login_time', 'DESC');
        $this->db->limit($filters['limit'] ?? 500);

        return $this->db->get()->result();
    }
}
