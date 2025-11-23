<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= esc($title ?? 'Manajemen Mahasiswa') ?> - SIPALITE</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    .sidebar { min-height: 80vh; }
  </style>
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

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <aside class="col-md-3 col-lg-2 bg-light sidebar p-3">
      <h6 class="text-muted">Menu Admin</h6>
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link active" href="<?= site_url('admin/mahasiswa') ?>"><i class="fas fa-users"></i> Manajemen Mahasiswa</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/dosen') ?>"><i class="fas fa-chalkboard-teacher"></i> Manajemen Dosen</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/matakuliah') ?>"><i class="fas fa-book"></i> Mata Kuliah</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/ruangan') ?>"><i class="fas fa-building"></i> Ruangan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/jadwal') ?>"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
      </ul>
    </aside>

    <!-- Main content -->
    <main class="col-md-9 col-lg-10 p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4"><i class="fas fa-users"></i> <?= esc($title ?? 'Manajemen Mahasiswa') ?></h2>
        <div class="d-flex gap-2">
          <a href="<?= site_url('admin/mahasiswa/create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
          <form class="d-flex" method="get" action="<?= site_url('admin/mahasiswa') ?>">
            <input name="q" class="form-control form-control-sm" placeholder="Cari NIM / Nama" value="<?= esc(getenv('q') ?: (isset($_GET['q'])?esc($_GET['q']):'')) ?>">
            <button class="btn btn-sm btn-outline-secondary ms-2"><i class="fas fa-search"></i></button>
          </form>
        </div>
      </div>

      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="table-dark">
                <tr>
                  <th>NIM</th>
                  <th>Nama Mahasiswa</th>
                  <th style="width:140px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($mahasiswa)): ?>
                  <tr><td colspan="3" class="text-center py-4">Tidak ada data mahasiswa</td></tr>
                <?php else: ?>
                  <?php foreach ($mahasiswa as $mhs): ?>
                  <tr>
                    <td><?= esc($mhs['nim']) ?></td>
                    <td><?= esc($mhs['nama']) ?></td>
                    <td>
                      <a href="<?= site_url('admin/mahasiswa/edit/'.$mhs['nim']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                      <button class="btn btn-sm btn-danger btn-delete" data-nim="<?= esc($mhs['nim']) ?>" data-nama="<?= esc($mhs['nama']) ?>">
                        <i class="fas fa-trash"></i> Hapus
                      </button>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer text-muted">
          <!-- Placeholder for pagination -->
          <?= isset($pager) ? $pager->links() : '' ?>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="deleteForm" method="post" action="">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Konfirmasi Hapus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p id="deleteMessage"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function(){
      const nim = this.dataset.nim;
      const nama = this.dataset.nama;
      const form = document.getElementById('deleteForm');
      form.action = '<?= site_url('admin/mahasiswa/delete') ?>/' + nim;
      document.getElementById('deleteMessage').textContent = 'Hapus mahasiswa ' + nama + ' (NIM: ' + nim + ')?';
      var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
      modal.show();
    });
  });
</script>
</body>
</html>
