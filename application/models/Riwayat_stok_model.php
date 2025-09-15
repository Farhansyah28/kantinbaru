<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat_stok_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Calculate Average Cost Method
     * Menghitung harga rata-rata tertimbang untuk stok
     * 
     * @param int $stok_lama Jumlah stok lama
     * @param float $harga_lama Harga beli stok lama
     * @param int $stok_baru Jumlah stok baru
     * @param float $harga_baru Harga beli stok baru
     * @return float Harga rata-rata tertimbang
     */
    private function calculate_average_cost($stok_lama, $harga_lama, $stok_baru, $harga_baru) {
        // Jika stok lama 0, gunakan harga baru
        if ($stok_lama <= 0) {
            return $harga_baru;
        }
        
        // Hitung nilai total stok lama dan baru
        $nilai_lama = $stok_lama * $harga_lama;
        $nilai_baru = $stok_baru * $harga_baru;
        $total_nilai = $nilai_lama + $nilai_baru;
        $total_stok = $stok_lama + $stok_baru;
        
        // Hitung harga rata-rata tertimbang
        $harga_rata = $total_nilai / $total_stok;
        
        // Round to 2 decimal places
        return round($harga_rata, 2);
    }

    public function get_all_riwayat($limit = 100, $offset = 0) {
        $this->db->select('riwayat_stok.*, menu_kantin.nama_menu, users.username as nama_user');
        $this->db->from('riwayat_stok');
        $this->db->join('menu_kantin', 'menu_kantin.id = riwayat_stok.menu_id', 'left');
        $this->db->join('users', 'users.id = riwayat_stok.admin_id', 'left');
        $this->db->order_by('riwayat_stok.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_riwayat_count() {
        $this->db->from('riwayat_stok');
        return $this->db->count_all_results();
    }

    public function get_riwayat_by_menu($menu_id) {
        $this->db->select('riwayat_stok.*, menu_kantin.nama_menu, users.username as admin_name');
        $this->db->from('riwayat_stok');
        $this->db->join('menu_kantin', 'menu_kantin.id = riwayat_stok.menu_id', 'left');
        $this->db->join('users', 'users.id = riwayat_stok.admin_id', 'left');
        $this->db->where('riwayat_stok.menu_id', $menu_id);
        $this->db->order_by('riwayat_stok.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_riwayat_by_menu_for_ajax($menu_id) {
        $this->db->select('riwayat_stok.*, users.username as user_name');
        $this->db->from('riwayat_stok');
        $this->db->join('users', 'users.id = riwayat_stok.admin_id', 'left');
        $this->db->where('riwayat_stok.menu_id', $menu_id);
        $this->db->order_by('riwayat_stok.created_at', 'DESC');
        $this->db->limit(50); // Limit untuk performa
        $query = $this->db->get();
        return $query->result();
    }

    public function update_stok($menu_id, $jenis, $jumlah, $harga_beli = 0, $keterangan = '') {
        $this->db->trans_start();

        try {
            // Get current stock
            $menu = $this->db->get_where('menu_kantin', array('id' => $menu_id))->row();
            if (!$menu) {
                throw new Exception('Menu tidak ditemukan');
            }

            $stok_sebelum = $menu->stok;
            $harga_beli_sebelum = $menu->harga_beli;
            $stok_sesudah = $stok_sebelum;
            $harga_beli_baru = $harga_beli_sebelum;

            if ($jenis == 'masuk') {
                $stok_sesudah = $stok_sebelum + $jumlah;
                // Implementasi Average Cost Method
                if ($harga_beli > 0) {
                    $harga_beli_baru = $this->calculate_average_cost($stok_sebelum, $harga_beli_sebelum, $jumlah, $harga_beli);
                }
            } elseif ($jenis == 'keluar') {
                if ($stok_sebelum < $jumlah) {
                    throw new Exception('Stok tidak mencukupi');
                }
                $stok_sesudah = $stok_sebelum - $jumlah;
                // Harga beli tidak berubah untuk barang keluar
                $harga_beli_baru = $harga_beli_sebelum;
            } elseif ($jenis == 'adjustment') {
                $stok_sesudah = $jumlah;
                // Harga beli tidak berubah untuk adjustment
                $harga_beli_baru = $harga_beli_sebelum;
            }

            // Update stock and harga_beli dengan Average Cost
            $this->db->set('stok', $stok_sesudah);
            $this->db->set('harga_beli', $harga_beli_baru);
            $this->db->set('updated_at', date('Y-m-d H:i:s'));
            $this->db->where('id', $menu_id);
            $this->db->update('menu_kantin');

            // Insert riwayat
            $total_harga = $harga_beli * $jumlah;
            $this->db->insert('riwayat_stok', array(
                'menu_id' => $menu_id,
                'jenis' => $jenis,
                'jumlah' => $jumlah,
                'stok_sebelum' => $stok_sebelum,
                'stok_sesudah' => $stok_sesudah,
                'harga_beli' => $harga_beli,
                'total_harga' => $total_harga,
                'keterangan' => $keterangan,
                'admin_id' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ));

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal mengupdate stok');
            }

            return array(
                'status' => 'success',
                'message' => 'Stok berhasil diupdate',
                'stok_baru' => $stok_sesudah,
                'harga_beli_baru' => $harga_beli_baru,
                'harga_beli_sebelum' => $harga_beli_sebelum,
                'is_average_cost' => ($jenis == 'masuk' && $harga_beli > 0)
            );

        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array(
                'status' => 'error',
                'message' => $e->getMessage()
            );
        }
    }

    public function get_stok_summary() {
        $this->db->select('
            SUM(CASE WHEN jenis = "masuk" THEN jumlah ELSE 0 END) as total_masuk,
            SUM(CASE WHEN jenis = "keluar" THEN jumlah ELSE 0 END) as total_keluar,
            SUM(CASE WHEN jenis = "adjustment" THEN jumlah ELSE 0 END) as total_adjustment
        ');
        $query = $this->db->get('riwayat_stok');
        return $query->row();
    }

    public function get_riwayat_by_date_range($start_date, $end_date) {
        $this->db->select('riwayat_stok.*, menu_kantin.nama_menu, users.username as nama_user');
        $this->db->from('riwayat_stok');
        $this->db->join('menu_kantin', 'menu_kantin.id = riwayat_stok.menu_id', 'left');
        $this->db->join('users', 'users.id = riwayat_stok.admin_id', 'left');
        $this->db->where('DATE(riwayat_stok.created_at) >=', $start_date);
        $this->db->where('DATE(riwayat_stok.created_at) <=', $end_date);
        $this->db->order_by('riwayat_stok.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_filtered_riwayat($filters = array(), $limit = 1000, $offset = 0) {
        $this->db->select('riwayat_stok.*, menu_kantin.nama_menu, users.username as nama_user');
        $this->db->from('riwayat_stok');
        $this->db->join('menu_kantin', 'menu_kantin.id = riwayat_stok.menu_id', 'left');
        $this->db->join('users', 'users.id = riwayat_stok.admin_id', 'left');

        if (!empty($filters['menu_id'])) {
            $this->db->where('riwayat_stok.menu_id', $filters['menu_id']);
        }

        if (!empty($filters['jenis'])) {
            $this->db->where('riwayat_stok.jenis', $filters['jenis']);
        }

        if (!empty($filters['tanggal_mulai'])) {
            $this->db->where('DATE(riwayat_stok.created_at) >=', $filters['tanggal_mulai']);
        }

        if (!empty($filters['tanggal_akhir'])) {
            $this->db->where('DATE(riwayat_stok.created_at) <=', $filters['tanggal_akhir']);
        }

        $this->db->order_by('riwayat_stok.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }
}
