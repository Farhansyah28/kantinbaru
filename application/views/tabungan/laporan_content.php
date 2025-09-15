<!-- Laporan Tabungan Content -->
<div class="row">
  <div class="col-12">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-check"></i> <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-ban"></i> <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><?php echo $page_title; ?></h3>
        <div class="card-tools">
          <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>

      <!-- Filter Section -->
      <div class="card-body border-bottom">
        <form method="GET" action="<?php echo current_url(); ?>" class="form-inline">
          <div class="row w-100">
            <?php if(isset($tanggal)): ?>
              <!-- Filter Tanggal untuk Laporan Harian -->
              <div class="col-md-4">
                <div class="form-group">
                  <label for="tanggal" class="sr-only">Tanggal</label>
                  <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal"
                         value="<?php echo $tanggal; ?>">
                </div>
              </div>
            <?php elseif(isset($minggu)): ?>
              <!-- Filter Minggu untuk Laporan Mingguan -->
              <div class="col-md-4">
                <div class="form-group">
                  <label for="minggu" class="sr-only">Minggu</label>
                  <input type="week" class="form-control form-control-sm" id="minggu" name="minggu"
                         value="<?php echo $minggu; ?>">
                </div>
              </div>
            <?php elseif(isset($bulan)): ?>
              <!-- Filter Bulan untuk Laporan Bulanan -->
              <div class="col-md-4">
                <div class="form-group">
                  <label for="bulan" class="sr-only">Bulan</label>
                  <input type="month" class="form-control form-control-sm" id="bulan" name="bulan"
                         value="<?php echo $bulan; ?>">
                </div>
              </div>
            <?php endif; ?>

            <div class="col-md-2">
              <button type="submit" class="btn btn-primary btn-sm">
                <i class="fas fa-search"></i> Filter
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- Summary Cards -->
      <?php
      $total_transaksi = 0;
      $total_setoran = 0;
      $total_penarikan = 0;
      $total_transfer = 0;
      $total_santri = 0;

      foreach ($laporan as $item) {
          $total_transaksi += $item->jumlah_transaksi;
          if ($item->jenis == 'setoran') {
              $total_setoran += $item->total_jumlah;
          } elseif ($item->jenis == 'penarikan') {
              $total_penarikan += $item->total_jumlah;
          } elseif ($item->jenis == 'transfer_antar_santri') {
              $total_transfer += $item->total_jumlah;
          }
          $total_santri = max($total_santri, $item->jumlah_santri);
      }
      ?>

      <div class="card-body">
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $total_transaksi; ?></h3>
                <p>Total Transaksi</p>
              </div>
              <div class="icon">
                <i class="fas fa-exchange-alt"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>Rp <?php echo number_format($total_setoran, 0, ',', '.'); ?></h3>
                <p>Total Setoran</p>
              </div>
              <div class="icon">
                <i class="fas fa-plus"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>Rp <?php echo number_format($total_penarikan, 0, ',', '.'); ?></h3>
                <p>Total Penarikan</p>
              </div>
              <div class="icon">
                <i class="fas fa-minus"></i>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php echo $total_santri; ?></h3>
                <p>Santri Aktif</p>
              </div>
              <div class="icon">
                <i class="fas fa-users"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Table Section -->
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap" id="laporanTable">
          <thead>
            <tr>
              <th>Jenis Transaksi</th>
              <th>Kategori</th>
              <th>Jumlah Transaksi</th>
              <th>Total Jumlah</th>
              <th>Jumlah Santri</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($laporan)): ?>
              <?php foreach ($laporan as $item): ?>
                <tr>
                  <td>
                    <?php
                    $jenis_class = '';
                    $jenis_text = '';
                    switch ($item->jenis) {
                      case 'setoran':
                      case 'setoran_awal':
                        $jenis_class = 'badge-success';
                        $jenis_text = 'Setoran';
                        break;
                      case 'penarikan':
                        $jenis_class = 'badge-danger';
                        $jenis_text = 'Penarikan';
                        break;
                      case 'transfer_kategori':
                        $jenis_class = 'badge-info';
                        $jenis_text = 'Transfer Kategori';
                        break;
                      case 'transfer_antar_santri':
                        $jenis_class = 'badge-primary';
                        $jenis_text = 'Transfer Antar Santri';
                        break;
                      default:
                        $jenis_class = 'badge-secondary';
                        $jenis_text = ucfirst($item->jenis);
                    }
                    ?>
                    <span class="badge <?php echo $jenis_class; ?>"><?php echo $jenis_text; ?></span>
                  </td>
                  <td>
                    <span class="badge badge-<?php echo ($item->kategori == 'tabungan') ? 'primary' : 'warning'; ?>">
                      <?php echo ucfirst($item->kategori); ?>
                    </span>
                  </td>
                  <td><?php echo $item->jumlah_transaksi; ?></td>
                  <td>Rp <?php echo number_format($item->total_jumlah, 0, ',', '.'); ?></td>
                  <td><?php echo $item->jumlah_santri; ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center">Tidak ada data laporan untuk periode ini</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initLaporanPage() {
    if (typeof jQuery !== 'undefined') {
      // Initialize DataTable
      $('#laporanTable').DataTable({
        paging: false,
        searching: true,
        ordering: true,
        info: false,
        responsive: true,
        order: [[0, 'asc']],
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Cari dalam laporan...",
          zeroRecords: "Tidak ditemukan data laporan",
          emptyTable: "Belum ada data laporan"
        }
      });
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initLaporanPage, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLaporanPage);
  } else {
    initLaporanPage();
  }
})();
</script>
