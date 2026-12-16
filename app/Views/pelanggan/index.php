<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-people"></i> Daftar Pelanggan</h5>
        <a href="<?= base_url('pelanggan/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>
            Tambah Pelanggan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pelanggan)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pelanggan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($pelanggan as $key => $p): ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td><?= esc($p['nama']) ?></td>
                            <td><?= esc($p['telepon']) ?></td>
                            <td><?= esc($p['alamat']) ?></td>
                            <td>
                                <a href="<?= base_url('pelanggan/edit/' . $p['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i> Edit</a>
                                <?= tombol_hapus(base_url('pelanggan/delete/' . $p['id']), 'Hapus data pelanggan ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
