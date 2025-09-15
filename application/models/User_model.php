<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	public function get_user($username) {
		$this->db->where('username', $username);
		$query = $this->db->get('users');
		return $query->row();
	}

	public function get_user_by_id($id) {
		$this->db->where('id', $id);
		$query = $this->db->get('users');
		return $query->row();
	}

	public function get_all_users() {
		$this->db->order_by('created_at', 'DESC');
		$query = $this->db->get('users');
		return $query->result();
	}

	public function create_user($data) {
		return $this->db->insert('users', $data);
	}

	public function update_user($id, $data) {
		$this->db->where('id', $id);
		return $this->db->update('users', $data);
	}

	public function delete_user($id) {
		$this->db->where('id', $id);
		return $this->db->delete('users');
	}

	public function get_user_by_username_and_id($username, $exclude_id) {
		$this->db->where('username', $username);
		$this->db->where('id !=', $exclude_id);
		$query = $this->db->get('users');
		return $query->row();
	}

	public function update_last_login($user_id) {
		$this->db->where('id', $user_id);
		$this->db->update('users', array('terakhir_login' => date('Y-m-d H:i:s')));
	}
}