<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    protected $table = 'users';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Cari user aktif berdasarkan username (dipakai saat login).
     * Menggunakan Query Builder -> otomatis parameterized (aman dari SQL Injection).
     */
    public function get_by_username($username)
    {
        return $this->db->get_where($this->table, array('username' => $username))->row();
    }

    public function get($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row();
    }

    public function get_all_petugas()
    {
        return $this->db->order_by('id', 'DESC')
                         ->get_where($this->table, array('role' => 'petugas'))
                         ->result();
    }

    public function username_exists($username, $exclude_id = NULL)
    {
        $this->db->where('username', $username);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }

    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }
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

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function verify_password($plain, $hash)
    {
        return password_verify($plain, $hash);
    }
}
