<!-- Data Ustadz Content -->
<div class="row">
  <div class="col-12">
<div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar Ustadz/Ustadzah</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('ustadz/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Ustadz/Ustadzah
          </a>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap" id="ustadzTable">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Nomor Telepon</th>
              <th>Dibuat</th>
              <th>Diupdate</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($ustadzs)): ?>
              <?php foreach ($ustadzs as $ustadz): ?>
                <tr>
                  <td><?php echo htmlspecialchars($ustadz->nama, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($ustadz->nomor_telepon, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo date('d/m/Y H:i', strtotime($ustadz->created_at)); ?></td>
                  <td><?php echo $ustadz->updated_at ? date('d/m/Y H:i', strtotime($ustadz->updated_at)) : '-'; ?></td>
                  <td>
                    <div class="btn-group">
                      <a href="<?php echo base_url('ustadz/view/' . $ustadz->id); ?>" class="btn btn-info btn-sm" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="<?php echo base_url('ustadz/edit/' . $ustadz->id); ?>" class="btn btn-warning btn-sm" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="<?php echo base_url('ustadz/delete/' . $ustadz->id); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus ustadz/ustadzah ini?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center">Belum ada data ustadz/ustadzah</td>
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
      $('#ustadzTable').DataTable({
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
          searchPlaceholder: "Cari nama ustadz...",
          paginate: { 
            previous: "«", 
            next: "»" 
          },
          info: "Menampilkan _START_–_END_ dari _TOTAL_ entri",
          zeroRecords: "Tidak ditemukan data",
          emptyTable: "Belum ada data ustadz/ustadzah"
        },
        columnDefs: [
          { 
            orderable: true, 
            targets: [0, 1, 2, 3] 
          },
          { 
            orderable: false, 
            targets: [4] // Aksi tidak bisa di-sort
          }
        ],
        order: [[0, 'asc']] // Default sort by nama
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