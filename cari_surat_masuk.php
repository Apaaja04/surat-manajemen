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

// Ambil data pencarian
$results = [];
if (isset($_GET['cari_tanggal']) && $_GET['cari_tanggal'] != "") {
    $tanggal = $_GET['cari_tanggal'];
    $stmt = $mysqli->prepare("SELECT * FROM surat_masuk WHERE tanggal = ? ORDER BY tanggal DESC");
    $stmt->bind_param("s", $tanggal);
    $stmt->execute();
    $results = $stmt->get_result();
} else {
    $results = $mysqli->query("SELECT * FROM surat_masuk ORDER BY tanggal DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Cari Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">

<div class="container mt-4">
    <h2>Cari Surat Masuk</h2>
    <?= $pesan ?>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-auto">
            <input type="date" name="cari_tanggal" class="form-control" value="<?= isset($_GET['cari_tanggal']) ? htmlspecialchars($_GET['cari_tanggal']) : '' ?>" required>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Cari</button>
            <a href="cari_surat_masuk.php" class="btn btn-secondary ms-2">Reset</a>
            <a href="surat_masuk.php" class="btn btn-primary ms-2">Kembali</a>
        </div>
    </form>

    <div class="table-responsive">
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
                if ($results && $results->num_rows > 0) {
                    $no = 1;
                    while ($row = $results->fetch_assoc()) {
                        $id = $row['id_surat_masuk'];
                        echo "<tr>
                            <td>{$no}</td>
                            <td>" . htmlspecialchars($row['nomor_surat']) . "</td>
                            <td>" . htmlspecialchars($row['nama']) . "</td>
                            <td>" . htmlspecialchars($row['perihal']) . "</td>
                            <td>" . htmlspecialchars($row['tanggal']) . "</td>
                            <td>
                                <a href='edit_surat_masuk.php?edit_surat_masuk={$id}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='cari_surat_masuk.php?hapus_surat_masuk={$id}&cari_tanggal=" . urlencode($_GET['cari_tanggal'] ?? '') . "' onclick='return confirm(\"Hapus data ini?\")' class='btn btn-sm btn-danger'>Hapus</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>Tidak ada data ditemukan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
