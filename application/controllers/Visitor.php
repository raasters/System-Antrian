<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visitor extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        // Load models explicitly to ensure they're available
        $this->load->model('antrian_model');
        $this->load->model('indeks_model');
    }
    
    /**
     * Halaman utama visitor - pemilihan jenis antrian
     */
    public function index() {
        try {
            // Test database connection first
            $this->load->database();
            
            $data = array(
                'title' => 'Sistem Antrian RSUD R.A. Kartini Jepara',
                'indeks_list' => $this->indeks_model->get_all()
            );
            
            $this->load->view('visitor/index', $data);
            
        } catch (Exception $e) {
            // Log error
            log_message('error', 'Visitor index error: ' . $e->getMessage());
            
            // Show error page
            http_response_code(500);
            echo "<h1>Database Error</h1>";
            echo "<p>Terjadi kesalahan pada database. Silakan periksa konfigurasi database.</p>";
            echo "<p>Error: " . $e->getMessage() . "</p>";
            echo "<p><a href='" . base_url('test') . "'>Test System</a></p>";
        }
    }
    
    /**
     * Pilih jenis antrian dan buat tiket
     */
    public function choose($huruf) {
        try {
            // Log awal
            log_message('info', 'Visitor choose() called with huruf: ' . $huruf);
            
            // Validasi input
            if (!validasi_huruf_indeks($huruf)) {
                log_message('error', 'Invalid huruf indeks: ' . $huruf);
                http_response_code(400);
                echo json_encode(array('success' => false, 'error' => 'Huruf indeks tidak valid'));
                return;
            }
            
            log_message('info', 'Huruf indeks valid: ' . $huruf);
            
            // Cek jam operasional (dengan bypass untuk development)
            $jam_operasional_check = is_jam_operasional();
            log_message('info', 'Jam operasional check result: ' . ($jam_operasional_check ? 'true' : 'false'));
            
            if (!$jam_operasional_check) {
                // Untuk development, bypass jam operasional
                if (ENVIRONMENT === 'development') {
                    log_message('info', 'Development mode: Bypassing jam operasional check');
                } else {
                    log_message('error', 'Jam operasional sudah tutup');
                    http_response_code(400);
                    echo json_encode(array('success' => false, 'error' => 'Layanan antrian sudah tutup'));
                    return;
                }
            } else {
                log_message('info', 'Jam operasional masih buka');
            }
            
            // Test database connection
            try {
                $this->db->simple_query('SELECT 1');
                log_message('info', 'Database connection: OK');
            } catch (Exception $e) {
                log_message('error', 'Database connection failed: ' . $e->getMessage());
                throw new Exception('Koneksi database gagal');
            }
            
            // Ambil data indeks
            $indeks = $this->indeks_model->get_by_huruf($huruf);
            if (!$indeks) {
                log_message('error', 'Indeks tidak ditemukan untuk huruf: ' . $huruf);
                http_response_code(400);
                echo json_encode(array('success' => false, 'error' => 'Indeks tidak ditemukan'));
                return;
            }
            
            log_message('info', 'Indeks ditemukan: ID=' . $indeks->id . ', Huruf=' . $indeks->huruf . ', Keterangan=' . $indeks->keterangan);
            
            $tanggal = date('Y-m-d');
            log_message('info', 'Tanggal: ' . $tanggal);
            
            // Generate nomor antrian berikutnya
            try {
                $nomor_antrian = $this->antrian_model->get_next_number($indeks->id, $tanggal);
                log_message('info', 'Next number: ' . $nomor_antrian);
                
                if (!$nomor_antrian || $nomor_antrian < 1) {
                    throw new Exception('Gagal generate nomor antrian');
                }
            } catch (Exception $e) {
                log_message('error', 'Error getting next number: ' . $e->getMessage());
                throw new Exception('Gagal generate nomor antrian: ' . $e->getMessage());
            }
            
            // Buat nomor antrian string
            $nomor_antrian_str = format_nomor_antrian($huruf, $nomor_antrian);
            log_message('info', 'Nomor antrian string: ' . $nomor_antrian_str);
            
            // Data untuk insert
            $antrian_data = array(
                'tanggal_waktu' => date('Y-m-d H:i:s'),
                'indeks_antrian' => $indeks->id,
                'nomor_loket' => 1, // Default loket 1
                'nomor_antrian' => $nomor_antrian,
                'nomor_antrian_str' => $nomor_antrian_str,
                'status_panggil' => 'menunggu'
            );
            
            log_message('info', 'Data antrian siap: ' . json_encode($antrian_data));
            
            // Insert ke database
            $antrian_id = $this->antrian_model->create($antrian_data);
            log_message('info', 'Insert result: ' . ($antrian_id ? 'SUCCESS ID=' . $antrian_id : 'FAILED'));
            
            if ($antrian_id) {
                // Ambil data antrian yang baru dibuat
                $antrian = $this->antrian_model->get_by_id($antrian_id);
                
                if (!$antrian) {
                    log_message('error', 'Gagal mengambil data antrian yang baru dibuat, ID: ' . $antrian_id);
                    throw new Exception('Gagal mengambil data antrian yang baru dibuat');
                }
                
                log_message('info', 'Data antrian berhasil diambil: ' . json_encode($antrian));
                
                $response = array(
                    'success' => true,
                    'message' => 'Tiket berhasil dibuat',
                    'ticket' => array(
                        'id' => $antrian->id,
                        'ticket_no' => $antrian->nomor_antrian_str,
                        'indeks' => $antrian->huruf,
                        'keterangan' => $antrian->keterangan,
                        'service_name' => $antrian->keterangan,
                        'queue_code' => $antrian->nomor_antrian_str,
                        'nomor_antrian' => $antrian->nomor_antrian,
                        'daily_seq' => $antrian->nomor_antrian,
                        'tanggal' => format_tanggal_indonesia($antrian->tanggal_waktu),
                        'waktu' => format_waktu_singkat($antrian->tanggal_waktu),
                        'status' => get_status_antrian_text($antrian->status_panggil)
                    )
                );
                
                log_message('info', 'Response siap: ' . json_encode($response));
            } else {
                log_message('error', 'Gagal menyimpan data antrian ke database');
                throw new Exception('Gagal menyimpan data antrian ke database');
            }
            
            header('Content-Type: application/json');
            echo json_encode($response);
            log_message('info', 'Response berhasil dikirim');
            
        } catch (Exception $e) {
            log_message('error', 'Error creating ticket: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            http_response_code(500);
            echo json_encode(array(
                'success' => false,
                'error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ));
        }
    }
    
    /**
     * Ambil summary antrian yang sedang menunggu
     */
    public function waiting_summary() {
        $tanggal = date('Y-m-d');
        
        // Hitung jumlah antrian per status
        $menunggu = $this->antrian_model->count_by_status('menunggu', $tanggal);
        $dipanggil = $this->antrian_model->count_by_status('dipanggil', $tanggal);
        $selesai = $this->antrian_model->count_by_status('selesai', $tanggal);
        
        // Hitung loket aktif (total loket yang tersedia)
        $loket_aktif = $this->antrian_model->count_active_lokets($tanggal);
        
        // Hitung loket yang sedang melayani
        $loket_melayani = $this->antrian_model->count_serving_lokets($tanggal);
        
        $response = array(
            'success' => true,
            'total_waiting' => $menunggu,
            'total_serving' => $dipanggil,
            'active_lokets' => $loket_aktif,
            'serving_lokets' => $loket_melayani
        );
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Print tiket antrian
     */
    public function print_ticket($id) {
        // Log the request
        log_message('info', 'Print ticket requested for ID: ' . $id);
        
        // Ambil data antrian
        $antrian = $this->antrian_model->get_by_id($id);
        
        if (!$antrian) {
            log_message('error', 'Ticket not found for ID: ' . $id);
            show_404();
            return;
        }
        
        log_message('info', 'Ticket found: ' . json_encode($antrian));
        
        $data = array(
            'ticket' => $antrian,
            'title' => 'Tiket Antrian - ' . $antrian->nomor_antrian_str,
            'is_ajax' => $this->input->get('ajax') === '1',
            'is_silent' => $this->input->get('silent') === '1'
        );
        

        
        // For AJAX requests, return only the ticket content
        if ($data['is_ajax']) {
            $this->load->view('visitor/print_ticket_content', $data);
        } else {
            $this->load->view('visitor/print_ticket', $data);
        }
    }
    
    /**
     * Halaman error 404 custom
     */
    public function not_found() {
        http_response_code(404);
        $this->load->view('errors/html/error_404');
    }
    
    /**
     * Override jam operasional untuk testing
     */
    public function override_jam_operasional() {
        try {
            // Set session untuk bypass jam operasional
            $this->session->set_userdata('bypass_jam_operasional', true);
            
            $response = array(
                'success' => true,
                'message' => 'Jam operasional berhasil di-override untuk testing',
                'timestamp' => date('Y-m-d H:i:s')
            );
            
            log_message('info', 'Jam operasional overridden for testing');
            
        } catch (Exception $e) {
            log_message('error', 'Error overriding jam operasional: ' . $e->getMessage());
            $response = array(
                'success' => false,
                'error' => 'Gagal override jam operasional: ' . $e->getMessage()
            );
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Reset jam operasional ke normal
     */
    public function reset_jam_operasional() {
        try {
            // Remove session bypass
            $this->session->unset_userdata('bypass_jam_operasional');
            
            $response = array(
                'success' => true,
                'message' => 'Jam operasional berhasil direset ke normal',
                'timestamp' => date('Y-m-d H:i:s')
            );
            
            log_message('info', 'Jam operasional reset to normal');
            
        } catch (Exception $e) {
            log_message('error', 'Error resetting jam operasional: ' . $e->getMessage());
            $response = array(
                'success' => false,
                'error' => 'Gagal reset jam operasional: ' . $e->getMessage()
            );
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }
    
    /**
     * Test method untuk debugging sistem antrian
     */
    public function test_system() {
        try {
            $data = array(
                'title' => 'Test Sistem Antrian - RSUD R.A. Kartini Jepara',
                'db_status' => 'Unknown',
                'indeks_count' => 0,
                'antrian_count' => 0,
                'test_results' => array()
            );
            
            // Test 1: Database connection
            try {
                $this->db->simple_query('SELECT 1');
                $data['db_status'] = 'Connected';
                $data['test_results'][] = array('test' => 'Database Connection', 'status' => 'OK', 'message' => 'Database connected successfully');
            } catch (Exception $e) {
                $data['db_status'] = 'Error: ' . $e->getMessage();
                $data['test_results'][] = array('test' => 'Database Connection', 'status' => 'ERROR', 'message' => $e->getMessage());
            }
            
            // Test 2: Indeks model
            try {
                $indeks_list = $this->indeks_model->get_all();
                $data['indeks_count'] = count($indeks_list);
                $data['test_results'][] = array('test' => 'Indeks Model', 'status' => 'OK', 'message' => 'Found ' . count($indeks_list) . ' indeks records');
            } catch (Exception $e) {
                $data['test_results'][] = array('test' => 'Indeks Model', 'status' => 'ERROR', 'message' => $e->getMessage());
            }
            
            // Test 3: Antrian model
            try {
                $antrian_list = $this->antrian_model->get_all();
                $data['antrian_count'] = count($antrian_list);
                $data['test_results'][] = array('test' => 'Antrian Model', 'status' => 'OK', 'message' => 'Found ' . count($antrian_list) . ' antrian records');
            } catch (Exception $e) {
                $data['test_results'][] = array('test' => 'Antrian Model', 'status' => 'ERROR', 'message' => $e->getMessage());
            }
            
            // Test 4: Next number generation
            try {
                if ($data['indeks_count'] > 0) {
                    $first_indeks = $this->indeks_model->get_all()[0];
                    $next_number = $this->antrian_model->get_next_number($first_indeks->id, date('Y-m-d'));
                    $data['test_results'][] = array('test' => 'Next Number Generation', 'status' => 'OK', 'message' => 'Next number for ' . $first_indeks->huruf . ': ' . $next_number);
                } else {
                    $data['test_results'][] = array('test' => 'Next Number Generation', 'status' => 'SKIP', 'message' => 'No indeks available for testing');
                }
            } catch (Exception $e) {
                $data['test_results'][] = array('test' => 'Next Number Generation', 'status' => 'ERROR', 'message' => $e->getMessage());
            }
            
            // Test 5: Helper functions
            try {
                $test_huruf = 'A';
                $test_nomor = 1;
                $formatted = format_nomor_antrian($test_huruf, $test_nomor);
                $is_valid = validasi_huruf_indeks($test_huruf);
                $is_operational = is_jam_operasional();
                
                $data['test_results'][] = array('test' => 'Helper Functions', 'status' => 'OK', 
                    'message' => 'format_nomor_antrian(A,1)=' . $formatted . ', validasi_huruf_indeks(A)=' . ($is_valid ? 'true' : 'false') . ', is_jam_operasional()=' . ($is_operational ? 'true' : 'false'));
            } catch (Exception $e) {
                $data['test_results'][] = array('test' => 'Helper Functions', 'status' => 'ERROR', 'message' => $e->getMessage());
            }
            
            $this->load->view('visitor/test_system', $data);
            
        } catch (Exception $e) {
            log_message('error', 'Visitor test_system error: ' . $e->getMessage());
            http_response_code(500);
            echo "<h1>System Test Error</h1>";
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
    }
}
