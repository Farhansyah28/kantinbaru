<!-- Create Santri Content -->
<div class="row">
  <div class="col-12">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Form Tambah Santri</h3>
      </div>
      <?php echo form_open_multipart('santri/create'); ?>
        <div class="card-body">
          <!-- Row 1: Identitas Dasar -->
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="nama">Nama Lengkap *</label>
                <input type="text" class="form-control <?php echo form_error('nama') ? 'is-invalid' : ''; ?>" id="nama" name="nama" value="<?php echo set_value('nama'); ?>" placeholder="Masukkan nama lengkap">
                <?php echo form_error('nama', '<div class="text-danger">', '</div>'); ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin *</label>
                <select class="form-control <?php echo form_error('jenis_kelamin') ? 'is-invalid' : ''; ?>" id="jenis_kelamin" name="jenis_kelamin">
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="L" <?php echo set_select('jenis_kelamin', 'L'); ?>>Laki-laki</option>
                  <option value="P" <?php echo set_select('jenis_kelamin', 'P'); ?>>Perempuan</option>
                </select>
                <?php echo form_error('jenis_kelamin', '<div class="text-danger">', '</div>'); ?>
              </div>
            </div>
          </div>

          <!-- Row 2: Data Akademik -->
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="angkatan">Angkatan *</label>
                <select class="form-control <?php echo form_error('angkatan') ? 'is-invalid' : ''; ?>" id="angkatan" name="angkatan">
                  <option value="">Pilih Angkatan</option>
                  <?php foreach($angkatan_options as $angkatan): ?>
                    <option value="<?php echo $angkatan; ?>" <?php echo set_select('angkatan', $angkatan); ?>>
                      Angkatan <?php echo $angkatan; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php echo form_error('angkatan', '<div class="text-danger">', '</div>'); ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="nomor_induk">Nomor Induk *</label>
                <div class="input-group">
                  <input type="text" class="form-control <?php echo form_error('nomor_induk') ? 'is-invalid' : ''; ?>" id="nomor_induk" name="nomor_induk" value="<?php echo set_value('nomor_induk', $next_nomor_induk); ?>" placeholder="Auto-generated">
                  <div class="input-group-append">
                    <button type="button" class="btn btn-secondary" id="generate-nomor" title="Generate nomor induk baru">
                      <i class="fas fa-sync"></i>
                    </button>
                  </div>
                </div>
                <small class="form-text text-muted" id="nomor-induk-info">
                  <i class="fas fa-info-circle"></i> Pilih angkatan terlebih dahulu untuk generate nomor induk
                </small>
                <?php echo form_error('nomor_induk', '<div class="text-danger">', '</div>'); ?>
              </div>
            </div>
          </div>

          <!-- Row 3: Data Wali -->
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label for="nama_wali">Nama Wali</label>
                <input type="text" class="form-control" id="nama_wali" name="nama_wali" value="<?php echo set_value('nama_wali'); ?>" placeholder="Masukkan nama wali">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="kontak_wali">Kontak Wali</label>
                <input type="text" class="form-control" id="kontak_wali" name="kontak_wali" value="<?php echo set_value('kontak_wali'); ?>" placeholder="Masukkan nomor kontak wali">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="hubungan_wali">Hubungan dengan Wali</label>
                <select class="form-control" id="hubungan_wali" name="hubungan_wali">
                  <option value="">Pilih Hubungan</option>
                  <option value="Ayah" <?php echo set_select('hubungan_wali', 'Ayah'); ?>>Ayah</option>
                  <option value="Ibu" <?php echo set_select('hubungan_wali', 'Ibu'); ?>>Ibu</option>
                  <option value="Kakek" <?php echo set_select('hubungan_wali', 'Kakek'); ?>>Kakek</option>
                  <option value="Nenek" <?php echo set_select('hubungan_wali', 'Nenek'); ?>>Nenek</option>
                  <option value="Paman" <?php echo set_select('hubungan_wali', 'Paman'); ?>>Paman</option>
                  <option value="Bibi" <?php echo set_select('hubungan_wali', 'Bibi'); ?>>Bibi</option>
                  <option value="Saudara" <?php echo set_select('hubungan_wali', 'Saudara'); ?>>Saudara</option>
                  <option value="Lainnya" <?php echo set_select('hubungan_wali', 'Lainnya'); ?>>Lainnya</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Row 4: Upload Foto -->
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="foto">Foto Santri</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*">
                    <label class="custom-file-label" for="foto">Pilih file</label>
                  </div>
                </div>
                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
              </div>
            </div>
            <div class="col-md-6">
              <!-- Preview area untuk foto -->
              <div class="form-group">
                <label>Preview Foto</label>
                <div id="foto-preview" class="border rounded p-2 text-center" style="min-height: 100px; background-color: #f8f9fa;">
                  <i class="fas fa-image text-muted fa-2x"></i>
                  <p class="text-muted mb-0">Foto akan muncul di sini</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan
          </button>
          <a href="<?php echo base_url('santri'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah dimuat
if (typeof jQuery === 'undefined') {
    // Fallback: tunggu jQuery dimuat
    var checkJQuery = setInterval(function() {
        if (typeof jQuery !== 'undefined') {
            clearInterval(checkJQuery);
            console.log('jQuery loaded, version:', jQuery.fn.jquery);
            initSantriForm();
        }
    }, 100);
} else {
    console.log('jQuery ready, version:', jQuery.fn.jquery);
    $(document).ready(function() {
        initSantriForm();
    });
}

function initSantriForm() {
    // Custom file input label
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });

    // Foto preview functionality
    $('#foto').on('change', function(e) {
        var file = e.target.files[0];
        var preview = $('#foto-preview');
        
        if (file) {
            // Validasi tipe file
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar!');
                $(this).val('');
                return;
            }
            
            // Validasi ukuran file (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2MB!');
                $(this).val('');
                return;
            }
            
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.html('<img src="' + e.target.result + '" class="img-fluid rounded" style="max-height: 150px;">');
            };
            reader.readAsDataURL(file);
        } else {
            preview.html('<i class="fas fa-image text-muted fa-2x"></i><p class="text-muted mb-0">Foto akan muncul di sini</p>');
        }
    });

    // Auto-generate nomor induk functionality
    function generateNomorInduk() {
        var angkatan = $('#angkatan').val();
        
        // Validasi: angkatan harus dipilih
        if (!angkatan) {
            alert('Pilih angkatan terlebih dahulu!');
            return;
        }
        
        var format = 'angkatan'; // Format baru berdasarkan angkatan
        
        // Show loading state
        $('#generate-nomor').prop('disabled', true);
        $('#generate-nomor i').removeClass('fa-sync').addClass('fa-spinner fa-spin');
        
        $.ajax({
            url: '<?php echo base_url("santri/get_next_nomor_induk"); ?>',
            method: 'POST',
            data: {
                format: format,
                angkatan: angkatan
            },
            success: function(response) {
                if (response.success) {
                    $('#nomor_induk').val(response.nomor_induk);
                    // Show success feedback
                    $('#nomor_induk').addClass('is-valid');
                    setTimeout(function() {
                        $('#nomor_induk').removeClass('is-valid');
                    }, 2000);
                    
                    // Update info text
                    var infoText = 'Format: ' + response.tahun + 'XXX (Angkatan ' + response.angkatan + ')';
                    $('#nomor-induk-info').text(infoText);
                    
                    console.log('Generated nomor induk:', response.nomor_induk, 'untuk angkatan', response.angkatan, 'tahun', response.tahun);
                } else {
                    console.error('Error generating nomor induk:', response.error);
                    alert('Gagal generate nomor induk: ' + response.error);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('Terjadi kesalahan saat generate nomor induk');
            },
            complete: function() {
                // Reset button state
                $('#generate-nomor').prop('disabled', false);
                $('#generate-nomor i').removeClass('fa-spinner fa-spin').addClass('fa-sync');
            }
        });
    }

    // Synchronous generate nomor induk untuk form submit
    function generateNomorIndukSync() {
        var angkatan = $('#angkatan').val();
        
        if (!angkatan) {
            return false;
        }
        
        var format = 'angkatan';
        var generated = false;
        
        // AJAX synchronous untuk generate nomor induk
        $.ajax({
            url: '<?php echo base_url("santri/get_next_nomor_induk"); ?>',
            method: 'POST',
            data: {
                format: format,
                angkatan: angkatan
            },
            async: false, // Synchronous request
            success: function(response) {
                if (response.success) {
                    $('#nomor_induk').val(response.nomor_induk);
                    
                    // Update info text
                    var infoText = 'Format: ' + response.tahun + 'XXX (Angkatan ' + response.angkatan + ')';
                    $('#nomor-induk-info').text(infoText);
                    
                    console.log('Generated nomor induk sync:', response.nomor_induk, 'untuk angkatan', response.angkatan, 'tahun', response.tahun);
                    generated = true;
                } else {
                    console.error('Error generating nomor induk sync:', response.error);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error sync:', error);
            }
        });
        
        return generated;
    }

    // Generate nomor induk saat tombol diklik
    $('#generate-nomor').on('click', function() {
        generateNomorInduk();
    });

    // Generate nomor induk saat angkatan berubah
    $('#angkatan').on('change', function() {
        if ($(this).val()) {
            // Clear nomor induk yang ada
            $('#nomor_induk').val('');
            // Generate nomor induk baru
            generateNomorInduk();
        } else {
            // Jika angkatan tidak dipilih, clear nomor induk
            $('#nomor_induk').val('');
            $('#nomor-induk-info').html('<i class="fas fa-info-circle"></i> Pilih angkatan terlebih dahulu untuk generate nomor induk');
        }
    });

    // Jangan auto-generate nomor induk saat halaman load
    // Biarkan user pilih angkatan dulu

    // Form validation enhancement
    $('form').on('submit', function(e) {
        var isValid = true;
        
        // Auto-generate nomor induk jika angkatan dipilih tapi nomor induk kosong
        var angkatan = $('#angkatan').val();
        var nomorInduk = $('#nomor_induk').val();
        
        if (angkatan && !nomorInduk) {
            // Generate nomor induk secara synchronous
            generateNomorIndukSync();
            // Update nomor induk value
            nomorInduk = $('#nomor_induk').val();
        }
        
        // Check required fields
        $('input[required], select[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            
            // Cek field mana yang kosong
            var emptyFields = [];
            $('input[required], select[required]').each(function() {
                if (!$(this).val()) {
                    var fieldName = $(this).prev('label').text().replace('*', '').trim();
                    emptyFields.push(fieldName);
                }
            });
            
            if (emptyFields.length > 0) {
                alert('Mohon lengkapi field yang wajib diisi:\n• ' + emptyFields.join('\n• '));
            }
        }
    });
}
</script>
