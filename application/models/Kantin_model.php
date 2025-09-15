<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kantin_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->driver('cache');
    }

    public function get_all_kantin($kantin_filter = null) {
        $cache_key = 'kantin_all_active' . ($kantin_filter ? '_' . $kantin_filter : '');
        $kantin = cache_get($cache_key);
        
        if (!$kantin) {
            $this->db->where('status', 'aktif');
            
            // Apply kantin filter if provided
            if ($kantin_filter) {
                $this->db->where('id', $kantin_filter);
            }
            
            $query = $this->db->get('kantin');
            $kantin = $query->result();
            
            if ($kantin) {
                // Cache for 1 hour (data kantin jarang berubah)
                cache_set($cache_key, $kantin, 3600);
            }
        }
        
        return $kantin;
    }

    public function get_all_santri($gender_filter = null) {
        $this->db->select('santri.*, tabungan.saldo_jajan, santri.batas_jajan_harian');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');
        
        // Apply gender filter if provided
        if ($gender_filter) {
            $this->db->where('santri.jenis_kelamin', $gender_filter);
        }
        
        $query = $this->db->get();
        return $query->result();
    }

    public function get_all_ustadz() {
        $query = $this->db->get('ustadz');
        return $query->result();
    }

    /**
     * Get pembeli by kantin (santri + ustadz) dengan filter jenis kelamin
     */
    public function get_pembeli_by_kantin($kantin_id) {
        // Get info kantin untuk mengetahui jenis kelamin
        $kantin = $this->db->get_where('kantin', array('id' => $kantin_id))->row();
        if (!$kantin) {
            return array();
        }
        
        // Get santri berdasarkan jenis kelamin kantin
        $this->db->select('santri.id, santri.nama, santri.nomor_induk as nis, "Santri" as tipe_pembeli, tabungan.saldo_jajan, santri.batas_jajan_harian');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');
        
        // Filter santri berdasarkan jenis kelamin kantin
        if ($kantin->jenis == 'putri') {
            $this->db->where('santri.jenis_kelamin', 'P'); // Hanya santri putri
        } elseif ($kantin->jenis == 'putra') {
            $this->db->where('santri.jenis_kelamin', 'L'); // Hanya santri putra
        }
        
        $santri_query = $this->db->get_compiled_select();
        
        // Get ustadz (tidak perlu filter jenis kelamin, dan perbaiki kolom)
        $this->db->select('ustadz.id, ustadz.nama, ustadz.nomor_telepon as nip, "Ustadz" as tipe_pembeli, 0 as saldo_jajan, 0 as batas_jajan_harian');
        $this->db->from('ustadz');
        // Hapus filter status karena tabel ustadz tidak memiliki kolom status
        $ustadz_query = $this->db->get_compiled_select();
        
        // Union queries
        $union_query = "($santri_query) UNION ($ustadz_query) ORDER BY nama ASC";
        $query = $this->db->query($union_query);
        
        return $query->result();
    }

    /**
     * Get santri info by ID
     */
    public function get_santri_info($santri_id) {
        $this->db->select('santri.*, tabungan.saldo_jajan, santri.batas_jajan_harian');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');
        $this->db->where('santri.id', $santri_id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get riwayat pembelian
     */
    public function get_riwayat_pembelian($kantin_id, $pembeli_id, $pembeli_type) {
        $this->db->select('tk.*, mk.nama_menu, k.nama as nama_kantin');
        $this->db->from('transaksi_kantin tk');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id');
        $this->db->join('kantin k', 'k.id = tk.kantin_id');
        $this->db->where('tk.kantin_id', $kantin_id);
        
        if ($pembeli_type == 'Santri') {
            $this->db->where('tk.santri_id', $pembeli_id);
            $this->db->where('tk.ustadz_id IS NULL');
        } elseif ($pembeli_type == 'Ustadz' || $pembeli_type == 'Ustadzah') {
            $this->db->where('tk.ustadz_id', $pembeli_id);
            $this->db->where('tk.santri_id IS NULL');
        }
        
        $this->db->order_by('tk.created_at', 'DESC');
        $this->db->limit(10); // Limit 10 transaksi terakhir
        
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get semua riwayat pembelian hari ini (grouped by transaction)
     * 
     * @param int|null $kantin_filter Filter kantin berdasarkan ID kantin (null = semua kantin)
     * @return array Array of grouped transactions
     */
    public function get_riwayat_pembelian_hari_ini($kantin_filter = null) {
        // Ambil semua transaksi hari ini
        $this->db->select('tk.*, mk.nama_menu, k.nama as nama_kantin, s.nama as nama_santri, u.nama as nama_ustadz');
        $this->db->from('transaksi_kantin tk');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id');
        $this->db->join('kantin k', 'k.id = tk.kantin_id');
        $this->db->join('santri s', 's.id = tk.santri_id', 'left');
        $this->db->join('ustadz u', 'u.id = tk.ustadz_id', 'left');
        $this->db->where('DATE(tk.created_at)', date('Y-m-d')); // Hanya hari ini
        
        // Filter berdasarkan kantin jika parameter diberikan
        if ($kantin_filter !== null) {
            $this->db->where('tk.kantin_id', $kantin_filter);
        }
        
        $this->db->order_by('tk.created_at', 'DESC');
        
        $query = $this->db->get();
        $transactions = $query->result();
        
        // Group transaksi berdasarkan created_at + santri_id + ustadz_id + kantin_id
        $grouped = array();
        foreach ($transactions as $transaction) {
            $key = $transaction->created_at . '_' . $transaction->santri_id . '_' . $transaction->ustadz_id . '_' . $transaction->kantin_id;
            
            if (!isset($grouped[$key])) {
                $grouped[$key] = array(
                    'transaksi_id' => $key,
                    'tanggal' => $transaction->created_at,
                    'nama_pembeli' => $transaction->nama_santri ?: $transaction->nama_ustadz,
                    'nama_kantin' => $transaction->nama_kantin,
                    'metode_pembayaran' => $transaction->metode_pembayaran,
                    'status' => $transaction->status,
                    'kantin_id' => $transaction->kantin_id,
                    'santri_id' => $transaction->santri_id,
                    'ustadz_id' => $transaction->ustadz_id,
                    'items' => array(),
                    'total_transaksi' => 0
                );
            }
            
            // Tambahkan item ke transaksi
            $grouped[$key]['items'][] = array(
                'nama_menu' => $transaction->nama_menu,
                'jumlah' => $transaction->jumlah,
                'harga_satuan' => $transaction->harga_satuan,
                'total_harga' => $transaction->total_harga
            );
            
            // Hitung total transaksi
            $grouped[$key]['total_transaksi'] += $transaction->total_harga;
        }
        
        // Konversi ke array dan limit 10 transaksi terbaru
        $result = array_values($grouped);
        return array_slice($result, 0, 10);
    }

    // Function untuk cek batas jajan harian
    public function cekBatasHarian($santri_id, $total_transaksi_baru) {
        // Ambil batas harian santri
        $santri = $this->db->get_where('santri', array('id' => $santri_id))->row();
        if (!$santri) {
            return array('status' => 'error', 'message' => 'Santri tidak ditemukan');
        }

        $batas_harian = $santri->batas_jajan_harian ?: 12000.00;

        // Hitung total transaksi hari ini
        $total_hari_ini = $this->getTotalTransaksiHariIni($santri_id);

        // Cek apakah melebihi batas
        if (($total_hari_ini + $total_transaksi_baru) > $batas_harian) {
            return array(
                'status' => 'error',
                'message' => 'Batas jajan harian terlampaui. Batas: Rp ' . number_format($batas_harian) . ', Sudah digunakan: Rp ' . number_format($total_hari_ini)
            );
        }

        return array('status' => 'success', 'batas_harian' => $batas_harian, 'sudah_digunakan' => $total_hari_ini);
    }

    // Function untuk hitung total transaksi hari ini
    public function getTotalTransaksiHariIni($santri_id) {
        $this->db->select_sum('total_harga');
        $this->db->from('transaksi_kantin');
        $this->db->where('santri_id', $santri_id);
        $this->db->where('DATE(created_at)', date('Y-m-d'));
        $this->db->where('status', 'selesai');
        $query = $this->db->get();
        $result = $query->row();
        return $result->total_harga ?: 0;
    }

    // Function untuk update batas jajan harian
    public function updateBatasJajan($santri_id, $batas_baru, $alasan = '') {
        return $this->updateBatasJajanHarian($santri_id, $batas_baru, $alasan);
    }
    
    public function updateBatasJajanHarian($santri_id, $batas_baru, $alasan = '') {
        // Ambil batas lama
        $santri = $this->db->get_where('santri', array('id' => $santri_id))->row();
        $batas_lama = $santri->batas_jajan_harian;

        // Update batas baru
        $this->db->where('id', $santri_id);
        $this->db->update('santri', array('batas_jajan_harian' => $batas_baru));

        // Simpan riwayat perubahan
        $this->db->insert('riwayat_batas_jajan', array(
            'santri_id' => $santri_id,
            'batas_lama' => $batas_lama,
            'batas_baru' => $batas_baru,
            'alasan' => $alasan,
            'changed_by' => $this->session->userdata('user_id')
        ));

        return array('status' => 'success', 'message' => 'Batas jajan harian berhasil diupdate');
    }
    
    // Function untuk get total penggunaan harian
    public function getTotalPenggunaanHarian($santri_id) {
        $this->db->select('SUM(total_harga) as total_harga');
        $this->db->from('transaksi_kantin');
        $this->db->where('santri_id', $santri_id);
        $this->db->where('DATE(created_at)', date('Y-m-d'));
        $this->db->where('status', 'selesai');
        $query = $this->db->get();
        $result = $query->row();
        return $result->total_harga ?: 0;
    }

    // Function untuk get riwayat batas jajan
    public function getRiwayatBatasJajan($santri_id = null, $limit = 50) {
        $this->db->select('riwayat_batas_jajan.*, santri.nama as nama_santri, users.username as changed_by_name');
        $this->db->from('riwayat_batas_jajan');
        $this->db->join('santri', 'santri.id = riwayat_batas_jajan.santri_id');
        $this->db->join('users', 'users.id = riwayat_batas_jajan.changed_by', 'left');
        if ($santri_id) {
            $this->db->where('riwayat_batas_jajan.santri_id', $santri_id);
        }
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }

    public function process_transaction($tipe_pembeli, $pembeli_id, $kantin_id, $metode_pembayaran, $items) {
        $this->db->trans_start();

        try {
            $total_transaksi = 0;
            $transaksi_items = array();

            // Validasi pembeli
            if ($tipe_pembeli == 'Santri') {
                $santri = $this->db->get_where('santri', array('id' => $pembeli_id))->row();
                if (!$santri) {
                    throw new Exception('Santri tidak ditemukan');
                }
            } elseif ($tipe_pembeli == 'Ustadz' || $tipe_pembeli == 'Ustadzah') {
                $ustadz = $this->db->get_where('ustadz', array('id' => $pembeli_id))->row();
                if (!$ustadz) {
                    throw new Exception('Ustadz/Ustadzah tidak ditemukan dengan ID: ' . $pembeli_id);
                }
            } else {
                throw new Exception('Tipe pembeli tidak valid: ' . $tipe_pembeli);
            }

            // Proses setiap item
            foreach ($items as $item) {
                $menu = $this->db->get_where('menu_kantin', array('id' => $item['menu_id']))->row();
                if (!$menu) {
                    throw new Exception('Menu tidak ditemukan');
                }

                if ($menu->stok < $item['jumlah']) {
                    throw new Exception('Stok ' . $menu->nama_menu . ' tidak mencukupi');
                }

                $subtotal = $menu->harga_jual * $item['jumlah'];
                $total_transaksi += $subtotal;

                $transaksi_items[] = array(
                    'menu_id' => $item['menu_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $menu->harga_jual,
                    'harga_beli_satuan' => $menu->harga_beli,
                    'total_harga' => $subtotal
                );

                // Kurangi stok
                $this->db->set('stok', 'stok - ' . $item['jumlah'], FALSE);
                $this->db->where('id', $item['menu_id']);
                $this->db->update('menu_kantin');

                // Catat riwayat stok
                $this->db->insert('riwayat_stok', array(
                    'menu_id' => $item['menu_id'],
                    'jenis' => 'keluar',
                    'jumlah' => $item['jumlah'],
                    'stok_sebelum' => $menu->stok,
                    'stok_sesudah' => $menu->stok - $item['jumlah'],
                    'harga_beli' => $menu->harga_beli,
                    'total_harga' => $subtotal,
                    'keterangan' => 'Penjualan via POS',
                    'admin_id' => $this->session->userdata('user_id'),
                    'created_at' => date('Y-m-d H:i:s')
                ));
            }

            // Validasi batas harian untuk santri
            if ($tipe_pembeli == 'Santri') {
                $cek_batas = $this->cekBatasHarian($pembeli_id, $total_transaksi);
                if ($cek_batas['status'] == 'error') {
                    throw new Exception($cek_batas['message']);
                }
            }

            // Simpan transaksi
            if ($tipe_pembeli == 'Santri') {
                // Kurangi saldo_jajan jika metode pembayaran saldo_jajan
                if ($metode_pembayaran == 'saldo_jajan') {
                    // Validasi saldo cukup
                    $tabungan = $this->db->get_where('tabungan', ['santri_id' => $pembeli_id])->row();
                    if (!$tabungan) {
                        throw new Exception('Tabungan santri tidak ditemukan');
                    }
                    
                    if ($tabungan->saldo_jajan < $total_transaksi) {
                        throw new Exception('Saldo jajan tidak mencukupi');
                    }
                    
                    // Update saldo dengan metode yang konsisten
                    $new_saldo_jajan = $tabungan->saldo_jajan - $total_transaksi;
                    $this->db->where('santri_id', $pembeli_id);
                    $this->db->update('tabungan', [
                        'saldo_jajan' => $new_saldo_jajan,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                    
                    // TIDAK perlu catat transaksi penarikan di tabel transaksi
                    // karena sudah dicatat di tabel transaksi_kantin
                    // Ini mencegah double counting
                }
                
                // Simpan detail transaksi kantin untuk keperluan laporan dan stok
                foreach ($transaksi_items as $item) {
                    $this->db->insert('transaksi_kantin', array(
                        'santri_id' => $pembeli_id,
                        'menu_id' => $item['menu_id'],
                        'kantin_id' => $kantin_id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                        'harga_beli_satuan' => $item['harga_beli_satuan'],
                        'total_harga' => $item['total_harga'],
                        'metode_pembayaran' => $metode_pembayaran,
                        'status' => 'selesai',
                        'admin_id' => $this->session->userdata('user_id'),
                        'keterangan' => !empty($item['keterangan']) ? $item['keterangan'] : 'Tidak Ada Keterangan',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ));

                    // Debug: Log query untuk transaksi kantin
                }
            } elseif ($tipe_pembeli == 'Ustadz' || $tipe_pembeli == 'Ustadzah') {
                // Untuk ustadz, simpan dalam tabel transaksi_kantin dengan santri_id = NULL dan ustadz_id = pembeli_id
                foreach ($transaksi_items as $item) {
                    $insert_data = array(
                        'santri_id' => NULL, // NULL untuk ustadz
                        'ustadz_id' => $pembeli_id, // ID ustadz
                        'menu_id' => $item['menu_id'],
                        'kantin_id' => $kantin_id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                        'harga_beli_satuan' => $item['harga_beli_satuan'],
                        'total_harga' => $item['total_harga'],
                        'metode_pembayaran' => $metode_pembayaran,
                        'status' => 'selesai',
                        'admin_id' => $this->session->userdata('user_id'),
                        'keterangan' => 'Transaksi Ustadz/Ustadzah - ID: ' . $pembeli_id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                    
                    if (!$this->db->insert('transaksi_kantin', $insert_data)) {
                        $error = $this->db->error();
                        log_message('error', 'Database error: ' . json_encode($error));
                        throw new Exception('Database error: ' . $error['message']);
                    }
                    
                }
            } else {
                throw new Exception('Tipe pembeli tidak didukung: ' . $tipe_pembeli);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal memproses transaksi');
            }

            return array(
                'status' => 'success',
                'message' => 'Transaksi berhasil diproses',
                'total' => $total_transaksi
            );

        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Transaction failed: ' . $e->getMessage());
            return array(
                'status' => 'error',
                'message' => $e->getMessage()
            );
        }
    }

    public function get_kantin_by_id($kantin_id) {
        $this->db->where('id', $kantin_id);
        return $this->db->get('kantin')->row();
    }

    public function get_santri_by_gender($jenis_kelamin) {
        $this->db->where('jenis_kelamin', $jenis_kelamin);
        return $this->db->get('santri')->result();
    }

    public function get_saldo_santri($santri_id) {
        $this->db->select('saldo_jajan');
        $this->db->from('tabungan');
        $this->db->where('santri_id', $santri_id);
        $result = $this->db->get()->row();
        return $result ? $result->saldo_jajan : 0;
    }

    /**
     * Get santri by gender with saldo information
     */
    public function get_santri_by_gender_with_saldo($jenis_kelamin) {
        $this->db->select('santri.id, santri.nama, santri.nomor_induk as nis, "Santri" as tipe_pembeli, tabungan.saldo_jajan, santri.batas_jajan_harian');
        $this->db->from('santri');
        $this->db->join('tabungan', 'tabungan.santri_id = santri.id', 'left');
        $this->db->where('santri.jenis_kelamin', $jenis_kelamin);
        $this->db->order_by('santri.nama', 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get santri by ID
     */
    public function get_santri_by_id($santri_id) {
        $this->db->select('*');
        $this->db->from('santri');
        $this->db->where('id', $santri_id);
        // Hapus filter status karena kolom status tidak ada di tabel santri
        
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get riwayat transaksi kantin dengan pagination dan filter
     */
    public function get_riwayat_transaksi_kantin($limit = 20, $offset = 0, $search = '', $kantin_id = null) {
        $this->db->select('tk.*, mk.nama_menu, k.nama as nama_kantin, s.nama as nama_santri, u.nama as nama_ustadz, admin.username as admin_name');
        $this->db->from('transaksi_kantin tk');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id', 'left');
        $this->db->join('kantin k', 'k.id = tk.kantin_id', 'left');
        $this->db->join('santri s', 's.id = tk.santri_id', 'left');
        $this->db->join('ustadz u', 'u.id = tk.ustadz_id', 'left');
        $this->db->join('users admin', 'admin.id = tk.admin_id', 'left');
        
        // Filter soft delete - hanya tampilkan yang belum dihapus
        $this->db->where('tk.is_deleted', 0);
        
        // Filter kantin jika ada
        if ($kantin_id) {
            $this->db->where('tk.kantin_id', $kantin_id);
        }
        
        // Filter search
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('mk.nama_menu', $search);
            $this->db->or_like('s.nama', $search);
            $this->db->or_like('u.nama', $search);
            $this->db->or_like('k.nama', $search);
            $this->db->group_end();
        }
        
        $this->db->order_by('tk.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Count total riwayat transaksi kantin untuk pagination
     */
    public function count_riwayat_transaksi_kantin($search = '', $kantin_id = null) {
        $this->db->from('transaksi_kantin tk');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id', 'left');
        $this->db->join('kantin k', 'k.id = tk.kantin_id', 'left');
        $this->db->join('santri s', 's.id = tk.santri_id', 'left');
        $this->db->join('ustadz u', 'u.id = tk.ustadz_id', 'left');
        
        // Filter soft delete
        $this->db->where('tk.is_deleted', 0);
        
        // Filter kantin jika ada
        if ($kantin_id) {
            $this->db->where('tk.kantin_id', $kantin_id);
        }
        
        // Filter search
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('mk.nama_menu', $search);
            $this->db->or_like('s.nama', $search);
            $this->db->or_like('u.nama', $search);
            $this->db->or_like('k.nama', $search);
            $this->db->group_end();
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Soft delete transaksi kantin dengan rollback saldo
     */
    public function soft_delete_transaksi_kantin($transaksi_id, $reason = '') {
        $this->db->trans_start();
        
        try {
            // Ambil data transaksi
            $transaksi = $this->db->get_where('transaksi_kantin', array('id' => $transaksi_id, 'is_deleted' => 0))->row();
            if (!$transaksi) {
                throw new Exception('Transaksi tidak ditemukan atau sudah dihapus');
            }
            
            // Rollback saldo jika metode pembayaran saldo_jajan
            if ($transaksi->metode_pembayaran == 'saldo_jajan' && $transaksi->santri_id) {
                $this->rollback_saldo_jajan($transaksi->santri_id, $transaksi->total_harga);
            }
            
            // Rollback stok menu
            $this->rollback_stok_menu($transaksi->menu_id, $transaksi->jumlah);
            
            // Soft delete transaksi
            $this->db->where('id', $transaksi_id);
            $this->db->update('transaksi_kantin', array(
                'is_deleted' => 1,
                'deleted_at' => date('Y-m-d H:i:s'),
                'deleted_by' => $this->session->userdata('user_id'),
                'delete_reason' => $reason
            ));
            
            // Catat audit trail
            $this->db->insert('transaksi_kantin_audit', array(
                'transaksi_kantin_id' => $transaksi_id,
                'action' => 'soft_delete',
                'deleted_by' => $this->session->userdata('user_id'),
                'deleted_at' => date('Y-m-d H:i:s'),
                'reason' => $reason
            ));
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal menghapus transaksi');
            }
            
            return array('status' => 'success', 'message' => 'Transaksi berhasil dihapus');
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Soft delete failed: ' . $e->getMessage());
            return array('status' => 'error', 'message' => $e->getMessage());
        }
    }

    /**
     * Rollback saldo jajan santri
     */
    private function rollback_saldo_jajan($santri_id, $amount) {
        // Ambil saldo saat ini
        $tabungan = $this->db->get_where('tabungan', array('santri_id' => $santri_id))->row();
        if (!$tabungan) {
            throw new Exception('Tabungan santri tidak ditemukan');
        }
        
        // Tambahkan kembali saldo
        $new_saldo = $tabungan->saldo_jajan + $amount;
        $this->db->where('santri_id', $santri_id);
        $this->db->update('tabungan', array(
            'saldo_jajan' => $new_saldo,
            'updated_at' => date('Y-m-d H:i:s')
        ));
        
        // Catat transaksi rollback
        $this->db->insert('transaksi', array(
            'santri_id' => $santri_id,
            'admin_id' => $this->session->userdata('user_id'),
            'jenis' => 'hapus_via_tombol',
            'kategori' => 'jajan',
            'jumlah' => $amount,
            'keterangan' => 'Rollback saldo jajan - Transaksi dihapus',
            'created_at' => date('Y-m-d H:i:s')
        ));
    }

    /**
     * Rollback stok menu
     */
    private function rollback_stok_menu($menu_id, $jumlah) {
        // Ambil stok saat ini
        $menu = $this->db->get_where('menu_kantin', array('id' => $menu_id))->row();
        if (!$menu) {
            throw new Exception('Menu tidak ditemukan');
        }
        
        // Tambahkan kembali stok
        $new_stok = $menu->stok + $jumlah;
        $this->db->where('id', $menu_id);
        $this->db->update('menu_kantin', array('stok' => $new_stok));
        
        // Catat riwayat stok
        $this->db->insert('riwayat_stok', array(
            'menu_id' => $menu_id,
            'jenis' => 'masuk',
            'jumlah' => $jumlah,
            'stok_sebelum' => $menu->stok,
            'stok_sesudah' => $new_stok,
            'harga_beli' => $menu->harga_beli,
            'total_harga' => $menu->harga_jual * $jumlah,
            'keterangan' => 'Rollback stok - Transaksi dihapus',
            'admin_id' => $this->session->userdata('user_id'),
            'created_at' => date('Y-m-d H:i:s')
        ));
    }
}
