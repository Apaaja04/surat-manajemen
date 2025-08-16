<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) die("Koneksi gagal: " . $mysqli->connect_error);

function isLoggedIn() {
    return isset($_SESSION['admin']);
}

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$filterTanggal = $_GET['tanggal'] ?? '';
$filterSurat = $_GET['jenis_surat_masuk_keluar'] ?? '';

$results = [];

if ($filterSurat === 'masuk' || $filterSurat === 'keluar') {
    $table = $filterSurat == 'masuk' ? 'surat_masuk' : 'surat_keluar';
    $query = "SELECT * FROM $table WHERE 1=1";
    if (!empty($filterTanggal)) {
        $tanggalEscaped = $mysqli->real_escape_string($filterTanggal);
        $query .= " AND tanggal = '$tanggalEscaped'";
    }
    $query .= " ORDER BY tanggal DESC";

    $result = $mysqli->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    } else {
        echo "Error query: " . $mysqli->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Dashboard Admin - Kelurahan Namasina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
    body {
        margin: 0;
        padding: 0;
    }
    .topbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 60px;
    background-color: #ffffff;
    border-bottom: 1px solid #dee2e6;
    z-index: 1030;
    display: flex;
    align-items: center;
    padding: 0 20px;
}
    .logo-pemerintah {
        height: 40px;
        margin-right: 15px;
    }
    #sidebar {
        width: 250px;
        background: #0d6efd; /* PRIMARY BOOTSTRAP */
        color: black;
        position: fixed;
        top: 60px;
        bottom: 0;
        padding-top: 20px;
    }

    #sidebar .nav-link {
        color: white;
    }

    #sidebar .nav-link.active,
    #sidebar .nav-link:hover {
        background-color: #0b5ed7;
        color: white;
    }
    #content {
    margin-top: 60px; /* offset karena topbar */
    margin-left: 250px; /* offset karena sidebar */
    padding: 20px;
    background-color: #f8f9fa;
    min-height: 100vh;
    }
    form.row.g-3 {
        max-width: 600px;
    }
    .btn-laporan-group {
        max-width: 600px;
        margin-top: 15px;
    }
</style>
</head>
<body>

<!-- Navbar atas dengan logo pemerintah -->
<nav class="topbar d-flex align-items-center px-3 shadow-sm">
    <img src="logo desa.jpg" alt="Kelurahan Namasina" class="logo-pemerintah">
    <span class="fs-5 fw-bold text-dark">Kelurahan Namasina</span>
</nav>

<!-- Sidebar -->
<nav id="sidebar" class="d-flex flex-column p-3">
        <a href="dashboard.php" class="d-flex align-items-center mb-3 text-white text-decoration-none">
            <span class="fs-4">Dashboard</span>
        </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li><a href="surat_masuk.php" class="nav-link text-white"><i class="bi bi-envelope me-2"></i>Surat Masuk</a></li>
        <li><a href="surat_keluar.php" class="nav-link text-white"><i class="bi bi-envelope-paper me-2"></i>Surat Keluar</a></li>
        <li><a href="admin.php" class="nav-link text-white"><i class="bi bi-person-plus me-2"></i>Tambah Admin</a></li>
        <li><a href="logout.php" class="nav-link text-white"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
    </ul>
</nav>

<!-- Konten utama -->
<main id="content">
    <h2>Dashboard Admin</h2>

    <form method="GET" action="hasil_pencarian.php" class="row g-3 align-items-center">
        <div class="col-auto">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= htmlspecialchars($filterTanggal) ?>">
        </div>

        <div class="col-auto">
            <label for="jenis_surat_masuk_keluar" class="form-label">Jenis Surat</label>
            <select name="jenis_surat_masuk_keluar" id="jenis_surat_masuk_keluar" class="form-select" required>
                <option value="">-- Pilih Surat Masuk/Keluar --</option>
                <option value="masuk" <?= $filterSurat=='masuk' ? 'selected' : '' ?>>Surat Masuk</option>
                <option value="keluar" <?= $filterSurat=='keluar' ? 'selected' : '' ?>>Surat Keluar</option>
            </select>
        </div>

        <div class="col-auto align-self-end">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="btn-laporan-group">
        <a href="laporan_surat_masuk.php" class="btn btn-success me-2">Laporan Surat Masuk</a>
        <a href="laporan_surat_keluar.php" class="btn btn-info">Laporan Surat Keluar</a>
    </div>

    <!-- Tabel hasil pencarian dan lainnya disini -->
    ...
</main>

    <?php if ($filterSurat): ?>
        <h5>Hasil Pencarian: <?= $filterSurat == 'masuk' ? 'Surat Masuk' : 'Surat Keluar' ?> <?= !empty($filterTanggal) ? "Tanggal: " . htmlspecialchars($filterTanggal) : '' ?></h5>

        <?php if (!empty($results)): ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Urut</th>
                        <th>Nomor Surat</th>
                        <th>Nama</th>
                        <?php if($filterSurat == 'masuk'): ?>
                            <th>Perihal</th>
                            <th>Tanggal</th>
                        <?php else: ?>
                            <th>ID Jenis Surat</th>
                            <th>Tanggal</th>
                            <th>Alamat</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($results as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['no_urut']) ?></td>
                            <td><?= htmlspecialchars($row['nomor_surat']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <?php if($filterSurat == 'masuk'): ?>
                                <td><?= htmlspecialchars($row['perihal']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <?php else: ?>
                                <td><?= htmlspecialchars($row['id_jenis_surat']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning">Data surat tidak ditemukan untuk filter tersebut.</div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
