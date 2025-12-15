<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Antrian_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'id_antrian';
    }
    
    /**
     * Ambil semua data antrian
     */
    public function get_all() {
        $this->db->select('a.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->order_by('a.tanggal_waktu', 'DESC');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil data antrian berdasarkan ID
     */
    public function get_by_id($id) {
        $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('a.id', $id);
        return $this->db->get()->row();
    }
    
    /**
     * Ambil antrian berdasarkan tanggal
     */
    public function get_by_date($tanggal) {
        $this->db->select('a.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('DATE(a.tanggal_waktu)', $tanggal);
        $this->db->order_by('a.indeks_antrian, a.nomor_antrian');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil antrian yang sedang menunggu hari ini
     */
    public function get_waiting_today() {
        $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('DATE(a.tanggal_waktu)', date('Y-m-d'));
        $this->db->where('a.status_panggil', 'menunggu');
        $this->db->order_by('a.indeks_antrian, a.nomor_antrian');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil antrian yang sedang dipanggil hari ini
     */
    public function get_called_today() {
        $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('DATE(a.tanggal_waktu)', date('Y-m-d'));
        $this->db->where('a.status_panggil', 'dipanggil');
        $this->db->order_by('a.jam_panggil', 'DESC');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil antrian yang sudah selesai hari ini
     */
    public function get_completed_today() {
        $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('DATE(a.tanggal_waktu)', date('Y-m-d'));
        $this->db->where('a.status_panggil', 'selesai');
        $this->db->order_by('a.jam_panggil', 'DESC');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil antrian berdasarkan indeks dan tanggal
     */
    public function get_by_indeks_date($indeks_id, $tanggal) {
        $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('a.indeks_antrian', $indeks_id);
        $this->db->where('DATE(a.tanggal_waktu)', $tanggal);
        $this->db->order_by('a.nomor_antrian');
        return $this->db->get()->result();
    }
    
    /**
     * Ambil nomor antrian berikutnya untuk indeks tertentu
     */
    public function get_next_number($indeks_id, $tanggal) {
        $this->db->select('MAX(nomor_antrian) as max_nomor');
        $this->db->from($this->table);
        $this->db->where('indeks_antrian', $indeks_id);
        $this->db->where('DATE(tanggal_waktu)', $tanggal);
        $result = $this->db->get()->row();
        
        return ($result && $result->max_nomor) ? $result->max_nomor + 1 : 1;
    }
    
    /**
     * Buat antrian baru
     */
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update status antrian
     */
    public function update_status($id, $status, $jam_panggil = null) {
        $data = array('status_panggil' => $status);
        if ($jam_panggil) {
            $data['jam_panggil'] = $jam_panggil;
        }
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Update data antrian
     */
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    /**
     * Hapus data antrian
     */
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Hitung jumlah antrian berdasarkan status
     */
    public function count_by_status($status, $tanggal = null) {
        try {
            if (!$tanggal) {
                $tanggal = date('Y-m-d');
            }
            
            $this->db->where('DATE(tanggal_waktu)', $tanggal);
            $this->db->where('status_panggil', $status);
            return $this->db->count_all_results($this->table);
        } catch (Exception $e) {
            log_message('error', 'Error counting by status: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Hitung jumlah antrian per indeks hari ini
     */
    public function count_by_indeks_today() {
        $this->db->select('i.huruf, COUNT(a.id) as jumlah');
        $this->db->from('indeks i');
        $this->db->join($this->table . ' a', 'i.id = a.indeks_antrian AND DATE(a.tanggal_waktu) = CURDATE()', 'left');
        $this->db->group_by('i.id, i.huruf');
        $this->db->order_by('i.huruf');
        return $this->db->get()->result();
    }
    
    /**
     * Reset antrian hari ini
     */
    public function reset_today() {
        $this->db->where('DATE(tanggal_waktu)', date('Y-m-d'));
        $this->db->where('status_panggil !=', 'selesai');
        return $this->db->update($this->table, array('status_panggil' => 'selesai'));
    }
    
    /**
     * Cek apakah nomor antrian sudah ada
     */
    public function number_exists($indeks_id, $nomor, $tanggal) {
        return $this->db->where('indeks_antrian', $indeks_id)
                        ->where('nomor_antrian', $nomor)
                        ->where('DATE(tanggal_waktu)', $tanggal)
                        ->count_all_results($this->table) > 0;
    }
    
    /**
     * Hitung jumlah loket aktif (total loket yang tersedia)
     */
    public function count_active_lokets($tanggal = null) {
        // Ambil dari site setting
        $CI =& get_instance();
        if (isset($CI->site_setting_model)) {
            return $CI->site_setting_model->get_jumlah_loket();
        }
        return 8; // Default fallback
    }
    
    /**
     * Hitung jumlah loket yang sedang melayani
     */
    public function count_serving_lokets($tanggal = null) {
        try {
            if (!$tanggal) {
                $tanggal = date('Y-m-d');
            }
            
            $this->db->select('COUNT(DISTINCT nomor_loket) as loket_melayani');
            $this->db->from($this->table);
            $this->db->where('DATE(tanggal_waktu)', $tanggal);
            $this->db->where('status_panggil', 'dipanggil');
            $this->db->where('nomor_loket IS NOT NULL');
            $this->db->where('nomor_loket >', 0);
            
            $result = $this->db->get()->row();
            return $result ? (int)$result->loket_melayani : 0;
        } catch (Exception $e) {
            log_message('error', 'Error counting serving lokets: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Ambil antrian yang sedang menunggu untuk layanan tertentu
     */
    public function get_waiting_by_layanan($layanan_id) {
        $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('a.indeks_antrian', $layanan_id);
        $this->db->where('DATE(a.tanggal_waktu)', date('Y-m-d'));
        $this->db->where('a.status_panggil', 'menunggu');
        $this->db->order_by('a.nomor_antrian', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Ambil status loket tertentu
     * Menampilkan antrian terakhir yang sedang dilayani di loket tersebut
     */
    public function get_loket_status($nomor_loket) {
        try {
            $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
            $this->db->from($this->table . ' a');
            $this->db->join('indeks i', 'i.id = a.indeks_antrian');
            $this->db->where('a.nomor_loket', $nomor_loket);
            $this->db->where('DATE(a.tanggal_waktu)', date('Y-m-d'));
            $this->db->where('a.status_panggil', 'dipanggil');
            $this->db->order_by('a.jam_panggil', 'DESC');
            $this->db->order_by('a.tanggal_waktu', 'DESC');
            $this->db->limit(1);
            
            $result = $this->db->get()->row();
            
            if ($result) {
                log_message('debug', 'Loket ' . $nomor_loket . ' serving: ' . $result->nomor_antrian_str . ' (called at: ' . $result->jam_panggil . ')');
            } else {
                log_message('debug', 'Loket ' . $nomor_loket . ' idle - no serving ticket');
            }
            
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error getting loket status for loket ' . $nomor_loket . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Ambil antrian yang sedang dipanggil saat ini (untuk display utama)
     * Menggunakan ORDER BY jam_panggil DESC untuk antrian terbaru
     */
    public function get_current_call() {
        try {
            $this->db->select('a.*, i.huruf, i.keterangan, a.nomor_antrian_str as ticket_no, a.nomor_antrian_str as queue_code, i.keterangan as service_name');
            $this->db->from($this->table . ' a');
            $this->db->join('indeks i', 'i.id = a.indeks_antrian');
            $this->db->where('DATE(a.tanggal_waktu)', date('Y-m-d'));
            $this->db->where('a.status_panggil', 'dipanggil');
            $this->db->order_by('a.jam_panggil', 'DESC');
            $this->db->order_by('a.tanggal_waktu', 'DESC');
            $this->db->limit(1);
            
            $result = $this->db->get()->row();
            
            if ($result) {
                log_message('debug', 'Current call found: ' . $result->nomor_antrian_str . ' at loket ' . $result->nomor_loket);
            } else {
                log_message('debug', 'No current call found');
            }
            
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error getting current call: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Update status antrian menjadi dipanggil
     * Memastikan data tersimpan dengan benar untuk sinkronisasi display
     */
    public function update_to_called($antrian_id, $nomor_loket) {
        $update_data = array(
            'status_panggil' => 'dipanggil',
            'jam_panggil' => date('H:i:s'),
            'nomor_loket' => $nomor_loket,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $antrian_id);
        $this->db->where('DATE(tanggal_waktu)', date('Y-m-d'));
        return $this->db->update($this->table, $update_data);
    }

    /**
     * Ambil semua antrian yang sedang dilayani hari ini
     * Untuk monitoring dan sinkronisasi
     */
    public function get_all_serving_today() {
        $this->db->select('a.*, i.huruf, i.keterangan');
        $this->db->from($this->table . ' a');
        $this->db->join('indeks i', 'i.id = a.indeks_antrian');
        $this->db->where('DATE(a.tanggal_waktu)', date('Y-m-d'));
        $this->db->where('a.status_panggil', 'dipanggil');
        $this->db->order_by('a.tanggal_waktu', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Cek apakah ada antrian yang sedang dilayani di loket tertentu
     */
    public function is_loket_serving($nomor_loket) {
        $this->db->where('nomor_loket', $nomor_loket);
        $this->db->where('DATE(tanggal_waktu)', date('Y-m-d'));
        $this->db->where('status_panggil', 'dipanggil');
        return $this->db->count_all_results($this->table) > 0;
    }
}
