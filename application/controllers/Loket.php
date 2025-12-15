<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Loket extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        // Models sudah auto-load di autoload
    }
    
    /**
     * Halaman utama loket - pilihan loket
     */
    public function index() {
        // Ambil jumlah loket dari pengaturan database
        $jumlah_loket = $this->site_setting_model->get_jumlah_loket();
        
        // Fallback ke 8 jika tidak ada pengaturan
        if (!$jumlah_loket || $jumlah_loket < 1) {
            $jumlah_loket = 8;
        }
        
        $data = array(
            'title' => 'Loket - Sistem Antrian RSUD R.A. Kartini Jepara',
            'jumlah_loket' => $jumlah_loket,
            'loket_list' => range(1, $jumlah_loket)
        );
        
        $this->load->view('loket/index', $data);
    }
    
    /**
     * Halaman counter untuk loket tertentu
     */
    public function counter($nomor_loket) {
        // Validasi nomor loket
        if (!validasi_nomor_loket($nomor_loket)) {
            show_404();
            return;
        }
        
        // Ambil daftar layanan yang tersedia
        $layanan_list = $this->indeks_model->get_all();
        
        $data = array(
            'title' => 'Loket ' . $nomor_loket . ' - Sistem Antrian',
            'nomor_loket' => $nomor_loket,
            'loket' => (object) array('loket_no' => $nomor_loket),
            'layanan_list' => $layanan_list, // Daftar layanan untuk dropdown
            'antrian_menunggu' => $this->antrian_model->get_waiting_today(),
            'antrian_dipanggil' => $this->antrian_model->get_called_today()
        );
        
        $this->load->view('loket/counter', $data);
    }
    

    
    /**
     * Panggil antrian berikutnya
     */
    public function call_next() {
        // Debug logging untuk input
        $raw_input = file_get_contents('php://input');
        $input = json_decode($raw_input, true);
        $nomor_loket = isset($input['nomor_loket']) ? $input['nomor_loket'] : null;
        $layanan_id = isset($input['layanan_id']) ? $input['layanan_id'] : null;
        
        // Fallback ke POST jika JSON tidak tersedia
        if (!$nomor_loket) {
            $nomor_loket = $this->input->post('nomor_loket');
        }
        if (!$layanan_id) {
            $layanan_id = $this->input->post('layanan_id');
        }
        
        // Debug logging
        log_message('debug', 'Call next request - Raw input: ' . $raw_input);
        log_message('debug', 'Call next request - Parsed input: ' . json_encode($input));
        log_message('debug', 'Call next request - Nomor loket: ' . $nomor_loket . ', Layanan ID: ' . $layanan_id);
        
        if (!$nomor_loket || !validasi_nomor_loket($nomor_loket)) {
            http_response_code(400);
            echo json_encode(array('error' => 'Nomor loket tidak valid'));
            return;
        }
        
        if (!$layanan_id) {
            http_response_code(400);
            echo json_encode(array('error' => 'Layanan harus dipilih'));
            return;
        }
        
        try {
            // Ambil antrian yang sedang menunggu untuk layanan tertentu
            $antrian_menunggu = $this->antrian_model->get_waiting_by_layanan($layanan_id);
            
            if (empty($antrian_menunggu)) {
                http_response_code(400);
                echo json_encode(array('error' => 'Tidak ada antrian yang menunggu untuk layanan ini'));
                return;
            }
            
            // Ambil antrian pertama yang menunggu
            $antrian = $antrian_menunggu[0];
            
            // Debug logging
            log_message('debug', 'Calling next ticket - Antrian ID: ' . $antrian->id . ', Ticket: ' . $antrian->ticket_no . ', Loket: ' . $nomor_loket . ', Layanan: ' . $layanan_id);
            
            // Update status menjadi dipanggil menggunakan method yang lebih baik
            $updated = $this->antrian_model->update_to_called($antrian->id, $nomor_loket);
            
            if ($updated) {
                // Log untuk monitoring sinkronisasi
                log_message('info', 'Antrian updated to called - ID: ' . $antrian->id . ', Ticket: ' . $antrian->ticket_no . ', Loket: ' . $nomor_loket . ', Time: ' . date('H:i:s'));
                
                // Buat sound request
                $sound_data = array(
                    'tanggal_create' => date('Y-m-d H:i:s'),
                    'indeks_antrian' => $antrian->indeks_antrian,
                    'nomor_antrian' => $antrian->nomor_antrian,
                    'nomor_loket' => $nomor_loket,
                    'status_play' => 'pending'
                );
                
                $this->sound_request_model->create($sound_data);
                
                // Trigger display synchronization
                $this->trigger_display_sync($antrian, $nomor_loket);
                
                // Notify display for immediate announcement
                $this->notify_display_new_call();
                
                $response = array(
                    'success' => true,
                    'message' => 'Antrian berhasil dipanggil',
                    'ticket' => array(
                        'id' => $antrian->id,
                        'ticket_no' => $antrian->ticket_no,
                        'indeks' => $antrian->huruf,
                        'keterangan' => $antrian->keterangan,
                        'service_name' => $antrian->service_name,
                        'queue_code' => $antrian->queue_code,
                        'nomor_antrian' => $antrian->nomor_antrian,
                        'nomor_loket' => $nomor_loket,
                        'waktu_panggil' => date('H:i:s'),
                        'tanggal_waktu' => date('Y-m-d H:i:s')
                    )
                );
            } else {
                log_message('error', 'Failed to update antrian to called - ID: ' . $antrian->id);
                $response = array(
                    'success' => false,
                    'error' => 'Gagal memanggil antrian'
                );
            }
            
            header('Content-Type: application/json');
            echo json_encode($response);
            
        } catch (Exception $e) {
            log_message('error', 'Error calling next ticket: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(array(
                'success' => false,
                'error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ));
        }
    }
    
    /**
     * Panggil ulang antrian
     */
    public function repeat_call() {
        // Get raw input for debugging
        $raw_input = file_get_contents('php://input');
        log_message('debug', 'Repeat call raw input: ' . $raw_input);
        
        // Parse JSON input
        $input = json_decode($raw_input, true);
        log_message('debug', 'Repeat call parsed input: ' . json_encode($input));
        
        // Check for both possible parameter names
        $antrian_id = null;
        if (isset($input['antrian_id'])) {
            $antrian_id = $input['antrian_id'];
        } elseif (isset($input['ticket_id'])) {
            $antrian_id = $input['ticket_id'];
        }
        
        log_message('debug', 'Repeat call - Antrian ID: ' . $antrian_id);
        
        if (!$antrian_id) {
            http_response_code(400);
            echo json_encode(array('error' => 'ID antrian tidak valid'));
            return;
        }
        
        // Ambil data antrian
        $antrian = $this->antrian_model->get_by_id($antrian_id);
        
        if (!$antrian) {
            log_message('error', 'Repeat call - Antrian tidak ditemukan dengan ID: ' . $antrian_id);
            http_response_code(400);
            echo json_encode(array('error' => 'Antrian tidak ditemukan'));
            return;
        }
        
        log_message('debug', 'Repeat call - Found antrian: ' . json_encode($antrian));
        
        // Update jam panggil
        $update_data = array(
            'jam_panggil' => date('H:i:s')
        );
        
        $updated = $this->antrian_model->update($antrian->id, $update_data);
        
        if ($updated) {
            // Buat sound request baru
            $sound_data = array(
                'tanggal_create' => date('Y-m-d H:i:s'),
                'indeks_antrian' => $antrian->indeks_antrian,
                'nomor_antrian' => $antrian->nomor_antrian,
                'nomor_loket' => $antrian->nomor_loket,
                'status_play' => 'pending'
            );
            
            $this->sound_request_model->create($sound_data);
            
            $response = array(
                'success' => true,
                'message' => 'Antrian berhasil dipanggil ulang',
                'data' => array(
                    'id' => $antrian->id,
                    'ticket_no' => $antrian->ticket_no,
                    'waktu_panggil' => date('H:i:s'),
                    'repeat_count' => 1 // Basic repeat count
                )
            );
            
            log_message('debug', 'Repeat call success - Response: ' . json_encode($response));
        } else {
            log_message('error', 'Repeat call failed - Update failed for antrian ID: ' . $antrian->id);
            $response = array(
                'success' => false,
                'error' => 'Gagal memanggil ulang antrian'
            );
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Selesai layani antrian
     */
    public function complete() {
        $antrian_id = $this->input->post('antrian_id');
        
        if (!$antrian_id) {
            http_response_code(400);
            echo json_encode(array('error' => 'ID antrian tidak valid'));
            return;
        }
        
        // Update status menjadi selesai
        $update_data = array(
            'status_panggil' => 'selesai'
        );
        
        $updated = $this->antrian_model->update($antrian_id, $update_data);
        
        if ($updated) {
            $response = array(
                'success' => true,
                'message' => 'Antrian berhasil diselesaikan'
            );
        } else {
            $response = array(
                'success' => false,
                'error' => 'Gagal menyelesaikan antrian'
            );
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Ambil data antrian untuk loket
     */
    public function get_queue_data() {
        $nomor_loket = $this->input->get('nomor_loket');
        
        if (!$nomor_loket || !validasi_nomor_loket($nomor_loket)) {
            http_response_code(400);
            echo json_encode(array('error' => 'Nomor loket tidak valid'));
            return;
        }
        
        $data = array(
            'antrian_menunggu' => $this->antrian_model->get_waiting_today(),
            'antrian_dipanggil' => $this->antrian_model->get_called_today(),
            'antrian_selesai' => $this->antrian_model->get_completed_today()
        );
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => true, 'data' => $data));
    }
    
    /**
     * Ambil daftar antrian yang menunggu
     */
    public function list_waiting() {
        $loket_id = $this->input->get('loket_id');
        $layanan_id = $this->input->get('layanan_id');
        
        if (!$loket_id || !validasi_nomor_loket($loket_id)) {
            http_response_code(400);
            echo json_encode(array('error' => 'ID loket tidak valid'));
            return;
        }
        
        if (!$layanan_id) {
            http_response_code(400);
            echo json_encode(array('error' => 'ID layanan tidak valid'));
            return;
        }
        
        // Ambil antrian yang menunggu untuk layanan tertentu
        $antrian_menunggu = $this->antrian_model->get_waiting_by_layanan($layanan_id);
        
        // Format data untuk view
        $formatted_data = array();
        foreach ($antrian_menunggu as $antrian) {
            $formatted_data[] = array(
                'id' => $antrian->id,
                'ticket_no' => $antrian->ticket_no,
                'queue_code' => $antrian->queue_code,
                'service_name' => $antrian->service_name,
                'status' => $antrian->status_panggil,
                'tanggal_waktu' => $antrian->tanggal_waktu,
                'created_at' => $antrian->tanggal_waktu,
                'created_time' => $antrian->tanggal_waktu,
                'jam_panggil' => $antrian->jam_panggil,
                'nomor_loket' => $antrian->nomor_loket
            );
        }
        
        // Debug logging
        log_message('debug', 'Formatted waiting data for layanan ' . $layanan_id . ': ' . json_encode($formatted_data));
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => true, 'data' => $formatted_data));
    }
    
    /**
     * Ambil semua tiket yang sudah dipanggil
     */
    public function list_all_called_tickets() {
        $loket_id = $this->input->get('loket_id');
        
        if (!$loket_id || !validasi_nomor_loket($loket_id)) {
            http_response_code(400);
            echo json_encode(array('error' => 'ID loket tidak valid'));
            return;
        }
        
        $antrian_dipanggil = $this->antrian_model->get_called_today();
        
        // Format data untuk view
        $formatted_data = array();
        foreach ($antrian_dipanggil as $antrian) {
            $formatted_data[] = array(
                'id' => $antrian->id,
                'ticket_no' => $antrian->ticket_no,
                'queue_code' => $antrian->queue_code,
                'service_name' => $antrian->service_name,
                'status' => $antrian->status_panggil,
                'tanggal_waktu' => $antrian->tanggal_waktu,
                'created_at' => $antrian->tanggal_waktu,
                'created_time' => $antrian->tanggal_waktu,
                'jam_panggil' => $antrian->jam_panggil,
                'nomor_loket' => $antrian->nomor_loket
            );
        }
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => true, 'data' => $formatted_data));
    }

    /**
     * Ambil ringkasan jumlah antrian per kategori A-H
     */
    public function queue_summary() {
        $loket_id = $this->input->get('loket_id');
        
        if (!$loket_id || !validasi_nomor_loket($loket_id)) {
            http_response_code(400);
            echo json_encode(array('error' => 'ID loket tidak valid'));
            return;
        }
        
        // Ambil semua antrian yang belum dipanggil hari ini
        $antrian_menunggu = $this->antrian_model->get_waiting_today();
        
        // Hitung jumlah per kategori A-H
        $summary = array(
            'A' => 0, 'B' => 0, 'C' => 0, 'D' => 0,
            'E' => 0, 'F' => 0, 'G' => 0, 'H' => 0
        );
        
        foreach ($antrian_menunggu as $antrian) {
            // Ambil huruf pertama dari ticket_no
            $huruf = strtoupper(substr($antrian->ticket_no, 0, 1));
            
            // Hanya hitung jika huruf A-H
            if (array_key_exists($huruf, $summary)) {
                $summary[$huruf]++;
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => true, 'data' => $summary));
    }
    
    /**
     * Trigger display synchronization when ticket is called
     */
    private function trigger_display_sync($antrian, $nomor_loket) {
        try {
            // Log synchronization trigger
            log_message('info', 'Triggering display sync for ticket: ' . $antrian->ticket_no . ', Loket: ' . $nomor_loket);
            
            // You can add webhook or real-time notification here if needed
            // For now, we rely on the display's auto-refresh mechanism
            
            // Optional: Create a cache file or database flag for immediate display update
            $sync_data = array(
                'ticket_no' => $antrian->ticket_no,
                'nomor_loket' => $nomor_loket,
                'service_name' => $antrian->keterangan,
                'timestamp' => date('Y-m-d H:i:s'),
                'action' => 'call_next'
            );
            
            // Store sync data in cache or session for immediate display pickup
            $this->load->driver('cache', array('adapter' => 'file'));
            $this->cache->save('display_sync_' . time(), $sync_data, 300); // 5 minutes expiry
            
        } catch (Exception $e) {
            log_message('error', 'Display sync trigger failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Notify display system for immediate announcement
     */
    private function notify_display_new_call() {
        try {
            // Make internal request to display notification endpoint
            $notification_url = base_url('display/notify_new_call');
            
            // Use cURL for internal request
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $notification_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($http_code === 200) {
                log_message('info', 'Display notification sent successfully');
            } else {
                log_message('warning', 'Display notification failed - HTTP code: ' . $http_code);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Display notification failed: ' . $e->getMessage());
        }
    }
}
