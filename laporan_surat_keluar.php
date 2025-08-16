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
$id_jenis_surat = $_GET['jenis_surat'] ?? ''; // filter jenis surat, default kosong (semua)

// Ambil data jenis surat untuk dropdown filter
$jenis_surat_result = $mysqli->query("SELECT * FROM jenis_surat");
$jenisOptions = "";
while ($row = $jenis_surat_result->fetch_assoc()) {
    $selected = ($row['id_jenis_surat'] == $id_jenis_surat) ? "selected" : "";
    $jenisOptions .= "<option value='{$row['id_jenis_surat']}' $selected>{$row['nama_jenis_surat']}</option>";
}

// Buat query dengan filter tambahan untuk jenis surat jika dipilih
$query = "
    SELECT sk.*, js.nama_jenis_surat
    FROM surat_keluar sk
    LEFT JOIN jenis_surat js ON sk.id_jenis_surat = js.id_jenis_surat
    WHERE MONTH(sk.tanggal) = ? AND YEAR(sk.tanggal) = ?
";

if ($id_jenis_surat !== '') {
    $query .= " AND sk.id_jenis_surat = ?";
}

$query .= " ORDER BY js.nama_jenis_surat, sk.tanggal";

$stmt = $mysqli->prepare($query);

if ($id_jenis_surat !== '') {
    $stmt->bind_param("iii", $bulan, $tahun, $id_jenis_surat);
} else {
    $stmt->bind_param("ii", $bulan, $tahun);
}

$stmt->execute();
$result = $stmt->get_result();

$data_by_jenis = [];
while ($row = $result->fetch_assoc()) {
    $jenis = $row['nama_jenis_surat'] ?? 'Tidak Diketahui';
    $data_by_jenis[$jenis][] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Laporan Surat Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light p-4">

<div class="container bg-white shadow p-4 rounded">
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
    <h2 class="mb-4">Laporan Surat Keluar Per Bulan</h2>
    
    <form class="row g-3 mb-4" method="GET">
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
        <div class="col-md-4">
            <label for="jenis_surat" class="form-label">Jenis Surat</label>
            <select name="jenis_surat" id="jenis_surat" class="form-select">
                <option value="">-- Semua Jenis Surat --</option>
                <?= $jenisOptions ?>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Tampilkan</button>
        </div>
    </form>

    <?php if (!empty($data_by_jenis)): ?>
        <?php foreach ($data_by_jenis as $jenis => $items): ?>
            <h5 class="mt-4">Jenis Surat: <?= htmlspecialchars($jenis) ?></h5>
            <button class="btn btn-outline-success mb-2" onclick="printTable('table_<?= md5($jenis) ?>')">
                🖨 Cetak Jenis Ini
            </button>

            <div id="table_<?= md5($jenis) ?>">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Nama</th>
                                <th>Tanggal</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($items as $item): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($item['nomor_surat']) ?></td>
                                    <td><?= htmlspecialchars($item['nama']) ?></td>
                                    <td><?= htmlspecialchars($item['tanggal']) ?></td>
                                    <td><?= htmlspecialchars($item['alamat']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning">Tidak ada data untuk bulan <?= $bulan ?> tahun <?= $tahun ?>.</div>
    <?php endif; ?>
</div>

<script>
function printTable(tableId) {
    var content = document.getElementById(tableId).innerHTML;
    var printWindow = window.open('', '', 'width=800,height=600');
    printWindow.document.write(`
        <html>
        <head>
            <title>Cetak Tabel</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
        </head>
        <body>
            ${content}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}
</script>

</body>
</html>
