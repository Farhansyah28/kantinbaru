<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ustadz_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all ustadz
    public function get_all_ustadz() {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('ustadz');
        return $query->result();
    }

    // Get ustadz by ID
    public function get_ustadz_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('ustadz');
        return $query->row();
    }

    // Create new ustadz
    public function create_ustadz($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('ustadz', $data);
    }

    // Update ustadz
    public function update_ustadz($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('ustadz', $data);
    }

    // Delete ustadz
    public function delete_ustadz($id) {
        $this->db->where('id', $id);
        return $this->db->delete('ustadz');
    }

    // Check if nomor_telepon exists (for validation)
    public function check_nomor_telepon_exists($nomor_telepon, $exclude_id = null) {
        $this->db->where('nomor_telepon', $nomor_telepon);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('ustadz');
        return $query->num_rows() > 0;
    }

    // Get ustadz statistics
    public function get_ustadz_stats() {
        $stats = array();

        // Total ustadz
        $this->db->select('COUNT(*) as total');
        $query = $this->db->get('ustadz');
        $stats['total'] = $query->row()->total;

        return $stats;
    }
}
