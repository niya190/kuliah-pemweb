<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - SIPALITE</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('admin') ?>">
      <i class="fas fa-graduation-cap"></i> SIPALITE
    </a>
    <div class="d-flex align-items-center">
      <span class="me-3 text-white">👋 <?= esc(session()->get('nama_user')) ?> (<?= esc(session()->get('role')) ?>)</span>
      <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <h1 class="h3 mb-3">Dashboard Admin</h1>

  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="card-title">Mahasiswa</h6>
          <p class="display-6 mb-2"><?= isset($count_mahasiswa) ? esc($count_mahasiswa) : '-' ?></p>
          <a href="<?= site_url('admin/mahasiswa') ?>" class="btn btn-sm btn-primary">Kelola</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="card-title">Dosen</h6>
          <p class="display-6 mb-2"><?= isset($count_dosen) ? esc($count_dosen) : '-' ?></p>
          <a href="<?= site_url('admin/dosen') ?>" class="btn btn-sm btn-primary">Kelola</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="card-title">Mata Kuliah</h6>
          <p class="display-6 mb-2"><?= isset($count_matkul) ? esc($count_matkul) : '-' ?></p>
          <a href="<?= site_url('admin/matakuliah') ?>" class="btn btn-sm btn-primary">Kelola</a>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="card-title">Jadwal</h6>
          <p class="display-6 mb-2"><?= isset($count_jadwal) ? esc($count_jadwal) : '-' ?></p>
          <a href="<?= site_url('admin/jadwal') ?>" class="btn btn-sm btn-primary">Kelola</a>
        </div>
      </div>
    </div>
  </div>

  <p class="text-muted">Gunakan menu di samping untuk mengelola data. Untuk aksi CRUD lengkap klik tombol "Kelola".</p>
</div>

<footer class="bg-light py-3 text-center">
  <div class="container">
    <small>© <?= date('Y') ?> SIPALITE</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
