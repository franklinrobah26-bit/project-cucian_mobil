<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-droplet-half"></i> Daftar Cucian Mobil</h5>
        <a href="<?= base_url('cucian/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Cucian
            Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Plat / Pelanggan</th>
                        <th>Petugas</th>
                        <th>Catatan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bayar</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($cucian)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data cucian.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($cucian as $c): ?>
                        <tr>
                            <td><span class="badge bg-dark"><?= esc($c['kode_cucian']) ?></span></td>
                            <td><?= esc($c['no_plat']) ?> (<?= esc($c['nama_pelanggan']) ?>)</td>
                            <td><?= esc($c['nama_petugas']) ?></td>
                            <td><?= esc($c['catatan']) ?></td>
                            <td><?= rupiah($c['total_biaya']) ?></td>
                            <td>
                                <?php if ($c['status'] == 'proses'): ?>
                                    <span class="badge bg-warning text-dark">Proses</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c['pembayaran_id']): ?>
                                    <span class="badge <?= $c['status_bayar'] == 'lunas' ? 'bg-success' : 'bg-secondary' ?>"><?= esc($c['status_bayar']) ?></span>
                                <?php elseif ($c['status'] == 'selesai'): ?>
                                    <a href="<?= base_url('pembayaran/create?cucian_id=' . $c['id']) ?>"
                                        class="btn btn-outline-success btn-sm"><i class="bi bi-wallet2"></i> Bayar</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('cucian/detail/' . $c['id']) ?>"
                                    class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                <?php if (! $c['pembayaran_id']): ?>
                                    <a href="<?= base_url('cucian/edit/' . $c['id']) ?>"
                                        class="btn btn-warning btn-sm text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <?= tombol_hapus(base_url('cucian/delete/' . $c['id']), 'Hapus data cucian ini?') ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
