<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Edit Data Cucian <span class="badge bg-dark"><?= esc($cucian['kode_cucian']) ?></span></h5>
    </div>
    <div class="card-body">
        <?php $statusTerpilih = (string) (old('status', null, false) ?? $cucian['status']); ?>
        <div class="row g-3 mb-3">
            <div class="col-md-6"><small class="text-muted">Kendaraan</small>
                <div class="fw-semibold"><?= esc($cucian['no_plat']) ?> · <?= esc($cucian['merek']) ?> <?= esc($cucian['tipe']) ?></div>
                <div class="text-muted"><?= esc($cucian['nama_pelanggan']) ?></div>
            </div>
            <div class="col-md-6"><small class="text-muted">Petugas</small>
                <div class="fw-semibold"><?= esc($cucian['nama_petugas']) ?></div>
                <div class="text-muted">Total layanan: <?= rupiah($cucian['total_layanan']) ?></div>
            </div>
        </div>
        <form action="<?= base_url('cucian/update/' . $cucian['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Catatan Kondisi Mobil</label>
                <textarea name="catatan" class="form-control" rows="3"><?= old('catatan') ?? esc((string) $cucian['catatan']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Biaya Tambahan (Rp)</label>
                <input type="number" name="biaya_tambahan" class="form-control" min="0" step="1"
                    value="<?= old('biaya_tambahan') ?? esc((string) (int) $cucian['biaya_tambahan']) ?>">
                <div class="form-text">Total biaya dihitung ulang otomatis: total layanan + biaya tambahan.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Cucian</label>
                <select name="status" class="form-select">
                    <option value="proses" <?= $statusTerpilih == 'proses' ? 'selected' : '' ?>>Proses</option>
                    <option value="selesai" <?= $statusTerpilih == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
                <div class="form-text">Saat status diubah ke selesai, petugas otomatis kembali berstatus tersedia.</div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Perbarui Cucian</button>
            <a href="<?= base_url('cucian') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
