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

/* CSS untuk validasi saldo penarikan */
.table-danger {
  background-color: #f8d7da !important;
}

.table-danger td {
  border-color: #f5c6cb !important;
}

.nominal-input.is-invalid {
  border-color: #dc3545;
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

</style>

<!-- Penarikan Massal Tabungan Content -->
    <div class="row">
      <div class="col-12">
    <!-- Flash Messages akan ditampilkan via SweetAlert2 -->

<div class="card">
          <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-users text-danger"></i> Penarikan Massal Tabungan
        </h3>
          </div>
          <div class="card-body">
        <?php echo form_open('tabungan/penarikan_massal', ['id' => 'penarikanMassalForm']); ?>
        
        <!-- Table Header -->
        <div class="table-responsive">
          <table class="table table-bordered" id="penarikanTable">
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
            <tbody id="penarikanTableBody">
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
            <a href="<?php echo base_url('tabungan/penarikan'); ?>" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary" id="processBtn">
              <i class="fas fa-save"></i> Proses Penarikan Massal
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

  // Enhanced mobile keyboard opening function
  function forceMobileKeyboard(inputElement) {
    if (!inputElement) return;
    
    // Method 1: Direct focus and click
    inputElement.focus();
    inputElement.click();
    
    // Method 2: Trigger touch events
    setTimeout(function() {
      var touchStart = new TouchEvent('touchstart', {
        bubbles: true,
        cancelable: true,
        touches: [new Touch({
          identifier: Date.now(),
          target: inputElement,
          clientX: 0,
          clientY: 0
        })]
      });
      inputElement.dispatchEvent(touchStart);
      
      var touchEnd = new TouchEvent('touchend', {
        bubbles: true,
        cancelable: true,
        touches: [new Touch({
          identifier: Date.now(),
          target: inputElement,
          clientX: 0,
          clientY: 0
        })]
      });
      inputElement.dispatchEvent(touchEnd);
    }, 50);
    
    // Method 3: Trigger input events
    setTimeout(function() {
      var inputEvent = new Event('input', { bubbles: true });
      inputElement.dispatchEvent(inputEvent);
      
      var focusEvent = new Event('focus', { bubbles: true });
      inputElement.dispatchEvent(focusEvent);
    }, 100);
    
    // Method 4: For iOS Safari - simulate typing
    setTimeout(function() {
      var keydownEvent = new KeyboardEvent('keydown', {
        key: 'a',
        code: 'KeyA',
        keyCode: 65,
        which: 65,
        bubbles: true
      });
      inputElement.dispatchEvent(keydownEvent);
      
      var keyupEvent = new KeyboardEvent('keyup', {
        key: 'a',
        code: 'KeyA',
        keyCode: 65,
        which: 65,
        bubbles: true
      });
      inputElement.dispatchEvent(keyupEvent);
    }, 150);
  }

  function initPenarikanMassal() {
    if (typeof jQuery !== 'undefined') {
      let rowCount = 0;

      // Function to add new row
      function addRow() {
        rowCount++;
        const rowHtml = `
          <tr id="row-${rowCount}">
            <td>
              <select class="form-control santri-select" name="penarikan_data[${rowCount}][santri_id]" required>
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
              <select class="form-control kategori-select" name="penarikan_data[${rowCount}][kategori]" required>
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
              <input type="text" class="form-control nominal-input" name="penarikan_data[${rowCount}][nominal]" placeholder="Rp 0" required>
            </td>
            <td>
              <input type="text" class="form-control" name="penarikan_data[${rowCount}][keterangan]" placeholder="Keterangan">
            </td>
            <td class="text-center">
              <button type="button" class="btn btn-danger btn-sm remove-row" data-row="${rowCount}">
                <i class="fas fa-trash"></i>
                </button>
            </td>
          </tr>
        `;
        
        $('#penarikanTableBody').append(rowHtml);
        
        // Initialize Select2 for new row
        $(`#row-${rowCount} .santri-select`).select2({
          placeholder: 'Pilih Santri...',
          allowClear: true,
          width: '100%',
          minimumResultsForSearch: 1 // Always show search box
        });
        
        // Add autofocus to searchbox when Select2 opens (with enhanced mobile support)
        $(`#row-${rowCount} .santri-select`).on('select2:open', function(e) {
          var delay = isMobile() ? 300 : 50; // Increased delay for mobile
          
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
                // Use enhanced mobile keyboard function
                forceMobileKeyboard($searchField[0]);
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
        
        // Validate the new row after a short delay to ensure DOM is ready
        setTimeout(() => {
          validatePenarikanAmount(rowCount);
        }, 100);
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
          
          // Re-validate after santri change
          validatePenarikanAmount(rowId);
        });
        
        // Kategori select change
        $(`#row-${rowId} .kategori-select`).on('change', function() {
          // Re-validate after kategori change
          validatePenarikanAmount(rowId);
        });
        
        // Nominal input change
        $(`#row-${rowId} .nominal-input`).on('input', function() {
          // Re-validate after nominal change
          validatePenarikanAmount(rowId);
        });
      }

      // Function to format rupiah
      function formatRupiah(amount) {
        return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
      }

      // Function to validate penarikan amount against saldo
      function validatePenarikanAmount(rowId) {
        const santriSelect = $(`#row-${rowId} .santri-select`);
        const kategoriSelect = $(`#row-${rowId} .kategori-select`);
        const nominalInput = $(`#row-${rowId} .nominal-input`);
        const row = $(`#row-${rowId}`);
        
        // Get selected values
        const selectedOption = santriSelect.find('option:selected');
        const saldoTabungan = parseInt(selectedOption.data('tabungan')) || 0;
        const saldoJajan = parseInt(selectedOption.data('jajan')) || 0;
        const kategori = kategoriSelect.val();
        const nominal = parseInt(nominalInput.val().replace(/[^0-9]/g, '')) || 0;
        
        // Clear previous validation
        row.removeClass('table-danger');
        nominalInput.removeClass('is-invalid');
        
        // Skip validation if no santri selected or no nominal entered
        if (!selectedOption.val() || nominal === 0) {
          return true;
        }
        
        // Validate based on category
        let isValid = true;
        
        if (kategori === 'tabungan' && nominal > saldoTabungan) {
          isValid = false;
        } else if (kategori === 'jajan' && nominal > saldoJajan) {
          isValid = false;
        }
        
        // Apply visual feedback only (no error message)
        if (!isValid) {
          row.addClass('table-danger');
          nominalInput.addClass('is-invalid');
        }
        
        return isValid;
      }


      // Function to show penarikan result with SweetAlert2
      function showPenarikanResult(result) {
        // Clear all rows
        $('#penarikanTableBody').empty();
        rowCount = 0;
        // Add fresh row
        addRow();
        
        // Reset button state
        $('#processBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Proses Penarikan Massal');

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
              <h4>✅ Semua penarikan berhasil!</h4>
              <p><strong>Total: ${result.success_count} penarikan</strong></p>
            </div>
            <div class="mt-3">
              <h6><i class="fas fa-list"></i> Detail Penarikan:</h6>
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
                        <td><span class="badge badge-primary">${detail.kategori}</span></td>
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
              <h4>⚠️ Sebagian penarikan berhasil</h4>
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
                          <td><span class="badge badge-primary">${detail.kategori}</span></td>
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
              <h4>❌ Semua penarikan gagal!</h4>
              <p><strong>Total: ${result.error_count} penarikan gagal</strong></p>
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
        
        // For mobile: auto-open keyboard when new row is added
        if (isMobile()) {
          setTimeout(function() {
            var $newSelect = $('#penarikanTableBody tr:last .santri-select');
            if ($newSelect.length) {
              $newSelect.select2('open');
            }
          }, 200);
        }
      });

      // Remove row button click (delegated event)
      $(document).on('click', '.remove-row', function() {
        const rowId = $(this).data('row');
        removeRow(rowId);
      });

      // Form validation
      $('#penarikanMassalForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validate at least one row exists
        if ($('#penarikanTableBody tr').length === 0) {
          alert('Minimal harus ada satu baris penarikan');
          return;
        }

        // Validate each row
        let isValid = true;
        let errorMessages = [];
        
        $('#penarikanTableBody tr').each(function(index) {
          const rowId = $(this).attr('id').replace('row-', '');
          const santri = $(this).find('.santri-select').val();
          const kategori = $(this).find('.kategori-select').val();
          const nominal = $(this).find('.nominal-input').val();
          
          // Check if data is complete
          if (!santri || !kategori || !nominal) {
            errorMessages.push(`Baris ${index + 1}: Data tidak lengkap`);
            isValid = false;
            return false;
          }
          
          // Check saldo validation
          if (!validatePenarikanAmount(rowId)) {
            errorMessages.push(`Baris ${index + 1}: Nominal melebihi saldo yang tersedia`);
            isValid = false;
          }
        });
        
        // Show all errors if any
        if (!isValid) {
          if (errorMessages.length > 0) {
            alert('Terdapat kesalahan:\n' + errorMessages.join('\n'));
          }
          return;
        }

        if (isValid) {
          // Convert rupiah format to numbers before submit
          $('.nominal-input').each(function() {
            const value = $(this).val().replace(/[^0-9]/g, '');
            $(this).val(value);
          });
          
          // Show loading state
          $('#processBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
          
          this.submit();
        }
      });

      // Add initial row
      addRow();
      
      // Mobile-specific enhancements
      if (isMobile()) {
        // Add touch event listeners for better mobile experience
        $(document).on('touchstart', '.santri-select', function() {
          var $this = $(this);
          setTimeout(function() {
            if (!$this.hasClass('select2-hidden-accessible')) {
              $this.select2('open');
            }
          }, 100);
        });
        
        // Auto-open keyboard on page load for mobile
        setTimeout(function() {
          var $firstSelect = $('#penarikanTableBody tr:first .santri-select');
          if ($firstSelect.length && !$firstSelect.hasClass('select2-hidden-accessible')) {
            $firstSelect.select2('open');
          }
        }, 500);
      }
      
      // Check for penarikan result and show SweetAlert2
      <?php if ($this->session->flashdata('penarikan_result')): ?>
        <?php $result = $this->session->flashdata('penarikan_result'); ?>
        showPenarikanResult(<?php echo json_encode($result); ?>);
      <?php endif; ?>
      
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initPenarikanMassal, 100);
    }
  }
  
  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPenarikanMassal);
  } else {
    initPenarikanMassal();
  }
})();
</script>
