<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Tambah Kendaraan</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('kendaraan/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Pemilik (Pelanggan)</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (string) old('pelanggan_id', null, false) === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor Plat</label>
                <input type="text" name="no_plat" class="form-control" placeholder="B 1234 ABC" value="<?= old('no_plat') ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Merek</label>
                    <input type="text" name="merek" class="form-control" placeholder="Toyota / Honda" value="<?= old('merek') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe / Model</label>
                    <input type="text" name="tipe" class="form-control" placeholder="Avanza / Brio" value="<?= old('tipe') ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text" name="warna" class="form-control" placeholder="Putih" value="<?= old('warna') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Pembuatan</label>
                    <input type="number" name="tahun" class="form-control" placeholder="2020" value="<?= old('tahun') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Data</button>
            <a href="<?= base_url('kendaraan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
