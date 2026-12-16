<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$oldCucian = (string) (old('cucian_id', null, false) ?? ($terpilih > 0 ? $terpilih : ''));
$oldMetode = (string) (old('metode', null, false) ?? 'cash');
?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Input Transaksi Pembayaran</h5>
    </div>
    <div class="card-body">
        <?php if (empty($cucian)): ?>
            <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i> Tidak ada cucian berstatus selesai yang menunggu pembayaran.</div>
        <?php endif; ?>
        <form action="<?= base_url('pembayaran/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Pilih Kode Cucian (Status Selesai, Belum Dibayar)</label>
                <select name="cucian_id" id="cucian_id" class="form-select" required>
                    <option value="">-- Pilih Order --</option>
                    <?php foreach ($cucian as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $oldCucian === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['kode_cucian']) ?> - <?= esc($c['no_plat']) ?> (<?= esc($c['nama_pelanggan']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Tagihan (Rp)</label>
                <input type="number" id="total_tagihan" class="form-control bg-light" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Bayar (Uang Pelanggan)</label>
                <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" min="0" step="1" value="<?= old('jumlah_bayar') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kembalian (Rp)</label>
                <input type="text" id="kembalian_text" class="form-control bg-light fw-bold text-success" readonly
                    value="Rp 0">
            </div>

            <div class="mb-3">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode" class="form-select">
                    <option value="cash" <?= $oldMetode == 'cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="qris" <?= $oldMetode == 'qris' ? 'selected' : '' ?>>QRIS</option>
                    <option value="debit" <?= $oldMetode == 'debit' ? 'selected' : '' ?>>Debit</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-printer"></i> Bayar & Cetak Struk</button>
            <a href="<?= base_url('pembayaran') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
    const selectCucian = document.getElementById('cucian_id');

    function muatTotal() {
        const id = selectCucian.value;
        if (!id) {
            document.getElementById('total_tagihan').value = '';
            calculateChange();
            return;
        }
        fetch('<?= base_url('pembayaran/get_total') ?>/' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('total_tagihan').value = data.total_biaya;
                calculateChange();
            });
    }

    selectCucian.addEventListener('change', muatTotal);
    document.getElementById('jumlah_bayar').addEventListener('input', calculateChange);

    function calculateChange() {
        const total = parseFloat(document.getElementById('total_tagihan').value) || 0;
        const bayar = parseFloat(document.getElementById('jumlah_bayar').value) || 0;
        const kembalian = bayar - total;
        const el = document.getElementById('kembalian_text');

        if (kembalian >= 0) {
            el.value = 'Rp ' + kembalian.toLocaleString('id-ID');
            el.classList.remove('text-danger');
            el.classList.add('text-success');
        } else {
            el.value = 'Uang Kurang Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
            el.classList.remove('text-success');
            el.classList.add('text-danger');
        }
    }

    // Jika order sudah terpilih (dari tombol "Bayar"), langsung tampilkan totalnya
    if (selectCucian.value) {
        muatTotal();
    }
</script>
<?= $this->endSection() ?>
