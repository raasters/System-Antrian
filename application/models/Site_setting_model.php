<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Site_setting_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'site_setting';
    }
    
    /**
     * Ambil semua setting
     */
    public function get_all() {
        return $this->db->get($this->table)->result();
    }
    
    /**
     * Ambil setting berdasarkan variable
     */
    public function get_by_var($setting_var) {
        $this->db->where('setting_var', $setting_var);
        $result = $this->db->get($this->table)->row();
        return $result ? $result->setting_val : null;
    }
    
    /**
     * Update setting
     */
    public function update_setting($setting_var, $setting_val) {
        try {
            $this->db->where('setting_var', $setting_var);
            $result = $this->db->update($this->table, array('setting_val' => $setting_val));
            
            if ($result === false) {
                log_message('error', 'Site_setting_model: Failed to update setting ' . $setting_var . ' with value ' . $setting_val);
                return false;
            }
            
            log_message('info', 'Site_setting_model: Successfully updated setting ' . $setting_var . ' to ' . $setting_val);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Site_setting_model: Exception updating setting ' . $setting_var . ': ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Insert setting baru
     */
    public function insert_setting($setting_var, $setting_val) {
        try {
            // Check if setting already exists
            if ($this->setting_exists($setting_var)) {
                log_message('warning', 'Site_setting_model: Setting ' . $setting_var . ' already exists, cannot insert');
                return false; // Don't insert if already exists
            }
            
            $data = array(
                'setting_var' => $setting_var,
                'setting_val' => $setting_val
            );
            
            $result = $this->db->insert($this->table, $data);
            
            if ($result === false) {
                log_message('error', 'Site_setting_model: Failed to insert setting ' . $setting_var . ' with value ' . $setting_val);
                return false;
            }
            
            log_message('info', 'Site_setting_model: Successfully inserted setting ' . $setting_var . ' with value ' . $setting_val);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Site_setting_model: Exception inserting setting ' . $setting_var . ': ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Ambil jumlah loket dari setting
     */
    public function get_jumlah_loket() {
        $jumlah = $this->get_by_var('jumlah_loket');
        return $jumlah ? (int)$jumlah : 8; // Default 8 jika tidak ada setting
    }
    
    /**
     * Ambil URL video dari setting
     */
    public function get_video_url() {
        $url = $this->get_by_var('video_url');
        return $url ? $url : 'assets/videos/RSUD R.A. Kartini Jepara.mp4'; // Default video
    }
    
    /**
     * Set jumlah loket
     */
    public function set_jumlah_loket($jumlah) {
        if ($this->get_by_var('jumlah_loket')) {
            return $this->update_setting('jumlah_loket', $jumlah);
        } else {
            return $this->insert_setting('jumlah_loket', $jumlah);
        }
    }
    
    /**
     * Set URL video
     */
    public function set_video_url($url) {
        if ($this->get_by_var('video_url')) {
            return $this->update_setting('video_url', $url);
        } else {
            return $this->insert_setting('video_url', $url);
        }
    }
    

    
    /**
     * Cek apakah setting exists
     */
    public function setting_exists($setting_var) {
        $this->db->where('setting_var', $setting_var);
        return $this->db->count_all_results($this->table) > 0;
    }
    
    /**
     * Hapus setting
     */
    public function delete_setting($setting_var) {
        $this->db->where('setting_var', $setting_var);
        return $this->db->delete($this->table);
    }
    
    /**
     * Get multiple settings
     */
    public function get_multiple_settings($setting_vars) {
        if (!is_array($setting_vars)) {
            return array();
        }
        
        $this->db->where_in('setting_var', $setting_vars);
        $results = $this->db->get($this->table)->result();
        
        $settings = array();
        foreach ($results as $result) {
            $settings[$result->setting_var] = $result->setting_val;
        }
        
        return $settings;
    }
    
    /**
     * Update multiple settings
     */
    public function update_multiple_settings($settings) {
        if (!is_array($settings)) {
            return false;
        }
        
        $success = true;
        foreach ($settings as $setting_var => $setting_val) {
            if ($this->setting_exists($setting_var)) {
                if (!$this->update_setting($setting_var, $setting_val)) {
                    $success = false;
                }
            } else {
                if (!$this->insert_setting($setting_var, $setting_val)) {
                    $success = false;
                }
            }
        }
        
        return $success;
    }
    
    /**
     * Reset settings ke default
     */
    public function reset_to_default() {
        $default_settings = array(
            'jumlah_loket' => '8',
            'video_url' => 'assets/videos/RSUD R.A. Kartini Jepara.mp4'
        );
        
        return $this->update_multiple_settings($default_settings);
    }
    
    /**
     * Backup settings
     */
    public function backup_settings() {
        return $this->get_all();
    }
    
    /**
     * Restore settings dari backup
     */
    public function restore_settings($backup_data) {
        if (!is_array($backup_data)) {
            return false;
        }
        
        // Clear existing settings
        $this->db->truncate($this->table);
        
        // Restore from backup
        return $this->db->insert_batch($this->table, $backup_data);
    }
    
    /**
     * Clean duplicate settings
     */
    public function clean_duplicates() {
        // Get all settings
        $settings = $this->get_all();
        $unique_settings = array();
        
        // Keep only unique settings (last occurrence wins)
        foreach ($settings as $setting) {
            $unique_settings[$setting->setting_var] = $setting->setting_val;
        }
        
        // Clear table
        $this->db->truncate($this->table);
        
        // Re-insert unique settings
        $success = true;
        foreach ($unique_settings as $var => $val) {
            if (!$this->db->insert($this->table, array(
                'setting_var' => $var,
                'setting_val' => $val
            ))) {
                $success = false;
            }
        }
        
        return $success;
    }
    
    /**
     * Get setting count
     */
    public function get_setting_count() {
        return $this->db->count_all($this->table);
    }
    
    /**
     * Get duplicate count
     */
    public function get_duplicate_count() {
        $this->db->select('setting_var, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->group_by('setting_var');
        $this->db->having('COUNT(*) > 1');
        
        $duplicates = $this->db->get()->result();
        return count($duplicates);
    }
}
