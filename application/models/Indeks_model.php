<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indeks_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'indeks';
    }
    
    /**
     * Ambil semua data indeks antrian
     */
    public function get_all() {
        return $this->db->get($this->table)->result();
    }
    
    /**
     * Ambil data indeks berdasarkan ID
     */
    public function get_by_id($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
    }
    
    /**
     * Ambil data indeks berdasarkan huruf
     */
    public function get_by_huruf($huruf) {
        return $this->db->where('huruf', $huruf)->get($this->table)->row();
    }
    
    /**
     * Ambil data indeks yang aktif
     */
    public function get_active() {
        return $this->db->get($this->table)->result();
    }
    
    /**
     * Tambah data indeks baru
     */
    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update data indeks
     */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Hapus data indeks
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Cek apakah huruf sudah ada
     */
    public function huruf_exists($huruf, $exclude_id = null) {
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->where('huruf', $huruf)->count_all_results($this->table) > 0;
    }
    
    /**
     * Ambil data untuk dropdown
     */
    public function get_for_dropdown() {
        $result = $this->db->select('id, huruf, keterangan')->get($this->table)->result();
        $dropdown = array();
        foreach ($result as $row) {
            $dropdown[$row->id] = $row->huruf . ' - ' . $row->keterangan;
        }
        return $dropdown;
    }
}
