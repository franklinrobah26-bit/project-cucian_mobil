<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Tambah Layanan</h5>
    </div>
    <div class="card-body">
        <?php $statusTerpilih = (string) (old('status', null, false) ?? 'aktif'); ?>
        <form action="<?= base_url('layanan/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Kode Layanan</label>
                <input type="text" name="kode_layanan" class="form-control" placeholder="LYN-011" value="<?= old('kode_layanan') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" placeholder="Cuci Body Reguler" value="<?= old('nama_layanan') ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" min="0" step="1" value="<?= old('harga') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Durasi (menit)</label>
                    <input type="number" name="durasi_menit" class="form-control" min="1" value="<?= old('durasi_menit') ?? '30' ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="aktif" <?= $statusTerpilih == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $statusTerpilih == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Data</button>
            <a href="<?= base_url('layanan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
