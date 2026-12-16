<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - <?= esc($cucian['kode_cucian']) ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: auto;
            font-size: 12px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .line {
            border-bottom: 1px dashed #000;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Cetak</button>
        <a href="<?= base_url('pembayaran') ?>">Kembali</a>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">KILAP CAR WASH</h3>
        <p style="margin: 2px 0;">Jl. Cuci Mobil No. 1, City</p>
        <p style="margin: 2px 0;">Telp: 0812-3456-7890</p>
    </div>

    <div class="line"></div>
    <p>Kode: <?= esc($cucian['kode_cucian']) ?><br>
        Tanggal: <?= esc(date('d-m-Y H:i', strtotime($pembayaran['created_at']))) ?><br>
        Pelanggan: <?= esc($cucian['nama_pelanggan']) ?><br>
        Plat: <?= esc($cucian['no_plat']) ?> (<?= esc($cucian['merek']) ?> <?= esc($cucian['tipe']) ?>)<br>
        Petugas: <?= esc($cucian['nama_petugas']) ?><br>
        Kasir: <?= esc($kasir) ?></p>
    <div class="line"></div>

    <table>
        <?php foreach ($details as $item): ?>
            <tr>
                <td colspan="3"><?= esc($item['nama_layanan']) ?></td>
            </tr>
            <tr>
                <td><?= (int) $item['jumlah'] ?> x <?= rupiah($item['harga_satuan'], false) ?></td>
                <td></td>
                <td class="text-right"><?= rupiah($item['subtotal'], false) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ((float) $cucian['biaya_tambahan'] > 0): ?>
            <tr>
                <td colspan="2">Biaya Tambahan</td>
                <td class="text-right"><?= rupiah($cucian['biaya_tambahan'], false) ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="line"></div>
    <table>
        <tr>
            <td>Total Tagihan</td>
            <td class="text-right"><?= rupiah($pembayaran['total_tagihan']) ?></td>
        </tr>
        <tr>
            <td>Bayar (<?= esc(strtoupper($pembayaran['metode'])) ?>)</td>
            <td class="text-right"><?= rupiah($pembayaran['jumlah_bayar']) ?></td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="text-right"><?= rupiah($pembayaran['kembalian']) ?></td>
        </tr>
    </table>
    <div class="line"></div>

    <p class="text-center">-- Terima Kasih --<br>Mobil Kinclong, Hati Tenang</p>
</body>

</html>
