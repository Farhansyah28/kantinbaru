<!-- Riwayat Stok Content -->
<div class="row">
  <div class="col-12">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
                                    table.row.add([
                  riwayat.created_at ? new Date(riwayat.created_at).toLocaleString('id-ID') : '-',
                  riwayat.nama_menu,
                  '<span class="badge badge-' + badgeClass + '">' + riwayat.jenis.charAt(0).toUpperCase() + riwayat.jenis.slice(1) + '</span>',
                  riwayat.jumlah,
                  riwayat.stok_sebelum,
                  riwayat.stok_sesudah,
                  riwayat.keterangan || '-',
                  riwayat.nama_user || 'System'
                ]);geClass = riwayat.jenis === 'masuk' ? 'success' :
                                 (riwayat.jenis === 'keluar' ? 'danger' : 'warning');

                table.row.add([
                  riwayat.created_at ? new Date(riwayat.created_at).toLocaleString('id-ID') : '-',
                  riwayat.nama_menu,
                  '<span class="badge badge-' + badgeClass + '">' + riwayat.jenis.charAt(0).toUpperCase() + riwayat.jenis.slice(1) + '</span>',
                  riwayat.jumlah,
                  riwayat.stok_sebelum,
                  riwayat.stok_sesudah,
                  riwayat.keterangan || '-',
                  riwayat.nama_user || 'System'
                ]);alert alert-success alert-dismissible">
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
        <h3 class="card-title">Riwayat Stok Menu Kantin</h3>
        <div class="card-tools">
          <div class="info-box-text">
            <small class="text-muted">
              Menampilkan <?php echo count($riwayat_stok); ?> dari <?php echo $total_records; ?> total record
              <?php if($total_records > 100): ?>
                <br><i class="fas fa-info-circle text-info"></i> Gunakan filter untuk data yang lebih spesifik
              <?php endif; ?>
            </small>
          </div>
          <button type="button" class="btn btn-tool" data-card-widget="collapse">
            <i class="fas fa-minus"></i>
          </button>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped text-nowrap" id="riwayatTable">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Nama Menu</th>
              <th>Jenis</th>
              <th>Jumlah</th>
              <th>Stok Sebelum</th>
              <th>Stok Sesudah</th>
              <th>Keterangan</th>
              <th>User</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($riwayat_stok)): ?>
              <?php foreach ($riwayat_stok as $riwayat): ?>
                <tr>
                  <td><?php echo $riwayat->created_at ? date('d/m/Y H:i', strtotime($riwayat->created_at)) : '-'; ?></td>
                  <td><?php echo $riwayat->nama_menu; ?></td>
                  <td>
                    <span class="badge badge-<?php
                      echo $riwayat->jenis == 'masuk' ? 'success' :
                           ($riwayat->jenis == 'keluar' ? 'danger' : 'warning');
                    ?>">
                      <?php echo ucfirst($riwayat->jenis); ?>
                    </span>
                  </td>
                  <td><?php echo $riwayat->jumlah; ?></td>
                  <td><?php echo $riwayat->stok_sebelum; ?></td>
                  <td><?php echo $riwayat->stok_sesudah; ?></td>
                  <td><?php echo $riwayat->keterangan ?: '-'; ?></td>
                  <td><?php echo $riwayat->nama_user ?: 'System'; ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center">Tidak ada data riwayat stok</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Filter Section -->
<div class="row mt-3">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Filter Riwayat Stok</h3>
      </div>
      <div class="card-body">
        <form id="filterForm" class="form-inline">
          <div class="form-group mr-3">
            <label for="filter_menu" class="mr-2">Menu:</label>
            <select class="form-control" id="filter_menu" name="menu_id">
              <option value="">Semua Menu</option>
              <?php if (!empty($menu_kantin)): ?>
                <?php foreach ($menu_kantin as $menu): ?>
                  <option value="<?php echo $menu->id; ?>"><?php echo $menu->nama_menu; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="form-group mr-3">
            <label for="filter_jenis" class="mr-2">Jenis:</label>
            <select class="form-control" id="filter_jenis" name="jenis">
              <option value="">Semua Jenis</option>
              <option value="masuk">Barang Masuk</option>
              <option value="keluar">Barang Keluar</option>
              <option value="adjustment">Penyesuaian</option>
            </select>
          </div>

          <div class="form-group mr-3">
            <label for="filter_tanggal_mulai" class="mr-2">Dari Tanggal:</label>
            <input type="date" class="form-control" id="filter_tanggal_mulai" name="tanggal_mulai">
          </div>

          <div class="form-group mr-3">
            <label for="filter_tanggal_akhir" class="mr-2">Sampai Tanggal:</label>
            <input type="date" class="form-control" id="filter_tanggal_akhir" name="tanggal_akhir">
          </div>

          <button type="button" class="btn btn-primary" id="filterBtn">Filter</button>
          <button type="button" class="btn btn-secondary ml-2" id="resetBtn">Reset</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initRiwayatPage() {
    if (typeof jQuery !== 'undefined') {
      // Initialize DataTable dengan optimasi performa
      const table = $('#riwayatTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        order: [[0, 'desc']],
        pageLength: 25, // Kurangi dari default 10 ke 25 untuk performa
        deferRender: true, // Optimasi: render hanya saat diperlukan
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Cari riwayat...",
          zeroRecords: "Tidak ditemukan data riwayat",
          emptyTable: "Belum ada data riwayat"
        }
      });

      // Handle filter
      $('#filterBtn').click(function() {
        const formData = {
          menu_id: $('#filter_menu').val(),
          jenis: $('#filter_jenis').val(),
          tanggal_mulai: $('#filter_tanggal_mulai').val(),
          tanggal_akhir: $('#filter_tanggal_akhir').val()
        };

        $.ajax({
          url: '<?php echo base_url("kantin/filter_riwayat"); ?>',
          type: 'POST',
          data: formData,
          success: function(response) {
            if (response.status === 'success') {
              // Clear existing rows
              table.clear();

              // Add new rows
              response.data.forEach(function(riwayat) {
                const badgeClass = riwayat.jenis === 'masuk' ? 'success' :
                                 (riwayat.jenis === 'keluar' ? 'danger' : 'warning');

                table.row.add([
                  new Date(riwayat.tanggal).toLocaleString('id-ID'),
                  riwayat.nama_menu,
                  '<span class="badge badge-' + badgeClass + '">' + riwayat.jenis.charAt(0).toUpperCase() + riwayat.jenis.slice(1) + '</span>',
                  riwayat.jumlah,
                  riwayat.stok_sebelum,
                  riwayat.stok_sesudah,
                  'Rp ' + parseInt(riwayat.harga_beli).toLocaleString('id-ID'),
                  riwayat.keterangan || '-',
                  riwayat.nama_user || 'System',
                ]);
              });

              table.draw();
            } else {
              alert('Error: ' + response.message);
            }
          },
          error: function() {
            alert('Terjadi kesalahan saat memfilter data');
          }
        });
      });

      // Handle reset filter
      $('#resetBtn').click(function() {
        $('#filterForm')[0].reset();
        location.reload();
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
