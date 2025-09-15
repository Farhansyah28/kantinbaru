<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tabungan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->driver('cache');
    }

    // Get all tabungan with santri data
    public function get_all_tabungan($gender_filter = null) {
    $this->db->select('tabungan.*, santri.nama as nama_santri, santri.nomor_induk, santri.angkatan, santri.jenis_kelamin');
    $this->db->from('tabungan');
    $this->db->join('santri', 'santri.id = tabungan.santri_id', 'left');
    
    // Apply gender filter if provided
    if ($gender_filter) {
        $this->db->where('santri.jenis_kelamin', $gender_filter);
    }
    
    $this->db->order_by('santri.nama', 'ASC');
    $query = $this->db->get();
    return $query->result();
    }

    // Get tabungan by ID
    public function get_tabungan_by_id($id) {
        $this->db->select('tabungan.*, santri.nama as nama_santri, santri.nomor_induk, santri.angkatan');
        $this->db->from('tabungan');
        $this->db->join('santri', 'santri.id = tabungan.santri_id', 'left');
        $this->db->where('tabungan.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // Get tabungan by santri ID with caching
    public function get_tabungan_by_santri_id($santri_id) {
        $cache_key = cache_generate_key('tabungan', $santri_id);
        $tabungan = cache_get($cache_key);
        
        if (!$tabungan) {
            $this->db->where('santri_id', $santri_id);
            $query = $this->db->get('tabungan');
            $tabungan = $query->row();
            
            if ($tabungan) {
                // Cache for 5 minutes (data tabungan sering berubah)
                cache_set($cache_key, $tabungan, 300);
            }
        }
        
        return $tabungan;
    }

    // Create new tabungan
    public function create_tabungan($data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('tabungan', $data);
    }

    // Update tabungan
    public function update_tabungan($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        $result = $this->db->update('tabungan', $data);
        
        // Invalidate cache after successful update
        if ($result) {
            // Get santri_id to invalidate cache
            $tabungan = $this->db->get_where('tabungan', ['id' => $id])->row();
            if ($tabungan) {
                $cache_key = cache_generate_key('tabungan', $tabungan->santri_id);
                cache_delete($cache_key);
            }
        }
        
        return $result;
    }

    // Delete tabungan
    public function delete_tabungan($id) {
        return $this->db->delete('tabungan', array('id' => $id));
    }

    // Get all santri with their tabungan data
    public function get_santri_with_tabungan($gender_filter = null) {
        $this->db->select('santri.*, tabungan.saldo_tabungan, tabungan.saldo_jajan');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');
        
        // Apply gender filter if provided
        if ($gender_filter) {
            $this->db->where('santri.jenis_kelamin', $gender_filter);
        }
        
        $this->db->order_by('santri.nama', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get all tabungan with santri data (alias for get_santri_with_tabungan)
    public function get_all_tabungan_with_santri() {
        return $this->get_santri_with_tabungan();
    }

    // Get santri by ID
    public function get_santri_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('santri');
        return $query->row();
    }

    // Get all santri
    public function get_all_santri() {
        $this->db->order_by('nama', 'ASC');
        $query = $this->db->get('santri');
        return $query->result();
    }

    // Create transaksi
    public function create_transaksi($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('transaksi', $data);
    }

    // Get transaksi by ID
    public function get_transaksi_by_id($id) {
        $this->db->select('transaksi.*, santri.nama as nama_santri, santri.nomor_induk, santri.angkatan, users.username as nama_admin');
        $this->db->from('transaksi');
        $this->db->join('santri', 'santri.id = transaksi.santri_id', 'left');
        $this->db->join('users', 'users.id = transaksi.admin_id', 'left');
        $this->db->where('transaksi.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // Update transaksi
    public function update_transaksi($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('transaksi', $data);
    }

    // Delete transaksi
    public function delete_transaksi($id) {
        return $this->db->delete('transaksi', array('id' => $id));
    }

    // Get riwayat transaksi dengan pagination
    public function get_riwayat_transaksi($filters = [], $limit = null, $offset = 0) {
        $query = "
            SELECT * FROM (
                SELECT
                    t.id,
                    t.santri_id,
                    NULL as santri_tujuan_id,
                    t.jenis,
                    t.kategori,
                    NULL as kategori_tujuan,
                    t.jumlah,
                    t.keterangan,
                    t.created_at,
                    s.nama as nama_santri,
                    s.nomor_induk,
                    s.angkatan,
                    NULL as nama_santri_tujuan,
                    NULL as nomor_induk_tujuan,
                    u.username as nama_admin
                FROM transaksi t
                LEFT JOIN santri s ON s.id = t.santri_id
                LEFT JOIN users u ON u.id = t.admin_id

                UNION ALL

                SELECT
                    tk.id,
                    tk.santri_id,
                    NULL as santri_tujuan_id,
                    'kantin' as jenis,
                    NULL as kategori,
                    NULL as kategori_tujuan,
                    tk.total_harga as jumlah,
                    NULL as keterangan,
                    tk.created_at,
                    s.nama as nama_santri,
                    s.nomor_induk,
                    s.angkatan,
                    NULL as nama_santri_tujuan,
                    NULL as nomor_induk_tujuan,
                    NULL as nama_admin
                FROM transaksi_kantin tk
                LEFT JOIN santri s ON s.id = tk.santri_id

                UNION ALL

                SELECT
                    tu.id,
                    NULL as santri_id,
                    NULL as santri_tujuan_id,
                    'ustadz' as jenis,
                    NULL as kategori,
                    NULL as kategori_tujuan,
                    tu.total_harga as jumlah,
                    NULL as keterangan,
                    tu.created_at,
                    NULL as nama_santri,
                    NULL as nomor_induk,
                    NULL as angkatan,
                    NULL as nama_santri_tujuan,
                    NULL as nomor_induk_tujuan,
                    NULL as nama_admin
                FROM transaksi_ustadz tu
            ) as combined
            WHERE 1=1";

        $params = array();

        // Build WHERE conditions
        if (!empty($filters['santri_id'])) {
            $query .= " AND santri_id = ?";
            $params[] = $filters['santri_id'];
        }

        if (!empty($filters['jenis'])) {
            $query .= " AND jenis = ?";
            $params[] = $filters['jenis'];
        }

        if (!empty($filters['kategori'])) {
            $query .= " AND kategori = ?";
            $params[] = $filters['kategori'];
        }

        if (!empty($filters['tanggal_awal'])) {
            $query .= " AND DATE(created_at) >= ?";
            $params[] = $filters['tanggal_awal'];
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query .= " AND DATE(created_at) <= ?";
            $params[] = $filters['tanggal_akhir'];
        }

        $query .= " ORDER BY created_at DESC";

        if ($limit) {
            $query .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }

        $result = $this->db->query($query, $params);
        return $result->result();
    }

    // Count riwayat transaksi untuk pagination
    public function count_riwayat_transaksi($filters = []) {
        $query = "
            SELECT COUNT(*) as total FROM (
                SELECT t.id
                FROM transaksi t
                LEFT JOIN santri s ON s.id = t.santri_id
                LEFT JOIN users u ON u.id = t.admin_id
                WHERE 1=1

                UNION ALL

                SELECT tk.id
                FROM transaksi_kantin tk
                LEFT JOIN santri s ON s.id = tk.santri_id
                WHERE 1=1

                UNION ALL

                SELECT tu.id
                FROM transaksi_ustadz tu
                WHERE 1=1
            ) as combined
            WHERE 1=1";

        $params = array();

        // Build WHERE conditions
        if (!empty($filters['santri_id'])) {
            $query .= " AND santri_id = ?";
            $params[] = $filters['santri_id'];
        }

        if (!empty($filters['jenis'])) {
            $query .= " AND jenis = ?";
            $params[] = $filters['jenis'];
        }

        if (!empty($filters['kategori'])) {
            $query .= " AND kategori = ?";
            $params[] = $filters['kategori'];
        }

        if (!empty($filters['tanggal_awal'])) {
            $query .= " AND DATE(created_at) >= ?";
            $params[] = $filters['tanggal_awal'];
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query .= " AND DATE(created_at) <= ?";
            $params[] = $filters['tanggal_akhir'];
        }

        $result = $this->db->query($query, $params);
        return $result->row()->total;
    }

    // Method untuk mengoptimasi query dengan prepared statements - DIPERBAIKI
    public function get_riwayat_transaksi_optimized($filters = [], $limit = null, $offset = 0) {
        // Gunakan prepared statements untuk performa lebih baik
        $sql = "SELECT
            t.id,
            t.santri_id,
            NULL as santri_tujuan_id,
            t.jenis,
            t.kategori,
            NULL as kategori_tujuan,
            t.jumlah,
            t.keterangan,
            t.created_at,
            s.nama as nama_santri,
            s.nomor_induk,
            s.angkatan,
            NULL as nama_santri_tujuan,
            NULL as nomor_induk_tujuan,
            u.username as nama_admin
        FROM transaksi t
        LEFT JOIN santri s ON s.id = t.santri_id
        LEFT JOIN users u ON u.id = t.admin_id
        WHERE 1=1";

        $params = array();

        // Build WHERE conditions
        if (!empty($filters['santri_id'])) {
            $sql .= " AND t.santri_id = ?";
            $params[] = $filters['santri_id'];
        }

        if (!empty($filters['jenis'])) {
            $sql .= " AND t.jenis = ?";
            $params[] = $filters['jenis'];
        }

        if (!empty($filters['kategori'])) {
            $sql .= " AND t.kategori = ?";
            $params[] = $filters['kategori'];
        }

        if (!empty($filters['tanggal_awal'])) {
            $sql .= " AND DATE(t.created_at) >= ?";
            $params[] = $filters['tanggal_awal'];
        }

        if (!empty($filters['tanggal_akhir'])) {
            $sql .= " AND DATE(t.created_at) <= ?";
            $params[] = $filters['tanggal_akhir'];
        }

        $sql .= " ORDER BY t.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Method untuk count dengan prepared statements - DIPERBAIKI
    public function count_riwayat_transaksi_optimized($filters = [], $gender_filter = null) {
        $sql = "SELECT COUNT(*) as total
        FROM transaksi t
        LEFT JOIN santri s ON s.id = t.santri_id
        LEFT JOIN users u ON u.id = t.admin_id
        WHERE 1=1";

        $params = array();

        // Build WHERE conditions
        if (!empty($filters['santri_id'])) {
            $sql .= " AND t.santri_id = ?";
            $params[] = $filters['santri_id'];
        }

        if (!empty($filters['jenis'])) {
            $sql .= " AND t.jenis = ?";
            $params[] = $filters['jenis'];
        }

        if (!empty($filters['kategori'])) {
            $sql .= " AND t.kategori = ?";
            $params[] = $filters['kategori'];
        }

        if (!empty($filters['tanggal_awal'])) {
            $sql .= " AND DATE(t.created_at) >= ?";
            $params[] = $filters['tanggal_awal'];
        }

        if (!empty($filters['tanggal_akhir'])) {
            $sql .= " AND DATE(t.created_at) <= ?";
            $params[] = $filters['tanggal_akhir'];
        }

        // Apply gender filter if provided
        if ($gender_filter) {
            $sql .= " AND s.jenis_kelamin = ?";
            $params[] = $gender_filter;
        }

        $query = $this->db->query($sql, $params);
        $result = $query->row();
        return $result->total;
    }

    // Method untuk transfer antar santri - DIPERBAIKI untuk 2 kategori berbeda
    public function transfer_antar_santri($santri_asal, $santri_tujuan, $kategori_asal, $kategori_tujuan, $jumlah) {
        $this->db->trans_start();

        try {
            // Cek saldo santri asal
            $tabungan_asal = $this->get_tabungan_by_santri_id($santri_asal);
            if (!$tabungan_asal) {
                throw new Exception('Santri asal tidak ditemukan');
            }

            // Cek saldo asal sesuai kategori
            $saldo_asal = ($kategori_asal == 'tabungan') ? $tabungan_asal->saldo_tabungan : $tabungan_asal->saldo_jajan;
            if ($saldo_asal < $jumlah) {
                throw new Exception('Saldo ' . $kategori_asal . ' tidak mencukupi');
            }

            // Cek santri tujuan
            $tabungan_tujuan = $this->get_tabungan_by_santri_id($santri_tujuan);
            if (!$tabungan_tujuan) {
                throw new Exception('Santri tujuan tidak ditemukan');
            }

            // Hitung saldo baru untuk santri asal
            $saldo_tabungan_asal = $tabungan_asal->saldo_tabungan;
            $saldo_jajan_asal = $tabungan_asal->saldo_jajan;
            
            if ($kategori_asal == 'tabungan') {
                $saldo_tabungan_asal -= $jumlah;
            } else {
                $saldo_jajan_asal -= $jumlah;
            }

            // Hitung saldo baru untuk santri tujuan
            $saldo_tabungan_tujuan = $tabungan_tujuan->saldo_tabungan;
            $saldo_jajan_tujuan = $tabungan_tujuan->saldo_jajan;
            
            if ($kategori_tujuan == 'tabungan') {
                $saldo_tabungan_tujuan += $jumlah;
            } else {
                $saldo_jajan_tujuan += $jumlah;
            }

            // Update saldo santri asal
            $update_asal = array(
                'saldo_tabungan' => $saldo_tabungan_asal,
                'saldo_jajan' => $saldo_jajan_asal,
                'updated_at' => date('Y-m-d H:i:s')
            );
            $this->db->where('santri_id', $santri_asal);
            $this->db->update('tabungan', $update_asal);

            // Update saldo santri tujuan
            $update_tujuan = array(
                'saldo_tabungan' => $saldo_tabungan_tujuan,
                'saldo_jajan' => $saldo_jajan_tujuan,
                'updated_at' => date('Y-m-d H:i:s')
            );
            $this->db->where('santri_id', $santri_tujuan);
            $this->db->update('tabungan', $update_tujuan);

            // Log transaksi transfer asal
            $log_data_asal = array(
                'santri_id' => $santri_asal,
                'jenis' => 'transfer_antar_santri',
                'kategori' => $kategori_asal,
                'jumlah' => $jumlah,
                'keterangan' => "Transfer keluar ke santri lain (dari {$kategori_asal} ke {$kategori_tujuan})",
                'admin_id' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );

            // Log transaksi transfer tujuan
            $log_data_tujuan = array(
                'santri_id' => $santri_tujuan,
                'jenis' => 'transfer_antar_santri',
                'kategori' => $kategori_tujuan,
                'jumlah' => $jumlah,
                'keterangan' => "Transfer masuk dari santri lain (dari {$kategori_asal} ke {$kategori_tujuan})",
                'admin_id' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $this->db->insert('transaksi', $log_data_asal);
            $this->db->insert('transaksi', $log_data_tujuan);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal melakukan transfer');
            }

            return true;

        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }

    // Method untuk mendapatkan statistik tabungan
    public function get_statistik_tabungan() {
        $this->db->select('
            COUNT(*) as total_santri,
            SUM(saldo_tabungan) as total_saldo_tabungan,
            SUM(saldo_jajan) as total_saldo_jajan,
            AVG(saldo_tabungan) as rata_saldo_tabungan,
            AVG(saldo_jajan) as rata_saldo_jajan,
            MAX(saldo_tabungan) as saldo_tabungan_tertinggi,
            MAX(saldo_jajan) as saldo_jajan_tertinggi,
            MIN(saldo_tabungan) as saldo_tabungan_terendah,
            MIN(saldo_jajan) as saldo_jajan_terendah
        ');
        $this->db->from('tabungan');
        $query = $this->db->get();
        return $query->row();
    }

    // Method untuk mendapatkan riwayat transaksi berdasarkan santri
    public function get_riwayat_by_santri($santri_id, $limit = null, $offset = 0) {
        $this->db->select('transaksi.*, santri.nama as nama_santri, santri.nomor_induk, santri.angkatan, users.username as nama_admin');
        $this->db->from('transaksi');
        $this->db->join('santri', 'santri.id = transaksi.santri_id', 'left');
        $this->db->join('users', 'users.id = transaksi.admin_id', 'left');
        $this->db->where('transaksi.santri_id', $santri_id);
        $this->db->order_by('transaksi.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result();
    }

    // Method untuk mendapatkan riwayat transaksi dengan informasi transfer antar santri
    public function get_riwayat_transaksi_with_transfer_info($filters = [], $limit = null, $offset = 0, $gender_filter = null) {
        $sql = "SELECT
            t.id,
            t.santri_id,
            t.jenis,
            t.kategori,
            NULL as kategori_tujuan,
            t.jumlah,
            t.keterangan,
            t.created_at,
            s.nama as nama_santri,
            s.nomor_induk,
            s.angkatan,
            u.username as nama_admin,
            -- Untuk transfer keluar: cari nama santri tujuan berdasarkan waktu dan jumlah yang sama
            CASE 
                WHEN t.keterangan LIKE 'Transfer keluar%' THEN
                    (SELECT s2.nama FROM santri s2 
                     JOIN transaksi t2 ON s2.id = t2.santri_id 
                     WHERE t2.keterangan LIKE 'Transfer masuk%' 
                     AND t2.created_at = t.created_at 
                     AND t2.jumlah = t.jumlah
                     AND t2.id != t.id
                     LIMIT 1)
                ELSE NULL
            END as nama_santri_tujuan,
            -- Untuk transfer masuk: cari nama santri pengirim berdasarkan waktu dan jumlah yang sama
            CASE 
                WHEN t.keterangan LIKE 'Transfer masuk%' THEN
                    (SELECT s3.nama FROM santri s3 
                     JOIN transaksi t3 ON s3.id = t3.santri_id 
                     WHERE t3.keterangan LIKE 'Transfer keluar%' 
                     AND t3.created_at = t.created_at 
                     AND t3.jumlah = t.jumlah
                     AND t3.id != t.id
                     LIMIT 1)
                ELSE NULL
            END as nama_santri_pengirim
        FROM transaksi t
        LEFT JOIN santri s ON s.id = t.santri_id
        LEFT JOIN users u ON u.id = t.admin_id
        WHERE 1=1";

        $params = array();

        // Build WHERE conditions
        if (!empty($filters['santri_id'])) {
            $sql .= " AND t.santri_id = ?";
            $params[] = $filters['santri_id'];
        }

        if (!empty($filters['jenis'])) {
            $sql .= " AND t.jenis = ?";
            $params[] = $filters['jenis'];
        }

        if (!empty($filters['kategori'])) {
            $sql .= " AND t.kategori = ?";
            $params[] = $filters['kategori'];
        }

        if (!empty($filters['tanggal_awal'])) {
            $sql .= " AND DATE(t.created_at) >= ?";
            $params[] = $filters['tanggal_awal'];
        }

        if (!empty($filters['tanggal_akhir'])) {
            $sql .= " AND DATE(t.created_at) <= ?";
            $params[] = $filters['tanggal_akhir'];
        }

        // Apply gender filter if provided
        if ($gender_filter) {
            $sql .= " AND s.jenis_kelamin = ?";
            $params[] = $gender_filter;
        }

        $sql .= " ORDER BY t.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Method untuk mendapatkan saldo santri
    public function get_saldo_santri($santri_id) {
        $this->db->select('saldo_tabungan, saldo_jajan');
        $this->db->from('tabungan');
        $this->db->where('santri_id', $santri_id);
        $query = $this->db->get();
        $result = $query->row();
        return $result ? array(
            'saldo_tabungan' => $result->saldo_tabungan,
            'saldo_jajan' => $result->saldo_jajan
        ) : array('saldo_tabungan' => 0, 'saldo_jajan' => 0);
    }

    // Method untuk update saldo santri
    public function update_saldo_santri($santri_id, $saldo_tabungan = null, $saldo_jajan = null) {
        $data = array('updated_at' => date('Y-m-d H:i:s'));
        
        if ($saldo_tabungan !== null) {
            $data['saldo_tabungan'] = $saldo_tabungan;
        }
        
        if ($saldo_jajan !== null) {
            $data['saldo_jajan'] = $saldo_jajan;
        }
        
        $this->db->where('santri_id', $santri_id);
        $result = $this->db->update('tabungan', $data);
        
        // Clear cache setelah update
        if ($result) {
            $cache_key = cache_generate_key('tabungan', $santri_id);
            cache_delete($cache_key);
        }
        
        return $result;
    }

    // Method untuk mencatat riwayat transaksi import
    public function log_import_transaksi($santri_id, $jenis, $jumlah, $keterangan = '') {
        $admin_id = $this->session->userdata('user_id');
        if (!$admin_id) {
            $admin_id = null; // Set null jika tidak ada session
        }
        
        $transaksi_data = array(
            'santri_id' => $santri_id,
            'jenis' => 'import',
            'kategori' => $jenis,
            'jumlah' => $jumlah,
            'keterangan' => $keterangan ?: "Import data {$jenis}",
            'admin_id' => $admin_id,
            'created_at' => date('Y-m-d H:i:s')
        );

        return $this->db->insert('transaksi', $transaksi_data);
    }

    // Method untuk setoran tabungan
    public function setoran_tabungan($santri_id, $jenis, $jumlah, $keterangan = '') {
        $this->db->trans_start();

        try {
            // Get current tabungan
            $tabungan = $this->get_tabungan_by_santri_id($santri_id);
            if (!$tabungan) {
                throw new Exception('Data tabungan santri tidak ditemukan');
            }

            // Update saldo berdasarkan jenis setoran
            if ($jenis == 'tabungan') {
                $new_saldo = $tabungan->saldo_tabungan + $jumlah;
                $this->update_saldo_santri($santri_id, $new_saldo, null);
            } elseif ($jenis == 'jajan') {
                $new_saldo = $tabungan->saldo_jajan + $jumlah;
                $this->update_saldo_santri($santri_id, null, $new_saldo);
            } else {
                throw new Exception('Jenis setoran tidak valid');
            }

            // Log transaksi setoran
            $admin_id = $this->session->userdata('user_id');
            if (!$admin_id) {
                $admin_id = null; // Set null jika tidak ada session
            }
            
            $transaksi_data = array(
                'santri_id' => $santri_id,
                'jenis' => 'setoran',
                'kategori' => $jenis,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan ?: "Setoran {$jenis}",
                'admin_id' => $admin_id,
                'created_at' => date('Y-m-d H:i:s')
            );

            $this->db->insert('transaksi', $transaksi_data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal melakukan setoran');
            }

            return true;

        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Setoran tabungan error: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk penarikan tabungan
    public function penarikan_tabungan($santri_id, $jenis, $jumlah, $keterangan = '') {
        $this->db->trans_start();

        try {
            // Cek saldo santri
            $tabungan = $this->get_tabungan_by_santri_id($santri_id);
            if (!$tabungan) {
                throw new Exception('Data tabungan santri tidak ditemukan');
            }

            // Validasi saldo berdasarkan jenis penarikan
            if ($jenis == 'tabungan') {
                if ($tabungan->saldo_tabungan < $jumlah) {
                    throw new Exception('Saldo tabungan tidak mencukupi');
                }
                $saldo_baru = $tabungan->saldo_tabungan - $jumlah;
                $this->update_saldo_santri($santri_id, $saldo_baru, null);
            } elseif ($jenis == 'jajan') {
                if ($tabungan->saldo_jajan < $jumlah) {
                    throw new Exception('Saldo jajan tidak mencukupi');
                }
                $saldo_baru = $tabungan->saldo_jajan - $jumlah;
                $this->update_saldo_santri($santri_id, null, $saldo_baru);
            } else {
                throw new Exception('Jenis penarikan tidak valid');
            }

            // Log transaksi penarikan
            $admin_id = $this->session->userdata('user_id');
            if (!$admin_id) {
                $admin_id = null; // Set null jika tidak ada session
            }
            
            $transaksi_data = array(
                'santri_id' => $santri_id,
                'jenis' => 'penarikan',
                'kategori' => $jenis,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan ?: "Penarikan {$jenis}",
                'admin_id' => $admin_id,
                'created_at' => date('Y-m-d H:i:s')
            );

            $this->db->insert('transaksi', $transaksi_data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal melakukan penarikan');
            }

            return true;

        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }

    // Method untuk transfer kategori (tabungan <-> jajan)
    public function transfer_kategori($santri_id, $dari_kategori, $ke_kategori, $jumlah) {
        $this->db->trans_start();

        try {
            // Cek tabungan santri
            $tabungan = $this->get_tabungan_by_santri_id($santri_id);
            if (!$tabungan) {
                throw new Exception('Tabungan santri tidak ditemukan');
            }

            // Cek saldo asal
            $saldo_asal = ($dari_kategori == 'tabungan') ? $tabungan->saldo_tabungan : $tabungan->saldo_jajan;
            if ($saldo_asal < $jumlah) {
                throw new Exception('Saldo ' . $dari_kategori . ' tidak mencukupi');
            }

            // Hitung saldo baru
            $saldo_tabungan = $tabungan->saldo_tabungan;
            $saldo_jajan = $tabungan->saldo_jajan;

            if ($dari_kategori == 'tabungan') {
                $saldo_tabungan -= $jumlah;
            } else {
                $saldo_jajan -= $jumlah;
            }

            if ($ke_kategori == 'tabungan') {
                $saldo_tabungan += $jumlah;
            } else {
                $saldo_jajan += $jumlah;
            }

            // Update saldo
            $update_data = array(
                'saldo_tabungan' => $saldo_tabungan,
                'saldo_jajan' => $saldo_jajan,
                'updated_at' => date('Y-m-d H:i:s')
            );
            $this->db->where('santri_id', $santri_id);
            $this->db->update('tabungan', $update_data);

            // Log transaksi
            $log_data = array(
                'santri_id' => $santri_id,
                'jenis' => 'transfer_kategori',
                'kategori' => $dari_kategori,
                'jumlah' => $jumlah,
                'keterangan' => "Transfer dari {$dari_kategori} ke {$ke_kategori}",
                'admin_id' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $this->db->insert('transaksi', $log_data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal melakukan transfer kategori');
            }

            return true;

        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }

    // Get santri by nomor induk
    public function get_santri_by_nomor_induk($nomor_induk) {
        $this->db->where('nomor_induk', $nomor_induk);
        $query = $this->db->get('santri');
        return $query->row();
    }

    // Check if santri has tabungan
    public function check_santri_has_tabungan($santri_id) {
        $this->db->where('santri_id', $santri_id);
        $query = $this->db->get('tabungan');
        return $query->num_rows() > 0;
    }

    // ===== NEW METHODS FOR DATATABLES AND SOFT DELETE =====

    // Get riwayat transaksi for DataTables (server-side processing)
    public function get_riwayat_transaksi_datatables($limit = 20, $offset = 0, $search = '', $santri_id = null, $jenis = null, $kategori = null, $gender_filter = null) {
        // Ensure limit and offset are integers
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT
            t.id,
            t.santri_id,
            s.nama as nama_santri,
            s.nomor_induk,
            t.jenis,
            t.kategori,
            t.jumlah,
            t.keterangan,
            t.created_at,
            u.username as nama_admin,
            CASE 
                WHEN t.keterangan LIKE 'Transfer keluar%' THEN
                    (SELECT s2.nama FROM santri s2 
                     JOIN transaksi t2 ON s2.id = t2.santri_id 
                     WHERE t2.keterangan LIKE 'Transfer masuk%' 
                     AND t2.created_at = t.created_at 
                     AND t2.santri_id != t.santri_id
                     LIMIT 1)
                WHEN t.keterangan LIKE 'Transfer masuk%' THEN
                    (SELECT s3.nama FROM santri s3 
                     JOIN transaksi t3 ON s3.id = t3.santri_id 
                     WHERE t3.keterangan LIKE 'Transfer keluar%' 
                     AND t3.created_at = t.created_at 
                     AND t3.santri_id != t.santri_id
                     LIMIT 1)
                ELSE NULL
            END as nama_santri_pengirim
        FROM transaksi t
        LEFT JOIN santri s ON s.id = t.santri_id
        LEFT JOIN users u ON u.id = t.admin_id
        WHERE t.is_deleted = 0";

        $params = array();

        // Apply filters
        if (!empty($santri_id)) {
            $sql .= " AND t.santri_id = ?";
            $params[] = $santri_id;
        }

        if (!empty($jenis)) {
            $sql .= " AND t.jenis = ?";
            $params[] = $jenis;
        }

        if (!empty($kategori)) {
            $sql .= " AND t.kategori = ?";
            $params[] = $kategori;
        }

        if (!empty($gender_filter)) {
            $sql .= " AND s.jenis_kelamin = ?";
            $params[] = $gender_filter;
        }

        // Apply search
        if (!empty($search)) {
            $sql .= " AND (s.nama LIKE ? OR s.nomor_induk LIKE ? OR t.keterangan LIKE ? OR u.username LIKE ?)";
            $search_param = "%{$search}%";
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
        }

        $sql .= " ORDER BY t.created_at DESC";
        $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Count riwayat transaksi for DataTables pagination
    public function count_riwayat_transaksi_datatables($search = '', $santri_id = null, $jenis = null, $kategori = null, $gender_filter = null) {
        $sql = "SELECT COUNT(*) as total
        FROM transaksi t
        LEFT JOIN santri s ON s.id = t.santri_id
        LEFT JOIN users u ON u.id = t.admin_id
        WHERE t.is_deleted = 0";

        $params = array();

        // Apply filters
        if (!empty($santri_id)) {
            $sql .= " AND t.santri_id = ?";
            $params[] = $santri_id;
        }

        if (!empty($jenis)) {
            $sql .= " AND t.jenis = ?";
            $params[] = $jenis;
        }

        if (!empty($kategori)) {
            $sql .= " AND t.kategori = ?";
            $params[] = $kategori;
        }

        if (!empty($gender_filter)) {
            $sql .= " AND s.jenis_kelamin = ?";
            $params[] = $gender_filter;
        }

        // Apply search
        if (!empty($search)) {
            $sql .= " AND (s.nama LIKE ? OR s.nomor_induk LIKE ? OR t.keterangan LIKE ? OR u.username LIKE ?)";
            $search_param = "%{$search}%";
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
            $params[] = $search_param;
        }

        $query = $this->db->query($sql, $params);
        $result = $query->row();
        return $result->total;
    }

    // Soft delete transaksi tabungan
    public function soft_delete_transaksi_tabungan($transaksi_id, $reason = '') {
        $this->db->trans_start();

        try {
            // Get transaction details
            $this->db->where('id', $transaksi_id);
            $this->db->where('is_deleted', 0);
            $transaksi = $this->db->get('transaksi')->row();

            if (!$transaksi) {
                throw new Exception('Transaksi tidak ditemukan');
            }

            // Rollback saldo if needed
            if ($transaksi->kategori == 'tabungan' && $transaksi->santri_id) {
                $this->rollback_saldo_tabungan($transaksi->santri_id, $transaksi->jumlah, $transaksi->jenis, $transaksi_id);
            }

            // Update transaksi to soft delete
            $this->db->where('id', $transaksi_id);
            $this->db->update('transaksi', [
                'is_deleted' => 1,
                'deleted_at' => date('Y-m-d H:i:s'),
                'deleted_by' => $this->session->userdata('user_id'),
                'delete_reason' => $reason
            ]);

            // Insert audit record
            $this->db->insert('transaksi_audit', [
                'transaksi_id' => $transaksi_id,
                'action' => 'soft_delete',
                'deleted_by' => $this->session->userdata('user_id'),
                'deleted_at' => date('Y-m-d H:i:s'),
                'reason' => $reason
            ]);

            $this->db->trans_complete();
            return $this->db->trans_status();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return false;
        }
    }

    // Rollback saldo tabungan
    private function rollback_saldo_tabungan($santri_id, $amount, $jenis, $transaksi_id = null) {
        // Get current saldo
        $this->db->where('santri_id', $santri_id);
        $tabungan = $this->db->get('tabungan')->row();

        if (!$tabungan) {
            return false;
        }

        // Calculate new saldo based on transaction type
        $new_saldo = $tabungan->saldo_tabungan;
        if ($jenis == 'setoran' || $jenis == 'setoran_awal') {
            $new_saldo -= $amount; // Reduce saldo (reverse setoran)
        } elseif ($jenis == 'penarikan') {
            $new_saldo += $amount; // Add back saldo (reverse penarikan)
        } elseif ($jenis == 'transfer_antar_santri') {
            // For transfer, we need to check keterangan to determine direction
            // This will be handled in the calling method
            return true;
        }

        // Update saldo
        $this->db->where('santri_id', $santri_id);
        $this->db->update('tabungan', ['saldo_tabungan' => $new_saldo]);

        // Insert rollback transaction
        $this->db->insert('transaksi', [
            'santri_id' => $santri_id,
            'admin_id' => $this->session->userdata('user_id'),
            'jenis' => 'hapus_via_tombol',
            'kategori' => 'tabungan',
            'jumlah' => $amount,
            'keterangan' => 'Rollback dari hapus transaksi ID: ' . ($transaksi_id ?: 'unknown'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return true;
    }
}
