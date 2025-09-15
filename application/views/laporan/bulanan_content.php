<!-- Laporan Bulanan Kantin -->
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

    <!-- Filter Section -->
    <div class="card mb-3">
      <div class="card-header">
        <h3 class="card-title">Filter Laporan</h3>
      </div>
      <div class="card-body">
        <form method="GET" action="<?php echo base_url('laporan/bulanan'); ?>" class="form-inline">
          <div class="row w-100">
            <div class="col-md-4">
              <div class="form-group">
                <label for="bulan" class="mr-2">Bulan:</label>
                <input type="month" class="form-control form-control-sm" id="bulan" name="bulan"
                       value="<?php echo $bulan; ?>">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="kantin_id" class="mr-2">Kantin:</label>
                <select class="form-control form-control-sm" id="kantin_id" name="kantin_id">
                  <option value="">Semua Kantin</option>
                  <?php foreach ($kantins as $kantin): ?>
                    <option value="<?php echo $kantin->id; ?>" <?php echo ($kantin_id == $kantin->id) ? 'selected' : ''; ?>>
                      <?php echo $kantin->nama; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-primary btn-sm">
                <i class="fas fa-search"></i> Filter
              </button>
            </div>
            <div class="col-md-2">
              <a href="<?php echo base_url('laporan/export_pdf_bulanan?bulan=' . $bulan . '&kantin_id=' . $kantin_id); ?>" 
                 class="btn btn-danger btn-sm" target="_blank">
                <i class="fas fa-file-pdf"></i> Export PDF
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Summary Cards -->
    <div class="card mb-3">
      <div class="card-body" style="padding: 15px;">
        <div class="d-flex flex-wrap justify-content-between" style="gap: 1px;">
          <!-- Total Transaksi -->
          <div class="flex-fill" style="min-width: 200px; max-width: 300px; padding: 0 1px;">
            <div class="small-box bg-info" style="position: relative; overflow: hidden; min-height: 110px;">
              <div class="inner">
                <h3 class="mb-1" style="font-size: 1.8rem; font-weight: 600;">
                  <?php echo number_format($summary->total_transaksi ?? 0); ?>
                </h3>
                <p class="mb-0" style="font-size: 0.85rem; font-weight: 500;">Total Transaksi</p>
              </div>
              <div class="icon" style="position: absolute; top: 15px; right: 15px; opacity: 0.6;">
                <i class="fas fa-shopping-cart" style="font-size: 2.5rem;"></i>
              </div>
            </div>
          </div>

          <!-- Total Pendapatan -->
          <div class="flex-fill" style="min-width: 200px; max-width: 300px; padding: 0 1px;">
            <div class="small-box bg-success" style="position: relative; overflow: hidden; min-height: 110px;">
              <div class="inner">
                <h3 class="mb-1" style="font-size: 1.4rem; font-weight: 600;">
                  Rp <?php echo number_format($summary->total_pendapatan ?? 0); ?>
                </h3>
                <p class="mb-0" style="font-size: 0.85rem; font-weight: 500;">Total Pendapatan</p>
              </div>
              <div class="icon" style="position: absolute; top: 15px; right: 15px; opacity: 0.6;">
                <i class="fas fa-money-bill-wave" style="font-size: 2.5rem;"></i>
              </div>
            </div>
          </div>

          <!-- Total Item Terjual -->
          <div class="flex-fill" style="min-width: 200px; max-width: 300px; padding: 0 1px;">
            <div class="small-box bg-warning" style="position: relative; overflow: hidden; min-height: 110px;">
              <div class="inner">
                <h3 class="mb-1" style="font-size: 1.8rem; font-weight: 600;">
                  <?php echo number_format($summary->total_item_terjual ?? 0); ?>
                </h3>
                <p class="mb-0" style="font-size: 0.85rem; font-weight: 500;">Item Terjual</p>
              </div>
              <div class="icon" style="position: absolute; top: 15px; right: 15px; opacity: 0.6;">
                <i class="fas fa-utensils" style="font-size: 2.5rem;"></i>
              </div>
            </div>
          </div>

          <!-- Total Saldo Jajan Terpakai -->
          <div class="flex-fill" style="min-width: 200px; max-width: 300px; padding: 0 1px;">
            <div class="small-box bg-primary" style="position: relative; overflow: hidden; min-height: 110px;">
              <div class="inner">
                <h3 class="mb-1" style="font-size: 1.4rem; font-weight: 600;">
                  Rp <?php echo number_format($summary->total_saldo_jajan ?? 0); ?>
                </h3>
                <p class="mb-0" style="font-size: 0.85rem; font-weight: 500;">Saldo Jajan Terpakai</p>
              </div>
              <div class="icon" style="position: absolute; top: 15px; right: 15px; opacity: 0.6;">
                <i class="fas fa-wallet" style="font-size: 2.5rem;"></i>
              </div>
            </div>
          </div>

          <!-- Total Tunai -->
          <div class="flex-fill" style="min-width: 200px; max-width: 300px; padding: 0 1px;">
            <div class="small-box bg-danger" style="position: relative; overflow: hidden; min-height: 110px;">
              <div class="inner">
                <h3 class="mb-1" style="font-size: 1.4rem; font-weight: 600;">
                  Rp <?php echo number_format($summary->total_tunai ?? 0); ?>
                </h3>
                <p class="mb-0" style="font-size: 0.85rem; font-weight: 500;">Total Tunai</p>
              </div>
              <div class="icon" style="position: absolute; top: 15px; right: 15px; opacity: 0.6;">
                <i class="fas fa-cash-register" style="font-size: 2.5rem;"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Detail Transaksi</h3>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped text-nowrap" id="laporanTable">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Waktu</th>
              <th>Nama Pembeli</th>
              <th>Tipe</th>
              <th>Kantin</th>
              <th>Detail Pesanan</th>
              <th class="text-center">Jumlah Item</th>
              <th>Total Bayar</th>
              <th>Metode Bayar</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($transaksis)): ?>
              <?php foreach ($transaksis as $transaksi): ?>
                <tr>
                  <td class="text-center"><?php echo date('d/m/Y', strtotime($transaksi->created_at)); ?></td>
                  <td class="text-center"><?php echo date('H:i', strtotime($transaksi->created_at)); ?></td>
                  <td><?php echo $transaksi->nama_pembeli; ?></td>
                  <td>
                    <span class="badge badge-<?php echo ($transaksi->tipe_pembeli == 'Santri') ? 'info' : 'warning'; ?>">
                      <?php echo $transaksi->tipe_pembeli; ?>
                    </span>
                  </td>
                  <td><?php echo $transaksi->nama_kantin; ?></td>
                  <td style="max-width: 300px; word-wrap: break-word;"><?php echo $transaksi->items; ?></td>
                  <td class="text-center"><?php echo $transaksi->jumlah_item; ?> item</td>
                  <td class="text-right">Rp <?php echo number_format($transaksi->total_transaksi); ?></td>
                  <td>
                    <span class="badge badge-<?php echo ($transaksi->metode_pembayaran == 'saldo_jajan') ? 'primary' : 'success'; ?>">
                      <?php echo ucfirst(str_replace('_', ' ', $transaksi->metode_pembayaran)); ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="9" class="text-center">Tidak ada data transaksi untuk bulan ini</td>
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
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        order: [[0, 'desc'], [1, 'desc']],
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
