<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Authentication, model, library, dan helper sudah di-handle oleh MY_Controller
        // AJAX authentication juga sudah di-handle oleh MY_Controller
    }

    // Laporan Harian
    public function harian() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('laporan_comprehensive');

        $tanggal = $this->input->get('tanggal');
        $kantin_id = $this->input->get('kantin_id');

        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }

        // Get data laporan
        $data['transaksis'] = $this->Laporan_model->get_laporan_harian_kantin($tanggal, $kantin_id);
        $data['summary'] = $this->Laporan_model->get_summary_laporan_harian_kantin($tanggal, $kantin_id);
        $data['top_menu'] = $this->Laporan_model->get_top_menu_terjual($tanggal, $tanggal, $kantin_id);
        $data['grafik_data'] = $this->Laporan_model->get_grafik_transaksi_per_jam($tanggal, $tanggal, $kantin_id);
        $data['kantins'] = $this->Laporan_model->get_daftar_kantin();
        
        // Data baru untuk laporan harian yang relevan
        $data['laba_harian'] = $this->Laporan_model->get_laba_harian_per_kantin($tanggal, $kantin_id)->total_laba ?? 0;
        $data['pembeli_aktif'] = count($this->Laporan_model->get_pembeli_aktif_harian($tanggal, $kantin_id));
        $data['pembeli_aktif_list'] = $this->Laporan_model->get_pembeli_aktif_harian($tanggal, $kantin_id);
        $data['kantin_putra'] = $this->Laporan_model->get_summary_kantin_harian($tanggal, 5);
        $data['kantin_putri'] = $this->Laporan_model->get_summary_kantin_harian($tanggal, 6);

        // Data untuk view
        $data['tanggal'] = $tanggal;
        $data['kantin_id'] = $kantin_id;
        $data['periode'] = 'Harian';

        // Template data
        $data['title'] = 'Laporan Harian Kantin';
        $data['page_title'] = 'Laporan Transaksi Harian - ' . date('d/m/Y', strtotime($tanggal));
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Laporan Harian', 'active' => true)
        );
        $data['content_view'] = 'laporan/harian_content';

        load_admin_template('laporan/harian_content', $data);
    }

    // Laporan Mingguan
    public function mingguan() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('laporan_comprehensive');

        $minggu = $this->input->get('minggu');
        $kantin_id = $this->input->get('kantin_id');

        if (!$minggu) {
            $minggu = date('Y-W');
        }

        // Parse minggu dengan logic yang robust
        if (preg_match('/^(\d{4})-W(\d{1,2})$/', $minggu, $matches)) {
            // Format HTML5: 2025-W37
            $tahun = $matches[1];
            $nomor_minggu = $matches[2];
        } elseif (preg_match('/^(\d{4})-(\d{1,2})$/', $minggu, $matches)) {
            // Format: 2025-37
            $tahun = $matches[1];
            $nomor_minggu = $matches[2];
        } else {
            // Fallback ke default jika format tidak dikenali
            $minggu = date('Y-W');
            list($tahun, $nomor_minggu) = explode('-', $minggu);
            if (strpos($nomor_minggu, 'W') === 0) {
                $nomor_minggu = substr($nomor_minggu, 1);
            }
        }
        
        $tanggal_awal = date('Y-m-d', strtotime($tahun . 'W' . str_pad($nomor_minggu, 2, '0', STR_PAD_LEFT)));
        $tanggal_akhir = date('Y-m-d', strtotime($tanggal_awal . ' +6 days'));
        
        // Validasi tanggal untuk memastikan parsing berhasil
        if ($tanggal_awal == '1970-01-01') {
            // Jika parsing gagal, gunakan minggu saat ini
            $minggu = date('Y-W');
            list($tahun, $nomor_minggu) = explode('-', $minggu);
            if (strpos($nomor_minggu, 'W') === 0) {
                $nomor_minggu = substr($nomor_minggu, 1);
            }
            $tanggal_awal = date('Y-m-d', strtotime($tahun . 'W' . str_pad($nomor_minggu, 2, '0', STR_PAD_LEFT)));
            $tanggal_akhir = date('Y-m-d', strtotime($tanggal_awal . ' +6 days'));
        }

        // Get data laporan kantin
        $data['summary'] = $this->Laporan_model->get_summary_mingguan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['top_menu'] = $this->Laporan_model->get_top_menu_terjual($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['grafik_data'] = $this->Laporan_model->get_grafik_transaksi_per_jam($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['transaksis'] = $this->Laporan_model->get_laporan_mingguan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['kantins'] = $this->Laporan_model->get_daftar_kantin();
        
        // Get data laporan keuangan
        $data['laba_keuangan'] = $this->Laporan_model->get_total_laba_mingguan($tanggal_awal, $tanggal_akhir, $kantin_id);
        
        // Get data laporan keuangan per kantin (Putra & Putri)
        $data['laba_keuangan_putra'] = $this->Laporan_model->get_total_laba_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, 5); // Kantin Putra
        $data['laba_keuangan_putri'] = $this->Laporan_model->get_total_laba_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, 6); // Kantin Putri

        // Data untuk view
        $data['minggu'] = $minggu;
        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $data['kantin_id'] = $kantin_id;
        $data['periode'] = 'Mingguan';

        // Template data
        $data['title'] = 'Laporan Mingguan Kantin';
        $data['page_title'] = 'Laporan Transaksi Mingguan - ' . date('d/m/Y', strtotime($tanggal_awal)) . ' s/d ' . date('d/m/Y', strtotime($tanggal_akhir));
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Laporan Mingguan', 'active' => true)
        );
        $data['content_view'] = 'laporan/mingguan_content';

        load_admin_template('laporan/mingguan_content', $data);
    }

    // Laporan Bulanan
    public function bulanan() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('laporan_comprehensive');

        $bulan = $this->input->get('bulan');
        $kantin_id = $this->input->get('kantin_id');

        if (!$bulan) {
            $bulan = date('Y-m');
        }

        list($tahun, $nomor_bulan) = explode('-', $bulan);
        $tanggal_awal = date('Y-m-01', strtotime($tahun . '-' . $nomor_bulan . '-01'));
        $tanggal_akhir = date('Y-m-t', strtotime($tahun . '-' . $nomor_bulan . '-01'));

        // Get data laporan kantin
        $data['transaksis'] = $this->Laporan_model->get_laporan_bulanan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['summary'] = $this->Laporan_model->get_summary_bulanan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['top_menu'] = $this->Laporan_model->get_top_menu_terjual($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['grafik_data'] = $this->Laporan_model->get_grafik_transaksi_per_jam($tanggal_awal, $tanggal_akhir, $kantin_id);
        $data['kantins'] = $this->Laporan_model->get_daftar_kantin();

        // Data untuk view
        $data['bulan'] = $bulan;
        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $data['kantin_id'] = $kantin_id;
        $data['periode'] = 'Bulanan';

        // Template data
        $data['title'] = 'Laporan Bulanan Kantin';
        $data['page_title'] = 'Laporan Transaksi Bulanan - ' . date('M Y', strtotime($tanggal_awal));
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Laporan Bulanan', 'active' => true)
        );
        $data['content_view'] = 'laporan/bulanan_content';

        load_admin_template('laporan/bulanan_content', $data);
    }

    // Export PDF Laporan Mingguan
    public function export_pdf_mingguan() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('laporan_comprehensive');

        $minggu = $this->input->get('minggu');
        $kantin_id = $this->input->get('kantin_id');

        if (!$minggu) {
            $minggu = date('Y-W');
        }

        // Parse minggu dengan logic yang robust
        if (preg_match('/^(\d{4})-W(\d{1,2})$/', $minggu, $matches)) {
            // Format HTML5: 2025-W37
            $tahun = $matches[1];
            $nomor_minggu = $matches[2];
        } elseif (preg_match('/^(\d{4})-(\d{1,2})$/', $minggu, $matches)) {
            // Format: 2025-37
            $tahun = $matches[1];
            $nomor_minggu = $matches[2];
        } else {
            // Fallback ke default jika format tidak dikenali
            $minggu = date('Y-W');
            list($tahun, $nomor_minggu) = explode('-', $minggu);
            if (strpos($nomor_minggu, 'W') === 0) {
                $nomor_minggu = substr($nomor_minggu, 1);
            }
        }
        
        $tanggal_awal = date('Y-m-d', strtotime($tahun . 'W' . str_pad($nomor_minggu, 2, '0', STR_PAD_LEFT)));
        $tanggal_akhir = date('Y-m-d', strtotime($tanggal_awal . ' +6 days'));
        
        // Validasi tanggal untuk memastikan parsing berhasil
        if ($tanggal_awal == '1970-01-01') {
            // Jika parsing gagal, gunakan minggu saat ini
            $minggu = date('Y-W');
            list($tahun, $nomor_minggu) = explode('-', $minggu);
            if (strpos($nomor_minggu, 'W') === 0) {
                $nomor_minggu = substr($nomor_minggu, 1);
            }
            $tanggal_awal = date('Y-m-d', strtotime($tahun . 'W' . str_pad($nomor_minggu, 2, '0', STR_PAD_LEFT)));
            $tanggal_akhir = date('Y-m-d', strtotime($tanggal_awal . ' +6 days'));
        }

        // Get data laporan keuangan per kantin
        if ($kantin_id == 5) {
            // Kantin Putra
            $laba_keuangan = $this->Laporan_model->get_total_laba_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, 5);
            $kantin_name = 'KANTIN PUTRA';
        } elseif ($kantin_id == 6) {
            // Kantin Putri
            $laba_keuangan = $this->Laporan_model->get_total_laba_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, 6);
            $kantin_name = 'KANTIN PUTRI';
        } elseif (empty($kantin_id) || $kantin_id == '') {
            // Semua Kantin (Gabungan)
            $laba_keuangan = $this->Laporan_model->get_total_laba_mingguan($tanggal_awal, $tanggal_akhir);
            $kantin_name = 'SEMUA KANTIN';
        } else {
            // Default ke Kantin Putra jika tidak dipilih
            $laba_keuangan = $this->Laporan_model->get_total_laba_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, 5);
            $kantin_name = 'KANTIN PUTRA';
        }

        // Data signature berdasarkan user yang login
        $user_name = $this->session->userdata('username') ?: 'admin';
        $user_role = $this->session->userdata('role') ?: 'admin';
        
        $signature_data = array(
            'kantin_name' => $user_name,
            'keuangan_name' => 'Ust M. Syaifullah. S.E',
            'sdi_name' => 'Ummi Sri Utami S.Pt., M.M.'
        );

        // Data untuk template PDF
        $data = array(
            'kantin_name' => $kantin_name,
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'laba_keuangan' => $laba_keuangan,
            'signature_data' => $signature_data
        );

        // Load TCPDF library
        require_once(FCPATH . 'vendor/tecnickcom/tcpdf/tcpdf.php');

        // Create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Set document information
        $pdf->SetCreator('Kantin POS System');
        $pdf->SetAuthor('Daar El Manshur');
        $pdf->SetTitle('Laporan Mingguan ' . $kantin_name);
        $pdf->SetSubject('Laporan Keuangan Mingguan');

        // Set default header data
        $pdf->SetHeaderData('', 0, 'Laporan Mingguan ' . $kantin_name, 'Daar El Manshur');

        // Set header and footer fonts
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // Set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // Set margins
        $pdf->SetMargins(15, 20, 15);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);

        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 25);

        // Set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Add a page
        $pdf->AddPage();

        // Load template view
        $html = $this->load->view('laporan/pdf_mingguan', $data, TRUE);

        // Print text using writeHTMLCell()
        $pdf->writeHTML($html, true, false, true, false, '');

        // Generate filename
        $filename = 'Laporan_Keuangan_Mingguan_' . $kantin_name . '_' . date('Y_W', strtotime($tanggal_awal)) . '.pdf';

        // Close and output PDF document
        $pdf->Output($filename, 'D'); // 'D' untuk download
    }

    // Export PDF Laporan Bulanan
    public function export_pdf_bulanan() {
        // Authentication sudah di-handle oleh MY_Controller
        $this->require_permission('laporan_comprehensive');

        $bulan = $this->input->get('bulan');
        $kantin_id = $this->input->get('kantin_id');

        if (!$bulan) {
            $bulan = date('Y-m');
        }

        list($tahun, $nomor_bulan) = explode('-', $bulan);
        $tanggal_awal = date('Y-m-01', strtotime($tahun . '-' . $nomor_bulan . '-01'));
        $tanggal_akhir = date('Y-m-t', strtotime($tahun . '-' . $nomor_bulan . '-01'));

        // Get data laporan keuangan untuk semua kantin
        $laba_keuangan = $this->Laporan_model->get_total_laba_bulanan($tanggal_awal, $tanggal_akhir);
        $kantin_name = 'SEMUA KANTIN';

        // Data signature berdasarkan user yang login
        $user_name = $this->session->userdata('username') ?: 'admin';
        $user_role = $this->session->userdata('role') ?: 'admin';
        
        $signature_data = array(
            'kantin_name' => $user_name,
            'keuangan_name' => 'Ust M. Syaifullah. S.E',
            'sdi_name' => 'Ummi Sri Utami S.Pt., M.M.'
        );

        // Data untuk template PDF
        $data = array(
            'kantin_name' => $kantin_name,
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'laba_keuangan' => $laba_keuangan,
            'signature_data' => $signature_data
        );

        // Load TCPDF library
        require_once(FCPATH . 'vendor/tecnickcom/tcpdf/tcpdf.php');

        // Create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Set document information
        $pdf->SetCreator('Kantin POS System');
        $pdf->SetAuthor('Daar El Manshur');
        $pdf->SetTitle('Laporan Bulanan ' . $kantin_name);
        $pdf->SetSubject('Laporan Keuangan Bulanan');

        // Set default header data
        $pdf->SetHeaderData('', 0, 'Laporan Bulanan ' . $kantin_name, 'Daar El Manshur');

        // Set header and footer fonts
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // Set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // Set margins
        $pdf->SetMargins(15, 20, 15);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);

        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 25);

        // Set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Add a page
        $pdf->AddPage();

        // Load template view
        $html = $this->load->view('laporan/pdf_bulanan', $data, TRUE);

        // Print text using writeHTMLCell()
        $pdf->writeHTML($html, true, false, true, false, '');

        // Generate filename
        $filename = 'Laporan_Keuangan_Bulanan_' . $kantin_name . '_' . date('Y_m', strtotime($tanggal_awal)) . '.pdf';

        // Close and output PDF document
        $pdf->Output($filename, 'D'); // 'D' untuk download
    }
}
