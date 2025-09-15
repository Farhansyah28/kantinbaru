<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ustadz extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Model, library, dan helper sudah di-load oleh MY_Controller
    }

    public function index() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('santri_management');
        $data['ustadzs'] = $this->Ustadz_model->get_all_ustadz();

        // Template data
        $data['title'] = 'Data Ustadz/Ustadzah';
        $data['page_title'] = 'Data Ustadz/Ustadzah';
        $data['breadcrumbs'] = array(
            array('text' => 'Data Ustadz/Ustadzah', 'active' => true)
        );
        $data['content_view'] = 'ustadz/index_content';

        load_admin_template('ustadz/index_content', $data);
    }

    public function create() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('santri_management');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('nomor_telepon', 'Nomor Telepon', 'required|trim|is_unique[ustadz.nomor_telepon]');

        if ($this->form_validation->run() == FALSE) {
            // Template data
            $data['title'] = 'Tambah Ustadz/Ustadzah';
            $data['page_title'] = 'Tambah Ustadz/Ustadzah';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Ustadz/Ustadzah', 'url' => base_url('ustadz')),
                array('text' => 'Tambah Ustadz/Ustadzah', 'active' => true)
            );
            $data['content_view'] = 'ustadz/create_content';

            load_admin_template('ustadz/create_content', $data);
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'nomor_telepon' => $this->input->post('nomor_telepon')
            );

            if ($this->Ustadz_model->create_ustadz($data)) {
                $this->session->set_flashdata('success', 'Ustadz/Ustadzah berhasil ditambahkan');
                redirect('ustadz');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan ustadz/ustadzah');
                redirect('ustadz/create');
            }
        }
    }

    public function edit($id) {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('santri_management');
        $data['ustadz'] = $this->Ustadz_model->get_ustadz_by_id($id);
        if (!$data['ustadz']) {
            show_404();
        }

        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('nomor_telepon', 'Nomor Telepon', 'required|trim|callback_nomor_telepon_check[' . $id . ']');

        if ($this->form_validation->run() == FALSE) {
            // Template data
            $data['title'] = 'Edit Ustadz/Ustadzah';
            $data['page_title'] = 'Edit Ustadz/Ustadzah';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Ustadz/Ustadzah', 'url' => base_url('ustadz')),
                array('text' => 'Edit Ustadz/Ustadzah', 'active' => true)
            );
            $data['content_view'] = 'ustadz/edit_content';

            load_admin_template('ustadz/edit_content', $data);
        } else {
            $update_data = array(
                'nama' => $this->input->post('nama'),
                'nomor_telepon' => $this->input->post('nomor_telepon')
            );

            if ($this->Ustadz_model->update_ustadz($id, $update_data)) {
                $this->session->set_flashdata('success', 'Ustadz/Ustadzah berhasil diperbarui');
                redirect('ustadz');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui ustadz/ustadzah');
                redirect('ustadz/edit/' . $id);
            }
        }
    }

    public function delete($id) {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('santri_management');
        if ($this->Ustadz_model->delete_ustadz($id)) {
            $this->session->set_flashdata('success', 'Ustadz/Ustadzah berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus ustadz/ustadzah');
        }
        redirect('ustadz');
    }

    public function view($id) {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('santri_management');
        $data['ustadz'] = $this->Ustadz_model->get_ustadz_by_id($id);
        if (!$data['ustadz']) {
            show_404();
        }

        // Template data
        $data['title'] = 'Detail Ustadz/Ustadzah';
        $data['page_title'] = 'Detail Ustadz/Ustadzah';
        $data['breadcrumbs'] = array(
            array('text' => 'Data Ustadz/Ustadzah', 'url' => base_url('ustadz')),
            array('text' => 'Detail Ustadz/Ustadzah', 'active' => true)
        );
        $data['content_view'] = 'ustadz/view_content';

        load_admin_template('ustadz/view_content', $data);
    }

    // Callback validation for nomor_telepon uniqueness
    public function nomor_telepon_check($nomor_telepon, $id) {
        if ($this->Ustadz_model->check_nomor_telepon_exists($nomor_telepon, $id)) {
            $this->form_validation->set_message('nomor_telepon_check', 'Nomor Telepon sudah digunakan');
            return FALSE;
        }
        return TRUE;
    }

    // API method for POS dropdown
    public function get_ustadz_api() {
        $ustadzs = $this->Ustadz_model->get_all_ustadz();
        $data = array();
        
        foreach ($ustadzs as $ustadz) {
            $data[] = array(
                'id' => $ustadz->id,
                'nama' => $ustadz->nama
            );
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
