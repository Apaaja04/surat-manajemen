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

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

$query = "
    SELECT *
    FROM surat_masuk
    WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
    ORDER BY tanggal
";

$stmt = $mysqli->prepare($query);
$stmt->bind_param("ii", $bulan, $tahun);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Laporan Surat Masuk Per Bulan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        /* Sembunyikan elemen selain tabel saat print */
        @media print {
            body * {
                visibility: hidden;
            }
            #print-area, #print-area * {
                visibility: visible;
            }
            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-light p-4">

<div class="container bg-white p-4 rounded shadow">
    <br>
    <div class="no-print mb-3">
        <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>
    <h2 class="mb-4 no-print">Laporan Surat Masuk Per Bulan</h2>

    <form class="row g-3 align-items-end mb-4 no-print" method="GET">
        <div class="col-md-2">
            <label for="bulan" class="form-label">Bulan</label>
            <select name="bulan" id="bulan" class="form-select">
                <?php
                for ($m=1; $m<=12; $m++) {
                    $selected = ($m == (int)$bulan) ? "selected" : "";
                    echo "<option value='$m' $selected>$m</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select">
                <?php
                for ($y = date('Y') - 5; $y <= date('Y') + 1; $y++) {
                    $selected = ($y == (int)$tahun) ? "selected" : "";
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-8 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <button type="button" onclick="window.print()" class="btn btn-success">Cetak Laporan</button>
        </div>
    </form>

    <div id="print-area">
        <?php if (!empty($data)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Nama</th>
                            <th>Perihal</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['nomor_surat']) ?></td>
                            <td><?= htmlspecialchars($item['nama']) ?></td>
                            <td><?= htmlspecialchars($item['perihal']) ?></td>
                            <td><?= htmlspecialchars($item['tanggal']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Tidak ada data untuk bulan <?= $bulan ?> tahun <?= $tahun ?>.</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
