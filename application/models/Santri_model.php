<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Santri_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->driver('cache');
    }

    // Get all santri with wali information
    public function get_all_santri($gender_filter = null) {
        $this->db->select('s.*, w.nama as nama_wali, w.kontak, w.hubungan, t.saldo_tabungan, t.saldo_jajan');
        $this->db->from('santri s');
        $this->db->join('wali_santri w', 's.id = w.santri_id', 'left');
        $this->db->join('tabungan t', 's.id = t.santri_id', 'left');
        
        // Apply gender filter if provided
        if ($gender_filter) {
            $this->db->where('s.jenis_kelamin', $gender_filter);
        }
        
        $this->db->order_by('s.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get santri by ID with caching
    public function get_santri_by_id($id) {
        // Try to get from cache first
        $cache_key = cache_generate_key('santri', $id);
        $santri = cache_get($cache_key);
        
        if (!$santri) {
            // Fallback to database
            $this->db->select('s.*, w.nama as nama_wali, w.kontak, w.hubungan, t.saldo_tabungan, t.saldo_jajan');
            $this->db->from('santri s');
            $this->db->join('wali_santri w', 's.id = w.santri_id', 'left');
            $this->db->join('tabungan t', 's.id = t.santri_id', 'left');
            $this->db->where('s.id', $id);
            $query = $this->db->get();
            $santri = $query->row();
            
            // Try to cache the result (will fail silently if cache is not available)
            if ($santri) {
                cache_set($cache_key, $santri, 1800);
            }
        }
        
        return $santri;
    }

    // Create new santri
    public function create_santri($data) {
        $this->db->trans_start();

        // Insert santri data
        $santri_data = array(
            'user_id' => $data['user_id'] ?? null,
            'nama' => $data['nama'],
            'nomor_induk' => $data['nomor_induk'],
            'angkatan' => $data['angkatan'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'foto' => $data['foto'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->insert('santri', $santri_data);
        $santri_id = $this->db->insert_id();

        // Insert wali data if provided
        if (!empty($data['nama_wali'])) {
            $wali_data = array(
                'santri_id' => $santri_id,
                'nama' => $data['nama_wali'],
                'kontak' => $data['kontak_wali'] ?? '',
                'hubungan' => $data['hubungan_wali'] ?? '',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            $this->db->insert('wali_santri', $wali_data);
        }

        // Create tabungan record
        $tabungan_data = array(
            'santri_id' => $santri_id,
            'saldo_tabungan' => 0.00,
            'saldo_jajan' => 0.00,
            'updated_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('tabungan', $tabungan_data);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    // Update santri
    public function update_santri($id, $data) {
        $this->db->trans_start();

        // Update santri data
        $santri_data = array(
            'nama' => $data['nama'],
            'nomor_induk' => $data['nomor_induk'],
            'angkatan' => $data['kelas'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'updated_at' => date('Y-m-d H:i:s')
        );

        if (!empty($data['foto'])) {
            $santri_data['foto'] = $data['foto'];
        }

        $this->db->where('id', $id);
        $this->db->update('santri', $santri_data);

        // Update wali data if provided
        if (!empty($data['nama_wali'])) {
            $wali_data = array(
                'nama' => $data['nama_wali'],
                'kontak' => $data['kontak_wali'] ?? '',
                'hubungan' => $data['hubungan_wali'] ?? '',
                'updated_at' => date('Y-m-d H:i:s')
            );

            // Check if wali exists
            $this->db->where('santri_id', $id);
            $wali_exists = $this->db->get('wali_santri')->row();

            if ($wali_exists) {
                $this->db->where('santri_id', $id);
                $this->db->update('wali_santri', $wali_data);
            } else {
                $wali_data['santri_id'] = $id;
                $wali_data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('wali_santri', $wali_data);
            }
        }

        $this->db->trans_complete();

        // Invalidate cache after successful update
        if ($this->db->trans_status()) {
            $cache_key = cache_generate_key('santri', $id);
            cache_delete($cache_key);
        }

        return $this->db->trans_status();
    }

    // Delete santri
    public function delete_santri($id) {
        $this->db->trans_start();

        // Delete related records first
        $this->db->where('santri_id', $id);
        $this->db->delete('wali_santri');

        $this->db->where('santri_id', $id);
        $this->db->delete('tabungan');

        $this->db->where('santri_id', $id);
        $this->db->delete('transaksi');

        // Delete santri
        $this->db->where('id', $id);
        $this->db->delete('santri');

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    // Get santri transaction history
    public function get_santri_transaction_history($santri_id, $limit = 10) {

        $query = "
            SELECT * FROM (
                -- Transaksi reguler (setoran/penarikan manual)
                SELECT
                    t.id,
                    t.santri_id,
                    NULL as menu_id,
                    t.jenis,
                    IFNULL(t.kategori, 'Tabungan') as kategori,
                    t.jumlah,
                    IFNULL(t.keterangan, 'Tidak Ada Keterangan') as keterangan,
                    t.created_at,
                    u.username as admin_name,
                    NULL as nama_menu,
                    NULL as harga_satuan,
                    NULL as total_harga,
                    NULL as qty,
                    1 as item_count,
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
                LEFT JOIN users u ON t.admin_id = u.id
                WHERE t.santri_id = ? AND t.is_deleted = 0
                AND t.keterangan NOT LIKE '%Pembelian di kantin via POS (Saldo Jajan)%'

                UNION ALL

                -- Transaksi kantin yang digabung per timestamp
                SELECT
                    MIN(tk.id) as id,
                    tk.santri_id,
                    NULL as menu_id,
                    'Pembelian' as jenis,
                    CASE 
                        WHEN MAX(tk.metode_pembayaran) = 'saldo_jajan' THEN 'jajan'
                        ELSE 'tabungan'
                    END as kategori,
                    SUM(tk.total_harga) as jumlah,
                    GROUP_CONCAT(
                        CONCAT(IFNULL(mk.nama_menu, 'Menu tidak ditemukan'), ' (', tk.jumlah, 'x @', tk.harga_satuan, ')')
                        ORDER BY tk.id SEPARATOR ', '
                    ) as keterangan,
                    MAX(tk.created_at) as created_at,
                    MAX(u.username) as admin_name,
                    NULL as nama_menu,
                    NULL as harga_satuan,
                    SUM(tk.total_harga) as total_harga,
                    NULL as qty,
                    COUNT(tk.id) as item_count,
                    NULL as nama_santri_tujuan,
                    NULL as nama_santri_pengirim
                FROM transaksi_kantin tk
                LEFT JOIN users u ON tk.admin_id = u.id
                LEFT JOIN menu_kantin mk ON tk.menu_id = mk.id
                WHERE tk.santri_id = ? AND tk.is_deleted = 0
                GROUP BY DATE_FORMAT(tk.created_at, '%Y-%m-%d %H:%i:%s'), tk.santri_id, tk.admin_id
            ) as all_transactions
            ORDER BY created_at DESC
            LIMIT ?
        ";

        $params = [$santri_id, $santri_id, $limit];

        $result = $this->db->query($query, $params);
        $transactions = $result->result();
        
        // Hitung saldo berjalan untuk setiap transaksi
        // Gunakan transaksi yang SAMA dengan yang ditampilkan (DENGAN FILTER)
        $all_transactions_query = "
            SELECT 
                t.jenis,
                IFNULL(t.kategori, 'Tabungan') as kategori,
                t.jumlah,
                t.keterangan,
                t.created_at
            FROM transaksi t
            WHERE t.santri_id = ? AND t.is_deleted = 0
            AND t.keterangan NOT LIKE '%Pembelian di kantin via POS (Saldo Jajan)%'
            UNION ALL
            SELECT
                'Pembelian' as jenis,
                CASE 
                    WHEN tk.metode_pembayaran = 'saldo_jajan' THEN 'jajan'
                    ELSE 'tabungan'
                END as kategori,
                tk.total_harga as jumlah,
                CONCAT('Pembelian di kantin: ', IFNULL(mk.nama_menu, 'Menu tidak ditemukan')) as keterangan,
                tk.created_at
            FROM transaksi_kantin tk
            LEFT JOIN menu_kantin mk ON tk.menu_id = mk.id
            WHERE tk.santri_id = ? AND tk.is_deleted = 0
            ORDER BY created_at ASC
        ";
        
        $all_stmt = $this->db->query($all_transactions_query, [$santri_id, $santri_id]);
        $all_transactions = $all_stmt->result();
        
        $running_balance_tabungan = 0;
        $running_balance_jajan = 0;
        
        // Buat array untuk menyimpan saldo berjalan per transaksi
        $balance_map = [];
        
        foreach ($all_transactions as $all_transaction) {
            // Handle empty jenis (from import/clear operations)
            if (empty($all_transaction->jenis)) {
                // Check keterangan to determine transaction type
                if (strpos($all_transaction->keterangan, 'Import') !== false) {
                    // Import transaction - add to balance
                    if ($all_transaction->kategori == 'tabungan') {
                        $running_balance_tabungan += $all_transaction->jumlah;
                    } else {
                        $running_balance_jajan += $all_transaction->jumlah;
                    }
                } elseif (strpos($all_transaction->keterangan, 'Clear') !== false) {
                    // Clear transaction - reset to 0
                    $running_balance_tabungan = 0;
                    $running_balance_jajan = 0;
                }
            } elseif ($all_transaction->jenis == 'setoran' || $all_transaction->jenis == 'setoran_awal' || $all_transaction->jenis == 'import') {
                if ($all_transaction->kategori == 'tabungan') {
                    $running_balance_tabungan += $all_transaction->jumlah;
                } else {
                    $running_balance_jajan += $all_transaction->jumlah;
                }
            } elseif ($all_transaction->jenis == 'penarikan' || $all_transaction->jenis == 'Pembelian') {
                if ($all_transaction->kategori == 'tabungan') {
                    $running_balance_tabungan -= $all_transaction->jumlah;
                } else {
                    $running_balance_jajan -= $all_transaction->jumlah;
                }
            } elseif ($all_transaction->jenis == 'transfer_antar_santri') {
                // Transfer antar santri - cek keterangan untuk menentukan arah
                if (strpos($all_transaction->keterangan, 'Transfer masuk') !== false) {
                    // Transfer masuk - tambahkan ke saldo
                    if ($all_transaction->kategori == 'tabungan') {
                        $running_balance_tabungan += $all_transaction->jumlah;
                    } else {
                        $running_balance_jajan += $all_transaction->jumlah;
                    }
                } elseif (strpos($all_transaction->keterangan, 'Transfer keluar') !== false) {
                    // Transfer keluar - kurangi dari saldo
                    if ($all_transaction->kategori == 'tabungan') {
                        $running_balance_tabungan -= $all_transaction->jumlah;
                    } else {
                        $running_balance_jajan -= $all_transaction->jumlah;
                    }
                }
            } elseif ($all_transaction->jenis == 'clear') {
                // Clear tidak mengubah saldo, hanya reset ke 0
                $running_balance_tabungan = 0;
                $running_balance_jajan = 0;
            }
            
            // Simpan saldo berjalan untuk transaksi ini
            $balance_map[$all_transaction->created_at] = [
                'tabungan' => $running_balance_tabungan,
                'jajan' => $running_balance_jajan
            ];
        }
        
        // Set saldo berjalan untuk transaksi yang ditampilkan
        foreach ($transactions as $transaction) {
            if (isset($balance_map[$transaction->created_at])) {
                // Saldo berjalan adalah total saldo (tabungan + jajan) pada saat transaksi
                $transaction->saldo_berjalan = $balance_map[$transaction->created_at]['tabungan'] + $balance_map[$transaction->created_at]['jajan'];
            } else {
                $transaction->saldo_berjalan = 0;
            }
        }
        

        return $transactions;
    }


    // Get santri with transaction history
    public function get_santri_with_transactions($id) {
        $santri = $this->get_santri_by_id($id);
        if ($santri) {
            $santri->transactions = $this->get_santri_transaction_history($id, 20);
        }
        return $santri;
    }

    // Check if nomor induk already exists
    public function check_nomor_induk_exists($nomor_induk, $exclude_id = null) {
        $this->db->where('nomor_induk', $nomor_induk);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('santri');
        return $query->num_rows() > 0;
    }

    // Get santri tabungan history (only tabungan transactions)
    public function get_santri_tabungan_history($santri_id, $limit = 20) {
        $query = "
            SELECT * FROM (
                -- Transaksi reguler tabungan
                SELECT
                    t.id,
                    t.santri_id,
                    NULL as menu_id,
                    t.jenis,
                    'tabungan' as kategori,
                    t.jumlah,
                    IFNULL(t.keterangan, 'Tidak Ada Keterangan') as keterangan,
                    t.created_at,
                    u.username as admin_name,
                    NULL as nama_menu,
                    NULL as harga_satuan,
                    NULL as total_harga,
                    NULL as qty,
                    1 as item_count,
                    -- Transfer info
                    CASE 
                        WHEN t.jenis = 'transfer_antar_santri' AND t.keterangan LIKE '%Transfer keluar%' THEN
                            (SELECT CONCAT(s2.nama, ' (', s2.nomor_induk, ')') 
                             FROM santri s2 
                             WHERE s2.id = (
                                 SELECT t2.santri_id 
                                 FROM transaksi t2 
                                 WHERE t2.jenis = 'transfer_antar_santri' 
                                 AND t2.keterangan LIKE '%Transfer masuk%' 
                                 AND t2.jumlah = t.jumlah 
                                 AND ABS(TIMESTAMPDIFF(SECOND, t2.created_at, t.created_at)) <= 5
                                 AND t2.is_deleted = 0
                                 LIMIT 1
                             )
                            )
                        WHEN t.jenis = 'transfer_antar_santri' AND t.keterangan LIKE '%Transfer masuk%' THEN
                            (SELECT CONCAT(s2.nama, ' (', s2.nomor_induk, ')') 
                             FROM santri s2 
                             WHERE s2.id = (
                                 SELECT t2.santri_id 
                                 FROM transaksi t2 
                                 WHERE t2.jenis = 'transfer_antar_santri' 
                                 AND t2.keterangan LIKE '%Transfer keluar%' 
                                 AND t2.jumlah = t.jumlah 
                                 AND ABS(TIMESTAMPDIFF(SECOND, t2.created_at, t.created_at)) <= 5
                                 AND t2.is_deleted = 0
                                 LIMIT 1
                             )
                            )
                        ELSE NULL
                    END as nama_santri_tujuan,
                    CASE 
                        WHEN t.jenis = 'transfer_antar_santri' AND t.keterangan LIKE '%Transfer masuk%' THEN
                            (SELECT CONCAT(s2.nama, ' (', s2.nomor_induk, ')') 
                             FROM santri s2 
                             WHERE s2.id = (
                                 SELECT t2.santri_id 
                                 FROM transaksi t2 
                                 WHERE t2.jenis = 'transfer_antar_santri' 
                                 AND t2.keterangan LIKE '%Transfer keluar%' 
                                 AND t2.jumlah = t.jumlah 
                                 AND ABS(TIMESTAMPDIFF(SECOND, t2.created_at, t.created_at)) <= 5
                                 AND t2.is_deleted = 0
                                 LIMIT 1
                             )
                            )
                        ELSE NULL
                    END as nama_santri_pengirim
                FROM transaksi t
                LEFT JOIN users u ON t.admin_id = u.id
                WHERE t.santri_id = ? AND t.kategori = 'tabungan' AND t.is_deleted = 0

                UNION ALL

                -- Transaksi kantin yang dibayar via tabungan
                SELECT
                    MIN(tk.id) as id,
                    tk.santri_id,
                    NULL as menu_id,
                    'Pembelian' as jenis,
                    'tabungan' as kategori,
                    SUM(tk.total_harga) as jumlah,
                    GROUP_CONCAT(
                        CONCAT(IFNULL(mk.nama_menu, 'Menu tidak ditemukan'), ' (', tk.jumlah, 'x @', tk.harga_satuan, ')')
                        ORDER BY tk.id SEPARATOR ', '
                    ) as keterangan,
                    MAX(tk.created_at) as created_at,
                    MAX(u.username) as admin_name,
                    NULL as nama_menu,
                    NULL as harga_satuan,
                    SUM(tk.total_harga) as total_harga,
                    NULL as qty,
                    COUNT(tk.id) as item_count,
                    NULL as nama_santri_tujuan,
                    NULL as nama_santri_pengirim
                FROM transaksi_kantin tk
                LEFT JOIN users u ON tk.admin_id = u.id
                LEFT JOIN menu_kantin mk ON tk.menu_id = mk.id
                WHERE tk.santri_id = ? AND tk.metode_pembayaran = 'tabungan' AND tk.is_deleted = 0
                GROUP BY DATE_FORMAT(tk.created_at, '%Y-%m-%d %H:%i:%s'), tk.santri_id, tk.admin_id
            ) as tabungan_transactions
            ORDER BY created_at DESC
            LIMIT ?
        ";

        $params = [$santri_id, $santri_id, $limit];
        $result = $this->db->query($query, $params);
        $transactions = $result->result();
        
        // Hitung saldo berjalan untuk tabungan
        $this->calculate_running_balance($santri_id, $transactions, 'tabungan');
        
        return $transactions;
    }

    // Get santri jajan history (only jajan transactions)
    public function get_santri_jajan_history($santri_id, $limit = 20) {
        $query = "
            SELECT * FROM (
                -- Transaksi reguler jajan
                SELECT
                    t.id,
                    t.santri_id,
                    NULL as menu_id,
                    t.jenis,
                    'jajan' as kategori,
                    t.jumlah,
                    IFNULL(t.keterangan, 'Tidak Ada Keterangan') as keterangan,
                    t.created_at,
                    u.username as admin_name,
                    NULL as nama_menu,
                    NULL as harga_satuan,
                    NULL as total_harga,
                    NULL as qty,
                    1 as item_count,
                    -- Transfer info
                    CASE 
                        WHEN t.jenis = 'transfer_antar_santri' AND t.keterangan LIKE '%Transfer keluar%' THEN
                            (SELECT CONCAT(s2.nama, ' (', s2.nomor_induk, ')') 
                             FROM santri s2 
                             WHERE s2.id = (
                                 SELECT t2.santri_id 
                                 FROM transaksi t2 
                                 WHERE t2.jenis = 'transfer_antar_santri' 
                                 AND t2.keterangan LIKE '%Transfer masuk%' 
                                 AND t2.jumlah = t.jumlah 
                                 AND ABS(TIMESTAMPDIFF(SECOND, t2.created_at, t.created_at)) <= 5
                                 AND t2.is_deleted = 0
                                 LIMIT 1
                             )
                            )
                        WHEN t.jenis = 'transfer_antar_santri' AND t.keterangan LIKE '%Transfer masuk%' THEN
                            (SELECT CONCAT(s2.nama, ' (', s2.nomor_induk, ')') 
                             FROM santri s2 
                             WHERE s2.id = (
                                 SELECT t2.santri_id 
                                 FROM transaksi t2 
                                 WHERE t2.jenis = 'transfer_antar_santri' 
                                 AND t2.keterangan LIKE '%Transfer keluar%' 
                                 AND t2.jumlah = t.jumlah 
                                 AND ABS(TIMESTAMPDIFF(SECOND, t2.created_at, t.created_at)) <= 5
                                 AND t2.is_deleted = 0
                                 LIMIT 1
                             )
                            )
                        ELSE NULL
                    END as nama_santri_tujuan,
                    CASE 
                        WHEN t.jenis = 'transfer_antar_santri' AND t.keterangan LIKE '%Transfer masuk%' THEN
                            (SELECT CONCAT(s2.nama, ' (', s2.nomor_induk, ')') 
                             FROM santri s2 
                             WHERE s2.id = (
                                 SELECT t2.santri_id 
                                 FROM transaksi t2 
                                 WHERE t2.jenis = 'transfer_antar_santri' 
                                 AND t2.keterangan LIKE '%Transfer keluar%' 
                                 AND t2.jumlah = t.jumlah 
                                 AND ABS(TIMESTAMPDIFF(SECOND, t2.created_at, t.created_at)) <= 5
                                 AND t2.is_deleted = 0
                                 LIMIT 1
                             )
                            )
                        ELSE NULL
                    END as nama_santri_pengirim
                FROM transaksi t
                LEFT JOIN users u ON t.admin_id = u.id
                WHERE t.santri_id = ? AND t.kategori = 'jajan' AND t.is_deleted = 0 AND t.jenis != 'hapus_via_tombol'

                UNION ALL

                -- Transaksi kantin yang dibayar via saldo jajan
                SELECT
                    MIN(tk.id) as id,
                    tk.santri_id,
                    NULL as menu_id,
                    'Pembelian' as jenis,
                    'jajan' as kategori,
                    SUM(tk.total_harga) as jumlah,
                    GROUP_CONCAT(
                        CONCAT(IFNULL(mk.nama_menu, 'Menu tidak ditemukan'), ' (', tk.jumlah, 'x @', tk.harga_satuan, ')')
                        ORDER BY tk.id SEPARATOR ', '
                    ) as keterangan,
                    MAX(tk.created_at) as created_at,
                    MAX(u.username) as admin_name,
                    NULL as nama_menu,
                    NULL as harga_satuan,
                    SUM(tk.total_harga) as total_harga,
                    NULL as qty,
                    COUNT(tk.id) as item_count,
                    NULL as nama_santri_tujuan,
                    NULL as nama_santri_pengirim
                FROM transaksi_kantin tk
                LEFT JOIN users u ON tk.admin_id = u.id
                LEFT JOIN menu_kantin mk ON tk.menu_id = mk.id
                WHERE tk.santri_id = ? AND tk.metode_pembayaran = 'saldo_jajan' AND tk.is_deleted = 0
                GROUP BY DATE_FORMAT(tk.created_at, '%Y-%m-%d %H:%i:%s'), tk.santri_id, tk.admin_id
        ) as jajan_transactions
        ORDER BY created_at DESC
        LIMIT ?
        ";

        $params = [$santri_id, $santri_id, $limit];
        $result = $this->db->query($query, $params);
        $transactions = $result->result();
        
        // Debug log untuk melihat urutan data
        log_message('debug', 'get_santri_jajan_history: santri_id=' . $santri_id . ', total_transactions=' . count($transactions));
        if (!empty($transactions)) {
            log_message('debug', 'get_santri_jajan_history: First transaction date=' . $transactions[0]->created_at);
            log_message('debug', 'get_santri_jajan_history: Last transaction date=' . end($transactions)->created_at);
        }
        
        // Hitung saldo berjalan untuk jajan
        $this->calculate_running_balance($santri_id, $transactions, 'jajan');
        
        return $transactions;
    }

    // Helper method to calculate running balance
    private function calculate_running_balance($santri_id, $transactions, $kategori) {
        // Get all transactions for this category in chronological order
        $all_transactions_query = "
            SELECT 
                t.jenis,
                t.jumlah,
                t.keterangan,
                t.created_at
            FROM transaksi t
            WHERE t.santri_id = ? AND t.kategori = ? AND t.is_deleted = 0
            UNION ALL
            SELECT
                'Pembelian' as jenis,
                SUM(tk.total_harga) as jumlah,
                GROUP_CONCAT(
                    CONCAT(IFNULL(mk.nama_menu, 'Menu tidak ditemukan'), ' (', tk.jumlah, 'x @', tk.harga_satuan, ')')
                    ORDER BY tk.id SEPARATOR ', '
                ) as keterangan,
                MAX(tk.created_at) as created_at
            FROM transaksi_kantin tk
            LEFT JOIN menu_kantin mk ON tk.menu_id = mk.id
            WHERE tk.santri_id = ? AND tk.metode_pembayaran = ? AND tk.is_deleted = 0
            GROUP BY DATE_FORMAT(tk.created_at, '%Y-%m-%d %H:%i:%s'), tk.santri_id, tk.admin_id
            ORDER BY created_at ASC
        ";
        
        $metode_pembayaran = ($kategori == 'tabungan') ? 'tabungan' : 'saldo_jajan';
        $all_stmt = $this->db->query($all_transactions_query, [$santri_id, $kategori, $santri_id, $metode_pembayaran]);
        $all_transactions = $all_stmt->result();
        
        // Debug log
        log_message('debug', 'calculate_running_balance: santri_id=' . $santri_id . ', kategori=' . $kategori . ', total_transactions=' . count($all_transactions));
        
        $running_balance = 0;
        $balance_map = [];
        
        foreach ($all_transactions as $all_transaction) {
            // Handle different transaction types
            if ($all_transaction->jenis == 'transfer_antar_santri') {
                // For transfer_antar_santri, check keterangan to determine direction
                if (strpos($all_transaction->keterangan, 'Transfer keluar') !== false) {
                    // Transfer keluar = mengurangi saldo
                    $running_balance -= $all_transaction->jumlah;
                } elseif (strpos($all_transaction->keterangan, 'Transfer masuk') !== false) {
                    // Transfer masuk = menambah saldo
                    $running_balance += $all_transaction->jumlah;
                } else {
                    // Default behavior for transfer_antar_santri (fallback)
                    $running_balance += $all_transaction->jumlah;
                }
            } elseif (in_array($all_transaction->jenis, ['setoran', 'setoran_awal', 'import'])) {
                // Setoran, setoran awal, import = menambah saldo
                $running_balance += $all_transaction->jumlah;
            } elseif (in_array($all_transaction->jenis, ['penarikan', 'Pembelian'])) {
                // Penarikan, pembelian = mengurangi saldo
                $running_balance -= $all_transaction->jumlah;
            } elseif ($all_transaction->jenis == 'hapus_via_tombol') {
                // hapus_via_tombol = tidak mempengaruhi saldo (ini adalah rollback)
                // Tidak melakukan apa-apa
            } else {
                // For other transaction types, default to adding
                $running_balance += $all_transaction->jumlah;
            }
            
            // Use a unique key for balance mapping to handle multiple transactions at same time
            $balance_key = $all_transaction->created_at . '_' . $all_transaction->jenis . '_' . $all_transaction->jumlah;
            $balance_map[$balance_key] = $running_balance;
        }
        
        // Set saldo berjalan untuk transaksi yang ditampilkan
        foreach ($transactions as $transaction) {
            // Create the same unique key used in balance mapping
            $balance_key = $transaction->created_at . '_' . $transaction->jenis . '_' . $transaction->jumlah;
            
            if (isset($balance_map[$balance_key])) {
                $transaction->saldo_berjalan = $balance_map[$balance_key];
            } else {
                // Fallback: try to find by created_at only (for backward compatibility)
                $found_balance = false;
                foreach ($balance_map as $key => $balance) {
                    if (strpos($key, $transaction->created_at) === 0) {
                        $transaction->saldo_berjalan = $balance;
                        $found_balance = true;
                        break;
                    }
                }
                
                if (!$found_balance) {
                    $transaction->saldo_berjalan = 0;
                }
            }
        }
    }

    /**
     * Get next nomor induk based on angkatan
     * Format: [TAHUN][URUTAN] (contoh: 2020001, 2020002, dst)
     * 
     * @param int $angkatan Angkatan (1, 2, 3, dst)
     * @return string Next nomor induk
     */
    public function get_next_nomor_induk($format = 'angkatan', $angkatan = null) {
        // Jika angkatan tidak diberikan, gunakan angkatan 1 sebagai default
        if (!$angkatan) {
            $angkatan = 1;
        }
        
        // Konversi angkatan ke tahun: 2018 + (angkatan - 1)
        // Angkatan 1 = 2018, Angkatan 2 = 2019, Angkatan 3 = 2020, dst
        $tahun = 2018 + ($angkatan - 1);
        
        // Cari nomor induk terakhir dengan format [TAHUN][XXX]
        $this->db->select('nomor_induk');
        $this->db->from('santri');
        $this->db->where('nomor_induk LIKE', $tahun . '%'); // Cari yang dimulai dengan tahun
        $this->db->where('LENGTH(nomor_induk)', 7); // Pastikan panjang 7 digit (4 tahun + 3 urutan)
        $this->db->where('nomor_induk REGEXP', '^[0-9]{7}$'); // Pastikan hanya angka 7 digit
        $this->db->order_by('CAST(nomor_induk AS UNSIGNED)', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $last_nomor = $query->row()->nomor_induk;
            // Ambil 3 digit terakhir sebagai urutan
            $last_sequence = intval(substr($last_nomor, -3));
            $next_sequence = $last_sequence + 1;
        } else {
            // Jika belum ada santri di angkatan ini, mulai dari 001
            $next_sequence = 1;
        }
        
        // Format: [TAHUN][URUTAN 3 DIGIT]
        return $tahun . str_pad($next_sequence, 3, '0', STR_PAD_LEFT);
    }

}
