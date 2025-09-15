<div class="card">
    <div class="card-header">
        <h3 class="card-title">Pembukuan Pemasukan dan Pengeluaran</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pembukuan)): ?>
                    <?php foreach ($pembukuan as $item): ?>
                        <tr>
                            <td><?= $item->jenis; ?></td>
                            <td><?= number_format($item->jumlah, 0, ',', '.'); ?></td>
                            <td><?= $item->keterangan; ?></td>
                            <td><?= date('Y-m-d H:i:s', strtotime($item->created_at)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data pembukuan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
