<!-- Edit Tabungan Content -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Tabungan Santri</h3>
      </div>
      <div class="card-body">
        <?php echo form_open('tabungan/edit/' . $tabungan->id, ['id' => 'tabunganForm']); ?>
          <div class="form-group">
            <label>Nama Santri</label>
            <input type="text" class="form-control" value="<?php echo $tabungan->nama_santri; ?>" readonly>
          </div>
          <div class="form-group">
            <label>Nomor Induk</label>
            <input type="text" class="form-control" value="<?php echo $tabungan->nomor_induk; ?>" readonly>
          </div>
          <div class="form-group">
            <label>Angkatan</label>
            <input type="text" class="form-control" value="<?php echo $tabungan->angkatan; ?>" readonly>
          </div>
          <div class="form-group">
            <label for="saldo_tabungan">Saldo Tabungan (Rp)</label>
            <input type="text" class="form-control rupiah-input" id="saldo_tabungan" name="saldo_tabungan" value="<?php echo set_value('saldo_tabungan', $tabungan->saldo_tabungan); ?>" placeholder="Masukkan saldo tabungan">
            <?php echo form_error('saldo_tabungan', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <label for="saldo_jajan">Saldo Jajan (Rp)</label>
            <input type="text" class="form-control rupiah-input" id="saldo_jajan" name="saldo_jajan" value="<?php echo set_value('saldo_jajan', $tabungan->saldo_jajan); ?>" placeholder="Masukkan saldo jajan">
            <?php echo form_error('saldo_jajan', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary">Batal</a>
          </div>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initValidation() {
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.validate !== 'undefined') {
      // Custom validator untuk input rupiah
      $.validator.addMethod("rupiah", function(value, element) {
        // Hapus semua karakter selain angka
        var cleanValue = value.replace(/[^0-9]/g, '');
        // Cek apakah berupa angka dan lebih dari atau sama dengan 0
        return this.optional(element) || (!isNaN(cleanValue) && parseInt(cleanValue) >= 0);
      }, "Jumlah harus berupa angka yang valid");

      $('#tabunganForm').validate({
        rules: {
          saldo_tabungan: {
            required: true,
            rupiah: true
          },
          saldo_jajan: {
            required: true,
            rupiah: true
          }
        },
        messages: {
          saldo_tabungan: {
            required: "Saldo tabungan wajib diisi",
            rupiah: "Saldo tabungan harus berupa angka yang valid"
          },
          saldo_jajan: {
            required: "Saldo jajan wajib diisi",
            rupiah: "Saldo jajan harus berupa angka yang valid"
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
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initValidation, 100);
    }
  }
  
  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initValidation);
  } else {
    initValidation();
  }
})();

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
