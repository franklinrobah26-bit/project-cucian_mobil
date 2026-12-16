<?php namespace App\Controllers;

use App\Models\CucianModel;
use App\Models\DetailCucianModel;
use App\Models\KendaraanModel;
use App\Models\PetugasModel;
use App\Models\LayananModel;
use App\Models\PembayaranModel;

class Cucian extends BaseController {
    protected $cucianModel;
    protected $detailModel;
    protected $petugasModel;
    protected $layananModel;
    protected $pembayaranModel;

    public function __construct() {
        $this->cucianModel     = new CucianModel();
        $this->detailModel     = new DetailCucianModel();
        $this->petugasModel    = new PetugasModel();
        $this->layananModel    = new LayananModel();
        $this->pembayaranModel = new PembayaranModel();
    }

    public function index() {
        $data = [
            'title'  => 'Daftar Cucian Mobil',
            'cucian' => $this->cucianModel->getFullCucian()
        ];
        return view('cucian/index', $data);
    }

    public function create() {
        $kendaraan = new KendaraanModel();
        $data = [
            'title'     => 'Buka Order Cucian Baru',
            'kendaraan' => $kendaraan->getWithPelanggan(),
            'petugas'   => $this->petugasModel->where('status', 'tersedia')->findAll(),
            'layanan'   => $this->layananModel->where('status', 'aktif')->orderBy('kode_layanan', 'ASC')->findAll()
        ];
        return view('cucian/create', $data);
    }

    public function store()
    {
        $rules = [
            'kendaraan_id'   => ['label' => 'Kendaraan', 'rules' => 'required|is_natural_no_zero|is_not_unique[kendaraan.id]'],
            'petugas_id'     => ['label' => 'Petugas', 'rules' => 'required|is_natural_no_zero|is_not_unique[petugas.id]'],
            'biaya_tambahan' => ['label' => 'Biaya tambahan', 'rules' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than[1000000000]'],
            'catatan'        => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[1000]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $kendaraanId   = (int) $this->request->getPost('kendaraan_id');
        $petugasId     = (int) $this->request->getPost('petugas_id');
        $biayaTambahan = (float) $this->request->getPost('biaya_tambahan');
        $catatan       = trim((string) $this->request->getPost('catatan'));
        $layananIds    = (array) ($this->request->getPost('layanan_id') ?? []);
        $jumlahs       = (array) ($this->request->getPost('jumlah') ?? []);

        $petugas = $this->petugasModel->find($petugasId);
        if (! $petugas || $petugas['status'] !== 'tersedia') {
            return $this->backWithErrors('Petugas tidak valid atau sedang sibuk.');
        }

        // Gabungkan baris layanan yang sama: layanan_id => jumlah
        $items = [];
        foreach ($layananIds as $i => $layananId) {
            $layananId = (int) $layananId;
            $qty = isset($jumlahs[$i]) ? (int) $jumlahs[$i] : 0;
            if ($layananId < 1 || $qty < 1) {
                continue;
            }
            $items[$layananId] = ($items[$layananId] ?? 0) + $qty;
        }

        if ($items === []) {
            return $this->backWithErrors('Pilih minimal satu layanan cuci.');
        }

        $daftarLayanan = [];
        foreach ($this->layananModel->whereIn('id', array_keys($items))->findAll() as $row) {
            $daftarLayanan[(int) $row['id']] = $row;
        }

        $totalLayanan = 0.0;
        $detailItems  = [];
        foreach ($items as $layananId => $qty) {
            $layanan = $daftarLayanan[$layananId] ?? null;
            if (! $layanan || $layanan['status'] !== 'aktif') {
                return $this->backWithErrors('Layanan tidak ditemukan atau sudah tidak aktif.');
            }
            if ($qty > 99) {
                return $this->backWithErrors('Jumlah per layanan maksimal 99.');
            }

            // Harga selalu diambil dari database, bukan dari input form
            $subtotal = (float) $layanan['harga'] * $qty;
            $totalLayanan += $subtotal;
            $detailItems[] = [
                'layanan_id'   => $layananId,
                'jumlah'       => $qty,
                'harga_satuan' => $layanan['harga'],
                'subtotal'     => $subtotal,
            ];
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $cucianId = $this->cucianModel->insert([
                'kode_cucian'    => 'CWS-' . date('YmdHis') . random_int(10, 99),
                'kendaraan_id'   => $kendaraanId,
                'petugas_id'     => $petugasId,
                'catatan'        => $catatan === '' ? null : $catatan,
                'biaya_tambahan' => $biayaTambahan,
                'total_layanan'  => $totalLayanan,
                'total_biaya'    => $biayaTambahan + $totalLayanan,
                'status'         => 'proses',
            ]);
            if (! $cucianId) {
                throw new \RuntimeException('Gagal menyimpan data cucian.');
            }

            foreach ($detailItems as $item) {
                $item['cucian_id'] = $cucianId;
                if (! $this->detailModel->insert($item)) {
                    throw new \RuntimeException('Gagal menyimpan detail layanan cucian.');
                }
            }

            if (! $this->petugasModel->update($petugasId, ['status' => 'sibuk'])) {
                throw new \RuntimeException('Gagal memperbarui status petugas.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Cucian::store gagal: ' . $e->getMessage());
            return $this->backWithErrors('Transaksi cucian gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('cucian'))->with('success', 'Order cucian berhasil dibuat.');
    }

    public function detail($id) {
        $cucian = $this->cucianModel->getFullCucian($id);
        if (! $cucian) {
            return redirect()->to(base_url('cucian'))->with('error', 'Data cucian tidak ditemukan.');
        }
        return view('cucian/detail', [
            'title'      => 'Detail Cucian',
            'cucian'     => $cucian,
            'details'    => $this->detailModel->getItemsByCucian($id),
            'pembayaran' => $this->pembayaranModel->where('cucian_id', $id)->first(),
        ]);
    }

    public function edit($id)
    {
        $cucian = $this->cucianModel->getFullCucian($id);
        if (! $cucian) {
            return redirect()->to(base_url('cucian'))->with('error', 'Data cucian tidak ditemukan.');
        }
        if ($cucian['pembayaran_id']) {
            return redirect()->to(base_url('cucian'))->with('error', 'Cucian ini sudah dibayar sehingga datanya tidak dapat diubah.');
        }

        $data = [
            'title'  => 'Edit Data Cucian',
            'cucian' => $cucian,
        ];
        return view('cucian/edit', $data);
    }

    public function update($id) {
        $cucian = $this->cucianModel->find($id);
        if (! $cucian) {
            return redirect()->to(base_url('cucian'))->with('error', 'Data cucian tidak ditemukan.');
        }
        if ($this->pembayaranModel->where('cucian_id', $id)->first()) {
            return redirect()->to(base_url('cucian'))->with('error', 'Cucian ini sudah dibayar sehingga datanya tidak dapat diubah.');
        }

        $rules = [
            'status'         => ['label' => 'Status', 'rules' => 'required|in_list[proses,selesai]'],
            'biaya_tambahan' => ['label' => 'Biaya tambahan', 'rules' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than[1000000000]'],
            'catatan'        => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[1000]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $status        = (string) $this->request->getPost('status');
        $biayaTambahan = (float) $this->request->getPost('biaya_tambahan');
        $catatan       = trim((string) $this->request->getPost('catatan'));

        $this->cucianModel->update($id, [
            'catatan'        => $catatan === '' ? null : $catatan,
            'biaya_tambahan' => $biayaTambahan,
            'total_biaya'    => (float) $cucian['total_layanan'] + $biayaTambahan,
            'status'         => $status,
        ]);

        // Petugas otomatis tersedia lagi saat cucian selesai (atau sibuk lagi jika dibuka kembali)
        $this->syncStatusPetugas($cucian['petugas_id']);

        return redirect()->to(base_url('cucian'))->with('success', 'Data cucian berhasil diperbarui.');
    }

    public function delete($id)
    {
        $cucian = $this->cucianModel->find($id);
        if (! $cucian) {
            return redirect()->to(base_url('cucian'))->with('error', 'Data cucian tidak ditemukan.');
        }
        if ($this->pembayaranModel->where('cucian_id', $id)->first()) {
            return redirect()->to(base_url('cucian'))
                ->with('error', 'Cucian sudah memiliki pembayaran. Hapus data pembayarannya terlebih dahulu.');
        }

        $this->detailModel->where('cucian_id', $id)->delete();
        $this->cucianModel->delete($id);
        $this->syncStatusPetugas($cucian['petugas_id']);

        return redirect()->to(base_url('cucian'))->with('success', 'Data cucian berhasil dihapus.');
    }

    /**
     * Status petugas = sibuk jika masih punya cucian berstatus proses, selain itu tersedia.
     */
    protected function syncStatusPetugas($petugasId): void
    {
        $aktif = $this->cucianModel
            ->where('petugas_id', $petugasId)
            ->where('status', 'proses')
            ->countAllResults();

        $this->petugasModel->update($petugasId, ['status' => $aktif > 0 ? 'sibuk' : 'tersedia']);
    }
}
