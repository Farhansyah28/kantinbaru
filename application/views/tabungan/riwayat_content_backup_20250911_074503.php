<!-- Riwayat Transaksi Tabungan Content -->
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
        <h3 class="card-title">Riwayat Transaksi Tabungan</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>

      <!-- Filter Section -->
      <div class="card-body border-bottom">
        <form method="GET" action="<?php echo base_url('tabungan/riwayat'); ?>" class="form-inline">
          <div class="row w-100">
            <div class="col-md-2">
              <div class="form-group">
                <label for="santri_id" class="sr-only">Santri</label>
                <select class="form-control form-control-sm select2" id="santri_id" name="santri_id" style="width: 100%;">
                  <option value="">-- Semua Santri --</option>
                  <?php foreach ($santris as $santri): ?>
                    <option value="<?php echo $santri->id; ?>" <?php echo ($this->input->get('santri_id') == $santri->id) ? 'selected' : ''; ?>>
                      <?php echo $santri->nama; ?> (<?php echo $santri->nomor_induk; ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="jenis" class="sr-only">Jenis</label>
                <select class="form-control form-control-sm" id="jenis" name="jenis">
                  <option value="">-- Semua Jenis --</option>
                  <option value="setoran" <?php echo ($this->input->get('jenis') == 'setoran') ? 'selected' : ''; ?>>Setoran</option>
                  <option value="penarikan" <?php echo ($this->input->get('jenis') == 'penarikan') ? 'selected' : ''; ?>>Penarikan</option>
                  <option value="transfer_kategori" <?php echo ($this->input->get('jenis') == 'transfer_kategori') ? 'selected' : ''; ?>>Transfer Kategori</option>
                  <option value="transfer_antar_santri" <?php echo ($this->input->get('jenis') == 'transfer_antar_santri') ? 'selected' : ''; ?>>Transfer Antar Santri</option>
                  <option value="setoran_awal" <?php echo ($this->input->get('jenis') == 'setoran_awal') ? 'selected' : ''; ?>>Setoran Awal</option>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="kategori" class="sr-only">Kategori</label>
                <select class="form-control form-control-sm" id="kategori" name="kategori">
                  <option value="">-- Semua Kategori --</option>
                  <option value="tabungan" <?php echo ($this->input->get('kategori') == 'tabungan') ? 'selected' : ''; ?>>Tabungan</option>
                  <option value="jajan" <?php echo ($this->input->get('kategori') == 'jajan') ? 'selected' : ''; ?>>Jajan</option>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="tanggal_dari" class="sr-only">Dari Tanggal</label>
                <input type="date" class="form-control form-control-sm" id="tanggal_dari" name="tanggal_dari"
                       value="<?php echo $this->input->get('tanggal_dari'); ?>" placeholder="Dari Tanggal">
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="tanggal_sampai" class="sr-only">Sampai Tanggal</label>
                <input type="date" class="form-control form-control-sm" id="tanggal_sampai" name="tanggal_sampai"
                       value="<?php echo $this->input->get('tanggal_sampai'); ?>" placeholder="Sampai Tanggal">
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <button type="submit" class="btn btn-primary btn-sm">
                  <i class="fas fa-search"></i> Filter
                </button>
                <a href="<?php echo base_url('tabungan/riwayat'); ?>" class="btn btn-secondary btn-sm ml-1">
                  <i class="fas fa-times"></i> Reset
                </a>
              </div>
            </div>
          </div>
        </form>
      </div>

      <!-- Table Section -->
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap" id="riwayatTable">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Santri</th>
              <th>Jenis</th>
              <th>Kategori</th>
              <th>Jumlah</th>
              <th>Keterangan</th>
              <th>Admin</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($transaksis)): ?>
              <?php foreach ($transaksis as $transaksi): ?>
                <tr>
                  <td><?php echo date('d/m/Y H:i', strtotime($transaksi->created_at)); ?></td>
                  <td>
                    <?php echo htmlspecialchars($transaksi->nama_santri, ENT_QUOTES, 'UTF-8'); ?>
                    <br><small class="text-muted"><?php echo htmlspecialchars($transaksi->nomor_induk, ENT_QUOTES, 'UTF-8'); ?></small>
                    <?php if ($transaksi->nama_santri_tujuan): ?>
                      <br><small class="text-info">→ <?php echo htmlspecialchars($transaksi->nama_santri_tujuan, ENT_QUOTES, 'UTF-8'); ?></small>
                    <?php endif; ?>
                    <?php if ($transaksi->nama_santri_pengirim): ?>
                      <br><small class="text-success">← <?php echo htmlspecialchars($transaksi->nama_santri_pengirim, ENT_QUOTES, 'UTF-8'); ?></small>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php
                    $jenis_class = '';
                    $jenis_text = '';
                    switch ($transaksi->jenis) {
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
                        $jenis_text = ucfirst($transaksi->jenis);
                    }
                    ?>
                    <span class="badge <?php echo $jenis_class; ?>"><?php echo $jenis_text; ?></span>
                  </td>
                  <td>
                    <?php
                    $kategori_class = ($transaksi->kategori == 'tabungan') ? 'badge-primary' : 'badge-warning';
                    $kategori_text = ucfirst($transaksi->kategori);
                    if ($transaksi->kategori_tujuan) {
                      $kategori_text .= ' → ' . ucfirst($transaksi->kategori_tujuan);
                    }
                    ?>
                    <span class="badge <?php echo $kategori_class; ?>"><?php echo $kategori_text; ?></span>
                  </td>
                  <td>
                    <?php
                    $jumlah_class = '';
                    $prefix = '';
                    switch ($transaksi->jenis) {
                      case 'setoran':
                      case 'setoran_awal':
                      case 'transfer_masuk':
                        $jumlah_class = 'text-success';
                        $prefix = '+';
                        break;
                      case 'penarikan':
                      case 'transfer_keluar':
                        $jumlah_class = 'text-danger';
                        $prefix = '-';
                        break;
                      default:
                        $jumlah_class = 'text-primary';
                    }
                    ?>
                    <span class="<?php echo $jumlah_class; ?>">
                      <?php echo $prefix . format_rupiah($transaksi->jumlah); ?>
                    </span>
                  </td>
                  <td>
                    <?php if (strpos($transaksi->keterangan, 'Transfer keluar') !== false && $transaksi->nama_santri_tujuan): ?>
                      <span class="text-danger">
                        <i class="fas fa-arrow-right"></i> Transfer keluar ke <strong><?php echo htmlspecialchars($transaksi->nama_santri_tujuan, ENT_QUOTES, 'UTF-8'); ?></strong> (dari jajan ke jajan)
                      </span>
                    <?php elseif (strpos($transaksi->keterangan, 'Transfer masuk') !== false && $transaksi->nama_santri_pengirim): ?>
                      <span class="text-success">
                        <i class="fas fa-arrow-left"></i> Transfer masuk dari <strong><?php echo htmlspecialchars($transaksi->nama_santri_pengirim, ENT_QUOTES, 'UTF-8'); ?></strong> (dari jajan ke jajan)
                      </span>
                    <?php else: ?>
                      <?php echo htmlspecialchars($transaksi->keterangan ?: '-', ENT_QUOTES, 'UTF-8'); ?>
                    <?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars($transaksi->nama_admin ?: 'System', ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center">Belum ada data riwayat transaksi</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination Info -->
      <div class="card-footer">
        <div class="row">
          <div class="col-sm-6">
            <div class="dataTables_info">
              Menampilkan <?php echo ($current_page - 1) * $per_page + 1; ?> -
              <?php echo min($current_page * $per_page, $total_records); ?> dari
              <?php echo $total_records; ?> transaksi
            </div>
          </div>
          <div class="col-sm-6">
            <div class="dataTables_paginate paging_simple_numbers">
              <ul class="pagination justify-content-end">
                <?php if ($current_page > 1): ?>
                  <li class="paginate_button page-item previous">
                    <a href="<?php echo $this->input->get() ? '?' . http_build_query(array_merge($this->input->get(), ['page' => $current_page - 1])) : '?page=' . ($current_page - 1); ?>" class="page-link">« Previous</a>
                  </li>
                <?php endif; ?>

                <?php
                $start_page = max(1, $current_page - 2);
                $end_page = min($total_pages, $current_page + 2);

                if ($start_page > 1): ?>
                  <li class="paginate_button page-item">
                    <a href="<?php echo $this->input->get() ? '?' . http_build_query(array_merge($this->input->get(), ['page' => 1])) : '?page=1'; ?>" class="page-link">1</a>
                  </li>
                  <?php if ($start_page > 2): ?>
                    <li class="paginate_button page-item disabled">
                      <span class="page-link">...</span>
                    </li>
                  <?php endif; ?>
                <?php endif; ?>

                <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                  <li class="paginate_button page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                    <a href="<?php echo $this->input->get() ? '?' . http_build_query(array_merge($this->input->get(), ['page' => $i])) : '?page=' . $i; ?>" class="page-link"><?php echo $i; ?></a>
                  </li>
                <?php endfor; ?>

                <?php if ($end_page < $total_pages): ?>
                  <?php if ($end_page < $total_pages - 1): ?>
                    <li class="paginate_button page-item disabled">
                      <span class="page-link">...</span>
                    </li>
                  <?php endif; ?>
                  <li class="paginate_button page-item">
                    <a href="<?php echo $this->input->get() ? '?' . http_build_query(array_merge($this->input->get(), ['page' => $total_pages])) : '?page=' . $total_pages; ?>" class="page-link"><?php echo $total_pages; ?></a>
                  </li>
                <?php endif; ?>

                <?php if ($current_page < $total_pages): ?>
                  <li class="paginate_button page-item next">
                    <a href="<?php echo $this->input->get() ? '?' . http_build_query(array_merge($this->input->get(), ['page' => $current_page + 1])) : '?page=' . ($current_page + 1); ?>" class="page-link">Next »</a>
                  </li>
                <?php endif; ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (ENVIRONMENT === 'development'): ?>
    <div class="alert alert-info">
        <strong>Debug Query:</strong>
        <pre><?php echo $this->db->last_query(); ?></pre>
    </div>
<?php endif; ?>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initRiwayatPage() {
    if (typeof jQuery !== 'undefined') {
      // Initialize Select2
      $('.select2').select2({
        placeholder: '-- Pilih Santri --',
        allowClear: true
      });

      // Initialize DataTable tanpa pagination (karena kita pakai server-side pagination)
      $('#riwayatTable').DataTable({
        paging: false, // Disable DataTables pagination
        searching: true, // Enable search
        ordering: true, // Enable sorting
        info: false, // Disable info
        responsive: true,
        order: [[0, 'desc']], // Sort by date descending
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Cari dalam halaman ini...",
          zeroRecords: "Tidak ditemukan data transaksi",
          emptyTable: "Belum ada data riwayat transaksi"
        }
      });
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initRiwayatPage, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRiwayatPage);
  } else {
    initRiwayatPage();
  }
})();
</script>
