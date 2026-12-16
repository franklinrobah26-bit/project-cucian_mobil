<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3 shadow-sm rounded-3">
            <h5>Pelanggan</h5>
            <h2 class="fw-bold mb-0"><?= $total_pelanggan ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3 shadow-sm rounded-3">
            <h5>Kendaraan</h5>
            <h2 class="fw-bold mb-0"><?= $total_kendaraan ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3 shadow-sm rounded-3">
            <h5>Cucian Aktif</h5>
            <h2 class="fw-bold mb-0"><?= $total_cucian ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white p-3 shadow-sm rounded-3">
            <h5>Layanan Aktif</h5>
            <h2 class="fw-bold mb-0"><?= $total_layanan ?></h2>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card border-success shadow-sm p-3 rounded-3">
            <h5 class="text-success"><i class="bi bi-cash-coin"></i> Pendapatan Hari Ini</h5>
            <h2 class="fw-bold mb-0"><?= rupiah($pendapatan_hari) ?></h2>
            <small class="text-muted">Dari pembayaran berstatus lunas</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-primary shadow-sm p-3 rounded-3">
            <h5 class="text-primary"><i class="bi bi-check2-circle"></i> Cucian Selesai Hari Ini</h5>
            <h2 class="fw-bold mb-0"><?= $selesai_hari_ini ?></h2>
            <small class="text-muted">Mobil yang sudah selesai dicuci</small>
        </div>
    </div>
</div>

<?php if (in_array((string) session()->get('role'), ['admin', 'owner'], true)): ?>
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-droplet-half"></i> Sedang Dicuci</h5>
            <a href="<?= base_url('cucian') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Plat</th>
                            <th>Mobil</th>
                            <th>Petugas</th>
                            <th>Mulai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($cucian_aktif)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada mobil yang sedang dicuci.</td></tr>
                        <?php else: foreach ($cucian_aktif as $c): ?>
                            <tr>
                                <td><a href="<?= base_url('cucian/detail/' . $c['id']) ?>"><span class="badge bg-dark"><?= esc($c['kode_cucian']) ?></span></a></td>
                                <td><?= esc($c['no_plat']) ?></td>
                                <td><?= esc($c['merek']) ?> <?= esc($c['tipe']) ?></td>
                                <td><?= esc($c['nama_petugas']) ?></td>
                                <td><?= esc(date('H:i', strtotime($c['created_at']))) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
