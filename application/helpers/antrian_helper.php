<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper functions untuk sistem antrian
 */

/**
 * Format nomor antrian (A1, B2, dst)
 */
if (!function_exists('format_nomor_antrian')) {
    function format_nomor_antrian($huruf, $nomor) {
        return $huruf . $nomor;
    }
}

/**
 * Parse nomor antrian string (A1 -> A, 1)
 */
if (!function_exists('parse_nomor_antrian')) {
    function parse_nomor_antrian($nomor_str) {
        // Handle multiple formats: A1, A 1, A001
        if (strpos($nomor_str, ' ') !== false) {
            // Format with space: "A 1"
            $parts = explode(' ', $nomor_str);
            $huruf = $parts[0];
            $nomor = intval($parts[1]);
        } else {
            // Format without space: "A1" or old "A001"
            $huruf = substr($nomor_str, 0, 1);
            $nomor = intval(substr($nomor_str, 1));
        }
        return array('huruf' => $huruf, 'nomor' => $nomor);
    }
}

/**
 * Cek apakah masih jam operasional
 */
if (!function_exists('is_jam_operasional')) {
    function is_jam_operasional() {
        $jam_sekarang = date('H:i');
        $jam_buka = '07:00';
        $jam_tutup = '16:00';
        
        // Debug: log jam operasional
        log_message('debug', 'Jam operasional check: Sekarang=' . $jam_sekarang . ', Buka=' . $jam_buka . ', Tutup=' . $jam_tutup);
        
        // Untuk development/testing, selalu return true
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'Development mode: Jam operasional selalu true');
            return true;
        }
        
        // Check session bypass
        $CI =& get_instance();
        if ($CI->session && $CI->session->userdata('bypass_jam_operasional')) {
            log_message('debug', 'Session bypass active: Jam operasional true');
            return true;
        }
        
        $is_open = ($jam_sekarang >= $jam_buka && $jam_sekarang <= $jam_tutup);
        log_message('debug', 'Jam operasional result: ' . ($is_open ? 'true' : 'false'));
        
        return $is_open;
    }
}

/**
 * Format waktu Indonesia
 */
if (!function_exists('format_waktu_indonesia')) {
    function format_waktu_indonesia($datetime) {
        $bulan = array(
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        );
        
        $hari = array(
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        );
        
        $timestamp = strtotime($datetime);
        $hari_inggris = date('l', $timestamp);
        $tanggal = date('j', $timestamp);
        $bulan_angka = date('n', $timestamp);
        $tahun = date('Y', $timestamp);
        $jam = date('H:i', $timestamp);
        
        return $hari[$hari_inggris] . ', ' . $tanggal . ' ' . $bulan[$bulan_angka] . ' ' . $tahun . ' ' . $jam;
    }
}

/**
 * Format waktu singkat (H:i)
 */
if (!function_exists('format_waktu_singkat')) {
    function format_waktu_singkat($datetime) {
        return date('H:i', strtotime($datetime));
    }
}

/**
 * Format tanggal Indonesia
 */
if (!function_exists('format_tanggal_indonesia')) {
    function format_tanggal_indonesia($tanggal) {
        $bulan = array(
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        );
        
        $timestamp = strtotime($tanggal);
        $tanggal_angka = date('j', $timestamp);
        $bulan_angka = date('n', $timestamp);
        $tahun = date('Y', $timestamp);
        
        return $tanggal_angka . ' ' . $bulan[$bulan_angka] . ' ' . $tahun;
    }
}

/**
 * Hitung estimasi waktu tunggu
 */
if (!function_exists('hitung_estimasi_tunggu')) {
    function hitung_estimasi_tunggu($posisi, $estimasi_per_antrian = 15) {
        return $posisi * $estimasi_per_antrian;
    }
}

/**
 * Generate nomor antrian berikutnya
 */
if (!function_exists('generate_nomor_antrian')) {
    function generate_nomor_antrian($indeks_id, $tanggal) {
        $CI =& get_instance();
        $CI->load->model('antrian_model');
        
        $next_number = $CI->antrian_model->get_next_number($indeks_id, $tanggal);
        return $next_number;
    }
}

/**
 * Cek status antrian
 */
if (!function_exists('get_status_antrian_text')) {
    function get_status_antrian_text($status) {
        $status_text = array(
            'menunggu' => 'Menunggu',
            'dipanggil' => 'Sedang Dipanggil',
            'selesai' => 'Selesai'
        );
        
        return isset($status_text[$status]) ? $status_text[$status] : $status;
    }
}

/**
 * Cek status sound request
 */
if (!function_exists('get_status_sound_text')) {
    function get_status_sound_text($status) {
        $status_text = array(
            'pending' => 'Menunggu',
            'played' => 'Sudah Diputar'
        );
        
        return isset($status_text[$status]) ? $status_text[$status] : $status;
    }
}

/**
 * Validasi nomor loket
 */
if (!function_exists('validasi_nomor_loket')) {
    function validasi_nomor_loket($nomor) {
        // Ambil jumlah loket dari pengaturan database
        $CI =& get_instance();
        $CI->load->model('site_setting_model');
        
        $jumlah_loket = $CI->site_setting_model->get_jumlah_loket();
        
        // Fallback ke 8 jika tidak ada pengaturan
        if (!$jumlah_loket || $jumlah_loket < 1) {
            $jumlah_loket = 8;
        }
        
        return ($nomor >= 1 && $nomor <= $jumlah_loket);
    }
}

/**
 * Validasi huruf indeks
 */
if (!function_exists('validasi_huruf_indeks')) {
    function validasi_huruf_indeks($huruf) {
        $huruf_valid = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H');
        return in_array(strtoupper($huruf), $huruf_valid);
    }
}
