<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?> - SIPALITE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap"></i> SIPALITE
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> <?= $user['nama'] ?> (<?= $user['role'] ?>)
                </span>
                <a href="<?= base_url('dosen/jadwal') ?>" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <i class="fas fa-users"></i> <?= $title ?>
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Nilai Angka</th>
                                <th>Nilai Huruf</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>20251001</td>
                                <td>Budi Santoso</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" value="85" min="0" max="100">
                                </td>
                                <td>
                                    <span class="badge bg-success">A</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-save"></i> Simpan Nilai
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>20251002</td>
                                <td>Ani Lestari</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" value="78" min="0" max="100">
                                </td>
                                <td>
                                    <span class="badge bg-info">B+</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-save"></i> Simpan Nilai
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>