<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom CSS -->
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

/* Custom styles for penarikan massal v2 */
.santri-checkbox {
  transform: scale(1.2);
  margin-right: 8px;
}

.santri-row {
  transition: background-color 0.2s ease;
}

.santri-row:hover {
  background-color: #f8f9fa;
}

.santri-row.selected {
  background-color: #e3f2fd;
}

.saldo-info {
  font-size: 0.9em;
  color: #6c757d;
}

.saldo-tabungan {
  color: #28a745;
  font-weight: bold;
}

.saldo-jajan {
  color: #ffc107;
  font-weight: bold;
}

.form-section {
  background: #f8f9fa;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 20px;
}

.form-section h5 {
  color: #495057;
  margin-bottom: 15px;
  border-bottom: 2px solid #dee2e6;
  padding-bottom: 10px;
}

.selected-count {
  background: #007bff;
  color: white;
  padding: 5px 10px;
  border-radius: 15px;
  font-size: 0.8em;
  font-weight: bold;
}

/* Button styles */
.btn-outline-pink {
  color: #e91e63;
  border-color: #e91e63;
}

.btn-outline-pink:hover {
  color: #fff;
  background-color: #e91e63;
  border-color: #e91e63;
}

.btn-outline-pink:focus,
.btn-outline-pink.focus {
  box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.5);
}

.btn-outline-pink:not(:disabled):not(.disabled):active,
.btn-outline-pink:not(:disabled):not(.disabled).active {
  color: #fff;
  background-color: #e91e63;
  border-color: #e91e63;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .table-responsive {
    font-size: 0.85em;
  }
  
  .santri-checkbox {
    transform: scale(1.5);
    margin-right: 10px;
  }
  
  .form-section {
    padding: 15px;
  }
  
  .btn-group .btn {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
  }
}
</style>

<!-- Penarikan Massal Tabungan V2 Content -->
<div class="row">
  <div class="col-12">
    <!-- Flash Messages akan ditampilkan via SweetAlert2 -->

    <!-- Card 1: Pilih Santri -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          <i class="fas fa-users text-primary"></i> Pilih Santri
        </h3>
        <span class="selected-count" id="selectedCount">0 santri dipilih</span>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
              </div>
              <input type="text" class="form-control" id="searchSantri" placeholder="Cari santri...">
            </div>
          </div>
          <div class="col-md-6 text-right">
            <div class="btn-group" role="group">
              <button type="button" class="btn btn-outline-primary btn-sm" id="selectAllBtn">
                <i class="fas fa-check-square"></i> Pilih Semua
              </button>
              <button type="button" class="btn btn-outline-info btn-sm" id="selectPutraBtn">
                <i class="fas fa-male"></i> Pilih Putra
              </button>
              <button type="button" class="btn btn-outline-pink btn-sm" id="selectPutriBtn">
                <i class="fas fa-female"></i> Pilih Putri
              </button>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="clearAllBtn">
                <i class="fas fa-square"></i> Hapus Semua
              </button>
            </div>
          </div>
        </div>
        
        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
          <table class="table table-hover" id="santriTable">
            <thead class="thead-light sticky-top">
              <tr>
                <th width="5%">
                  <input type="checkbox" id="selectAllCheckbox" class="santri-checkbox">
                </th>
                <th width="15%">No. Induk</th>
                <th width="25%">Nama</th>
                <th width="15%">Gender</th>
                <th width="20%">Saldo Tabungan</th>
                <th width="20%">Saldo Jajan</th>
              </tr>
            </thead>
            <tbody id="santriTableBody">
              <!-- Dynamic rows will be added here -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Card 2: Konfigurasi Penarikan -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-cog text-warning"></i> Konfigurasi Penarikan
        </h3>
      </div>
      <div class="card-body">
        <?php echo form_open('tabungan/penarikan_massal_v2', ['id' => 'penarikanMassalV2Form']); ?>
        
        <div class="form-section">
          <h5><i class="fas fa-wallet"></i> Pilih Kategori Saldo</h5>
          <div class="row">
            <div class="col-md-6">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="kategori" id="kategoriTabungan" value="tabungan" checked>
                <label class="form-check-label" for="kategoriTabungan">
                  <strong>Tabungan</strong>
                  <small class="text-muted d-block">Mengambil dari saldo tabungan santri</small>
                </label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="kategori" id="kategoriJajan" value="jajan">
                <label class="form-check-label" for="kategoriJajan">
                  <strong>Jajan</strong>
                  <small class="text-muted d-block">Mengambil dari saldo jajan santri</small>
                </label>
              </div>
            </div>
          </div>
        </div>

        <div class="form-section">
          <h5><i class="fas fa-money-bill-wave"></i> Nominal Penarikan</h5>
          <div class="row">
            <div class="col-md-6">
              <label for="nominal">Nominal per Santri</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Rp</span>
                </div>
                <input type="text" class="form-control" id="nominal" name="nominal" placeholder="0" required>
              </div>
              <small class="form-text text-muted">Nominal yang akan ditarik dari setiap santri yang dipilih</small>
            </div>
            <div class="col-md-6">
              <label for="keterangan">Keterangan</label>
              <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Keterangan penarikan massal" required>
              <small class="form-text text-muted">Keterangan untuk semua transaksi penarikan</small>
            </div>
          </div>
        </div>

        <div class="form-section">
          <h5><i class="fas fa-info-circle"></i> Ringkasan</h5>
          <div class="row">
            <div class="col-md-4">
              <div class="card bg-light">
                <div class="card-body text-center">
                  <h6 class="card-title">Santri Dipilih</h6>
                  <h4 class="text-primary" id="summarySantri">0</h4>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card bg-light">
                <div class="card-body text-center">
                  <h6 class="card-title">Nominal per Santri</h6>
                  <h4 class="text-warning" id="summaryNominal">Rp 0</h4>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card bg-light">
                <div class="card-body text-center">
                  <h6 class="card-title">Total Penarikan</h6>
                  <h4 class="text-success" id="summaryTotal">Rp 0</h4>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mt-4">
          <div class="col-md-6">
            <a href="<?php echo base_url('tabungan/penarikan'); ?>" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
          </div>
          <div class="col-md-6 text-right">
            <button type="button" class="btn btn-info" id="previewBtn">
              <i class="fas fa-eye"></i> Preview
            </button>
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
  // Mobile detection function
  function isMobile() {
    var isMobileUA = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(navigator.userAgent);
    var hasTouch = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
    var isSmallScreen = window.innerWidth <= 1024;
    var isMobileDevice = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    return isMobileUA || (hasTouch && isSmallScreen && isMobileDevice);
  }

  function initPenarikanMassalV2() {
    if (typeof jQuery !== 'undefined') {
      let selectedSantris = [];
      let allSantris = <?php echo json_encode($santris); ?>;

      // Function to format rupiah
      function formatRupiah(amount) {
        return 'Rp ' + parseInt(amount || 0).toLocaleString('id-ID');
      }

      // Function to parse rupiah
      function parseRupiah(value) {
        return parseInt(value.replace(/[^0-9]/g, '')) || 0;
      }

      // Function to render santri table
      function renderSantriTable(santris = allSantris) {
        const tbody = $('#santriTableBody');
        tbody.empty();

        santris.forEach((santri, index) => {
          const isSelected = selectedSantris.includes(santri.id);
          const gender = santri.jenis_kelamin || santri.gender; // Support both field names
          const genderText = gender === 'L' ? 'Laki-laki' : (gender === 'P' ? 'Perempuan' : '-');
          const genderIcon = gender === 'L' ? '<i class="fas fa-male text-info"></i>' : (gender === 'P' ? '<i class="fas fa-female text-pink"></i>' : '-');
          const row = `
            <tr class="santri-row ${isSelected ? 'selected' : ''}" data-santri-id="${santri.id}" data-gender="${gender || ''}">
              <td>
                <input type="checkbox" class="santri-checkbox santri-check" 
                       value="${santri.id}" ${isSelected ? 'checked' : ''}>
              </td>
              <td>${santri.nomor_induk}</td>
              <td>${santri.nama}</td>
              <td class="text-center">
                ${genderIcon} ${genderText}
              </td>
              <td class="saldo-tabungan">${formatRupiah(santri.saldo_tabungan)}</td>
              <td class="saldo-jajan">${formatRupiah(santri.saldo_jajan)}</td>
            </tr>
          `;
          tbody.append(row);
        });
      }

      // Function to update selected count
      function updateSelectedCount() {
        const count = selectedSantris.length;
        $('#selectedCount').text(`${count} santri dipilih`);
        $('#summarySantri').text(count);
        updateSummary();
      }

      // Function to update summary
      function updateSummary() {
        const nominal = parseRupiah($('#nominal').val());
        const count = selectedSantris.length;
        const total = nominal * count;
        
        $('#summaryNominal').text(formatRupiah(nominal));
        $('#summaryTotal').text(formatRupiah(total));
      }

      // Function to validate saldo and separate valid/invalid santris
      function validateSaldo() {
        const kategori = $('input[name="kategori"]:checked').val();
        const nominal = parseRupiah($('#nominal').val());
        
        if (nominal === 0) return { valid: true, errors: [], validSantris: [], invalidSantris: [] };
        
        let validSantris = [];
        let invalidSantris = [];
        const errors = [];
        
        selectedSantris.forEach(santriId => {
          const santri = allSantris.find(s => s.id == santriId);
          if (santri) {
            const saldo = kategori === 'tabungan' ? santri.saldo_tabungan : santri.saldo_jajan;
            if (nominal <= saldo) {
              validSantris.push(santri);
            } else {
              invalidSantris.push({
                ...santri,
                saldo: saldo,
                error: `Saldo tidak mencukupi (${formatRupiah(saldo)})`
              });
              errors.push(`${santri.nama}: Saldo tidak mencukupi (${formatRupiah(saldo)})`);
            }
          }
        });
        
        return { 
          valid: validSantris.length > 0, 
          errors: errors, 
          validSantris: validSantris,
          invalidSantris: invalidSantris
        };
      }

      // Function to show preview
      function showPreview() {
        const kategori = $('input[name="kategori"]:checked').val();
        const nominal = parseRupiah($('#nominal').val());
        const keterangan = $('#keterangan').val();
        
        if (selectedSantris.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Santri Dipilih',
            text: 'Silakan pilih minimal satu santri untuk penarikan massal.',
            confirmButtonText: 'OK'
          });
          return;
        }
        
        if (nominal === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Nominal Tidak Valid',
            text: 'Silakan masukkan nominal yang valid.',
            confirmButtonText: 'OK'
          });
          return;
        }
        
        // Validate saldo
        const validation = validateSaldo();
        if (!validation.valid) {
          Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Santri yang Bisa Diproses',
            text: 'Semua santri yang dipilih memiliki saldo yang tidak mencukupi.',
            confirmButtonText: 'OK'
          });
          return;
        }
        
        // Show preview with valid and invalid santris
        const validSantris = validation.validSantris;
        const invalidSantris = validation.invalidSantris;
        const total = nominal * validSantris.length;
        
        let html = `
          <div class="text-center mb-3">
            <h5>Preview Penarikan Massal</h5>
            <p class="text-muted">Kategori: <strong>${kategori.charAt(0).toUpperCase() + kategori.slice(1)}</strong></p>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-3 text-center">
              <h6>Total Dipilih</h6>
              <h4 class="text-info">${selectedSantris.length}</h4>
            </div>
            <div class="col-md-3 text-center">
              <h6>Bisa Diproses</h6>
              <h4 class="text-success">${validSantris.length}</h4>
            </div>
            <div class="col-md-3 text-center">
              <h6>Nominal per Santri</h6>
              <h4 class="text-warning">${formatRupiah(nominal)}</h4>
            </div>
            <div class="col-md-3 text-center">
              <h6>Total Penarikan</h6>
              <h4 class="text-primary">${formatRupiah(total)}</h4>
            </div>
          </div>
          
          ${validSantris.length > 0 ? `
            <div class="mb-3">
              <h6><i class="fas fa-check-circle text-success"></i> Santri yang Akan Diproses (${validSantris.length}):</h6>
              <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                <table class="table table-sm table-bordered">
                  <thead class="thead-light">
                    <tr>
                      <th width="10%">#</th>
                      <th width="30%">Santri</th>
                      <th width="20%">Saldo ${kategori.charAt(0).toUpperCase() + kategori.slice(1)}</th>
                      <th width="20%">Nominal</th>
                      <th width="20%">Sisa Saldo</th>
                    </tr>
                  </thead>
                  <tbody>
                    ${validSantris.map((santri, index) => {
                      const saldo = kategori === 'tabungan' ? santri.saldo_tabungan : santri.saldo_jajan;
                      const sisa = saldo - nominal;
                      return `
                        <tr>
                          <td>${index + 1}</td>
                          <td>${santri.nama} (${santri.nomor_induk})</td>
                          <td>${formatRupiah(saldo)}</td>
                          <td>${formatRupiah(nominal)}</td>
                          <td>${formatRupiah(sisa)}</td>
                        </tr>
                      `;
                    }).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          ` : ''}
          
          ${invalidSantris.length > 0 ? `
            <div class="mb-3">
              <h6><i class="fas fa-times-circle text-danger"></i> Santri yang Tidak Bisa Diproses (${invalidSantris.length}):</h6>
              <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                <table class="table table-sm table-bordered">
                  <thead class="thead-light">
                    <tr>
                      <th width="10%">#</th>
                      <th width="30%">Santri</th>
                      <th width="20%">Saldo ${kategori.charAt(0).toUpperCase() + kategori.slice(1)}</th>
                      <th width="20%">Nominal</th>
                      <th width="30%">Alasan</th>
                    </tr>
                  </thead>
                  <tbody>
                    ${invalidSantris.map((santri, index) => {
                      const saldo = kategori === 'tabungan' ? santri.saldo_tabungan : santri.saldo_jajan;
                      return `
                        <tr class="table-danger">
                          <td>${index + 1}</td>
                          <td>${santri.nama} (${santri.nomor_induk})</td>
                          <td>${formatRupiah(saldo)}</td>
                          <td>${formatRupiah(nominal)}</td>
                          <td><small class="text-danger">${santri.error}</small></td>
                        </tr>
                      `;
                    }).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          ` : ''}
          
          <div class="mt-3">
            <p><strong>Keterangan:</strong> ${keterangan || '-'}</p>
          </div>
        `;
        
        Swal.fire({
          title: 'Konfirmasi Penarikan Massal',
          html: html,
          icon: 'info',
          showCancelButton: true,
          confirmButtonText: 'Ya, Proses Penarikan',
          cancelButtonText: 'Batal',
          confirmButtonColor: '#28a745',
          cancelButtonColor: '#6c757d',
          width: '800px',
          customClass: {
            popup: 'swal2-popup-custom'
          }
        }).then((result) => {
          if (result.isConfirmed) {
            $('#penarikanMassalV2Form').submit();
          }
        });
      }

      // Initialize rupiah formatter
      function initRupiahFormatter(selector) {
        $(selector).on('input', function() {
          let value = $(this).val().replace(/[^0-9]/g, '');
          if (value) {
            value = parseInt(value).toLocaleString('id-ID');
            $(this).val(value);
          }
          updateSummary();
        });
      }

      // Event listeners
      $('#searchSantri').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        const filteredSantris = allSantris.filter(santri => {
          const gender = santri.jenis_kelamin || santri.gender;
          return santri.nama.toLowerCase().includes(searchTerm) ||
                 santri.nomor_induk.toLowerCase().includes(searchTerm) ||
                 (gender && (gender === 'L' ? 'laki-laki' : 'perempuan').includes(searchTerm)) ||
                 (santri.kelas && santri.kelas.toLowerCase().includes(searchTerm));
        });
        renderSantriTable(filteredSantris);
      });

      // Select all checkbox
      $('#selectAllCheckbox').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.santri-check').prop('checked', isChecked);
        
        if (isChecked) {
          selectedSantris = allSantris.map(s => s.id);
        } else {
          selectedSantris = [];
        }
        
        renderSantriTable();
        updateSelectedCount();
      });

      // Individual santri checkbox
      $(document).on('change', '.santri-check', function() {
        const santriId = parseInt($(this).val());
        const isChecked = $(this).is(':checked');
        
        if (isChecked) {
          if (!selectedSantris.includes(santriId)) {
            selectedSantris.push(santriId);
          }
        } else {
          selectedSantris = selectedSantris.filter(id => id !== santriId);
        }
        
        // Update row appearance
        const row = $(this).closest('tr');
        if (isChecked) {
          row.addClass('selected');
        } else {
          row.removeClass('selected');
        }
        
        // Update select all checkbox
        const totalCheckboxes = $('.santri-check').length;
        const checkedCheckboxes = $('.santri-check:checked').length;
        $('#selectAllCheckbox').prop('checked', totalCheckboxes === checkedCheckboxes);
        
        updateSelectedCount();
      });

      // Select all button
      $('#selectAllBtn').on('click', function() {
        selectedSantris = allSantris.map(s => s.id);
        $('#selectAllCheckbox').prop('checked', true);
        renderSantriTable();
        updateSelectedCount();
      });

      // Select putra button
      $('#selectPutraBtn').on('click', function() {
        selectedSantris = allSantris.filter(santri => {
          const gender = santri.jenis_kelamin || santri.gender;
          return gender === 'L';
        }).map(s => s.id);
        $('#selectAllCheckbox').prop('checked', false);
        renderSantriTable();
        updateSelectedCount();
      });

      // Select putri button
      $('#selectPutriBtn').on('click', function() {
        selectedSantris = allSantris.filter(santri => {
          const gender = santri.jenis_kelamin || santri.gender;
          return gender === 'P';
        }).map(s => s.id);
        $('#selectAllCheckbox').prop('checked', false);
        renderSantriTable();
        updateSelectedCount();
      });

      // Clear all button
      $('#clearAllBtn').on('click', function() {
        selectedSantris = [];
        $('#selectAllCheckbox').prop('checked', false);
        renderSantriTable();
        updateSelectedCount();
      });

      // Kategori change
      $('input[name="kategori"]').on('change', function() {
        updateSummary();
      });

      // Preview button
      $('#previewBtn').on('click', function() {
        showPreview();
      });

      // Form submit
      $('#penarikanMassalV2Form').on('submit', function(e) {
        e.preventDefault();
        
        if (selectedSantris.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Santri Dipilih',
            text: 'Silakan pilih minimal satu santri untuk penarikan massal.',
            confirmButtonText: 'OK'
          });
          return;
        }
        
        const nominal = parseRupiah($('#nominal').val());
        if (nominal === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Nominal Tidak Valid',
            text: 'Silakan masukkan nominal yang valid.',
            confirmButtonText: 'OK'
          });
          return;
        }
        
        // Validate saldo
        const validation = validateSaldo();
        if (!validation.valid) {
          Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Santri yang Bisa Diproses',
            text: 'Semua santri yang dipilih memiliki saldo yang tidak mencukupi.',
            confirmButtonText: 'OK'
          });
          return;
        }
        
        // Show confirmation if there are invalid santris
        if (validation.invalidSantris.length > 0) {
          const validCount = validation.validSantris.length;
          const invalidCount = validation.invalidSantris.length;
          
          let invalidHtml = `
            <div class="text-center mb-3">
              <h5>Konfirmasi Penarikan Massal</h5>
              <p class="text-muted">${validCount} santri akan diproses, ${invalidCount} santri tidak bisa diproses</p>
            </div>
            
            <div class="row mb-3">
              <div class="col-md-6 text-center">
                <h6 class="text-success">Bisa Diproses</h6>
                <h4 class="text-success">${validCount}</h4>
              </div>
              <div class="col-md-6 text-center">
                <h6 class="text-danger">Tidak Bisa Diproses</h6>
                <h4 class="text-danger">${invalidCount}</h4>
              </div>
            </div>
            
            <div class="mb-3">
              <h6><i class="fas fa-times-circle text-danger"></i> Santri yang Tidak Bisa Diproses:</h6>
              <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                <table class="table table-sm table-bordered">
                  <thead class="thead-light">
                    <tr>
                      <th width="20%">Santri</th>
                      <th width="20%">Saldo</th>
                      <th width="20%">Nominal</th>
                      <th width="40%">Alasan</th>
                    </tr>
                  </thead>
                  <tbody>
                    ${validation.invalidSantris.map(santri => `
                      <tr class="table-danger">
                        <td>${santri.nama} (${santri.nomor_induk})</td>
                        <td>${formatRupiah(santri.saldo)}</td>
                        <td>${formatRupiah(nominal)}</td>
                        <td><small class="text-danger">${santri.error}</small></td>
                      </tr>
                    `).join('')}
                  </tbody>
                </table>
              </div>
            </div>
            
            <p class="text-muted">Apakah Anda ingin melanjutkan dengan ${validCount} santri yang bisa diproses?</p>
          `;
          
          Swal.fire({
            title: 'Konfirmasi Penarikan Massal',
            html: invalidHtml,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Proses yang Bisa',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            width: '700px',
            customClass: {
              popup: 'swal2-popup-custom'
            }
          }).then((result) => {
            if (result.isConfirmed) {
              processValidSantris(validation.validSantris, nominal);
            }
          });
          return;
        }
        
        // Process all valid santris
        processValidSantris(validation.validSantris, nominal);
      });
      
      // Function to process valid santris
      function processValidSantris(validSantris, nominal) {
        // Clear any existing hidden inputs
        $('#penarikanMassalV2Form input[type="hidden"]').remove();
        
        // Add valid santris to form
        validSantris.forEach((santri, index) => {
          $('<input>').attr({
            type: 'hidden',
            name: `penarikan_data[${index}][santri_id]`,
            value: santri.id
          }).appendTo('#penarikanMassalV2Form');
          
          $('<input>').attr({
            type: 'hidden',
            name: `penarikan_data[${index}][kategori]`,
            value: $('input[name="kategori"]:checked').val()
          }).appendTo('#penarikanMassalV2Form');
          
          $('<input>').attr({
            type: 'hidden',
            name: `penarikan_data[${index}][nominal]`,
            value: nominal
          }).appendTo('#penarikanMassalV2Form');
          
          $('<input>').attr({
            type: 'hidden',
            name: `penarikan_data[${index}][keterangan]`,
            value: $('#keterangan').val()
          }).appendTo('#penarikanMassalV2Form');
        });
        
        // Show loading state
        $('#processBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
        
        // Submit form
        $('#penarikanMassalV2Form')[0].submit();
      }

      // Initialize
      renderSantriTable();
      initRupiahFormatter('#nominal');
      updateSelectedCount();
      
      // Check for penarikan result and show SweetAlert2
      <?php if ($this->session->flashdata('penarikan_result')): ?>
        <?php $result = $this->session->flashdata('penarikan_result'); ?>
        showPenarikanResult(<?php echo json_encode($result); ?>);
      <?php endif; ?>
      
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initPenarikanMassalV2, 100);
    }
  }

  // Function to show penarikan result with SweetAlert2
  function showPenarikanResult(result) {
    let title = '';
    let icon = '';
    let html = '';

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
      confirmButtonText: 'OK',
      confirmButtonColor: icon === 'success' ? '#28a745' : icon === 'warning' ? '#ffc107' : '#dc3545',
      width: '800px',
      showCloseButton: true,
      allowOutsideClick: false,
      customClass: {
        popup: 'swal2-popup-custom'
      }
    });
  }
  
  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPenarikanMassalV2);
  } else {
    initPenarikanMassalV2();
  }
})();
</script>
