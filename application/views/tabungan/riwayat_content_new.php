<!-- Riwayat Transaksi Tabungan Content - New Version with DataTables -->
<!-- CSS -->
<link rel="stylesheet" href="<?php echo base_url('assets/adminlte/plugins/select2/css/select2.min.css'); ?>">
<link rel="stylesheet" href="<?php echo base_url('assets/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css'); ?>">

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

    <!-- Filter Card -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Filter Riwayat Transaksi</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse">
            <i class="fas fa-minus"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        <form id="filterForm" class="form-inline">
          <div class="row w-100">
            <div class="col-md-3">
              <div class="form-group">
                <label for="filter_santri" class="sr-only">Santri</label>
                <select class="form-control form-control-sm select2" id="filter_santri" name="santri_id" style="width: 100%;">
                  <option value="">-- Semua Santri --</option>
                  <?php foreach ($santris as $santri): ?>
                    <option value="<?php echo $santri->id; ?>">
                      <?php echo $santri->nama; ?> (<?php echo $santri->nomor_induk; ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="filter_jenis" class="sr-only">Jenis</label>
                <select class="form-control form-control-sm" id="filter_jenis" name="jenis">
                  <option value="">-- Semua Jenis --</option>
                  <option value="setoran">Setoran</option>
                  <option value="penarikan">Penarikan</option>
                  <option value="setoran_awal">Setoran Awal</option>
                  <option value="transfer_antar_santri">Transfer Antar Santri</option>
                  <option value="import">Import</option>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="form-group">
                <label for="filter_kategori" class="sr-only">Kategori</label>
                <select class="form-control form-control-sm" id="filter_kategori" name="kategori">
                  <option value="">-- Semua Kategori --</option>
                  <option value="tabungan">Tabungan</option>
                  <option value="jajan">Jajan</option>
                </select>
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <button type="button" class="btn btn-primary btn-sm" onclick="applyFilters()">
                  <i class="fas fa-search"></i> Filter
                </button>
                <button type="button" class="btn btn-secondary btn-sm ml-1" onclick="resetFilters()">
                  <i class="fas fa-undo"></i> Reset
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Riwayat Transaksi Tabungan</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="riwayatTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Santri</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Admin</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <!-- Data will be loaded via AJAX -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus transaksi ini?</p>
        <div class="form-group">
          <label for="delete_reason">Alasan Penghapusan:</label>
          <textarea class="form-control" id="delete_reason" rows="3" placeholder="Masukkan alasan penghapusan..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger" onclick="confirmDelete()">Hapus</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<!-- jQuery -->
<script src="<?php echo base_url('assets/adminlte/plugins/jquery/jquery.min.js'); ?>"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<!-- DataTables -->
<script src="<?php echo base_url('assets/adminlte/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<!-- Select2 -->
<script src="<?php echo base_url('assets/adminlte/plugins/select2/js/select2.full.min.js'); ?>"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let riwayatTable;
let currentDeleteId = null;

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit for jQuery to load
    setTimeout(function() {
        // Check if jQuery is loaded
        if (typeof $ === 'undefined') {
            console.error('jQuery is not loaded');
            // Show error message to user
            document.body.innerHTML = '<div class="alert alert-danger">Error: jQuery tidak terload. Silakan refresh halaman.</div>';
            return;
        }
        
        initializeDataTable();
        initializeSelect2();
    }, 100);
});

function initializeDataTable() {
    // Initialize DataTable
    riwayatTable = $('#riwayatTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?php echo base_url("tabungan/riwayat_ajax"); ?>',
            type: 'POST',
            data: function(d) {
                d.santri_id = $('#filter_santri').val();
                d.jenis = $('#filter_jenis').val();
                d.kategori = $('#filter_kategori').val();
            },
            error: function(xhr, error, thrown) {
                console.error('DataTables AJAX Error:', xhr.responseText);
                console.error('Status:', xhr.status);
                console.error('Error:', error);
                console.error('Thrown:', thrown);
            }
        },
        columns: [
            { data: 'id' },
            { data: 'santri' },
            { data: 'jenis' },
            { data: 'kategori' },
            { data: 'jumlah' },
            { data: 'keterangan' },
            { data: 'tanggal' },
            { data: 'admin' },
            { data: 'actions', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        language: {
            processing: "Memproses...",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Tidak ada data yang ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            search: "Cari:",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });
}

function initializeSelect2() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
}

function applyFilters() {
    riwayatTable.ajax.reload();
}

function resetFilters() {
    $('#filter_santri').val('').trigger('change');
    $('#filter_jenis').val('');
    $('#filter_kategori').val('');
    riwayatTable.ajax.reload();
}

function deleteTransaksi(id) {
    currentDeleteId = id;
    $('#deleteModal').modal('show');
}

function confirmDelete() {
    if (!currentDeleteId) return;

    const reason = $('#delete_reason').val();
    
    // Check if jQuery is available
    if (typeof $ === 'undefined') {
        console.error('jQuery is not available for AJAX');
        return;
    }
    
    $.ajax({
        url: '<?php echo base_url("tabungan/delete_transaksi"); ?>',
        type: 'POST',
        data: {
            transaksi_id: currentDeleteId,
            reason: reason
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                riwayatTable.ajax.reload();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.error || 'Gagal menghapus transaksi'
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat menghapus transaksi'
            });
        },
        complete: function() {
            $('#deleteModal').modal('hide');
            $('#delete_reason').val('');
            currentDeleteId = null;
        }
    });
}
</script>
