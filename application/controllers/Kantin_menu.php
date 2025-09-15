<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kantin Menu Controller
 * Menangani operasi management menu kantin
 */
class Kantin_menu extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Menu_kantin_model');
        $this->load->model('Riwayat_stok_model');
        // Model dan library sudah di-autoload
        // Helper sudah di-load oleh MY_Controller
    }
    
    /**
     * Menu Kantin
     */
    public function menu() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }

        // Get gender and kantin filters
        $gender_filter = $this->get_gender_filter();
        $kantin_filter = $this->get_kantin_filter();
        
        $data['menu_kantin'] = $this->Menu_kantin_model->get_all_menu($kantin_filter);
        $data['kantins'] = $this->Kantin_model->get_all_kantin($kantin_filter);

        $data['title'] = is_operator_putra() ? 'Menu Kantin Putra' : (is_operator_putri() ? 'Menu Kantin Putri' : 'Menu Kantin');
        $data['page_title'] = is_operator_putra() ? 'Menu Kantin Putra' : (is_operator_putri() ? 'Menu Kantin Putri' : 'Menu Kantin');
        $data['content_view'] = 'kantin/menu_content';

        load_admin_template('kantin/menu_content', $data);
    }
    
    /**
     * Get menu by kantin
     */
    public function get_menu_by_kantin() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }
        
        header('Content-Type: application/json');

        $kantin_id = $this->input->get('kantin_id');
        
        if (!$kantin_id) {
            echo json_encode(array('status' => 'error', 'message' => 'Kantin ID required'));
            return;
        }

        try {
            $menu = $this->Menu_kantin_model->get_menu_by_kantin($kantin_id);
            echo json_encode(array('status' => 'success', 'data' => $menu));
        } catch (Exception $e) {
            log_message('error', 'Get menu by kantin error: ' . $e->getMessage());
            echo json_encode(array('status' => 'error', 'message' => 'Failed to get menu'));
        }
    }
    
    /**
     * Create menu form
     */
    public function create_menu() {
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
        
        // Ambil data kantin untuk dropdown
        $data['kantins'] = $this->Kantin_model->get_all_kantin($kantin_filter);
        
        // Ambil data pemilik untuk dropdown
        $this->load->model('Pemilik_model');
        $data['pemiliks'] = $this->Pemilik_model->get_all_pemilik();

        $data['title'] = is_operator_putra() ? 'Tambah Menu Kantin Putra' : (is_operator_putri() ? 'Tambah Menu Kantin Putri' : 'Tambah Menu Kantin');
        $data['page_title'] = is_operator_putra() ? 'Tambah Menu Kantin Putra' : (is_operator_putri() ? 'Tambah Menu Kantin Putri' : 'Tambah Menu Kantin');
        $data['content_view'] = 'kantin/create_menu_content';

        load_admin_template('kantin/create_menu_content', $data);
    }
    
    /**
     * Store menu
     */
    public function store_menu() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }

        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required|trim');
        $this->form_validation->set_rules('kantin_id', 'Kantin', 'required|trim');
        $this->form_validation->set_rules('harga_beli', 'Harga Beli', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|trim|numeric|greater_than[0]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->create_menu();
        } else {
            try {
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
                        $this->handle_general_error('Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.', 'UPLOAD_ERROR', 'Kantin Menu Create');
                        redirect('kantin/create_menu');
                        return;
                    }
                    
                    // Validate MIME type
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime_type = finfo_file($finfo, $_FILES['gambar']['tmp_name']);
                    finfo_close($finfo);
                    
                    if (!in_array($mime_type, $allowed_mime_types)) {
                        $this->handle_general_error('Tipe file tidak valid. File mungkin rusak atau bukan gambar.', 'UPLOAD_ERROR', 'Kantin Menu Create');
                        redirect('kantin/create_menu');
                        return;
                    }
                    
                    // Validate file size (2MB max)
                    if ($_FILES['gambar']['size'] > 2097152) { // 2MB in bytes
                        $this->handle_general_error('Ukuran file terlalu besar. Maksimal 2MB.', 'UPLOAD_ERROR', 'Kantin Menu Create');
                        redirect('kantin/create_menu');
                        return;
                    }
                    
                    // Additional security: check if file is actually an image
                    $image_info = getimagesize($_FILES['gambar']['tmp_name']);
                    if ($image_info === false) {
                        $this->handle_general_error('File bukan gambar yang valid.', 'UPLOAD_ERROR', 'Kantin Menu Create');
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
                        $this->handle_general_error($this->upload->display_errors(), 'UPLOAD_ERROR', 'Kantin Menu Create');
                        redirect('kantin/create_menu');
                        return;
                    }
                }

                $data = array(
                    'nama_menu' => $this->input->post('nama_menu'),
                    'kantin_id' => $this->input->post('kantin_id'),
                    'harga' => $this->input->post('harga_jual'), // Set harga sama dengan harga_jual
                    'harga_beli' => $this->input->post('harga_beli'),
                    'harga_jual' => $this->input->post('harga_jual'),
                    'stok' => $this->input->post('stok'),
                    'pemilik' => $this->input->post('pemilik_id'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'kategori' => $this->input->post('kategori'),
                    'gambar' => $gambar,
                    'status' => 'tersedia',
                    'created_at' => date('Y-m-d H:i:s')
                );

                if ($this->Menu_kantin_model->create_menu($data)) {
                    $this->handle_success('Menu berhasil ditambahkan', array(), 'Kantin Menu Create');
                    redirect('kantin/menu');
                } else {
                    $this->handle_general_error('Gagal menambahkan menu', 'CREATE_FAILED', 'Kantin Menu Create');
                    redirect('kantin/create_menu');
                }
            } catch (Exception $e) {
                $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Kantin Menu Create');
                redirect('kantin/create_menu');
            }
        }
    }
    
    /**
     * Edit menu form
     */
    public function edit_menu($id) {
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

        $data['menu'] = $this->Menu_kantin_model->get_menu_by_id($id);
        $data['kantins'] = $this->Kantin_model->get_all_kantin($kantin_filter);
        
        // Ambil data pemilik untuk dropdown
        $this->load->model('Pemilik_model');
        $data['pemiliks'] = $this->Pemilik_model->get_all_pemilik();

        if (!$data['menu']) {
            $this->handle_not_found_error('Menu', 'Kantin Menu Edit');
            redirect('kantin/menu');
            return;
        }

        $data['title'] = is_operator_putra() ? 'Edit Menu Kantin Putra' : (is_operator_putri() ? 'Edit Menu Kantin Putri' : 'Edit Menu Kantin');
        $data['page_title'] = is_operator_putra() ? 'Edit Menu Kantin Putra' : (is_operator_putri() ? 'Edit Menu Kantin Putri' : 'Edit Menu Kantin');
        $data['content_view'] = 'kantin/edit_menu_content';

        load_admin_template('kantin/edit_menu_content', $data);
    }
    
    /**
     * Update menu
     */
    public function update_menu() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }

        $id = $this->input->post('id');
        
        // Debug logging
        
        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required|trim');
        $this->form_validation->set_rules('kantin_id', 'Kantin', 'required|trim');
        $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|trim|numeric|greater_than[0]');
        $this->form_validation->set_rules('harga_beli', 'Harga Beli', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|trim');
        $this->form_validation->set_rules('pemilik_id', 'Pemilik', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            log_message('error', 'Update Menu Validation Failed: ' . json_encode($this->form_validation->error_array()));
            $this->handle_general_error('Data yang diisi tidak valid. Silakan periksa kembali.', 'VALIDATION_ERROR', 'Kantin Menu Update');
            $this->edit_menu($id);
        } else {
            try {
                $data = array(
                    'nama_menu' => $this->input->post('nama_menu'),
                    'kantin_id' => $this->input->post('kantin_id'),
                    'harga' => $this->input->post('harga_jual'), // Set harga sama dengan harga_jual
                    'harga_beli' => $this->input->post('harga_beli'),
                    'harga_jual' => $this->input->post('harga_jual'),
                    'stok' => $this->input->post('stok'),
                    'pemilik' => $this->input->post('pemilik_id'),
                    'kategori' => $this->input->post('kategori'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                if ($this->Menu_kantin_model->update_menu($id, $data)) {
                    $this->handle_success('Menu berhasil diperbarui', array(), 'Kantin Menu Update');
                    redirect('kantin/menu');
                } else {
                    $this->handle_general_error('Gagal memperbarui menu', 'UPDATE_FAILED', 'Kantin Menu Update');
                    redirect('kantin/edit_menu/' . $id);
                }
            } catch (Exception $e) {
                $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Kantin Menu Update');
                redirect('kantin/edit_menu/' . $id);
            }
        }
    }
    
    /**
     * Update harga jual batch
     */
    public function update_harga_jual_batch() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }
        
        $this->output->set_content_type('application/json');
        
        try {
            $menu_id = $this->input->post('menu_id');
            $harga_jual_baru = $this->input->post('harga_jual_baru');
            $keterangan = $this->input->post('keterangan');
            
            if (empty($menu_id) || empty($harga_jual_baru)) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Data yang diperlukan tidak lengkap'
                ));
                return;
            }
            
            // Get current menu data
            $menu = $this->Menu_kantin_model->get_menu_by_id($menu_id);
            if (!$menu) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Menu tidak ditemukan'
                ));
                return;
            }
            
            $harga_lama = $menu->harga;
            $harga_jual_lama = $menu->harga_jual;
            
            // Update harga jual
            $data = array(
                'harga' => $harga_jual_baru,
                'harga_jual' => $harga_jual_baru,
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            if ($this->Menu_kantin_model->update_menu($menu_id, $data)) {
                // Log perubahan harga
                $this->db->insert('riwayat_harga', array(
                    'menu_id' => $menu_id,
                    'harga_lama' => $harga_lama,
                    'harga_baru' => $harga_jual_baru,
                    'harga_jual_lama' => $harga_jual_lama,
                    'harga_jual_baru' => $harga_jual_baru,
                    'keterangan' => $keterangan,
                    'admin_id' => $this->session->userdata('user_id'),
                    'created_at' => date('Y-m-d H:i:s')
                ));
                
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Harga jual berhasil diupdate',
                    'harga_lama' => $harga_lama,
                    'harga_baru' => $harga_jual_baru
                ));
            } else {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Gagal mengupdate harga jual'
                ));
            }
            
        } catch (Exception $e) {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    /**
     * Update harga jual dan beli batch
     */
    public function update_harga_batch() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }
        
        $this->output->set_content_type('application/json');
        
        // Debug logging
        log_message('debug', 'Update Harga Batch: Method called');
        log_message('debug', 'Update Harga Batch: POST data: ' . print_r($this->input->post(), TRUE));
        
        try {
            $menu_id = $this->input->post('menu_id');
            $harga_jual_baru = $this->input->post('harga_jual_baru');
            $harga_beli_baru = $this->input->post('harga_beli_baru');
            $keterangan = $this->input->post('keterangan');
            
            log_message('debug', 'Update Harga Batch: menu_id=' . $menu_id . ', harga_jual=' . $harga_jual_baru . ', harga_beli=' . $harga_beli_baru);
            
            if (empty($menu_id) || empty($harga_jual_baru) || empty($harga_beli_baru)) {
                log_message('error', 'Update Harga Batch: Missing required data');
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Data yang diperlukan tidak lengkap'
                ));
                return;
            }
            
            // Validate harga
            if ($harga_jual_baru < $harga_beli_baru) {
                log_message('error', 'Update Harga Batch: Harga jual < harga beli');
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Harga jual tidak boleh lebih kecil dari harga beli'
                ));
                return;
            }
            
            // Get current menu data
            $menu = $this->Menu_kantin_model->get_menu_by_id($menu_id);
            if (!$menu) {
                log_message('error', 'Update Harga Batch: Menu not found, ID=' . $menu_id);
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Menu tidak ditemukan'
                ));
                return;
            }
            
            $harga_lama = $menu->harga;
            $harga_jual_lama = $menu->harga_jual;
            $harga_beli_lama = $menu->harga_beli;
            
            log_message('debug', 'Update Harga Batch: Current prices - harga=' . $harga_lama . ', harga_jual=' . $harga_jual_lama . ', harga_beli=' . $harga_beli_lama);
            
            // Update harga jual dan beli
            $data = array(
                'harga' => $harga_jual_baru,
                'harga_jual' => $harga_jual_baru,
                'harga_beli' => $harga_beli_baru,
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            log_message('debug', 'Update Harga Batch: Update data: ' . print_r($data, TRUE));
            
            if ($this->Menu_kantin_model->update_menu($menu_id, $data)) {
                log_message('debug', 'Update Harga Batch: Menu updated successfully');
                
                // Insert riwayat harga
                $riwayat_data = array(
                    'menu_id' => $menu_id,
                    'harga_lama' => $harga_lama,
                    'harga_baru' => $harga_jual_baru,
                    'harga_jual_lama' => $harga_jual_lama,
                    'harga_jual_baru' => $harga_jual_baru,
                    'keterangan' => $keterangan . ' (Harga Beli: ' . $harga_beli_lama . ' → ' . $harga_beli_baru . ')',
                    'admin_id' => $this->session->userdata('user_id'),
                    'created_at' => date('Y-m-d H:i:s')
                );
                
                log_message('debug', 'Update Harga Batch: Riwayat data: ' . print_r($riwayat_data, TRUE));
                
                if ($this->db->insert('riwayat_harga', $riwayat_data)) {
                    log_message('debug', 'Update Harga Batch: Riwayat inserted successfully');
                } else {
                    log_message('error', 'Update Harga Batch: Failed to insert riwayat - ' . $this->db->last_query());
                }
                
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Harga berhasil diupdate',
                    'harga_jual_lama' => $harga_jual_lama,
                    'harga_jual_baru' => $harga_jual_baru,
                    'harga_beli_lama' => $harga_beli_lama,
                    'harga_beli_baru' => $harga_beli_baru
                ));
            } else {
                log_message('error', 'Update Harga Batch: Failed to update menu - ' . $this->db->last_query());
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Gagal mengupdate harga'
                ));
            }
            
        } catch (Exception $e) {
            log_message('error', 'Update Harga Batch Exception: ' . $e->getMessage());
            log_message('error', 'Update Harga Batch Stack Trace: ' . $e->getTraceAsString());
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
    
    /**
     * Delete menu
     */
    public function delete_menu($id) {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('kantin_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('kantin_management_putri');
        } else {
            $this->require_permission('kantin_management');
        }

        try {
            if ($this->Menu_kantin_model->delete_menu($id)) {
                $this->handle_success('Menu berhasil dihapus', array(), 'Kantin Menu Delete');
            } else {
                $this->handle_general_error('Gagal menghapus menu', 'DELETE_FAILED', 'Kantin Menu Delete');
            }
        } catch (Exception $e) {
            $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Kantin Menu Delete');
        }
        redirect('kantin/menu');
    }
}
