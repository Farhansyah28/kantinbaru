<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tabungan Transaction Controller
 * Menangani operasi transaksi tabungan (setoran, penarikan)
 */
class Tabungan_transaction extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        // Model sudah di-autoload
    }
    
    /**
     * Setoran tabungan
     */
    public function setoran() {
        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required|trim');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|trim|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_santri_with_tabungan();
            $data['title'] = 'Setoran Tabungan';
            $data['page_title'] = 'Setoran Tabungan';
            $data['content_view'] = 'tabungan/setoran_content';

            load_admin_template('tabungan/setoran_content', $data);
        } else {
            try {
                $santri_id = $this->input->post('santri_id');
                $jenis = $this->input->post('jenis');
                $jumlah = $this->input->post('jumlah');

                if ($this->Tabungan_model->setoran_tabungan($santri_id, $jenis, $jumlah)) {
                    $this->handle_success('Setoran berhasil dilakukan', array(), 'Tabungan Setoran');
                    redirect('tabungan/setoran');
                } else {
                    $this->handle_general_error('Gagal melakukan setoran', 'SETORAN_FAILED', 'Tabungan Setoran');
                    redirect('tabungan/setoran');
                }
            } catch (Exception $e) {
                $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Tabungan Setoran');
                redirect('tabungan/setoran');
            }
        }
    }
    
    /**
     * Penarikan tabungan
     */
    public function penarikan() {
        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required|trim');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|trim|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_santri_with_tabungan();
            $data['title'] = 'Penarikan Tabungan';
            $data['page_title'] = 'Penarikan Tabungan';
            $data['content_view'] = 'tabungan/penarikan_content';

            load_admin_template('tabungan/penarikan_content', $data);
        } else {
            try {
                $santri_id = $this->input->post('santri_id');
                $jenis = $this->input->post('jenis');
                $jumlah = $this->input->post('jumlah');

                if ($this->Tabungan_model->penarikan_tabungan($santri_id, $jenis, $jumlah)) {
                    $this->handle_success('Penarikan berhasil dilakukan', array(), 'Tabungan Penarikan');
                    redirect('tabungan/penarikan');
                } else {
                    $this->handle_general_error('Gagal melakukan penarikan', 'PENARIKAN_FAILED', 'Tabungan Penarikan');
                    redirect('tabungan/penarikan');
                }
            } catch (Exception $e) {
                $this->handle_general_error($e->getMessage(), 'EXCEPTION', 'Tabungan Penarikan');
                redirect('tabungan/penarikan');
            }
        }
    }
    
}
