<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sound_request_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'sound_request';
    }
    
    /**
     * Ambil semua data sound request
     */
    public function get_all() {
        $this->db->select('s.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' s');
        $this->db->join('indeks i', 'i.id = s.indeks_antrian');
        $this->db->order_by('s.tanggal_create', 'DESC');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil data sound request berdasarkan ID
     */
    public function get_by_id($id) {
        $this->db->select('s.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' s');
        $this->db->join('indeks i', 'i.id = s.indeks_antrian');
        $this->db->where('s.id', $id);
        return $this->db->get()->row();
    }
    
    /**
     * Ambil sound request yang pending
     */
    public function get_pending() {
        $this->db->select('s.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' s');
        $this->db->join('indeks i', 'i.id = s.indeks_antrian');
        $this->db->where('s.status_play', 'pending');
        $this->db->order_by('s.tanggal_create', 'ASC');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil sound request yang sudah diputar
     */
    public function get_played() {
        $this->db->select('s.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' s');
        $this->db->join('indeks i', 'i.id = s.indeks_antrian');
        $this->db->where('s.status_play', 'played');
        $this->db->order_by('s.tanggal_create', 'DESC');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil sound request berdasarkan tanggal
     */
    public function get_by_date($tanggal) {
        $this->db->select('s.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' s');
        $this->db->join('indeks i', 'i.id = s.indeks_antrian');
        $this->db->where('DATE(s.tanggal_create)', $tanggal);
        $this->db->order_by('s.tanggal_create', 'DESC');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil sound request hari ini
     */
    public function get_today() {
        return $this->get_by_date(date('Y-m-d'));
    }
    
    /**
     * Buat sound request baru
     */
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update status sound request
     */
    public function update_status($id, $status) {
        return $this->db->where('id', $id)->update($this->table, array('status_play' => $status));
    }
    
    /**
     * Update data sound request
     */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Hapus data sound request
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Mark sound request sebagai played
     */
    public function mark_as_played($id) {
        return $this->update_status($id, 'played');
    }
    
    /**
     * Mark sound request sebagai pending
     */
    public function mark_as_pending($id) {
        return $this->update_status($id, 'pending');
    }
    
    /**
     * Hitung jumlah sound request berdasarkan status
     */
    public function count_by_status($status, $tanggal = null) {
        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }
        
        $this->db->where('DATE(tanggal_create)', $tanggal);
        $this->db->where('status_play', $status);
        return $this->db->count_all_results($this->table);
    }
    
    /**
     * Hitung total sound request hari ini
     */
    public function count_today() {
        $this->db->where('DATE(tanggal_create)', date('Y-m-d'));
        return $this->db->count_all_results($this->table);
    }
    
    /**
     * Hapus sound request lama (lebih dari 7 hari)
     */
    public function cleanup_old_requests($days = 7) {
        $this->db->where('tanggal_create <', date('Y-m-d H:i:s', strtotime("-{$days} days")));
        return $this->db->delete($this->table);
    }
    
    /**
     * Reset semua sound request hari ini menjadi pending
     */
    public function reset_today_to_pending() {
        $this->db->where('DATE(tanggal_create)', date('Y-m-d'));
        return $this->db->update($this->table, array('status_play' => 'pending'));
    }
    
    /**
     * Ambil sound request untuk antrian tertentu
     */
    public function get_by_antrian($indeks_id, $nomor_antrian, $nomor_loket) {
        $this->db->select('s.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' s');
        $this->db->join('indeks i', 'i.id = s.indeks_antrian');
        $this->db->where('s.indeks_antrian', $indeks_id);
        $this->db->where('s.nomor_antrian', $nomor_antrian);
        $this->db->where('s.nomor_loket', $nomor_loket);
        $this->db->where('DATE(s.tanggal_create)', date('Y-m-d'));
        $this->db->order_by('s.tanggal_create', 'DESC');
        return $this->db->get()->row();
    }
}
