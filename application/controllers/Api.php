<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * API untuk membuat antrian baru
     */
    public function antrian_create() {
        $huruf = $this->input->post('huruf');
        
        if (!$huruf || !validasi_huruf_indeks($huruf)) {
            $this->output->set_status_header(400);
            echo json_encode(array('error' => 'Huruf indeks tidak valid'));
            return;
        }
        
        $indeks = $this->indeks_model->get_by_huruf($huruf);
        if (!$indeks) {
            $this->output->set_status_header(400);
            echo json_encode(array('error' => 'Indeks tidak ditemukan'));
            return;
        }
        
        $tanggal = date('Y-m-d');
        $nomor_antrian = $this->antrian_model->get_next_number($indeks->id, $tanggal);
        $nomor_antrian_str = format_nomor_antrian($huruf, $nomor_antrian);
        
        $antrian_data = array(
            'tanggal_waktu' => date('Y-m-d H:i:s'),
            'indeks_antrian' => $indeks->id,
            'nomor_loket' => 1,
            'nomor_antrian' => $nomor_antrian,
            'nomor_antrian_str' => $nomor_antrian_str,
            'status_panggil' => 'menunggu'
        );
        
        $antrian_id = $this->antrian_model->create($antrian_data);
        
        if ($antrian_id) {
            $response = array('success' => true, 'id' => $antrian_id);
        } else {
            $response = array('success' => false, 'error' => 'Gagal membuat antrian');
        }
        
        $this->output->set_content_type('application/json');
        echo json_encode($response);
    }
    
    /**
     * API untuk status antrian
     */
    public function antrian_status() {
        $menunggu = $this->antrian_model->count_by_status('menunggu');
        $dipanggil = $this->antrian_model->count_by_status('dipanggil');
        $selesai = $this->antrian_model->count_by_status('selesai');
        
        $response = array(
            'success' => true,
            'data' => array(
                'menunggu' => $menunggu,
                'dipanggil' => $dipanggil,
                'selesai' => $selesai
            )
        );
        
        $this->output->set_content_type('application/json');
        echo json_encode($response);
    }
}
