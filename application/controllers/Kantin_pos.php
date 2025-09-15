<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kantin POS Controller
 * Menangani operasi Point of Sales (POS)
 */
class Kantin_pos extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        ob_start(); // Start output buffering to prevent header errors
        $this->load->model('Menu_kantin_model');
        $this->load->model('Riwayat_stok_model');
        // Model dan library sudah di-autoload
        // Helper sudah di-load oleh MY_Controller
    }
    
    /**
     * POS (Point of Sales)
     */
    public function pos() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('pos_system');

        $data['menu_kantin'] = $this->Menu_kantin_model->get_all_menu();
        $data['kantins'] = $this->Kantin_model->get_all_kantin();
        $data['santris'] = $this->Kantin_model->get_all_santri();
        $data['ustadzs'] = $this->Kantin_model->get_all_ustadz();

        $data['title'] = 'POS (Point of Sales)';
        $data['page_title'] = 'POS (Point of Sales)';
        $data['content_view'] = 'kantin/pos_content';

        load_admin_template('kantin/pos_content', $data);
    }
    
    /**
     * Process transaction
     */
    public function process_transaction() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('pos_system'); // TAMBAHKAN PERMISSION CHECK
        
        header('Content-Type: application/json');
        
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
            return;
        }

        $raw_input = file_get_contents('php://input');
        
        $input = json_decode($raw_input, true);
        
        if (!$input) {
            log_message('error', 'JSON decode failed. Raw input: ' . $raw_input);
            echo json_encode(array('status' => 'error', 'message' => 'Invalid input', 'debug' => $raw_input));
            return;
        }
        

        try {
            $kantin_id = $input['kantin_id'];
            $pembeli_id = $input['pembeli_id'];
            $pembeli_type = $input['tipe_pembeli']; // Fix: gunakan tipe_pembeli dari JavaScript
            $items = $input['items'];
            $total = $input['total'];
            $metode_pembayaran = $input['metode_pembayaran'] ?? 'tunai';

            // Validate input
            if (empty($kantin_id) || empty($pembeli_id) || empty($pembeli_type) || empty($items)) {
                echo json_encode(array('status' => 'error', 'message' => 'Missing required fields: kantin_id, pembeli_id, tipe_pembeli, items'));
                return;
            }
            
            // Validate pembeli_type
            if (!in_array($pembeli_type, ['Santri', 'Ustadz', 'Ustadzah'])) {
                echo json_encode(array('status' => 'error', 'message' => 'Tipe pembeli tidak valid: ' . $pembeli_type));
                return;
            }

            // Process transaction - parameter sesuai dengan Kantin_model
            $result = $this->Kantin_model->process_transaction($pembeli_type, $pembeli_id, $kantin_id, $metode_pembayaran, $items);
            
            if ($result['status'] === 'success') {
                echo json_encode(array('status' => 'success', 'message' => 'Transaction processed successfully', 'data' => $result));
            } else {
                echo json_encode(array('status' => 'error', 'message' => $result['message']));
            }
        } catch (Exception $e) {
            log_message('error', 'Transaction error: ' . $e->getMessage());
            echo json_encode(array('status' => 'error', 'message' => 'Transaction failed'));
        }
    }
    
    /**
     * Get all santri for POS
     */
    public function get_all_santri() {
        // Authentication sudah di-handle oleh MY_Controller
        
        header('Content-Type: application/json');
        
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array());
            return;
        }

        try {
            $santris = $this->Kantin_model->get_all_santri();
            echo json_encode($santris);
        } catch (Exception $e) {
            log_message('error', 'Get santri error: ' . $e->getMessage());
            echo json_encode(array());
        }
    }
    
    
    /**
     * Get pembeli by kantin with tipe pembeli filter
     */
    public function get_pembeli_by_kantin() {
        // Authentication sudah di-handle oleh MY_Controller
        
        header('Content-Type: application/json');
        
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
            return;
        }

        $kantin_id = $this->input->get('kantin_id');
        $tipe_pembeli = $this->input->get('tipe_pembeli'); // TAMBAHKAN parameter tipe_pembeli
        
        if (!$kantin_id) {
            echo json_encode(array('status' => 'error', 'message' => 'Kantin ID required'));
            return;
        }

        try {
            // Ambil data kantin untuk menentukan jenis kelamin
            $kantin = $this->Kantin_model->get_kantin_by_id($kantin_id);
            if (!$kantin) {
                echo json_encode(array('status' => 'error', 'message' => 'Kantin tidak valid'));
                return;
            }

            $jenis_kelamin = ($kantin->jenis === 'putra') ? 'L' : 'P';
            $pembeli = array();

            // Filter berdasarkan tipe pembeli
            if ($tipe_pembeli === 'Santri') {
                $pembeli = $this->Kantin_model->get_santri_by_gender_with_saldo($jenis_kelamin);
            } elseif ($tipe_pembeli === 'Ustadz') {
                $pembeli = $this->Kantin_model->get_all_ustadz();
            } else {
                // Fallback: ambil semua pembeli (untuk kompatibilitas)
                $pembeli = $this->Kantin_model->get_pembeli_by_kantin($kantin_id);
            }

            echo json_encode(array('status' => 'success', 'data' => $pembeli));
        } catch (Exception $e) {
            log_message('error', 'Get pembeli error: ' . $e->getMessage());
            echo json_encode(array('status' => 'error', 'message' => 'Failed to get pembeli'));
        }
    }
    
    /**
     * Get riwayat pembelian
     */
    public function get_riwayat_pembelian() {
        // Authentication sudah di-handle oleh MY_Controller
        
        header('Content-Type: application/json');
        
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
            return;
        }

        $kantin_id = $this->input->get('kantin_id');
        $pembeli_id = $this->input->get('pembeli_id');
        $pembeli_type = $this->input->get('pembeli_type');
        
        try {
            $riwayat = $this->Kantin_model->get_riwayat_pembelian($kantin_id, $pembeli_id, $pembeli_type);
            echo json_encode(array('status' => 'success', 'data' => $riwayat));
        } catch (Exception $e) {
            log_message('error', 'Get riwayat pembelian error: ' . $e->getMessage());
            echo json_encode(array('status' => 'error', 'message' => 'Failed to get riwayat pembelian'));
        }
    }
    
    /**
     * Get semua riwayat pembelian hari ini
     */
    public function get_riwayat_pembelian_hari_ini() {
        // Authentication sudah di-handle oleh MY_Controller
        
        header('Content-Type: application/json');
        
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
            return;
        }
        
        try {
            $riwayat = $this->Kantin_model->get_riwayat_pembelian_hari_ini();
            echo json_encode(array('status' => 'success', 'data' => $riwayat));
        } catch (Exception $e) {
            log_message('error', 'Get riwayat pembelian hari ini error: ' . $e->getMessage());
            echo json_encode(array('status' => 'error', 'message' => 'Failed to get riwayat pembelian hari ini'));
        }
    }

    /**
     * Get santri info untuk menampilkan sisa batas harian
     */
    public function get_santri_info() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('pos_system'); // Gunakan permission yang sama dengan POS
        
        header('Content-Type: application/json');
        
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
            return;
        }

        $santri_id = $this->input->get('santri_id');
        
        if (!$santri_id) {
            echo json_encode(array('status' => 'error', 'message' => 'Santri ID required'));
            return;
        }

        try {
            // Ambil data santri dengan saldo
            $santri = $this->Kantin_model->get_santri_by_id($santri_id);
            if (!$santri) {
                echo json_encode(array('status' => 'error', 'message' => 'Santri not found'));
                return;
            }

            // Ambil saldo jajan
            $saldo = $this->Kantin_model->get_saldo_santri($santri_id);
            
            // Ambil total transaksi hari ini
            $total_hari_ini = $this->Kantin_model->getTotalTransaksiHariIni($santri_id);
            
            // Hitung sisa batas harian
            $sisa_batas = $santri->batas_jajan_harian - $total_hari_ini;
            if ($sisa_batas < 0) $sisa_batas = 0;
            
            $data = array(
                'santri_id' => $santri->id,
                'nama' => $santri->nama,
                'nis' => $santri->nomor_induk,
                'saldo' => $saldo,
                'batas_harian' => $santri->batas_jajan_harian,
                'total_hari_ini' => $total_hari_ini,
                'sisa_batas' => $sisa_batas
            );
            
            echo json_encode(array('status' => 'success', 'data' => $data));
        } catch (Exception $e) {
            log_message('error', 'Get santri info error: ' . $e->getMessage());
            echo json_encode(array('status' => 'error', 'message' => 'Database error'));
        }
    }
}
