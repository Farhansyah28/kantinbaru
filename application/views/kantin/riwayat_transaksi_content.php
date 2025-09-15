<!-- Main content -->
    
    <!-- Filter Card -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-filter mr-2"></i>Filter Data
        </h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse">
            <i class="fas fa-minus"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label for="filter_kantin">Filter Kantin:</label>
              <select class="form-control" id="filter_kantin">
                <option value="">Semua Kantin</option>
                <?php foreach($kantins as $kantin): ?>
                  <option value="<?php echo $kantin->id; ?>" <?php echo ($selected_kantin == $kantin->id) ? 'selected' : ''; ?>>
                    <?php echo $kantin->nama; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="filter_status">Filter Status:</label>
              <select class="form-control" id="filter_status">
                <option value="">Semua Status</option>
                <option value="selesai">Selesai</option>
                <option value="pending">Pending</option>
                <option value="batal">Batal</option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="filter_metode">Filter Metode Pembayaran:</label>
              <select class="form-control" id="filter_metode">
                <option value="">Semua Metode</option>
                <option value="saldo_jajan">Saldo Jajan</option>
                <option value="tabungan">Tabungan</option>
                <option value="tunai">Tunai</option>
              </select>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <button type="button" class="btn btn-primary" onclick="applyFilters()">
              <i class="fas fa-search mr-1"></i>Terapkan Filter
            </button>
            <button type="button" class="btn btn-secondary" onclick="resetFilters()">
              <i class="fas fa-undo mr-1"></i>Reset Filter
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-list mr-2"></i>Daftar Transaksi Kantin
        </h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" onclick="refreshTable()">
            <i class="fas fa-sync-alt"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="riwayatTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
                <th>Metode Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <!-- Data akan dimuat via AJAX -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">
          <i class="fas fa-exclamation-triangle text-warning mr-2"></i>Konfirmasi Hapus Transaksi
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning">
          <strong>Peringatan!</strong> Tindakan ini akan menghapus transaksi dan mengembalikan saldo/stok yang terkait.
        </div>
        <div class="form-group">
          <label for="delete_reason">Alasan Penghapusan:</label>
          <textarea class="form-control" id="delete_reason" rows="3" placeholder="Masukkan alasan penghapusan transaksi..."></textarea>
        </div>
        <div class="form-group">
          <label>Detail Transaksi:</label>
          <div class="card">
            <div class="card-body">
              <p><strong>Menu:</strong> <span id="delete_menu_name"></span></p>
              <p><strong>Pembeli:</strong> <span id="delete_pembeli_name"></span></p>
              <p><strong>Tanggal:</strong> <span id="delete_tanggal"></span></p>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fas fa-times mr-1"></i>Batal
        </button>
        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
          <i class="fas fa-trash mr-1"></i>Hapus Transaksi
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="overlay" style="display: none;">
  <i class="fas fa-2x fa-sync-alt fa-spin"></i>
</div>

<style>
.overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.badge {
  font-size: 0.75em;
}

.table th {
  background-color: #f8f9fa;
  font-weight: 600;
}

.btn-sm {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
}
</style>

<!-- jQuery -->
<script src="<?php echo base_url('assets/adminlte/plugins/jquery/jquery.min.js'); ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<!-- DataTables -->
<script src="<?php echo base_url('assets/adminlte/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Global variables
var riwayatTable = null;
var deleteTransactionId = null;

// Wait for document ready
document.addEventListener('DOMContentLoaded', function() {
    // Test AJAX endpoint first
    $.ajax({
        url: '<?php echo base_url('kantin/test_ajax'); ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('Test AJAX Response:', response);
            if (response.status !== 'success') {
                console.error('Test failed:', response.message);
                if (response.message.includes('Session expired')) {
                    alert('Session expired. Please refresh the page and login again.');
                    window.location.href = '<?php echo base_url('auth/logout'); ?>';
                    return;
                }
                alert('Error: ' + response.message);
                return;
            }
        },
        error: function(xhr, status, error) {
            console.error('Test AJAX Error:', xhr.responseText);
            if (xhr.status === 403) {
                alert('Access denied. Please check your permissions.');
            } else {
                alert('AJAX Error: ' + error);
            }
            return;
        }
    });
    
    // CSRF issue resolved - endpoints added to exclude list
    
    // Initialize DataTable
    riwayatTable = $('#riwayatTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo base_url('kantin/riwayat_transaksi_ajax'); ?>",
            "type": "POST",
            "data": function(d) {
                d.kantin_id = $('#filter_kantin').val();
                d.status = $('#filter_status').val();
                d.metode_pembayaran = $('#filter_metode').val();
            }
        },
        "columns": [
            { "data": 0, "orderable": true },
            { "data": 1, "orderable": false },
            { "data": 2, "orderable": true },
            { "data": 3, "orderable": true },
            { "data": 4, "orderable": true },
            { "data": 5, "orderable": true },
            { "data": 6, "orderable": true },
            { "data": 7, "orderable": true },
            { "data": 8, "orderable": false, "searchable": false }
        ],
        "order": [[0, "desc"]],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "responsive": true,
        "autoWidth": false,
        "drawCallback": function(settings) {
            // Hide loading overlay
            $('#loadingOverlay').hide();
        }
    });

    // Auto-refresh every 30 seconds
    setInterval(function() {
        if (riwayatTable) {
            riwayatTable.ajax.reload(null, false);
        }
    }, 30000);
});

// Apply filters
function applyFilters() {
    if (riwayatTable) {
        $('#loadingOverlay').show();
        riwayatTable.ajax.reload();
    }
}

// Reset filters
function resetFilters() {
    $('#filter_kantin').val('');
    $('#filter_status').val('');
    $('#filter_metode').val('');
    applyFilters();
}

// Refresh table
function refreshTable() {
    if (riwayatTable) {
        $('#loadingOverlay').show();
        riwayatTable.ajax.reload();
    }
}

// Delete transaction
function deleteTransaction(id, menuName, pembeliName) {
    deleteTransactionId = id;
    $('#delete_menu_name').text(menuName);
    $('#delete_pembeli_name').text(pembeliName);
    $('#delete_tanggal').text(new Date().toLocaleDateString('id-ID'));
    $('#delete_reason').val('');
    $('#deleteModal').modal('show');
}

// Confirm delete
function confirmDelete() {
    if (!deleteTransactionId) {
        alert('ID transaksi tidak ditemukan');
        return;
    }

    var reason = $('#delete_reason').val().trim();
    if (!reason) {
        alert('Alasan penghapusan harus diisi');
        return;
    }

    // Show loading
    $('#loadingOverlay').show();

    // AJAX request
    $.ajax({
        url: '<?php echo base_url('kantin/delete_transaksi'); ?>',
        type: 'POST',
        data: {
            transaksi_id: deleteTransactionId,
            reason: reason
        },
        dataType: 'json',
        success: function(response) {
            $('#loadingOverlay').hide();
            
            if (response.status === 'success') {
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 3000,
                    showConfirmButton: false
                });
                
                // Close modal
                $('#deleteModal').modal('hide');
                
                // Refresh table
                if (riwayatTable) {
                    riwayatTable.ajax.reload();
                }
            } else {
                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: response.message
                });
            }
        },
        error: function(xhr, status, error) {
            $('#loadingOverlay').hide();
            
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat menghapus transaksi: ' + error
            });
        }
    });
}
</script>
