<!-- User Management Content -->
<div class="row">
  <div class="col-12">
<div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar User</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('user_management/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah User
          </a>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap" id="userTable">
          <thead>
            <tr>
              <th>Username</th>
              <th>Role</th>
              <th>Gender</th>
              <th>Terakhir Login</th>
              <th>Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($users)): ?>
              <?php foreach($users as $user): ?>
                <tr>
                  <td><?php echo htmlspecialchars($user->username, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <span class="badge badge-<?php echo $user->role == 'admin' ? 'primary' : ($user->role == 'operator' ? 'info' : 'secondary'); ?>">
                      <?php echo ucfirst($user->role); ?>
                    </span>
                  </td>
                  <td><?php echo $user->gender == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                  <td><?php echo $user->terakhir_login ? date('d/m/Y H:i', strtotime($user->terakhir_login)) : '-'; ?></td>
                  <td><?php echo date('d/m/Y H:i', strtotime($user->created_at)); ?></td>
                  <td>
                    <div class="btn-group">
                      <a href="<?php echo base_url('user_management/edit/' . $user->id); ?>" class="btn btn-warning btn-sm" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="<?php echo base_url('user_management/delete/' . $user->id); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">Tidak ada data user</td>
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
      $('#userTable').DataTable({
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
          searchPlaceholder: "Cari username...",
          paginate: { 
            previous: "«", 
            next: "»" 
          },
          info: "Menampilkan _START_–_END_ dari _TOTAL_ entri",
          zeroRecords: "Tidak ditemukan data",
          emptyTable: "Tidak ada data user"
        },
        columnDefs: [
          { 
            orderable: true, 
            targets: [0, 1, 2, 3, 4] 
          },
          { 
            orderable: false, 
            targets: [5] // Aksi tidak bisa di-sort
          }
        ],
        order: [[0, 'asc']] // Default sort by username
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