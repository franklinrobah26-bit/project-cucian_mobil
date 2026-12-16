<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-wallet2"></i> Riwayat Pembayaran</h5>
        <a href="<?= base_url('pembayaran/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>
            Transaksi Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode Cucian</th>
                        <th>No. Plat</th>
                        <th>Total Bayar</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pembayaran)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi pembayaran.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($pembayaran as $bayar): ?>
                        <tr>
                            <td><?= esc($bayar['kode_cucian']) ?></td>
                            <td><span class="badge bg-secondary"><?= esc($bayar['no_plat']) ?></span></td>
                            <td><?= rupiah($bayar['total_tagihan']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= esc(strtoupper($bayar['metode'])) ?></span></td>
                            <td><span class="badge <?= $bayar['status_bayar'] == 'lunas' ? 'bg-success' : 'bg-secondary' ?>"><?= esc($bayar['status_bayar']) ?></span></td>
                            <td><?= esc(date('d-m-Y H:i', strtotime($bayar['created_at']))) ?></td>
                            <td>
                                <a href="<?= base_url('pembayaran/cetak/' . $bayar['id']) ?>"
                                    class="btn btn-outline-primary btn-sm" target="_blank" title="Cetak Struk"><i class="bi bi-printer"></i></a>
                                <a href="<?= base_url('pembayaran/edit/' . $bayar['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                <?= tombol_hapus(base_url('pembayaran/delete/' . $bayar['id']), 'Hapus transaksi ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
