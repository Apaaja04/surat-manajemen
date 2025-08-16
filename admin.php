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

$success = "";
$error = "";

// Hapus admin
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    if ($id != $_SESSION['admin']['id_admin']) { // tidak bisa hapus diri sendiri
        $stmt = $mysqli->prepare("DELETE FROM admin WHERE id_admin = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $success = "Admin berhasil dihapus.";
        } else {
            $error = "Gagal menghapus admin.";
        }
    } else {
        $error = "Anda tidak bisa menghapus akun Anda sendiri.";
    }
}

// Ambil semua admin
$result = $mysqli->query("SELECT * FROM admin ORDER BY id_admin ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
        }
        .logo-pemerintah {
            height: 40px;
            margin-right: 15px;
        }
        #sidebar {
            width: 250px;
            background: #0d6efd;
            color: white;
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
            margin-top: 60px;
            margin-left: 250px;
            padding: 20px;
        }
        .alert {
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar Atas -->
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
        <li><a href="dashboard.php" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li><a href="surat_masuk.php" class="nav-link text-white"><i class="bi bi-envelope me-2"></i>Surat Masuk</a></li>
        <li><a href="surat_keluar.php" class="nav-link text-white"><i class="bi bi-envelope-paper me-2"></i>Surat Keluar</a></li>
        <li><a href="admin.php" class="nav-link active"><i class="bi bi-person-plus me-2"></i>Tambah Admin</a></li>
        <li><a href="logout.php" class="nav-link text-white"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
    </ul>
</nav>

<!-- Konten Utama -->
<div id="content">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Admin</h3>
            <a href="tambah_admin.php" class="btn btn-primary">Tambah Admin</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td>
                        <?php if ($_SESSION['admin']['id_admin'] != $row['id_admin']): ?>
                            <a href="admin.php?hapus=<?= $row['id_admin'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus admin ini?')">Hapus</a>
                        <?php else: ?>
                            <span class="text-muted">Login aktif</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
