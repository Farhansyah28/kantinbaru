<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Santri extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Authentication, model, library, dan helper sudah di-handle oleh MY_Controller
    }

    public function index() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('santri_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('santri_management_putri');
        } else {
            $this->require_permission('santri_management');
        }
        
        // Get gender filter
        $gender_filter = $this->get_gender_filter();
        $data['santris'] = $this->Santri_model->get_all_santri($gender_filter);

        // Template data
        $data['title'] = 'Data Santri';
        $data['page_title'] = 'Data Santri';
        $data['breadcrumbs'] = array(
            array('text' => 'Data Santri', 'active' => true)
        );
        $data['content_view'] = 'santri/index_content';

        load_admin_template('santri/index_content', $data);
    }

    public function create() {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('santri_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('santri_management_putri');
        } else {
            $this->require_permission('santri_management');
        }
        
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('nomor_induk', 'Nomor Induk', 'required|trim|is_unique[santri.nomor_induk]');
        $this->form_validation->set_rules('angkatan', 'Angkatan', 'required|trim|in_list[1,2,3,4,5,6,7,8,9,10,11,12]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Jangan auto-generate nomor induk saat halaman pertama dimuat
            // Biarkan user pilih angkatan dulu, baru generate via JavaScript
            $data['next_nomor_induk'] = '';
            
            // Template data
            $data['title'] = 'Tambah Santri';
            $data['page_title'] = 'Tambah Santri';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Santri', 'url' => base_url('santri')),
                array('text' => 'Tambah Santri', 'active' => true)
            );
            $data['content_view'] = 'santri/create_content';
            $data['angkatan_options'] = range(1, 12); // Angkatan 1-12

            load_admin_template('santri/create_content', $data);
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'nomor_induk' => $this->input->post('nomor_induk'),
                'angkatan' => $this->input->post('angkatan'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'nama_wali' => $this->input->post('nama_wali'),
                'kontak_wali' => $this->input->post('kontak_wali'),
                'hubungan_wali' => $this->input->post('hubungan_wali')
            );

            // Handle file upload
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './uploads/santri/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = 'santri_' . time() . '_' . rand(1000, 9999);

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];
                } else {
                    $this->handle_upload_error($this->upload->display_errors(), 'Santri Create');
                    redirect('santri/create');
                    return;
                }
            }

            if ($this->Santri_model->create_santri($data)) {
                $this->handle_success('Santri berhasil ditambahkan', array(), 'Santri Create');
                redirect('santri');
            } else {
                $this->handle_general_error('Gagal menambahkan santri', 'CREATE_FAILED', 'Santri Create');
                redirect('santri/create');
            }
        }
    }

    public function edit($id) {
        // Check permission based on user role
        if ($this->is_operator_putra()) {
            $this->require_permission('santri_management_putra');
        } elseif ($this->is_operator_putri()) {
            $this->require_permission('santri_management_putri');
        } else {
            $this->require_permission('santri_management');
        }
        
        $data['santri'] = $this->Santri_model->get_santri_by_id($id);
        if (!$data['santri']) {
            show_404();
        }

        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('nomor_induk', 'Nomor Induk', 'required|trim|callback_nomor_induk_check[' . $id . ']');
        $this->form_validation->set_rules('angkatan', 'Angkatan', 'required|trim|in_list[1,2,3,4,5,6,7,8,9,10,11,12]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Template data
            $data['title'] = 'Edit Santri';
            $data['page_title'] = 'Edit Santri';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Santri', 'url' => base_url('santri')),
                array('text' => 'Edit Santri', 'active' => true)
            );
            $data['content_view'] = 'santri/edit_content';
            $data['angkatan_options'] = range(1, 12); // Angkatan 1-12

            load_admin_template('santri/edit_content', $data);
        } else {
            $update_data = array(
                'nama' => $this->input->post('nama'),
                'nomor_induk' => $this->input->post('nomor_induk'),
                'angkatan' => $this->input->post('angkatan'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                'nama_wali' => $this->input->post('nama_wali'),
                'kontak_wali' => $this->input->post('kontak_wali'),
                'hubungan_wali' => $this->input->post('hubungan_wali')
            );

            // Handle file upload
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './uploads/santri/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = 'santri_' . time() . '_' . rand(1000, 9999);

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $update_data['foto'] = $upload_data['file_name'];

                    // Delete old photo if exists
                    if (!empty($data['santri']->foto)) {
                        $old_file = './uploads/santri/' . $data['santri']->foto;
                        if (file_exists($old_file)) {
                            unlink($old_file);
                        }
                    }
                } else {
                    $this->handle_upload_error($this->upload->display_errors(), 'Santri Edit');
                    redirect('santri/edit/' . $id);
                    return;
                }
            }

            if ($this->Santri_model->update_santri($id, $update_data)) {
                $this->handle_success('Santri berhasil diperbarui', array(), 'Santri Edit');
                redirect('santri');
            } else {
                $this->handle_general_error('Gagal memperbarui santri', 'UPDATE_FAILED', 'Santri Edit');
                redirect('santri/edit/' . $id);
            }
        }
    }

    public function delete($id) {
        $santri = $this->Santri_model->get_santri_by_id($id);
        if ($santri) {
            // Delete photo file if exists
            if (!empty($santri->foto)) {
                $file_path = './uploads/santri/' . $santri->foto;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
        }

        if ($this->Santri_model->delete_santri($id)) {
            $this->handle_success('Santri berhasil dihapus', array(), 'Santri Delete');
        } else {
            $this->handle_general_error('Gagal menghapus santri', 'DELETE_FAILED', 'Santri Delete');
        }
        redirect('santri');
    }

    public function view($id = null) {
        // Handle case when no ID is provided
        if (!$id) {
            $this->session->set_flashdata('error', 'ID santri tidak ditemukan');
            redirect('santri');
            return;
        }
        
        $data['santri'] = $this->Santri_model->get_santri_with_transactions($id);
        if (!$data['santri']) {
            show_404();
        }

        // Get separate transaction histories
        $data['tabungan_history'] = $this->Santri_model->get_santri_tabungan_history($id, 20);
        $data['jajan_history'] = $this->Santri_model->get_santri_jajan_history($id, 20);

        // Template data
        $data['title'] = 'Detail Santri';
        $data['page_title'] = 'Detail Santri';
        $data['breadcrumbs'] = array(
            array('text' => 'Data Santri', 'url' => base_url('santri')),
            array('text' => 'Detail Santri', 'active' => true)
        );
        $data['content_view'] = 'santri/view_content';

        load_admin_template('santri/view_content', $data);
    }

    public function pembukuan() {
        $this->load->model('Pembukuan_model');

        // Ambil data pembukuan dari model
        $data['pembukuan'] = $this->Pembukuan_model->get_pembukuan();

        // Load view dengan data pembukuan
        $this->load->view('santri/pembukuan_view', $data);
    }

    // Callback validation for nomor_induk uniqueness
    public function nomor_induk_check($nomor_induk, $id) {
        if ($this->Santri_model->check_nomor_induk_exists($nomor_induk, $id)) {
            $this->form_validation->set_message('nomor_induk_check', 'Nomor Induk sudah digunakan');
            return FALSE;
        }
        return TRUE;
    }

    // API method for POS dropdown
    public function get_santri_api() {
        $santris = $this->Santri_model->get_all_santri();
        $data = array();
        
        foreach ($santris as $santri) {
            $data[] = array(
                'id' => $santri->id,
                'nama' => $santri->nama
            );
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    // AJAX endpoint untuk generate nomor induk
    public function get_next_nomor_induk() {
        // Check permission
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_status_header(401);
            echo json_encode(['error' => 'Not logged in']);
            return;
        }

        $format = $this->input->post('format') ?: 'angkatan';
        $angkatan = $this->input->post('angkatan') ?: 1;
        
        try {
            $next_nomor = $this->Santri_model->get_next_nomor_induk($format, $angkatan);
            
            // Hitung tahun berdasarkan angkatan untuk informasi
            $tahun = 2018 + ($angkatan - 1);
            
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'nomor_induk' => $next_nomor,
                    'format' => $format,
                    'angkatan' => $angkatan,
                    'tahun' => $tahun
                ]));
        } catch (Exception $e) {
            $this->output->set_status_header(500);
            echo json_encode([
                'success' => false,
                'error' => 'Gagal generate nomor induk: ' . $e->getMessage()
            ]);
        }
    }

    // Export data santri
    public function export($format = 'csv') {
        $santris = $this->Santri_model->get_all_santri();
        
        // Only support CSV format
        $this->export_csv($santris);
    }


    // Export to CSV
    private function export_csv($santris, $format = 'csv') {
        $filename = 'data_santri_' . date('Y-m-d_H-i-s') . '.' . $format;
        
        if ($format == 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
        }

        // Create output stream
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Add header
        fputcsv($output, array(
            'Nomor Induk',
            'Nama',
            'Angkatan',
            'Jenis Kelamin'
        ), ';');

        // Add data
        foreach ($santris as $santri) {
            fputcsv($output, array(
                $santri->nomor_induk,
                $santri->nama,
                $santri->angkatan,
                $santri->jenis_kelamin
            ), ';');
        }

        fclose($output);
        exit;
    }

    // Download template
    public function template() {
        $filename = 'template_import_santri_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        // Create output stream
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Add header
        fputcsv($output, array(
            'Nomor Induk',
            'Nama',
            'Angkatan',
            'Jenis Kelamin'
        ), ';');

        // Add sample data
        fputcsv($output, array(
            '2024001',
            'Ahmad Santri',
            '7',
            'L'
        ), ';');

        fputcsv($output, array(
            '2024002',
            'Siti Santri',
            '7',
            'P'
        ), ';');

        // Add empty rows for user input
        for ($i = 0; $i < 10; $i++) {
            fputcsv($output, array('', '', '', ''), ';');
        }

        fclose($output);
        exit;
    }

    // Import data santri
    public function import() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->process_import();
        } else {
            show_404();
        }
    }

    // Process import data
    private function process_import() {
        $config['upload_path'] = './uploads/temp/';
        $config['allowed_types'] = 'csv';
        $config['max_size'] = 5120; // 5MB
        $config['file_name'] = 'import_santri_' . time();

        // Create temp directory if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('importFile')) {
            $response = array(
                'success' => false,
                'message' => 'Gagal upload file: ' . $this->upload->display_errors()
            );
        } else {
            $upload_data = $this->upload->data();
            $file_path = $upload_data['full_path'];
            
            // Process file based on extension
            $extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
            
            if ($extension == 'csv') {
                $result = $this->process_csv_import($file_path);
            } else {
                $result = array(
                    'success' => false,
                    'message' => 'Format file tidak didukung. Gunakan CSV saja.'
                );
            }

            // Clean up uploaded file
            unlink($file_path);

            $response = $result;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // Process CSV import
    private function process_csv_import($file_path) {
        $handle = fopen($file_path, 'r');
        $skip_header = $this->input->post('skipHeader') == 'true';
        
        $imported = 0;
        $errors = array();
        $line = 0;

        while (($data = fgetcsv($handle, 1000, ';')) !== FALSE) {
            $line++;
            
            // Skip header if needed
            if ($skip_header && $line == 1) {
                continue;
            }

            // Skip empty rows
            if (empty(array_filter($data))) {
                continue;
            }

            // Validate required fields
            if (count($data) < 4) {
                $errors[] = "Baris $line: Data tidak lengkap (minimal 4 kolom)";
                continue;
            }

            $santri_data = array(
                'nomor_induk' => trim($data[0]),
                'nama' => trim($data[1]),
                'angkatan' => trim($data[2]),
                'jenis_kelamin' => trim($data[3]),
                'nama_wali' => '',
                'kontak_wali' => '',
                'hubungan_wali' => '',
                'batas_jajan_harian' => 12000
            );

            // Validate data
            if (empty($santri_data['nomor_induk'])) {
                $errors[] = "Baris $line: Nomor induk tidak boleh kosong";
                continue;
            }

            if (empty($santri_data['nama'])) {
                $errors[] = "Baris $line: Nama santri tidak boleh kosong";
                continue;
            }

            if (!in_array($santri_data['angkatan'], ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'])) {
                $errors[] = "Baris $line: Angkatan harus 1-12";
                continue;
            }

            if (!in_array($santri_data['jenis_kelamin'], ['L', 'P'])) {
                $errors[] = "Baris $line: Jenis kelamin harus L atau P";
                continue;
            }

            // Check if nomor induk already exists
            if ($this->Santri_model->check_nomor_induk_exists($santri_data['nomor_induk'])) {
                $errors[] = "Baris $line: Nomor induk {$santri_data['nomor_induk']} sudah ada";
                continue;
            }

            // Insert data
            if ($this->Santri_model->create_santri($santri_data)) {
                $imported++;
            } else {
                $errors[] = "Baris $line: Gagal menyimpan data";
            }
        }

        fclose($handle);

        $message = "Berhasil mengimport $imported data santri";
        if (!empty($errors)) {
            $message .= ". Error: " . implode(', ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= " dan " . (count($errors) - 5) . " error lainnya";
            }
        }

        return array(
            'success' => $imported > 0,
            'message' => $message,
            'imported' => $imported,
            'errors' => $errors
        );
    }
}
