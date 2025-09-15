<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tabungan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Authentication, model, library, dan helper sudah di-handle oleh MY_Controller
        // AJAX authentication juga sudah di-handle oleh MY_Controller
    }

    public function index() {
        $this->require_permission('tabungan_management');
        
        // Get gender filter for santri data
        $gender_filter = $this->get_gender_filter();
        $data['tabungans'] = $this->Tabungan_model->get_all_tabungan($gender_filter);

        // Debug: cek data

        // Template data
        $data['title'] = 'Data Tabungan';
        $data['page_title'] = 'Data Tabungan';
        $data['breadcrumbs'] = array(
            array('text' => 'Data Tabungan', 'active' => true)
        );
        $data['content_view'] = 'tabungan/index_content';

        load_admin_template('tabungan/index_content', $data);
    }

    public function create() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('tabungan_management');

        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim|callback_check_santri_tabungan');
        $this->form_validation->set_rules('saldo_tabungan', 'Saldo Tabungan', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('saldo_jajan', 'Saldo Jajan', 'required|trim|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_santri_without_tabungan();

            // Template data
            $data['title'] = 'Tambah Tabungan';
            $data['page_title'] = 'Tambah Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Tambah Tabungan', 'active' => true)
            );
            $data['content_view'] = 'tabungan/create_content';

            load_admin_template('tabungan/create_content', $data);
        } else {
            $data = array(
                'santri_id' => $this->input->post('santri_id'),
                'saldo_tabungan' => $this->input->post('saldo_tabungan'),
                'saldo_jajan' => $this->input->post('saldo_jajan')
            );

            if ($this->Tabungan_model->create_tabungan($data)) {
                $this->session->set_flashdata('success', 'Tabungan berhasil ditambahkan');
                redirect('tabungan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan tabungan');
                redirect('tabungan/create');
            }
        }
    }

    public function edit($id) {
        // Authentication sudah di-handle oleh MY_Controller

        $data['tabungan'] = $this->Tabungan_model->get_tabungan_by_id($id);
        if (!$data['tabungan']) {
            show_404();
        }

        $this->form_validation->set_rules('saldo_tabungan', 'Saldo Tabungan', 'required|trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('saldo_jajan', 'Saldo Jajan', 'required|trim|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            // Template data
            $data['title'] = 'Edit Tabungan';
            $data['page_title'] = 'Edit Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Edit Tabungan', 'active' => true)
            );
            $data['content_view'] = 'tabungan/edit_content';

            load_admin_template('tabungan/edit_content', $data);
        } else {
            $update_data = array(
                'saldo_tabungan' => $this->input->post('saldo_tabungan'),
                'saldo_jajan' => $this->input->post('saldo_jajan')
            );

            if ($this->Tabungan_model->update_tabungan($id, $update_data)) {
                $this->session->set_flashdata('success', 'Tabungan berhasil diperbarui');
                redirect('tabungan');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui tabungan');
                redirect('tabungan/edit/' . $id);
            }
        }
    }

    public function delete($id) {
        // Authentication sudah di-handle oleh MY_Controller

        if ($this->Tabungan_model->delete_tabungan($id)) {
            $this->session->set_flashdata('success', 'Tabungan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus tabungan');
        }
        redirect('tabungan');
    }

    public function view($id) {
        // Authentication sudah di-handle oleh MY_Controller

        $data['tabungan'] = $this->Tabungan_model->get_tabungan_by_id($id);
        if (!$data['tabungan']) {
            show_404();
        }

        // Template data
        $data['title'] = 'Detail Tabungan';
        $data['page_title'] = 'Detail Tabungan';
        $data['breadcrumbs'] = array(
            array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
            array('text' => 'Detail Tabungan', 'active' => true)
        );
        $data['content_view'] = 'tabungan/view_content';

        load_admin_template('tabungan/view_content', $data);
    }

    public function setoran() {
        // Authentication sudah di-handle oleh MY_Controller

        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required|trim');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|trim|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_all_tabungan_with_santri();

            // Template data
            $data['title'] = 'Setoran Tabungan';
            $data['page_title'] = 'Setoran Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Setoran Tabungan', 'active' => true)
            );
            $data['content_view'] = 'tabungan/setoran_content';

            load_admin_template('tabungan/setoran_content', $data);
        } else {
            $santri_id = $this->input->post('santri_id');
            $jenis = $this->input->post('jenis');
            $jumlah = $this->input->post('jumlah');
            $keterangan = $this->input->post('keterangan');

            if ($this->Tabungan_model->setoran_tabungan($santri_id, $jenis, $jumlah, $keterangan)) {
                $this->session->set_flashdata('success', 'Setoran berhasil dilakukan');
                redirect('tabungan');
            } else {
                $this->session->set_flashdata('error', 'Gagal melakukan setoran');
                redirect('tabungan/setoran');
            }
        }
    }

    public function penarikan() {
        // Authentication sudah di-handle oleh MY_Controller

        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required|trim');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|trim|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_all_tabungan_with_santri();

            // Template data
            $data['title'] = 'Penarikan Tabungan';
            $data['page_title'] = 'Penarikan Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Penarikan Tabungan', 'active' => true)
            );
            $data['content_view'] = 'tabungan/penarikan_content';

            load_admin_template('tabungan/penarikan_content', $data);
        } else {
            $santri_id = $this->input->post('santri_id');
            $jenis = $this->input->post('jenis');
            $jumlah = $this->input->post('jumlah');
            $keterangan = $this->input->post('keterangan');

            if ($this->Tabungan_model->penarikan_tabungan($santri_id, $jenis, $jumlah, $keterangan)) {
                $this->session->set_flashdata('success', 'Penarikan berhasil dilakukan');
                redirect('tabungan');
            } else {
                $this->session->set_flashdata('error', 'Gagal melakukan penarikan');
                redirect('tabungan/penarikan');
            }
        }
    }

    public function setoran_massal() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('tabungan_management');

        if ($this->input->method() == 'post') {
            // Process mass deposit
            $setoran_data = $this->input->post('setoran_data');
            
            if (empty($setoran_data) || !is_array($setoran_data)) {
                $this->session->set_flashdata('error', 'Data setoran tidak valid');
                redirect('tabungan/setoran_massal');
            }

            $success_count = 0;
            $error_count = 0;
            $errors = array();
            $success_details = array();
            $error_details = array();

            foreach ($setoran_data as $index => $data) {
                if (empty($data['santri_id']) || empty($data['kategori']) || empty($data['nominal'])) {
                    $error_count++;
                    $errors[] = "Baris " . ($index + 1) . ": Data tidak lengkap";
                    $error_details[] = array(
                        'baris' => $index + 1,
                        'santri' => 'Data tidak lengkap',
                        'kategori' => $data['kategori'] ?? '-',
                        'nominal' => $data['nominal'] ?? '-',
                        'error' => 'Data tidak lengkap'
                    );
                    continue;
                }

                $santri_id = $data['santri_id'];
                $kategori = $data['kategori'];
                $nominal = str_replace(['Rp', '.', ','], '', $data['nominal']);
                $nominal = (int) $nominal;
                $keterangan = $data['keterangan'] ?: "Setoran massal {$kategori}";

                // Get santri info for display
                $santri = $this->Tabungan_model->get_santri_by_id($santri_id);
                $santri_name = $santri ? $santri->nama . ' (' . $santri->nomor_induk . ')' : 'Santri tidak ditemukan';

                if ($this->Tabungan_model->setoran_tabungan($santri_id, $kategori, $nominal, $keterangan)) {
                    $success_count++;
                    $success_details[] = array(
                        'baris' => $index + 1,
                        'santri' => $santri_name,
                        'kategori' => ucfirst($kategori),
                        'nominal' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                        'keterangan' => $keterangan
                    );
                } else {
                    $error_count++;
                    $errors[] = "Baris " . ($index + 1) . ": Gagal melakukan setoran";
                    $error_details[] = array(
                        'baris' => $index + 1,
                        'santri' => $santri_name,
                        'kategori' => ucfirst($kategori),
                        'nominal' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                        'error' => 'Gagal melakukan setoran'
                    );
                }
            }

            // Store detailed results in session
            $this->session->set_flashdata('setoran_result', array(
                'success_count' => $success_count,
                'error_count' => $error_count,
                'success_details' => $success_details,
                'error_details' => $error_details,
                'total_count' => $success_count + $error_count
            ));

            // Redirect kembali ke halaman setoran massal untuk memberikan feedback
            redirect('tabungan/setoran_massal');
        } else {
            // Load form
            $data['santris'] = $this->Tabungan_model->get_all_tabungan_with_santri();

            // Template data
            $data['title'] = 'Setoran Massal Tabungan';
            $data['page_title'] = 'Setoran Massal Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Setoran', 'url' => base_url('tabungan/setoran')),
                array('text' => 'Setoran Massal', 'active' => true)
            );
            $data['content_view'] = 'tabungan/setoran_massal_content';

            load_admin_template('tabungan/setoran_massal_content', $data);
        }
    }

    public function penarikan_massal() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('tabungan_management');

        if ($this->input->method() == 'post') {
            // Process mass withdrawal
            $penarikan_data = $this->input->post('penarikan_data');
            
            if (empty($penarikan_data) || !is_array($penarikan_data)) {
                $this->session->set_flashdata('error', 'Data penarikan tidak valid');
                redirect('tabungan/penarikan_massal');
            }

            $success_count = 0;
            $error_count = 0;
            $errors = array();
            $success_details = array();
            $error_details = array();

            foreach ($penarikan_data as $index => $data) {
                if (empty($data['santri_id']) || empty($data['kategori']) || empty($data['nominal'])) {
                    $error_count++;
                    $errors[] = "Baris " . ($index + 1) . ": Data tidak lengkap";
                    $error_details[] = array(
                        'baris' => $index + 1,
                        'santri' => 'Data tidak lengkap',
                        'kategori' => $data['kategori'] ?? '-',
                        'nominal' => $data['nominal'] ?? '-',
                        'error' => 'Data tidak lengkap'
                    );
                    continue;
                }

                $santri_id = $data['santri_id'];
                $kategori = $data['kategori'];
                $nominal = str_replace(['Rp', '.', ','], '', $data['nominal']);
                $nominal = (int) $nominal;
                $keterangan = $data['keterangan'] ?: "Penarikan massal {$kategori}";

                // Get santri info for display
                $santri = $this->Tabungan_model->get_santri_by_id($santri_id);
                $santri_name = $santri ? $santri->nama . ' (' . $santri->nomor_induk . ')' : 'Santri tidak ditemukan';

                if ($this->Tabungan_model->penarikan_tabungan($santri_id, $kategori, $nominal, $keterangan)) {
                    $success_count++;
                    $success_details[] = array(
                        'baris' => $index + 1,
                        'santri' => $santri_name,
                        'kategori' => ucfirst($kategori),
                        'nominal' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                        'keterangan' => $keterangan
                    );
                } else {
                    $error_count++;
                    $errors[] = "Baris " . ($index + 1) . ": Gagal melakukan penarikan";
                    $error_details[] = array(
                        'baris' => $index + 1,
                        'santri' => $santri_name,
                        'kategori' => ucfirst($kategori),
                        'nominal' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                        'error' => 'Gagal melakukan penarikan'
                    );
                }
            }

            // Store detailed results in session
            $this->session->set_flashdata('penarikan_result', array(
                'success_count' => $success_count,
                'error_count' => $error_count,
                'success_details' => $success_details,
                'error_details' => $error_details,
                'total_count' => $success_count + $error_count
            ));

            // Redirect kembali ke halaman penarikan massal untuk memberikan feedback
            redirect('tabungan/penarikan_massal');
        } else {
            // Load form
            $data['santris'] = $this->Tabungan_model->get_all_tabungan_with_santri();

            // Template data
            $data['title'] = 'Penarikan Massal Tabungan';
            $data['page_title'] = 'Penarikan Massal Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Penarikan', 'url' => base_url('tabungan/penarikan')),
                array('text' => 'Penarikan Massal', 'active' => true)
            );
            $data['content_view'] = 'tabungan/penarikan_massal_content';

            load_admin_template('tabungan/penarikan_massal_content', $data);
        }
    }

    /**
     * Endpoint untuk DataTables server-side
     */
    public function list_json() {
        // Note: originally this endpoint only accepted AJAX requests. Some proxies
        // or setups may remove the X-Requested-With header; allow non-AJAX here so
        // the DataTables client can still fetch data. If you want to re-enable
        // strict AJAX-only access, restore the is_ajax_request() check.

        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));

        $search_value = $this->input->post('search')['value'] ?? '';

        // Order handling
        $order_col_index = $this->input->post('order')[0]['column'] ?? 7; // default updated_at
        $order_dir = $this->input->post('order')[0]['dir'] ?? 'desc';

        // Map column index (from JS columns) to DB column
        $col_map = [
            0 => null, // no
            1 => 'santri.nomor_induk',
            2 => 'santri.nama',
            3 => 'santri.kelas',
            4 => 'tabungan.saldo_tabungan',
            5 => 'tabungan.saldo_jajan',
            6 => 'tabungan.saldo_tabungan', // total handled in PHP
            7 => 'tabungan.updated_at'
        ];

        $order_column = $col_map[$order_col_index] ?? 'tabungan.updated_at';

    $totalData = $this->Tabungan_model->count_all_tabungan();
    $totalFiltered = $this->Tabungan_model->count_filtered_tabungan($search_value);

    $results = $this->Tabungan_model->get_filtered_tabungan($length, $start, $search_value, $order_column, $order_dir);

    // Debug logging to help diagnose "data tidak tampil" issues. Check
    // application/logs/ if you don't see these in the browser console.
    // last SQL executed (should be the filtered select)
    $last = $this->db->last_query();

        $data = array();
        $no = $start + 1;
        foreach ($results as $r) {
            $total = (float)$r->saldo_tabungan + (float)$r->saldo_jajan;
            $row = array();
            $row[] = $no++;
            $row[] = $r->nomor_induk;
            $row[] = $r->nama_santri;
            $row[] = $r->kelas;
            $row[] = (float)$r->saldo_tabungan;
            $row[] = (float)$r->saldo_jajan;
            $row[] = $total;
            $row[] = !empty($r->updated_at) ? date('d/m/Y H:i', strtotime($r->updated_at)) : '-';
            $data[] = $row;
        }

    $json_data = array(
            'draw' => $draw,
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data
        );

    // Ensure JSON header for client
    $this->output->set_content_type('application/json')->set_output(json_encode($json_data));
    }

    // Callback validation for santri tabungan check
    public function check_santri_tabungan($santri_id) {
        if ($this->Tabungan_model->check_santri_has_tabungan($santri_id)) {
            $this->form_validation->set_message('check_santri_tabungan', 'Santri ini sudah memiliki tabungan');
            return FALSE;
        }
        return TRUE;
    }

    // Transfer kategori tabungan
    public function transfer() {
        // Authentication sudah di-handle oleh MY_Controller

        $this->form_validation->set_rules('santri_id', 'Santri', 'required|trim');
        $this->form_validation->set_rules('dari_kategori', 'Kategori Asal', 'required|trim|in_list[tabungan,jajan]');
        $this->form_validation->set_rules('ke_kategori', 'Kategori Tujuan', 'required|trim|in_list[tabungan,jajan]');
        $this->form_validation->set_rules('jumlah', 'Jumlah Transfer', 'required|trim|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_santri_with_tabungan();

            // Template data
            $data['title'] = 'Transfer Kategori Tabungan';
            $data['page_title'] = 'Transfer Kategori Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Transfer Kategori', 'active' => true)
            );
            $data['content_view'] = 'tabungan/transfer_content';

            load_admin_template('tabungan/transfer_content', $data);
        } else {
            $santri_id = $this->input->post('santri_id');
            $dari_kategori = $this->input->post('dari_kategori');
            $ke_kategori = $this->input->post('ke_kategori');
            $jumlah = $this->input->post('jumlah');

            // Validasi kategori tidak sama
            if ($dari_kategori == $ke_kategori) {
                $this->session->set_flashdata('error', 'Kategori asal dan tujuan tidak boleh sama');
                redirect('tabungan/transfer');
            }

            // Validasi saldo cukup
            $tabungan = $this->Tabungan_model->get_tabungan_by_santri_id($santri_id);
            if (!$tabungan) {
                $this->session->set_flashdata('error', 'Tabungan santri tidak ditemukan');
                redirect('tabungan/transfer');
            }

            $saldo_asal = ($dari_kategori == 'tabungan') ? $tabungan->saldo_tabungan : $tabungan->saldo_jajan;
            if ($saldo_asal < $jumlah) {
                $this->session->set_flashdata('error', 'Saldo ' . ucfirst($dari_kategori) . ' tidak mencukupi');
                redirect('tabungan/transfer');
            }

            // Lakukan transfer
            if ($this->Tabungan_model->transfer_kategori($santri_id, $dari_kategori, $ke_kategori, $jumlah)) {
                $this->session->set_flashdata('success', 'Transfer kategori berhasil dilakukan');
                redirect('tabungan');
            } else {
                $this->session->set_flashdata('error', 'Gagal melakukan transfer kategori');
                redirect('tabungan/transfer');
            }
        }
    }

    // Transfer antar santri
    public function transfer_santri() {
        // Authentication sudah di-handle oleh MY_Controller

        $this->form_validation->set_rules('santri_asal', 'Santri Asal', 'required|trim');
        $this->form_validation->set_rules('santri_tujuan', 'Santri Tujuan', 'required|trim');
        $this->form_validation->set_rules('kategori_asal', 'Kategori Saldo Asal', 'required|trim|in_list[tabungan,jajan]');
        $this->form_validation->set_rules('kategori_tujuan', 'Kategori Saldo Tujuan', 'required|trim|in_list[tabungan,jajan]');
        $this->form_validation->set_rules('jumlah', 'Jumlah Transfer', 'required|trim|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $data['santris'] = $this->Tabungan_model->get_santri_with_tabungan();

            // Template data
            $data['title'] = 'Transfer Antar Santri';
            $data['page_title'] = 'Transfer Antar Santri';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Transfer Antar Santri', 'active' => true)
            );
            $data['content_view'] = 'tabungan/transfer_santri_content';

            load_admin_template('tabungan/transfer_santri_content', $data);
        } else {
            $santri_asal = $this->input->post('santri_asal');
            $santri_tujuan = $this->input->post('santri_tujuan');
            $kategori_asal = $this->input->post('kategori_asal');
            $kategori_tujuan = $this->input->post('kategori_tujuan');
            $jumlah = $this->input->post('jumlah');

            // Validasi santri tidak sama
            if ($santri_asal == $santri_tujuan) {
                $this->session->set_flashdata('error', 'Santri asal dan tujuan tidak boleh sama');
                redirect('tabungan/transfer_santri');
            }

            // Validasi saldo cukup
            $tabungan_asal = $this->Tabungan_model->get_tabungan_by_santri_id($santri_asal);
            $tabungan_tujuan = $this->Tabungan_model->get_tabungan_by_santri_id($santri_tujuan);

            if (!$tabungan_asal || !$tabungan_tujuan) {
                $this->session->set_flashdata('error', 'Tabungan santri tidak ditemukan');
                redirect('tabungan/transfer_santri');
            }

            $saldo_asal = ($kategori_asal == 'tabungan') ? $tabungan_asal->saldo_tabungan : $tabungan_asal->saldo_jajan;
            if ($saldo_asal < $jumlah) {
                $this->session->set_flashdata('error', 'Saldo ' . ucfirst($kategori_asal) . ' santri asal tidak mencukupi');
                redirect('tabungan/transfer_santri');
            }

            // Lakukan transfer
            if ($this->Tabungan_model->transfer_antar_santri($santri_asal, $santri_tujuan, $kategori_asal, $kategori_tujuan, $jumlah)) {
                $this->session->set_flashdata('success', 'Transfer antar santri berhasil dilakukan');
                redirect('tabungan');
            } else {
                $this->session->set_flashdata('error', 'Gagal melakukan transfer antar santri');
                redirect('tabungan/transfer_santri');
            }
        }
    }

    // Riwayat transaksi tabungan
    public function riwayat() {
        // Authentication sudah di-handle oleh MY_Controller

        // Get filter parameters
        $santri_id = $this->input->get('santri_id');
        $jenis = $this->input->get('jenis');
        $kategori = $this->input->get('kategori');
        $tanggal_dari = $this->input->get('tanggal_dari');
        $tanggal_sampai = $this->input->get('tanggal_sampai');

        // Pagination parameters
        $per_page = 50; // Load 50 records per page untuk performa optimal
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;

        $filters = [
            'santri_id' => $santri_id,
            'jenis' => $jenis,
            'kategori' => $kategori,
            'tanggal_dari' => $tanggal_dari,
            'tanggal_sampai' => $tanggal_sampai
        ];

        // Get data for filters
        // Get gender filter for santri data
        $gender_filter = $this->get_gender_filter();
        $data['santris'] = $this->Tabungan_model->get_santri_with_tabungan($gender_filter);

        // Get paginated data dengan method yang dioptimasi dan informasi transfer
        $data['transaksis'] = $this->Tabungan_model->get_riwayat_transaksi_with_transfer_info($filters, $per_page, $offset, $gender_filter);

        // Get total count untuk pagination dengan method yang dioptimasi
        $data['total_records'] = $this->Tabungan_model->count_riwayat_transaksi_optimized($filters, $gender_filter);
        $data['per_page'] = $per_page;
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($data['total_records'] / $per_page);

        // Template data
        $data['title'] = 'Riwayat Transaksi Tabungan';
        $data['page_title'] = 'Riwayat Transaksi Tabungan';
        $data['breadcrumbs'] = array(
            array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
            array('text' => 'Riwayat Transaksi', 'active' => true)
        );
        $data['content_view'] = 'tabungan/riwayat_content_new';

        load_admin_template('tabungan/riwayat_content_new', $data);
    }

    // Export data tabungan
    public function export($format = 'csv') {
        $tabungans = $this->Tabungan_model->get_all_tabungan();
        
        // Only support CSV format
        $this->export_csv($tabungans);
    }

    // Export to CSV
    private function export_csv($tabungans) {
        $filename = 'data_tabungan_' . date('Y-m-d_H-i-s') . '.csv';
        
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
            'Nama Santri',
            'Saldo Tabungan',
            'Saldo Jajan'
        ), ';');

        // Add data
        foreach ($tabungans as $tabungan) {
            fputcsv($output, array(
                $tabungan->nomor_induk,
                $tabungan->nama_santri,
                $tabungan->saldo_tabungan,
                $tabungan->saldo_jajan
            ), ';');
        }

        fclose($output);
        exit;
    }

    // Download template
    public function template() {
        $filename = 'template_import_tabungan_' . date('Y-m-d') . '.csv';
        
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
            'Nama Santri',
            'Saldo Tabungan',
            'Saldo Jajan'
        ), ';');

        // Add sample data
        fputcsv($output, array(
            '2024001',
            'Ahmad Santri',
            '50000',
            '25000'
        ), ';');

        fputcsv($output, array(
            '2024002',
            'Siti Santri',
            '75000',
            '30000'
        ), ';');

        // Add empty rows for user input
        for ($i = 0; $i < 10; $i++) {
            fputcsv($output, array('', '', '', ''), ';');
        }

        fclose($output);
        exit;
    }

    // Import data tabungan
    public function import() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->process_import();
        } else {
            // Show import form
            $data['title'] = 'Import Data Tabungan';
            $data['page_title'] = 'Import Data Tabungan';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Import Data', 'active' => true)
            );
            $data['content_view'] = 'tabungan/import_content';

            load_admin_template('tabungan/import_content', $data);
        }
    }

    // Process import data with enhanced security
    private function process_import() {
        // Enhanced file validation for CSV upload
        if (!empty($_FILES['importFile']['name'])) {
            $file_info = pathinfo($_FILES['importFile']['name']);
            $file_extension = strtolower($file_info['extension']);
            $allowed_extensions = array('csv');
            $allowed_mime_types = array('text/csv', 'application/csv', 'text/plain');
            
            // Validate file extension
            if (!in_array($file_extension, $allowed_extensions)) {
                $response = array(
                    'success' => false,
                    'message' => 'Tipe file tidak diizinkan. Hanya file CSV yang diperbolehkan.'
                );
                echo json_encode($response);
                return;
            }
            
            // Validate MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $_FILES['importFile']['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mime_type, $allowed_mime_types)) {
                $response = array(
                    'success' => false,
                    'message' => 'Tipe file tidak valid. File mungkin rusak atau bukan CSV.'
                );
                echo json_encode($response);
                return;
            }
            
            // Validate file size (5MB max)
            if ($_FILES['importFile']['size'] > 5242880) { // 5MB in bytes
                $response = array(
                    'success' => false,
                    'message' => 'Ukuran file terlalu besar. Maksimal 5MB.'
                );
                echo json_encode($response);
                return;
            }
        }
        
        $config['upload_path'] = './uploads/temp/';
        $config['allowed_types'] = 'csv';
        $config['max_size'] = 5120; // 5MB
        $config['file_name'] = 'import_tabungan_' . time();
        $config['overwrite'] = FALSE;
        $config['remove_spaces'] = TRUE;

        // Create temp directory if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('importFile')) {
            $response = array(
                'success' => false,
                'message' => 'Upload gagal: ' . $this->upload->display_errors()
            );
        } else {
            $upload_data = $this->upload->data();
            $file_path = $upload_data['full_path'];
            $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));

            if ($file_extension == 'csv') {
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

            $tabungan_data = array(
                'nomor_induk' => trim($data[0]),
                'nama_santri' => trim($data[1]),
                'saldo_tabungan' => trim($data[2]),
                'saldo_jajan' => trim($data[3])
            );

            // Validate data
            if (empty($tabungan_data['nomor_induk'])) {
                $errors[] = "Baris $line: Nomor induk tidak boleh kosong";
                continue;
            }

            if (empty($tabungan_data['nama_santri'])) {
                $errors[] = "Baris $line: Nama santri tidak boleh kosong";
                continue;
            }

            if (!is_numeric($tabungan_data['saldo_tabungan']) || $tabungan_data['saldo_tabungan'] < 0) {
                $errors[] = "Baris $line: Saldo tabungan harus berupa angka >= 0";
                continue;
            }

            if (!is_numeric($tabungan_data['saldo_jajan']) || $tabungan_data['saldo_jajan'] < 0) {
                $errors[] = "Baris $line: Saldo jajan harus berupa angka >= 0";
                continue;
            }

            // Check if santri exists
            $santri = $this->Tabungan_model->get_santri_by_nomor_induk($tabungan_data['nomor_induk']);
            if (!$santri) {
                $errors[] = "Baris $line: Santri dengan nomor induk {$tabungan_data['nomor_induk']} tidak ditemukan";
                continue;
            }

            // Check if tabungan already exists
            $existing_tabungan = $this->Tabungan_model->get_tabungan_by_santri_id($santri->id);
            
            $tabungan_data_update = array(
                'saldo_tabungan' => floatval($tabungan_data['saldo_tabungan']),
                'saldo_jajan' => floatval($tabungan_data['saldo_jajan']),
                'updated_at' => date('Y-m-d H:i:s')
            );

            if ($existing_tabungan) {
                // Update existing tabungan
                if ($this->Tabungan_model->update_tabungan($existing_tabungan->id, $tabungan_data_update)) {
                    // Catat riwayat transaksi untuk update
                    $this->Tabungan_model->log_import_transaksi(
                        $santri->id, 
                        'tabungan', 
                        floatval($tabungan_data['saldo_tabungan']), 
                        "Import update tabungan: " . $tabungan_data['nama_santri']
                    );
                    $this->Tabungan_model->log_import_transaksi(
                        $santri->id, 
                        'jajan', 
                        floatval($tabungan_data['saldo_jajan']), 
                        "Import update jajan: " . $tabungan_data['nama_santri']
                    );
                    $imported++;
                } else {
                    $errors[] = "Baris $line: Gagal mengupdate data tabungan";
                }
            } else {
                // Create new tabungan
                $insert_data = array(
                    'santri_id' => $santri->id,
                    'saldo_tabungan' => floatval($tabungan_data['saldo_tabungan']),
                    'saldo_jajan' => floatval($tabungan_data['saldo_jajan']),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                if ($this->Tabungan_model->create_tabungan($insert_data)) {
                    // Catat riwayat transaksi untuk create
                    $this->Tabungan_model->log_import_transaksi(
                        $santri->id, 
                        'tabungan', 
                        floatval($tabungan_data['saldo_tabungan']), 
                        "Import create tabungan: " . $tabungan_data['nama_santri']
                    );
                    $this->Tabungan_model->log_import_transaksi(
                        $santri->id, 
                        'jajan', 
                        floatval($tabungan_data['saldo_jajan']), 
                        "Import create jajan: " . $tabungan_data['nama_santri']
                    );
                    $imported++;
                } else {
                    $errors[] = "Baris $line: Gagal menyimpan data tabungan";
                }
            }
        }

        fclose($handle);

        return array(
            'success' => true,
            'imported' => $imported,
            'errors' => $errors,
            'message' => "Berhasil memproses $imported data tabungan (update/create)" . (count($errors) > 0 ? " dengan " . count($errors) . " error" : "")
        );
    }

    // ===== NEW METHODS FOR DATATABLES AND SOFT DELETE =====

    // AJAX endpoint for DataTables server-side processing
    public function riwayat_ajax() {
        // Check if user is logged in first
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_status_header(401);
            $this->output->set_content_type('application/json');
            echo json_encode(['error' => 'Not logged in']);
            return;
        }
        
        // Debug: Log session info (temporary)
        // log_message('debug', 'riwayat_ajax: User role: ' . $this->session->userdata('role'));
        
        // Check permission for AJAX
        if (!can_access('tabungan_management')) {
            $this->output->set_status_header(403);
            $this->output->set_content_type('application/json');
            echo json_encode(['error' => 'Access denied', 'role' => $this->session->userdata('role')]);
            return;
        }

        // Get parameters from DataTables
        $draw = $this->input->post('draw');
        $start = (int)$this->input->post('start');
        $length = (int)$this->input->post('length');
        $search = $this->input->post('search')['value'] ?? '';
        $santri_id = $this->input->post('santri_id');
        $jenis = $this->input->post('jenis');
        $kategori = $this->input->post('kategori');
        
        // Validate parameters
        if ($length <= 0) $length = 25;
        if ($start < 0) $start = 0;

        // Get gender filter
        $gender_filter = $this->get_gender_filter();

        try {
            // Get data
            $data = $this->Tabungan_model->get_riwayat_transaksi_datatables(
                $length, $start, $search, $santri_id, $jenis, $kategori, $gender_filter
            );

            // Get total count
            $total_records = $this->Tabungan_model->count_riwayat_transaksi_datatables(
                $search, $santri_id, $jenis, $kategori, $gender_filter
            );
        } catch (Exception $e) {
            log_message('error', 'riwayat_ajax error: ' . $e->getMessage());
            $this->output->set_status_header(500);
            $this->output->set_content_type('application/json');
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            return;
        }

        // Format data for DataTables
        $formatted_data = array();
        foreach ($data as $row) {
            $formatted_data[] = array(
                'id' => $row->id,
                'santri' => $row->nama_santri . ' (' . $row->nomor_induk . ')',
                'jenis' => ucfirst(str_replace('_', ' ', $row->jenis)),
                'kategori' => ucfirst($row->kategori),
                'jumlah' => 'Rp ' . number_format($row->jumlah, 0, ',', '.'),
                'keterangan' => $row->keterangan . 
                    ($row->nama_santri_pengirim ? ' → ' . $row->nama_santri_pengirim : ''),
                'tanggal' => date('d/m/Y H:i', strtotime($row->created_at)),
                'admin' => $row->nama_admin,
                'actions' => '<button class="btn btn-danger btn-sm" onclick="deleteTransaksi(' . $row->id . ')">
                    <i class="fas fa-trash"></i> Hapus
                </button>'
            );
        }

        // Return JSON response
        $this->output->set_content_type('application/json');
        echo json_encode(array(
            'draw' => intval($draw),
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_records,
            'data' => $formatted_data
        ));
    }

    // AJAX endpoint for deleting transaction
    public function delete_transaksi_tabungan() {
        // Check permission for AJAX
        if (!can_access('tabungan_management')) {
            $this->output->set_status_header(403);
            $this->output->set_content_type('application/json');
            echo json_encode(['error' => 'Access denied']);
            return;
        }

        $transaksi_id = $this->input->post('transaksi_id');
        $reason = $this->input->post('reason');

        if (empty($transaksi_id)) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Transaksi ID required']);
            return;
        }

        // Perform soft delete
        $result = $this->Tabungan_model->soft_delete_transaksi_tabungan($transaksi_id, $reason);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Transaksi berhasil dihapus']);
        } else {
            $this->output->set_status_header(500);
            echo json_encode(['error' => 'Gagal menghapus transaksi']);
        }
    }

    public function penarikan_massal_v2() {
        // Authentication sudah di-handle oleh MY_Controller
        // Check permission with better error handling
        if (!$this->can_access('tabungan_management')) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk fitur penarikan massal');
            redirect('dashboard');
            return;
        }
        
        // Debug: Log method access
        log_message('debug', 'Penarikan Massal V2 method accessed by user: ' . $this->session->userdata('username'));

        if ($this->input->method() == 'post') {
            // Debug: Log the request
            log_message('debug', 'Penarikan Massal V2 POST request received');
            log_message('debug', 'POST data: ' . print_r($this->input->post(), TRUE));
            
            try {
                // Process mass withdrawal v2
                $penarikan_data = $this->input->post('penarikan_data');
                
                if (empty($penarikan_data) || !is_array($penarikan_data)) {
                    log_message('error', 'Penarikan Massal V2: Invalid penarikan_data');
                    $this->session->set_flashdata('error', 'Data penarikan tidak valid');
                    redirect('tabungan/penarikan_massal_v2');
                    return;
                }

            $success_count = 0;
            $error_count = 0;
            $errors = array();
            $success_details = array();
            $error_details = array();

            foreach ($penarikan_data as $index => $data) {
                if (empty($data['santri_id']) || empty($data['kategori']) || empty($data['nominal'])) {
                    $error_count++;
                    $errors[] = "Baris " . ($index + 1) . ": Data tidak lengkap";
                    $error_details[] = array(
                        'baris' => $index + 1,
                        'santri' => 'Data tidak lengkap',
                        'kategori' => $data['kategori'] ?? '-',
                        'nominal' => $data['nominal'] ?? '-',
                        'error' => 'Data tidak lengkap'
                    );
                    continue;
                }

                $santri_id = $data['santri_id'];
                $kategori = $data['kategori'];
                $nominal = str_replace(['Rp', '.', ','], '', $data['nominal']);
                $nominal = (int) $nominal;
                $keterangan = $data['keterangan'] ?: "Penarikan massal {$kategori}";

                // Get santri info for display
                $santri = $this->Tabungan_model->get_santri_by_id($santri_id);
                $santri_name = $santri ? $santri->nama . ' (' . $santri->nomor_induk . ')' : 'Santri tidak ditemukan';

                if ($this->Tabungan_model->penarikan_tabungan($santri_id, $kategori, $nominal, $keterangan)) {
                    $success_count++;
                    $success_details[] = array(
                        'baris' => $index + 1,
                        'santri' => $santri_name,
                        'kategori' => ucfirst($kategori),
                        'nominal' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                        'keterangan' => $keterangan
                    );
                } else {
                    $error_count++;
                    $errors[] = "Baris " . ($index + 1) . ": Gagal melakukan penarikan";
                    $error_details[] = array(
                        'baris' => $index + 1,
                        'santri' => $santri_name,
                        'kategori' => ucfirst($kategori),
                        'nominal' => 'Rp ' . number_format($nominal, 0, ',', '.'),
                        'error' => 'Gagal melakukan penarikan'
                    );
                }
            }

            // Store detailed results in session
            $this->session->set_flashdata('penarikan_result', array(
                'success_count' => $success_count,
                'error_count' => $error_count,
                'success_details' => $success_details,
                'error_details' => $error_details,
                'total_count' => $success_count + $error_count
            ));

                // Redirect kembali ke halaman penarikan massal v2 untuk memberikan feedback
                redirect('tabungan/penarikan_massal_v2');
                
            } catch (Exception $e) {
                log_message('error', 'Penarikan Massal V2 Error: ' . $e->getMessage());
                $this->session->set_flashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
                redirect('tabungan/penarikan_massal_v2');
            }
        } else {
            // Debug: Log the GET request
            log_message('debug', 'Penarikan Massal V2 GET request received');
            
            // Load form
            $data['santris'] = $this->Tabungan_model->get_all_tabungan_with_santri();

            // Template data
            $data['title'] = 'Penarikan Massal Tabungan V2';
            $data['page_title'] = 'Penarikan Massal Tabungan V2';
            $data['breadcrumbs'] = array(
                array('text' => 'Data Tabungan', 'url' => base_url('tabungan')),
                array('text' => 'Penarikan', 'url' => base_url('tabungan/penarikan')),
                array('text' => 'Penarikan Massal V2', 'active' => true)
            );
            $data['content_view'] = 'tabungan/penarikan_massal_v2_content';

            load_admin_template('tabungan/penarikan_massal_v2_content', $data);
        }
    }

}
?>
