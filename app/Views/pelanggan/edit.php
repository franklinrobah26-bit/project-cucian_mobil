<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Data Pelanggan</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('pelanggan/update/' . $pelanggan['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= old('nama') ?? esc($pelanggan['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor Telepon / WA</label>
                <input type="text" name="telepon" class="form-control" value="<?= old('telepon') ?? esc($pelanggan['telepon']) ?>"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= old('alamat') ?? esc((string) $pelanggan['alamat']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Data</button>
            <a href="<?= base_url('pelanggan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
