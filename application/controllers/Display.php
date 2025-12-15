<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Display extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        // Models sudah auto-load di autoload
    }
    
    /**
     * Halaman utama display
     */
    public function index() {
        // Ambil video URL dari setting
        $video_url = $this->site_setting_model->get_video_url();
        
        // Proses video URL untuk YouTube
        $processed_video_url = $this->process_video_url($video_url);
        
        $data = array(
            'video_url' => $processed_video_url,
            'is_youtube' => $this->is_youtube_url($video_url)
        );
        
        $this->load->view('display/index', $data);
    }
    
    /**
     * Halaman display untuk screen tertentu
     */
    public function screen($screen_number) {
        // Validasi nomor screen
        if (!is_numeric($screen_number) || $screen_number < 1 || $screen_number > 4) {
            show_404();
            return;
        }
        
        $data = array(
            'title' => 'Display Screen ' . $screen_number . ' - RSUD R.A. Kartini Jepara',
            'screen_number' => $screen_number,
            'antrian_aktif' => $this->antrian_model->get_called_today(),
            'antrian_menunggu' => $this->antrian_model->get_waiting_today(),
            'summary' => array(
                'menunggu' => $this->antrian_model->count_by_status('menunggu'),
                'dipanggil' => $this->antrian_model->count_by_status('dipanggil'),
                'selesai' => $this->antrian_model->count_by_status('selesai')
            )
        );
        
        $this->load->view('display/screen' . $screen_number, $data);
    }
    
    /**
     * API untuk data display real-time
     * Menampilkan data antrian terbaru yang sedang dilayani
     */
    public function get_display_data() {
        // Set headers for real-time data
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        
        // Ambil antrian yang sedang dipanggil saat ini (terbaru berdasarkan tanggal_waktu)
        $current_call = $this->antrian_model->get_current_call();
        
        // Ambil jumlah loket dari setting
        $jumlah_loket = $this->site_setting_model->get_jumlah_loket();
        
        // Ambil status semua loket berdasarkan setting
        $loket_status = array();
        for ($i = 1; $i <= $jumlah_loket; $i++) {
            $loket_data = $this->antrian_model->get_loket_status($i);
            if ($loket_data) {
                // Tentukan status loket berdasarkan data antrian
                $status = 'serving'; // Karena hanya mengambil status 'dipanggil'
                
                $loket_status[] = array(
                    'nomor_loket' => $i,
                    'status' => $status,
                    'nomor_antrian_str' => $loket_data->nomor_antrian_str,
                    'keterangan' => $loket_data->keterangan,
                    'service_name' => $loket_data->service_name,
                    'huruf' => $loket_data->huruf,
                    'tanggal_waktu' => $loket_data->tanggal_waktu,
                    'jam_panggil' => $loket_data->jam_panggil
                );
            } else {
                // Jika loket tidak ada data, buat default
                $loket_status[] = array(
                    'nomor_loket' => $i,
                    'status' => 'idle',
                    'nomor_antrian_str' => '-',
                    'keterangan' => '-',
                    'service_name' => '-',
                    'huruf' => '-',
                    'tanggal_waktu' => '-',
                    'jam_panggil' => '-'
                );
            }
        }
        
        $data = array(
            'current_call' => $current_call,
            'loket_status' => $loket_status,
            'jumlah_loket' => $jumlah_loket,
            'summary' => array(
                'menunggu' => $this->antrian_model->count_by_status('menunggu'),
                'dipanggil' => $this->antrian_model->count_by_status('dipanggil'),
                'selesai' => $this->antrian_model->count_by_status('selesai')
            ),
            'timestamp' => date('Y-m-d H:i:s')
        );
        
        // Debug log untuk monitoring
        log_message('debug', 'Display data updated - Current call: ' . ($current_call ? $current_call->nomor_antrian_str : 'None') . ', Active lokets: ' . count(array_filter($loket_status, function($loket) { return $loket['status'] === 'serving'; })));
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => true, 'data' => $data));
    }
    
    /**
     * Webhook untuk notifikasi real-time ke display saat ada panggilan baru
     */
    public function notify_new_call() {
        try {
            // Get the latest called ticket
            $current_call = $this->antrian_model->get_current_call();
            
            if ($current_call) {
                // Log the notification
                log_message('info', 'Display notification - New call: ' . $current_call->nomor_antrian_str . ' at loket ' . $current_call->nomor_loket);
                
                // Return the current call data for immediate display update
                $response = array(
                    'success' => true,
                    'action' => 'new_call',
                    'ticket' => array(
                        'nomor_antrian_str' => $current_call->nomor_antrian_str,
                        'nomor_loket' => $current_call->nomor_loket,
                        'keterangan' => $current_call->keterangan,
                        'service_name' => $current_call->service_name,
                        'jam_panggil' => $current_call->jam_panggil,
                        'timestamp' => date('Y-m-d H:i:s')
                    )
                );
            } else {
                $response = array(
                    'success' => false,
                    'message' => 'No current call found'
                );
            }
            
            header('Content-Type: application/json');
            echo json_encode($response);
            
        } catch (Exception $e) {
            log_message('error', 'Display notification error: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(array(
                'success' => false,
                'error' => $e->getMessage()
            ));
        }
    }
    
    /**
     * API untuk data antrian berdasarkan indeks
     */
    public function get_queue_by_indeks($indeks_huruf) {
        // Validasi huruf indeks
        if (!validasi_huruf_indeks($indeks_huruf)) {
            $this->output->set_status_header(400);
            echo json_encode(array('error' => 'Huruf indeks tidak valid'));
            return;
        }
        
        // Ambil data indeks
        $indeks = $this->indeks_model->get_by_huruf($indeks_huruf);
        if (!$indeks) {
            $this->output->set_status_header(400);
            echo json_encode(array('error' => 'Indeks tidak ditemukan'));
            return;
        }
        
        $tanggal = date('Y-m-d');
        
        // Ambil antrian berdasarkan indeks dan tanggal
        $antrian_list = $this->antrian_model->get_by_indeks_date($indeks->id, $tanggal);
        
        $data = array(
            'indeks' => $indeks,
            'antrian_list' => $antrian_list,
            'summary' => array(
                'total' => count($antrian_list),
                'menunggu' => count(array_filter($antrian_list, function($a) { return $a->status_panggil == 'menunggu'; })),
                'dipanggil' => count(array_filter($antrian_list, function($a) { return $a->status_panggil == 'dipanggil'; })),
                'selesai' => count(array_filter($antrian_list, function($a) { return $a->status_panggil == 'selesai'; }))
            )
        );
        
        $this->output->set_content_type('application/json');
        echo json_encode(array('success' => true, 'data' => $data));
    }
    
    /**
     * Halaman error 404 custom untuk display
     */
    public function not_found() {
        $this->output->set_status_header(404);
        $this->load->view('errors/html/error_404');
    }
    
    /**
     * Process video URL untuk YouTube atau lokal
     */
    private function process_video_url($url) {
        if (empty($url)) {
            return null;
        }
        
        // Jika URL YouTube, convert ke embed format
        if ($this->is_youtube_url($url)) {
            $video_id = $this->get_youtube_video_id($url);
            if ($video_id) {
                return 'https://www.youtube.com/embed/' . $video_id . '?autoplay=1&mute=1&loop=1&playlist=' . $video_id . '&controls=1&rel=0';
            }
        }
        
        // Jika URL lokal, return as is
        return $url;
    }

    /**
     * Cek apakah URL adalah YouTube
     */
    private function is_youtube_url($url) {
        if (empty($url)) {
            return false;
        }
        
        $youtube_patterns = array(
            'youtube.com',
            'youtu.be',
            'youtube-nocookie.com'
        );
        
        foreach ($youtube_patterns as $pattern) {
            if (strpos($url, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Extract YouTube video ID dari berbagai format URL
     * Mendukung: youtube.com/watch?v=, youtu.be/, youtube.com/embed/, dll
     */
    private function get_youtube_video_id($url) {
        if (empty($url)) {
            return null;
        }
        
        $patterns = array(
            // youtube.com/watch?v=VIDEO_ID
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/',
            // youtu.be/VIDEO_ID
            '/youtu\.be\/([a-zA-Z0-9_-]+)/',
            // youtube.com/embed/VIDEO_ID
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]+)/',
            // youtube.com/v/VIDEO_ID
            '/youtube\.com\/v\/([a-zA-Z0-9_-]+)/',
            // youtube.com/VIDEO_ID (short format)
            '/youtube\.com\/([a-zA-Z0-9_-]{11})/',
            // youtube.com/playlist?list=VIDEO_ID
            '/youtube\.com\/playlist\?list=([a-zA-Z0-9_-]+)/'
        );
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }
}
