<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom CSS for SweetAlert2 -->
<style>
.swal2-popup-custom {
  font-family: 'Source Sans Pro', sans-serif;
}

.swal2-popup-custom .swal2-html-container {
  max-height: 500px;
  overflow-y: auto;
}

.swal2-popup-custom .table {
  margin-bottom: 0;
}

.swal2-popup-custom .badge {
  font-size: 0.75em;
}

.swal2-popup-custom .text-danger {
  color: #dc3545 !important;
}

.swal2-popup-custom .text-success {
  color: #28a745 !important;
}
</style>

<!-- Setoran Massal Tabungan Content -->
<div class="row">
  <div class="col-12">
    <!-- Flash Messages akan ditampilkan via SweetAlert2 -->

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-users text-primary"></i> Setoran Massal Tabungan
        </h3>
      </div>
      <div class="card-body">
        <?php echo form_open('tabungan/setoran_massal', ['id' => 'setoranMassalForm']); ?>
        
        <!-- Table Header -->
        <div class="table-responsive">
          <table class="table table-bordered" id="setoranTable">
            <thead class="thead-light">
              <tr>
                <th width="25%">Santri</th>
                <th width="15%">Kategori</th>
                <th width="15%">Saldo Tabungan</th>
                <th width="15%">Saldo Jajan</th>
                <th width="15%">Nominal</th>
                <th width="20%">Keterangan</th>
                <th width="5%">Aksi</th>
              </tr>
            </thead>
            <tbody id="setoranTableBody">
              <!-- Dynamic rows will be added here -->
            </tbody>
          </table>
        </div>

        <!-- Action Buttons -->
        <div class="row mt-3">
          <div class="col-md-6">
            <button type="button" class="btn btn-success" id="addRowBtn">
              <i class="fas fa-plus"></i> Tambah Baris
            </button>
          </div>
          <div class="col-md-6 text-right">
            <a href="<?php echo base_url('tabungan/setoran'); ?>" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary" id="processBtn">
              <i class="fas fa-save"></i> Proses Setoran Massal
            </button>
          </div>
        </div>

        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan script
(function() {
  // Mobile detection function - more accurate
  function isMobile() {
    // Check for mobile user agent (more comprehensive)
    var isMobileUA = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(navigator.userAgent);
    
    // Check for touch capability
    var hasTouch = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
    
    // Check for small screen (more lenient for tablets)
    var isSmallScreen = window.innerWidth <= 1024;
    
    // Check for mobile-specific features
    var isMobileDevice = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    
    // Only consider mobile if it's mobile UA OR (has touch AND small screen AND mobile device)
    return isMobileUA || (hasTouch && isSmallScreen && isMobileDevice);
  }

  function initSetoranMassal() {
    if (typeof jQuery !== 'undefined') {
      let rowCount = 0;

      // Function to add new row
      function addRow() {
        rowCount++;
        const rowHtml = `
          <tr id="row-${rowCount}">
            <td>
              <select class="form-control santri-select" name="setoran_data[${rowCount}][santri_id]" required>
                <option value="">Pilih Santri...</option>
                <?php foreach ($santris as $santri): ?>
                  <option value="<?php echo $santri->id; ?>" 
                          data-tabungan="<?php echo $santri->saldo_tabungan; ?>" 
                          data-jajan="<?php echo $santri->saldo_jajan; ?>">
                    <?php echo $santri->nama; ?> (<?php echo $santri->nomor_induk; ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <select class="form-control kategori-select" name="setoran_data[${rowCount}][kategori]" required>
                <option value="jajan">Jajan</option>
                <option value="tabungan">Tabungan</option>
              </select>
            </td>
            <td>
              <span class="saldo-tabungan-${rowCount} text-muted">-</span>
            </td>
            <td>
              <span class="saldo-jajan-${rowCount} text-muted">-</span>
            </td>
            <td>
              <input type="text" class="form-control nominal-input" name="setoran_data[${rowCount}][nominal]" placeholder="Rp 0" required>
            </td>
            <td>
              <input type="text" class="form-control" name="setoran_data[${rowCount}][keterangan]" placeholder="Keterangan">
            </td>
            <td class="text-center">
              <button type="button" class="btn btn-danger btn-sm remove-row" data-row="${rowCount}">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
        `;
        
        $('#setoranTableBody').append(rowHtml);
        
        // Initialize Select2 for new row
        $(`#row-${rowCount} .santri-select`).select2({
          placeholder: 'Pilih Santri...',
          allowClear: true,
          width: '100%',
          minimumResultsForSearch: 1 // Always show search box
        });
        
        // Add autofocus to searchbox when Select2 opens (with mobile support)
        $(`#row-${rowCount} .santri-select`).on('select2:open', function(e) {
          var delay = isMobile() ? 200 : 50; // Mobile needs longer delay
          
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
              if (isMobile()) {
                // Mobile enhancement - don't set readonly, just handle touch events
                $searchField.off('touchstart').on('touchstart', function(e) {
                  // Let the touch event complete naturally
                  setTimeout(function() {
                    $(this).focus();
                  }.bind(this), 100);
                });
                
                // Also handle click for hybrid devices
                $searchField.off('click').on('click', function(e) {
                  $(this).focus();
                });
              } else {
                // Desktop behavior - direct focus
                $searchField.focus();
                $searchField.select(); // Also select the text
              }
            }
          }, delay);
        });
        
        // Initialize rupiah formatter for new row
        initRupiahFormatter(`#row-${rowCount} .nominal-input`);
        
        // Add event listeners for new row
        addRowEventListeners(rowCount);
      }

      // Function to remove row
      function removeRow(rowId) {
        $(`#row-${rowId}`).remove();
      }

      // Function to initialize rupiah formatter
      function initRupiahFormatter(selector) {
        $(selector).on('input', function() {
          let value = $(this).val().replace(/[^0-9]/g, '');
          if (value) {
            value = parseInt(value).toLocaleString('id-ID');
            $(this).val('Rp ' + value);
          }
        });
      }

      // Function to add event listeners for a row
      function addRowEventListeners(rowId) {
        // Santri select change
        $(`#row-${rowId} .santri-select`).on('change', function() {
          const selectedOption = $(this).find('option:selected');
          const tabungan = selectedOption.data('tabungan') || 0;
          const jajan = selectedOption.data('jajan') || 0;
          
          $(`.saldo-tabungan-${rowId}`).text(formatRupiah(tabungan));
          $(`.saldo-jajan-${rowId}`).text(formatRupiah(jajan));
        });
      }

      // Function to format rupiah
      function formatRupiah(amount) {
        return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
      }

      // Function to show setoran result with SweetAlert2
      function showSetoranResult(result) {
        // Clear all rows
        $('#setoranTableBody').empty();
        rowCount = 0;
        // Add fresh row
        addRow();
        
        // Reset button state
        $('#processBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Proses Setoran Massal');

        let title = '';
        let icon = '';
        let html = '';
        let confirmButtonText = 'OK';

        if (result.success_count > 0 && result.error_count === 0) {
          // All success
          title = 'Berhasil!';
          icon = 'success';
          html = `
            <div class="text-center">
              <h4>✅ Semua setoran berhasil!</h4>
              <p><strong>Total: ${result.success_count} setoran</strong></p>
            </div>
            <div class="mt-3">
              <h6><i class="fas fa-list"></i> Detail Setoran:</h6>
              <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-sm table-bordered">
                  <thead class="thead-light">
                    <tr>
                      <th width="10%">#</th>
                      <th width="40%">Santri</th>
                      <th width="15%">Kategori</th>
                      <th width="20%">Nominal</th>
                      <th width="15%">Keterangan</th>
                    </tr>
                  </thead>
                  <tbody>
                    ${result.success_details.map(detail => `
                      <tr>
                        <td>${detail.baris}</td>
                        <td>${detail.santri}</td>
                        <td><span class="badge badge-success">${detail.kategori}</span></td>
                        <td><strong>${detail.nominal}</strong></td>
                        <td>${detail.keterangan}</td>
                      </tr>
                    `).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          `;
        } else if (result.success_count > 0 && result.error_count > 0) {
          // Mixed results
          title = 'Sebagian Berhasil';
          icon = 'warning';
          html = `
            <div class="text-center">
              <h4>⚠️ Sebagian setoran berhasil</h4>
              <p><strong>Berhasil: ${result.success_count} | Gagal: ${result.error_count}</strong></p>
            </div>
            <div class="row">
              <div class="col-md-6">
                <h6><i class="fas fa-check-circle text-success"></i> Berhasil:</h6>
                <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                  <table class="table table-sm table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th width="15%">#</th>
                        <th width="35%">Santri</th>
                        <th width="20%">Kategori</th>
                        <th width="30%">Nominal</th>
                      </tr>
                    </thead>
                    <tbody>
                      ${result.success_details.map(detail => `
                        <tr>
                          <td>${detail.baris}</td>
                          <td>${detail.santri}</td>
                          <td><span class="badge badge-success">${detail.kategori}</span></td>
                          <td><strong>${detail.nominal}</strong></td>
                        </tr>
                      `).join('')}
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6">
                <h6><i class="fas fa-times-circle text-danger"></i> Gagal:</h6>
                <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                  <table class="table table-sm table-bordered">
                    <thead class="thead-light">
                      <tr>
                        <th width="15%">#</th>
                        <th width="35%">Santri</th>
                        <th width="20%">Kategori</th>
                        <th width="30%">Error</th>
                      </tr>
                    </thead>
                    <tbody>
                      ${result.error_details.map(detail => `
                        <tr>
                          <td>${detail.baris}</td>
                          <td>${detail.santri}</td>
                          <td><span class="badge badge-secondary">${detail.kategori}</span></td>
                          <td><small class="text-danger">${detail.error}</small></td>
                        </tr>
                      `).join('')}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          `;
        } else {
          // All failed
          title = 'Gagal!';
          icon = 'error';
          html = `
            <div class="text-center">
              <h4>❌ Semua setoran gagal!</h4>
              <p><strong>Total: ${result.error_count} setoran gagal</strong></p>
            </div>
            <div class="mt-3">
              <h6><i class="fas fa-list"></i> Detail Error:</h6>
              <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-sm table-bordered">
                  <thead class="thead-light">
                    <tr>
                      <th width="10%">#</th>
                      <th width="30%">Santri</th>
                      <th width="15%">Kategori</th>
                      <th width="20%">Nominal</th>
                      <th width="25%">Error</th>
                    </tr>
                  </thead>
                  <tbody>
                    ${result.error_details.map(detail => `
                      <tr>
                        <td>${detail.baris}</td>
                        <td>${detail.santri}</td>
                        <td><span class="badge badge-secondary">${detail.kategori}</span></td>
                        <td>${detail.nominal}</td>
                        <td><small class="text-danger">${detail.error}</small></td>
                      </tr>
                    `).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          `;
        }

        Swal.fire({
          title: title,
          html: html,
          icon: icon,
          confirmButtonText: confirmButtonText,
          confirmButtonColor: icon === 'success' ? '#28a745' : icon === 'warning' ? '#ffc107' : '#dc3545',
          width: '800px',
          showCloseButton: true,
          allowOutsideClick: false,
          customClass: {
            popup: 'swal2-popup-custom'
          }
        });
      }

      // Add row button click
      $('#addRowBtn').on('click', function() {
        addRow();
      });

      // Remove row button click (delegated event)
      $(document).on('click', '.remove-row', function() {
        const rowId = $(this).data('row');
        removeRow(rowId);
      });

      // Form validation
      $('#setoranMassalForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validate at least one row exists
        if ($('#setoranTableBody tr').length === 0) {
          alert('Minimal harus ada satu baris setoran');
          return;
        }

        // Validate each row
        let isValid = true;
        $('#setoranTableBody tr').each(function(index) {
          const santri = $(this).find('.santri-select').val();
          const kategori = $(this).find('.kategori-select').val();
          const nominal = $(this).find('.nominal-input').val();
          
          if (!santri || !kategori || !nominal) {
            alert(`Baris ${index + 1}: Data tidak lengkap`);
            isValid = false;
            return false;
          }
        });

        if (isValid) {
          // Convert rupiah format to numbers before submit
          $('.nominal-input').each(function() {
            const value = $(this).val().replace(/[^0-9]/g, '');
            $(this).val(value);
          });
          
          this.submit();
        }
      });

      // Add initial row
      addRow();
      
      // Check for setoran result and show SweetAlert2
      <?php if ($this->session->flashdata('setoran_result')): ?>
        <?php $result = $this->session->flashdata('setoran_result'); ?>
        showSetoranResult(<?php echo json_encode($result); ?>);
      <?php endif; ?>
      
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initSetoranMassal, 100);
    }
  }

  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSetoranMassal);
  } else {
    initSetoranMassal();
  }
})();
</script>
