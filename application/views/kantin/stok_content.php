<!-- Management Stok Content -->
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
        <h3 class="card-title">Management Stok Menu Kantin</h3>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped text-nowrap" id="stokTable">
          <thead>
            <tr>
              <th>Nama Menu</th>
              <th>Kategori</th>
              <th>Stok Saat Ini</th>
              <th>Harga Beli</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($menu_kantin)): ?>
              <?php foreach ($menu_kantin as $menu): ?>
                <tr>
                  <td><?php echo $menu->nama_menu; ?></td>
                  <td>
                    <span class="badge badge-info"><?php echo $menu->kategori; ?></span>
                  </td>
                  <td>
                    <span class="badge badge-<?php echo $menu->stok > 10 ? 'success' : ($menu->stok > 0 ? 'warning' : 'danger'); ?>">
                      <?php echo $menu->stok; ?>
                    </span>
                  </td>
                  <td>Rp <?php echo number_format($menu->harga_beli); ?></td>
                  <td>
                    <span class="badge badge-<?php echo $menu->status == 'tersedia' ? 'success' : 'secondary'; ?>">
                      <?php echo ucfirst($menu->status); ?>
                    </span>
                  </td>
                  <td>
                    <button type="button" class="btn btn-primary btn-sm update-stok" data-toggle="modal" data-target="#stokModal"
                            data-menu-id="<?php echo $menu->id; ?>" data-menu-name="<?php echo $menu->nama_menu; ?>"
                            data-current-stok="<?php echo $menu->stok; ?>" data-harga-beli="<?php echo $menu->harga_beli; ?>" title="Update Stok">
                      <i class="fas fa-edit"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">Tidak ada data menu kantin</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Update Stok -->
<div class="modal fade" id="stokModal" tabindex="-1" role="dialog" aria-labelledby="stokModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="stokModalLabel">Update Stok Menu</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="stokForm">
          <input type="hidden" id="menu_id" name="menu_id">

          <div class="form-group">
            <label for="menu_name">Nama Menu</label>
            <input type="text" class="form-control" id="menu_name" readonly>
          </div>

          <div class="form-group">
            <label for="current_stok">Stok Saat Ini</label>
            <input type="number" class="form-control" id="current_stok" readonly>
          </div>

          <div class="form-group">
            <label for="jenis">Jenis Update</label>
            <select class="form-control" id="jenis" name="jenis" required>
              <option value="">Pilih Jenis</option>
              <option value="masuk">Barang Masuk</option>
              <option value="keluar">Barang Keluar</option>
              <option value="adjustment">Penyesuaian Stok</option>
            </select>
          </div>

          <div class="form-group">
            <label for="jumlah">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
            <small class="form-text text-muted">
              Untuk penyesuaian stok, masukkan jumlah stok akhir yang diinginkan
            </small>
          </div>

          <div class="form-group" id="hargaGroup">
            <label for="harga_beli">Harga Beli (per item)</label>
            <input type="number" class="form-control" id="harga_beli" name="harga_beli" min="0">
          </div>

          <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="saveStokBtn">Simpan</button>
      </div>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initStokPage() {
    if (typeof jQuery !== 'undefined') {
      // Initialize DataTable
      $('#stokTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        order: [[2, 'asc']],
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Cari menu...",
          zeroRecords: "Tidak ditemukan data menu",
          emptyTable: "Belum ada data menu"
        }
      });

      // Handle modal show
      $('#stokModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const menuId = button.data('menu-id');
        const menuName = button.data('menu-name');
        const currentStok = button.data('current-stok');
        const hargaBeli = button.data('harga-beli');

        const modal = $(this);
        modal.find('#menu_id').val(menuId);
        modal.find('#menu_name').val(menuName);
        modal.find('#current_stok').val(currentStok);
        modal.find('#harga_beli').val(hargaBeli);
      });

      // Handle jenis change
      $('#jenis').change(function() {
        const jenis = $(this).val();
        const hargaGroup = $('#hargaGroup');

        if (jenis === 'masuk') {
          hargaGroup.show();
          $('#harga_beli').attr('required', 'required');
        } else {
          hargaGroup.hide();
          $('#harga_beli').removeAttr('required');
        }

        // Update placeholder untuk jumlah
        const jumlahInput = $('#jumlah');
        if (jenis === 'adjustment') {
          jumlahInput.attr('placeholder', 'Stok akhir yang diinginkan');
        } else {
          jumlahInput.attr('placeholder', 'Jumlah barang');
        }
      });

      // Handle save stok
      $('#saveStokBtn').click(function() {
        const formData = {
          menu_id: $('#menu_id').val(),
          jenis: $('#jenis').val(),
          jumlah: $('#jumlah').val(),
          harga_beli: $('#harga_beli').val() || 0,
          keterangan: $('#keterangan').val()
        };

        if (!formData.jenis || !formData.jumlah) {
          alert('Harap lengkapi semua field yang diperlukan');
          return;
        }

        $.ajax({
          url: '<?php echo base_url("kantin/update_stok"); ?>',
          type: 'POST',
          data: formData,
          dataType: 'json',
          success: function(response) {
            console.log('Response:', response); // Debug log
            if (response && response.status === 'success') {
              alert('Stok berhasil diupdate!');
              $('#stokModal').modal('hide');
              location.reload();
            } else {
              alert('Error: ' + (response.message || 'Terjadi kesalahan tidak diketahui'));
            }
          },
          error: function(xhr, status, error) {
            console.log('AJAX Error:', xhr.responseText); // Debug log
            try {
              var response = JSON.parse(xhr.responseText);
              alert('Error: ' + (response.message || 'Terjadi kesalahan saat mengupdate stok'));
            } catch (e) {
              alert('Error: Terjadi kesalahan saat mengupdate stok');
            }
          }
        });
      });
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initStokPage, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStokPage);
  } else {
    initStokPage();
  }
})();
</script>
