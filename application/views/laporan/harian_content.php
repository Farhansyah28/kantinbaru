<!-- Laporan Harian Kantin -->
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
        <form method="GET" action="<?php echo base_url('laporan/harian'); ?>" class="form-inline">
          <div class="row w-100">
            <div class="col-md-4">
              <div class="form-group">
                <label for="tanggal" class="mr-2">Tanggal:</label>
                <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal"
                       value="<?php echo $tanggal; ?>">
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

    <!-- Summary Cards - Data Harian yang Relevan -->
    <div class="row mb-3">
      <!-- Row 1: Financial Overview -->
      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-success">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.6rem; font-weight: 700;">
              Rp <?php echo number_format($laba_harian ?? 0); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600;">Laba Harian</p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Keuntungan bersih hari ini
            </small>
          </div>
          <div class="icon">
            <i class="fas fa-chart-line"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-dark">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.6rem; font-weight: 700;">
              Rp <?php echo number_format($summary->total_pendapatan ?? 0); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600;">Total Pendapatan</p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Semua transaksi hari ini
            </small>
          </div>
          <div class="icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.6rem; font-weight: 700;">
              Rp <?php echo number_format(($summary->total_pendapatan ?? 0) / max(($summary->total_transaksi ?? 1), 1)); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600;">Rata-rata Belanja</p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Per transaksi unik
            </small>
          </div>
          <div class="icon">
            <i class="fas fa-calculator"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-primary">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.8rem; font-weight: 700;">
              <?php echo number_format($summary->total_transaksi ?? 0); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600;">Total Transaksi</p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Transaksi unik (tidak duplikat)
            </small>
          </div>
          <div class="icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
        </div>
      </div>

      <!-- Row 2: Transaction Methods & Activity -->
      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-info">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.6rem; font-weight: 700;">
              Rp <?php echo number_format($summary->total_saldo_jajan ?? 0); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600;">Saldo Jajan</p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Pembayaran via saldo jajan
            </small>
          </div>
          <div class="icon">
            <i class="fas fa-credit-card"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-secondary">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.6rem; font-weight: 700;">
              Rp <?php echo number_format($summary->total_tunai ?? 0); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600;">Transaksi Tunai</p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Pembayaran langsung tunai
            </small>
          </div>
          <div class="icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.8rem; font-weight: 700;">
              <?php echo number_format($pembeli_aktif ?? 0); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600;">Pembeli Aktif</p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Santri & ustadz yang belanja
            </small>
          </div>
          <div class="icon">
            <i class="fas fa-users"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-3">
        <div class="small-box bg-light" style="color: #333;">
          <div class="inner">
            <h3 class="mb-1" style="font-size: 1.6rem; font-weight: 700; color: #333;">
              <?php echo number_format($summary->total_item_terjual ?? 0); ?>
            </h3>
            <p class="mb-0" style="font-size: 0.9rem; font-weight: 600; color: #666;">Item Terjual</p>
            <small class="text-muted" style="font-size: 0.75rem;">
              <i class="fas fa-info-circle"></i> Total item dalam transaksi
            </small>
          </div>
          <div class="icon" style="color: #333;">
            <i class="fas fa-box"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Analisis Harian yang Relevan -->
    <div class="row mb-3">
      <!-- Jam Sibuk Hari Ini -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-chart-line mr-2"></i>Jam Sibuk Hari Ini
            </h3>
          </div>
          <div class="card-body">
            <canvas id="grafikTransaksiPerJam" height="100"></canvas>
          </div>
        </div>
      </div>
      
      <!-- Menu Terlaris Hari Ini -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-trophy mr-2"></i>Menu Terlaris Hari Ini
            </h3>
          </div>
          <div class="card-body">
            <?php if (!empty($top_menu)): ?>
              <div class="list-group list-group-flush">
                <?php foreach ($top_menu as $index => $menu): ?>
                  <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div class="d-flex align-items-center">
                      <span class="badge badge-primary badge-pill mr-2"><?php echo $index + 1; ?></span>
                      <div>
                        <h6 class="mb-0"><?php echo $menu->nama_menu; ?></h6>
                        <small class="text-muted"><?php echo $menu->kategori ?? 'N/A'; ?> • Rp <?php echo number_format($menu->harga_satuan ?? 0); ?></small>
                      </div>
                    </div>
                    <div class="text-right">
                      <span class="badge badge-success badge-pill"><?php echo $menu->total_terjual; ?>x</span>
                      <br>
                      <small class="text-muted">Rp <?php echo number_format($menu->total_pendapatan); ?></small>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="text-center text-muted py-3">
                <i class="fas fa-utensils fa-2x mb-2"></i>
                <p>Tidak ada data menu terjual</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Pembeli Aktif dan Perbandingan Kantin -->
    <div class="row mb-3">
      <!-- Pembeli Aktif Hari Ini -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-users mr-2"></i>Pembeli Aktif Hari Ini
            </h3>
          </div>
          <div class="card-body">
            <?php if (!empty($pembeli_aktif_list)): ?>
              <div class="list-group list-group-flush">
                <?php foreach ($pembeli_aktif_list as $index => $pembeli): ?>
                  <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div class="d-flex align-items-center">
                      <span class="badge badge-info badge-pill mr-2"><?php echo $index + 1; ?></span>
                      <div>
                        <h6 class="mb-0"><?php echo $pembeli->nama_pembeli; ?></h6>
                        <small class="text-muted"><?php echo $pembeli->tipe_pembeli; ?> • <?php echo $pembeli->nama_kantin; ?></small>
                      </div>
                    </div>
                    <div class="text-right">
                      <span class="badge badge-primary badge-pill"><?php echo $pembeli->total_transaksi; ?>x</span>
                      <br>
                      <small class="text-muted">Rp <?php echo number_format($pembeli->total_belanja); ?></small>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="text-center text-muted py-3">
                <i class="fas fa-users fa-2x mb-2"></i>
                <p>Tidak ada data pembeli</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Perbandingan Kantin -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-balance-scale mr-2"></i>Perbandingan Kantin
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <div class="info-box">
                  <span class="info-box-icon bg-info"><i class="fas fa-male"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Kantin Putra</span>
                    <span class="info-box-number"><?php echo number_format($kantin_putra->total_transaksi ?? 0); ?></span>
                    <small>Rp <?php echo number_format($kantin_putra->total_pendapatan ?? 0); ?></small>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="info-box">
                  <span class="info-box-icon bg-pink"><i class="fas fa-female"></i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Kantin Putri</span>
                    <span class="info-box-number"><?php echo number_format($kantin_putri->total_transaksi ?? 0); ?></span>
                    <small>Rp <?php echo number_format($kantin_putri->total_pendapatan ?? 0); ?></small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-list mr-2"></i>Detail Transaksi Harian
        </h3>
        <div class="card-tools">
          <span class="badge badge-info"><?php echo count($transaksis); ?> transaksi</span>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped" id="laporanTable">
          <thead>
            <tr>
              <th class="text-center">Waktu</th>
              <th>Pembeli</th>
              <th>Kantin</th>
              <th>Detail Pesanan</th>
              <th class="text-center">Item</th>
              <th class="text-right">Total</th>
              <th class="text-right">Laba</th>
              <th class="text-center">Metode</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($transaksis)): ?>
              <?php foreach ($transaksis as $transaksi): ?>
                <tr>
                  <td class="text-center">
                    <strong><?php echo date('H:i', strtotime($transaksi->created_at)); ?></strong>
                  </td>
                  <td>
                    <div>
                      <strong><?php echo $transaksi->nama_pembeli; ?></strong>
                      <br>
                      <small class="text-muted">
                        <span class="badge badge-<?php echo ($transaksi->tipe_pembeli == 'Santri') ? 'info' : 'warning'; ?> badge-sm">
                          <?php echo $transaksi->tipe_pembeli; ?>
                        </span>
                      </small>
                    </div>
                  </td>
                  <td>
                    <span class="text-muted"><?php echo $transaksi->nama_kantin; ?></span>
                  </td>
                  <td style="max-width: 250px;">
                    <div class="text-wrap">
                      <?php echo $transaksi->items; ?>
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge badge-secondary"><?php echo $transaksi->jumlah_item; ?></span>
                  </td>
                  <td class="text-right">
                    <strong class="text-success">Rp <?php echo number_format($transaksi->total_transaksi); ?></strong>
                  </td>
                  <td class="text-right">
                    <strong class="text-warning">Rp <?php echo number_format($transaksi->laba_transaksi ?? 0); ?></strong>
                    <br>
                    <small class="text-muted"><?php echo number_format((($transaksi->laba_transaksi ?? 0) / $transaksi->total_transaksi) * 100, 1); ?>%</small>
                  </td>
                  <td class="text-center">
                    <span class="badge badge-<?php echo ($transaksi->metode_pembayaran == 'saldo_jajan') ? 'primary' : 'success'; ?>">
                      <?php echo ucfirst(str_replace('_', ' ', $transaksi->metode_pembayaran)); ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center py-4">
                  <i class="fas fa-shopping-cart fa-2x text-muted mb-2"></i>
                  <br>
                  <strong class="text-muted">Tidak ada data transaksi untuk tanggal ini</strong>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js Local -->
<script src="<?php echo base_url('assets/adminlte/plugins/chart.js/chart.min.js'); ?>"></script>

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
        order: [[0, 'desc']],
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Cari dalam laporan...",
          zeroRecords: "Tidak ditemukan data laporan",
          emptyTable: "Belum ada data laporan"
        }
      });

      // Initialize Grafik Transaksi Per Jam
      initGrafikTransaksiPerJam();
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initLaporanPage, 100);
    }
  }

  function initGrafikTransaksiPerJam() {
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
      console.error('Chart.js is not loaded');
      return;
    }
    
    // Check if canvas element exists
    var canvas = document.getElementById('grafikTransaksiPerJam');
    if (!canvas) {
      console.error('Canvas element not found');
      return;
    }
    
    // Data grafik dari PHP
    var grafikData = <?php echo json_encode($grafik_data); ?>;
    
    // Siapkan data untuk Chart.js
    var labels = [];
    var dataTransaksi = [];
    var dataPendapatan = [];
    
    // Inisialisasi data untuk 24 jam (0-23)
    for (var i = 0; i < 24; i++) {
      labels.push(i + ':00');
      dataTransaksi.push(0);
      dataPendapatan.push(0);
    }
    
    // Isi data dari database
    if (grafikData && Array.isArray(grafikData)) {
      grafikData.forEach(function(item) {
        var jam = parseInt(item.jam);
        if (jam >= 0 && jam < 24) {
          dataTransaksi[jam] = parseInt(item.jumlah_transaksi) || 0;
          dataPendapatan[jam] = parseInt(item.total_pendapatan) || 0;
        }
      });
    }

    // Konfigurasi Chart.js
    var ctx = canvas.getContext('2d');
    var chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Jumlah Transaksi',
          data: dataTransaksi,
          borderColor: 'rgb(54, 162, 235)',
          backgroundColor: 'rgba(54, 162, 235, 0.1)',
          tension: 0.4,
          yAxisID: 'y'
        }, {
          label: 'Pendapatan (Rp)',
          data: dataPendapatan,
          borderColor: 'rgb(75, 192, 192)',
          backgroundColor: 'rgba(75, 192, 192, 0.1)',
          tension: 0.4,
          yAxisID: 'y1'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false,
        },
        scales: {
          x: {
            display: true,
            title: {
              display: true,
              text: 'Jam'
            }
          },
          y: {
            type: 'linear',
            display: true,
            position: 'left',
            title: {
              display: true,
              text: 'Jumlah Transaksi'
            }
          },
          y1: {
            type: 'linear',
            display: true,
            position: 'right',
            title: {
              display: true,
              text: 'Pendapatan (Rp)'
            },
            grid: {
              drawOnChartArea: false,
            },
            ticks: {
              callback: function(value) {
                return 'Rp ' + value.toLocaleString('id-ID');
              }
            }
          }
        },
        plugins: {
          legend: {
            display: true,
            position: 'top'
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                var label = context.dataset.label || '';
                if (label) {
                  label += ': ';
                }
                if (context.datasetIndex === 1) {
                  label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                } else {
                  label += context.parsed.y;
                }
                return label;
              }
            }
          }
        }
      }
    });
    
    // Error handling untuk Chart.js
    chart.options.onHover = function(event, elements) {
      if (elements.length > 0) {
        console.log('Chart hover:', elements[0]);
      }
    };
    
    chart.options.onClick = function(event, elements) {
      if (elements.length > 0) {
        console.log('Chart click:', elements[0]);
      }
    };
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLaporanPage);
  } else {
    initLaporanPage();
  }
})();
</script>
