<!-- Batas Jajan Harian Content -->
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
        <h3 class="card-title">Management Batas Jajan Harian</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalUpdateBatas" title="Update Batas Jajan">
            <i class="fas fa-plus"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <!-- Daftar Santri -->
          <div class="col-lg-8">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title">Daftar Santri & Batas Jajan</h5>
              </div>
              <div class="card-body table-responsive p-0" style="max-height: 500px;">
                <table class="table table-hover text-nowrap" id="batasJajanTable">
                  <thead>
                    <tr>
                      <th>Nama Santri</th>
                      <th>Sudah Digunakan Hari Ini</th>
                      <th>Sisa Batas</th>
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Data akan di-load via AJAX oleh DataTables -->
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Riwayat Perubahan -->
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title">Riwayat Perubahan Batas</h5>
              </div>
              <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                <ul class="list-group list-group-flush">
                  <?php if (!empty($riwayat_batas)): ?>
                    <?php foreach ($riwayat_batas as $riwayat): ?>
                      <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                          <div>
                            <strong><?php echo $riwayat->nama_santri; ?></strong><br>
                            <small class="text-muted">
                              Rp <?php echo number_format($riwayat->batas_lama ?: 0); ?> → Rp <?php echo number_format($riwayat->batas_baru); ?>
                            </small>
                          </div>
                          <small class="text-muted">
                            <?php echo date('d/m/Y H:i', strtotime($riwayat->created_at)); ?>
                          </small>
                        </div>
                        <?php if (!empty($riwayat->alasan)): ?>
                          <div class="mt-1">
                            <small class="text-info"><i><?php echo $riwayat->alasan; ?></i></small>
                          </div>
                        <?php endif; ?>
                      </li>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <li class="list-group-item text-center text-muted">
                      Belum ada riwayat perubahan
                    </li>
                  <?php endif; ?>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Update Batas Jajan -->
<div class="modal fade" id="modalUpdateBatas" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Batas Jajan Harian</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formUpdateBatas">
          <div class="form-group">
            <label for="batas_baru">Batas Jajan Harian Baru</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Rp</span>
              </div>
              <input type="number" class="form-control" id="batas_baru" name="batas_baru" min="0" step="1000" required>
            </div>
          </div>
          <div class="form-group">
            <label for="alasan">Alasan Perubahan</label>
            <textarea class="form-control" id="alasan" name="alasan" rows="3" placeholder="Opsional: Jelaskan alasan perubahan batas"></textarea>
          </div>
          <p class="text-muted">Perubahan ini akan berlaku untuk semua santri.</p>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fas fa-times"></i> Batal
        </button>
        <button type="button" class="btn btn-primary" id="btnUpdateBatas">
          <i class="fas fa-save"></i> Update Batas
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// Wait for jQuery, then run initialization
(function waitForjQuery() {
  if (typeof jQuery === 'undefined') {
    setTimeout(waitForjQuery, 100);
    return;
  }

  (function($) {
    // Wait for DataTables to be available
    var initInterval = setInterval(function() {
      if (typeof $.fn.DataTable !== 'undefined') {
        clearInterval(initInterval);

      // Initialize DataTables
      $('#batasJajanTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: '<?php echo base_url("kantin/batas_jajan_ajax"); ?>',
          type: 'POST',
          data: function(d) {
            d.<?php echo $this->security->get_csrf_token_name(); ?> = '<?php echo $this->security->get_csrf_hash(); ?>';
            return d;
          }
        },
        pageLength: 10,
        lengthChange: false,
        responsive: true,
        ordering: true,
        searching: true,
        paging: true,
        info: true,
        autoWidth: false,
        language: {
          processing: "Memproses...",
          search: "_INPUT_",
          searchPlaceholder: "Cari nama santri...",
          paginate: {
            previous: "«",
            next: "»"
          },
          info: "Menampilkan _START_–_END_ dari _TOTAL_ entri",
          zeroRecords: "Tidak ditemukan data",
          emptyTable: "Tidak ada data santri",
          infoEmpty: "Menampilkan 0–0 dari 0 entri",
          infoFiltered: "(disaring dari _MAX_ entri total)"
        },
        columnDefs: [
          {
            orderable: true,
            targets: [0, 1, 2, 3]
          },
          {
            orderable: false,
            targets: [4] // Aksi column tidak bisa di-sort
          },
          {
            className: 'text-center',
            targets: [3, 4] // Status and Aksi columns center alignment
          }
        ],
        order: [[0, 'asc']], // Default sort by nama santri
        initComplete: function() {
          // Add search input styling
          $('.dataTables_filter input').addClass('form-control form-control-sm');
          $('.dataTables_filter input').css('width', '250px');
        }
      });

      // Update batas jajan
      $('#btnUpdateBatas').click(function() {
        if (!$('#formUpdateBatas')[0].checkValidity()) {
          $('#formUpdateBatas')[0].reportValidity();
          return;
        }

        const formData = {
          batas_baru: $('#batas_baru').val(),
          alasan: $('#alasan').val()
        };

        $.ajax({
          url: '<?php echo base_url("kantin/update_batas_jajan"); ?>',
          type: 'POST',
          data: formData,
          success: function(response) {
            if (response.status === 'success') {
              alert('Batas jajan harian berhasil diupdate!');
              $('#modalUpdateBatas').modal('hide');
              $('#formUpdateBatas')[0].reset();
              location.reload(); // Refresh untuk update data
            } else {
              alert('Error: ' + response.message);
            }
          },
          error: function() {
            alert('Terjadi kesalahan saat update batas');
          }
        });
      });

      // Load santri data when modal is shown
      $('#modalUpdateBatas').on('show.bs.modal', function() {
        // Load santri data via AJAX
        $.ajax({
          url: '<?php echo base_url("kantin/get_all_santri"); ?>',
          type: 'GET',
          success: function(response) {
            var select = $('#santri_id');
            select.empty();
            select.append('<option value="">Pilih Santri</option>');

            if (response && response.length > 0) {
              response.forEach(function(santri) {
                select.append('<option value="' + santri.id + '">' + santri.nama + ' (' + santri.angkatan + ')</option>');
              });
            }
          },
          error: function() {
            console.error('Failed to load santri data');
          }
        });
      });

    }
  }, 100); // Check every 100ms

    // Timeout after 10 seconds
    setTimeout(function() {
      clearInterval(initInterval);
      console.error('DataTables failed to load within 10 seconds');
    }, 10000);
  })(jQuery);
})();

function loadSantriData() {
  $.ajax({
    url: '<?php echo base_url("kantin/get_all_santri"); ?>',
    type: 'GET',
    success: function(response) {
      var select = $('#santri_id');
      select.empty();
      select.append('<option value="">Pilih Santri</option>');

      if (response && response.length > 0) {
        response.forEach(function(santri) {
          select.append('<option value="' + santri.id + '">' + santri.nama + ' (' + santri.angkatan + ')</option>');
        });
      }
    },
    error: function() {
      console.error('Failed to load santri data');
    }
  });
}
function editBatas(santri_id, nama_santri, batas_sekarang) {
  // Set the selected santri
  var select = document.getElementById('santri_id');
  if (select) {
    // Wait a bit for the data to load, then set the value
    setTimeout(function() {
      select.value = santri_id;
    }, 500);
  }

  // Set the current limit value
  var batasInput = document.getElementById('batas_baru');
  if (batasInput) {
    batasInput.value = batas_sekarang;
  }

  // Clear the reason field
  var alasanInput = document.getElementById('alasan');
  if (alasanInput) {
    alasanInput.value = '';
  }

  // Show modal
  if (typeof jQuery !== 'undefined') {
    $('#modalUpdateBatas').modal('show');
  } else {
    var modal = document.getElementById('modalUpdateBatas');
    if (modal) {
      modal.style.display = 'block';
      modal.classList.add('show');
    }
  }
}
</script>

<script>
(function waitForjQuery() {
  if (typeof jQuery === 'undefined') {
    setTimeout(waitForjQuery, 100);
    return;
  }

  $(document).ready(function() {
    console.log('jQuery status:', typeof jQuery);

    // Format input batas jajan harian baru dengan Rupiah
    const formatRupiah = (angka) => {
      const numberString = angka.replace(/[^,\d]/g, '').toString();
      const split = numberString.split(',');
      const sisa = split[0].length % 3;
      let rupiah = split[0].substr(0, sisa);
      const ribuan = split[0].substr(sisa).match(/\d{3}/g);

      if (ribuan) {
        const separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }

      return split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    };

    $('#batas_baru').on('input', function() {
      const value = $(this).val().replace(/[^,\d]/g, ''); // Hanya angka dan koma
      $(this).val(formatRupiah(value));
    });

    // Tambahkan konfirmasi sebelum update batas
    $('#btnUpdateBatas').on('click', function(e) {
      e.preventDefault();
      let batasBaru = $('#batas_baru').val().replace(/\./g, ''); // Hapus pemisah ribuan
      if (!batasBaru) {
        alert('Harap isi batas jajan harian baru sebelum melanjutkan.');
        return;
      }

      const confirmUpdate = confirm(`Apakah Anda yakin ingin memperbarui batas jajan harian menjadi Rp ${formatRupiah(batasBaru)}?`);
      if (confirmUpdate) {
        $('#batas_baru').val(batasBaru); // Kirim nilai tanpa pemisah ribuan
        $('#formUpdateBatas').submit();
      }
    });
  });
})();
</script>
