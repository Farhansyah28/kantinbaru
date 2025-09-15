<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_management extends MY_Controller {

	public function __construct() {
		parent::__construct();
		// Authentication, model, dan library sudah di-handle oleh MY_Controller
	}

	public function index() {
		// Hanya admin yang bisa akses user management
		$this->require_role('admin');
		
		$data['users'] = $this->User_model->get_all_users();

		// Template data
		$data['title'] = 'Management User';
		$data['page_title'] = 'Management User';
		$data['breadcrumbs'] = array(
			array('text' => 'Management User', 'active' => true)
		);
		$data['content_view'] = 'user/index_content';

		load_admin_template('user/index_content', $data);
	}

	public function create() {
		// Hanya admin yang bisa akses user management
		$this->require_role('admin');
		
		$this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('role', 'Role', 'required');

		if ($this->form_validation->run() == FALSE) {
			// Template data
			$data['title'] = 'Tambah User';
			$data['page_title'] = 'Tambah User';
			$data['breadcrumbs'] = array(
				array('text' => 'Management User', 'url' => base_url('user_management')),
				array('text' => 'Tambah User', 'active' => true)
			);
			$data['content_view'] = 'user/create_content';

			load_admin_template('user/create_content', $data);
		} else {
			$data = array(
				'username' => $this->input->post('username'),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				'role' => $this->input->post('role'),
				'gender' => $this->input->post('gender'),
				'created_at' => date('Y-m-d H:i:s')
			);

			if ($this->User_model->create_user($data)) {
				$this->session->set_flashdata('success', 'User berhasil ditambahkan');
				redirect('user_management');
			} else {
				$this->session->set_flashdata('error', 'Gagal menambahkan user');
				redirect('user_management/create');
			}
		}
	}

	public function edit($id) {
		// Hanya admin yang bisa akses user management
		$this->require_role('admin');
		
		$data['user'] = $this->User_model->get_user_by_id($id);
		if (!$data['user']) {
			show_404();
		}

		$this->form_validation->set_rules('username', 'Username', 'required|callback_username_check[' . $id . ']');
		$this->form_validation->set_rules('role', 'Role', 'required');

		if ($this->form_validation->run() == FALSE) {
			// Template data
			$data['title'] = 'Edit User';
			$data['page_title'] = 'Edit User';
			$data['breadcrumbs'] = array(
				array('text' => 'Management User', 'url' => base_url('user_management')),
				array('text' => 'Edit User', 'active' => true)
			);
			$data['content_view'] = 'user/edit_content';

			load_admin_template('user/edit_content', $data);
		} else {
			$update_data = array(
				'username' => $this->input->post('username'),
				'role' => $this->input->post('role'),
				'gender' => $this->input->post('gender'),
				'updated_at' => date('Y-m-d H:i:s')
			);

			// Update password if provided
			if ($this->input->post('password')) {
				$this->form_validation->set_rules('password', 'Password', 'min_length[6]');
				if ($this->form_validation->run() == FALSE) {
					// Template data
					$data['title'] = 'Edit User';
					$data['page_title'] = 'Edit User';
					$data['breadcrumbs'] = array(
						array('text' => 'Management User', 'url' => base_url('user_management')),
						array('text' => 'Edit User', 'active' => true)
					);
					$data['content_view'] = 'user/edit_content';

					load_admin_template('user/edit_content', $data);
					return;
				}
				$update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
			}

			if ($this->User_model->update_user($id, $update_data)) {
				$this->session->set_flashdata('success', 'User berhasil diupdate');
				redirect('user_management');
			} else {
				$this->session->set_flashdata('error', 'Gagal mengupdate user');
				redirect('user_management/edit/' . $id);
			}
		}
	}

	public function delete($id) {
		// Hanya admin yang bisa akses user management
		$this->require_role('admin');
		
		if ($this->User_model->delete_user($id)) {
			$this->session->set_flashdata('success', 'User berhasil dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus user');
		}
		redirect('user_management');
	}

	public function username_check($username, $id) {
		$user = $this->User_model->get_user_by_username_and_id($username, $id);
		if ($user) {
			$this->form_validation->set_message('username_check', 'Username sudah digunakan');
			return FALSE;
		}
		return TRUE;
	}
}
