<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Kendaraan</h5>
    </div>
    <div class="card-body">
        <?php $pemilikTerpilih = (string) (old('pelanggan_id', null, false) ?? $kendaraan['pelanggan_id']); ?>
        <form action="<?= base_url('kendaraan/update/' . $kendaraan['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Pemilik (Pelanggan)</label>
                <select name="pelanggan_id" class="form-select" required>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (string) $p['id'] === $pemilikTerpilih ? 'selected' : '' ?>>
                            <?= esc($p['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor Plat</label>
                <input type="text" name="no_plat" class="form-control" value="<?= old('no_plat') ?? esc($kendaraan['no_plat']) ?>"
                    required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Merek</label>
                    <input type="text" name="merek" class="form-control" value="<?= old('merek') ?? esc($kendaraan['merek']) ?>"
                        required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe / Model</label>
                    <input type="text" name="tipe" class="form-control" value="<?= old('tipe') ?? esc($kendaraan['tipe']) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text" name="warna" class="form-control" value="<?= old('warna') ?? esc((string) $kendaraan['warna']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Pembuatan</label>
                    <input type="number" name="tahun" class="form-control" value="<?= old('tahun') ?? esc((string) $kendaraan['tahun']) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Data</button>
            <a href="<?= base_url('kendaraan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
