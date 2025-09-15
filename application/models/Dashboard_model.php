<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {
    
    public function getStatistik() {
        $data = [];
        
        // Gunakan perhitungan yang sama dengan Laporan_model untuk konsistensi
        $tanggal = date('Y-m-d');
        
        // Ambil data summary harian yang sama dengan laporan
        $this->load->model('Laporan_model');
        $summary = $this->Laporan_model->get_summary_laporan_harian_kantin($tanggal);
        
        // Jumlah transaksi hari ini (transaksi unik seperti di laporan)
        $data['transaksi_hari_ini'] = $summary->total_transaksi ?? 0;
        
        // Pendapatan hari ini (sama dengan laporan)
        $data['pendapatan_hari_ini'] = $summary->total_pendapatan ?? 0;
        
        // Data saldo jajan dan tunai (sama dengan laporan)
        $data['total_saldo_jajan_hari_ini'] = $summary->total_saldo_jajan ?? 0;
        $data['total_tunai_hari_ini'] = $summary->total_tunai ?? 0;
        
        // Pendapatan bulan ini
        $this->db->select_sum('total_harga');
        $this->db->where('MONTH(created_at)', date('m'));
        $this->db->where('YEAR(created_at)', date('Y'));
        $this->db->where('status', 'selesai');
        $query = $this->db->get('transaksi_kantin');
        $data['pendapatan_bulan_ini'] = $query->row()->total_harga ?? 0;
        
        // Total santri
        $data['total_santri'] = $this->db->count_all('santri');
        
        // Total saldo tabungan
        $this->db->select_sum('saldo_tabungan');
        $query = $this->db->get('tabungan');
        $data['total_saldo_tabungan'] = $query->row()->saldo_tabungan ?? 0;
        
        // Total saldo jajan
        $this->db->select_sum('saldo_jajan');
        $query = $this->db->get('tabungan');
        $data['total_saldo_jajan'] = $query->row()->saldo_jajan ?? 0;
        
        // Menu tersedia
        $this->db->where('status', 'tersedia');
        $data['menu_tersedia'] = $this->db->count_all_results('menu_kantin');
        
        // Menu stok rendah
        $this->db->where('stok <=', 10);
        $this->db->where('status', 'tersedia');
        $data['menu_stok_rendah'] = $this->db->count_all_results('menu_kantin');
        
        return $data;
    }
    
    public function getMenuTersedia() {
        $this->db->where('status', 'tersedia');
        $this->db->order_by('stok', 'ASC');
        return $this->db->get('menu_kantin')->result();
    }
    
    public function getMenuStokRendah() {
        $this->db->where('stok <=', 10);
        $this->db->where('status', 'tersedia');
        $this->db->order_by('stok', 'ASC');
        $this->db->limit(10); // Batasi maksimal 10 entri untuk tabel
        return $this->db->get('menu_kantin')->result();
    }
    
    public function getTransaksiTerbaru($limit = 10) {
        $this->db->select('tk.*, s.nama as nama_santri, mk.nama_menu');
        $this->db->from('transaksi_kantin tk');
        $this->db->join('santri s', 's.id = tk.santri_id', 'left');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id', 'left');
        $this->db->where('tk.status', 'selesai');
        $this->db->order_by('tk.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
    
    public function getGrafikPendapatanHarian($hari = 7) {
        $this->db->select('DATE(created_at) as tanggal, SUM(total_harga) as total');
        $this->db->from('transaksi_kantin');
        $this->db->where('status', 'selesai');
        $this->db->where('created_at >=', date('Y-m-d', strtotime("-{$hari} days")));
        $this->db->group_by('DATE(created_at)');
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get()->result();
    }
    
    public function getTopMenuTerjual($limit = 5) {
        $this->db->select('mk.nama_menu, SUM(tk.jumlah) as total_terjual, SUM(tk.total_harga) as total_pendapatan');
        $this->db->from('transaksi_kantin tk');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id');
        $this->db->where('tk.status', 'selesai');
        $this->db->where('DATE(tk.created_at)', date('Y-m-d'));
        $this->db->group_by('tk.menu_id, mk.nama_menu');
        $this->db->order_by('total_terjual', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
    
    public function getStatistikPembayaran() {
        // Gunakan data yang sama dengan laporan untuk konsistensi
        $tanggal = date('Y-m-d');
        $this->load->model('Laporan_model');
        $summary = $this->Laporan_model->get_summary_laporan_harian_kantin($tanggal);
        
        // Hitung jumlah transaksi per metode pembayaran
        $this->db->select('
            COUNT(CASE WHEN metode_pembayaran = "saldo_jajan" THEN 1 END) as jumlah_saldo_jajan,
            COUNT(CASE WHEN metode_pembayaran = "tunai" THEN 1 END) as jumlah_tunai
        ');
        $this->db->from('transaksi_kantin');
        $this->db->where('DATE(created_at)', $tanggal);
        $this->db->where('status', 'selesai');
        $counts = $this->db->get()->row();
        
        return (object) [
            'total_saldo_jajan' => $summary->total_saldo_jajan ?? 0,
            'total_tunai' => $summary->total_tunai ?? 0,
            'jumlah_saldo_jajan' => $counts->jumlah_saldo_jajan ?? 0,
            'jumlah_tunai' => $counts->jumlah_tunai ?? 0
        ];
    }

    /**
     * Get transaksi terbaru untuk DataTables
     */
    public function get_transaksi_terbaru_datatables($limit = 10, $offset = 0, $search = '', $order_column = 'tk.created_at', $order_dir = 'DESC') {
        $this->db->select('tk.*, s.nama as nama_santri, mk.nama_menu');
        $this->db->from('transaksi_kantin tk');
        $this->db->join('santri s', 's.id = tk.santri_id', 'left');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id', 'left');
        $this->db->where('tk.status', 'selesai');

        // Search functionality
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.nama', $search);
            $this->db->or_like('mk.nama_menu', $search);
            $this->db->or_like('tk.metode_pembayaran', $search);
            $this->db->group_end();
        }

        // Order by
        $this->db->order_by($order_column, $order_dir);
        
        // Limit and offset
        $this->db->limit($limit, $offset);
        
        return $this->db->get()->result();
    }

    /**
     * Count total transaksi terbaru
     */
    public function count_transaksi_terbaru($search = '') {
        $this->db->from('transaksi_kantin tk');
        $this->db->join('santri s', 's.id = tk.santri_id', 'left');
        $this->db->join('menu_kantin mk', 'mk.id = tk.menu_id', 'left');
        $this->db->where('tk.status', 'selesai');

        // Search functionality
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.nama', $search);
            $this->db->or_like('mk.nama_menu', $search);
            $this->db->or_like('tk.metode_pembayaran', $search);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    /**
     * Get pendapatan kantin putra hari ini
     */
    public function getPendapatanKantinPutra() {
        $tanggal = date('Y-m-d');
        
        $this->db->select_sum('total_harga');
        $this->db->from('transaksi_kantin');
        $this->db->where('DATE(created_at)', $tanggal);
        $this->db->where('status', 'selesai');
        $this->db->where('kantin_id', 5); // Kantin Putra ID = 5
        
        $query = $this->db->get();
        return $query->row()->total_harga ?? 0;
    }

    /**
     * Get pendapatan kantin putri hari ini
     */
    public function getPendapatanKantinPutri() {
        $tanggal = date('Y-m-d');
        
        $this->db->select_sum('total_harga');
        $this->db->from('transaksi_kantin');
        $this->db->where('DATE(created_at)', $tanggal);
        $this->db->where('status', 'selesai');
        $this->db->where('kantin_id', 6); // Kantin Putri ID = 6
        
        $query = $this->db->get();
        return $query->row()->total_harga ?? 0;
    }
}
