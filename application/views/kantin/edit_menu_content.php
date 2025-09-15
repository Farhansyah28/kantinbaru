<!-- Edit Menu Kantin Content -->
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
        <h3 class="card-title">Edit Menu Kantin</h3>
      </div>
      <div class="card-body">
        <form id="editMenuForm" method="post" action="<?php echo base_url('kantin/update_menu'); ?>" enctype="multipart/form-data" onsubmit="return validateForm()">
          <input type="hidden" name="id" value="<?php echo $menu->id; ?>">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="nama_menu">Nama Menu *</label>
                <input type="text" class="form-control" id="nama_menu" name="nama_menu" value="<?php echo $menu->nama_menu; ?>" required>
              </div>

              <div class="form-group">
                <label for="pemilik_id">Nama Pemilik *</label>
                <select class="form-control select2" id="pemilik_id" name="pemilik_id" required>
                  <option value="">Pilih atau ketik nama pemilik...</option>
                  <?php if(isset($pemiliks) && !empty($pemiliks)): ?>
                    <?php foreach($pemiliks as $pemilik): ?>
                      <option value="<?php echo $pemilik->pemilik; ?>" 
                        <?php echo ($menu->pemilik == $pemilik->pemilik) ? 'selected' : ''; ?>>
                        <?php echo $pemilik->pemilik; ?>
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
                <small class="form-text text-muted">
                  <i class="fas fa-info-circle"></i> 
                  Pilih pemilik yang sudah ada atau ketik nama pemilik baru
                </small>
              </div>

              <div class="form-group">
                <label for="kantin_id">Kantin *</label>
                <select class="form-control" id="kantin_id" name="kantin_id" required>
                  <option value="">Pilih Kantin</option>
                  <?php if(isset($kantins) && !empty($kantins)): ?>
                    <?php foreach($kantins as $kantin): ?>
                      <option value="<?php echo $kantin->id; ?>" 
                        <?php echo ($menu->kantin_id == $kantin->id) ? 'selected' : ''; ?>>
                        <?php echo $kantin->nama; ?> (<?php echo ucfirst($kantin->jenis); ?>)
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="kategori">Kategori *</label>
                <select class="form-control" id="kategori" name="kategori" required>
                  <option value="">Pilih Kategori</option>
                  <option value="makanan" <?php echo $menu->kategori == 'makanan' ? 'selected' : ''; ?>>Makanan</option>
                  <option value="minuman" <?php echo $menu->kategori == 'minuman' ? 'selected' : ''; ?>>Minuman</option>
                  <option value="snack" <?php echo $menu->kategori == 'snack' ? 'selected' : ''; ?>>Snack</option>
                  <option value="paket" <?php echo $menu->kategori == 'paket' ? 'selected' : ''; ?>>Paket</option>
                </select>
              </div>

              <div class="form-group">
                <label for="harga_jual">Harga Jual *</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" class="form-control" id="harga_jual" name="harga_jual" value="<?php echo $menu->harga_jual; ?>" min="0" required>
                </div>
              </div>

              <div class="form-group">
                <label for="harga_beli">Harga Beli *</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                  </div>
                  <input type="number" class="form-control" id="harga_beli" name="harga_beli" value="<?php echo $menu->harga_beli; ?>" min="0" required>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="stok">Stok *</label>
                <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $menu->stok; ?>" min="0" required>
              </div>

              <div class="form-group">
                <label for="status">Status *</label>
                <select class="form-control" id="status" name="status" required>
                  <option value="tersedia" <?php echo $menu->status == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                  <option value="tidak_tersedia" <?php echo $menu->status == 'tidak_tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
                </select>
              </div>

              <div class="form-group">
                <label for="gambar">Gambar Menu</label>
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="gambar" name="gambar" accept="image/*">
                  <label class="custom-file-label" for="gambar">Pilih gambar baru...</label>
                </div>
                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Biarkan kosong jika tidak ingin mengubah gambar.</small>

                <?php if ($menu->gambar): ?>
                  <div class="mt-2">
                    <img src="<?php echo base_url('uploads/menu/' . $menu->gambar); ?>" alt="Current Image" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                    <small class="form-text text-muted">Gambar saat ini</small>
                  </div>
                <?php endif; ?>
              </div>

              <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo $menu->deskripsi; ?></textarea>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="form-group">
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> Update Menu
                </button>
                <a href="<?php echo base_url('kantin/menu'); ?>" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// Fallback validation function
function validateForm() {
  console.log('Fallback validation started...');
  
  const namaMenu = document.getElementById('nama_menu').value.trim();
  const pemilik = document.getElementById('pemilik_id').value.trim();
  const kantinId = document.getElementById('kantin_id').value;
  const kategori = document.getElementById('kategori').value;
  const hargaJual = document.getElementById('harga_jual').value;
  const hargaBeli = document.getElementById('harga_beli').value;
  const stok = document.getElementById('stok').value;
  
  console.log('Fallback validation data:', {
    namaMenu, pemilik, kantinId, kategori, hargaJual, hargaBeli, stok
  });
  
  if (!namaMenu) {
    alert('Nama menu harus diisi!');
    document.getElementById('nama_menu').focus();
    return false;
  }
  
  if (!pemilik) {
    alert('Nama pemilik harus diisi!');
    document.getElementById('pemilik_id').focus();
    return false;
  }
  
  if (!kantinId) {
    alert('Kantin harus dipilih!');
    document.getElementById('kantin_id').focus();
    return false;
  }
  
  if (!kategori) {
    alert('Kategori harus dipilih!');
    document.getElementById('kategori').focus();
    return false;
  }
  
  if (!hargaJual || hargaJual <= 0) {
    alert('Harga jual harus diisi dan lebih dari 0!');
    document.getElementById('harga_jual').focus();
    return false;
  }
  
  if (!hargaBeli || hargaBeli < 0) {
    alert('Harga beli harus diisi dan tidak boleh negatif!');
    document.getElementById('harga_beli').focus();
    return false;
  }
  
  if (stok === '' || stok < 0) {
    alert('Stok harus diisi dan tidak boleh negatif!');
    document.getElementById('stok').focus();
    return false;
  }
  
  console.log('Fallback validation passed');
  return true;
}

// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initEditMenuPage() {
    if (typeof jQuery !== 'undefined') {
      // Initialize Select2 for pemilik dropdown
      $('#pemilik_id').select2({
        placeholder: 'Pilih atau ketik nama pemilik...',
        allowClear: true,
        tags: true, // Allow custom tags (new pemilik)
        ajax: {
          url: '<?php echo base_url("kantin/search_pemilik"); ?>',
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
              q: params.term
            };
          },
          processResults: function (data) {
            return {
              results: data
            };
          },
          cache: true
        },
        minimumInputLength: 1
      });

      // Handle file input label change
      $('#gambar').change(function() {
        const fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName || 'Pilih gambar baru...');
      });

      // Form validation
      $('#editMenuForm').submit(function(e) {
        console.log('Form submission started...');
        
        const namaMenu = $('#nama_menu').val().trim();
        const pemilik = $('#pemilik_id').val().trim();
        const kantinId = $('#kantin_id').val();
        const kategori = $('#kategori').val();
        const hargaJual = $('#harga_jual').val();
        const hargaBeli = $('#harga_beli').val();
        const stok = $('#stok').val();
        
        console.log('Form data:', {
          namaMenu, pemilik, kantinId, kategori, hargaJual, hargaBeli, stok
        });

        if (!namaMenu) {
          e.preventDefault();
          console.log('Validation failed: Nama menu kosong');
          alert('Nama menu harus diisi!');
          $('#nama_menu').focus();
          return false;
        }

        if (!pemilik) {
          e.preventDefault();
          alert('Nama pemilik harus diisi!');
          $('#pemilik_id').focus();
          return false;
        }

        if (!kantinId) {
          e.preventDefault();
          alert('Kantin harus dipilih!');
          $('#kantin_id').focus();
          return false;
        }

        if (!kategori) {
          e.preventDefault();
          alert('Kategori harus dipilih!');
          $('#kategori').focus();
          return false;
        }

        if (!hargaJual || hargaJual <= 0) {
          e.preventDefault();
          alert('Harga jual harus diisi dan lebih dari 0!');
          $('#harga_jual').focus();
          return false;
        }

        if (!hargaBeli || hargaBeli <= 0) {
          e.preventDefault();
          alert('Harga beli harus diisi dan lebih dari 0!');
          $('#harga_beli').focus();
          return false;
        }

        if (stok === '' || stok < 0) {
          e.preventDefault();
          alert('Stok harus diisi dan tidak boleh negatif!');
          $('#stok').focus();
          return false;
        }

        // Check file size if file is selected
        const fileInput = $('#gambar')[0];
        if (fileInput.files.length > 0) {
          const fileSize = fileInput.files[0].size; // in bytes
          const maxSize = 2 * 1024 * 1024; // 2MB

          if (fileSize > maxSize) {
            e.preventDefault();
            alert('Ukuran file gambar maksimal 2MB!');
            return false;
          }
        }
        
        console.log('Form validation passed, submitting...');
      });
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initEditMenuPage, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEditMenuPage);
  } else {
    initEditMenuPage();
  }
})();
</script>
