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

// Hapus surat keluar
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $mysqli->prepare("DELETE FROM surat_keluar WHERE id_surat_keluar = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "<div class='alert alert-success'>Data berhasil dihapus.</div>";
}

// Ambil data jenis surat
$jenis_surat_result = $mysqli->query("SELECT * FROM jenis_surat");
$jenis_surat_options = "";
while ($row = $jenis_surat_result->fetch_assoc()) {
    $jenis_surat_options .= "<option value='{$row['id_jenis_surat']}'>{$row['nama_jenis_surat']}</option>";
}

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_surat'])) {
    $id_surat_keluar = $_POST['id_surat_keluar '];
    $nomor_surat = $_POST['nomor_surat'];
    $nama = $_POST['nama'];
    $id_jenis_surat = $_POST['id_jenis_surat'];
    $tanggal = $_POST['tanggal'];
    $alamat = $_POST['alamat'];

    $stmt = $mysqli->prepare("INSERT INTO surat_keluar (id_surat_keluar , nomor_surat, nama, id_jenis_surat, tanggal, alamat) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $no_urut, $nomor_surat, $nama, $id_jenis_surat, $tanggal, $alamat);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Surat keluar berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menyimpan data.</div>";
    }
}

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');
$filter_jenis = $_GET['jenis_surat'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- ... yang lainnya tetap -->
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
<body>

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
        <li><a href="surat_keluar.php" class="nav-link active"><i class="bi bi-envelope-paper me-2"></i>Surat Keluar</a></li>
        <li><a href="admin.php" class="nav-link text-white"><i class="bi bi-person-plus me-2"></i>Tambah Admin</a></li>
        <li><a href="logout.php" class="nav-link text-white"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
    </ul>
</nav>

<!-- Content -->
<div id="content">
    
    
    <h2 class="mb-4">Data Surat Keluar</h2>
    <form class="row g-3 mb-4" action="cari_surat_keluar.php" method="GET">
    <div class="col-md-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label">Jenis Surat</label>
        <select name="jenis_surat" class="form-select">
            <option value="">Semua</option>
            <?= $jenis_surat_options ?>
        </select>
    </div>
    <div class="col-md-3 align-self-end">
        <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Cari</button>
    </div>
    </form>


    <div class="card mb-4">
    <div class="card-header bg-primary text-white">Tambah Surat Keluar</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Nomor Surat</label>
                <input type="text" name="nomor_surat" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Jenis Surat</label>
                <select name="id_jenis_surat" class="form-select" required>
                    <?= $jenis_surat_options ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <button type="submit" name="tambah_surat" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>


    

    <?php
    // Tampilkan data
    $sql = "SELECT sk.*, js.nama_jenis_surat FROM surat_keluar sk 
            LEFT JOIN jenis_surat js ON sk.id_jenis_surat = js.id_jenis_surat
            WHERE MONTH(sk.tanggal) = ? AND YEAR(sk.tanggal) = ?";
    $params = [$bulan, $tahun];
    if ($filter_jenis !== '') {
        $sql .= " AND sk.id_jenis_surat = ?";
        $params[] = $filter_jenis;
    }
    $sql .= " ORDER BY js.nama_jenis_surat, sk.tanggal";

    $stmt = $mysqli->prepare($sql);
    if ($filter_jenis !== '') {
        $stmt->bind_param("iii", ...$params);
    } else {
        $stmt->bind_param("ii", ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<div class='table-responsive'><table class='table table-bordered table-striped'>
            <thead class='table-dark'>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Nama</th>
                <th>Jenis Surat</th>
                <th>Tanggal</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
            </thead><tbody>";
        $no = 1;
        while ($row = $result->fetch_assoc()) {
            $id = $row['id_surat_keluar'];
            echo "<tr>
                <td>{$no}</td>
                <td>{$row['nomor_surat']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['nama_jenis_surat']}</td>
                <td>{$row['tanggal']}</td>
                <td>{$row['alamat']}</td>
                <td>
                    <a href='edit_surat_keluar.php?id=$id' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='surat_keluar.php?hapus=$id' onclick='return confirm(\"Hapus data ini?\")' class='btn btn-sm btn-danger'>Hapus</a>
                </td>
            </tr>";
            $no++;
        }
        echo "</tbody></table></div>";
    } else {
        echo "<p class='text-center'>Tidak ada data surat keluar.</p>";
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Optional: icons from Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>
