<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">SIPALITE - Sistem Perkuliahan</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1>Selamat Datang di SIPALITE</h1>
                <p class="lead">Sistem Informasi Perkuliahan Terpadu</p>
                
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Login Sebagai:</h5>
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <a href="<?= base_url('auth/login/admin') ?>" class="btn btn-primary w-100">Admin</a>
                            </div>
                            <div class="col-md-4">
                                <a href="<?= base_url('auth/login/dosen') ?>" class="btn btn-success w-100">Dosen</a>
                            </div>
                            <div class="col-md-4">
                                <a href="<?= base_url('auth/login/mahasiswa') ?>" class="btn btn-info w-100">Mahasiswa</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h6>Credentials Testing:</h6>
                    <small class="text-muted">
                        Admin: admin / password<br>
                        Mahasiswa: 20251001 / password<br>
                        Dosen: 1001 / password
                    </small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>