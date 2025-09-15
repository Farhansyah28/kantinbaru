<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct() {
		parent::__construct();
		// Model dan library sudah di-autoload
	}

	public function index() {
		// Jika sudah login, redirect ke dashboard
		if ($this->session->userdata('logged_in')) {
			redirect('dashboard');
		}

		$this->load->view('auth/login');
	}

	public function login() {
		$this->form_validation->set_rules('username', 'Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('auth/login');
		} else {
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$user = $this->User_model->get_user($username);

			if ($user && password_verify($password, $user->password)) {
				$session_data = array(
					'user_id' => $user->id,
					'username' => $user->username,
					'role' => $user->role,
					'gender' => $user->gender,
					'logged_in' => TRUE
				);
				$this->session->set_userdata($session_data);

				// Update last login
				$this->User_model->update_last_login($user->id);

				// Role-based redirect dengan sidebar state
				$redirect_url = $this->get_role_redirect_url($user->role);
				
				// Set sidebar collapsed untuk operator
				if ($user->role === 'operator_putra' || $user->role === 'operator_putri') {
					$this->session->set_userdata('sidebar_collapsed', TRUE);
				} else {
					$this->session->set_userdata('sidebar_collapsed', FALSE);
				}
				
				redirect($redirect_url);
			} else {
				$this->session->set_flashdata('error', 'Username atau password salah');
				redirect('auth');
			}
		}
	}

	public function logout() {
		$this->session->sess_destroy();
		redirect('auth');
	}
	
	/**
	 * Toggle sidebar state via AJAX
	 */
	public function toggle_sidebar() {
		$collapsed = $this->input->post('collapsed');
		$this->session->set_userdata('sidebar_collapsed', $collapsed === 'true');
		
		// Return JSON response
		$this->output->set_content_type('application/json');
		echo json_encode(array('success' => true));
	}
	
	/**
	 * Get redirect URL based on user role
	 */
	private function get_role_redirect_url($role) {
		switch ($role) {
			case 'admin':
				return 'dashboard'; // Admin bisa akses semua
			case 'keuangan':
				return 'dashboard'; // Keuangan bisa akses semua kecuali user management
			case 'operator_putra':
			case 'operator_putri':
				return 'kantin/pos'; // Operator langsung ke POS system
			default:
				return 'dashboard';
		}
	}
}
