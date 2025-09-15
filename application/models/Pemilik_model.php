<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemilik_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all unique pemilik from menu_kantin table
     */
    public function get_all_pemilik() {
        $this->db->select('pemilik');
        $this->db->from('menu_kantin');
        $this->db->where('pemilik IS NOT NULL');
        $this->db->where('pemilik !=', '');
        $this->db->group_by('pemilik');
        $this->db->order_by('pemilik', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get pemilik by name
     */
    public function get_pemilik_by_name($nama) {
        $this->db->select('pemilik');
        $this->db->from('menu_kantin');
        $this->db->where('pemilik', $nama);
        $this->db->limit(1);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get menu count by pemilik
     */
    public function get_menu_count_by_pemilik($pemilik) {
        $this->db->where('pemilik', $pemilik);
        $this->db->where('status', 'tersedia');
        return $this->db->count_all_results('menu_kantin');
    }

    /**
     * Search pemilik by keyword
     */
    public function search_pemilik($keyword) {
        $this->db->select('pemilik');
        $this->db->from('menu_kantin');
        $this->db->where('pemilik IS NOT NULL');
        $this->db->where('pemilik !=', '');
        $this->db->like('pemilik', $keyword, 'both');
        $this->db->group_by('pemilik');
        $this->db->order_by('pemilik', 'ASC');
        $this->db->limit(10);
        $query = $this->db->get();
        return $query->result();
    }
}


