<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_kantin_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->driver('cache');
    }

    public function get_all_menu($kantin_filter = null) {
        $cache_key = 'menu_all' . ($kantin_filter ? '_' . $kantin_filter : '');
        $menu = cache_get($cache_key);
        
        if (!$menu) {
            $this->db->select('menu_kantin.*, kantin.nama as nama_kantin');
            $this->db->from('menu_kantin');
            $this->db->join('kantin', 'kantin.id = menu_kantin.kantin_id', 'left');
            
            // Apply kantin filter if provided
            if ($kantin_filter) {
                $this->db->where('menu_kantin.kantin_id', $kantin_filter);
            }
            
            $this->db->order_by('menu_kantin.created_at', 'DESC');
            $query = $this->db->get();
            $menu = $query->result();
            
            if ($menu) {
                // Cache for 15 minutes (menu bisa berubah lebih sering)
                cache_set($cache_key, $menu, 900);
            }
        }
        
        return $menu;
    }

    public function get_menu_by_id($id) {
        $cache_key = cache_generate_key('menu', $id);
        $menu = cache_get($cache_key);
        
        if (!$menu) {
            $this->db->select('menu_kantin.*, kantin.nama as nama_kantin');
            $this->db->from('menu_kantin');
            $this->db->join('kantin', 'kantin.id = menu_kantin.kantin_id', 'left');
            $this->db->where('menu_kantin.id', $id);
            $query = $this->db->get();
            $menu = $query->row();
            
            if ($menu) {
                // Cache for 15 minutes
                cache_set($cache_key, $menu, 900);
            }
        }
        
        return $menu;
    }

    public function get_menu_by_kantin($kantin_id) {
        $this->db->select('menu_kantin.*, kantin.nama as nama_kantin');
        $this->db->from('menu_kantin');
        $this->db->join('kantin', 'kantin.id = menu_kantin.kantin_id', 'left');
        $this->db->where('menu_kantin.kantin_id', $kantin_id);
        $this->db->where('menu_kantin.status', 'tersedia');
        $this->db->order_by('menu_kantin.nama_menu', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function insert_menu($data) {
        return $this->db->insert('menu_kantin', $data);
    }

    public function create_menu($data) {
        return $this->db->insert('menu_kantin', $data);
    }

    public function update_menu($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('menu_kantin', $data);
    }

    public function delete_menu($id) {
        $this->db->where('id', $id);
        return $this->db->delete('menu_kantin');
    }

    public function get_menu_by_category($category) {
        $this->db->where('kategori', $category);
        $this->db->where('status', 'tersedia');
        $query = $this->db->get('menu_kantin');
        return $query->result();
    }

    public function update_stok($id, $stok) {
        $this->db->set('stok', $stok);
        $this->db->set('updated_at', date('Y-m-d H:i:s'));
        $this->db->where('id', $id);
        return $this->db->update('menu_kantin');
    }

    public function get_low_stock_menu($threshold = 10) {
        $this->db->where('stok <=', $threshold);
        $this->db->where('status', 'tersedia');
        $this->db->order_by('stok', 'ASC');
        $this->db->limit(10); // Batasi maksimal 10 entri untuk tabel
        $query = $this->db->get('menu_kantin');
        return $query->result();
    }
}
