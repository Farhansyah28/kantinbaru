<!-- View Santri Content -->
<div class="row">
  <div class="col-md-4">
    <!-- Profile Image -->
    <div class="card card-primary card-outline">
      <div class="card-body box-profile">
        <div class="text-center">
          <img class="profile-user-img img-fluid img-circle" src="<?php echo base_url('assets/images/profilefoto.jpg'); ?>" alt="Foto Santri">
        </div>

        <h3 class="profile-username text-center"><?php echo $santri->nama; ?></h3>

        <p class="text-muted text-center"><?php echo $santri->nomor_induk; ?></p>

        <ul class="list-group list-group-unbordered mb-3">
          <li class="list-group-item">
            <b>Angkatan</b> <a class="float-right"><?php echo $santri->angkatan; ?></a>
          </li>
          <li class="list-group-item">
            <b>Jenis Kelamin</b> <a class="float-right"><?php echo ($santri->jenis_kelamin == 'L') ? 'Laki-laki' : 'Perempuan'; ?></a>
          </li>
          <li class="list-group-item">
            <b>Saldo Tabungan</b> <a class="float-right"><?php echo format_rupiah($santri->saldo_tabungan ?: 0); ?></a>
          </li>
          <li class="list-group-item">
            <b>Saldo Jajan</b> <a class="float-right"><?php echo format_rupiah($santri->saldo_jajan ?: 0); ?></a>
          </li>
          <li class="list-group-item">
            <b>Saldo Total</b> 
            <a class="float-right">
              <span class="font-weight-bold <?php echo (($santri->saldo_tabungan ?: 0) + ($santri->saldo_jajan ?: 0)) >= 0 ? 'text-success' : 'text-danger'; ?>">
                <?php echo format_rupiah(($santri->saldo_tabungan ?: 0) + ($santri->saldo_jajan ?: 0)); ?>
              </span>
            </a>
          </li>
        </ul>

        <div class="text-center">
          <a href="<?php echo base_url('santri/edit/' . $santri->id); ?>" class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i> Edit
          </a>
          <a href="<?php echo base_url('santri'); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-header p-2">
        <ul class="nav nav-pills">
          <li class="nav-item"><a class="nav-link active" href="#info" data-toggle="tab">Informasi Santri</a></li>
          <li class="nav-item"><a class="nav-link" href="#wali" data-toggle="tab">Informasi Wali</a></li>
          <li class="nav-item"><a class="nav-link" href="#transaksi" data-toggle="tab">Riwayat Transaksi</a></li>
          <li class="nav-item"><a class="nav-link" href="#tabungan" data-toggle="tab">Riwayat Tabungan</a></li>
          <li class="nav-item"><a class="nav-link" href="#jajan" data-toggle="tab">Riwayat Jajan</a></li>
        </ul>
      </div>

      <div class="card-body">
        <div class="tab-content">
          <!-- Informasi Santri -->
          <div class="active tab-pane" id="info">
            <div class="row">
              <div class="col-md-6">
                <strong><i class="fas fa-id-card mr-1"></i> Nomor Induk</strong>
                <p class="text-muted"><?php echo $santri->nomor_induk; ?></p>
                <hr>

                <strong><i class="fas fa-graduation-cap mr-1"></i> Angkatan</strong>
                <p class="text-muted"><?php echo $santri->angkatan; ?></p>
                <hr>

                <strong><i class="fas fa-venus-mars mr-1"></i> Jenis Kelamin</strong>
                <p class="text-muted"><?php echo ($santri->jenis_kelamin == 'L') ? 'Laki-laki' : 'Perempuan'; ?></p>
                <hr>
              </div>

              <div class="col-md-6">
                <strong><i class="fas fa-calendar-alt mr-1"></i> Tanggal Dibuat</strong>
                <p class="text-muted"><?php echo date('d M Y H:i', strtotime($santri->created_at)); ?></p>
                <hr>

                <strong><i class="fas fa-clock mr-1"></i> Terakhir Update</strong>
                <p class="text-muted"><?php echo date('d M Y H:i', strtotime($santri->updated_at)); ?></p>
                <hr>

                <strong><i class="fas fa-info-circle mr-1"></i> Status</strong>
                <p class="text-muted">
                  <span class="badge badge-success">Aktif</span>
                </p>
                <hr>
              </div>
            </div>
          </div>

          <!-- Informasi Wali -->
          <div class="tab-pane" id="wali">
            <?php if (!empty($santri->nama_wali)): ?>
              <div class="row">
                <div class="col-md-6">
                  <strong><i class="fas fa-user mr-1"></i> Nama Wali</strong>
                  <p class="text-muted"><?php echo $santri->nama_wali; ?></p>
                  <hr>

                  <strong><i class="fas fa-link mr-1"></i> Hubungan</strong>
                  <p class="text-muted"><?php echo $santri->hubungan ?: '-'; ?></p>
                  <hr>
                </div>

                <div class="col-md-6">
                  <strong><i class="fas fa-phone mr-1"></i> Kontak</strong>
                  <p class="text-muted"><?php echo $santri->kontak ?: '-'; ?></p>
                  <hr>
                </div>
              </div>
            <?php else: ?>
              <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada informasi wali yang tercatat.
              </div>
            <?php endif; ?>
          </div>

          <!-- Riwayat Transaksi -->
          <div class="tab-pane" id="transaksi">
            <div class="row">
              <div class="col-md-6">
                <div class="info-box bg-light">
                  <div class="info-box-content">
                    <span class="info-box-text">Saldo Tabungan</span>
                    <span class="info-box-number"><?php echo format_rupiah($santri->saldo_tabungan ?: 0); ?></span>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="info-box bg-light">
                  <div class="info-box-content">
                    <span class="info-box-text">Saldo Jajan</span>
                    <span class="info-box-number"><?php echo format_rupiah($santri->saldo_jajan ?: 0); ?></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-3">
              <h5>Riwayat Transaksi</h5>
              <?php if (!empty($santri->transactions)): ?>
                <!-- Custom Filters -->
                <div class="row mb-3">
                  <div class="col-md-4">
                    <label for="filterJenisTransaksi">Filter Jenis Transaksi:</label>
                    <select id="filterJenisTransaksi" class="form-control form-control-sm">
                      <option value="">Semua Jenis</option>
                      <option value="setoran">Setoran</option>
                      <option value="setoran_awal">Setoran Awal</option>
                      <option value="import">Import</option>
                      <option value="transfer_antar_santri">Transfer Antar Santri</option>
                      <option value="penarikan">Penarikan</option>
                      <option value="Pembelian">Pembelian</option>
                      <option value="hapus_via_tombol">Hapus via Tombol</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label for="filterTanggalDari">Tanggal Dari:</label>
                    <input type="date" id="filterTanggalDari" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-3">
                    <label for="filterTanggalSampai">Tanggal Sampai:</label>
                    <input type="date" id="filterTanggalSampai" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button id="clearFilters" class="btn btn-warning btn-sm btn-block">
                      <i class="fas fa-times"></i> Clear Filters
                    </button>
                  </div>
                </div>
                <div class="table-responsive">
                  <table id="riwayatTransaksiTable" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Saldo Berjalan</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($santri->transactions as $transaction): ?>
                        <tr>
                          <td>
                            <?php
                              if ($transaction->jenis == 'setoran') {
                                echo 'Setoran';
                              } elseif ($transaction->jenis == 'penarikan') {
                                echo 'Penarikan';
                              } elseif ($transaction->jenis == 'setoran_awal') {
                                echo 'Setoran Awal';
                              } elseif ($transaction->jenis == 'Pembelian') {
                                echo 'Pembelian';
                              } elseif ($transaction->jenis == 'import') {
                                echo 'Import';
                              } elseif ($transaction->jenis == 'clear') {
                                echo 'Clear';
                              } elseif (empty($transaction->jenis) && strpos($transaction->keterangan, 'Import') !== false) {
                                echo 'Import';
                              } elseif (empty($transaction->jenis) && strpos($transaction->keterangan, 'Clear') !== false) {
                                echo 'Clear';
                              } else {
                                echo 'Lainnya';
                              }
                            ?>
                          </td>
                          <td>
                            <?php 
                              $is_import = ($transaction->jenis == 'import' || (empty($transaction->jenis) && strpos($transaction->keterangan, 'Import') !== false));
                              $is_clear = ($transaction->jenis == 'clear' || (empty($transaction->jenis) && strpos($transaction->keterangan, 'Clear') !== false));
                              
                              // Deteksi transfer berdasarkan keterangan
                              $is_transfer_masuk = ($transaction->jenis == 'transfer_antar_santri' && 
                                                   strpos($transaction->keterangan, 'Transfer masuk') !== false);
                              $is_transfer_keluar = ($transaction->jenis == 'transfer_antar_santri' && 
                                                    strpos($transaction->keterangan, 'Transfer keluar') !== false);
                              
                              // Deteksi transfer kategori (dari tabungan ke jajan atau sebaliknya)
                              $is_transfer_kategori = ($transaction->jenis == 'transfer_kategori');
                              
                              $is_setoran = ($transaction->jenis == 'setoran' || 
                                           $transaction->jenis == 'setoran_awal' || 
                                           $is_import || 
                                           $is_transfer_masuk);
                              $is_penarikan = ($transaction->jenis == 'penarikan' || 
                                              $transaction->jenis == 'Pembelian' || 
                                              $is_transfer_keluar);
                            ?>
                            <?php if ($is_penarikan): ?>
                              <span class="text-danger">
                                - <?php echo format_rupiah($transaction->jumlah); ?>
                              </span>
                            <?php elseif ($is_clear): ?>
                              <span class="text-warning">
                                <?php echo format_rupiah($transaction->jumlah); ?>
                              </span>
                            <?php elseif ($is_transfer_kategori): ?>
                              <span class="text-info">
                                <i class="fas fa-exchange-alt"></i> <?php echo format_rupiah($transaction->jumlah); ?>
                              </span>
                            <?php else: ?>
                              <span class="<?php echo $is_setoran ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $is_setoran ? '+' : '-'; ?>
                                <?php echo format_rupiah($transaction->jumlah); ?>
                              </span>
                            <?php endif; ?>
                          </td>
                          <td>
                            <?php if ($transaction->jenis == 'Pembelian' && !empty($transaction->nama_menu)): ?>
                              <?php echo $transaction->nama_menu; ?>
                              <?php if (!empty($transaction->harga_satuan)): ?>
                                (<?php echo format_rupiah($transaction->harga_satuan); ?>)
                              <?php endif; ?>
                            <?php elseif (strpos($transaction->keterangan, 'Transfer keluar') !== false && $transaction->nama_santri_tujuan): ?>
                              <span class="text-danger">
                                <i class="fas fa-arrow-right"></i> Transfer keluar ke <strong><?php echo htmlspecialchars($transaction->nama_santri_tujuan, ENT_QUOTES, 'UTF-8'); ?></strong> (dari jajan ke jajan)
                              </span>
                            <?php elseif (strpos($transaction->keterangan, 'Transfer masuk') !== false && $transaction->nama_santri_pengirim): ?>
                              <span class="text-success">
                                <i class="fas fa-arrow-left"></i> Transfer masuk dari <strong><?php echo htmlspecialchars($transaction->nama_santri_pengirim, ENT_QUOTES, 'UTF-8'); ?></strong> (dari jajan ke jajan)
                              </span>
                            <?php else: ?>
                              <?php echo $transaction->keterangan ?: '-'; ?>
                            <?php endif; ?>
                          </td>
                          <td><?php echo date('Y-m-d H:i:s', strtotime($transaction->created_at)); ?></td>
                          <td>
                            <span class="font-weight-bold <?php echo ($transaction->saldo_berjalan >= 0) ? 'text-success' : 'text-danger'; ?>">
                              <?php echo format_rupiah($transaction->saldo_berjalan); ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
                <?php if (count($santri->transactions) >= 20): ?>
                  <div class="text-center mt-3">
                    <small class="text-muted">Menampilkan 20 transaksi terakhir</small>
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <div class="alert alert-info">
                  <i class="fas fa-info-circle"></i> Belum ada riwayat transaksi.
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Riwayat Tabungan -->
          <div class="tab-pane" id="tabungan">
            <div class="row">
              <div class="col-md-6">
                <div class="info-box bg-info">
                  <div class="info-box-content">
                    <span class="info-box-text">Saldo Tabungan</span>
                    <span class="info-box-number"><?php echo format_rupiah($santri->saldo_tabungan ?: 0); ?></span>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="info-box bg-success">
                  <div class="info-box-content">
                    <span class="info-box-text">Total Transaksi</span>
                    <span class="info-box-number"><?php echo count($tabungan_history); ?></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-3">
              <h5>Riwayat Transaksi Tabungan</h5>
              <?php if (!empty($tabungan_history)): ?>
                <!-- Custom Filters -->
                <div class="row mb-3">
                  <div class="col-md-4">
                    <label for="filterJenisTabungan">Filter Jenis Tabungan:</label>
                    <select id="filterJenisTabungan" class="form-control form-control-sm">
                      <option value="">Semua Jenis</option>
                      <option value="setoran">Setoran</option>
                      <option value="setoran_awal">Setoran Awal</option>
                      <option value="import">Import</option>
                      <option value="transfer_antar_santri">Transfer Antar Santri</option>
                      <option value="penarikan">Penarikan</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label for="filterTanggalTabunganDari">Tanggal Dari:</label>
                    <input type="date" id="filterTanggalTabunganDari" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-3">
                    <label for="filterTanggalTabunganSampai">Tanggal Sampai:</label>
                    <input type="date" id="filterTanggalTabunganSampai" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button id="clearTabunganFilters" class="btn btn-warning btn-sm btn-block">
                      <i class="fas fa-times"></i> Clear Filters
                    </button>
                  </div>
                </div>
                <div class="table-responsive">
                  <table id="riwayatTabunganTable" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Saldo Berjalan</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($tabungan_history as $transaction): ?>
                        <tr>
                          <td>
                            <?php
                              if ($transaction->jenis == 'setoran') {
                                echo '<span class="badge badge-success">Setoran</span>';
                              } elseif ($transaction->jenis == 'penarikan') {
                                echo '<span class="badge badge-danger">Penarikan</span>';
                              } elseif ($transaction->jenis == 'setoran_awal') {
                                echo '<span class="badge badge-primary">Setoran Awal</span>';
                              } elseif ($transaction->jenis == 'Pembelian') {
                                echo '<span class="badge badge-warning">Pembelian</span>';
                              } elseif ($transaction->jenis == 'import') {
                                echo '<span class="badge badge-info">Import</span>';
                              } elseif ($transaction->jenis == 'transfer_antar_santri') {
                                if (strpos($transaction->keterangan, 'Transfer keluar') !== false) {
                                  echo '<span class="badge badge-danger">Transfer Keluar</span>';
                                } else {
                                  echo '<span class="badge badge-success">Transfer Masuk</span>';
                                }
                              } else {
                                echo '<span class="badge badge-secondary">Lainnya</span>';
                              }
                            ?>
                          </td>
                          <td>
                            <?php 
                              $is_setoran = in_array($transaction->jenis, ['setoran', 'setoran_awal', 'import', 'transfer_antar_santri']);
                              $is_penarikan = in_array($transaction->jenis, ['penarikan', 'Pembelian', 'hapus_via_tombol']);
                              
                              if ($is_penarikan): ?>
                                <span class="text-danger">
                                  - <?php echo format_rupiah($transaction->jumlah); ?>
                                </span>
                              <?php elseif ($transaction->jenis == 'transfer_antar_santri' && strpos($transaction->keterangan, 'Transfer keluar') !== false): ?>
                                <span class="text-danger">
                                  - <?php echo format_rupiah($transaction->jumlah); ?>
                                </span>
                              <?php else: ?>
                                <span class="text-success">
                                  + <?php echo format_rupiah($transaction->jumlah); ?>
                                </span>
                              <?php endif; ?>
                          </td>
                          <td>
                            <?php if ($transaction->jenis == 'Pembelian' && !empty($transaction->keterangan)): ?>
                              <?php echo $transaction->keterangan; ?>
                            <?php elseif ($transaction->jenis == 'transfer_antar_santri' && $transaction->nama_santri_tujuan): ?>
                              <span class="text-danger">
                                <i class="fas fa-arrow-right"></i> Transfer keluar ke <strong><?php echo htmlspecialchars($transaction->nama_santri_tujuan, ENT_QUOTES, 'UTF-8'); ?></strong>
                              </span>
                            <?php elseif ($transaction->jenis == 'transfer_antar_santri' && $transaction->nama_santri_pengirim): ?>
                              <span class="text-success">
                                <i class="fas fa-arrow-left"></i> Transfer masuk dari <strong><?php echo htmlspecialchars($transaction->nama_santri_pengirim, ENT_QUOTES, 'UTF-8'); ?></strong>
                              </span>
                            <?php else: ?>
                              <?php echo $transaction->keterangan ?: '-'; ?>
                            <?php endif; ?>
                          </td>
                          <td><?php echo date('Y-m-d H:i:s', strtotime($transaction->created_at)); ?></td>
                          <td>
                            <span class="font-weight-bold <?php echo ($transaction->saldo_berjalan >= 0) ? 'text-success' : 'text-danger'; ?>">
                              <?php echo format_rupiah($transaction->saldo_berjalan); ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
                <?php if (count($tabungan_history) >= 20): ?>
                  <div class="text-center mt-3">
                    <small class="text-muted">Menampilkan 20 transaksi tabungan terakhir</small>
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <div class="alert alert-info">
                  <i class="fas fa-info-circle"></i> Belum ada riwayat transaksi tabungan.
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Riwayat Jajan -->
          <div class="tab-pane" id="jajan">
            <div class="row">
              <div class="col-md-6">
                <div class="info-box bg-warning">
                  <div class="info-box-content">
                    <span class="info-box-text">Saldo Jajan</span>
                    <span class="info-box-number"><?php echo format_rupiah($santri->saldo_jajan ?: 0); ?></span>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="info-box bg-success">
                  <div class="info-box-content">
                    <span class="info-box-text">Total Transaksi</span>
                    <span class="info-box-number"><?php echo count($jajan_history); ?></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-3">
              <h5>Riwayat Transaksi Jajan</h5>
              <?php if (!empty($jajan_history)): ?>
                <!-- Custom Filters -->
                <div class="row mb-3">
                  <div class="col-md-4">
                    <label for="filterJenisJajan">Filter Jenis Jajan:</label>
                    <select id="filterJenisJajan" class="form-control form-control-sm">
                      <option value="">Semua Jenis</option>
                      <option value="Pembelian">Pembelian</option>
                      <option value="hapus_via_tombol">Hapus via Tombol</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label for="filterTanggalJajanDari">Tanggal Dari:</label>
                    <input type="date" id="filterTanggalJajanDari" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-3">
                    <label for="filterTanggalJajanSampai">Tanggal Sampai:</label>
                    <input type="date" id="filterTanggalJajanSampai" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button id="clearJajanFilters" class="btn btn-warning btn-sm btn-block">
                      <i class="fas fa-times"></i> Clear Filters
                    </button>
                  </div>
                </div>
                <div class="table-responsive">
                  <table id="riwayatJajanTable" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Saldo Berjalan</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($jajan_history as $transaction): ?>
                        <tr>
                          <td>
                            <?php
                              if ($transaction->jenis == 'setoran') {
                                echo '<span class="badge badge-success">Setoran</span>';
                              } elseif ($transaction->jenis == 'penarikan') {
                                echo '<span class="badge badge-danger">Penarikan</span>';
                              } elseif ($transaction->jenis == 'setoran_awal') {
                                echo '<span class="badge badge-primary">Setoran Awal</span>';
                              } elseif ($transaction->jenis == 'Pembelian') {
                                echo '<span class="badge badge-warning">Pembelian</span>';
                              } elseif ($transaction->jenis == 'import') {
                                echo '<span class="badge badge-info">Import</span>';
                              } elseif ($transaction->jenis == 'transfer_antar_santri') {
                                if (strpos($transaction->keterangan, 'Transfer keluar') !== false) {
                                  echo '<span class="badge badge-danger">Transfer Keluar</span>';
                                } else {
                                  echo '<span class="badge badge-success">Transfer Masuk</span>';
                                }
                              } else {
                                echo '<span class="badge badge-secondary">Lainnya</span>';
                              }
                            ?>
                          </td>
                          <td>
                            <?php 
                              $is_setoran = in_array($transaction->jenis, ['setoran', 'setoran_awal', 'import', 'transfer_antar_santri']);
                              $is_penarikan = in_array($transaction->jenis, ['penarikan', 'Pembelian', 'hapus_via_tombol']);
                              
                              if ($is_penarikan): ?>
                                <span class="text-danger">
                                  - <?php echo format_rupiah($transaction->jumlah); ?>
                                </span>
                              <?php elseif ($transaction->jenis == 'transfer_antar_santri' && strpos($transaction->keterangan, 'Transfer keluar') !== false): ?>
                                <span class="text-danger">
                                  - <?php echo format_rupiah($transaction->jumlah); ?>
                                </span>
                              <?php else: ?>
                                <span class="text-success">
                                  + <?php echo format_rupiah($transaction->jumlah); ?>
                                </span>
                              <?php endif; ?>
                          </td>
                          <td>
                            <?php if ($transaction->jenis == 'Pembelian' && !empty($transaction->keterangan)): ?>
                              <?php echo $transaction->keterangan; ?>
                            <?php elseif ($transaction->jenis == 'transfer_antar_santri' && $transaction->nama_santri_tujuan): ?>
                              <span class="text-danger">
                                <i class="fas fa-arrow-right"></i> Transfer keluar ke <strong><?php echo htmlspecialchars($transaction->nama_santri_tujuan, ENT_QUOTES, 'UTF-8'); ?></strong>
                              </span>
                            <?php elseif ($transaction->jenis == 'transfer_antar_santri' && $transaction->nama_santri_pengirim): ?>
                              <span class="text-success">
                                <i class="fas fa-arrow-left"></i> Transfer masuk dari <strong><?php echo htmlspecialchars($transaction->nama_santri_pengirim, ENT_QUOTES, 'UTF-8'); ?></strong>
                              </span>
                            <?php else: ?>
                              <?php echo $transaction->keterangan ?: '-'; ?>
                            <?php endif; ?>
                          </td>
                          <td><?php echo date('Y-m-d H:i:s', strtotime($transaction->created_at)); ?></td>
                          <td>
                            <span class="font-weight-bold <?php echo ($transaction->saldo_berjalan >= 0) ? 'text-success' : 'text-danger'; ?>">
                              <?php echo format_rupiah($transaction->saldo_berjalan); ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
                <?php if (count($jajan_history) >= 20): ?>
                  <div class="text-center mt-3">
                    <small class="text-muted">Menampilkan 20 transaksi jajan terakhir</small>
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <div class="alert alert-info">
                  <i class="fas fa-info-circle"></i> Belum ada riwayat transaksi jajan.
                </div>
              <?php endif; ?>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- Custom CSS untuk mobile optimization -->
<style>
/* Mobile responsive enhancements */
@media (max-width: 768px) {
    .table-responsive {
        border: none;
    }
    
    .dt-buttons {
        margin-bottom: 10px;
    }
    
    .dt-buttons .btn {
        margin-bottom: 5px;
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
    
    .dataTables_filter {
        margin-bottom: 10px;
    }
    
    .dataTables_length {
        margin-bottom: 10px;
    }
    
    /* Custom filters mobile layout */
    .row.mb-3 .col-md-4,
    .row.mb-3 .col-md-3,
    .row.mb-3 .col-md-2 {
        margin-bottom: 10px;
    }
    
    /* Responsive table styling */
    .table td, .table th {
        padding: 0.5rem 0.25rem;
        font-size: 0.85rem;
    }
    
    /* Hide less important columns on mobile */
    .dtr-hidden {
        display: none !important;
    }
}

/* Loading states */
.dataTables_processing {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid #ddd;
    border-radius: 4px;
    color: #333;
    font-size: 14px;
    padding: 20px;
    text-align: center;
    z-index: 1000;
}

/* Custom filter styling */
.filter-section {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 15px;
    margin-bottom: 20px;
}

.filter-section label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}

/* Button group styling */
.dt-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-bottom: 15px;
}

.dt-buttons .btn {
    margin-right: 5px;
    margin-bottom: 5px;
}

/* Table enhancements */
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 0, 0, 0.02);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.05);
}

/* Export button styling */
.btn-success { background-color: #28a745; border-color: #28a745; }
.btn-info { background-color: #17a2b8; border-color: #17a2b8; }
.btn-danger { background-color: #dc3545; border-color: #dc3545; }
.btn-warning { background-color: #ffc107; border-color: #ffc107; color: #212529; }
</style>

<!-- DataTables JavaScript untuk halaman santri view -->
<script>
$(document).ready(function() {
    // Inisialisasi DataTables untuk setiap tab
    initializeDataTables();
    
    // Re-initialize DataTables ketika tab di-switch
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target = $(e.target).attr("href");
        
        // Destroy existing DataTable jika ada
        if (target === '#transaksi' && $.fn.DataTable.isDataTable('#riwayatTransaksiTable')) {
            $('#riwayatTransaksiTable').DataTable().destroy();
            initTransaksiTable();
            setupTransaksiFilters();
        } else if (target === '#tabungan' && $.fn.DataTable.isDataTable('#riwayatTabunganTable')) {
            $('#riwayatTabunganTable').DataTable().destroy();
            initTabunganTable();
            setupTabunganFilters();
        } else if (target === '#jajan' && $.fn.DataTable.isDataTable('#riwayatJajanTable')) {
            $('#riwayatJajanTable').DataTable().destroy();
            initJajanTable();
            setupJajanFilters();
        }
    });
});

function initializeDataTables() {
    // Inisialisasi tabel yang aktif (tab pertama)
    if ($('#transaksi').hasClass('active')) {
        initTransaksiTable();
        setupTransaksiFilters();
    }
}

function initTransaksiTable() {
    if (!$.fn.DataTable.isDataTable('#riwayatTransaksiTable')) {
        try {
            $('#riwayatTransaksiTable').DataTable({
            pageLength: 20,
            lengthChange: true,
            lengthMenu: [[10, 20, 50, 100, -1], [10, 20, 50, 100, "Semua"]],
            responsive: {
                details: {
                    type: 'column',
                    target: 'tr'
                }
            },
            ordering: true,
            searching: true,
            paging: true,
            info: true,
            autoWidth: false,
            processing: true,
            deferRender: true,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csv',
                    text: 'Export CSV',
                    className: 'btn btn-success btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'excel',
                    text: 'Export Excel',
                    className: 'btn btn-info btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdf',
                    text: 'Export PDF',
                    className: 'btn btn-danger btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'colvis',
                    text: 'Tampilkan Kolom',
                    className: 'btn btn-warning btn-sm'
                }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari transaksi...",
                paginate: { 
                    previous: "«", 
                    next: "»" 
                },
                info: "Menampilkan _START_–_END_ dari _TOTAL_ transaksi",
                zeroRecords: "Tidak ditemukan transaksi",
                emptyTable: "Belum ada transaksi"
            },
            initComplete: function() {
                // Advanced search per kolom
                this.api().columns().every(function() {
                    var column = this;
                    var columnIndex = column.index();
                    var columnHeader = $(column.header()).text();
                    
                    // Skip kolom yang tidak perlu filter
                    if (columnIndex === 0 || columnIndex === 4) return;
                    
                    // Buat input filter
                    var input = $('<input type="text" class="form-control form-control-sm" placeholder="Filter ' + columnHeader + '..." />')
                        .appendTo($(column.header()).empty())
                        .on('keyup change clear', function() {
                            if (column.search() !== this.value) {
                                column.search(this.value).draw();
                            }
                        });
                    
                    // Tambahkan tombol clear
                    var clearBtn = $('<button type="button" class="btn btn-sm btn-secondary ml-1" title="Clear filter"><i class="fas fa-times"></i></button>')
                        .appendTo($(column.header()))
                        .on('click', function() {
                            input.val('').trigger('change');
                        });
                });
            },
            columnDefs: [
                { 
                    orderable: true, 
                    targets: [0, 1, 2, 3, 4] 
                },
                { 
                    className: 'text-center', 
                    targets: [0, 4] 
                },
                { 
                    className: 'text-right', 
                    targets: [1] 
                }
            ],
            order: [[3, 'desc']] // Sort by tanggal
        });
        } catch (error) {
            console.error('Error initializing Transaksi table:', error);
            showErrorMessage('Gagal memuat tabel transaksi. Silakan refresh halaman.');
        }
    }
}

function initTabunganTable() {
    if (!$.fn.DataTable.isDataTable('#riwayatTabunganTable')) {
        try {
            $('#riwayatTabunganTable').DataTable({
            pageLength: 15,
            lengthChange: true,
            lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "Semua"]],
            responsive: {
                details: {
                    type: 'column',
                    target: 'tr'
                }
            },
            ordering: true,
            searching: true,
            paging: true,
            info: true,
            autoWidth: false,
            processing: true,
            deferRender: true,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csv',
                    text: 'Export CSV',
                    className: 'btn btn-success btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'excel',
                    text: 'Export Excel',
                    className: 'btn btn-info btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdf',
                    text: 'Export PDF',
                    className: 'btn btn-danger btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'colvis',
                    text: 'Tampilkan Kolom',
                    className: 'btn btn-warning btn-sm'
                }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari transaksi tabungan...",
                paginate: { 
                    previous: "«", 
                    next: "»" 
                },
                info: "Menampilkan _START_–_END_ dari _TOTAL_ transaksi tabungan",
                zeroRecords: "Tidak ditemukan transaksi tabungan",
                emptyTable: "Belum ada transaksi tabungan"
            },
            initComplete: function() {
                // Advanced search per kolom
                this.api().columns().every(function() {
                    var column = this;
                    var columnIndex = column.index();
                    var columnHeader = $(column.header()).text();
                    
                    // Skip kolom yang tidak perlu filter
                    if (columnIndex === 0 || columnIndex === 4) return;
                    
                    // Buat input filter
                    var input = $('<input type="text" class="form-control form-control-sm" placeholder="Filter ' + columnHeader + '..." />')
                        .appendTo($(column.header()).empty())
                        .on('keyup change clear', function() {
                            if (column.search() !== this.value) {
                                column.search(this.value).draw();
                            }
                        });
                    
                    // Tambahkan tombol clear
                    var clearBtn = $('<button type="button" class="btn btn-sm btn-secondary ml-1" title="Clear filter"><i class="fas fa-times"></i></button>')
                        .appendTo($(column.header()))
                        .on('click', function() {
                            input.val('').trigger('change');
                        });
                });
            },
            columnDefs: [
                { 
                    orderable: true, 
                    targets: [0, 1, 2, 3, 4] 
                },
                { 
                    className: 'text-center', 
                    targets: [0, 4] 
                },
                { 
                    className: 'text-right', 
                    targets: [1] 
                }
            ],
            order: [[3, 'desc']] // Sort by tanggal
        });
        } catch (error) {
            console.error('Error initializing Tabungan table:', error);
            showErrorMessage('Gagal memuat tabel tabungan. Silakan refresh halaman.');
        }
    }
}

function initJajanTable() {
    if (!$.fn.DataTable.isDataTable('#riwayatJajanTable')) {
        try {
            $('#riwayatJajanTable').DataTable({
            pageLength: 15,
            lengthChange: true,
            lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "Semua"]],
            responsive: {
                details: {
                    type: 'column',
                    target: 'tr'
                }
            },
            ordering: true,
            searching: true,
            paging: true,
            info: true,
            autoWidth: false,
            processing: true,
            deferRender: true,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csv',
                    text: 'Export CSV',
                    className: 'btn btn-success btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'excel',
                    text: 'Export Excel',
                    className: 'btn btn-info btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdf',
                    text: 'Export PDF',
                    className: 'btn btn-danger btn-sm',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'colvis',
                    text: 'Tampilkan Kolom',
                    className: 'btn btn-warning btn-sm'
                }
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari transaksi jajan...",
                paginate: { 
                    previous: "«", 
                    next: "»" 
                },
                info: "Menampilkan _START_–_END_ dari _TOTAL_ transaksi jajan",
                zeroRecords: "Tidak ditemukan transaksi jajan",
                emptyTable: "Belum ada transaksi jajan"
            },
            initComplete: function() {
                // Advanced search per kolom
                this.api().columns().every(function() {
                    var column = this;
                    var columnIndex = column.index();
                    var columnHeader = $(column.header()).text();
                    
                    // Skip kolom yang tidak perlu filter
                    if (columnIndex === 0 || columnIndex === 4) return;
                    
                    // Buat input filter
                    var input = $('<input type="text" class="form-control form-control-sm" placeholder="Filter ' + columnHeader + '..." />')
                        .appendTo($(column.header()).empty())
                        .on('keyup change clear', function() {
                            if (column.search() !== this.value) {
                                column.search(this.value).draw();
                            }
                        });
                    
                    // Tambahkan tombol clear
                    var clearBtn = $('<button type="button" class="btn btn-sm btn-secondary ml-1" title="Clear filter"><i class="fas fa-times"></i></button>')
                        .appendTo($(column.header()))
                        .on('click', function() {
                            input.val('').trigger('change');
                        });
                });
            },
            columnDefs: [
                { 
                    orderable: true, 
                    targets: [0, 1, 2, 3, 4] 
                },
                { 
                    className: 'text-center', 
                    targets: [0, 4] 
                },
                { 
                    className: 'text-right', 
                    targets: [1] 
                }
            ],
            order: [[3, 'desc']], // Sort by tanggal
            stateSave: false, // Disable state saving
            stateDuration: 0 // Disable state duration
        });
        } catch (error) {
            console.error('Error initializing Jajan table:', error);
            showErrorMessage('Gagal memuat tabel jajan. Silakan refresh halaman.');
        }
    }
}

// Error handling function
function showErrorMessage(message) {
    // Remove existing error alerts
    $('.alert-danger').remove();
    
    // Create error alert
    var alertHtml = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
        '<i class="fas fa-exclamation-triangle"></i> ' + message +
        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
        '<span aria-hidden="true">&times;</span>' +
        '</button>' +
        '</div>';
    
    // Insert at the top of the content
    $('.content').prepend(alertHtml);
    
    // Auto dismiss after 10 seconds
    setTimeout(function() {
        $('.alert-danger').fadeOut();
    }, 10000);
}

// Setup custom filters
function setupCustomFilters() {
    setupTransaksiFilters();
    setupTabunganFilters();
    setupJajanFilters();
}

// Cache untuk custom filters
var filterCache = {
    transaksi: {},
    tabungan: {},
    jajan: {}
};

// Flag untuk mencegah multiple event binding
var filtersInitialized = {
    transaksi: false,
    tabungan: false,
    jajan: false
};

// Custom filters untuk tabel Transaksi
function setupTransaksiFilters() {
    if (!$.fn.DataTable.isDataTable('#riwayatTransaksiTable')) {
        return; // Table belum diinisialisasi
    }
    
    if (filtersInitialized.transaksi) {
        return; // Sudah diinisialisasi
    }
    
    var table = $('#riwayatTransaksiTable').DataTable();
    
    // Filter jenis transaksi dengan caching
    $('#filterJenisTransaksi').on('change', function() {
        var jenis = this.value;
        filterCache.transaksi.jenis = jenis;
        
        if (jenis === '') {
            table.column(0).search('').draw();
        } else {
            table.column(0).search('^' + jenis + '$', true, false).draw();
        }
    });
    
    // Filter tanggal dengan debouncing
    var dateFilterTimeout;
    $('#filterTanggalDari, #filterTanggalSampai').on('change', function() {
        clearTimeout(dateFilterTimeout);
        dateFilterTimeout = setTimeout(function() {
            var dari = $('#filterTanggalDari').val();
            var sampai = $('#filterTanggalSampai').val();
            
            filterCache.transaksi.dari = dari;
            filterCache.transaksi.sampai = sampai;
            
            if (dari || sampai) {
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    var tanggal = data[3]; // Kolom tanggal
                    var tanggalObj = new Date(tanggal);
                    
                    if (dari && sampai) {
                        var dariObj = new Date(dari);
                        var sampaiObj = new Date(sampai);
                        return tanggalObj >= dariObj && tanggalObj <= sampaiObj;
                    } else if (dari) {
                        var dariObj = new Date(dari);
                        return tanggalObj >= dariObj;
                    } else if (sampai) {
                        var sampaiObj = new Date(sampai);
                        return tanggalObj <= sampaiObj;
                    }
                    return true;
                });
            } else {
                $.fn.dataTable.ext.search.pop();
            }
            table.draw();
        }, 300); // 300ms debounce
    });
    
    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#filterJenisTransaksi').val('');
        $('#filterTanggalDari').val('');
        $('#filterTanggalSampai').val('');
        table.search('').columns().search('').draw();
        $.fn.dataTable.ext.search.pop();
    });
    
    // Tandai filter sudah diinisialisasi
    filtersInitialized.transaksi = true;
}

// Custom filters untuk tabel Tabungan
function setupTabunganFilters() {
    if (!$.fn.DataTable.isDataTable('#riwayatTabunganTable')) {
        return; // Table belum diinisialisasi
    }
    
    if (filtersInitialized.tabungan) {
        return; // Sudah diinisialisasi
    }
    
    var table = $('#riwayatTabunganTable').DataTable();
    
    // Filter jenis tabungan
    $('#filterJenisTabungan').on('change', function() {
        var jenis = this.value;
        if (jenis === '') {
            table.column(0).search('').draw();
        } else {
            table.column(0).search('^' + jenis + '$', true, false).draw();
        }
    });
    
    // Filter tanggal
    $('#filterTanggalTabunganDari, #filterTanggalTabunganSampai').on('change', function() {
        var dari = $('#filterTanggalTabunganDari').val();
        var sampai = $('#filterTanggalTabunganSampai').val();
        
        if (dari || sampai) {
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var tanggal = data[3]; // Kolom tanggal
                var tanggalObj = new Date(tanggal);
                
                if (dari && sampai) {
                    var dariObj = new Date(dari);
                    var sampaiObj = new Date(sampai);
                    return tanggalObj >= dariObj && tanggalObj <= sampaiObj;
                } else if (dari) {
                    var dariObj = new Date(dari);
                    return tanggalObj >= dariObj;
                } else if (sampai) {
                    var sampaiObj = new Date(sampai);
                    return tanggalObj <= sampaiObj;
                }
                return true;
            });
        } else {
            $.fn.dataTable.ext.search.pop();
        }
        table.draw();
    });
    
    // Clear filters
    $('#clearTabunganFilters').on('click', function() {
        $('#filterJenisTabungan').val('');
        $('#filterTanggalTabunganDari').val('');
        $('#filterTanggalTabunganSampai').val('');
        table.search('').columns().search('').draw();
        $.fn.dataTable.ext.search.pop();
    });
    
    // Tandai filter sudah diinisialisasi
    filtersInitialized.tabungan = true;
}

// Custom filters untuk tabel Jajan
function setupJajanFilters() {
    if (!$.fn.DataTable.isDataTable('#riwayatJajanTable')) {
        return; // Table belum diinisialisasi
    }
    
    if (filtersInitialized.jajan) {
        return; // Sudah diinisialisasi
    }
    
    var table = $('#riwayatJajanTable').DataTable();
    
    // Filter jenis jajan
    $('#filterJenisJajan').on('change', function() {
        var jenis = this.value;
        if (jenis === '') {
            table.column(0).search('').draw();
        } else {
            table.column(0).search('^' + jenis + '$', true, false).draw();
        }
    });
    
    // Filter tanggal
    $('#filterTanggalJajanDari, #filterTanggalJajanSampai').on('change', function() {
        var dari = $('#filterTanggalJajanDari').val();
        var sampai = $('#filterTanggalJajanSampai').val();
        
        if (dari || sampai) {
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var tanggal = data[3]; // Kolom tanggal
                var tanggalObj = new Date(tanggal);
                
                if (dari && sampai) {
                    var dariObj = new Date(dari);
                    var sampaiObj = new Date(sampai);
                    return tanggalObj >= dariObj && tanggalObj <= sampaiObj;
                } else if (dari) {
                    var dariObj = new Date(dari);
                    return tanggalObj >= dariObj;
                } else if (sampai) {
                    var sampaiObj = new Date(sampai);
                    return tanggalObj <= sampaiObj;
                }
                return true;
            });
        } else {
            $.fn.dataTable.ext.search.pop();
        }
        table.draw();
    });
    
    // Clear filters
    $('#clearJajanFilters').on('click', function() {
        $('#filterJenisJajan').val('');
        $('#filterTanggalJajanDari').val('');
        $('#filterTanggalJajanSampai').val('');
        table.search('').columns().search('').draw();
        $.fn.dataTable.ext.search.pop();
    });
    
    // Tandai filter sudah diinisialisasi
    filtersInitialized.jajan = true;
}
</script>
