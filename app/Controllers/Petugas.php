<?php
namespace App\Controllers;

use App\Models\PetugasModel;
use App\Models\CucianModel;

class Petugas extends BaseController
{
    protected PetugasModel $petugasModel;

    public function __construct()
    {
        $this->petugasModel = new PetugasModel();
    }

    protected function rules(bool $denganStatus = false): array
    {
        $rules = [
            'nama'         => ['label' => 'Nama petugas', 'rules' => 'required|max_length[100]'],
            'telepon'      => ['label' => 'Telepon', 'rules' => ['required', 'min_length[8]', 'max_length[20]', 'regex_match[/^[0-9+\- ]+$/]']],
            'spesialisasi' => ['label' => 'Spesialisasi', 'rules' => 'required|max_length[100]'],
        ];
        if ($denganStatus) {
            $rules['status'] = ['label' => 'Status', 'rules' => 'required|in_list[tersedia,sibuk]'];
        }
        return $rules;
    }

    public function index()
    {
        $data = [
            'title' => 'Data Petugas',
            'petugas' => $this->petugasModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('petugas/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Petugas'];
        return view('petugas/create', $data);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->petugasModel->insert([
            'nama'         => trim((string) $this->request->getPost('nama')),
            'telepon'      => trim((string) $this->request->getPost('telepon')),
            'spesialisasi' => trim((string) $this->request->getPost('spesialisasi')),
            'status'       => 'tersedia',
        ]);
        return redirect()->to(base_url('petugas'))->with('success', 'Data petugas berhasil disimpan.');
    }

    public function edit($id)
    {
        $petugas = $this->petugasModel->find($id);
        if (! $petugas) {
            return redirect()->to(base_url('petugas'))->with('error', 'Data petugas tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Petugas',
            'petugas' => $petugas
        ];
        return view('petugas/edit', $data);
    }

    public function update($id)
    {
        if (! $this->petugasModel->find($id)) {
            return redirect()->to(base_url('petugas'))->with('error', 'Data petugas tidak ditemukan.');
        }
        if (! $this->validate($this->rules(true))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->petugasModel->update($id, [
            'nama'         => trim((string) $this->request->getPost('nama')),
            'telepon'      => trim((string) $this->request->getPost('telepon')),
            'spesialisasi' => trim((string) $this->request->getPost('spesialisasi')),
            'status'       => (string) $this->request->getPost('status'),
        ]);
        return redirect()->to(base_url('petugas'))->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((new CucianModel())->where('petugas_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('petugas'))
                ->with('error', 'Petugas tidak dapat dihapus karena tercatat pada riwayat cucian.');
        }

        $this->petugasModel->delete($id);
        return redirect()->to(base_url('petugas'))->with('success', 'Data petugas berhasil dihapus.');
    }
}
