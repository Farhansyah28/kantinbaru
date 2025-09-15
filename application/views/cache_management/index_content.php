<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-database"></i> Cache Management
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="refresh" onclick="refreshStats()">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Cache Status -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-<?php echo $cache_enabled ? 'success' : 'danger'; ?>">
                                    <i class="fas fa-<?php echo $cache_enabled ? 'check' : 'times'; ?>"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Cache Status</span>
                                    <span class="info-box-number">
                                        <?php echo $cache_enabled ? 'Aktif' : 'Nonaktif'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-memory"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Cache Driver</span>
                                    <span class="info-box-number">File</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cache Statistics -->
                    <?php if ($cache_stats): ?>
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5><i class="fas fa-chart-bar"></i> Cache Statistics</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Metric</th>
                                            <th>Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cache_stats as $key => $value): ?>
                                        <tr>
                                            <td><?php echo ucfirst(str_replace('_', ' ', $key)); ?></td>
                                            <td><?php echo is_array($value) ? json_encode($value) : $value; ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Cache Actions -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Clear All Cache</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Hapus semua cache yang tersimpan</p>
                                    <form method="post" action="<?php echo base_url('cache_management/clear_all'); ?>" 
                                          onsubmit="return confirm('Yakin ingin menghapus semua cache?')">
                                        <button type="submit" class="btn btn-danger btn-block">
                                            <i class="fas fa-trash"></i> Clear All Cache
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Clear Specific Cache</h5>
                                </div>
                                <div class="card-body">
                                    <form method="post" action="<?php echo base_url('cache_management/clear_specific'); ?>">
                                        <div class="form-group">
                                            <label>Cache Type</label>
                                            <select name="cache_type" class="form-control" required>
                                                <option value="">Pilih Type</option>
                                                <option value="santri">Santri</option>
                                                <option value="tabungan">Tabungan</option>
                                                <option value="menu">Menu</option>
                                                <option value="kantin">Kantin</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>ID</label>
                                            <input type="number" name="identifier" class="form-control" 
                                                   placeholder="Masukkan ID" required>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-block">
                                            <i class="fas fa-eraser"></i> Clear Specific
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Cache Information</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Informasi tentang cache system</p>
                                    <ul class="list-unstyled">
                                        <li><strong>Driver:</strong> File</li>
                                        <li><strong>Path:</strong> application/cache/</li>
                                        <li><strong>Default TTL:</strong> 5 menit</li>
                                        <li><strong>Debug:</strong> <?php echo $this->config->item('cache_debug') ? 'Aktif' : 'Nonaktif'; ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cache Types Information -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5><i class="fas fa-info-circle"></i> Informasi Cache Types</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Cache Type</th>
                                            <th>TTL (Time To Live)</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><code>santri</code></td>
                                            <td>30 menit</td>
                                            <td>Data santri (nama, nomor induk, dll)</td>
                                        </tr>
                                        <tr>
                                            <td><code>tabungan</code></td>
                                            <td>5 menit</td>
                                            <td>Data saldo tabungan dan jajan</td>
                                        </tr>
                                        <tr>
                                            <td><code>menu</code></td>
                                            <td>15 menit</td>
                                            <td>Data menu kantin</td>
                                        </tr>
                                        <tr>
                                            <td><code>kantin</code></td>
                                            <td>1 jam</td>
                                            <td>Data kantin aktif</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function refreshStats() {
    $.ajax({
        url: '<?php echo base_url('cache_management/get_stats'); ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                location.reload();
            }
        },
        error: function() {
            alert('Gagal refresh statistics');
        }
    });
}

// Auto refresh setiap 30 detik
setInterval(function() {
    refreshStats();
}, 30000);
</script>

