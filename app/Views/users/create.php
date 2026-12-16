<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Tambah Pengguna Sistem</h5>
    </div>
    <div class="card-body">
        <?php $roleTerpilih = (string) (old('role', null, false) ?? 'admin'); ?>
        <form action="<?= base_url('users/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" <?= $roleTerpilih == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="kasir" <?= $roleTerpilih == 'kasir' ? 'selected' : '' ?>>Kasir</option>
                    <option value="owner" <?= $roleTerpilih == 'owner' ? 'selected' : '' ?>>Pemilik Usaha</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan User</button>
            <a href="<?= base_url('users') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
