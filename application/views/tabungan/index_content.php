<!-- Tabungan Management Content -->
<style>
/* Custom styles untuk button layout */
.card-tools .btn-group {
  margin-right: 0.25rem;
  margin-bottom: 0.25rem;
}

.card-tools .btn-group:last-child {
  margin-right: 0;
}

/* Responsive button text */
@media (max-width: 576px) {
  .card-tools .btn-group .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
  }
}

/* Hover effects untuk button aksi */
.btn-group .btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  transition: all 0.2s ease;
}

/* Dropdown menu positioning */
.dropdown-menu {
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
  border: none;
  border-radius: 0.375rem;
}

.dropdown-item {
  padding: 0.5rem 1rem;
  transition: all 0.2s ease;
}

.dropdown-item:hover {
  background-color: #f8f9fa;
  color: #495057;
}
</style>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
          <h3 class="card-title mb-2 mb-md-0">
            <i class="fas fa-piggy-bank text-primary"></i> Daftar Tabungan
          </h3>
          <div class="card-tools d-flex flex-wrap" style="gap: 0.25rem;">
            <!-- Dropdown untuk Import/Export -->
            <div class="btn-group mb-1" role="group">
              <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-file-import"></i> <span class="d-none d-sm-inline">Data</span>
              </button>
              <div class="dropdown-menu">
                <button type="button" class="dropdown-item" data-toggle="modal" data-target="#importModal">
                  <i class="fas fa-file-import text-success"></i> Import Data
                </button>
                <a href="<?php echo base_url('tabungan/export'); ?>" class="dropdown-item">
                  <i class="fas fa-file-csv text-info"></i> Export CSV
                </a>
                <a href="<?php echo base_url('tabungan/template'); ?>" class="dropdown-item">
                  <i class="fas fa-download text-warning"></i> Download Template
                </a>
              </div>
            </div>
            
            <!-- Dropdown untuk Aksi Utama -->
            <div class="btn-group mb-1" role="group">
              <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-plus-circle"></i> <span class="d-none d-sm-inline">Transaksi</span>
              </button>
              <div class="dropdown-menu">
                <a href="<?php echo base_url('tabungan/setoran'); ?>" class="dropdown-item">
                  <i class="fas fa-plus-circle text-success"></i> Setoran
                </a>
                <a href="<?php echo base_url('tabungan/penarikan'); ?>" class="dropdown-item">
                  <i class="fas fa-minus-circle text-warning"></i> Penarikan
                </a>
                <a href="<?php echo base_url('tabungan/penarikan_massal'); ?>" class="dropdown-item">
                  <i class="fas fa-users text-danger"></i> Penarikan Massal
                </a>
              </div>
            </div>
            
            <!-- Dropdown untuk Transfer -->
            <div class="btn-group mb-1" role="group">
              <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-exchange-alt"></i> <span class="d-none d-sm-inline">Transfer</span>
              </button>
              <div class="dropdown-menu">
                <a href="<?php echo base_url('tabungan/transfer'); ?>" class="dropdown-item">
                  <i class="fas fa-exchange-alt text-info"></i> Transfer Kategori
                </a>
                <a href="<?php echo base_url('tabungan/transfer_santri'); ?>" class="dropdown-item">
                  <i class="fas fa-user-friends text-primary"></i> Transfer Antar Santri
                </a>
              </div>
            </div>
            
            <!-- Button Riwayat -->
            <a href="<?php echo base_url('tabungan/riwayat'); ?>" class="btn btn-dark btn-sm mb-1">
              <i class="fas fa-history"></i> <span class="d-none d-sm-inline">Riwayat</span>
            </a>
          </div>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap" id="tabunganTable">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Santri</th>
              <th>Saldo Tabungan</th>
              <th>Saldo Jajan</th>
              <th>Total Saldo</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($tabungans)): ?>
              <?php $no = 1; ?>
              <?php foreach ($tabungans as $t): ?>
                <tr>
                  <td class="text-center"><?php echo $no++; ?></td>
                  <td><?php echo htmlspecialchars($t->nama_santri, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <span class="text-success font-weight-bold">
                      <?php echo format_rupiah($t->saldo_tabungan ?: 0); ?>
                    </span>
                  </td>
                  <td>
                    <span class="text-warning font-weight-bold">
                      <?php echo format_rupiah($t->saldo_jajan ?: 0); ?>
                    </span>
                  </td>
                  <td>
                    <strong class="text-primary">
                      <?php echo format_rupiah(($t->saldo_tabungan ?: 0) + ($t->saldo_jajan ?: 0)); ?>
                    </strong>
                  </td>
                  <td>
                    <div class="btn-group btn-group-sm" role="group">
                      <a href="<?php echo base_url('tabungan/view/' . $t->id); ?>" class="btn btn-info" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="<?php echo base_url('tabungan/edit/' . $t->id); ?>" class="btn btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="<?php echo base_url('tabungan/delete/' . $t->id); ?>" class="btn btn-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus tabungan ini?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-4">
                  <div class="text-muted">
                    <i class="fas fa-piggy-bank fa-3x mb-3"></i>
                    <h5>Belum ada data tabungan</h5>
                    <p class="mb-0">Mulai dengan menambahkan data tabungan santri</p>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
// Pastikan jQuery sudah ter-load sebelum menjalankan DataTables
(function() {
  function initDataTable() {
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.DataTable !== 'undefined') {
      try {
        // Destroy existing DataTable if it exists
        if (jQuery.fn.DataTable.isDataTable('#tabunganTable')) {
          $('#tabunganTable').DataTable().destroy();
        }
        
        $('#tabunganTable').DataTable({
          pageLength: 15,
          lengthChange: false,
          responsive: true,
          ordering: true,
          searching: true,
          paging: true,
          info: true,
          autoWidth: false,
          language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari nama santri...",
            paginate: { 
              previous: "«", 
              next: "»" 
            },
            info: "Menampilkan _START_–_END_ dari _TOTAL_ entri",
            zeroRecords: "Tidak ditemukan data",
            emptyTable: "Belum ada data tabungan"
          },
          columnDefs: [
            { 
              orderable: false, 
              targets: [0, 5] // No dan Aksi tidak bisa di-sort
            },
            { 
              orderable: true, 
              targets: [1, 2, 3, 4] 
            },
            {
              className: 'text-center',
              targets: [0] // No column center alignment
            }
          ],
          order: [[1, 'asc']], // Default sort by nama santri
          createdRow: function(row, data, dataIndex) {
            // Add data attribute for sorting
            $(row).attr('data-sort-index', dataIndex);
          },
          drawCallback: function() {
            // Re-number rows after sorting/filtering
            var table = $('#tabunganTable').DataTable();
            var info = table.page.info();
            var start = info.start;
            
            $('#tabunganTable tbody tr').each(function(index) {
              $(this).find('td:first').text(start + index + 1);
            });
          }
        });
      } catch (error) {
        console.error('DataTable initialization error:', error);
        // Fallback: just show the table without DataTable
        $('#tabunganTable').addClass('table-striped');
      }
    } else {
      // Jika jQuery belum ter-load, coba lagi setelah 100ms
      setTimeout(initDataTable, 100);
    }
  }
  
  // Jalankan saat DOM ready atau jika sudah ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDataTable);
  } else {
    initDataTable();
  }
})();
</script>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="importModalLabel">
          <i class="fas fa-file-import"></i> Import Data Tabungan
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="importForm" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Panduan Import:</strong>
                <ul class="mb-0 mt-2">
                  <li>Download template terlebih dahulu untuk format yang benar</li>
                  <li>File yang didukung: CSV (.csv)</li>
                  <li>Maksimal ukuran file: 5MB</li>
                  <li>Pastikan data lengkap dan sesuai format</li>
                  <li>Santri harus sudah terdaftar di sistem</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label for="importFile">Pilih File</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="importFile" name="importFile" accept=".csv" required>
                    <label class="custom-file-label" for="importFile">Pilih file CSV...</label>
                  </div>
                </div>
                <small class="form-text text-muted">Format yang didukung: .csv</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="skipHeader" name="skipHeader" value="true">
                  <label class="form-check-label" for="skipHeader">
                    Skip baris pertama (header)
                  </label>
                </div>
              </div>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="row" id="progressRow" style="display: none;">
            <div class="col-md-12">
              <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
              </div>
              <small class="text-muted">Mengupload file...</small>
            </div>
          </div>

          <!-- Preview Table -->
          <div class="row" id="previewRow" style="display: none;">
            <div class="col-md-12">
              <h6>Preview Data:</h6>
              <div class="table-responsive">
                <table class="table table-sm table-bordered" id="previewTable">
                  <thead>
                    <tr>
                      <th>Nomor Induk</th>
                      <th>Nama Santri</th>
                      <th>Saldo Tabungan</th>
                      <th>Saldo Jajan</th>
                    </tr>
                  </thead>
                  <tbody id="previewBody">
                    <!-- Preview data will be loaded here -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i> Batal
          </button>
          <button type="button" class="btn btn-warning" id="downloadTemplateBtn">
            <i class="fas fa-download"></i> Download Template
          </button>
          <button type="submit" class="btn btn-success" id="importBtn">
            <i class="fas fa-upload"></i> Import Data
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Import functionality
document.addEventListener('DOMContentLoaded', function() {
  const importFile = document.getElementById('importFile');
  const importForm = document.getElementById('importForm');
  const importBtn = document.getElementById('importBtn');
  const downloadTemplateBtn = document.getElementById('downloadTemplateBtn');
  const progressRow = document.getElementById('progressRow');
  const previewRow = document.getElementById('previewRow');
  const previewBody = document.getElementById('previewBody');

  // File input change
  importFile.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      document.querySelector('.custom-file-label').textContent = file.name;
      previewFile(file);
    }
  });

  // Download template
  downloadTemplateBtn.addEventListener('click', function() {
    window.location.href = '<?php echo base_url('tabungan/template'); ?>';
  });

  // Form submit
  importForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('importFile', importFile.files[0]);
    formData.append('skipHeader', document.getElementById('skipHeader').checked);
    
    // Show progress
    importBtn.disabled = true;
    progressRow.style.display = 'block';
    
    // AJAX upload
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '<?php echo base_url('tabungan/import'); ?>', true);
    
    xhr.upload.addEventListener('progress', function(e) {
      if (e.lengthComputable) {
        const percentComplete = (e.loaded / e.total) * 100;
        document.querySelector('.progress-bar').style.width = percentComplete + '%';
      }
    });
    
    xhr.addEventListener('load', function() {
      try {
        const response = JSON.parse(xhr.responseText);
        if (response.success) {
          alert('Import berhasil!\n' + response.message);
          location.reload();
        } else {
          alert('Import gagal!\n' + response.message);
        }
      } catch (e) {
        alert('Error: Response tidak valid');
      }
      
      // Reset form
      importBtn.disabled = false;
      progressRow.style.display = 'none';
      previewRow.style.display = 'none';
      importForm.reset();
      document.querySelector('.custom-file-label').textContent = 'Pilih file CSV...';
    });
    
    xhr.addEventListener('error', function() {
      alert('Error: Gagal mengirim request');
      importBtn.disabled = false;
      progressRow.style.display = 'none';
    });
    
    xhr.send(formData);
  });

  // Preview file function
  function previewFile(file) {
    if (file.type === 'text/csv' || file.name.endsWith('.csv')) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const csv = e.target.result;
        const lines = csv.split('\n');
        const previewData = lines.slice(0, 5); // Show first 5 lines
        
        previewBody.innerHTML = '';
        previewData.forEach((line, index) => {
          if (line.trim()) {
            const cells = line.split(';');
            const row = document.createElement('tr');
            cells.forEach(cell => {
              const td = document.createElement('td');
              td.textContent = cell.trim();
              row.appendChild(td);
            });
            previewBody.appendChild(row);
          }
        });
        
        previewRow.style.display = 'block';
      };
      reader.readAsText(file);
    }
  }
});
</script>