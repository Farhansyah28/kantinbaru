<!-- Santri Management Content -->
<div class="row">
  <div class="col-12">
<div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar Santri</h3>
        <div class="card-tools">
          <div class="btn-group" role="group">
            <!-- Import Button -->
            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#importModal" title="Import Data Santri">
              <i class="fas fa-file-import"></i> Import
            </button>
            <!-- Export Button -->
            <a href="<?php echo base_url('santri/export'); ?>" class="btn btn-info btn-sm" title="Export Data Santri">
              <i class="fas fa-file-csv"></i> Export CSV
            </a>
            <!-- Template Button -->
            <a href="<?php echo base_url('santri/template'); ?>" class="btn btn-warning btn-sm" title="Download Template Import">
              <i class="fas fa-download"></i> Template
            </a>
            <!-- Add Button -->
            <a href="<?php echo base_url('santri/create'); ?>" class="btn btn-primary btn-sm">
              <i class="fas fa-plus"></i> Tambah Santri
            </a>
          </div>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap" id="santriTable">
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Nama</th>
              <th>Nomor Induk</th>
                  <th>Angkatan</th>
              <th>Jenis Kelamin</th>
              <th>Wali</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($santris)): ?>
              <?php $no = 1; ?>
              <?php foreach ($santris as $santri): ?>
                <tr>
                  <td class="text-center"><?php echo $no++; ?></td>
                  <td>
                    <img src="<?php echo base_url('assets/images/profilefoto.jpg'); ?>" alt="Foto" class="img-circle img-size-32">
                  </td>
                  <td><?php echo htmlspecialchars($santri->nama, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($santri->nomor_induk, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($santri->angkatan, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <span class="badge badge-<?php echo ($santri->jenis_kelamin == 'L') ? 'primary' : 'danger'; ?>">
                      <?php echo ($santri->jenis_kelamin == 'L') ? 'Laki-laki' : 'Perempuan'; ?>
                    </span>
                  </td>
                  <td><?php echo htmlspecialchars($santri->nama_wali ?: '-', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <div class="btn-group">
                      <a href="<?php echo base_url('santri/view/' . $santri->id); ?>" class="btn btn-info btn-sm" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="<?php echo base_url('santri/edit/' . $santri->id); ?>" class="btn btn-warning btn-sm" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="<?php echo base_url('santri/delete/' . $santri->id); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus santri ini?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center">Belum ada data santri</td>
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
      $('#santriTable').DataTable({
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
          emptyTable: "Belum ada data santri"
        },
        columnDefs: [
          { 
            orderable: false, 
            targets: [0, 1, 7] // No, Foto dan Aksi tidak bisa di-sort
          },
          { 
            orderable: true, 
            targets: [2, 3, 4, 5, 6] 
          },
          {
            className: 'text-center',
            targets: [0] // No column center alignment
          }
        ],
        order: [[2, 'asc']], // Default sort by nama santri
        createdRow: function(row, data, dataIndex) {
          // Add data attribute for sorting
          $(row).attr('data-sort-index', dataIndex);
        },
        drawCallback: function() {
          // Re-number rows after sorting/filtering
          var table = $('#santriTable').DataTable();
          var info = table.page.info();
          var start = info.start;
          
          $('#santriTable tbody tr').each(function(index) {
            $(this).find('td:first').text(start + index + 1);
          });
        }
      });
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
          <i class="fas fa-file-import text-success"></i> Import Data Santri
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
                <label>
                  <input type="checkbox" id="skipHeader" name="skipHeader" checked> 
                  Skip baris pertama (header)
                </label>
                <small class="form-text text-muted">Centang jika file memiliki header di baris pertama</small>
              </div>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="row" id="progressRow" style="display: none;">
            <div class="col-md-12">
              <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
              </div>
              <small class="text-muted" id="progressText">Mengupload file...</small>
            </div>
          </div>

          <!-- Preview Table -->
          <div class="row" id="previewRow" style="display: none;">
            <div class="col-md-12">
              <h6>Preview Data:</h6>
              <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-sm table-bordered" id="previewTable">
                  <thead class="thead-light">
                    <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <th>Nomor Induk</th>
                      <th>Angkatan</th>
                      <th>Jenis Kelamin</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody id="previewBody">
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
// File input change handler
document.getElementById('importFile').addEventListener('change', function(e) {
  const file = e.target.files[0];
  if (file) {
    document.querySelector('.custom-file-label').textContent = file.name;
    
    // Show preview
    previewFile(file);
  }
});

// Download template button
document.getElementById('downloadTemplateBtn').addEventListener('click', function() {
  window.location.href = '<?php echo base_url('santri/template'); ?>';
});

// Import form submit
document.getElementById('importForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const formData = new FormData(this);
  const fileInput = document.getElementById('importFile');
  
  if (!fileInput.files[0]) {
    alert('Pilih file terlebih dahulu!');
    return;
  }
  
  // Show progress
  document.getElementById('progressRow').style.display = 'block';
  document.getElementById('importBtn').disabled = true;
  
  // Real AJAX request
  const xhr = new XMLHttpRequest();
  
  xhr.upload.addEventListener('progress', function(e) {
    if (e.lengthComputable) {
      const percentComplete = (e.loaded / e.total) * 100;
      const progressBar = document.querySelector('.progress-bar');
      const progressText = document.getElementById('progressText');
      
      progressBar.style.width = percentComplete + '%';
      
      if (percentComplete <= 30) {
        progressText.textContent = 'Mengupload file...';
      } else if (percentComplete <= 60) {
        progressText.textContent = 'Memvalidasi data...';
      } else if (percentComplete <= 90) {
        progressText.textContent = 'Menyimpan data...';
      } else {
        progressText.textContent = 'Selesai!';
      }
    }
  });
  
  xhr.addEventListener('load', function() {
    if (xhr.status === 200) {
      try {
        const response = JSON.parse(xhr.responseText);
        
        if (response.success) {
          alert('Import berhasil! ' + response.message);
          location.reload();
        } else {
          alert('Import gagal: ' + response.message);
        }
      } catch (e) {
        alert('Error parsing response: ' + xhr.responseText);
      }
    } else {
      alert('Error: ' + xhr.status + ' ' + xhr.statusText);
    }
    
    // Reset form
    document.getElementById('importBtn').disabled = false;
    document.getElementById('progressRow').style.display = 'none';
    document.getElementById('previewRow').style.display = 'none';
    document.getElementById('importForm').reset();
    document.querySelector('.custom-file-label').textContent = 'Pilih file CSV...';
  });
  
  xhr.addEventListener('error', function() {
    alert('Error: Gagal mengirim request');
    document.getElementById('importBtn').disabled = false;
    document.getElementById('progressRow').style.display = 'none';
  });
  
  xhr.open('POST', '<?php echo base_url('santri/import'); ?>');
  xhr.send(formData);
});

// Preview file function
function previewFile(file) {
  // This is a simplified preview - in real implementation, 
  // you would parse the file and show actual data
  const previewBody = document.getElementById('previewBody');
  previewBody.innerHTML = `
    <tr>
      <td colspan="6" class="text-center text-muted">
        <i class="fas fa-spinner fa-spin"></i> Memuat preview data...
      </td>
    </tr>
  `;
  
  document.getElementById('previewRow').style.display = 'block';
  
  // Simulate preview loading
  setTimeout(() => {
    previewBody.innerHTML = `
      <tr>
        <td>1</td>
        <td>Contoh Santri 1</td>
        <td>2024001</td>
        <td>7</td>
        <td>L</td>
        <td><span class="badge badge-success">Valid</span></td>
      </tr>
      <tr>
        <td>2</td>
        <td>Contoh Santri 2</td>
        <td>2024002</td>
        <td>7</td>
        <td>P</td>
        <td><span class="badge badge-success">Valid</span></td>
      </tr>
    `;
  }, 1000);
}
</script>