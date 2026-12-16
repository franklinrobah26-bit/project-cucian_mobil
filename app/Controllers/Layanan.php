<?php
namespace App\Controllers;

use App\Models\LayananModel;
use App\Models\DetailCucianModel;

class Layanan extends BaseController
{
    protected LayananModel $layananModel;

    public function __construct()
    {
        $this->layananModel = new LayananModel();
    }

    /**
     * @param int|string|null $id ID layanan yang sedang diedit (dikecualikan dari cek kode unik)
     */
    protected function rules($id = null): array
    {
        $unikKode = $id === null
            ? 'is_unique[layanan.kode_layanan]'
            : 'is_unique[layanan.kode_layanan,id,' . (int) $id . ']';

        return [
            'kode_layanan' => ['label' => 'Kode layanan', 'rules' => 'required|max_length[50]|' . $unikKode],
            'nama_layanan' => ['label' => 'Nama layanan', 'rules' => 'required|max_length[100]'],
            'harga'        => ['label' => 'Harga', 'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[10000000000]'],
            'durasi_menit' => ['label' => 'Durasi', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[1440]'],
            'status'       => ['label' => 'Status', 'rules' => 'required|in_list[aktif,nonaktif]'],
        ];
    }

    protected function inputData(): array
    {
        return [
            'kode_layanan' => strtoupper(trim((string) $this->request->getPost('kode_layanan'))),
            'nama_layanan' => trim((string) $this->request->getPost('nama_layanan')),
            'harga'        => (float) $this->request->getPost('harga'),
            'durasi_menit' => (int) $this->request->getPost('durasi_menit'),
            'status'       => (string) $this->request->getPost('status'),
        ];
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Layanan Cuci',
            'layanan' => $this->layananModel->orderBy('kode_layanan', 'ASC')->findAll()
        ];
        return view('layanan/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Layanan Baru'];
        return view('layanan/create', $data);
    }

    public function store()
    {
        // Validasi dilakukan pada data yang sudah dinormalisasi (kode layanan huruf besar)
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->layananModel->insert($data);
        return redirect()->to(base_url('layanan'))->with('success', 'Layanan berhasil disimpan.');
    }

    public function edit($id)
    {
        $layanan = $this->layananModel->find($id);
        if (! $layanan) {
            return redirect()->to(base_url('layanan'))->with('error', 'Data layanan tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Layanan',
            'layanan' => $layanan
        ];
        return view('layanan/edit', $data);
    }

    public function update($id)
    {
        if (! $this->layananModel->find($id)) {
            return redirect()->to(base_url('layanan'))->with('error', 'Data layanan tidak ditemukan.');
        }
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules($id))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->layananModel->update($id, $data);
        return redirect()->to(base_url('layanan'))->with('success', 'Layanan berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((new DetailCucianModel())->where('layanan_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('layanan'))
                ->with('error', 'Layanan sudah pernah dipakai pada transaksi. Ubah statusnya menjadi nonaktif saja.');
        }

        $this->layananModel->delete($id);
        return redirect()->to(base_url('layanan'))->with('success', 'Layanan berhasil dihapus.');
    }
}
