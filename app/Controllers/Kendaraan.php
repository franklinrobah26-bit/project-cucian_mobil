<?php
namespace App\Controllers;

use App\Models\KendaraanModel;
use App\Models\PelangganModel;
use App\Models\CucianModel;

class Kendaraan extends BaseController
{
    protected KendaraanModel $kendaraanModel;
    protected PelangganModel $pelangganModel;

    public function __construct()
    {
        $this->kendaraanModel = new KendaraanModel();
        $this->pelangganModel = new PelangganModel();
    }

    /**
     * @param int|string|null $id ID kendaraan yang sedang diedit (dikecualikan dari cek plat unik)
     */
    protected function rules($id = null): array
    {
        $unikPlat = $id === null
            ? 'is_unique[kendaraan.no_plat]'
            : 'is_unique[kendaraan.no_plat,id,' . (int) $id . ']';

        return [
            'pelanggan_id' => ['label' => 'Pelanggan', 'rules' => 'required|is_natural_no_zero|is_not_unique[pelanggan.id]'],
            'no_plat'      => ['label' => 'Nomor plat', 'rules' => 'required|max_length[15]|' . $unikPlat],
            'merek'        => ['label' => 'Merek', 'rules' => 'required|max_length[50]'],
            'tipe'         => ['label' => 'Tipe', 'rules' => 'required|max_length[50]'],
            'tahun'        => ['label' => 'Tahun', 'rules' => 'permit_empty|integer|greater_than_equal_to[1950]|less_than_equal_to[' . ((int) date('Y') + 1) . ']'],
            'warna'        => ['label' => 'Warna', 'rules' => 'permit_empty|max_length[30]'],
        ];
    }

    protected function inputData(): array
    {
        $tahun = trim((string) $this->request->getPost('tahun'));
        $warna = trim((string) $this->request->getPost('warna'));

        return [
            'pelanggan_id' => (int) $this->request->getPost('pelanggan_id'),
            'no_plat'      => strtoupper(trim((string) preg_replace('/\s+/', ' ', (string) $this->request->getPost('no_plat')))),
            'merek'        => trim((string) $this->request->getPost('merek')),
            'tipe'         => trim((string) $this->request->getPost('tipe')),
            'tahun'        => $tahun === '' ? null : (int) $tahun,
            'warna'        => $warna === '' ? null : $warna,
        ];
    }

    public function index()
    {
        $data = [
            'title' => 'Data Kendaraan',
            'kendaraan' => $this->kendaraanModel->getWithPelanggan()
        ];
        return view('kendaraan/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kendaraan',
            'pelanggan' => $this->pelangganModel->orderBy('nama', 'ASC')->findAll()
        ];
        return view('kendaraan/create', $data);
    }

    public function store()
    {
        // Validasi dilakukan pada data yang sudah dinormalisasi (plat huruf besar, spasi dirapikan)
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->kendaraanModel->insert($data);
        return redirect()->to(base_url('kendaraan'))->with('success', 'Data kendaraan berhasil disimpan.');
    }

    public function edit($id)
    {
        $kendaraan = $this->kendaraanModel->find($id);
        if (! $kendaraan) {
            return redirect()->to(base_url('kendaraan'))->with('error', 'Data kendaraan tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Kendaraan',
            'kendaraan' => $kendaraan,
            'pelanggan' => $this->pelangganModel->orderBy('nama', 'ASC')->findAll()
        ];
        return view('kendaraan/edit', $data);
    }

    public function update($id)
    {
        if (! $this->kendaraanModel->find($id)) {
            return redirect()->to(base_url('kendaraan'))->with('error', 'Data kendaraan tidak ditemukan.');
        }
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules($id))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->kendaraanModel->update($id, $data);
        return redirect()->to(base_url('kendaraan'))->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((new CucianModel())->where('kendaraan_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('kendaraan'))
                ->with('error', 'Kendaraan tidak dapat dihapus karena memiliki riwayat cucian.');
        }

        $this->kendaraanModel->delete($id);
        return redirect()->to(base_url('kendaraan'))->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
