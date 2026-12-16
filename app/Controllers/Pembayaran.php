<?php namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\CucianModel;
use App\Models\DetailCucianModel;

class Pembayaran extends BaseController {
    protected $pembayaranModel;
    protected $cucianModel;

    public function __construct() {
        $this->pembayaranModel = new PembayaranModel();
        $this->cucianModel     = new CucianModel();
    }

    public function index() {
        $data = [
            'title'      => 'Transaksi Pembayaran',
            'pembayaran' => $this->pembayaranModel->getWithCucian()
        ];
        return view('pembayaran/index', $data);
    }

    public function create() {
        $data = [
            'title'    => 'Input Transaksi Pembayaran',
            'cucian'   => $this->cucianModel->getBelumDibayar(),
            // Dipakai tombol "Bayar" dari halaman cucian: ?cucian_id=ID
            'terpilih' => (int) $this->request->getGet('cucian_id'),
        ];
        return view('pembayaran/create', $data);
    }

    public function getTotalTagihan($cucianId) {
        $cucian = $this->cucianModel->find($cucianId);
        return $this->response->setJSON([
            'total_biaya' => $cucian ? $cucian['total_biaya'] : 0
        ]);
    }

    public function store()
    {
        $cucianId    = (int) $this->request->getPost('cucian_id');
        $jumlahBayar = (float) $this->request->getPost('jumlah_bayar');
        $metode      = (string) $this->request->getPost('metode');

        $cucian = $this->cucianModel->find($cucianId);
        if (! $cucian || $cucian['status'] !== 'selesai') {
            return $this->backWithErrors('Cucian tidak ditemukan atau belum selesai.');
        }

        // Satu pembayaran per cucian; cegah penagihan ganda
        if ($this->pembayaranModel->where('cucian_id', $cucianId)->first()) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Cucian ini sudah memiliki transaksi pembayaran.');
        }

        $totalTagihan = (float) $cucian['total_biaya'];
        if ($jumlahBayar <= 0 || $jumlahBayar < $totalTagihan) {
            return $this->backWithErrors('Jumlah bayar harus sama dengan atau lebih besar dari total tagihan.');
        }

        if ($jumlahBayar >= 10000000000) {
            return $this->backWithErrors('Jumlah bayar terlalu besar.');
        }

        if (! in_array($metode, ['cash', 'qris', 'debit'], true)) {
            return $this->backWithErrors('Metode pembayaran tidak valid.');
        }

        try {
            $pembayaranId = $this->pembayaranModel->insert([
                'cucian_id'     => $cucianId,
                'total_tagihan' => $totalTagihan,
                'jumlah_bayar'  => $jumlahBayar,
                'kembalian'     => $jumlahBayar - $totalTagihan,
                'metode'        => $metode,
                'status_bayar'  => 'lunas',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Pembayaran::store gagal: ' . $e->getMessage());
            $pembayaranId = false;
        }

        if (! $pembayaranId) {
            return $this->backWithErrors('Pembayaran gagal disimpan. Periksa data dan konfigurasi database.');
        }

        return redirect()->to(base_url('pembayaran/cetak/' . $pembayaranId));
    }

    public function cetakStruk($id) {
        $pembayaran = $this->pembayaranModel->find($id);
        if (! $pembayaran) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $cucian = $this->cucianModel->getFullCucian($pembayaran['cucian_id']);
        if (! $cucian) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data cucian tidak ditemukan.');
        }
        $detail = (new DetailCucianModel())->getItemsByCucian($cucian['id']);

        $data = [
            'pembayaran' => $pembayaran,
            'cucian'     => $cucian,
            'details'    => $detail,
            'kasir'      => (string) session()->get('username'),
        ];
        return view('pembayaran/cetak_struk', $data);
    }

    public function edit($id)
    {
        $pembayaran = $this->pembayaranModel->getWithCucian($id);
        if (! $pembayaran) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Pembayaran',
            'pembayaran' => $pembayaran,
        ];
        return view('pembayaran/edit', $data);
    }

    public function update($id)
    {
        $pembayaran = $this->pembayaranModel->find($id);
        if (! $pembayaran) {
            return redirect()->to(base_url('pembayaran'))->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $metode = (string) $this->request->getPost('metode');
        $status = (string) $this->request->getPost('status_bayar');
        if (! in_array($metode, ['cash', 'qris', 'debit'], true)
            || ! in_array($status, ['lunas', 'pending'], true)) {
            return $this->backWithErrors('Data pembayaran tidak valid.');
        }

        $this->pembayaranModel->update($id, [
            'metode' => $metode,
            'status_bayar' => $status,
        ]);
        return redirect()->to(base_url('pembayaran'))->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->pembayaranModel->delete($id);
        return redirect()->to(base_url('pembayaran'))->with('success', 'Data transaksi berhasil dihapus.');
    }
}
