<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kantin Stok Controller
 * Menangani management stok menu kantin
 */
class Kantin_stok extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Menu_kantin_model');
        $this->load->model('Riwayat_stok_model');
    }
    
    /**
     * Halaman Management Stok
     */
    public function stok() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('stok_management');

        $data['menu_kantin'] = $this->Menu_kantin_model->get_all_menu();

        $data['title'] = 'Management Stok';
        $data['page_title'] = 'Management Stok Menu Kantin';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Management Stok', 'active' => true)
        );
        $data['content_view'] = 'kantin/stok_content';

        load_admin_template('kantin/stok_content', $data);
    }
    
    /**
     * Update Stok
     */
    public function update_stok() {
        // Set content type untuk JSON response
        $this->output->set_content_type('application/json');
        
        try {
            $menu_id = $this->input->post('menu_id');
            $jenis = $this->input->post('jenis');
            $jumlah = $this->input->post('jumlah');
            $harga_beli = $this->input->post('harga_beli');
            $keterangan = $this->input->post('keterangan');

            // Validasi input
            if (empty($menu_id) || empty($jenis) || empty($jumlah)) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Data yang diperlukan tidak lengkap'
                ));
                return;
            }

            $result = $this->Riwayat_stok_model->update_stok($menu_id, $jenis, $jumlah, $harga_beli, $keterangan);

            if ($result && isset($result['status'])) {
                echo json_encode($result);
            } else {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan saat memproses data'
                ));
            }

        } catch (Exception $e) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
}

