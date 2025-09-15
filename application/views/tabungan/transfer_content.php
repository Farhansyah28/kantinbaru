<!-- Transfer Kategori Tabungan Content -->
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
        <h3 class="card-title">Transfer Kategori Tabungan</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
      <div class="card-body">
        <form action="<?php echo base_url('tabungan/transfer'); ?>" method="post">
          <div class="row">
            <!-- Pilih Santri -->
            <div class="col-md-6">
              <div class="form-group">
                <label for="santri_id">Pilih Santri</label>
                <select class="form-control select2" id="santri_id" name="santri_id" style="width: 100%;">
                  <option value="">-- Pilih Santri --</option>
                  <?php foreach ($santris as $santri): ?>
                    <option value="<?php echo $santri->id; ?>" <?php echo set_select('santri_id', $santri->id); ?>>
                      <?php echo $santri->nama; ?> (<?php echo $santri->nomor_induk; ?>) -
                      Tabungan: <?php echo format_rupiah($santri->saldo_tabungan); ?>,
                      Jajan: <?php echo format_rupiah($santri->saldo_jajan); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php echo form_error('santri_id', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>

            <!-- Kategori Asal -->
            <div class="col-md-3">
              <div class="form-group">
                <label for="dari_kategori">Dari Kategori</label>
                <select class="form-control" id="dari_kategori" name="dari_kategori">
                  <option value="">-- Pilih Kategori --</option>
                  <option value="tabungan" <?php echo set_select('dari_kategori', 'tabungan'); ?>>Tabungan</option>
                  <option value="jajan" <?php echo set_select('dari_kategori', 'jajan'); ?>>Jajan</option>
                </select>
                <?php echo form_error('dari_kategori', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>

            <!-- Kategori Tujuan -->
            <div class="col-md-3">
              <div class="form-group">
                <label for="ke_kategori">Ke Kategori</label>
                <select class="form-control" id="ke_kategori" name="ke_kategori">
                  <option value="">-- Pilih Kategori --</option>
                  <option value="tabungan" <?php echo set_select('ke_kategori', 'tabungan'); ?>>Tabungan</option>
                  <option value="jajan" <?php echo set_select('ke_kategori', 'jajan'); ?>>Jajan</option>
                </select>
                <?php echo form_error('ke_kategori', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>
          </div>

          <!-- Jumlah Transfer -->
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="jumlah">Jumlah Transfer</label>
                <input type="text" class="form-control rupiah-input" id="jumlah" name="jumlah"
                       value="<?php echo set_value('jumlah'); ?>" placeholder="Masukkan jumlah transfer">
                <?php echo form_error('jumlah', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>
          </div>

          <!-- Info Saldo -->
          <div id="saldo-info" class="row" style="display: none;">
            <div class="col-md-12">
              <div class="alert alert-info">
                <h5><i class="icon fas fa-info"></i> Informasi Saldo</h5>
                <div class="row">
                  <div class="col-md-6">
                    <strong>Saldo Tabungan:</strong> <span id="saldo-tabungan">-</span><br>
                    <strong>Saldo Jajan:</strong> <span id="saldo-jajan">-</span>
                  </div>
                  <div class="col-md-6">
                    <strong>Total Saldo:</strong> <span id="total-saldo">-</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-exchange-alt"></i> Transfer
            </button>
            <button type="reset" class="btn btn-secondary">Reset</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  function initTransferForm() {
    if (typeof jQuery !== 'undefined') {
      // Initialize Select2
      $('.select2').select2({
        placeholder: '-- Pilih Santri --',
        allowClear: true,
        minimumResultsForSearch: 1 // Always show search box
      });

      // Handle santri selection
      $('#santri_id').on('change', function() {
        const santriId = $(this).val();
        if (santriId) {
          // Find selected santri data
          const selectedOption = $(this).find('option:selected');
          const optionText = selectedOption.text();

          // Extract saldo from option text
          const saldoMatch = optionText.match(/Tabungan:\s*Rp\s*([\d.,]+),\s*Jajan:\s*Rp\s*([\d.,]+)/);
          if (saldoMatch) {
            const saldoTabungan = saldoMatch[1].replace(/[.,]/g, '');
            const saldoJajan = saldoMatch[2].replace(/[.,]/g, '');

            $('#saldo-tabungan').text(formatRupiah(saldoTabungan));
            $('#saldo-jajan').text(formatRupiah(saldoJajan));
            $('#total-saldo').text(formatRupiah(parseInt(saldoTabungan) + parseInt(saldoJajan)));
            $('#saldo-info').show();
          }
        } else {
          $('#saldo-info').hide();
        }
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

      // Initialize rupiah input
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

      // Auto-fill opposite category
      $('#dari_kategori').on('change', function() {
        const dariKategori = $(this).val();
        
        if (dariKategori) {
          // Auto-select opposite category
          if (dariKategori === 'tabungan') {
            $('#ke_kategori').val('jajan').trigger('change');
          } else if (dariKategori === 'jajan') {
            $('#ke_kategori').val('tabungan').trigger('change');
          }
        } else {
          // Clear tujuan if asal is empty
          $('#ke_kategori').val('').trigger('change');
        }
      });

      // Validation for kategori
      $('#dari_kategori, #ke_kategori').on('change', function() {
        const dari = $('#dari_kategori').val();
        const ke = $('#ke_kategori').val();

        if (dari && ke && dari === ke) {
          alert('Kategori asal dan tujuan tidak boleh sama!');
          $(this).val('');
        }
      });

      // Auto-focus ke santri setelah Select2 ready
      setTimeout(function() {
        $('#santri_id').select2('open');
      }, 500);

      // Handle focus ke search box saat Select2 dibuka
      $('#santri_id').on('select2:open', function(e) {
        console.log('Select2 opened for santri_id');
        setTimeout(function() {
          // Try multiple selectors untuk mencari search field
          var $searchField = $('.select2-container--open .select2-search__field');
          
          if ($searchField.length === 0) {
            $searchField = $('.select2-dropdown .select2-search__field');
          }
          
          if ($searchField.length === 0) {
            $searchField = $('input.select2-search__field:visible').first();
          }
          
          if ($searchField.length > 0) {
            $searchField.focus();
            $searchField.select();
            console.log('Auto-focus successful on santri_id');
          } else {
            console.warn('Search field not found for santri_id');
          }
        }, 50);
      });

    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initTransferForm, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTransferForm);
  } else {
    initTransferForm();
  }
})();

// Helper function for Rupiah formatting
function formatRupiah(angka) {
  return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
}
</script>
