<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Antrian_model extends CI_Model {  // Harus extends CI_Model

    private $table = 'antrian';

    public function __construct() {
        parent::__construct();
        $this->load->database(); // <<< ini wajib agar $this->db aktif
    }

    public function get_last_number() {
        $this->db->select_max('no_antrian');
        $query = $this->db->get($this->table);
        $row = $query->row();
        return $row ? $row->no_antrian : 0;
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function get_all() {
        $this->db->order_by('no_antrian', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['status' => $status]);
    }
}
