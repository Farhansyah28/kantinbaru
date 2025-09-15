<!-- Detail Tabungan Content -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Detail Tabungan Santri</h3>
        <div class="card-tools">
          <a href="<?php echo base_url('tabungan/edit/' . $tabungan->id); ?>" class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i> Edit
          </a>
          <a href="<?php echo base_url('tabungan'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <table class="table table-borderless">
              <tr>
                <th width="40%">Nama Santri</th>
                <td>: <?php echo $tabungan->nama_santri; ?></td>
              </tr>
              <tr>
                <th>Nomor Induk</th>
                <td>: <?php echo $tabungan->nomor_induk; ?></td>
              </tr>
              <tr>
                <th>Angkatan</th>
                <td>: <?php echo $tabungan->angkatan; ?></td>
              </tr>
              <tr>
                <th>Saldo Tabungan</th>
                <td>: <strong class="text-success"><?php echo format_rupiah($tabungan->saldo_tabungan); ?></strong></td>
              </tr>
              <tr>
                <th>Saldo Jajan</th>
                <td>: <strong class="text-info"><?php echo format_rupiah($tabungan->saldo_jajan); ?></strong></td>
              </tr>
              <tr class="table-active">
                <th><strong>Total Saldo</strong></th>
                <td>: <strong class="text-primary"><?php echo format_rupiah($tabungan->saldo_tabungan + $tabungan->saldo_jajan); ?></strong></td>
              </tr>
              <tr>
                <th>Terakhir Update</th>
                <td>: <?php echo $tabungan->updated_at ? date('d/m/Y H:i:s', strtotime($tabungan->updated_at)) : '-'; ?></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title">Ringkasan Saldo</h5>
              </div>
              <div class="card-body">
                <div class="progress-group">
                  <div class="progress-group-header">
                    <span class="float-left">Tabungan</span>
                    <span class="float-right"><?php echo number_format(($tabungan->saldo_tabungan / max($tabungan->saldo_tabungan + $tabungan->saldo_jajan, 1)) * 100, 1); ?>%</span>
                  </div>
                  <div class="progress-group-bars">
                    <div class="progress progress-sm">
                      <div class="progress-bar bg-success" style="width: <?php echo ($tabungan->saldo_tabungan / max($tabungan->saldo_tabungan + $tabungan->saldo_jajan, 1)) * 100; ?>%"></div>
                    </div>
                  </div>
                </div>
                <div class="progress-group">
                  <div class="progress-group-header">
                    <span class="float-left">Jajan</span>
                    <span class="float-right"><?php echo number_format(($tabungan->saldo_jajan / max($tabungan->saldo_tabungan + $tabungan->saldo_jajan, 1)) * 100, 1); ?>%</span>
                  </div>
                  <div class="progress-group-bars">
                    <div class="progress progress-sm">
                      <div class="progress-bar bg-info" style="width: <?php echo ($tabungan->saldo_jajan / max($tabungan->saldo_tabungan + $tabungan->saldo_jajan, 1)) * 100; ?>%"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
