<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct() {
		parent::__construct();
		// Authentication sudah di-handle oleh MY_Controller
	}

	public function index()
	{
		// Helper sudah di-load oleh MY_Controller
		// Model sudah di-autoload
		
		// Redirect operator langsung ke POS
		if ($this->is_operator_putra() || $this->is_operator_putri()) {
			redirect('kantin/pos');
		}
		
		// Role-based access control
		// Semua role bisa akses dashboard, tapi dengan data berbeda
		
		// Ambil statistik lengkap
		$data = $this->Dashboard_model->getStatistik();
		
		// Data tambahan untuk dashboard
		$data['menu_stok_rendah'] = $this->Dashboard_model->getMenuStokRendah();
		$data['transaksi_terbaru'] = $this->Dashboard_model->getTransaksiTerbaru(10);
		$data['grafik_pendapatan'] = $this->Dashboard_model->getGrafikPendapatanHarian(7);
		$data['top_menu_hari_ini'] = $this->Dashboard_model->getTopMenuTerjual(5);
		$data['statistik_pembayaran'] = $this->Dashboard_model->getStatistikPembayaran();
		
		// Data pendapatan kantin putra dan putri
		$data['pendapatan_kantin_putra'] = $this->Dashboard_model->getPendapatanKantinPutra();
		$data['pendapatan_kantin_putri'] = $this->Dashboard_model->getPendapatanKantinPutri();

		// Template data
		$data['title'] = 'Dashboard';
		$data['page_title'] = 'Dashboard';
		$data['content_view'] = 'dashboard_content';

		load_admin_template('dashboard_content', $data);
	}

	/**
	 * AJAX endpoint untuk DataTables transaksi terbaru
	 */
	public function get_transaksi_terbaru_ajax() {
		// Set content type
		header('Content-Type: application/json');
		
		// Debug logging
		log_message('debug', 'Dashboard AJAX: get_transaksi_terbaru_ajax called');
		log_message('debug', 'Dashboard AJAX: User logged in: ' . ($this->session->userdata('logged_in') ? 'YES' : 'NO'));
		log_message('debug', 'Dashboard AJAX: User role: ' . $this->session->userdata('role'));
		
		// Check if user is logged in
		if (!$this->session->userdata('logged_in')) {
			log_message('error', 'Dashboard AJAX: User not logged in');
			echo json_encode(array(
				'draw' => intval($this->input->post('draw')),
				'recordsTotal' => 0,
				'recordsFiltered' => 0,
				'data' => array(),
				'error' => 'Session expired. Please login again.'
			));
			return;
		}

		// Check permission - semua role yang bisa akses dashboard bisa akses ini
		$user_role = $this->session->userdata('role');
		if (!in_array($user_role, ['admin', 'keuangan', 'operator_putra', 'operator_putri'])) {
			log_message('error', 'Dashboard AJAX: User role not allowed: ' . $user_role);
			echo json_encode(array(
				'draw' => intval($this->input->post('draw')),
				'recordsTotal' => 0,
				'recordsFiltered' => 0,
				'data' => array(),
				'error' => 'Anda tidak memiliki akses untuk fitur ini.'
			));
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
				0 => 'tk.created_at',
				1 => 's.nama',
				2 => 'mk.nama_menu',
				3 => 'tk.jumlah',
				4 => 'tk.total_harga',
				5 => 'tk.metode_pembayaran'
			);

			// Get data dari model
			$transactions = $this->Dashboard_model->get_transaksi_terbaru_datatables($length, $start, $search, $columns[$order_column], $order_dir);
			$total_records = $this->Dashboard_model->count_transaksi_terbaru();
			$filtered_records = $this->Dashboard_model->count_transaksi_terbaru($search);

			// Process data untuk DataTables
			$data = array();
			foreach ($transactions as $transaction) {
				$row = array();
				$row[] = date('H:i', strtotime($transaction->created_at));
				$row[] = $transaction->nama_santri ?? 'N/A';
				$row[] = $transaction->nama_menu ?? 'N/A';
				$row[] = $transaction->jumlah;
				$row[] = format_rupiah($transaction->total_harga);
				$row[] = '<span class="badge badge-' . ($transaction->metode_pembayaran == 'saldo_jajan' ? 'success' : 'info') . '">' . ucfirst($transaction->metode_pembayaran) . '</span>';
				$data[] = $row;
			}

			echo json_encode(array(
				'draw' => $draw,
				'recordsTotal' => $total_records,
				'recordsFiltered' => $filtered_records,
				'data' => $data
			));

		} catch (Exception $e) {
			echo json_encode(array(
				'draw' => $draw,
				'recordsTotal' => 0,
				'recordsFiltered' => 0,
				'data' => array(),
				'error' => $e->getMessage()
			));
		}
	}

	/**
	 * Test endpoint untuk debugging
	 */
	public function test_ajax() {
		header('Content-Type: application/json');
		echo json_encode(array(
			'status' => 'success',
			'message' => 'Test endpoint working',
			'timestamp' => date('Y-m-d H:i:s')
		));
	}
}
