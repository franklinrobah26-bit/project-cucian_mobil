<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Data Petugas</h5>
    </div>
    <div class="card-body">
        <?php $statusTerpilih = (string) (old('status', null, false) ?? $petugas['status']); ?>
        <form action="<?= base_url('petugas/update/' . $petugas['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Petugas</label>
                <input type="text" name="nama" class="form-control" value="<?= old('nama') ?? esc($petugas['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control" value="<?= old('telepon') ?? esc($petugas['telepon']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="spesialisasi" class="form-control" value="<?= old('spesialisasi') ?? esc($petugas['spesialisasi']) ?>"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Petugas</label>
                <select name="status" class="form-select">
                    <option value="tersedia" <?= $statusTerpilih == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="sibuk" <?= $statusTerpilih == 'sibuk' ? 'selected' : '' ?>>Sibuk</option>
                </select>
                <div class="form-text">Status berubah otomatis saat order cucian dibuat atau diselesaikan.</div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Data</button>
            <a href="<?= base_url('petugas') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
