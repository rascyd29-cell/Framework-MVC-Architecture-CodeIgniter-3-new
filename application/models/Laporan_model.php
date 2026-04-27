<?php
class Laporan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // 🔥 INI YANG PENTING
    }

    public function getAll() {
        return $this->db->get('laporan')->result();
    }

    public function insert($data) {
        return $this->db->insert('laporan', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('laporan', $data);
    }

    public function delete($id) {
        return $this->db->delete('laporan', ['id' => $id]);
    }

    public function getById($id) {
        return $this->db->get_where('laporan', ['id' => $id])->row();
    }
}