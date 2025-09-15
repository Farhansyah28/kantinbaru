<!-- Tambah Tabungan Content -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah Tabungan Santri</h3>
      </div>
      <div class="card-body">
        <?php echo form_open('tabungan/create', ['id' => 'tabunganForm']); ?>
          <div class="form-group">
            <label for="santri_id">Pilih Santri</label>
            <select class="form-control select2" id="santri_id" name="santri_id" style="width: 100%;">
              <option value="">-- Pilih Santri --</option>
              <?php foreach ($santris as $santri): ?>
                <option value="<?php echo $santri->id; ?>" <?php echo set_select('santri_id', $santri->id); ?>>
                  <?php echo $santri->nama . ' - ' . $santri->nomor_induk . ' (' . $santri->angkatan . ')'; ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php echo form_error('santri_id', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <label for="saldo_tabungan">Saldo Tabungan (Rp)</label>
            <input type="text" class="form-control rupiah-input" id="saldo_tabungan" name="saldo_tabungan" value="<?php echo set_value('saldo_tabungan', 0); ?>" placeholder="Masukkan saldo tabungan">
            <?php echo form_error('saldo_tabungan', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <label for="saldo_jajan">Saldo Jajan (Rp)</label>
            <input type="text" class="form-control rupiah-input" id="saldo_jajan" name="saldo_jajan" value="<?php echo set_value('saldo_jajan', 0); ?>" placeholder="Masukkan saldo jajan">
            <?php echo form_error('saldo_jajan', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary">Batal</a>
          </div>
        <?php echo form_close(); ?>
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

      $('#setoranForm').validate({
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
        required: "Jenis setoran wajib dipilih"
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