<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Sistem Perkuliahan</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3"><?= session()->get('nama_user') ?> (Mahasiswa)</span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group">
                    <a href="<?= base_url('dashboard') ?>" class="list-group-item list-group-item-action active">Dashboard</a>
                    <a href="<?= base_url('mahasiswa/rencana-studi') ?>" class="list-group-item list-group-item-action">Rencana Studi</a>
                    <a href="<?= base_url('mahasiswa/hasil-studi') ?>" class="list-group-item list-group-item-action">Hasil Studi</a>
                </div>
            </div>
            <div class="col-md-9">
                <h3>Dashboard Mahasiswa</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">IPK</h5>
                                <h2 class="text-primary"><?= number_format($ipk, 2) ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>