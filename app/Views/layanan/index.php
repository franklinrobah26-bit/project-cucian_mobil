<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-stars"></i> Daftar Layanan Cuci</h5>
        <a href="<?= base_url('layanan/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>
            Tambah Layanan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Layanan</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($layanan)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data layanan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($layanan as $l): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= esc($l['kode_layanan']) ?></span></td>
                            <td><?= esc($l['nama_layanan']) ?></td>
                            <td><?= rupiah($l['harga']) ?></td>
                            <td><?= (int) $l['durasi_menit'] ?> menit</td>
                            <td>
                                <span class="badge <?= $l['status'] == 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= esc($l['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('layanan/edit/' . $l['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                <?= tombol_hapus(base_url('layanan/delete/' . $l['id']), 'Hapus layanan ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
