<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_model extends CI_Model
{
    protected $table = 'parking_transactions';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Jumlah kendaraan yang SEDANG parkir (status = active).
     * Dasar perhitungan kapasitas terisi/tersisa (Aturan Bisnis #1, #2).
     */
    public function count_active()
    {
        return (int) $this->db->where('status', 'active')->count_all_results($this->table);
    }

    /**
     * Cek apakah nomor polisi tertentu masih memiliki transaksi aktif
     * (Aturan Bisnis #3: tidak boleh ada transaksi aktif ganda).
     */
    public function has_active_transaction($police_number)
    {
        $this->db->where('police_number', $police_number);
        $this->db->where('status', 'active');
        return $this->db->get($this->table)->num_rows() > 0;
    }

    public function get($id)
    {
        return $this->db->select('parking_transactions.*, vehicle_types.name as vehicle_type_name,
                                   u1.full_name as created_by_name, u2.full_name as closed_by_name')
                         ->from($this->table)
                         ->join('vehicle_types', 'vehicle_types.id = parking_transactions.vehicle_type_id')
                         ->join('users u1', 'u1.id = parking_transactions.created_by')
                         ->join('users u2', 'u2.id = parking_transactions.closed_by', 'left')
                         ->where('parking_transactions.id', $id)
                         ->get()
                         ->row();
    }

    /**
     * Daftar kendaraan yang sedang parkir (untuk halaman "kendaraan aktif").
     */
    public function get_active_list($police_number_search = NULL)
    {
        $this->db->select('parking_transactions.*, vehicle_types.name as vehicle_type_name')
                  ->from($this->table)
                  ->join('vehicle_types', 'vehicle_types.id = parking_transactions.vehicle_type_id')
                  ->where('parking_transactions.status', 'active')
                  ->order_by('parking_transactions.time_in', 'DESC');

        if (!empty($police_number_search)) {
            $this->db->like('parking_transactions.police_number', $police_number_search);
        }

        return $this->db->get()->result();
    }

    public function get_active_by_police_number($police_number)
    {
        return $this->db->select('parking_transactions.*, vehicle_types.name as vehicle_type_name')
                         ->from($this->table)
                         ->join('vehicle_types', 'vehicle_types.id = parking_transactions.vehicle_type_id')
                         ->where('parking_transactions.police_number', $police_number)
                         ->where('parking_transactions.status', 'active')
                         ->get()
                         ->row();
    }

    /**
     * Mencatat kendaraan masuk. Tarif diambil & disalin (snapshot) dari
     * vehicle_types pada saat ini (Aturan Bisnis #6 dan #7).
     */
    public function create_entry($data)
    {
        $data['time_in'] = date('Y-m-d H:i:s');
        $data['status'] = 'active';
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Menutup transaksi saat kendaraan keluar & pembayaran selesai
     * (Aturan Bisnis #11: tidak boleh diproses ulang -> dicek di controller
     * dengan memastikan status masih 'active' sebelum update).
     */
    public function close_transaction($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->where('status', 'active'); // guard tambahan di level query
        return $this->db->update($this->table, $data);
    }

    /**
     * Riwayat transaksi dengan filter: nomor polisi, rentang tanggal, jenis kendaraan,
     * dan opsional dibatasi hanya milik petugas tertentu (untuk role petugas).
     */
    public function get_history($filters = array())
    {
        $this->db->select('parking_transactions.*, vehicle_types.name as vehicle_type_name,
                            u1.full_name as created_by_name')
                  ->from($this->table)
                  ->join('vehicle_types', 'vehicle_types.id = parking_transactions.vehicle_type_id')
                  ->join('users u1', 'u1.id = parking_transactions.created_by');

        if (!empty($filters['police_number'])) {
            $this->db->like('parking_transactions.police_number', $filters['police_number']);
        }
        if (!empty($filters['vehicle_type_id'])) {
            $this->db->where('parking_transactions.vehicle_type_id', $filters['vehicle_type_id']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(parking_transactions.time_in) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(parking_transactions.time_in) <=', $filters['date_to']);
        }
        if (!empty($filters['created_by'])) {
            $this->db->where('parking_transactions.created_by', $filters['created_by']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('parking_transactions.status', $filters['status']);
        }

        $this->db->order_by('parking_transactions.time_in', 'DESC');

        return $this->db->get()->result();
    }

    /** Jumlah kendaraan masuk pada tanggal tertentu (default hari ini). */
    public function count_entries_on_date($date = NULL)
    {
        $date = $date ?: date('Y-m-d');
        return (int) $this->db->where('DATE(time_in)', $date)->count_all_results($this->table);
    }

    /** Jumlah kendaraan keluar (selesai) pada tanggal tertentu. */
    public function count_exits_on_date($date = NULL)
    {
        $date = $date ?: date('Y-m-d');
        return (int) $this->db->where('DATE(time_out)', $date)
                               ->where('status', 'completed')
                               ->count_all_results($this->table);
    }

    /** Total pendapatan pada tanggal tertentu, dari transaksi yang selesai. */
    public function revenue_on_date($date = NULL)
    {
        $date = $date ?: date('Y-m-d');
        $row = $this->db->select_sum('total_cost')
                         ->where('DATE(time_out)', $date)
                         ->where('status', 'completed')
                         ->get($this->table)
                         ->row();
        return $row && $row->total_cost ? (float) $row->total_cost : 0.0;
    }

    /**
     * Pendapatan per tanggal dalam rentang tertentu (untuk grafik dashboard & laporan).
     * Mengembalikan array asosiatif [tanggal => total].
     */
    public function revenue_by_period($date_from, $date_to)
    {
        $rows = $this->db->select('DATE(time_out) as tgl, SUM(total_cost) as total')
                          ->where('status', 'completed')
                          ->where('DATE(time_out) >=', $date_from)
                          ->where('DATE(time_out) <=', $date_to)
                          ->group_by('DATE(time_out)')
                          ->order_by('tgl', 'ASC')
                          ->get($this->table)
                          ->result();

        $result = array();
        foreach ($rows as $r) {
            $result[$r->tgl] = (float) $r->total;
        }
        return $result;
    }

    /**
     * Rekap pendapatan & jumlah transaksi per jenis kendaraan dalam rentang tanggal.
     */
    public function recap_by_vehicle_type($date_from, $date_to)
    {
        return $this->db->select('vehicle_types.name as vehicle_type_name,
                                   COUNT(parking_transactions.id) as total_transactions,
                                   SUM(parking_transactions.total_cost) as total_revenue')
                         ->from($this->table)
                         ->join('vehicle_types', 'vehicle_types.id = parking_transactions.vehicle_type_id')
                         ->where('parking_transactions.status', 'completed')
                         ->where('DATE(parking_transactions.time_out) >=', $date_from)
                         ->where('DATE(parking_transactions.time_out) <=', $date_to)
                         ->group_by('vehicle_types.id')
                         ->order_by('vehicle_types.name', 'ASC')
                         ->get()
                         ->result();
    }

    /** Transaksi selesai dalam rentang tanggal, untuk laporan/export. */
    public function get_completed_for_report($date_from, $date_to, $vehicle_type_id = NULL)
    {
        $this->db->select('parking_transactions.*, vehicle_types.name as vehicle_type_name,
                            u1.full_name as created_by_name, u2.full_name as closed_by_name')
                  ->from($this->table)
                  ->join('vehicle_types', 'vehicle_types.id = parking_transactions.vehicle_type_id')
                  ->join('users u1', 'u1.id = parking_transactions.created_by')
                  ->join('users u2', 'u2.id = parking_transactions.closed_by', 'left')
                  ->where('parking_transactions.status', 'completed')
                  ->where('DATE(parking_transactions.time_out) >=', $date_from)
                  ->where('DATE(parking_transactions.time_out) <=', $date_to);

        if (!empty($vehicle_type_id)) {
            $this->db->where('parking_transactions.vehicle_type_id', $vehicle_type_id);
        }

        $this->db->order_by('parking_transactions.time_out', 'ASC');

        return $this->db->get()->result();
    }

    public function total_transactions_count()
    {
        return (int) $this->db->count_all_results($this->table);
    }
}
