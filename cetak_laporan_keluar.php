<?php
$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) die("Koneksi gagal: " . $mysqli->connect_error);

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

$query = "
    SELECT sk.*, js.nama_jenis_surat
    FROM surat_keluar sk
    LEFT JOIN jenis_surat js ON sk.id_jenis_surat = js.id_jenis_surat
    WHERE MONTH(sk.tanggal) = ? AND YEAR(sk.tanggal) = ?
    ORDER BY js.nama_jenis_surat, sk.tanggal
";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("ii", $bulan, $tahun);
$stmt->execute();
$result = $stmt->get_result();

$data_by_jenis = [];
while ($row = $result->fetch_assoc()) {
    $data_by_jenis[$row['nama_jenis_surat']][] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <style>
        body { font-family: Arial; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        h2, h3 { text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <h2>Laporan Surat Keluar - Bulan <?= $bulan ?> Tahun <?= $tahun ?></h2>
    <?php if (!empty($data_by_jenis)) {
        foreach ($data_by_jenis as $jenis => $items) {
            echo "<h3>Jenis Surat: $jenis</h3>";
            echo "<table>
                <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Alamat</th>
                </tr>";
            $no = 1;
            foreach ($items as $item) {
                echo "<tr>
                    <td>$no</td>
                    <td>" . htmlspecialchars($item['nomor_surat']) . "</td>
                    <td>" . htmlspecialchars($item['nama']) . "</td>
                    <td>" . htmlspecialchars($item['tanggal']) . "</td>
                    <td>" . htmlspecialchars($item['alamat']) . "</td>
                </tr>";
                $no++;
            }
            echo "</table>";
        }
    } else {
        echo "<p>Tidak ada data untuk bulan $bulan tahun $tahun.</p>";
    } ?>
</body>
</html>
