<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model
{
    protected $table = 'payments';

    public function __construct()
    {
        parent::__construct();
    }

    public function create($data)
    {
        $data['paid_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function get_by_transaction($transaction_id)
    {
        return $this->db->get_where($this->table, array('transaction_id' => $transaction_id))->row();
    }
}
