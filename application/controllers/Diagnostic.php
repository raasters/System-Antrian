<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnostic extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Comprehensive system diagnostic
     */
    public function index() {
        $results = array();
        
        // 1. Test database connection
        $results['database'] = $this->test_database();
        
        // 2. Test base URL configuration
        $results['base_url'] = $this->test_base_url();
        
        // 3. Test model loading
        $results['models'] = $this->test_models();
        
        // 4. Test API endpoints
        $results['api_endpoints'] = $this->test_api_endpoints();
        
        // 5. Test server configuration
        $results['server_config'] = $this->test_server_config();
        
        // Display results
        $this->display_results($results);
    }
    
    private function test_database() {
        $result = array('status' => 'ok', 'details' => array());
        
        try {
            // Test basic connection
            $this->load->database();
            $result['details']['connection'] = 'OK - Database connected';
            
            // Test if database exists
            $db_name = $this->db->database;
            $result['details']['database_name'] = $db_name;
            
            // Test table access
            $tables = array('id_antrian', 'indeks', 'site_setting');
            foreach ($tables as $table) {
                try {
                    $count = $this->db->count_all($table);
                    $result['details']['table_' . $table] = "OK - $count records";
                } catch (Exception $e) {
                    $result['details']['table_' . $table] = "ERROR - " . $e->getMessage();
                    $result['status'] = 'error';
                }
            }
            
        } catch (Exception $e) {
            $result['status'] = 'error';
            $result['details']['connection'] = 'ERROR - ' . $e->getMessage();
        }
        
        return $result;
    }
    
    private function test_base_url() {
        $result = array('status' => 'ok', 'details' => array());
        
        $result['details']['configured_base_url'] = base_url();
        $result['details']['current_url'] = current_url();
        $result['details']['server_name'] = $_SERVER['SERVER_NAME'] ?? 'Not set';
        $result['details']['http_host'] = $_SERVER['HTTP_HOST'] ?? 'Not set';
        $result['details']['server_addr'] = $_SERVER['SERVER_ADDR'] ?? 'Not set';
        $result['details']['request_uri'] = $_SERVER['REQUEST_URI'] ?? 'Not set';
        
        // Check if base_url matches current access method
        $current_protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $current_host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
        $expected_base = $current_protocol . $current_host . str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
        
        $result['details']['expected_base_url'] = $expected_base;
        $result['details']['base_url_matches'] = (base_url() === $expected_base) ? 'YES' : 'NO';
        
        return $result;
    }
    
    private function test_models() {
        $result = array('status' => 'ok', 'details' => array());
        
        $models = array('antrian_model', 'indeks_model', 'site_setting_model');
        
        foreach ($models as $model) {
            try {
                $this->load->model($model);
                $result['details'][$model] = 'OK - Model loaded';
                
                // Test basic method calls
                if ($model === 'antrian_model') {
                    $count = $this->antrian_model->count_by_status('menunggu');
                    $result['details'][$model . '_test'] = "OK - count_by_status returned: $count";
                } elseif ($model === 'indeks_model') {
                    $indeks = $this->indeks_model->get_all();
                    $result['details'][$model . '_test'] = "OK - get_all returned: " . count($indeks) . " records";
                }
                
            } catch (Exception $e) {
                $result['status'] = 'error';
                $result['details'][$model] = 'ERROR - ' . $e->getMessage();
            }
        }
        
        return $result;
    }
    
    private function test_api_endpoints() {
        $result = array('status' => 'ok', 'details' => array());
        
        // Test internal API calls
        $endpoints = array(
            'visitor/waiting_summary',
            'display/get_display_data'
        );
        
        foreach ($endpoints as $endpoint) {
            $url = base_url($endpoint);
            $result['details'][$endpoint . '_url'] = $url;
            
            // Simple test - we'll just check if URL is properly formed
            if (filter_var($url, FILTER_VALIDATE_URL)) {
                $result['details'][$endpoint . '_url_valid'] = 'YES';
            } else {
                $result['details'][$endpoint . '_url_valid'] = 'NO';
                $result['status'] = 'warning';
            }
        }
        
        return $result;
    }
    
    private function test_server_config() {
        $result = array('status' => 'ok', 'details' => array());
        
        $result['details']['php_version'] = PHP_VERSION;
        $result['details']['ci_environment'] = ENVIRONMENT;
        $result['details']['mysqli_extension'] = extension_loaded('mysqli') ? 'YES' : 'NO';
        $result['details']['curl_extension'] = extension_loaded('curl') ? 'YES' : 'NO';
        $result['details']['json_extension'] = extension_loaded('json') ? 'YES' : 'NO';
        
        // Check write permissions
        $cache_dir = APPPATH . 'cache/';
        $result['details']['cache_writable'] = is_writable($cache_dir) ? 'YES' : 'NO';
        
        $logs_dir = APPPATH . 'logs/';
        $result['details']['logs_writable'] = is_writable($logs_dir) ? 'YES' : 'NO';
        
        return $result;
    }
    
    private function display_results($results) {
        echo "<!DOCTYPE html>";
        echo "<html><head><title>ANTRIANV2 - System Diagnostic</title>";
        echo "<style>";
        echo "body { font-family: Arial, sans-serif; margin: 20px; }";
        echo ".section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }";
        echo ".ok { background-color: #d4edda; border-color: #c3e6cb; }";
        echo ".warning { background-color: #fff3cd; border-color: #ffeaa7; }";
        echo ".error { background-color: #f8d7da; border-color: #f5c6cb; }";
        echo ".detail { margin: 5px 0; padding: 5px; background: #f8f9fa; border-radius: 3px; }";
        echo "h1 { color: #333; }";
        echo "h2 { color: #666; margin-top: 0; }";
        echo "</style></head><body>";
        
        echo "<h1>ANTRIANV2 System Diagnostic Report</h1>";
        echo "<p><strong>Generated:</strong> " . date('Y-m-d H:i:s') . "</p>";
        echo "<p><strong>Access URL:</strong> " . current_url() . "</p>";
        
        foreach ($results as $section => $data) {
            $class = $data['status'];
            echo "<div class='section $class'>";
            echo "<h2>" . ucwords(str_replace('_', ' ', $section)) . " - " . strtoupper($data['status']) . "</h2>";
            
            foreach ($data['details'] as $key => $value) {
                echo "<div class='detail'><strong>$key:</strong> $value</div>";
            }
            
            echo "</div>";
        }
        
        echo "<div class='section'>";
        echo "<h2>Quick Actions</h2>";
        echo "<p><a href='" . base_url('test') . "'>Run System Test</a></p>";
        echo "<p><a href='" . base_url('visitor') . "'>Go to Visitor Page</a></p>";
        echo "<p><a href='" . base_url('display') . "'>Go to Display Page</a></p>";
        echo "</div>";
        
        echo "</body></html>";
    }
}
