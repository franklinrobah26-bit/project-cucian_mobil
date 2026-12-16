<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2"></i>Detail Cucian <?= esc($cucian['kode_cucian']) ?></h5>
        <a href="<?= base_url('cucian') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Pelanggan</small>
                    <div class="fw-semibold"><?= esc($cucian['nama_pelanggan'] ?? '-') ?></div>
                    <small class="text-muted">Kendaraan</small>
                    <div><?= esc($cucian['no_plat'] ?? '-') ?> · <?= esc($cucian['merek'] ?? '-') ?> <?= esc($cucian['tipe'] ?? '') ?><?= ! empty($cucian['warna']) ? ' · ' . esc($cucian['warna']) : '' ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Petugas</small>
                    <div class="fw-semibold"><?= esc($cucian['nama_petugas'] ?? '-') ?></div>
                    <small class="text-muted">Status</small>
                    <div>
                        <span class="badge <?= ($cucian['status'] ?? '') === 'selesai' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc(ucfirst($cucian['status'] ?? '-')) ?></span>
                        <?php if ($pembayaran): ?>
                            <span class="badge <?= $pembayaran['status_bayar'] === 'lunas' ? 'bg-success' : 'bg-secondary' ?>"><?= esc(ucfirst($pembayaran['status_bayar'])) ?></span>
                        <?php else: ?>
                            <span class="badge bg-light text-dark border">Belum dibayar</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="border rounded p-3">
                    <small class="text-muted">Catatan</small>
                    <div><?= nl2br(esc($cucian['catatan'] ?? '')) ?: '-' ?></div>
                </div>
            </div>
        </div>
        <h6 class="fw-bold">Layanan yang digunakan</h6>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark"><tr><th>Kode</th><th>Nama Layanan</th><th>Jumlah</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php if (empty($details)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada layanan pada order ini.</td></tr>
                <?php else: foreach ($details as $item): ?>
                    <tr>
                        <td><?= esc($item['kode_layanan'] ?? '-') ?></td>
                        <td><?= esc($item['nama_layanan'] ?? '-') ?></td>
                        <td><?= (int) $item['jumlah'] ?></td>
                        <td><?= rupiah($item['harga_satuan']) ?></td>
                        <td><?= rupiah($item['subtotal']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="4" class="text-end">Total layanan</th><th><?= rupiah($cucian['total_layanan']) ?></th></tr>
                    <tr><th colspan="4" class="text-end">Biaya tambahan</th><th><?= rupiah($cucian['biaya_tambahan']) ?></th></tr>
                    <tr class="table-primary"><th colspan="4" class="text-end">Total biaya</th><th><?= rupiah($cucian['total_biaya']) ?></th></tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2">
            <?php if ($pembayaran): ?>
                <a href="<?= base_url('pembayaran/cetak/' . $pembayaran['id']) ?>" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-printer"></i> Cetak Struk</a>
            <?php elseif ($cucian['status'] === 'selesai'): ?>
                <a href="<?= base_url('pembayaran/create?cucian_id=' . $cucian['id']) ?>" class="btn btn-success btn-sm"><i class="bi bi-wallet2"></i> Proses Pembayaran</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
