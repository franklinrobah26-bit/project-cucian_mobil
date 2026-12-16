<?php
namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * @param int|string|null $id ID user yang sedang diedit; null berarti user baru
     */
    protected function rules($id = null): array
    {
        $unik = static fn (string $field): string => $id === null
            ? "is_unique[users.{$field}]"
            : "is_unique[users.{$field},id," . (int) $id . ']';

        return [
            'username' => ['label' => 'Username', 'rules' => 'required|min_length[3]|max_length[50]|' . $unik('username')],
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]|' . $unik('email')],
            // Saat edit, password boleh kosong (berarti tidak diubah)
            'password' => ['label' => 'Password', 'rules' => ($id === null ? 'required' : 'permit_empty') . '|min_length[6]|max_length[72]'],
            'role'     => ['label' => 'Role', 'rules' => 'required|in_list[admin,kasir,owner]'],
        ];
    }

    public function index()
    {
        $data = [
            'title' => 'Pengaturan Pengguna',
            'users' => $this->userModel->findAll()
        ];
        return view('users/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah User Sistem'];
        return view('users/create', $data);
    }

    protected function inputData(): array
    {
        return [
            'username' => trim((string) $this->request->getPost('username')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => (string) $this->request->getPost('password'),
            'role'     => (string) $this->request->getPost('role'),
        ];
    }

    public function store()
    {
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->userModel->insert($data);
        return redirect()->to(base_url('users'))->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to(base_url('users'))->with('error', 'Pengguna tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Pengguna',
            'user' => $user
        ];
        return view('users/edit', $data);
    }

    public function update($id)
    {
        if (! $this->userModel->find($id)) {
            return redirect()->to(base_url('users'))->with('error', 'Pengguna tidak ditemukan.');
        }
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules($id))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $saveData = [
            'username' => $data['username'],
            'email'    => $data['email'],
            'role'     => $data['role'],
        ];

        // Password kosong = tidak diubah
        if ($data['password'] !== '') {
            $saveData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $saveData);

        // Jika yang diedit adalah akun yang sedang login, sinkronkan session-nya
        if ((int) $id === (int) session()->get('user_id')) {
            session()->set(['username' => $saveData['username'], 'role' => $saveData['role']]);
        }

        return redirect()->to(base_url('users'))->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->to(base_url('users'))->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $this->userModel->delete($id);
        return redirect()->to(base_url('users'))->with('success', 'Pengguna berhasil dihapus.');
    }
}
