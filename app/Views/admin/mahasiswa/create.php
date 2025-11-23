<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= esc($title ?? 'Tambah Mahasiswa') ?> - SIPALITE</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('admin') ?>"><i class="fas fa-graduation-cap"></i> SIPALITE</a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3"><i class="fas fa-user"></i> <?= esc($user['nama'] ?? session()->get('nama_user')) ?></span>
      <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-header">
          <h5 class="mb-0"><i class="fas fa-user-plus"></i> <?= esc($title ?? 'Tambah Mahasiswa') ?></h5>
        </div>
        <div class="card-body">
          <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
          <?php endif; ?>

          <form action="<?= site_url('admin/mahasiswa/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label for="nim" class="form-label">NIM</label>
              <input id="nim" name="nim" class="form-control" value="<?= old('nim') ?>" required>
              <?php if(isset($validation) && $validation->getError('nim')): ?>
                <div class="text-danger small"><?= $validation->getError('nim') ?></div>
              <?php endif; ?>
            </div>

            <div class="mb-3">
              <label for="nama" class="form-label">Nama Mahasiswa</label>
              <input id="nama" name="nama" class="form-control" value="<?= old('nama') ?>" required>
              <?php if(isset($validation) && $validation->getError('nama')): ?>
                <div class="text-danger small"><?= $validation->getError('nama') ?></div>
              <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
              <button class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
              <a href="<?= site_url('admin/mahasiswa') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-light py-3 text-center">
  <small>© <?= date('Y') ?> SIPALITE</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
