<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$metodeTerpilih = (string) (old('metode', null, false) ?? $pembayaran['metode']);
$statusTerpilih = (string) (old('status_bayar', null, false) ?? $pembayaran['status_bayar']);
?>
<div class="card shadow-sm border-0 col-lg-8">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Edit Pembayaran</h5></div>
    <div class="card-body">
        <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i> Nominal transaksi tidak dapat diubah dari halaman ini agar riwayat pembayaran tetap konsisten.</div>
        <form action="<?= base_url('pembayaran/update/' . $pembayaran['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Kode Cucian</label>
                <input class="form-control" value="<?= esc($pembayaran['kode_cucian'] . ' - ' . $pembayaran['no_plat']) ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Total Tagihan (Rp)</label>
                <input class="form-control" value="<?= rupiah($pembayaran['total_tagihan']) ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Bayar (Rp)</label>
                <input class="form-control" value="<?= rupiah($pembayaran['jumlah_bayar']) ?>" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode" class="form-select" required>
                    <option value="cash" <?= $metodeTerpilih === 'cash' ? 'selected' : '' ?>>Tunai</option>
                    <option value="qris" <?= $metodeTerpilih === 'qris' ? 'selected' : '' ?>>QRIS</option>
                    <option value="debit" <?= $metodeTerpilih === 'debit' ? 'selected' : '' ?>>Debit</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Pembayaran</label>
                <select name="status_bayar" class="form-select" required>
                    <option value="lunas" <?= $statusTerpilih === 'lunas' ? 'selected' : '' ?>>Lunas</option>
                    <option value="pending" <?= $statusTerpilih === 'pending' ? 'selected' : '' ?>>Pending</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Simpan Perubahan</button>
            <a href="<?= base_url('pembayaran') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
