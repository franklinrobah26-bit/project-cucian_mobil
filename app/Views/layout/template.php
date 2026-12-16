<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $pageTitle = (isset($title) && is_string($title)) ? $title : 'Dashboard'; ?>
    <title><?= esc($pageTitle) ?> · Kilap Car Wash</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root { --cw-primary: #0891b2; --cw-primary-dark: #0e7490; --bs-primary: #0891b2; --bs-primary-rgb: 8, 145, 178; --bs-link-color: #0e7490; }
        body { min-height: 100vh; display: flex; flex-direction: column; background-color: #f8f9fa; }
        .btn-primary { --bs-btn-bg: var(--cw-primary); --bs-btn-border-color: var(--cw-primary); --bs-btn-hover-bg: var(--cw-primary-dark); --bs-btn-hover-border-color: var(--cw-primary-dark); --bs-btn-active-bg: var(--cw-primary-dark); --bs-btn-active-border-color: var(--cw-primary-dark); --bs-btn-disabled-bg: var(--cw-primary); --bs-btn-disabled-border-color: var(--cw-primary); }
        .wrapper { display: flex; flex: 1; overflow-x: hidden; }
        #sidebar { min-width: 260px; max-width: 260px; background: #ffffff; border-right: 1px solid #dee2e6; transition: all 0.3s; overflow-y: auto; max-height: 100vh; position: sticky; top: 0; }
        #sidebar .sidebar-header { padding: 20px; background: #ecfeff; text-align: center; }
        #sidebar ul.components { padding: 20px 10px; }
        #sidebar ul li a { padding: 10px 15px; font-size: 1.05rem; display: flex; align-items: center; gap: 10px; color: #333; border-radius: 6px; text-decoration: none; margin-bottom: 5px; transition: 0.2s; }
        #sidebar ul li a:hover, #sidebar ul li a.active { background: var(--cw-primary); color: #fff; }
        #content { width: 100%; min-width: 0; padding: 20px; display: flex; flex-direction: column; }
        footer { background-color: #343a40; color: white; padding: 15px; text-align: center; margin-top: auto; }
        @media (max-width: 767.98px) {
            .wrapper { flex-direction: column; }
            #sidebar { min-width: 100%; max-width: 100%; max-height: none; position: static; border-right: 0; border-bottom: 1px solid #dee2e6; }
        }
    </style>
</head>

<body>

    <?php
    $uri  = service('uri')->getSegment(1);
    $role = (string) session()->get('role');

    // [segmen URL, label, ikon, role yang boleh melihat menu]
    $semuaRole  = ['admin', 'kasir', 'owner'];
    $adminOwner = ['admin', 'owner'];
    $menu = [
        ['dashboard',  'Dashboard',  'bi-speedometer2', $semuaRole],
        ['pelanggan',  'Pelanggan',  'bi-people',       $adminOwner],
        ['kendaraan',  'Kendaraan',  'bi-car-front',    $adminOwner],
        ['cucian',     'Cucian',     'bi-droplet-half', $adminOwner],
        ['layanan',    'Layanan',    'bi-stars',        $adminOwner],
        ['petugas',    'Petugas',    'bi-person-badge', $adminOwner],
        ['pembayaran', 'Pembayaran', 'bi-wallet2',      $semuaRole],
        ['laporan',    'Laporan',    'bi-book',         $adminOwner],
        ['users',      'Pengaturan', 'bi-gear',         $adminOwner],
    ];
    ?>

    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="d-flex flex-column flex-shrink-0 p-3 bg-white">
            <div class="sidebar-header rounded mb-3">
                <h1 class="bi bi-droplet-fill text-primary m-0"></h1>
                <h4 class="mt-2 mb-0 fw-bold"><i class="bi bi-car-front-fill"></i> Kilap Car Wash</h4>
            </div>

            <ul class="nav nav-pills flex-column mb-auto">
                <?php foreach ($menu as [$segmen, $label, $ikon, $boleh]): ?>
                    <?php if (! in_array($role, $boleh, true)) { continue; } ?>
                    <?php $aktif = ($uri === $segmen) || ($segmen === 'dashboard' && $uri === ''); ?>
                    <li class="nav-item">
                        <a href="<?= base_url($segmen) ?>" class="nav-link <?= $aktif ? 'active' : '' ?>">
                            <i class="bi <?= $ikon ?>"></i> <?= $label ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <!-- Main Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm px-4 mb-4">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">Car Wash Management System</a>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small d-none d-sm-inline">
                            <i class="bi bi-person-circle"></i> <?= esc((string) session()->get('username')) ?>
                            <span class="badge bg-primary"><?= esc($role) ?></span>
                        </span>
                        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                            <i class="bi bi-box-arrow-right"></i> Log-out
                        </a>
                    </div>
                </div>
            </nav>

            <main class="px-md-2 py-2">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?= esc($pageTitle) ?></h1>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i> <?= esc(session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-1"></i> <?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content'); ?>
            </main>
        </div>
    </div>

    <footer>
        <small>Kilap Car Wash - CodeIgniter 4 &copy; <?= date('Y') ?></small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
