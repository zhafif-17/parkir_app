<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_log_model extends CI_Model
{
    protected $table = 'activity_logs';

    public function __construct()
    {
        parent::__construct();
    }

    public function add($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    /**
     * Mengambil log dengan filter opsional: jenis aktivitas, tanggal, user.
     */
    public function get_logs($filters = array())
    {
        $this->db->select('activity_logs.*, users.username, users.full_name')
                  ->from($this->table)
                  ->join('users', 'users.id = activity_logs.user_id', 'left');

        if (!empty($filters['activity_type'])) {
            $this->db->where('activity_logs.activity_type', $filters['activity_type']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(activity_logs.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(activity_logs.created_at) <=', $filters['date_to']);
        }
        if (!empty($filters['user_id'])) {
            $this->db->where('activity_logs.user_id', $filters['user_id']);
        }

        $this->db->order_by('activity_logs.created_at', 'DESC');
        $this->db->limit($filters['limit'] ?? 500);

        return $this->db->get()->result();
    }
}
