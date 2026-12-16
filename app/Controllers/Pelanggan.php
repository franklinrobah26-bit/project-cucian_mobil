<?php
namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\CucianModel;

class Pelanggan extends BaseController
{
    protected PelangganModel $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    protected function rules(): array
    {
        return [
            'nama'    => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'telepon' => ['label' => 'Telepon', 'rules' => ['required', 'min_length[8]', 'max_length[20]', 'regex_match[/^[0-9+\- ]+$/]']],
            'alamat'  => ['label' => 'Alamat', 'rules' => 'permit_empty|max_length[500]'],
        ];
    }

    protected function inputData(): array
    {
        return [
            'nama'    => trim((string) $this->request->getPost('nama')),
            'telepon' => trim((string) $this->request->getPost('telepon')),
            'alamat'  => trim((string) $this->request->getPost('alamat')),
        ];
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Pelanggan',
            'pelanggan' => $this->pelangganModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('pelanggan/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Pelanggan'];
        return view('pelanggan/create', $data);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->pelangganModel->insert($this->inputData());
        return redirect()->to(base_url('pelanggan'))->with('success', 'Data pelanggan berhasil disimpan.');
    }

    public function edit($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (! $pelanggan) {
            return redirect()->to(base_url('pelanggan'))->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $data = [
            'title'     => 'Edit Data Pelanggan',
            'pelanggan' => $pelanggan
        ];
        return view('pelanggan/edit', $data);
    }

    public function update($id)
    {
        if (! $this->pelangganModel->find($id)) {
            return redirect()->to(base_url('pelanggan'))->with('error', 'Data pelanggan tidak ditemukan.');
        }
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->pelangganModel->update($id, $this->inputData());
        return redirect()->to(base_url('pelanggan'))->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Pelanggan yang mobilnya punya riwayat cucian tidak boleh dihapus (menjaga riwayat transaksi)
        $riwayat = (new CucianModel())
            ->join('kendaraan', 'kendaraan.id = cucian.kendaraan_id')
            ->where('kendaraan.pelanggan_id', $id)
            ->countAllResults();

        if ($riwayat > 0) {
            return redirect()->to(base_url('pelanggan'))
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat cucian.');
        }

        $this->pelangganModel->delete($id);
        return redirect()->to(base_url('pelanggan'))->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
