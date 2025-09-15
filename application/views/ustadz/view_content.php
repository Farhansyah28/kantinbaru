<!-- Detail Ustadz Content -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Detail Ustadz/Ustadzah</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('ustadz/edit/' . $ustadz->id); ?>" class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i> Edit
          </a>
          <a href="<?php echo base_url('ustadz'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <table class="table table-borderless">
              <tr>
                <th width="30%">Nama Lengkap</th>
                <td>: <?php echo $ustadz->nama; ?></td>
              </tr>
              <tr>
                <th>Nomor Telepon</th>
                <td>: <?php echo $ustadz->nomor_telepon; ?></td>
              </tr>
              <tr>
                <th>Dibuat</th>
                <td>: <?php echo date('d/m/Y H:i:s', strtotime($ustadz->created_at)); ?></td>
              </tr>
              <tr>
                <th>Terakhir Diupdate</th>
                <td>: <?php echo $ustadz->updated_at ? date('d/m/Y H:i:s', strtotime($ustadz->updated_at)) : '-'; ?></td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
