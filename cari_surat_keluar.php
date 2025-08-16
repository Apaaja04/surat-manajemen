<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) die("Koneksi gagal: " . $mysqli->connect_error);
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$tanggal = $_GET['tanggal'] ?? '';
$jenis_surat = $_GET['jenis_surat'] ?? '';

$query = "SELECT sk.*, js.nama_jenis_surat 
          FROM surat_keluar sk
          LEFT JOIN jenis_surat js ON sk.id_jenis_surat = js.id_jenis_surat 
          WHERE 1";
$params = [];
$types = "";

if (!empty($tanggal)) {
    $query .= " AND sk.tanggal = ?";
    $params[] = $tanggal;
    $types .= "s";
}
if (!empty($jenis_surat)) {
    $query .= " AND sk.id_jenis_surat = ?";
    $params[] = $jenis_surat;
    $types .= "i";
}
$query .= " ORDER BY sk.tanggal DESC";

$stmt = $mysqli->prepare($query);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Hasil Pencarian Surat Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="p-4">
    <h3>Hasil Pencarian Surat Keluar</h3>
    <a href="surat_keluar.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

    <?php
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
                    <a href='surat_keluar.php?hapus=$id' onclick='return confirm(\"Yakin hapus data?\")' class='btn btn-sm btn-danger'>Hapus</a>
                </td>
            </tr>";
            $no++;
        }
        echo "</tbody></table></div>";
    } else {
        echo "<div class='alert alert-info'>Tidak ditemukan data sesuai pencarian.</div>";
    }
    ?>
</body>
</html>
