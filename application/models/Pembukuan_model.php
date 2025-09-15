<?php
class Pembukuan_model extends CI_Model {

    public function get_pembukuan() {
        $query = "
            SELECT * FROM (
                SELECT
                    'Pemasukan' as jenis,
                    t.jumlah,
                    t.keterangan,
                    t.created_at
                FROM transaksi t
                WHERE t.jenis = 'Pemasukan'

                UNION ALL

                SELECT
                    'Pengeluaran' as jenis,
                    tk.jumlah,
                    tk.keterangan,
                    tk.created_at
                FROM transaksi_kantin tk
            ) as pembukuan
            ORDER BY created_at DESC
        ";

        $result = $this->db->query($query);
        return $result->result();
    }
}
