<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-car-front"></i> Data Kendaraan</h5>
        <a href="<?= base_url('kendaraan/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i>
            Tambah Kendaraan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Plat</th>
                        <th>Pemilik</th>
                        <th>Merek / Tipe</th>
                        <th>Warna</th>
                        <th>Tahun</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kendaraan)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kendaraan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($kendaraan as $k): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= esc($k['no_plat']) ?></span></td>
                            <td><?= esc($k['nama_pemilik']) ?></td>
                            <td><?= esc($k['merek']) ?> - <?= esc($k['tipe']) ?></td>
                            <td><?= esc($k['warna']) ?></td>
                            <td><?= esc($k['tahun']) ?></td>
                            <td>
                                <a href="<?= base_url('kendaraan/edit/' . $k['id']) ?>"
                                    class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                <?= tombol_hapus(base_url('kendaraan/delete/' . $k['id']), 'Hapus kendaraan ini?') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
