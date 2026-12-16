<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
// Nilai lama (jika validasi gagal) agar baris layanan tidak hilang
$oldLayanan   = (array) (old('layanan_id', null, false) ?? ['']);
$oldJumlah    = (array) (old('jumlah', null, false) ?? [1]);
$oldKendaraan = (string) old('kendaraan_id', null, false);
$oldPetugas   = (string) old('petugas_id', null, false);
?>
<div class="card shadow-sm col-md-10">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Buka Order Cucian Baru</h5></div>
    <div class="card-body">
        <?php if (empty($petugas)): ?>
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Semua petugas sedang sibuk. Order baru dapat dibuat setelah ada petugas yang tersedia.</div>
        <?php endif; ?>
        <?php if (empty($layanan)): ?>
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada layanan aktif. Tambahkan layanan terlebih dahulu di menu Layanan.</div>
        <?php endif; ?>
        <form action="<?= base_url('cucian/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kendaraan</label>
                    <select name="kendaraan_id" class="form-select" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        <?php foreach($kendaraan as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= $oldKendaraan === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['no_plat']) ?> - <?= esc($k['nama_pemilik']) ?> (<?= esc($k['merek']) ?> <?= esc($k['tipe']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Petugas (Status Tersedia)</label>
                    <select name="petugas_id" class="form-select" required>
                        <option value="">-- Pilih Petugas --</option>
                        <?php foreach($petugas as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= $oldPetugas === (string) $m['id'] ? 'selected' : '' ?>><?= esc($m['nama']) ?> (<?= esc($m['spesialisasi']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan Kondisi Mobil <small class="text-muted">(opsional)</small></label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Mis. kotor lumpur, ada noda getah pohon"><?= old('catatan') ?></textarea>
            </div>

            <hr>
            <h6 class="fw-bold">Layanan yang Dipilih (Multi-Item)</h6>
            <div id="part-container">
                <?php foreach ($oldLayanan as $i => $oldId): ?>
                    <div class="row mb-2 part-row">
                        <div class="col-md-7">
                            <select name="layanan_id[]" class="form-select layanan-select">
                                <option value="" data-harga="0">-- Pilih Layanan --</option>
                                <?php foreach($layanan as $ly): ?>
                                    <option value="<?= $ly['id'] ?>" data-harga="<?= (float) $ly['harga'] ?>" <?= (string) $oldId === (string) $ly['id'] ? 'selected' : '' ?>><?= esc($ly['nama_layanan']) ?> - <?= rupiah($ly['harga']) ?> (<?= (int) $ly['durasi_menit'] ?> mnt)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="jumlah[]" class="form-control jumlah-input" placeholder="Jumlah" min="1" max="99" value="<?= esc((string) ($oldJumlah[$i] ?? 1)) ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-part"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" id="add-part" class="btn btn-outline-secondary btn-sm mb-3">+ Tambah Layanan Lain</button>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Biaya Tambahan (Rp) <small class="text-muted">mis. mobil besar / sangat kotor</small></label>
                    <input type="number" name="biaya_tambahan" id="biaya_tambahan" class="form-control" min="0" step="1" value="<?= old('biaya_tambahan') ?? '0' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estimasi Total</label>
                    <input type="text" id="estimasi_total" class="form-control bg-light fw-bold text-success" readonly value="Rp 0">
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan & Mulai Cuci</button>
            <a href="<?= base_url('cucian') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
const container = document.getElementById('part-container');

function hitungTotal() {
    let total = parseFloat(document.getElementById('biaya_tambahan').value) || 0;
    container.querySelectorAll('.part-row').forEach(function (row) {
        const opt = row.querySelector('.layanan-select').selectedOptions[0];
        const harga = opt ? parseFloat(opt.dataset.harga) || 0 : 0;
        const qty = parseInt(row.querySelector('.jumlah-input').value, 10) || 0;
        total += harga * qty;
    });
    document.getElementById('estimasi_total').value = 'Rp ' + total.toLocaleString('id-ID');
}

document.getElementById('add-part').addEventListener('click', function () {
    const newRow = container.querySelector('.part-row').cloneNode(true);
    newRow.querySelector('select').value = '';
    newRow.querySelector('input').value = 1;
    container.appendChild(newRow);
    hitungTotal();
});

container.addEventListener('click', function (e) {
    const tombol = e.target.closest('.remove-part');
    if (!tombol) return;
    if (container.querySelectorAll('.part-row').length > 1) {
        tombol.closest('.part-row').remove();
        hitungTotal();
    }
});

container.addEventListener('input', hitungTotal);
container.addEventListener('change', hitungTotal);
document.getElementById('biaya_tambahan').addEventListener('input', hitungTotal);
hitungTotal();
</script>
<?= $this->endSection() ?>
