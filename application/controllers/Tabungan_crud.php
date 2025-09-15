<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tabungan CRUD Controller
 * Menangani operasi CRUD untuk data tabungan
 */
class Tabungan_crud extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        // Model sudah di-autoload
    }
    
    /**
     * Create tabungan
     */
    public function create() {
        $this->require_permission('tabungan_management');
        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim|callback_check_santri_tabungan');
        $this->form_validation->set_rules('saldo_tabungan', 'Saldo Tabungan', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('saldo_jajan', 'Saldo Jajan', 'required|trim|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_santri_with_tabungan();
            $data['title'] = 'Tambah Tabungan';
            $data['page_title'] = 'Tambah Tabungan Baru';
            $data['content_view'] = 'tabungan/create_content';

            load_admin_template('tabungan/create_content', $data);
        } else {
            try {
                $data = array(
                    'santri_id' => $this->input->post('santri_id'),
                    'saldo_tabungan' => $this->input->post('saldo_tabungan'),
                    'saldo_jajan' => $this->input->post('saldo_jajan'),
                    'created_at' => date('Y-m-d H:i:s')
                );

                if ($this->Tabungan_model->create_tabungan($data)) {
                    $this->handle_success('Tabungan berhasil ditambahkan', array(), 'Tabungan Create');
                    redirect('tabungan');
                } else {
                    $this->handle_general_error('Gagal menambahkan tabungan', 'CREATE_FAILED', 'Tabungan Create');
                    redirect('tabungan/create');
                }
            } catch (Exception $e) {
                $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Tabungan Create');
                redirect('tabungan/create');
            }
        }
    }
    
    /**
     * Edit tabungan
     */
    public function edit($id) {
        $this->require_permission('tabungan_management');
        $data['tabungan'] = $this->Tabungan_model->get_tabungan_by_id($id);
        if (!$data['tabungan']) {
            $this->handle_not_found_error('Tabungan', 'Tabungan Edit');
            redirect('tabungan');
            return;
        }

        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim|callback_check_santri_tabungan[' . $id . ']');
        $this->form_validation->set_rules('saldo_tabungan', 'Saldo Tabungan', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('saldo_jajan', 'Saldo Jajan', 'required|trim|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_santri_with_tabungan();
            $data['title'] = 'Edit Tabungan';
            $data['page_title'] = 'Edit Tabungan';
            $data['content_view'] = 'tabungan/edit_content';

            load_admin_template('tabungan/edit_content', $data);
        } else {
            try {
                $update_data = array(
                    'santri_id' => $this->input->post('santri_id'),
                    'saldo_tabungan' => $this->input->post('saldo_tabungan'),
                    'saldo_jajan' => $this->input->post('saldo_jajan'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                if ($this->Tabungan_model->update_tabungan($id, $update_data)) {
                    $this->handle_success('Tabungan berhasil diperbarui', array(), 'Tabungan Edit');
                    redirect('tabungan');
                } else {
                    $this->handle_general_error('Gagal memperbarui tabungan', 'UPDATE_FAILED', 'Tabungan Edit');
                    redirect('tabungan/edit/' . $id);
                }
            } catch (Exception $e) {
                $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Tabungan Edit');
                redirect('tabungan/edit/' . $id);
            }
        }
    }
    
    /**
     * Delete tabungan
     */
    public function delete($id) {
        $this->require_permission('tabungan_management');
        try {
            if ($this->Tabungan_model->delete_tabungan($id)) {
                $this->handle_success('Tabungan berhasil dihapus', array(), 'Tabungan Delete');
            } else {
                $this->handle_general_error('Gagal menghapus tabungan', 'DELETE_FAILED', 'Tabungan Delete');
            }
        } catch (Exception $e) {
            $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Tabungan Delete');
        }
        redirect('tabungan');
    }
    
    /**
     * View tabungan
     */
    public function view($id) {
        $this->require_permission('tabungan_management');
        $data['tabungan'] = $this->Tabungan_model->get_tabungan_by_id($id);
        if (!$data['tabungan']) {
            $this->handle_not_found_error('Tabungan', 'Tabungan View');
            redirect('tabungan');
            return;
        }

        $data['title'] = 'Detail Tabungan';
        $data['page_title'] = 'Detail Tabungan';
        $data['content_view'] = 'tabungan/view_content';

        load_admin_template('tabungan/view_content', $data);
    }
    
    /**
     * Check santri tabungan callback
     */
    public function check_santri_tabungan($santri_id, $exclude_id = null) {
        if ($this->Tabungan_model->check_santri_tabungan_exists($santri_id, $exclude_id)) {
            $this->form_validation->set_message('check_santri_tabungan', 'Santri sudah memiliki tabungan');
            return FALSE;
        }
        return TRUE;
    }
}

