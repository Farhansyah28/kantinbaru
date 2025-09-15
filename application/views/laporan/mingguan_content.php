<!-- Laporan Mingguan Kantin -->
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
        <form method="GET" action="<?php echo base_url('laporan/mingguan'); ?>" class="form-inline">
          <div class="row w-100">
            <div class="col-md-4">
              <div class="form-group">
                <label for="minggu" class="mr-2">Minggu:</label>
                <input type="week" class="form-control form-control-sm" id="minggu" name="minggu"
                       value="<?php echo $minggu; ?>">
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

    <!-- Laporan Keuangan Mingguan -->
    <div class="card mb-3">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-chart-line mr-2"></i>Laporan Keuangan Mingguan
        </h3>
        <div class="card-tools">
          <a href="<?php echo base_url('laporan/export_pdf_mingguan?minggu='.$minggu.'&kantin_id='); ?>" 
             class="btn btn-danger btn-sm" target="_blank" title="Export PDF Semua Kantin">
            <i class="fas fa-file-pdf"></i> Export PDF
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="thead-light">
                  <tr>
                    <th colspan="3" class="text-center">
                      <h5 class="mb-0">per <?php echo date('d M Y', strtotime($tanggal_awal)); ?> - <?php echo date('d M Y', strtotime($tanggal_akhir)); ?></h5>
                      <small class="text-muted">Minggu ke - <?php echo date('W', strtotime($tanggal_awal)); ?></small>
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Kantin Section -->
                  <tr class="bg-light">
                    <td colspan="3" class="font-weight-bold text-primary">
                      <i class="fas fa-store mr-2"></i>KANTIN (Pemilik = 'Kantin')
                    </td>
                  </tr>
                  <tr>
                    <td class="pl-4">Penjualan bersih kantin</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold">Rp <?php echo number_format($laba_keuangan->laba_kantin->penjualan_bersih ?? 0); ?></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Dikurangi :</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Harga Pokok kantin</td>
                    <td class="text-right">:</td>
                    <td class="text-right">Rp <?php echo number_format($laba_keuangan->laba_kantin->harga_pokok ?? 0); ?></td>
                  </tr>
                  <tr class="border-top">
                    <td class="pl-4 font-weight-bold">Laba Bersih</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold text-success">Rp <?php echo number_format($laba_keuangan->laba_kantin->laba_bersih ?? 0); ?></td>
                  </tr>
                  
                  <!-- Konsinyasi Section -->
                  <tr class="bg-light">
                    <td colspan="3" class="font-weight-bold text-info">
                      <i class="fas fa-boxes mr-2"></i>KONSINYASI (Pemilik ≠ 'Kantin')
                    </td>
                  </tr>
                  <tr>
                    <td class="pl-4">Penjualan Bersih Konsinyasi</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold">Rp <?php echo number_format($laba_keuangan->laba_konsinyasi->penjualan_bersih ?? 0); ?></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Dikurangi :</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Pembayaran ke Konsinyee</td>
                    <td class="text-right">:</td>
                    <td class="text-right">Rp <?php echo number_format($laba_keuangan->laba_konsinyasi->pembayaran_konsinyee ?? 0); ?></td>
                  </tr>
                  <tr class="border-top">
                    <td class="pl-4 font-weight-bold">Laba Bersih Konsinyasi</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold text-success">Rp <?php echo number_format($laba_keuangan->laba_konsinyasi->laba_bersih ?? 0); ?></td>
                  </tr>
                  
                  <!-- Total Laba -->
                  <tr class="bg-warning">
                    <td colspan="3" class="text-center">
                      <hr class="my-2">
                      <h5 class="mb-0 font-weight-bold">
                        Lab. per <?php echo date('d M Y', strtotime($tanggal_awal)); ?> - <?php echo date('d M Y', strtotime($tanggal_akhir)); ?> : 
                        <span class="text-danger">Rp <?php echo number_format($laba_keuangan->total_laba ?? 0); ?></span>
                      </h5>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Laporan Keuangan Mingguan per Kantin -->
    <div class="row mb-3">
      <!-- Kantin Putra -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-male mr-2"></i>Laporan Keuangan - Kantin Putra
            </h3>
            <div class="card-tools">
              <a href="<?php echo base_url('laporan/export_pdf_mingguan?minggu='.$minggu.'&kantin_id=5'); ?>" 
                 class="btn btn-danger btn-sm" target="_blank" title="Export PDF">
                <i class="fas fa-file-pdf"></i> Export PDF
              </a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="thead-light">
                  <tr>
                    <th colspan="3" class="text-center">
                      <h5 class="mb-0">per <?php echo date('d M Y', strtotime($tanggal_awal)); ?> - <?php echo date('d M Y', strtotime($tanggal_akhir)); ?></h5>
                      <small class="text-muted">Minggu ke - <?php echo date('W', strtotime($tanggal_awal)); ?></small>
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Kantin Section -->
                  <tr class="bg-light">
                    <td colspan="3" class="font-weight-bold text-primary">
                      <i class="fas fa-store mr-2"></i>KANTIN (Pemilik = 'Kantin')
                    </td>
                  </tr>
                  <tr>
                    <td class="pl-4">Penjualan bersih kantin</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold">Rp <?php echo number_format($laba_keuangan_putra->laba_kantin->penjualan_bersih ?? 0); ?></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Dikurangi :</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Harga Pokok kantin</td>
                    <td class="text-right">:</td>
                    <td class="text-right">Rp <?php echo number_format($laba_keuangan_putra->laba_kantin->harga_pokok ?? 0); ?></td>
                  </tr>
                  <tr class="border-top">
                    <td class="pl-4 font-weight-bold">Laba Bersih</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold text-success">Rp <?php echo number_format($laba_keuangan_putra->laba_kantin->laba_bersih ?? 0); ?></td>
                  </tr>
                  
                  <!-- Konsinyasi Section -->
                  <tr class="bg-light">
                    <td colspan="3" class="font-weight-bold text-info">
                      <i class="fas fa-boxes mr-2"></i>KONSINYASI (Pemilik ≠ 'Kantin')
                    </td>
                  </tr>
                  <tr>
                    <td class="pl-4">Penjualan Bersih Konsinyasi</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold">Rp <?php echo number_format($laba_keuangan_putra->laba_konsinyasi->penjualan_bersih ?? 0); ?></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Dikurangi :</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Pembayaran ke Konsinyee</td>
                    <td class="text-right">:</td>
                    <td class="text-right">Rp <?php echo number_format($laba_keuangan_putra->laba_konsinyasi->pembayaran_konsinyee ?? 0); ?></td>
                  </tr>
                  <tr class="border-top">
                    <td class="pl-4 font-weight-bold">Laba Bersih Konsinyasi</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold text-success">Rp <?php echo number_format($laba_keuangan_putra->laba_konsinyasi->laba_bersih ?? 0); ?></td>
                  </tr>
                  
                  <!-- Total Laba -->
                  <tr class="bg-warning">
                    <td colspan="3" class="text-center">
                      <hr class="my-2">
                      <h5 class="mb-0 font-weight-bold">
                        Lab. Kantin Putra : 
                        <span class="text-danger">Rp <?php echo number_format($laba_keuangan_putra->total_laba ?? 0); ?></span>
                      </h5>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Kantin Putri -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-female mr-2"></i>Laporan Keuangan - Kantin Putri
            </h3>
            <div class="card-tools">
              <a href="<?php echo base_url('laporan/export_pdf_mingguan?minggu='.$minggu.'&kantin_id=6'); ?>" 
                 class="btn btn-danger btn-sm" target="_blank" title="Export PDF">
                <i class="fas fa-file-pdf"></i> Export PDF
              </a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead class="thead-light">
                  <tr>
                    <th colspan="3" class="text-center">
                      <h5 class="mb-0">per <?php echo date('d M Y', strtotime($tanggal_awal)); ?> - <?php echo date('d M Y', strtotime($tanggal_akhir)); ?></h5>
                      <small class="text-muted">Minggu ke - <?php echo date('W', strtotime($tanggal_awal)); ?></small>
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Kantin Section -->
                  <tr class="bg-light">
                    <td colspan="3" class="font-weight-bold text-primary">
                      <i class="fas fa-store mr-2"></i>KANTIN (Pemilik = 'Kantin')
                    </td>
                  </tr>
                  <tr>
                    <td class="pl-4">Penjualan bersih kantin</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold">Rp <?php echo number_format($laba_keuangan_putri->laba_kantin->penjualan_bersih ?? 0); ?></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Dikurangi :</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Harga Pokok kantin</td>
                    <td class="text-right">:</td>
                    <td class="text-right">Rp <?php echo number_format($laba_keuangan_putri->laba_kantin->harga_pokok ?? 0); ?></td>
                  </tr>
                  <tr class="border-top">
                    <td class="pl-4 font-weight-bold">Laba Bersih</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold text-success">Rp <?php echo number_format($laba_keuangan_putri->laba_kantin->laba_bersih ?? 0); ?></td>
                  </tr>
                  
                  <!-- Konsinyasi Section -->
                  <tr class="bg-light">
                    <td colspan="3" class="font-weight-bold text-info">
                      <i class="fas fa-boxes mr-2"></i>KONSINYASI (Pemilik ≠ 'Kantin')
                    </td>
                  </tr>
                  <tr>
                    <td class="pl-4">Penjualan Bersih Konsinyasi</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold">Rp <?php echo number_format($laba_keuangan_putri->laba_konsinyasi->penjualan_bersih ?? 0); ?></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Dikurangi :</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="pl-4">Pembayaran ke Konsinyee</td>
                    <td class="text-right">:</td>
                    <td class="text-right">Rp <?php echo number_format($laba_keuangan_putri->laba_konsinyasi->pembayaran_konsinyee ?? 0); ?></td>
                  </tr>
                  <tr class="border-top">
                    <td class="pl-4 font-weight-bold">Laba Bersih Konsinyasi</td>
                    <td class="text-right">:</td>
                    <td class="text-right font-weight-bold text-success">Rp <?php echo number_format($laba_keuangan_putri->laba_konsinyasi->laba_bersih ?? 0); ?></td>
                  </tr>
                  
                  <!-- Total Laba -->
                  <tr class="bg-warning">
                    <td colspan="3" class="text-center">
                      <hr class="my-2">
                      <h5 class="mb-0 font-weight-bold">
                        Lab. Kantin Putri : 
                        <span class="text-danger">Rp <?php echo number_format($laba_keuangan_putri->total_laba ?? 0); ?></span>
                      </h5>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Informasi Periode -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-calendar-week mr-2"></i>Informasi Periode Laporan
        </h3>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <h5>Periode Laporan</h5>
            <p class="text-muted">
              <i class="fas fa-calendar mr-2"></i>
              <?php echo date('d F Y', strtotime($tanggal_awal)); ?> - <?php echo date('d F Y', strtotime($tanggal_akhir)); ?>
            </p>
            <p class="text-muted">
              <i class="fas fa-clock mr-2"></i>
              Total <?php echo count($transaksis); ?> transaksi dalam 7 hari
            </p>
          </div>
          <div class="col-md-6">
            <h5>Rata-rata Harian</h5>
            <p class="text-muted">
              <i class="fas fa-shopping-cart mr-2"></i>
              <?php echo number_format(($summary->total_transaksi ?? 0) / 7, 1); ?> transaksi/hari
            </p>
            <p class="text-muted">
              <i class="fas fa-money-bill-wave mr-2"></i>
              Rp <?php echo number_format(($summary->total_pendapatan ?? 0) / 7); ?> pendapatan/hari
            </p>
          </div>
        </div>
        <div class="text-center mt-3">
          <a href="<?php echo base_url('laporan/harian'); ?>" class="btn btn-primary">
            <i class="fas fa-calendar-day"></i> Lihat Laporan Harian
          </a>
          <a href="<?php echo base_url('laporan/bulanan'); ?>" class="btn btn-info ml-2">
            <i class="fas fa-calendar-alt"></i> Lihat Laporan Bulanan
          </a>
          <a href="<?php echo base_url('dashboard'); ?>" class="btn btn-secondary ml-2">
            <i class="fas fa-home"></i> Kembali ke Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
</div>