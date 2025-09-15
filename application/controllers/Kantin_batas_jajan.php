<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kantin Batas Jajan Controller
 * Menangani management batas jajan harian santri
 */
class Kantin_batas_jajan extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Kantin_model');
    }
    
    /**
     * Halaman Batas Jajan
     */
    public function batas_jajan() {
        // Authentication sudah di-handle oleh MY_Controller

        // Handle AJAX request for DataTables server-side processing
        if ($this->input->is_ajax_request()) {
            $this->batas_jajan_ajax();
            return;
        }

        // Load data untuk tampilan awal (hanya untuk info, DataTables akan load via AJAX)
        $data['santris'] = array(); // Kosongkan karena DataTables akan load via AJAX
        $data['riwayat_batas'] = $this->Kantin_model->getRiwayatBatasJajan(0, 10);

        $data['title'] = 'Management Batas Jajan Harian';
        $data['page_title'] = 'Batas Jajan Harian Santri';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Batas Jajan Harian', 'active' => true)
        );
        $data['content_view'] = 'kantin/batas_jajan_content';

        load_admin_template('kantin/batas_jajan_content', $data);
    }
    
    /**
     * AJAX handler untuk DataTables server-side processing
     */
    private function batas_jajan_ajax() {
        header('Content-Type: application/json');

        // DataTables parameters
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        $search = $this->input->post('search')['value'];
        $order_column = $this->input->post('order')[0]['column'];
        $order_dir = $this->input->post('order')[0]['dir'];

        // Column mapping for sorting
        $columns = array(
            0 => 'santri.nama',
            1 => 'sudah_digunakan',
            2 => 'sisa_batas',
            3 => 'status'
        );

        // Build query
        $this->db->select('santri.*, tabungan.saldo_jajan');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');

        // Search
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('santri.nama', $search);
            $this->db->or_like('santri.nomor_induk', $search);
            $this->db->group_end();
        }

        // Order
        if (isset($columns[$order_column])) {
            $this->db->order_by($columns[$order_column], $order_dir);
        } else {
            $this->db->order_by('santri.nama', 'ASC');
        }

        // Count total records
        $total_records = $this->db->count_all_results('', FALSE);

        // Limit
        $this->db->limit($length, $start);

        $query = $this->db->get();
        $santris = $query->result();

        // Process data untuk DataTables
        $data = array();
        foreach ($santris as $santri) {
            $batas_harian = $santri->batas_jajan_harian ?: 0;
            $sudah_digunakan = $this->Kantin_model->getTotalPenggunaanHarian($santri->id);
            $sisa_batas = $batas_harian - $sudah_digunakan;
            
            $status = 'Aman';
            $badge_class = 'success';
            if ($sisa_batas <= 0) {
                $status = 'Habis';
                $badge_class = 'danger';
            } elseif ($sisa_batas <= ($batas_harian * 0.2)) {
                $status = 'Hampir Habis';
                $badge_class = 'warning';
            }

            $data[] = array(
                $santri->nama,
                'Rp ' . number_format($sudah_digunakan, 0, ',', '.'),
                'Rp ' . number_format($sisa_batas, 0, ',', '.'),
                '<span class="badge badge-' . $badge_class . '">' . $status . '</span>',
                '<button class="btn btn-sm btn-primary" onclick="updateBatas(' . $santri->id . ', \'' . $santri->nama . '\', ' . $batas_harian . ')">Update</button>'
            );
        }

        echo json_encode(array(
            'draw' => $draw,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_records,
            'data' => $data
        ));
    }
    
    /**
     * Update Batas Jajan
     */
    public function update_batas_jajan() {
        $this->output->set_content_type('application/json');
        
        try {
            $santri_id = $this->input->post('santri_id');
            $batas_baru = $this->input->post('batas_baru');
            $keterangan = $this->input->post('keterangan');
            
            if (empty($santri_id) || empty($batas_baru)) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Data yang diperlukan tidak lengkap'
                ));
                return;
            }
            
            $result = $this->Kantin_model->updateBatasJajan($santri_id, $batas_baru, $keterangan);
            
            if ($result['status'] === 'success') {
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Batas jajan berhasil diupdate'
                ));
            } else {
                echo json_encode($result);
            }
            
        } catch (Exception $e) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
}











