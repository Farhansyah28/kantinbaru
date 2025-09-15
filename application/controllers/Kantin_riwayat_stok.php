<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kantin Riwayat Stok Controller
 * Menangani riwayat perubahan stok
 */
class Kantin_riwayat_stok extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Menu_kantin_model');
        $this->load->model('Riwayat_stok_model');
    }
    
    /**
     * Halaman Riwayat Stok
     */
    public function riwayat_stok() {
        // Authentication sudah di-handle oleh MY_Controller

        // Ambil data dengan limit untuk performa
        $limit = 100; // Batasi 100 record pertama
        $data['riwayat_stok'] = $this->Riwayat_stok_model->get_all_riwayat($limit);
        $data['total_records'] = $this->Riwayat_stok_model->get_riwayat_count();
        $data['menu_kantin'] = $this->Menu_kantin_model->get_all_menu();

        $data['title'] = 'Riwayat Stok';
        $data['page_title'] = 'Riwayat Perubahan Stok';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Riwayat Stok', 'active' => true)
        );
        $data['content_view'] = 'kantin/riwayat_stok_content';

        load_admin_template('kantin/riwayat_stok_content', $data);
    }
    
    /**
     * Filter Riwayat Stok
     */
    public function filter_riwayat() {
        $this->output->set_content_type('application/json');
        
        try {
            $menu_id = $this->input->post('menu_id');
            $tanggal_awal = $this->input->post('tanggal_awal');
            $tanggal_akhir = $this->input->post('tanggal_akhir');
            
            $riwayat = $this->Riwayat_stok_model->get_riwayat_by_date_range($tanggal_awal, $tanggal_akhir);
            
            echo json_encode(array(
                'status' => 'success',
                'data' => $riwayat
            ));
            
        } catch (Exception $e) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
}
