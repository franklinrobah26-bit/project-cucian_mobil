<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-gear"></i> Manajemen User</h5>
        <a href="<?= base_url('users/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah
            User</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= esc($u['username']) ?></td>
                            <td><?= esc($u['email']) ?></td>
                            <td><span class="badge bg-primary"><?= esc($u['role']) ?></span></td>
                            <td>
                                <a href="<?= base_url('users/edit/' . $u['id']) ?>" class="btn btn-warning btn-sm text-white"><i
                                        class="bi bi-pencil"></i></a>
                                <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                    <?= tombol_hapus(base_url('users/delete/' . $u['id']), 'Hapus user ini?') ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
