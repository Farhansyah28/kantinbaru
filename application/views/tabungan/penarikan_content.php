<!-- Penarikan Tabungan Content -->
<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-minus-circle text-warning"></i> Penarikan Tabungan
        </h3>
      </div>
      <div class="card-body">
        <?php echo form_open('tabungan/penarikan', ['id' => 'penarikanForm']); ?>
          <div class="form-group">
            <label for="santri_id">Pilih Santri *</label>
            <select class="form-control select2" id="santri_id" name="santri_id" style="width: 100%;">
              <option value="">-- Pilih Santri --</option>
              <?php foreach ($santris as $santri): ?>
                <option value="<?php echo $santri->id; ?>" 
                        data-tabungan="<?php echo $santri->saldo_tabungan; ?>" 
                        data-jajan="<?php echo $santri->saldo_jajan; ?>"
                        <?php echo set_select('santri_id', $santri->id); ?>>
                  <?php echo $santri->nama; ?> (<?php echo $santri->nomor_induk; ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <?php echo form_error('santri_id', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <label for="jenis">Jenis Penarikan</label>
            <select class="form-control" id="jenis" name="jenis">
              <option value="jajan" <?php echo set_select('jenis', 'jajan'); ?>>Jajan</option>
              <option value="tabungan" <?php echo set_select('jenis', 'tabungan'); ?>>Tabungan</option>
            </select>
            <?php echo form_error('jenis', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <label for="jumlah">Jumlah Penarikan</label>
            <input type="text" class="form-control rupiah-input" id="jumlah" name="jumlah" value="<?php echo set_value('jumlah'); ?>" placeholder="Masukkan jumlah penarikan">
            <?php echo form_error('jumlah', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <div class="row">
              <div class="col-md-6">
                <select class="form-control" id="template_keterangan" name="template_keterangan">
                  <option value="">-- Pilih Template Keterangan --</option>
                  <option value="Potong rambut">Potong Rambut</option>
                  <option value="Kas kelas">Kas Kelas</option>
                  <option value="Kas kamar">Kas Kamar</option>
                  <option value="Surat jalan">Surat Jalan</option>
                  <option value="manual">Input Manual</option>
                </select>
              </div>
              <div class="col-md-6">
                <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Keterangan akan terisi otomatis atau isi manual"><?php echo set_value('keterangan'); ?></textarea>
              </div>
            </div>
            <?php echo form_error('keterangan', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-warning btn-lg">
              <i class="fas fa-save"></i> Simpan Penarikan
            </button>
            <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary btn-lg">
              <i class="fas fa-times"></i> Batal
            </a>
          </div>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
  
  <!-- Preview Saldo Card -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-wallet text-info"></i> Saldo Santri
        </h3>
      </div>
      <div class="card-body" id="saldo-preview">
        <div class="text-center text-muted">
          <i class="fas fa-user-circle fa-3x mb-3"></i>
          <p>Pilih santri untuk melihat saldo</p>
        </div>
      </div>
    </div>
    
    <!-- Quick Actions Card -->
    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-bolt text-warning"></i> Aksi Cepat
        </h3>
      </div>
      <div class="card-body">
        <div class="btn-group-vertical w-100" role="group">
          <button type="button" class="btn btn-warning btn-sm mb-2" onclick="setJumlah(10000)">
            <i class="fas fa-coins"></i> Rp 10.000
          </button>
          <button type="button" class="btn btn-warning btn-sm mb-2" onclick="setJumlah(25000)">
            <i class="fas fa-coins"></i> Rp 25.000
          </button>
          <button type="button" class="btn btn-warning btn-sm mb-2" onclick="setJumlah(50000)">
            <i class="fas fa-coins"></i> Rp 50.000
          </button>
          <button type="button" class="btn btn-warning btn-sm" onclick="setJumlah(100000)">
            <i class="fas fa-coins"></i> Rp 100.000
          </button>
        </div>
      </div>
    </div>
    
    <!-- Penarikan Massal Card -->
    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-users text-danger"></i> Penarikan Massal
        </h3>
      </div>
      <div class="card-body">
        <a href="<?php echo base_url('tabungan/penarikan_massal'); ?>" class="btn btn-danger btn-block">
          <i class="fas fa-users"></i> Penarikan Massal
        </a>
        <small class="text-muted d-block mt-2">
          <i class="fas fa-info-circle"></i> Penarikan untuk multiple santri sekaligus
        </small>
      </div>
    </div>
  </div>
</div>

<script>
window.addEventListener('load', function() {
  // Wait for all scripts to load
  var checkScripts = function() {
    if (typeof $ !== 'undefined' && typeof $.fn.validate !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
      initializePage();
    } else {
      setTimeout(checkScripts, 100);
    }
  };

  var initializePage = function() {
    $(document).ready(function() {
      // Initialize Select2 with search enabled
      $('.select2').select2({
        placeholder: '-- Pilih Santri --',
        allowClear: true,
        width: '100%',
        minimumResultsForSearch: 1 // Always show search box
      });

      // Add focus event using a more reliable method
      $('.select2').on('select2:open', function(e) {
        console.log('Select2 opened for element:', e.target.id);
        // Use a more specific approach
        setTimeout(function() {
          // Try the most common selector first
          var $searchField = $('.select2-container--open .select2-search__field');

          if ($searchField.length === 0) {
            // Try alternative selectors
            $searchField = $('.select2-dropdown .select2-search__field');
          }

          if ($searchField.length === 0) {
            // Last resort
            $searchField = $('input.select2-search__field:visible').first();
          }

          if ($searchField.length > 0) {
            $searchField.focus();
            $searchField.select(); // Also select the text
            console.log('Auto-focus successful on:', $searchField.attr('class'));
          } else {
            console.warn('Search field not found with any selector');
          }
        }, 50); // Shorter timeout
      });

      // Custom validator untuk input rupiah
      $.validator.addMethod("rupiah", function(value, element) {
        // Hapus semua karakter selain angka
        var cleanValue = value.replace(/[^0-9]/g, '');
        // Cek apakah berupa angka dan lebih dari 0
        return this.optional(element) || (!isNaN(cleanValue) && parseInt(cleanValue) > 0);
      }, "Jumlah harus berupa angka yang valid");

      $('#penarikanForm').validate({
    rules: {
      santri_id: {
        required: true
      },
      jenis: {
        required: true
      },
      jumlah: {
        required: true,
        rupiah: true
      }
    },
    messages: {
      santri_id: {
        required: "Santri wajib dipilih"
      },
      jenis: {
        required: "Jenis penarikan wajib dipilih"
      },
      jumlah: {
        required: "Jumlah wajib diisi",
        rupiah: "Jumlah harus berupa angka yang valid"
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  });
};

  // Start checking scripts
  checkScripts();
});

// Rupiah Input Formatter
function formatRupiahInput(input) {
  let value = input.value.replace(/[^0-9]/g, '');
  if (value) {
    value = parseInt(value).toLocaleString('id-ID');
  }
  input.value = value;
  input.setAttribute('data-value', input.value.replace(/[^0-9]/g, ''));
}

// Function untuk update preview saldo
function updateSaldoPreview(nama, tabungan, jajan) {
  const saldoPreview = document.getElementById('saldo-preview');
  saldoPreview.innerHTML = `
    <div class="text-center">
      <h5 class="text-primary mb-3">${nama}</h5>
      <div class="row">
        <div class="col-6">
          <div class="card bg-light">
            <div class="card-body p-2">
              <h6 class="card-title text-success mb-1">
                <i class="fas fa-piggy-bank"></i> Tabungan
              </h6>
              <h4 class="text-success mb-0">${formatRupiah(tabungan)}</h4>
            </div>
          </div>
        </div>
        <div class="col-6">
          <div class="card bg-light">
            <div class="card-body p-2">
              <h6 class="card-title text-info mb-1">
                <i class="fas fa-coins"></i> Jajan
              </h6>
              <h4 class="text-info mb-0">${formatRupiah(jajan)}</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  `;
}

function resetSaldoPreview() {
  const saldoPreview = document.getElementById('saldo-preview');
  saldoPreview.innerHTML = `
    <div class="text-center text-muted">
      <i class="fas fa-user-circle fa-3x mb-3"></i>
      <p>Pilih santri untuk melihat saldo</p>
    </div>
  `;
}

// Function untuk quick actions
function setJumlah(amount) {
  const jumlahInput = document.getElementById('jumlah');
  jumlahInput.value = amount.toLocaleString('id-ID');
  jumlahInput.setAttribute('data-value', amount);
  jumlahInput.focus();
}

// Function untuk format rupiah
function formatRupiah(amount) {
  return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initRupiahInput() {
    if (typeof jQuery !== 'undefined') {
      $('.rupiah-input').each(function() {
        if ($(this).val()) {
          formatRupiahInput(this);
        }
      });
      
      $('.rupiah-input').on('input', function() {
        formatRupiahInput(this);
      });
      
      $('.rupiah-input').on('blur', function() {
        formatRupiahInput(this);
      });
      
      // Handle template keterangan
      $('#template_keterangan').on('change', function() {
        const selectedValue = $(this).val();
        const keteranganTextarea = $('#keterangan');
        
        if (selectedValue && selectedValue !== 'manual') {
          keteranganTextarea.val(selectedValue);
        } else if (selectedValue === 'manual') {
          keteranganTextarea.val('').focus();
        }
      });
      
      // Set default jenis penarikan ke "jajan"
      $('#jenis').val('jajan');
      
      // Preview saldo saat santri dipilih
      $('#santri_id').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const tabungan = selectedOption.data('tabungan') || 0;
        const jajan = selectedOption.data('jajan') || 0;
        const nama = selectedOption.text();
        
        if ($(this).val()) {
          updateSaldoPreview(nama, tabungan, jajan);
        } else {
          resetSaldoPreview();
        }
      });
      
      // Konversi ke angka murni sebelum submit
      $('form').on('submit', function() {
        $('.rupiah-input').each(function() {
          $(this).val($(this).data('value') || $(this).val().replace(/[^0-9]/g, ''));
        });
      });
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initRupiahInput, 100);
    }
  }
  
  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRupiahInput);
  } else {
    initRupiahInput();
  }
})();
</script>