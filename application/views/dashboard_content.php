<!-- Row 1 - Pendapatan Kantin Putra & Putri (Paling Atas) -->
<div class="row">
  <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?php echo format_rupiah($pendapatan_kantin_putra ?? 0); ?></h3>
        <p>Pendapatan Kantin Putra Hari Iniwoi</p>
      </div>
      <div class="icon">
        <i class="ion ion-male"></i>
      </div>
      <a href="<?php echo base_url('laporan/harian?kantin_id=5'); ?>" class="small-box-footer">Lihat Laporan Putra <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-pink" style="background-color: #e91e63 !important;">
      <div class="inner">
        <h3><?php echo format_rupiah($pendapatan_kantin_putri ?? 0); ?></h3>
        <p>Pendapatan Kantin Putri Hari Ini</p>
      </div>
      <div class="icon">
        <i class="ion ion-female"></i>
      </div>
      <a href="<?php echo base_url('laporan/harian?kantin_id=6'); ?>" class="small-box-footer">Lihat Laporan Putri <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<!-- Row 2 - Small boxes (Stat box) -->
<div class="row">
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?php echo $transaksi_hari_ini ?? 0; ?></h3>
        <p>
          <?php if (is_operator_putra()): ?>
            Transaksi Kantin Putra Hari Ini
          <?php elseif (is_operator_putri()): ?>
            Transaksi Kantin Putri Hari Ini
          <?php else: ?>
            Transaksi Hari Ini
          <?php endif; ?>
        </p>
        </small>
      </div>
      <div class="icon">
        <i class="ion ion-bag"></i>
      </div>
      <a href="<?php echo base_url('kantin/pos'); ?>" class="small-box-footer">
        <?php if (is_operator_putra()): ?>
          POS Kantin Putra
        <?php elseif (is_operator_putri()): ?>
          POS Kantin Putri
        <?php else: ?>
          POS Kantin
        <?php endif; ?>
        <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-success">
      <div class="inner">
        <h3><?php echo format_rupiah($pendapatan_hari_ini ?? 0); ?></h3>
        <p>Pendapatan Hari Ini</p>
      </div>
      <div class="icon">
        <i class="ion ion-stats-bars"></i>
      </div>
      <a href="<?php echo base_url('laporan/harian'); ?>" class="small-box-footer">Lihat Laporan <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3><?php echo $total_santri ?? 0; ?></h3>
        <p>
          <?php if (is_operator_putra()): ?>
            Total Santri Putra
          <?php elseif (is_operator_putri()): ?>
            Total Santri Putri
          <?php else: ?>
            Total Santri
          <?php endif; ?>
        </p>
      </div>
      <div class="icon">
        <i class="ion ion-person-add"></i>
      </div>
      <a href="<?php echo base_url('santri'); ?>" class="small-box-footer">
        <?php if (is_operator_putra()): ?>
          Kelola Santri Putra
        <?php elseif (is_operator_putri()): ?>
          Kelola Santri Putri
        <?php else: ?>
          Kelola Santri
        <?php endif; ?>
        <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3><?php echo count($menu_stok_rendah ?? []); ?></h3>
        <p>
          <?php if (is_operator_putra()): ?>
            Menu Stok Rendah Putra
          <?php elseif (is_operator_putri()): ?>
            Menu Stok Rendah Putri
          <?php else: ?>
            Menu Stok Rendah
          <?php endif; ?>
        </p>
      </div>
      <div class="icon">
        <i class="ion ion-alert"></i>
      </div>
      <a href="<?php echo base_url('kantin/stok'); ?>" class="small-box-footer">
        <?php if (is_operator_putra()): ?>
          Kelola Stok Putra
        <?php elseif (is_operator_putri()): ?>
          Kelola Stok Putri
        <?php else: ?>
          Kelola Stok
        <?php endif; ?>
        <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
</div>

<!-- Row 3 - Additional Stats -->
<div class="row">
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-primary">
      <div class="inner">
        <h3><?php echo format_rupiah($total_saldo_tabungan ?? 0); ?></h3>
        <p>Total Saldo Tabungan</p>
      </div>
      <div class="icon">
        <i class="ion ion-cash"></i>
      </div>
      <a href="<?php echo base_url('tabungan'); ?>" class="small-box-footer">Kelola Tabungan <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-secondary">
      <div class="inner">
        <h3><?php echo format_rupiah($total_saldo_jajan ?? 0); ?></h3>
        <p>Total Saldo Jajan</p>
      </div>
      <div class="icon">
        <i class="ion ion-card"></i>
      </div>
      <a href="<?php echo base_url('tabungan'); ?>" class="small-box-footer">Kelola Tabungan <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-dark">
      <div class="inner">
        <h3><?php echo format_rupiah($pendapatan_bulan_ini ?? 0); ?></h3>
        <p>Pendapatan Bulan Ini</p>
      </div>
      <div class="icon">
        <i class="ion ion-trending-up"></i>
      </div>
      <a href="<?php echo base_url('laporan/bulanan'); ?>" class="small-box-footer">Lihat Laporan <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
    <div class="small-box bg-light">
      <div class="inner">
        <h3><?php echo $menu_tersedia ?? 0; ?></h3>
        <p>Menu Tersedia</p>
      </div>
      <div class="icon">
        <i class="ion ion-pie-graph"></i>
      </div>
      <a href="<?php echo base_url('kantin/menu'); ?>" class="small-box-footer">Kelola Menu <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<!-- Main Content Row -->
<div class="row">
  <!-- Transaksi Terbaru -->
  <div class="col-lg-8 mb-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Transaksi Terbaru</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('kantin/pos'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Transaksi Baru
          </a>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table id="transaksiTerbaruTable" class="table table-striped table-hover table-sm text-nowrap">
          <thead class="thead-light">
            <tr>
              <th class="text-center">Waktu</th>
              <th>Santri</th>
              <th>Menu</th>
              <th class="text-center">Jumlah</th>
              <th class="text-right">Total</th>
              <th class="text-center">Pembayaran</th>
            </tr>
          </thead>
          <tbody>
            <!-- Data akan dimuat via DataTables AJAX -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Statistik Pembayaran & Top Menu -->
  <div class="col-lg-4">
    <!-- Statistik Pembayaran -->
    <div class="card mb-4">
      <div class="card-header">
        <h3 class="card-title">Statistik Pembayaran Hari Ini</h3>
      </div>
      <div class="card-body">
        <?php if(isset($statistik_pembayaran)): ?>
          <div class="row">
            <div class="col-12 mb-3">
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                  <i class="fas fa-credit-card text-success fa-2x"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                  <h6 class="mb-1">Saldo Jajan</h6>
                  <h4 class="text-success mb-1"><?php echo format_rupiah($statistik_pembayaran->total_saldo_jajan ?? 0); ?></h4>
                  <small class="text-muted">
                    <?php echo $statistik_pembayaran->jumlah_saldo_jajan ?? 0; ?> transaksi
                  </small>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                  <i class="fas fa-money-bill text-info fa-2x"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                  <h6 class="mb-1">Tunai</h6>
                  <h4 class="text-info mb-1"><?php echo format_rupiah($statistik_pembayaran->total_tunai ?? 0); ?></h4>
                  <small class="text-muted">
                    <?php echo $statistik_pembayaran->jumlah_tunai ?? 0; ?> transaksi
                  </small>
                </div>
              </div>
            </div>
          </div>
        <?php else: ?>
          <div class="text-center">
            <i class="fas fa-chart-pie text-muted fa-3x"></i>
            <p class="text-muted mt-2">Belum ada data pembayaran hari ini</p>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Top Menu Hari Ini -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Menu Terlaris Hari Ini</h3>
      </div>
      <div class="card-body">
        <?php if(isset($top_menu_hari_ini) && !empty($top_menu_hari_ini)): ?>
          <div class="list-group list-group-flush">
            <?php foreach($top_menu_hari_ini as $index => $menu): ?>
              <div class="list-group-item d-flex justify-content-between align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold"><?php echo $menu->nama_menu; ?></div>
                  <small class="text-muted"><?php echo $menu->total_terjual; ?>x terjual</small>
                </div>
                <div class="text-end">
                  <span class="badge bg-primary rounded-pill"><?php echo $index + 1; ?></span>
                  <div class="text-success fw-bold">
                    <?php echo format_rupiah($menu->total_pendapatan); ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="text-center">
            <i class="fas fa-utensils text-muted fa-3x"></i>
            <p class="text-muted mt-2">Belum ada menu terjual hari ini</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Custom CSS for DataTables -->
<style>
/* DataTables styling untuk dashboard */
#transaksiTerbaruTable {
    font-size: 0.9rem;
}

#transaksiTerbaruTable thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    padding: 0.75rem 0.5rem;
}

#transaksiTerbaruTable tbody td {
    padding: 0.5rem;
    vertical-align: middle;
}

#transaksiTerbaruTable tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.1);
}

/* DataTables controls styling */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    margin-bottom: 1rem;
}

.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.375rem 0.75rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5rem 0.75rem;
    margin: 0 0.125rem;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    #transaksiTerbaruTable {
        font-size: 0.8rem;
    }
    
    #transaksiTerbaruTable thead th,
    #transaksiTerbaruTable tbody td {
        padding: 0.375rem 0.25rem;
    }
}
</style>

<!-- DataTables Script -->
<script>
// Wait for jQuery to be available
(function waitForjQuery() {
    if (typeof jQuery === 'undefined') {
        setTimeout(waitForjQuery, 100);
        return;
    }

    jQuery(document).ready(function($) {
        // Initialize DataTables for Transaksi Terbaru
        $('#transaksiTerbaruTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url('dashboard/get_transaksi_terbaru_ajax'); ?>",
            "type": "POST",
            "data": function(d) {
                d.<?php echo $this->security->get_csrf_token_name(); ?> = '<?php echo $this->security->get_csrf_hash(); ?>';
                return d;
            }
        },
        "columns": [
            { "data": 0, "orderable": true },
            { "data": 1, "orderable": true },
            { "data": 2, "orderable": true },
            { "data": 3, "orderable": true },
            { "data": 4, "orderable": true },
            { "data": 5, "orderable": true }
        ],
        "columnDefs": [
            {
                "className": "text-center",
                "targets": [0, 3, 5] // Waktu, Jumlah, Pembayaran
            },
            {
                "className": "text-right",
                "targets": [4] // Total
            },
            {
                "className": "text-left",
                "targets": [1, 2] // Santri, Menu
            }
        ],
        "order": [[ 0, "desc" ]],
        "pageLength": 10,
        "lengthMenu": [[5, 10, 25, 50], [5, 10, 25, 50]],
        "language": {
            "processing": "Memproses...",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ada data transaksi",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
            "infoFiltered": "(disaring dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        },
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
               '<"row"<"col-sm-12"tr>>' +
               '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        "responsive": true,
        "autoWidth": false,
        "scrollX": true,
        "scrollCollapse": true,
        "initComplete": function() {
            // Add custom styling after initialization
            $('#transaksiTerbaruTable').addClass('table-bordered');
        }
        });
    });
})();
</script>

<!-- Row 3 - Stok Rendah Alert -->
<?php if(isset($menu_stok_rendah) && !empty($menu_stok_rendah)): ?>
<div class="row">
  <div class="col-12 mb-4">
    <div class="card border-danger">
      <div class="card-header bg-danger text-white">
        <h3 class="card-title mb-0">
          <i class="fas fa-exclamation-triangle"></i> Peringatan Stok Rendah
        </h3>
      </div>
      <div class="card-body">
        <div class="alert alert-warning mb-3">
          <h5 class="alert-heading">
            <i class="fas fa-exclamation-triangle"></i> Perhatian!
          </h5>
          Ada <strong><?php echo count($menu_stok_rendah); ?></strong> menu dengan stok rendah (≤10). Segera lakukan restock!
        </div>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead class="table-light">
              <tr>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Stok Tersisa</th>
                <th>Harga</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($menu_stok_rendah as $menu): ?>
                <tr>
                  <td class="fw-bold"><?php echo $menu->nama_menu; ?></td>
                  <td>
                    <span class="badge bg-secondary"><?php echo $menu->kategori; ?></span>
                  </td>
                  <td>
                    <span class="badge bg-danger"><?php echo $menu->stok; ?></span>
                  </td>
                  <td class="text-success fw-bold"><?php echo format_rupiah($menu->harga_jual); ?></td>
                  <td>
                    <a href="<?php echo base_url('kantin/stok'); ?>" class="btn btn-warning btn-sm">
                      <i class="fas fa-edit"></i> Update Stok
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>