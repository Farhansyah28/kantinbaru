<!-- Transfer Antar Santri Content -->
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
        <h3 class="card-title">Transfer Antar Santri</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
      <div class="card-body">
        <form action="<?php echo base_url('tabungan/transfer_santri'); ?>" method="post">
          <div class="row">
            <!-- Santri Asal -->
            <div class="col-md-6">
              <div class="form-group">
                <label for="santri_asal">Santri Asal (Pengirim)</label>
                <select class="form-control select2" id="santri_asal" name="santri_asal" style="width: 100%;">
                  <option value="">-- Pilih Santri Asal --</option>
                  <?php foreach ($santris as $santri): ?>
                    <option value="<?php echo $santri->id; ?>" <?php echo set_select('santri_asal', $santri->id); ?>>
                      <?php echo $santri->nama; ?> (<?php echo $santri->nomor_induk; ?>) -
                      Tabungan: <?php echo format_rupiah($santri->saldo_tabungan); ?>,
                      Jajan: <?php echo format_rupiah($santri->saldo_jajan); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php echo form_error('santri_asal', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>

            <!-- Kategori Saldo Asal -->
            <div class="col-md-6">
              <div class="form-group">
                <label for="kategori_asal">Kategori Saldo Asal</label>
                <select class="form-control" id="kategori_asal" name="kategori_asal">
                  <option value="">-- Pilih Kategori Asal --</option>
                  <option value="tabungan" <?php echo set_select('kategori_asal', 'tabungan'); ?>>Tabungan</option>
                  <option value="jajan" <?php echo set_select('kategori_asal', 'jajan'); ?>>Jajan</option>
                </select>
                <?php echo form_error('kategori_asal', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Santri Tujuan -->
            <div class="col-md-6">
              <div class="form-group">
                <label for="santri_tujuan">Santri Tujuan (Penerima)</label>
                <select class="form-control select2" id="santri_tujuan" name="santri_tujuan" style="width: 100%;">
                  <option value="">-- Pilih Santri Tujuan --</option>
                  <?php foreach ($santris as $santri): ?>
                    <option value="<?php echo $santri->id; ?>" <?php echo set_select('santri_tujuan', $santri->id); ?>>
                      <?php echo $santri->nama; ?> (<?php echo $santri->nomor_induk; ?>) -
                      Tabungan: <?php echo format_rupiah($santri->saldo_tabungan); ?>,
                      Jajan: <?php echo format_rupiah($santri->saldo_jajan); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php echo form_error('santri_tujuan', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>

            <!-- Kategori Saldo Tujuan -->
            <div class="col-md-6">
              <div class="form-group">
                <label for="kategori_tujuan">Kategori Saldo Tujuan</label>
                <select class="form-control" id="kategori_tujuan" name="kategori_tujuan">
                  <option value="">-- Pilih Kategori Tujuan --</option>
                  <option value="tabungan" <?php echo set_select('kategori_tujuan', 'tabungan'); ?>>Tabungan</option>
                  <option value="jajan" <?php echo set_select('kategori_tujuan', 'jajan'); ?>>Jajan</option>
                </select>
                <?php echo form_error('kategori_tujuan', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Jumlah Transfer -->
            <div class="col-md-12">
              <div class="form-group">
                <label for="jumlah">Jumlah Transfer</label>
                <input type="text" class="form-control rupiah-input" id="jumlah" name="jumlah"
                       value="<?php echo set_value('jumlah'); ?>" placeholder="Masukkan jumlah transfer">
                <?php echo form_error('jumlah', '<small class="text-danger">', '</small>'); ?>
              </div>
            </div>
          </div>

          <!-- Info Transfer -->
          <div id="transfer-info" class="row" style="display: none;">
            <div class="col-md-12">
              <div class="alert alert-info">
                <h5><i class="icon fas fa-info"></i> Informasi Transfer</h5>
                <div class="row">
                  <div class="col-md-6">
                    <h6><strong>Santri Asal:</strong></h6>
                    <span id="info-asal">-</span>
                    <br><small class="text-muted">Kategori: <span id="info-kategori-asal">-</span></small>
                    <br><small class="text-muted">Saldo Tersedia: <span id="info-saldo-asal">-</span></small>
                  </div>
                  <div class="col-md-6">
                    <h6><strong>Santri Tujuan:</strong></h6>
                    <span id="info-tujuan">-</span>
                    <br><small class="text-muted">Kategori: <span id="info-kategori-tujuan">-</span></small>
                    <br><small class="text-muted">Saldo Saat Ini: <span id="info-saldo-tujuan">-</span></small>
                  </div>
                </div>
                <div class="row mt-2">
                  <div class="col-md-12">
                    <div class="alert alert-warning" id="validation-warning" style="display: none;">
                      <i class="fas fa-exclamation-triangle"></i> <span id="validation-message"></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-exchange-alt"></i> Transfer Antar Santri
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
  function initTransferSantriForm() {
    if (typeof jQuery !== 'undefined') {
      // Initialize Select2
      $('.select2').select2({
        placeholder: '-- Pilih Santri --',
        allowClear: true,
        minimumResultsForSearch: 1 // Always show search box
      });

      // Handle santri and kategori selection changes
      $('#santri_asal, #santri_tujuan, #kategori_asal, #kategori_tujuan, #jumlah').on('change input', function() {
        updateTransferInfo();
      });

      function updateTransferInfo() {
        const santriAsal = $('#santri_asal').val();
        const santriTujuan = $('#santri_tujuan').val();
        const kategoriAsal = $('#kategori_asal').val();
        const kategoriTujuan = $('#kategori_tujuan').val();
        const jumlah = $('#jumlah').val().replace(/[^0-9]/g, '');

        // Hide validation warning initially
        $('#validation-warning').hide();

        if (santriAsal && santriTujuan && kategoriAsal && kategoriTujuan) {
          // Get santri asal info
          const asalOption = $('#santri_asal option:selected');
          const asalText = asalOption.text().split(' - ')[0];

          // Get santri tujuan info
          const tujuanOption = $('#santri_tujuan option:selected');
          const tujuanText = tujuanOption.text().split(' - ')[0];

          // Extract saldo from option text
          const asalSaldoText = asalOption.text();
          const tujuanSaldoText = tujuanOption.text();
          
          let asalSaldoTabungan = 0;
          let asalSaldoJajan = 0;
          let tujuanSaldoTabungan = 0;
          let tujuanSaldoJajan = 0;

          // Parse saldo from text
          const asalTabunganMatch = asalSaldoText.match(/Tabungan: Rp ([\d.,]+)/);
          const asalJajanMatch = asalSaldoText.match(/Jajan: Rp ([\d.,]+)/);
          const tujuanTabunganMatch = tujuanSaldoText.match(/Tabungan: Rp ([\d.,]+)/);
          const tujuanJajanMatch = tujuanSaldoText.match(/Jajan: Rp ([\d.,]+)/);

          if (asalTabunganMatch) asalSaldoTabungan = parseInt(asalTabunganMatch[1].replace(/[.,]/g, ''));
          if (asalJajanMatch) asalSaldoJajan = parseInt(asalJajanMatch[1].replace(/[.,]/g, ''));
          if (tujuanTabunganMatch) tujuanSaldoTabungan = parseInt(tujuanTabunganMatch[1].replace(/[.,]/g, ''));
          if (tujuanJajanMatch) tujuanSaldoJajan = parseInt(tujuanJajanMatch[1].replace(/[.,]/g, ''));

          // Update display
          $('#info-asal').text(asalText);
          $('#info-tujuan').text(tujuanText);
          $('#info-kategori-asal').text(kategoriAsal.charAt(0).toUpperCase() + kategoriAsal.slice(1));
          $('#info-kategori-tujuan').text(kategoriTujuan.charAt(0).toUpperCase() + kategoriTujuan.slice(1));

          // Show saldo info
          const asalSaldo = kategoriAsal === 'tabungan' ? asalSaldoTabungan : asalSaldoJajan;
          const tujuanSaldo = kategoriTujuan === 'tabungan' ? tujuanSaldoTabungan : tujuanSaldoJajan;

          $('#info-saldo-asal').text('Rp ' + asalSaldo.toLocaleString('id-ID'));
          $('#info-saldo-tujuan').text('Rp ' + tujuanSaldo.toLocaleString('id-ID'));

          $('#transfer-info').show();

          // Validations
          let validationMessage = '';

          // Validate if same santri
          if (santriAsal === santriTujuan) {
            validationMessage = 'Santri asal dan tujuan tidak boleh sama!';
            $('#santri_tujuan').val('').trigger('change');
          }

          // Validate saldo asal
          if (jumlah && parseInt(jumlah) > asalSaldo) {
            validationMessage = 'Saldo ' + kategoriAsal + ' santri asal tidak mencukupi!';
          }

          // Show validation warning if any
          if (validationMessage) {
            $('#validation-message').text(validationMessage);
            $('#validation-warning').show();
          }

        } else {
          $('#transfer-info').hide();
        }
      }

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

      // Auto-focus ke santri asal setelah Select2 ready
      setTimeout(function() {
        $('#santri_asal').select2('open');
      }, 500);

      // Handle focus ke search box saat Select2 dibuka
      $('#santri_asal').on('select2:open', function(e) {
        console.log('Select2 opened for santri_asal');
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
            console.log('Auto-focus successful on santri_asal');
          } else {
            console.warn('Search field not found for santri_asal');
          }
        }, 50);
      });

    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initTransferSantriForm, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTransferSantriForm);
  } else {
    initTransferSantriForm();
  }
})();
</script>
