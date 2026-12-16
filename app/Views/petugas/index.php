<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge"></i> Tim Petugas Cuci</h5>
        <a href="<?= base_url('petugas/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah
            Petugas</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Spesialisasi</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($petugas)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data petugas.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($petugas as $m): ?>
                        <tr>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= esc($m['telepon']) ?></td>
                            <td><?= esc($m['spesialisasi']) ?></td>
                            <td>
                                <span class="badge <?= $m['status'] == 'tersedia' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= esc($m['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('petugas/edit/' . $m['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                <?= tombol_hapus(base_url('petugas/delete/' . $m['id']), 'Hapus data petugas ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
