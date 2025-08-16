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
    <title>Hasil Pencarian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="p-4 bg-light">
    <h3>Hasil Pencarian Surat <?= $filterSurat == 'masuk' ? 'Masuk' : 'Keluar' ?></h3>
    <p><?= !empty($filterTanggal) ? "Tanggal: " . htmlspecialchars($filterTanggal) : 'Semua Tanggal' ?></p>

    <?php if (!empty($results)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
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

    <a href="dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</body>
</html>
