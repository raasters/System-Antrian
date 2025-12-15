<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        // Models sudah auto-load di autoload
    }
    
    /**
     * Halaman utama settings
     */
    public function index() {
        $data = array(
            'title' => 'Pengaturan Sistem - RSUD R.A. Kartini Jepara',
            'jumlah_loket' => $this->site_setting_model->get_jumlah_loket(),
            'video_url' => $this->site_setting_model->get_video_url()
        );
        
        $this->load->view('settings/index', $data);
    }
    
    /**
     * Update jumlah loket
     */
    public function update_jumlah_loket() {
        try {
            // Ambil raw input untuk JSON
            $raw_input = file_get_contents('php://input');
            $input = json_decode($raw_input, true);
            
            // Fallback ke POST jika JSON gagal
            $jumlah = isset($input['jumlah_loket']) ? $input['jumlah_loket'] : $this->input->post('jumlah_loket');
            
            // Log untuk debugging
            log_message('debug', 'Settings: update_jumlah_loket called with value: ' . $jumlah);
            log_message('debug', 'Settings: Raw input: ' . $raw_input);
            log_message('debug', 'Settings: Parsed input: ' . json_encode($input));
            
            if ($jumlah && is_numeric($jumlah) && $jumlah > 0 && $jumlah <= 20) {
                $result = $this->site_setting_model->set_jumlah_loket($jumlah);
                
                if ($result) {
                    $response = array('success' => true, 'message' => 'Jumlah loket berhasil diupdate');
                    log_message('info', 'Settings: jumlah loket updated successfully to ' . $jumlah);
                } else {
                    $response = array('success' => false, 'error' => 'Gagal mengupdate jumlah loket');
                    log_message('error', 'Settings: failed to update jumlah loket');
                }
            } else {
                $response = array('success' => false, 'error' => 'Jumlah loket tidak valid (1-20)');
                log_message('warning', 'Settings: invalid jumlah loket value: ' . $jumlah);
            }
        } catch (Exception $e) {
            log_message('error', 'Settings: Exception in update_jumlah_loket: ' . $e->getMessage());
            $response = array('success' => false, 'error' => 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Update URL video
     */
    public function update_video_url() {
        try {
            // Ambil raw input untuk JSON
            $raw_input = file_get_contents('php://input');
            $input = json_decode($raw_input, true);
            
            // Fallback ke POST jika JSON gagal
            $video_url = isset($input['video_url']) ? $input['video_url'] : $this->input->post('video_url');
            
            // Log untuk debugging
            log_message('debug', 'Settings: update_video_url called with value: ' . $video_url);
            log_message('debug', 'Settings: Raw input: ' . $raw_input);
            log_message('debug', 'Settings: Parsed input: ' . json_encode($input));
            
            if ($video_url) {
                $result = $this->site_setting_model->set_video_url($video_url);
                
                if ($result) {
                    $response = array('success' => true, 'message' => 'URL video berhasil diupdate');
                    log_message('info', 'Settings: video URL updated successfully to ' . $video_url);
                } else {
                    $response = array('success' => false, 'error' => 'Gagal mengupdate URL video');
                    log_message('error', 'Settings: failed to update video URL');
                }
            } else {
                $response = array('success' => false, 'error' => 'URL video tidak boleh kosong');
                log_message('warning', 'Settings: empty video URL provided');
            }
        } catch (Exception $e) {
            log_message('error', 'Settings: Exception in update_video_url: ' . $e->getMessage());
            $response = array('success' => false, 'error' => 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    

    
    /**
     * Get all settings
     */
    public function get_settings() {
        $data = array(
            'jumlah_loket' => $this->site_setting_model->get_jumlah_loket(),
            'video_url' => $this->site_setting_model->get_video_url()
        );
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => true, 'data' => $data));
    }
    
    /**
     * Reset settings ke default
     */
    public function reset_to_default() {
        try {
            $result = $this->site_setting_model->reset_to_default();
            
            if ($result) {
                $response = array('success' => true, 'message' => 'Pengaturan berhasil direset ke default');
                log_message('info', 'Settings: reset to default successful');
            } else {
                $response = array('success' => false, 'message' => 'Gagal mereset pengaturan');
                log_message('error', 'Settings: failed to reset to default');
            }
        } catch (Exception $e) {
            log_message('error', 'Settings: Exception in reset_to_default: ' . $e->getMessage());
            $response = array('success' => false, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Test method untuk debugging
     */
    public function test() {
        try {
            // Test database connection
            $this->db->simple_query('SELECT 1');
            $db_status = 'Connected';
        } catch (Exception $e) {
            $db_status = 'Error: ' . $e->getMessage();
        }
        
        // Test model methods
        $jumlah_loket = $this->site_setting_model->get_jumlah_loket();
        $video_url = $this->site_setting_model->get_video_url();
        
        $data = array(
            'title' => 'Test Settings - RSUD R.A. Kartini Jepara',
            'db_status' => $db_status,
            'jumlah_loket' => $jumlah_loket,
            'video_url' => $video_url,
            'model_loaded' => isset($this->site_setting_model) ? 'Yes' : 'No'
        );
        
        $this->load->view('settings/test', $data);
    }
    
    /**
     * Clean duplicate settings
     */
    public function clean_duplicates() {
        try {
            $duplicate_count = $this->site_setting_model->get_duplicate_count();
            
            if ($duplicate_count > 0) {
                $result = $this->site_setting_model->clean_duplicates();
                
                if ($result) {
                    $response = array(
                        'success' => true, 
                        'message' => "Berhasil membersihkan $duplicate_count duplikat settings"
                    );
                    log_message('info', 'Settings: cleaned ' . $duplicate_count . ' duplicate settings');
                } else {
                    $response = array(
                        'success' => false, 
                        'message' => 'Gagal membersihkan duplikat settings'
                    );
                    log_message('error', 'Settings: failed to clean duplicate settings');
                }
            } else {
                $response = array(
                    'success' => true, 
                    'message' => 'Tidak ada duplikat yang perlu dibersihkan'
                );
            }
        } catch (Exception $e) {
            log_message('error', 'Settings: Exception in clean_duplicates: ' . $e->getMessage());
            $response = array(
                'success' => false, 
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            );
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
}
