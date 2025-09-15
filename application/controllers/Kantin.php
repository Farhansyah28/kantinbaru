<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kantin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        ob_start(); // Start output buffering to prevent header errors
        $this->load->model('Menu_kantin_model');
        $this->load->model('Riwayat_stok_model');
        // Model dan library sudah di-autoload
        // Helper sudah di-load oleh MY_Controller
    }

    // POS (Point of Sales)
    public function pos() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('pos_system');

        // Get gender and kantin filters
        $gender_filter = $this->get_gender_filter();
        $kantin_filter = $this->get_kantin_filter();
        
        $data['menu_kantin'] = $this->Menu_kantin_model->get_all_menu($kantin_filter);
        $data['kantins'] = $this->Kantin_model->get_all_kantin($kantin_filter);
        $data['santris'] = $this->Kantin_model->get_all_santri($gender_filter);
        $data['ustadzs'] = $this->Kantin_model->get_all_ustadz();

        $data['title'] = 'POS Kantin';
        $data['page_title'] = 'Point of Sales Kantin';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'POS', 'active' => true)
        );
        $data['content_view'] = 'kantin/pos_content';

        load_admin_template('kantin/pos_content', $data);
    }

    // Process Transaction
    public function process_transaction() {
        header('Content-Type: application/json');
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
            return;
        }


        if (!$this->session->userdata('user_id')) {
            echo json_encode(array('status' => 'error', 'message' => 'User ID not found'));
            return;
        }

        $tipe_pembeli = $this->input->post('tipe_pembeli');
        $pembeli_id = $this->input->post('pembeli_id');
        $kantin_id = $this->input->post('kantin_id');
        $metode_pembayaran = $this->input->post('metode_pembayaran');
        $items = json_decode($this->input->post('items'), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid items JSON'));
            return;
        }


        if (empty($tipe_pembeli) || empty($pembeli_id) || empty($kantin_id) || empty($items)) {
            echo json_encode(array('status' => 'error', 'message' => 'Data tidak lengkap'));
            return;
        }

        try {
            $result = $this->Kantin_model->process_transaction($tipe_pembeli, $pembeli_id, $kantin_id, $metode_pembayaran, $items);

            ob_end_clean(); // Clear output buffer
            echo json_encode($result);
        } catch (Exception $e) {
            log_message('error', 'Process Transaction Exception: ' . $e->getMessage());
            ob_end_clean();
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ));
        }
    }

    // Menu Kantin
    public function menu() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }

        // Get kantin filter
        $kantin_filter = $this->get_kantin_filter();
        
        $data['menu_kantin'] = $this->Menu_kantin_model->get_all_menu($kantin_filter);
        $data['kantins'] = $this->Kantin_model->get_all_kantin($kantin_filter);

        $data['title'] = 'Menu Kantin';
        $data['page_title'] = 'Daftar Menu Kantin';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Menu Kantin', 'active' => true)
        );
        $data['content_view'] = 'kantin/menu_content';

        load_admin_template('kantin/menu_content', $data);
    }

    // Management Stok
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

    // Riwayat Stok
    public function riwayat_stok() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('stok_management');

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

    // AJAX untuk POS
    public function get_menu_by_kantin() {
        $kantin_id = $this->input->post('kantin_id');
        $menu = $this->Menu_kantin_model->get_menu_by_kantin($kantin_id);

        echo json_encode($menu);
    }

    // AJAX endpoint untuk search pemilik
    public function search_pemilik() {
        $keyword = $this->input->get('q');
        
        if (empty($keyword)) {
            echo json_encode(array());
            return;
        }
        
        $this->load->model('Pemilik_model');
        $pemiliks = $this->Pemilik_model->search_pemilik($keyword);
        
        $results = array();
        foreach ($pemiliks as $pemilik) {
            $menu_count = $this->Pemilik_model->get_menu_count_by_pemilik($pemilik->pemilik);
            $results[] = array(
                'id' => $pemilik->pemilik,
                'text' => $pemilik->pemilik . ' (' . $menu_count . ' menu)',
                'menu_count' => $menu_count
            );
        }
        
        echo json_encode($results);
    }

    // CRUD Menu Kantin
    public function create_menu() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('kantin_management');

        // Ambil data kantin untuk dropdown
        $data['kantins'] = $this->Kantin_model->get_all_kantin();
        
        // Ambil data pemilik untuk dropdown
        $this->load->model('Pemilik_model');
        $data['pemiliks'] = $this->Pemilik_model->get_all_pemilik();
        
        // Tentukan kantin default berdasarkan gender operator
        $user_gender = $this->session->userdata('gender');
        $default_kantin_id = null;
        
        if ($user_gender == 'L') {
            // Operator laki-laki → Kantin Putra
            $default_kantin_id = 5; // ID Kantin Putra
        } elseif ($user_gender == 'P') {
            // Operator perempuan → Kantin Putri  
            $default_kantin_id = 6; // ID Kantin Putri
        }
        
        $data['default_kantin_id'] = $default_kantin_id;
        $data['user_gender'] = $user_gender;

        $data['title'] = 'Tambah Menu Kantin';
        $data['page_title'] = 'Tambah Menu Kantin Baru';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Menu Kantin', 'url' => base_url('kantin/menu')),
            array('text' => 'Tambah Menu', 'active' => true)
        );
        $data['content_view'] = 'kantin/create_menu_content';

        load_admin_template('kantin/create_menu_content', $data);
    }

    public function store_menu() {
        $this->require_permission('kantin_management');
        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required');
        $this->form_validation->set_rules('pemilik', 'Nama Pemilik', 'required');
        $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('harga_beli', 'Harga Beli', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');
        $this->form_validation->set_rules('kantin_id', 'Kantin', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('kantin/create_menu');
        }

        // Handle file upload with enhanced security
        $gambar = '';
        if (!empty($_FILES['gambar']['name'])) {
            // Enhanced file validation
            $file_info = pathinfo($_FILES['gambar']['name']);
            $file_extension = strtolower($file_info['extension']);
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $allowed_mime_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
            
            // Validate file extension
            if (!in_array($file_extension, $allowed_extensions)) {
                $this->session->set_flashdata('error', 'Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.');
                redirect('kantin/create_menu');
                return;
            }
            
            // Validate MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $_FILES['gambar']['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mime_type, $allowed_mime_types)) {
                $this->session->set_flashdata('error', 'Tipe file tidak valid. File mungkin rusak atau bukan gambar.');
                redirect('kantin/create_menu');
                return;
            }
            
            // Validate file size (2MB max)
            if ($_FILES['gambar']['size'] > 2097152) { // 2MB in bytes
                $this->session->set_flashdata('error', 'Ukuran file terlalu besar. Maksimal 2MB.');
                redirect('kantin/create_menu');
                return;
            }
            
            // Additional security: check if file is actually an image
            $image_info = getimagesize($_FILES['gambar']['tmp_name']);
            if ($image_info === false) {
                $this->session->set_flashdata('error', 'File bukan gambar yang valid.');
                redirect('kantin/create_menu');
                return;
            }
            
            $config['upload_path'] = './uploads/menu/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file_info['filename']) . '.' . $file_extension;
            $config['overwrite'] = FALSE;
            $config['remove_spaces'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('kantin/create_menu');
            }
        }

        $data = array(
            'nama_menu' => $this->input->post('nama_menu'),
            'pemilik' => $this->input->post('pemilik'),
            'harga' => $this->input->post('harga_jual'),
            'harga_jual' => $this->input->post('harga_jual'),
            'harga_beli' => $this->input->post('harga_beli'),
            'stok' => $this->input->post('stok'),
            'kategori' => $this->input->post('kategori'),
            'status' => $this->input->post('status'),
            'deskripsi' => $this->input->post('deskripsi'),
            'gambar' => $gambar,
            'kantin_id' => $this->input->post('kantin_id'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $result = $this->Menu_kantin_model->insert_menu($data);

        if ($result) {
            $this->session->set_flashdata('success', 'Menu kantin berhasil ditambahkan');
            redirect('kantin/menu');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan menu kantin');
            redirect('kantin/create_menu');
        }
    }

    public function edit_menu($id) {
        // Authentication sudah di-handle oleh MY_Controller

        $data['menu'] = $this->Menu_kantin_model->get_menu_by_id($id);
        $data['kantins'] = $this->Kantin_model->get_all_kantin();
        
        // Ambil data pemilik untuk dropdown
        $this->load->model('Pemilik_model');
        $data['pemiliks'] = $this->Pemilik_model->get_all_pemilik();

        $data['title'] = 'Edit Menu Kantin';
        $data['page_title'] = 'Edit Menu Kantin';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Menu Kantin', 'url' => base_url('kantin/menu')),
            array('text' => 'Edit Menu', 'active' => true)
        );
        $data['content_view'] = 'kantin/edit_menu_content';

        load_admin_template('kantin/edit_menu_content', $data);
    }

    public function update_menu() {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required');
        $this->form_validation->set_rules('pemilik', 'Nama Pemilik', 'required');
        $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('harga_beli', 'Harga Beli', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');
        $this->form_validation->set_rules('kantin_id', 'Kantin', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('kantin/edit_menu/' . $id);
        }

        // Get existing menu data
        $existing_menu = $this->Menu_kantin_model->get_menu_by_id($id);
        $gambar = $existing_menu->gambar;

        // Handle file upload with enhanced security
        if (!empty($_FILES['gambar']['name'])) {
            // Enhanced file validation
            $file_info = pathinfo($_FILES['gambar']['name']);
            $file_extension = strtolower($file_info['extension']);
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $allowed_mime_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
            
            // Validate file extension
            if (!in_array($file_extension, $allowed_extensions)) {
                $this->session->set_flashdata('error', 'Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.');
                redirect('kantin/edit_menu/' . $id);
                return;
            }
            
            // Validate MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $_FILES['gambar']['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mime_type, $allowed_mime_types)) {
                $this->session->set_flashdata('error', 'Tipe file tidak valid. File mungkin rusak atau bukan gambar.');
                redirect('kantin/edit_menu/' . $id);
                return;
            }
            
            // Validate file size (2MB max)
            if ($_FILES['gambar']['size'] > 2097152) { // 2MB in bytes
                $this->session->set_flashdata('error', 'Ukuran file terlalu besar. Maksimal 2MB.');
                redirect('kantin/edit_menu/' . $id);
                return;
            }
            
            // Additional security: check if file is actually an image
            $image_info = getimagesize($_FILES['gambar']['tmp_name']);
            if ($image_info === false) {
                $this->session->set_flashdata('error', 'File bukan gambar yang valid.');
                redirect('kantin/edit_menu/' . $id);
                return;
            }
            
            $config['upload_path'] = './uploads/menu/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file_info['filename']) . '.' . $file_extension;
            $config['overwrite'] = FALSE;
            $config['remove_spaces'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];

                // Delete old image if exists
                if ($existing_menu->gambar && file_exists('./uploads/menu/' . $existing_menu->gambar)) {
                    unlink('./uploads/menu/' . $existing_menu->gambar);
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('kantin/edit_menu/' . $id);
            }
        }

        $data = array(
            'nama_menu' => $this->input->post('nama_menu'),
            'pemilik' => $this->input->post('pemilik'),
            'harga' => $this->input->post('harga_jual'),
            'harga_jual' => $this->input->post('harga_jual'),
            'harga_beli' => $this->input->post('harga_beli'),
            'stok' => $this->input->post('stok'),
            'kategori' => $this->input->post('kategori'),
            'status' => $this->input->post('status'),
            'deskripsi' => $this->input->post('deskripsi'),
            'gambar' => $gambar,
            'kantin_id' => $this->input->post('kantin_id'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $result = $this->Menu_kantin_model->update_menu($id, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Menu kantin berhasil diupdate');
            redirect('kantin/menu');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate menu kantin');
            redirect('kantin/edit_menu/' . $id);
        }
    }

    public function delete_menu($id) {
        $result = $this->Menu_kantin_model->delete_menu($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Menu kantin berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus menu kantin');
        }

        redirect('kantin/menu');
    }

    // Management Stok
    public function update_stok() {
        // Check permission
        $this->require_permission('stok_management');
        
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

    // Filter Riwayat Stok
    public function filter_riwayat() {
        $menu_id = $this->input->post('menu_id');
        $jenis = $this->input->post('jenis');
        $tanggal_mulai = $this->input->post('tanggal_mulai');
        $tanggal_akhir = $this->input->post('tanggal_akhir');

        $filters = array();
        if (!empty($menu_id)) $filters['menu_id'] = $menu_id;
        if (!empty($jenis)) $filters['jenis'] = $jenis;
        if (!empty($tanggal_mulai)) $filters['tanggal_mulai'] = $tanggal_mulai;
        if (!empty($tanggal_akhir)) $filters['tanggal_akhir'] = $tanggal_akhir;

        // Batasi hasil filter untuk performa
        $limit = 1000; // Maksimal 1000 record untuk filter
        $result = $this->Riwayat_stok_model->get_filtered_riwayat($filters, $limit);

        echo json_encode(array('status' => 'success', 'data' => $result));
    }

    // Management Batas Jajan Harian
    public function batas_jajan() {
        // Check permission - hanya admin dan keuangan
        $this->require_permission('batas_jajan_management');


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

    // AJAX handler untuk DataTables server-side processing
    public function batas_jajan_ajax() {
        header('Content-Type: application/json');
        
        // Check permission - hanya admin dan keuangan
        $user_role = $this->session->userdata('role');
        $logged_in = $this->session->userdata('logged_in');
        
        if (!$logged_in || !$user_role || ($user_role !== 'admin' && $user_role !== 'keuangan')) {
            $error_response = array(
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => 'Anda tidak memiliki akses untuk fitur ini'
            );
            echo json_encode($error_response);
            return;
        }
        
        try {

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

        // Search filter
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('santri.nama', $search);
            $this->db->or_like('santri.kelas', $search);
            $this->db->group_end();
        }

        // Get total records (before filtering)
        $total_records = $this->db->count_all_results('', false);

        // Apply sorting
        if (isset($columns[$order_column])) {
            if ($order_column == 1 || $order_column == 2) {
                // Special handling for calculated columns
                $this->db->order_by('santri.nama', $order_dir); // Default sort by name
            } else {
                $this->db->order_by($columns[$order_column], $order_dir);
            }
        } else {
            $this->db->order_by('santri.nama', 'ASC');
        }

        // Apply pagination
        $this->db->limit($length, $start);
        $santris = $this->db->get()->result();

        // Process data for each santri
        $data = array();
        foreach ($santris as $santri) {
            $santri->batas_harian = $santri->batas_jajan_harian ?: 12000.00;
            $santri->sudah_digunakan = $this->Kantin_model->getTotalTransaksiHariIni($santri->id);
            $santri->sisa_batas = $santri->batas_harian - $santri->sudah_digunakan;

            // Determine status
            if ($santri->sisa_batas <= 0) {
                $status = 'Habis';
                $status_class = 'badge-danger';
            } else if ($santri->sisa_batas <= $santri->batas_harian * 0.2) {
                $status = 'Hampir Habis';
                $status_class = 'badge-warning';
            } else {
                $status = 'Aktif';
                $status_class = 'badge-success';
            }

            $data[] = array(
                htmlspecialchars($santri->nama, ENT_QUOTES, 'UTF-8'),
                'Rp ' . number_format($santri->sudah_digunakan, 0, ',', '.'),
                'Rp ' . number_format($santri->sisa_batas, 0, ',', '.'),
                '<span class="badge ' . $status_class . '">' . $status . '</span>',
                '<button type="button" class="btn btn-warning btn-sm" onclick="editBatas(' . $santri->id . ', \'' . addslashes($santri->nama) . '\', ' . $santri->batas_harian . ')">
                    <i class="fas fa-edit"></i>
                 </button>'
            );
        }

        // Get filtered records count
        $this->db->select('santri.*');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('santri.nama', $search);
            $this->db->or_like('santri.kelas', $search);
            $this->db->group_end();
        }
        $filtered_records = $this->db->count_all_results('', false);

        $response = array(
            'draw' => $draw,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $filtered_records,
            'data' => $data
        );

        echo json_encode($response);
        
        } catch (Exception $e) {
            $error_response = array(
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            );
            echo json_encode($error_response);
        }
    }

    // AJAX untuk update batas jajan harian
    public function update_batas_jajan() {
        // Check permission - hanya admin dan keuangan
        $this->require_permission('batas_jajan_management');
        
        header('Content-Type: application/json');

        $batas_baru = $this->input->post('batas_baru');
        $alasan = $this->input->post('alasan');

        if (empty($batas_baru)) {
            echo json_encode(array('status' => 'error', 'message' => 'Batas baru tidak boleh kosong'));
            return;
        }

        // Log untuk memeriksa nilai batas_baru dan alasan

        // Update batas jajan harian untuk semua santri
        $this->db->set('batas_jajan_harian', $batas_baru);
        $this->db->update('santri');

        // Log alasan jika diperlukan (opsional)
        // $this->db->insert('log_batas_jajan', ['alasan' => $alasan, 'updated_at' => date('Y-m-d H:i:s')]);

        echo json_encode(array('status' => 'success', 'message' => 'Batas jajan harian berhasil diperbarui untuk semua santri'));
    }

    // AJAX untuk get all santri (untuk modal update batas)
    public function get_all_santri() {
        // Check permission - hanya admin dan keuangan
        $this->require_permission('batas_jajan_management');
        
        header('Content-Type: application/json');

        $this->db->select('id, nama, kelas');
        $this->db->from('santri');
        $this->db->order_by('nama', 'ASC');
        $santris = $this->db->get()->result();

        echo json_encode($santris);
    }

    // AJAX untuk mendapatkan info santri (saldo, batas harian, sudah digunakan hari ini, sisa)
    public function get_santri_info() {
        // Check permission - hanya admin dan keuangan
        $this->require_permission('batas_jajan_management');
        
        header('Content-Type: application/json');

        $santri_id = $this->input->get('santri_id');
        if (empty($santri_id)) {
            echo json_encode(array('status' => 'error', 'message' => 'Missing santri_id'));
            return;
        }

        // Ambil data santri dan tabungan
        $this->db->select('santri.id, santri.nama, santri.batas_jajan_harian, tabungan.saldo_jajan');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');
        $this->db->where('santri.id', $santri_id);
        $santri = $this->db->get()->row();

        if (!$santri) {
            echo json_encode(array('status' => 'error', 'message' => 'Santri tidak ditemukan'));
            return;
        }

        $batas_harian = $santri->batas_jajan_harian ?: 12000.00;
        $sudah_digunakan = $this->Kantin_model->getTotalTransaksiHariIni($santri->id);
        $sisa_batas = $batas_harian - $sudah_digunakan;

        echo json_encode(array(
            'status' => 'success',
            'santri_id' => $santri->id,
            'nama' => $santri->nama,
            'saldo_jajan' => floatval($santri->saldo_jajan ?: 0),
            'batas_harian' => floatval($batas_harian),
            'sudah_digunakan' => floatval($sudah_digunakan),
            'sisa_batas' => floatval($sisa_batas)
        ));
    }

    // Method get_pembeli_by_kantin telah dipindahkan ke Kantin_pos.php
    // untuk menghindari duplikasi dan konflik routing

    // Get riwayat pembelian POS
    public function get_riwayat_pembelian() {
        header('Content-Type: application/json');
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
            return;
        }

        try {
            $today = date('Y-m-d');
            
            // Query untuk transaksi santri hari ini
            $this->db->select('
                tk.created_at,
                s.nama as pembeli,
                k.nama as kantin,
                mk.nama_menu as menu,
                tk.jumlah,
                tk.harga_satuan,
                tk.total_harga,
                tk.metode_pembayaran,
                tk.status,
                "Santri" as tipe_pembeli
            ');
            $this->db->from('transaksi_kantin tk');
            $this->db->join('santri s', 's.id = tk.santri_id', 'left');
            $this->db->join('kantin k', 'k.id = tk.kantin_id', 'left');
            $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id', 'left');
            $this->db->where('DATE(tk.created_at)', $today);
            $this->db->order_by('tk.created_at', 'DESC');
            $this->db->limit(5);
            $query_santri = $this->db->get();
            $data_santri = $query_santri->result();

            // Query untuk transaksi ustadz hari ini
            $this->db->select('
                tu.created_at,
                u.nama as pembeli,
                "Kantin" as kantin,
                mk.nama_menu as menu,
                tu.jumlah,
                tu.harga_satuan,
                tu.total_harga,
                tu.metode_pembayaran,
                tu.status,
                "Ustadz" as tipe_pembeli
            ');
            $this->db->from('transaksi_ustadz tu');
            $this->db->join('ustadz u', 'u.id = tu.ustadz_id', 'left');
            $this->db->join('menu_kantin mk', 'mk.id = tu.menu_id', 'left');
            $this->db->where('DATE(tu.created_at)', $today);
            $this->db->order_by('tu.created_at', 'DESC');
            $this->db->limit(5);
            $query_ustadz = $this->db->get();
            $data_ustadz = $query_ustadz->result();

            // Gabungkan data
            $all_data = array_merge($data_santri, $data_ustadz);
            
            // Sort berdasarkan tanggal terbaru
            usort($all_data, function($a, $b) {
                return strtotime($b->created_at) - strtotime($a->created_at);
            });

            // Batasi total 5 entri
            $all_data = array_slice($all_data, 0, 5);

            // Format tanggal
            foreach($all_data as $item) {
                $item->tanggal = date('H:i', strtotime($item->created_at)); // Hanya jam:menit untuk hari ini
            }

            echo json_encode(array(
                'status' => 'success',
                'data' => $all_data
            ));

        } catch (Exception $e) {
            echo json_encode(array(
                'status' => 'error',
                'message' => $e->getMessage()
            ));
        }
    }

    // Get debug log
    public function get_debug_log() {
        if (!$this->session->userdata('logged_in')) {
            echo 'Unauthorized';
            return;
        }

        $log_file = APPPATH . 'logs/log-' . date('Y-m-d') . '.php';
        if (file_exists($log_file)) {
            $log_content = file_get_contents($log_file);
            // Remove PHP tags and show only recent entries
            $log_content = preg_replace('/<\?php.*?\?>/s', '', $log_content);
            $lines = explode("\n", $log_content);
            $recent_lines = array_slice($lines, -20); // Last 20 lines only
            echo implode("\n", $recent_lines);
        } else {
            echo 'Log file tidak ditemukan';
        }
    }

    /**
     * Riwayat Transaksi Kantin - Halaman utama
     */
    public function riwayat_transaksi() {
        // Check permission - admin, keuangan, dan operator
        $user_role = $this->session->userdata('role');
        if (!in_array($user_role, ['admin', 'keuangan', 'operator_putra', 'operator_putri'])) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk fitur ini');
            redirect('dashboard');
        }

        // Get kantin filter
        $kantin_filter = $this->get_kantin_filter();
        
        // Get data untuk filter
        $data['kantins'] = $this->Kantin_model->get_all_kantin($kantin_filter);
        $data['selected_kantin'] = $kantin_filter;

        $data['title'] = 'Riwayat Transaksi Kantin';
        $data['page_title'] = 'Riwayat Transaksi Kantin';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Riwayat Transaksi', 'active' => true)
        );
        $data['content_view'] = 'kantin/riwayat_transaksi_content';

        load_admin_template('kantin/riwayat_transaksi_content', $data);
    }

    /**
     * AJAX endpoint untuk DataTables server-side processing
     */
    public function riwayat_transaksi_ajax() {
        header('Content-Type: application/json');
        
        // Debug: Log method call
        log_message('debug', 'riwayat_transaksi_ajax - Method called successfully');
        
        // Check if user is logged in first
        if (!$this->session->userdata('logged_in')) {
            log_message('debug', 'riwayat_transaksi_ajax - User not logged in');
            echo json_encode(array(
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => 'Session expired. Please login again.'
            ));
            return;
        }
        
        // Get user role
        $user_role = $this->session->userdata('role');
        
        // Log untuk debug
        log_message('debug', 'riwayat_transaksi_ajax - Role: ' . $user_role . ', Logged in: true');
        
        // Check permission - admin, keuangan, dan operator
        if (!in_array($user_role, ['admin', 'keuangan', 'operator_putra', 'operator_putri'])) {
            log_message('debug', 'riwayat_transaksi_ajax - Permission denied for role: ' . $user_role);
            echo json_encode(array(
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => 'Anda tidak memiliki akses untuk fitur ini. Role: ' . $user_role
            ));
            return;
        }
        
        log_message('debug', 'riwayat_transaksi_ajax - Permission granted, proceeding with data fetch');
        
        try {
            // DataTables parameters
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search = $this->input->post('search')['value'];
            $order_column = $this->input->post('order')[0]['column'];
            $order_dir = $this->input->post('order')[0]['dir'];
            $kantin_id = $this->input->post('kantin_id');

            // Column mapping for sorting
            $columns = array(
                0 => 'tk.created_at',
                1 => 'pembeli_name',
                2 => 'mk.nama_menu',
                3 => 'tk.jumlah',
                4 => 'tk.total_harga',
                5 => 'tk.metode_pembayaran',
                6 => 'tk.status'
            );

            // Get data dari model
            $transactions = $this->Kantin_model->get_riwayat_transaksi_kantin($length, $start, $search, $kantin_id);
            $total_records = $this->Kantin_model->count_riwayat_transaksi_kantin('', $kantin_id);
            $filtered_records = $this->Kantin_model->count_riwayat_transaksi_kantin($search, $kantin_id);

            // Process data untuk DataTables
            $data = array();
            foreach ($transactions as $transaction) {
                // Tentukan nama pembeli
                $pembeli_name = $transaction->nama_santri ?: $transaction->nama_ustadz ?: 'Tidak Diketahui';
                $pembeli_type = $transaction->nama_santri ? 'Santri' : ($transaction->nama_ustadz ? 'Ustadz' : 'Tidak Diketahui');
                
                // Format tanggal
                $tanggal = date('d/m/Y H:i', strtotime($transaction->created_at));
                
                // Format harga
                $harga_satuan = 'Rp ' . number_format($transaction->harga_satuan, 0, ',', '.');
                $total_harga = 'Rp ' . number_format($transaction->total_harga, 0, ',', '.');
                
                // Status badge
                $status_badge = '';
                switch ($transaction->status) {
                    case 'selesai':
                        $status_badge = '<span class="badge badge-success">Selesai</span>';
                        break;
                    case 'pending':
                        $status_badge = '<span class="badge badge-warning">Pending</span>';
                        break;
                    case 'batal':
                        $status_badge = '<span class="badge badge-danger">Batal</span>';
                        break;
                    default:
                        $status_badge = '<span class="badge badge-secondary">' . ucfirst($transaction->status) . '</span>';
                }
                
                // Metode pembayaran badge
                $metode_badge = '';
                switch ($transaction->metode_pembayaran) {
                    case 'saldo_jajan':
                        $metode_badge = '<span class="badge badge-info">Saldo Jajan</span>';
                        break;
                    case 'tabungan':
                        $metode_badge = '<span class="badge badge-primary">Tabungan</span>';
                        break;
                    case 'tunai':
                        $metode_badge = '<span class="badge badge-success">Tunai</span>';
                        break;
                    default:
                        $metode_badge = '<span class="badge badge-secondary">' . ucfirst($transaction->metode_pembayaran) . '</span>';
                }

                $data[] = array(
                    $tanggal,
                    $pembeli_name . ' <small class="text-muted">(' . $pembeli_type . ')</small>',
                    $transaction->nama_menu,
                    $transaction->jumlah,
                    $harga_satuan,
                    $total_harga,
                    $metode_badge,
                    $status_badge,
                    '<button type="button" class="btn btn-danger btn-sm" onclick="deleteTransaction(' . $transaction->id . ', \'' . addslashes($transaction->nama_menu) . '\', \'' . $pembeli_name . '\')">
                        <i class="fas fa-trash"></i>
                     </button>'
                );
            }

            $response = array(
                'draw' => $draw,
                'recordsTotal' => $total_records,
                'recordsFiltered' => $filtered_records,
                'data' => $data
            );

            echo json_encode($response);
            
        } catch (Exception $e) {
            $error_response = array(
                'draw' => intval($this->input->post('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => $e->getMessage()
            );
            echo json_encode($error_response);
        }
    }

    /**
     * Test endpoint untuk debug
     */
    public function test_ajax() {
        header('Content-Type: application/json');
        
        // Check if user is logged in first
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(array(
                'status' => 'error',
                'role' => null,
                'logged_in' => false,
                'message' => 'Session expired. Please login again.'
            ));
            return;
        }
        
        $user_role = $this->session->userdata('role');
        $logged_in = $this->session->userdata('logged_in');
        
        echo json_encode(array(
            'status' => 'success',
            'role' => $user_role,
            'logged_in' => $logged_in,
            'message' => 'Test endpoint working'
        ));
    }


    /**
     * Halaman riwayat stok menu
     */
    public function riwayat_stok_menu($menu_id) {
        // Check permission
        $this->require_permission('stok_management');
        
        // Get menu data
        $menu = $this->Menu_kantin_model->get_menu_by_id($menu_id);
        if (!$menu) {
            $this->session->set_flashdata('error', 'Menu tidak ditemukan');
            redirect('kantin/menu');
        }
        
        // Get riwayat stok
        $riwayat = $this->Riwayat_stok_model->get_riwayat_by_menu_for_ajax($menu_id);
        
        // Calculate summary data
        $total_masuk = 0;
        $total_keluar = 0;
        $total_pembelian = 0;
        
        foreach ($riwayat as $item) {
            if ($item->jenis == 'masuk') {
                $total_masuk += $item->jumlah;
                $total_pembelian += $item->total_harga;
            } elseif ($item->jenis == 'keluar') {
                $total_keluar += $item->jumlah;
            }
        }
        
        $data['menu'] = $menu;
        $data['riwayat'] = $riwayat;
        $data['total_masuk'] = $total_masuk;
        $data['total_keluar'] = $total_keluar;
        $data['total_pembelian'] = $total_pembelian;
        
        $data['title'] = 'Riwayat Stok - ' . $menu->nama_menu;
        $data['page_title'] = 'Riwayat Stok Menu';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Kantin', 'url' => base_url('kantin')),
            array('text' => 'Menu Kantin', 'url' => base_url('kantin/menu')),
            array('text' => 'Riwayat Stok', 'active' => true)
        );
        $data['content_view'] = 'kantin/riwayat_stok_menu_content';
        
        load_admin_template('kantin/riwayat_stok_menu_content', $data);
    }

    /**
     * AJAX endpoint untuk mendapatkan riwayat stok menu
     */
    public function get_riwayat_stok() {
        header('Content-Type: application/json');
        
        // Check permission
        $this->require_permission('stok_management');
        
        try {
            $menu_id = $this->input->post('menu_id');
            
            if (empty($menu_id)) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Menu ID tidak ditemukan'
                ));
                return;
            }
            
            // Get current stok
            $menu = $this->Menu_kantin_model->get_menu_by_id($menu_id);
            if (!$menu) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Menu tidak ditemukan'
                ));
                return;
            }
            
            // Get riwayat stok
            $riwayat = $this->Riwayat_stok_model->get_riwayat_by_menu_for_ajax($menu_id);
            
            // Format data untuk response
            $formatted_data = array();
            foreach ($riwayat as $item) {
                $formatted_data[] = array(
                    'tanggal' => date('d/m/Y H:i', strtotime($item->created_at)),
                    'jenis' => $item->jenis,
                    'jumlah' => $item->jumlah,
                    'stok_sebelum' => $item->stok_sebelum,
                    'stok_sesudah' => $item->stok_sesudah,
                    'harga_beli' => $item->harga_beli,
                    'keterangan' => $item->keterangan,
                    'user_name' => $item->user_name ?: 'System'
                );
            }
            
            echo json_encode(array(
                'status' => 'success',
                'current_stok' => $menu->stok,
                'data' => $formatted_data
            ));
            
        } catch (Exception $e) {
            log_message('error', 'Get riwayat stok failed: ' . $e->getMessage());
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ));
        }
    }

    /**
     * AJAX endpoint untuk hapus transaksi
     */
    public function delete_transaksi() {
        header('Content-Type: application/json');
        
        // Check permission - admin, keuangan, dan operator
        $user_role = $this->session->userdata('role');
        if (!in_array($user_role, ['admin', 'keuangan', 'operator_putra', 'operator_putri'])) {
            echo json_encode(array('status' => 'error', 'message' => 'Anda tidak memiliki akses untuk fitur ini'));
            return;
        }
        
        try {
            $transaksi_id = $this->input->post('transaksi_id');
            $reason = $this->input->post('reason');
            
            if (empty($transaksi_id)) {
                echo json_encode(array('status' => 'error', 'message' => 'ID transaksi tidak ditemukan'));
                return;
            }
            
            // Validasi transaksi ada dan belum dihapus
            $transaksi = $this->db->get_where('transaksi_kantin', array('id' => $transaksi_id, 'is_deleted' => 0))->row();
            if (!$transaksi) {
                echo json_encode(array('status' => 'error', 'message' => 'Transaksi tidak ditemukan atau sudah dihapus'));
                return;
            }
            
            // Soft delete transaksi
            $result = $this->Kantin_model->soft_delete_transaksi_kantin($transaksi_id, $reason);
            
            if ($result['status'] == 'success') {
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Transaksi berhasil dihapus'
                ));
            } else {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => $result['message']
                ));
            }
            
        } catch (Exception $e) {
            log_message('error', 'Delete transaksi failed: ' . $e->getMessage());
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ));
        }
    }
}
