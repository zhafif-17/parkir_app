<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle_type_model extends CI_Model
{
    protected $table = 'vehicle_types';

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all()
    {
        return $this->db->order_by('name', 'ASC')->get($this->table)->result();
    }

    public function get_active()
    {
        return $this->db->where('status', 'active')
                         ->order_by('name', 'ASC')
                         ->get($this->table)
                         ->result();
    }

    public function get($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row();
    }

    public function name_exists($name, $exclude_id = NULL)
    {
        $this->db->where('name', $name);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function set_status($id, $status)
    {
        return $this->db->where('id', $id)->update($this->table, array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
    }
}
