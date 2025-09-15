<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    // Laporan Harian Kantin - Grouped by transaction (santri + ustadz)
    public function get_laporan_harian_kantin($tanggal, $kantin_id = null) {
        $sql = "SELECT
            transaksi_id,
            created_at,
            nama_pembeli,
            nama_kantin,
            metode_pembayaran,
            items,
            total_transaksi,
            jumlah_item,
            tipe_pembeli,
            status,
            laba_transaksi
        FROM (
            -- Query untuk transaksi santri
            SELECT
                CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                tk.created_at,
                s.nama as nama_pembeli,
                k.nama as nama_kantin,
                tk.metode_pembayaran,
                GROUP_CONCAT(CONCAT(mk.nama_menu, ' (', tk.jumlah, ')') SEPARATOR ' • ') as items,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                'Santri' as tipe_pembeli,
                tk.status,
                SUM((tk.harga_satuan - tk.harga_beli_satuan) * tk.jumlah) as laba_transaksi
            FROM transaksi_kantin tk
            LEFT JOIN santri s ON s.id = tk.santri_id
            LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id
            LEFT JOIN kantin k ON k.id = tk.kantin_id
            WHERE DATE(tk.created_at) = ? AND tk.status = 'selesai' AND tk.santri_id IS NOT NULL";

        $params = array($tanggal);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.santri_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran, s.nama, k.nama

            UNION ALL

            -- Query untuk transaksi ustadz (dari transaksi_kantin dengan ustadz_id)
            SELECT
                CONCAT(tk.ustadz_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                tk.created_at,
                u.nama as nama_pembeli,
                k.nama as nama_kantin,
                tk.metode_pembayaran,
                GROUP_CONCAT(CONCAT(mk.nama_menu, ' (', tk.jumlah, ')') SEPARATOR ' • ') as items,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                'Ustadz' as tipe_pembeli,
                tk.status,
                SUM((tk.harga_satuan - tk.harga_beli_satuan) * tk.jumlah) as laba_transaksi
            FROM transaksi_kantin tk
            LEFT JOIN ustadz u ON u.id = tk.ustadz_id
            LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id
            LEFT JOIN kantin k ON k.id = tk.kantin_id
            WHERE DATE(tk.created_at) = ? AND tk.status = 'selesai' AND tk.ustadz_id IS NOT NULL";

        $params[] = $tanggal;

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.ustadz_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran, u.nama, k.nama
        ) as combined_transaksi
        ORDER BY created_at DESC";

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Summary Laporan Harian Kantin
    public function get_summary_laporan_harian_kantin($tanggal, $kantin_id = null) {
        $sql = "SELECT
            COUNT(DISTINCT transaksi_id) as total_transaksi,
            SUM(total_transaksi) as total_pendapatan,
            SUM(jumlah_item) as total_item_terjual,
            SUM(CASE WHEN metode_pembayaran = 'saldo_jajan' THEN total_transaksi ELSE 0 END) as total_saldo_jajan,
            SUM(CASE WHEN metode_pembayaran = 'tunai' THEN total_transaksi ELSE 0 END) as total_tunai
        FROM (
            -- Query untuk transaksi santri
            SELECT
                CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                tk.metode_pembayaran
            FROM transaksi_kantin tk
            WHERE DATE(tk.created_at) = ? AND tk.status = 'selesai'";

        $params = array($tanggal);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.santri_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran

            UNION ALL

            -- Query untuk transaksi ustadz
            SELECT
                CONCAT(tk.ustadz_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                tk.metode_pembayaran
            FROM transaksi_kantin tk
            WHERE DATE(tk.created_at) = ? AND tk.status = 'selesai' AND tk.ustadz_id IS NOT NULL";

        $params[] = $tanggal;

        if ($kantin_id) {
            // Untuk ustadz, kita tidak filter berdasarkan kantin_id
        }

        $sql .= " GROUP BY tk.ustadz_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran
        ) as combined_summary";

        $query = $this->db->query($sql, $params);
        $result = $query->row();

        return $result;
    }

    // Top Menu Terjual
    public function get_top_menu_terjual($tanggal_awal, $tanggal_akhir = null, $kantin_id = null, $limit = 5) {
        // Handle both single date and date range
        if ($tanggal_akhir === null) {
            $tanggal_akhir = $tanggal_awal;
        }

        $sql = "SELECT
            mk.nama_menu,
            mk.kategori,
            mk.harga as harga_satuan,
            SUM(tk.jumlah) as total_terjual,
            SUM(tk.total_harga) as total_pendapatan
        FROM transaksi_kantin tk
        LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id
        WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY mk.id, mk.nama_menu, mk.kategori, mk.harga
                  ORDER BY total_terjual DESC
                  LIMIT ?";

        $params[] = $limit;

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Grafik Transaksi Per Jam
    public function get_grafik_transaksi_per_jam($tanggal_awal, $tanggal_akhir = null, $kantin_id = null) {
        // Handle both single date and date range
        if ($tanggal_akhir === null) {
            $tanggal_akhir = $tanggal_awal;
        }

        $sql = "SELECT
            HOUR(tk.created_at) as jam,
            COUNT(DISTINCT CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran)) as jumlah_transaksi,
            SUM(tk.total_harga) as total_pendapatan
        FROM transaksi_kantin tk
        WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY HOUR(tk.created_at)
                  ORDER BY jam";

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Laporan Bulanan Kantin - Grouped by transaction (santri + ustadz)
    public function get_laporan_bulanan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id = null) {
        $sql = "SELECT
            transaksi_id,
            created_at,
            nama_pembeli,
            nama_kantin,
            metode_pembayaran,
            items,
            total_transaksi,
            jumlah_item,
            tipe_pembeli
        FROM (
            -- Query untuk transaksi santri
            SELECT
                CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                tk.created_at,
                s.nama as nama_pembeli,
                k.nama as nama_kantin,
                tk.metode_pembayaran,
                GROUP_CONCAT(CONCAT(mk.nama_menu, ' (', tk.jumlah, ')') SEPARATOR ' • ') as items,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                'Santri' as tipe_pembeli
            FROM transaksi_kantin tk
            LEFT JOIN santri s ON s.id = tk.santri_id
            LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id
            LEFT JOIN kantin k ON k.id = tk.kantin_id
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.santri_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran, s.nama, k.nama

            UNION ALL

            -- Query untuk transaksi ustadz
            SELECT
                CONCAT(tk.ustadz_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                tk.created_at,
                u.nama as nama_pembeli,
                'Kantin Ustadz' as nama_kantin,
                tk.metode_pembayaran,
                GROUP_CONCAT(CONCAT(mk.nama_menu, ' (', tk.jumlah, ')') SEPARATOR ' • ') as items,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                'Ustadz' as tipe_pembeli
            FROM transaksi_kantin tk
            LEFT JOIN ustadz u ON u.id = tk.ustadz_id
            LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai' AND tk.ustadz_id IS NOT NULL";

        $params[] = $tanggal_awal;
        $params[] = $tanggal_akhir;

        if ($kantin_id) {
            // Untuk ustadz, kita tidak filter berdasarkan kantin_id
        }

        $sql .= " GROUP BY tk.ustadz_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran, u.nama
        ) as combined_transaksi
        ORDER BY created_at DESC";

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Summary Laporan Bulanan Kantin
    public function get_summary_bulanan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id = null) {
        $sql = "SELECT
            COUNT(DISTINCT transaksi_id) as total_transaksi,
            SUM(total_transaksi) as total_pendapatan,
            SUM(jumlah_item) as total_item_terjual,
            SUM(CASE WHEN metode_pembayaran = 'saldo_jajan' THEN total_transaksi ELSE 0 END) as total_saldo_jajan,
            SUM(CASE WHEN metode_pembayaran = 'tunai' THEN total_transaksi ELSE 0 END) as total_tunai
        FROM (
            -- Query untuk transaksi santri
            SELECT
                CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                tk.metode_pembayaran
            FROM transaksi_kantin tk
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.santri_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran

            UNION ALL

            -- Query untuk transaksi ustadz
            SELECT
                CONCAT(tk.ustadz_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                tk.metode_pembayaran
            FROM transaksi_kantin tk
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai' AND tk.ustadz_id IS NOT NULL";

        $params[] = $tanggal_awal;
        $params[] = $tanggal_akhir;

        if ($kantin_id) {
            // Untuk ustadz, kita tidak filter berdasarkan kantin_id
        }

        $sql .= " GROUP BY tk.ustadz_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran
        ) as combined_summary";

        $query = $this->db->query($sql, $params);
        $result = $query->row();

        return $result;
    }

    // Laporan Mingguan Kantin - Grouped by transaction (santri + ustadz)
    public function get_laporan_mingguan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id = null) {
        $sql = "SELECT
            transaksi_id,
            created_at,
            nama_pembeli,
            nama_kantin,
            metode_pembayaran,
            items,
            total_transaksi,
            jumlah_item,
            tipe_pembeli
        FROM (
            -- Query untuk transaksi santri
            SELECT
                CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                tk.created_at,
                s.nama as nama_pembeli,
                k.nama as nama_kantin,
                tk.metode_pembayaran,
                GROUP_CONCAT(CONCAT(mk.nama_menu, ' (', tk.jumlah, ')') SEPARATOR ' • ') as items,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                'Santri' as tipe_pembeli
            FROM transaksi_kantin tk
            LEFT JOIN santri s ON s.id = tk.santri_id
            LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id
            LEFT JOIN kantin k ON k.id = tk.kantin_id
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.santri_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran, s.nama, k.nama

            UNION ALL

            -- Query untuk transaksi ustadz
            SELECT
                CONCAT(tk.ustadz_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                tk.created_at,
                u.nama as nama_pembeli,
                'Kantin Ustadz' as nama_kantin,
                tk.metode_pembayaran,
                GROUP_CONCAT(CONCAT(mk.nama_menu, ' (', tk.jumlah, ')') SEPARATOR ' • ') as items,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                'Ustadz' as tipe_pembeli
            FROM transaksi_kantin tk
            LEFT JOIN ustadz u ON u.id = tk.ustadz_id
            LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai' AND tk.ustadz_id IS NOT NULL";

        $params[] = $tanggal_awal;
        $params[] = $tanggal_akhir;

        if ($kantin_id) {
            // Untuk ustadz, kita tidak filter berdasarkan kantin_id
        }

        $sql .= " GROUP BY tk.ustadz_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran, u.nama
        ) as combined_transaksi
        ORDER BY created_at DESC";

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Summary Laporan Mingguan Kantin
    public function get_summary_mingguan_kantin($tanggal_awal, $tanggal_akhir, $kantin_id = null) {
        $sql = "SELECT
            COUNT(DISTINCT transaksi_id) as total_transaksi,
            SUM(total_transaksi) as total_pendapatan,
            SUM(jumlah_item) as total_item_terjual,
            SUM(CASE WHEN metode_pembayaran = 'saldo_jajan' THEN total_transaksi ELSE 0 END) as total_saldo_jajan,
            SUM(CASE WHEN metode_pembayaran = 'tunai' THEN total_transaksi ELSE 0 END) as total_tunai
        FROM (
            -- Query untuk transaksi santri
            SELECT
                CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                tk.metode_pembayaran
            FROM transaksi_kantin tk
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.santri_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran

            UNION ALL

            -- Query untuk transaksi ustadz
            SELECT
                CONCAT(tk.ustadz_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                SUM(tk.total_harga) as total_transaksi,
                COUNT(tk.id) as jumlah_item,
                tk.metode_pembayaran
            FROM transaksi_kantin tk
            WHERE DATE(tk.created_at) BETWEEN ? AND ? AND tk.status = 'selesai' AND tk.ustadz_id IS NOT NULL";

        $params[] = $tanggal_awal;
        $params[] = $tanggal_akhir;

        if ($kantin_id) {
            // Untuk ustadz, kita tidak filter berdasarkan kantin_id
        }

        $sql .= " GROUP BY tk.ustadz_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran
        ) as combined_summary";

        $query = $this->db->query($sql, $params);
        $result = $query->row();

        return $result;
    }

    // Mendapatkan daftar kantin
    public function get_daftar_kantin() {
        $query = $this->db->get('kantin');
        return $query->result();
    }

    // Laporan Keuangan Mingguan - Laba Kantin
    public function get_laba_kantin_mingguan($tanggal_awal, $tanggal_akhir, $kantin_id = null) {
        $sql = "SELECT
            SUM(CASE WHEN mk.pemilik = 'Kantin' THEN (tk.harga_satuan * tk.jumlah) ELSE 0 END) as penjualan_bersih,
            SUM(CASE WHEN mk.pemilik = 'Kantin' THEN (tk.harga_beli_satuan * tk.jumlah) ELSE 0 END) as harga_pokok
        FROM menu_kantin mk
        LEFT JOIN transaksi_kantin tk ON tk.menu_id = mk.id
        WHERE DATE(tk.created_at) BETWEEN ? AND ? 
        AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $query = $this->db->query($sql, $params);
        $result = $query->row();
        
        if ($result) {
            $result->laba_bersih = ($result->penjualan_bersih ?? 0) - ($result->harga_pokok ?? 0);
        }
        
        return $result;
    }

    // Laporan Keuangan Mingguan - Laba Konsinyasi
    public function get_laba_konsinyasi_mingguan($tanggal_awal, $tanggal_akhir, $kantin_id = null) {
        $sql = "SELECT
            SUM(CASE WHEN mk.pemilik != 'Kantin' THEN (tk.harga_satuan * tk.jumlah) ELSE 0 END) as penjualan_bersih,
            SUM(CASE WHEN mk.pemilik != 'Kantin' THEN (tk.harga_beli_satuan * tk.jumlah) ELSE 0 END) as pembayaran_konsinyee
        FROM menu_kantin mk
        LEFT JOIN transaksi_kantin tk ON tk.menu_id = mk.id
        WHERE DATE(tk.created_at) BETWEEN ? AND ? 
        AND tk.status = 'selesai'";

        $params = array($tanggal_awal, $tanggal_akhir);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $query = $this->db->query($sql, $params);
        $result = $query->row();
        
        if ($result) {
            $result->laba_bersih = ($result->penjualan_bersih ?? 0) - ($result->pembayaran_konsinyee ?? 0);
        }
        
        return $result;
    }

    // Laporan Keuangan Mingguan - Total Laba
    public function get_total_laba_mingguan($tanggal_awal, $tanggal_akhir, $kantin_id = null) {
        $laba_kantin = $this->get_laba_kantin_mingguan($tanggal_awal, $tanggal_akhir, $kantin_id);
        $laba_konsinyasi = $this->get_laba_konsinyasi_mingguan($tanggal_awal, $tanggal_akhir, $kantin_id);
        
        $total_laba = ($laba_kantin->laba_bersih ?? 0) + ($laba_konsinyasi->laba_bersih ?? 0);
        
        return (object) array(
            'laba_kantin' => $laba_kantin,
            'laba_konsinyasi' => $laba_konsinyasi,
            'total_laba' => $total_laba
        );
    }

    // Laba Kantin Mingguan per Kantin (Putra/Putri)
    public function get_laba_kantin_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, $kantin_id) {
        $sql = "SELECT
            SUM(CASE WHEN mk.pemilik = 'Kantin' THEN (tk.harga_satuan * tk.jumlah) ELSE 0 END) as penjualan_bersih,
            SUM(CASE WHEN mk.pemilik = 'Kantin' THEN (tk.harga_beli_satuan * tk.jumlah) ELSE 0 END) as harga_pokok
        FROM menu_kantin mk
        LEFT JOIN transaksi_kantin tk ON tk.menu_id = mk.id
        WHERE DATE(tk.created_at) BETWEEN ? AND ? 
        AND tk.status = 'selesai'
        AND tk.kantin_id = ?";

        $params = array($tanggal_awal, $tanggal_akhir, $kantin_id);

        $query = $this->db->query($sql, $params);
        $result = $query->row();
        
        if ($result) {
            $result->laba_bersih = ($result->penjualan_bersih ?? 0) - ($result->harga_pokok ?? 0);
        }
        
        return $result;
    }

    // Laba Konsinyasi Mingguan per Kantin (Putra/Putri)
    public function get_laba_konsinyasi_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, $kantin_id) {
        $sql = "SELECT
            SUM(CASE WHEN mk.pemilik != 'Kantin' THEN (tk.harga_satuan * tk.jumlah) ELSE 0 END) as penjualan_bersih,
            SUM(CASE WHEN mk.pemilik != 'Kantin' THEN (tk.harga_beli_satuan * tk.jumlah) ELSE 0 END) as pembayaran_konsinyee
        FROM menu_kantin mk
        LEFT JOIN transaksi_kantin tk ON tk.menu_id = mk.id
        WHERE DATE(tk.created_at) BETWEEN ? AND ? 
        AND tk.status = 'selesai'
        AND tk.kantin_id = ?";

        $params = array($tanggal_awal, $tanggal_akhir, $kantin_id);

        $query = $this->db->query($sql, $params);
        $result = $query->row();
        
        if ($result) {
            $result->laba_bersih = ($result->penjualan_bersih ?? 0) - ($result->pembayaran_konsinyee ?? 0);
        }
        
        return $result;
    }

    // Total Laba Mingguan per Kantin (Putra/Putri)
    public function get_total_laba_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, $kantin_id) {
        $laba_kantin = $this->get_laba_kantin_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, $kantin_id);
        $laba_konsinyasi = $this->get_laba_konsinyasi_mingguan_per_kantin($tanggal_awal, $tanggal_akhir, $kantin_id);
        
        $total_laba = ($laba_kantin->laba_bersih ?? 0) + ($laba_konsinyasi->laba_bersih ?? 0);
        
        return (object) array(
            'laba_kantin' => $laba_kantin,
            'laba_konsinyasi' => $laba_konsinyasi,
            'total_laba' => $total_laba
        );
    }

    // Laba Harian per Kantin
    public function get_laba_harian_per_kantin($tanggal, $kantin_id = null) {
        $sql = "SELECT
            SUM(CASE WHEN mk.pemilik = 'Kantin' THEN (tk.harga_satuan * tk.jumlah) ELSE 0 END) as penjualan_bersih,
            SUM(CASE WHEN mk.pemilik = 'Kantin' THEN (tk.harga_beli_satuan * tk.jumlah) ELSE 0 END) as harga_pokok,
            SUM(CASE WHEN mk.pemilik != 'Kantin' THEN (tk.harga_satuan * tk.jumlah) ELSE 0 END) as penjualan_konsinyasi,
            SUM(CASE WHEN mk.pemilik != 'Kantin' THEN (tk.harga_beli_satuan * tk.jumlah) ELSE 0 END) as pembayaran_konsinyee
        FROM menu_kantin mk
        LEFT JOIN transaksi_kantin tk ON tk.menu_id = mk.id
        WHERE DATE(tk.created_at) = ? 
        AND tk.status = 'selesai'";

        $params = array($tanggal);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $query = $this->db->query($sql, $params);
        $result = $query->row();
        
        if ($result) {
            $laba_kantin = ($result->penjualan_bersih ?? 0) - ($result->harga_pokok ?? 0);
            $laba_konsinyasi = ($result->penjualan_konsinyasi ?? 0) - ($result->pembayaran_konsinyee ?? 0);
            $result->total_laba = $laba_kantin + $laba_konsinyasi;
        }
        
        return $result;
    }

    // Pembeli Aktif Harian
    public function get_pembeli_aktif_harian($tanggal, $kantin_id = null) {
        $sql = "SELECT
            nama_pembeli,
            tipe_pembeli,
            nama_kantin,
            COUNT(*) as total_transaksi,
            SUM(total_transaksi) as total_belanja
        FROM (
            -- Query untuk transaksi SANTRI
            SELECT
                s.nama as nama_pembeli,
                'Santri' as tipe_pembeli,
                k.nama as nama_kantin,
                SUM(tk.total_harga) as total_transaksi
            FROM transaksi_kantin tk
            LEFT JOIN santri s ON s.id = tk.santri_id
            LEFT JOIN kantin k ON k.id = tk.kantin_id
            WHERE DATE(tk.created_at) = ? AND tk.status = 'selesai' AND tk.santri_id IS NOT NULL";

        $params = array($tanggal);

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.santri_id, s.nama, k.nama

            UNION ALL

            -- Query untuk transaksi USTADZ
            SELECT
                u.nama as nama_pembeli,
                'Ustadz' as tipe_pembeli,
                COALESCE(k.nama, 'Kantin Ustadz') as nama_kantin,
                SUM(tk.total_harga) as total_transaksi
            FROM transaksi_kantin tk
            LEFT JOIN ustadz u ON u.id = tk.ustadz_id
            LEFT JOIN kantin k ON k.id = tk.kantin_id
            WHERE DATE(tk.created_at) = ? AND tk.status = 'selesai' AND tk.ustadz_id IS NOT NULL";

        $params[] = $tanggal;

        if ($kantin_id) {
            $sql .= " AND tk.kantin_id = ?";
            $params[] = $kantin_id;
        }

        $sql .= " GROUP BY tk.ustadz_id, u.nama, k.nama
        ) as combined_pembeli
        GROUP BY nama_pembeli, tipe_pembeli, nama_kantin
        ORDER BY total_transaksi DESC, total_belanja DESC
        LIMIT 10";

        $query = $this->db->query($sql, $params);
        return $query->result();
    }

    // Summary per Kantin Harian
    public function get_summary_kantin_harian($tanggal, $kantin_id) {
        $sql = "SELECT
            COUNT(DISTINCT transaksi_id) as total_transaksi,
            SUM(total_transaksi) as total_pendapatan
        FROM (
            SELECT
                CONCAT(tk.santri_id, '_', DATE(tk.created_at), '_', tk.created_at, '_', tk.metode_pembayaran) as transaksi_id,
                SUM(tk.total_harga) as total_transaksi
            FROM transaksi_kantin tk
            WHERE DATE(tk.created_at) = ? 
            AND tk.status = 'selesai'
            AND tk.kantin_id = ?
            GROUP BY tk.santri_id, DATE(tk.created_at), tk.created_at, tk.metode_pembayaran
        ) as transaksi_grouped";

        $params = array($tanggal, $kantin_id);

        $query = $this->db->query($sql, $params);
        return $query->row();
    }

    // Method untuk laporan bulanan - gabungan semua kantin
    public function get_total_laba_bulanan($tanggal_awal, $tanggal_akhir) {
        $sql = "
            SELECT 
                -- Data Kantin (Pemilik = 'Kantin')
                (SELECT COALESCE(SUM(tk.total_harga), 0) 
                 FROM transaksi_kantin tk 
                 LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id 
                 WHERE DATE(tk.created_at) BETWEEN ? AND ? 
                 AND tk.status = 'selesai' 
                 AND mk.pemilik = 'Kantin') as penjualan_bersih_kantin,
                
                (SELECT COALESCE(SUM((tk.harga_beli_satuan * tk.jumlah)), 0) 
                 FROM transaksi_kantin tk 
                 LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id 
                 WHERE DATE(tk.created_at) BETWEEN ? AND ? 
                 AND tk.status = 'selesai' 
                 AND mk.pemilik = 'Kantin') as harga_pokok_kantin,
                
                -- Data Konsinyasi (Pemilik != 'Kantin')
                (SELECT COALESCE(SUM(tk.total_harga), 0) 
                 FROM transaksi_kantin tk 
                 LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id 
                 WHERE DATE(tk.created_at) BETWEEN ? AND ? 
                 AND tk.status = 'selesai' 
                 AND mk.pemilik != 'Kantin') as penjualan_bersih_konsinyasi,
                
                (SELECT COALESCE(SUM((tk.harga_beli_satuan * tk.jumlah)), 0) 
                 FROM transaksi_kantin tk 
                 LEFT JOIN menu_kantin mk ON mk.id = tk.menu_id 
                 WHERE DATE(tk.created_at) BETWEEN ? AND ? 
                 AND tk.status = 'selesai' 
                 AND mk.pemilik != 'Kantin') as harga_pokok_konsinyasi
        ";
        
        $params = array($tanggal_awal, $tanggal_akhir, $tanggal_awal, $tanggal_akhir, $tanggal_awal, $tanggal_akhir, $tanggal_awal, $tanggal_akhir);
        $query = $this->db->query($sql, $params);
        $result = $query->row();
        
        // Hitung laba bersih
        $laba_kantin = $result->penjualan_bersih_kantin - $result->harga_pokok_kantin;
        $laba_konsinyasi = $result->penjualan_bersih_konsinyasi - $result->harga_pokok_konsinyasi;
        $total_laba = $laba_kantin + $laba_konsinyasi;
        
        return (object) array(
            'laba_kantin' => (object) array(
                'penjualan_bersih' => $result->penjualan_bersih_kantin,
                'harga_pokok' => $result->harga_pokok_kantin,
                'laba_bersih' => $laba_kantin
            ),
            'laba_konsinyasi' => (object) array(
                'penjualan_bersih' => $result->penjualan_bersih_konsinyasi,
                'pembayaran_konsinyee' => $result->harga_pokok_konsinyasi,
                'laba_bersih' => $laba_konsinyasi
            ),
            'total_laba' => $total_laba
        );
    }
}
