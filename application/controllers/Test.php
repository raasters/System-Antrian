<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Test halaman utama
     */
    public function index() {
        echo "<h1>Test System Antrian</h1>";
        echo "<hr>";
        
        // Test 1: Database Connection
        echo "<h2>1. Test Database Connection</h2>";
        try {
            $this->load->database();
            echo "✅ Database connection: OK<br>";
        } catch (Exception $e) {
            echo "❌ Database connection: FAILED - " . $e->getMessage() . "<br>";
            return;
        }
        
        // Test 2: Models Loading
        echo "<h2>2. Test Models Loading</h2>";
        try {
            $this->load->model('indeks_model');
            echo "✅ Indeks Model: OK<br>";
        } catch (Exception $e) {
            echo "❌ Indeks Model: FAILED - " . $e->getMessage() . "<br>";
        }
        
        try {
            $this->load->model('antrian_model');
            echo "✅ Antrian Model: OK<br>";
        } catch (Exception $e) {
            echo "❌ Antrian Model: FAILED - " . $e->getMessage() . "<br>";
        }
        
        // Test 3: Helper Functions
        echo "<h2>3. Test Helper Functions</h2>";
        try {
            if (function_exists('validasi_huruf_indeks')) {
                echo "✅ validasi_huruf_indeks: OK<br>";
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Test A: " . (validasi_huruf_indeks('A') ? 'Valid' : 'Invalid') . "<br>";
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Test X: " . (validasi_huruf_indeks('X') ? 'Valid' : 'Invalid') . "<br>";
            } else {
                echo "❌ validasi_huruf_indeks: NOT FOUND<br>";
            }
        } catch (Exception $e) {
            echo "❌ validasi_huruf_indeks: ERROR - " . $e->getMessage() . "<br>";
        }
        
        try {
            if (function_exists('format_nomor_antrian')) {
                echo "✅ format_nomor_antrian: OK<br>";
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Test A1: " . format_nomor_antrian('A', 1) . "<br>";
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Test B15: " . format_nomor_antrian('B', 15) . "<br>";
            } else {
                echo "❌ format_nomor_antrian: NOT FOUND<br>";
            }
        } catch (Exception $e) {
            echo "❌ format_nomor_antrian: ERROR - " . $e->getMessage() . "<br>";
        }
        
        try {
            if (function_exists('is_jam_operasional')) {
                echo "✅ is_jam_operasional: OK<br>";
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Jam sekarang: " . date('H:i') . "<br>";
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Status: " . (is_jam_operasional() ? 'BUKA' : 'TUTUP') . "<br>";
            } else {
                echo "❌ is_jam_operasional: NOT FOUND<br>";
            }
        } catch (Exception $e) {
            echo "❌ is_jam_operasional: ERROR - " . $e->getMessage() . "<br>";
        }
        
        // Test 4: Database Tables
        echo "<h2>4. Test Database Tables</h2>";
        try {
            $indeks_count = $this->db->count_all('indeks');
            echo "✅ Table 'indeks': " . $indeks_count . " records<br>";
            
            if ($indeks_count > 0) {
                $indeks_sample = $this->db->get('indeks', 3)->result();
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Sample data:<br>";
                foreach ($indeks_sample as $idx) {
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ID: {$idx->id}, Huruf: {$idx->huruf}, Keterangan: {$idx->keterangan}<br>";
                }
            }
        } catch (Exception $e) {
            echo "❌ Table 'indeks': ERROR - " . $e->getMessage() . "<br>";
        }
        
        try {
            $antrian_count = $this->db->count_all('id_antrian');
            echo "✅ Table 'id_antrian': " . $antrian_count . " records<br>";
        } catch (Exception $e) {
            echo "❌ Table 'id_antrian': ERROR - " . $e->getMessage() . "<br>";
        }
        
        // Test 5: Test Create Antrian
        echo "<h2>5. Test Create Antrian</h2>";
        try {
            // Test dengan indeks A
            $indeks_a = $this->db->where('huruf', 'A')->get('indeks')->row();
            if ($indeks_a) {
                echo "✅ Indeks A ditemukan: ID {$indeks_a->id}<br>";
                
                // Test get_next_number
                $next_number = $this->antrian_model->get_next_number($indeks_a->id, date('Y-m-d'));
                echo "✅ Next number untuk A: {$next_number}<br>";
                
                // Test format_nomor_antrian
                $nomor_str = format_nomor_antrian('A', $next_number);
                echo "✅ Nomor antrian string: {$nomor_str}<br>";
                
                // Test insert (tidak disimpan permanen)
                $test_data = array(
                    'tanggal_waktu' => date('Y-m-d H:i:s'),
                    'indeks_antrian' => $indeks_a->id,
                    'nomor_loket' => 1,
                    'nomor_antrian' => $next_number,
                    'nomor_antrian_str' => $nomor_str,
                    'status_panggil' => 'menunggu'
                );
                
                echo "✅ Test data siap: " . json_encode($test_data) . "<br>";
                
            } else {
                echo "❌ Indeks A tidak ditemukan<br>";
            }
        } catch (Exception $e) {
            echo "❌ Test create antrian: ERROR - " . $e->getMessage() . "<br>";
        }
        
        // Test 6: Routes
        echo "<h2>6. Test Routes</h2>";
        echo "✅ Base URL: " . base_url() . "<br>";
        echo "✅ Visitor URL: " . base_url('visitor') . "<br>";
        echo "✅ Test URL: " . base_url('test') . "<br>";
        
        echo "<hr>";
        echo "<h2>Links Test</h2>";
        echo "<a href='" . base_url('visitor') . "' target='_blank'>Test Visitor Page</a><br>";
        echo "<a href='" . base_url('test') . "' target='_blank'>Test This Page</a><br>";
        
        echo "<hr>";
        echo "<p><strong>Jika semua test berhasil, coba buat antrian di halaman visitor.</strong></p>";
        echo "<p><strong>Jika ada error, periksa error log di: application/logs/</strong></p>";
    }
    
    /**
     * Test create antrian langsung
     */
    public function test_create_antrian() {
        echo "<h1>Test Create Antrian</h1>";
        
        try {
            $this->load->database();
            $this->load->model('indeks_model');
            $this->load->model('antrian_model');
            
            // Test dengan indeks A
            $indeks = $this->indeks_model->get_by_huruf('A');
            if (!$indeks) {
                echo "❌ Indeks A tidak ditemukan<br>";
                return;
            }
            
            echo "✅ Indeks A: ID {$indeks->id}, Huruf {$indeks->huruf}<br>";
            
            $tanggal = date('Y-m-d');
            $next_number = $this->antrian_model->get_next_number($indeks->id, $tanggal);
            echo "✅ Next number: {$next_number}<br>";
            
            $nomor_str = format_nomor_antrian('A', $next_number);
            echo "✅ Nomor string: {$nomor_str}<br>";
            
            // Buat data antrian
            $antrian_data = array(
                'tanggal_waktu' => date('Y-m-d H:i:s'),
                'indeks_antrian' => $indeks->id,
                'nomor_loket' => 1,
                'nomor_antrian' => $next_number,
                'nomor_antrian_str' => $nomor_str,
                'status_panggil' => 'menunggu'
            );
            
            echo "✅ Data siap: " . json_encode($antrian_data) . "<br>";
            
            // Insert ke database
            $antrian_id = $this->antrian_model->create($antrian_data);
            
            if ($antrian_id) {
                echo "✅ Antrian berhasil dibuat dengan ID: {$antrian_id}<br>";
                
                // Ambil data yang baru dibuat
                $antrian = $this->antrian_model->get_by_id($antrian_id);
                if ($antrian) {
                    echo "✅ Data antrian: " . json_encode($antrian) . "<br>";
                } else {
                    echo "❌ Gagal mengambil data antrian<br>";
                }
            } else {
                echo "❌ Gagal membuat antrian<br>";
            }
            
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "<br>";
            echo "Stack trace: " . $e->getTraceAsString() . "<br>";
        }
    }

    /**
     * Test sederhana untuk debugging
     */
    public function test_simple() {
        echo "<h1>Test Simple</h1>";
        echo "<hr>";
        
        // Test 1: Basic PHP
        echo "<h3>1. Basic PHP Test</h3>";
        echo "PHP Version: " . phpversion() . "<br>";
        echo "Current Time: " . date('Y-m-d H:i:s') . "<br>";
        echo "✅ Basic PHP: OK<br>";
        
        // Test 2: CodeIgniter
        echo "<h3>2. CodeIgniter Test</h3>";
        echo "CI Version: " . CI_VERSION . "<br>";
        echo "Base URL: " . base_url() . "<br>";
        echo "✅ CodeIgniter: OK<br>";
        
        // Test 3: Database Connection
        echo "<h3>3. Database Connection Test</h3>";
        try {
            $this->load->database();
            echo "✅ Database connection: OK<br>";
            
            // Test table exists
            $tables = $this->db->list_tables();
            echo "Tables found: " . implode(', ', $tables) . "<br>";
            
            if (in_array('indeks', $tables)) {
                echo "✅ Table 'indeks': EXISTS<br>";
                
                // Test count
                $count = $this->db->count_all('indeks');
                echo "Records in 'indeks': {$count}<br>";
                
                if ($count > 0) {
                    $sample = $this->db->get('indeks', 1)->row();
                    echo "Sample data: ID={$sample->id}, Huruf={$sample->huruf}, Keterangan={$sample->keterangan}<br>";
                }
            } else {
                echo "❌ Table 'indeks': NOT FOUND<br>";
            }
            
            if (in_array('id_antrian', $tables)) {
                echo "✅ Table 'id_antrian': EXISTS<br>";
                $count = $this->db->count_all('id_antrian');
                echo "Records in 'id_antrian': {$count}<br>";
            } else {
                echo "❌ Table 'id_antrian': NOT FOUND<br>";
            }
            
        } catch (Exception $e) {
            echo "❌ Database connection: FAILED - " . $e->getMessage() . "<br>";
        }
        
        // Test 4: Helper Functions
        echo "<h3>4. Helper Functions Test</h3>";
        
        $functions = array(
            'validasi_huruf_indeks',
            'format_nomor_antrian',
            'is_jam_operasional',
            'format_tanggal_indonesia',
            'format_waktu_singkat',
            'get_status_antrian_text'
        );
        
        foreach ($functions as $func) {
            if (function_exists($func)) {
                echo "✅ {$func}: EXISTS<br>";
                
                // Test specific functions
                if ($func == 'validasi_huruf_indeks') {
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;Test A: " . (validasi_huruf_indeks('A') ? 'Valid' : 'Invalid') . "<br>";
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;Test X: " . (validasi_huruf_indeks('X') ? 'Valid' : 'Invalid') . "<br>";
                }
                
                if ($func == 'format_nomor_antrian') {
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;Test A1: " . format_nomor_antrian('A', 1) . "<br>";
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;Test B15: " . format_nomor_antrian('B', 15) . "<br>";
                }
                
                if ($func == 'is_jam_operasional') {
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;Status: " . (is_jam_operasional() ? 'BUKA' : 'TUTUP') . "<br>";
                }
                
            } else {
                echo "❌ {$func}: NOT FOUND<br>";
            }
        }
        
        // Test 5: Models
        echo "<h3>5. Models Test</h3>";
        
        try {
            $this->load->model('indeks_model');
            echo "✅ Indeks Model: LOADED<br>";
            
            $all_indeks = $this->indeks_model->get_all();
            echo "Total indeks: " . count($all_indeks) . "<br>";
            
            if (count($all_indeks) > 0) {
                foreach ($all_indeks as $idx) {
                    echo "&nbsp;&nbsp;&nbsp;&nbsp;ID: {$idx->id}, Huruf: {$idx->huruf}, Keterangan: {$idx->keterangan}<br>";
                }
            }
            
        } catch (Exception $e) {
            echo "❌ Indeks Model: ERROR - " . $e->getMessage() . "<br>";
        }
        
        try {
            $this->load->model('antrian_model');
            echo "✅ Antrian Model: LOADED<br>";
            
            $next_number = $this->antrian_model->get_next_number(1, date('Y-m-d'));
            echo "Next number for indeks ID 1: {$next_number}<br>";
            
        } catch (Exception $e) {
            echo "❌ Antrian Model: ERROR - " . $e->getMessage() . "<br>";
        }
        
        // Test 6: Direct URL Test
        echo "<h3>6. Direct URL Test</h3>";
        echo "<a href='" . base_url('visitor/choose/A') . "' target='_blank'>Test: visitor/choose/A</a><br>";
        echo "<a href='" . base_url('visitor/waiting_summary') . "' target='_blank'>Test: visitor/waiting_summary</a><br>";
        
        echo "<hr>";
        echo "<p><strong>Jika semua test berhasil, coba buat antrian di halaman visitor.</strong></p>";
        echo "<p><strong>Jika ada error, periksa error log di: application/logs/</strong></p>";
    }

    /**
     * Test struktur database
     */
    public function test_database() {
        echo "<h1>Test Database Structure</h1>";
        echo "<hr>";
        
        try {
            $this->load->database();
            echo "✅ Database connection: OK<br>";
            
            // Test table structure
            echo "<h3>1. Table Structure Test</h3>";
            
            // Test table 'indeks'
            if ($this->db->table_exists('indeks')) {
                echo "✅ Table 'indeks': EXISTS<br>";
                
                $fields = $this->db->list_fields('indeks');
                echo "Fields: " . implode(', ', $fields) . "<br>";
                
                $count = $this->db->count_all('indeks');
                echo "Records: {$count}<br>";
                
                if ($count > 0) {
                    $sample = $this->db->get('indeks')->result();
                    echo "<h4>Sample Data:</h4>";
                    echo "<table border='1' style='border-collapse: collapse;'>";
                    echo "<tr><th>ID</th><th>Huruf</th><th>Keterangan</th><th>Status</th></tr>";
                    foreach ($sample as $row) {
                        echo "<tr>";
                        echo "<td>{$row->id}</td>";
                        echo "<td>{$row->huruf}</td>";
                        echo "<td>{$row->keterangan}</td>";
                        echo "<td>{$row->status}</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
            } else {
                echo "❌ Table 'indeks': NOT FOUND<br>";
            }
            
            echo "<br>";
            
            // Test table 'id_antrian'
            if ($this->db->table_exists('id_antrian')) {
                echo "✅ Table 'id_antrian': EXISTS<br>";
                
                $fields = $this->db->list_fields('id_antrian');
                echo "Fields: " . implode(', ', $fields) . "<br>";
                
                $count = $this->db->count_all('id_antrian');
                echo "Records: {$count}<br>";
                
                if ($count > 0) {
                    $sample = $this->db->get('id_antrian', 5)->result();
                    echo "<h4>Sample Data (max 5):</h4>";
                    echo "<table border='1' style='border-collapse: collapse;'>";
                    echo "<tr><th>ID</th><th>Tanggal</th><th>Indeks</th><th>Nomor</th><th>Status</th></tr>";
                    foreach ($sample as $row) {
                        echo "<tr>";
                        echo "<td>{$row->id}</td>";
                        echo "<td>{$row->tanggal_waktu}</td>";
                        echo "<td>{$row->indeks_antrian}</td>";
                        echo "<td>{$row->nomor_antrian}</td>";
                        echo "<td>{$row->status_panggil}</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
            } else {
                echo "❌ Table 'id_antrian': NOT FOUND<br>";
            }
            
            echo "<br>";
            
            // Test table 'sound_request'
            if ($this->db->table_exists('sound_request')) {
                echo "✅ Table 'sound_request': EXISTS<br>";
                
                $fields = $this->db->list_fields('sound_request');
                echo "Fields: " . implode(', ', $fields) . "<br>";
                
                $count = $this->db->count_all('sound_request');
                echo "Records: {$count}<br>";
            } else {
                echo "❌ Table 'sound_request': NOT FOUND<br>";
            }
            
            // Test foreign key relationships
            echo "<h3>2. Foreign Key Test</h3>";
            
            if ($this->db->table_exists('indeks') && $this->db->table_exists('id_antrian')) {
                $this->db->select('a.*, i.huruf, i.keterangan');
                $this->db->from('id_antrian a');
                $this->db->join('indeks i', 'i.id = a.indeks_antrian');
                $this->db->limit(3);
                
                $result = $this->db->get();
                
                if ($result->num_rows() > 0) {
                    echo "✅ JOIN test: SUCCESS<br>";
                    echo "Sample joined data:<br>";
                    foreach ($result->result() as $row) {
                        echo "&nbsp;&nbsp;&nbsp;&nbsp;ID: {$row->id}, Huruf: {$row->huruf}, Keterangan: {$row->keterangan}, Nomor: {$row->nomor_antrian}<br>";
                    }
                } else {
                    echo "⚠️ JOIN test: No data found<br>";
                }
            }
            
            // Test specific query for next number
            echo "<h3>3. Next Number Test</h3>";
            
            if ($this->db->table_exists('indeks') && $this->db->table_exists('id_antrian')) {
                $indeks_a = $this->db->where('huruf', 'A')->get('indeks')->row();
                
                if ($indeks_a) {
                    echo "✅ Indeks A found: ID {$indeks_a->id}<br>";
                    
                    $this->db->select('MAX(nomor_antrian) as max_nomor');
                    $this->db->from('id_antrian');
                    $this->db->where('indeks_antrian', $indeks_a->id);
                    $this->db->where('DATE(tanggal_waktu)', date('Y-m-d'));
                    
                    $result = $this->db->get()->row();
                    $max_nomor = $result ? $result->max_nomor : 0;
                    $next_number = $max_nomor + 1;
                    
                    echo "✅ Max number for A today: {$max_nomor}<br>";
                    echo "✅ Next number should be: {$next_number}<br>";
                    
                    // Test insert (tidak disimpan permanen)
                    $test_data = array(
                        'tanggal_waktu' => date('Y-m-d H:i:s'),
                        'indeks_antrian' => $indeks_a->id,
                        'nomor_loket' => 1,
                        'nomor_antrian' => $next_number,
                        'nomor_antrian_str' => 'A' . str_pad($next_number, 3, '0', STR_PAD_LEFT),
                        'status_panggil' => 'menunggu'
                    );
                    
                    echo "✅ Test data ready: " . json_encode($test_data) . "<br>";
                    
                } else {
                    echo "❌ Indeks A not found<br>";
                }
            }
            
        } catch (Exception $e) {
            echo "❌ Database Error: " . $e->getMessage() . "<br>";
            echo "Stack trace: " . $e->getTraceAsString() . "<br>";
        }
        
        echo "<hr>";
        echo "<p><strong>Jika ada masalah dengan struktur database, jalankan ulang script database_antrianv2.sql</strong></p>";
    }
}
