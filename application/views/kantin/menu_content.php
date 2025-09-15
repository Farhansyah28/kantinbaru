<!-- Menu Kantin Content -->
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
        <h3 class="card-title">Daftar Menu Kantin</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('kantin/create_menu'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Menu
          </a>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped text-nowrap" id="menuTable">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Menu</th>
              <?php if (!is_operator()): ?>
              <th>Kantin</th>
              <?php endif; ?>
              <th>Nama Pemilik</th>
              <?php if (!is_operator()): ?>
              <th>Kategori</th>
              <?php endif; ?>
              <th>Harga Jual</th>
              <th>Harga Beli</th>
              <?php if (!is_operator()): ?>
              <th>Margin</th>
              <?php endif; ?>
              <th>Stok</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($menu_kantin)): ?>
              <?php $no = 1; ?>
              <?php foreach ($menu_kantin as $menu): ?>
                <tr>
                  <td class="text-center"><?php echo $no++; ?></td>
                  <td><?php echo $menu->nama_menu; ?></td>
                  <?php if (!is_operator()): ?>
                  <td><?php echo $menu->nama_kantin ?: 'Tidak ada'; ?></td>
                  <?php endif; ?>
                  <td>
                    <span class="text-primary font-weight-bold"><?php echo $menu->pemilik ?: 'Tidak ada'; ?></span>
                  </td>
                  <?php if (!is_operator()): ?>
                  <td>
                    <span class="badge badge-info"><?php echo $menu->kategori; ?></span>
                  </td>
                  <?php endif; ?>
                  <td>Rp <?php echo number_format($menu->harga); ?></td>
                  <td>Rp <?php echo number_format($menu->harga_beli); ?></td>
                  <?php if (!is_operator()): ?>
                  <td>
                    <?php 
                    $margin = $menu->harga - $menu->harga_beli;
                    $margin_percent = $menu->harga_beli > 0 ? ($margin / $menu->harga_beli) * 100 : 0;
                    $badge_class = $margin > 0 ? 'success' : ($margin == 0 ? 'warning' : 'danger');
                    ?>
                    <span class="badge badge-<?php echo $badge_class; ?>">
                      Rp <?php echo number_format($margin); ?>
                      <small>(<?php echo number_format($margin_percent, 1); ?>%)</small>
                    </span>
                  </td>
                  <?php endif; ?>
                  <td>
                    <span class="badge badge-<?php echo $menu->stok > 10 ? 'success' : ($menu->stok > 0 ? 'warning' : 'danger'); ?>">
                      <?php echo $menu->stok; ?>
                    </span>
                  </td>
                  <td>
                    <span class="badge badge-<?php echo $menu->status == 'tersedia' ? 'success' : 'secondary'; ?>">
                      <?php echo ucfirst($menu->status); ?>
                    </span>
                  </td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <a href="<?php echo base_url('kantin/edit_menu/' . $menu->id); ?>" class="btn btn-warning" title="Edit Menu">
                        <i class="fas fa-edit"></i>
                      </a>
                      <button type="button" class="btn btn-info update-harga" data-toggle="modal" data-target="#hargaModal"
                              data-menu-id="<?php echo $menu->id; ?>" data-menu-name="<?php echo $menu->nama_menu; ?>"
                              data-harga-jual="<?php echo $menu->harga; ?>" data-harga-beli="<?php echo $menu->harga_beli; ?>" title="Update Harga">
                        <i class="fas fa-dollar-sign"></i>
                      </button>
                      <button type="button" class="btn btn-primary update-stok" data-toggle="modal" data-target="#stokModal"
                              data-menu-id="<?php echo $menu->id; ?>" data-menu-name="<?php echo $menu->nama_menu; ?>"
                              data-current-stok="<?php echo $menu->stok; ?>" data-harga-beli="<?php echo $menu->harga_beli; ?>" title="Update Stok">
                        <i class="fas fa-boxes"></i>
                      </button>
                      <a href="<?php echo base_url('kantin/riwayat_stok_menu/' . $menu->id); ?>" class="btn btn-info" title="Riwayat Stok">
                        <i class="fas fa-history"></i>
                      </a>
                      <a href="<?php echo base_url('kantin/delete_menu/' . $menu->id); ?>" class="btn btn-danger"
                         onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')" title="Hapus Menu">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="<?php echo is_operator() ? '8' : '11'; ?>" class="text-center">Tidak ada data menu kantin</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Update Harga Jual dan Beli -->
<div class="modal fade" id="hargaModal" tabindex="-1" role="dialog" aria-labelledby="hargaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="hargaModalLabel">Update Harga Menu</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="hargaForm">
          <input type="hidden" id="menu_id_harga" name="menu_id">
          
          <div class="form-group">
            <label for="menu_name_harga">Nama Menu</label>
            <input type="text" class="form-control" id="menu_name_harga" readonly>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="harga_beli_current">Harga Beli Saat Ini</label>
                <input type="text" class="form-control" id="harga_beli_current" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="harga_jual_current">Harga Jual Saat Ini</label>
                <input type="text" class="form-control" id="harga_jual_current" readonly>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="harga_beli_baru">Harga Beli Baru *</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" class="form-control" id="harga_beli_baru" name="harga_beli_baru" min="0" required>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="harga_jual_baru">Harga Jual Baru *</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" class="form-control" id="harga_jual_baru" name="harga_jual_baru" min="0" required>
                </div>
              </div>
            </div>
          </div>
          
          <div class="form-group">
            <label for="keterangan_harga">Keterangan</label>
            <textarea class="form-control" id="keterangan_harga" name="keterangan" rows="3" placeholder="Alasan perubahan harga..."></textarea>
          </div>
          
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Info:</strong> Perubahan harga akan mempengaruhi semua transaksi selanjutnya dan perhitungan margin.
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="saveHargaBtn">Update Harga</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Update Stok -->
<div class="modal fade" id="stokModal" tabindex="-1" role="dialog" aria-labelledby="stokModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="stokModalLabel">Update Stok Menu</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="stokForm">
          <input type="hidden" id="menu_id_stok" name="menu_id">

          <div class="form-group">
            <label for="menu_name_stok">Nama Menu</label>
            <input type="text" class="form-control" id="menu_name_stok" readonly>
          </div>

          <div class="form-group">
            <label for="current_stok">Stok Saat Ini</label>
            <input type="number" class="form-control" id="current_stok" readonly>
          </div>

          <div class="form-group">
            <label for="jenis_stok">Jenis Update</label>
            <select class="form-control" id="jenis_stok" name="jenis" required>
              <option value="">Pilih Jenis</option>
              <option value="masuk">Barang Masuk</option>
              <option value="keluar">Barang Keluar</option>
              <option value="adjustment">Penyesuaian Stok</option>
            </select>
          </div>

          <div class="form-group">
            <label for="jumlah_stok">Jumlah</label>
            <input type="number" class="form-control" id="jumlah_stok" name="jumlah" min="1" required>
            <small class="form-text text-muted">
              Untuk penyesuaian stok, masukkan jumlah stok akhir yang diinginkan
            </small>
          </div>

          <div class="form-group" id="hargaGroupStok">
            <label for="harga_beli_stok">Harga Beli (per item)</label>
            <input type="number" class="form-control" id="harga_beli_stok" name="harga_beli" min="0">
          </div>

          <div class="form-group">
            <label for="keterangan_stok">Keterangan</label>
            <textarea class="form-control" id="keterangan_stok" name="keterangan" rows="3"></textarea>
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
  function initMenuPage() {
    if (typeof jQuery !== 'undefined') {
      // Initialize DataTable
      $('#menuTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        order: [[1, 'asc']], // Sort by nama menu (kolom ke-1 setelah No)
        language: {
          search: "_INPUT_",
          searchPlaceholder: "Cari menu...",
          zeroRecords: "Tidak ditemukan data menu",
          emptyTable: "Belum ada data menu"
        },
        columnDefs: [
          { 
            orderable: false, 
            targets: [0, 10] // No dan Aksi tidak bisa di-sort
          },
          { 
            orderable: true, 
            targets: [1, 2, 3, 4, 5, 6, 7, 8, 9] // Semua kolom data bisa di-sort
          },
          {
            className: 'text-center',
            targets: [0] // No column center alignment
          }
        ],
        createdRow: function(row, data, dataIndex) {
          // Add data attribute for sorting
          $(row).attr('data-sort-index', dataIndex);
        },
        drawCallback: function() {
          // Re-number rows after sorting/filtering
          var table = $('#menuTable').DataTable();
          var info = table.page.info();
          var start = info.start;
          
          $('#menuTable tbody tr').each(function(index) {
            $(this).find('td:first').text(start + index + 1);
          });
        }
      });
      
      // Handle modal show for harga update
      $('#hargaModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const menuId = button.data('menu-id');
        const menuName = button.data('menu-name');
        const hargaJual = button.data('harga-jual');
        const hargaBeli = button.data('harga-beli');

        const modal = $(this);
        modal.find('#menu_id_harga').val(menuId);
        modal.find('#menu_name_harga').val(menuName);
        modal.find('#harga_jual_current').val('Rp ' + parseInt(hargaJual).toLocaleString());
        modal.find('#harga_beli_current').val('Rp ' + parseInt(hargaBeli).toLocaleString());
        modal.find('#harga_jual_baru').val(hargaJual);
        modal.find('#harga_beli_baru').val(hargaBeli);
        modal.find('#keterangan_harga').val('');
      });
      
      // Handle save harga
      $('#saveHargaBtn').click(function() {
        const formData = {
          menu_id: $('#menu_id_harga').val(),
          harga_jual_baru: $('#harga_jual_baru').val(),
          harga_beli_baru: $('#harga_beli_baru').val(),
          keterangan: $('#keterangan_harga').val()
        };
        
        if (!formData.menu_id || !formData.harga_jual_baru || !formData.harga_beli_baru) {
          alert('Data yang diperlukan tidak lengkap!');
          return;
        }
        
        if (parseFloat(formData.harga_jual_baru) <= 0) {
          alert('Harga jual harus lebih dari 0!');
          return;
        }
        
        if (parseFloat(formData.harga_beli_baru) <= 0) {
          alert('Harga beli harus lebih dari 0!');
          return;
        }
        
        if (parseFloat(formData.harga_jual_baru) < parseFloat(formData.harga_beli_baru)) {
          alert('Harga jual tidak boleh lebih kecil dari harga beli!');
          return;
        }
        
        $.ajax({
          url: '<?php echo base_url("kantin/update_harga_batch"); ?>',
          type: 'POST',
          data: formData,
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success') {
              alert('Harga berhasil diupdate!');
              $('#hargaModal').modal('hide');
              location.reload();
            } else {
              alert('Error: ' + response.message);
            }
          },
          error: function() {
            alert('Terjadi kesalahan saat mengupdate harga!');
          }
        });
      });
      
      // Handle modal show for stok update
      $('#stokModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const menuId = button.data('menu-id');
        const menuName = button.data('menu-name');
        const currentStok = button.data('current-stok');
        const hargaBeli = button.data('harga-beli');

        const modal = $(this);
        modal.find('#menu_id_stok').val(menuId);
        modal.find('#menu_name_stok').val(menuName);
        modal.find('#current_stok').val(currentStok);
        modal.find('#harga_beli_stok').val(hargaBeli);
        modal.find('#jenis_stok').val('');
        modal.find('#jumlah_stok').val('');
        modal.find('#keterangan_stok').val('');
        $('#hargaGroupStok').hide();
      });
      
      // Handle jenis change for stok
      $('#jenis_stok').change(function() {
        const jenis = $(this).val();
        const hargaGroup = $('#hargaGroupStok');

        if (jenis === 'masuk') {
          hargaGroup.show();
          $('#harga_beli_stok').attr('required', 'required');
        } else {
          hargaGroup.hide();
          $('#harga_beli_stok').removeAttr('required');
        }

        // Update placeholder untuk jumlah
        const jumlahInput = $('#jumlah_stok');
        if (jenis === 'adjustment') {
          jumlahInput.attr('placeholder', 'Stok akhir yang diinginkan');
        } else {
          jumlahInput.attr('placeholder', 'Jumlah barang');
        }
      });
      
      // Handle save stok
      $('#saveStokBtn').click(function() {
        const formData = {
          menu_id: $('#menu_id_stok').val(),
          jenis: $('#jenis_stok').val(),
          jumlah: $('#jumlah_stok').val(),
          harga_beli: $('#harga_beli_stok').val() || 0,
          keterangan: $('#keterangan_stok').val()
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
      setTimeout(initMenuPage, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMenuPage);
  } else {
    initMenuPage();
  }
})();
</script>
