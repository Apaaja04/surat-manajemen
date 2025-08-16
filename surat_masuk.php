<?php
session_start();

$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

function isLoggedIn() {
    return isset($_SESSION['admin']);
}

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$pesan = "";

// Hapus surat masuk
if (isset($_GET['hapus_surat_masuk'])) {
    $id = intval($_GET['hapus_surat_masuk']);
    $stmt = $mysqli->prepare("DELETE FROM surat_masuk WHERE id_surat_masuk = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $pesan = "<div class='alert alert-success mt-3'>Surat masuk berhasil dihapus.</div>";
    } else {
        $pesan = "<div class='alert alert-danger mt-3'>Gagal menghapus data.</div>";
    }
    $stmt->close();
}

// Tambah surat masuk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_surat_masuk'])) {
    $nomor_surat = $_POST['nomor_surat'];
    $nama = $_POST['nama'];
    $perihal = $_POST['perihal'];
    $tanggal = $_POST['tanggal'];

    $stmt = $mysqli->prepare("INSERT INTO surat_masuk (nomor_surat, nama, perihal, tanggal) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nomor_surat, $nama, $perihal, $tanggal);
    if ($stmt->execute()) {
        $pesan = "<div class='alert alert-success mt-3'>Surat masuk berhasil ditambahkan!</div>";
    } else {
        $pesan = "<div class='alert alert-danger mt-3'>Gagal menyimpan data.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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

<!-- Topbar -->
<nav class="topbar d-flex align-items-center px-3 shadow-sm">
    <img src="logo desa.jpg" alt="Kelurahan Namasina" class="logo-pemerintah">
    <span class="fs-5 fw-bold text-dark">Kelurahan Namasina</span>
</nav>

<div id="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar" class="d-flex flex-column p-3">
        <a href="dashboard.php" class="d-flex align-items-center mb-3 text-white text-decoration-none">
            <span class="fs-4">Dashboard</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="dashboard.php" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a href="surat_masuk.php" class="nav-link active"><i class="bi bi-envelope me-2"></i>Surat Masuk</a></li>
            <li><a href="surat_keluar.php" class="nav-link text-white"><i class="bi bi-envelope-paper me-2"></i>Surat Keluar</a></li>
            <li><a href="admin.php" class="nav-link text-white"><i class="bi bi-person-plus me-2"></i>Tambah Admin</a></li>
            <li><a href="logout.php" class="nav-link text-white"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
    </nav>

    <!-- Konten -->
    <div id="content">
        <h2>Data Surat Masuk</h2>
        <?= $pesan ?>

        <!-- Form Pencarian -->
        <form method="GET" action="cari_surat_masuk.php" class="row g-3 mb-4">
    <div class="col-auto">
        <input type="date" name="cari_tanggal" class="form-control" required>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Cari</button>
    </div>
</form>

        <!-- Form Tambah -->
        <div class="card">
            <div class="card-header bg-primary text-white">Tambah Surat Masuk</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Pengirim</label>
                        <input type="text" name="nama" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Perihal</label>
                        <input type="text" name="perihal" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required />
                    </div>
                    <button type="submit" name="tambah_surat_masuk" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Nama Pengirim</th>
                        <th>Perihal</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (isset($_GET['cari_tanggal']) && $_GET['cari_tanggal'] != "") {
                    $tanggal = $_GET['cari_tanggal'];
                    $stmt = $mysqli->prepare("SELECT * FROM surat_masuk WHERE tanggal = ? ORDER BY tanggal DESC");
                    $stmt->bind_param("s", $tanggal);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $result = $mysqli->query("SELECT * FROM surat_masuk ORDER BY tanggal DESC");
                }

                while ($row = $result->fetch_assoc()) {
                    $id = $row['id_surat_masuk'];
                    echo "<tr>
                        <td>{$no}</td>
                        <td>" . htmlspecialchars($row['nomor_surat']) . "</td>
                        <td>" . htmlspecialchars($row['nama']) . "</td>
                        <td>" . htmlspecialchars($row['perihal']) . "</td>
                        <td>" . htmlspecialchars($row['tanggal']) . "</td>
                        <td>
                        <a href='edit_surat_masuk.php?edit_surat_masuk={$id}' class='btn btn-sm btn-warning'>Edit</a>
                        <a href='surat_masuk.php?hapus_surat_masuk={$id}' onclick='return confirm(\"Hapus data ini?\")' class='btn btn-sm btn-danger'>Hapus</a>
                        </td>
                    </tr>";
                    $no++;
                }

                if ($result->num_rows == 0) {
                    echo "<tr><td colspan='6' class='text-center'>Tidak ada data ditemukan.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
