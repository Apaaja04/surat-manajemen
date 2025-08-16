<?php
session_start();

$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// default data
$data = [
    "id_surat_keluar" => "",
    "nomor_surat" => "",
    "nama" => "",
    "id_jenis_surat" => "",
    "tanggal" => "",
    "alamat" => ""
];

// ambil jenis surat
$jenis = $mysqli->query("SELECT * FROM jenis_surat");
if ($jenis === false) {
    die("Error query jenis_surat: " . $mysqli->error);
}

// proses simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_surat_keluar'])) {
    $id = intval($_POST['id_surat_keluar'] ?? 0);
    $nomor_surat = trim($_POST['nomor_surat'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $id_jenis = intval($_POST['id_jenis_surat'] ?? 0);
    $tanggal = trim($_POST['tanggal'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    // validasi sederhana
    if ($nomor_surat === '' || $nama === '' || $id_jenis <= 0 || $tanggal === '') {
        $error = "Isi semua field yang wajib.";
    } else {
        if ($id > 0) {
            $stmt = $mysqli->prepare("UPDATE surat_keluar SET nomor_surat = ?, nama = ?, id_jenis_surat = ?, tanggal = ?, alamat = ? WHERE id_surat_keluar = ?");
            if (!$stmt) { die("Prepare failed: " . $mysqli->error); }
            $stmt->bind_param("ssissi", $nomor_surat, $nama, $id_jenis, $tanggal, $alamat, $id);
        } else {
            $stmt = $mysqli->prepare("INSERT INTO surat_keluar (nomor_surat, nama, id_jenis_surat, tanggal, alamat) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) { die("Prepare failed: " . $mysqli->error); }
            $stmt->bind_param("ssiss", $nomor_surat, $nama, $id_jenis, $tanggal, $alamat);
        }

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: surat_keluar.php");
            exit();
        } else {
            $error = "Gagal menyimpan data: " . $stmt->error;
            $stmt->close();
        }
    }
}

// ambil data bila edit
if (isset($_GET['edit_surat_keluar'])) {
    $id = intval($_GET['edit_surat_keluar']);
    $stmt = $mysqli->prepare("SELECT id_surat_keluar, nomor_surat, nama, id_jenis_surat, tanggal, alamat FROM surat_keluar WHERE id_surat_keluar = ?");
    if (!$stmt) die("Prepare failed: " . $mysqli->error);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $data = $res->fetch_assoc();
    } else {
        die("Data tidak ditemukan untuk ID = $id");
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?= $data['id_surat_keluar'] ? 'Edit' : 'Tambah' ?> Surat Keluar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body style="background:#f5f5f5;">
<div class="container mt-4">
  <h2><?= $data['id_surat_keluar'] ? 'Edit' : 'Tambah' ?> Surat Keluar</h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="POST" action="">
        <input type="hidden" name="id_surat_keluar" value="<?= htmlspecialchars($data['id_surat_keluar']) ?>">

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Nomor Surat</label>
          <div class="col-sm-10">
            <input type="text" name="nomor_surat" class="form-control" required value="<?= htmlspecialchars($data['nomor_surat']) ?>">
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Nama</label>
          <div class="col-sm-10">
            <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($data['nama']) ?>">
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Jenis Surat</label>
          <div class="col-sm-10">
            <select name="id_jenis_surat" class="form-select" required>
              <option value="" disabled <?= empty($data['id_jenis_surat']) ? 'selected' : '' ?>>Pilih jenis surat</option>
              <?php 
              $jenis->data_seek(0);
              while ($row = $jenis->fetch_assoc()):
                $selected = ($row['id_jenis_surat'] == $data['id_jenis_surat']) ? 'selected' : '';
              ?>
                <option value="<?= $row['id_jenis_surat'] ?>" <?= $selected ?>><?= htmlspecialchars($row['nama_jenis_surat']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Tanggal</label>
          <div class="col-sm-10">
            <input type="date" name="tanggal" class="form-control" required value="<?= htmlspecialchars($data['tanggal']) ?>">
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Alamat</label>
          <div class="col-sm-10">
            <input type="text" name="alamat" class="form-control" required value="<?= htmlspecialchars($data['alamat']) ?>">
          </div>
        </div>

        <div class="mb-3 row">
          <div class="offset-sm-2 col-sm-10">
            <button type="submit" name="simpan_surat_keluar" class="btn btn-primary">Simpan</button>
            <a href="surat_keluar.php" class="btn btn-secondary ms-2">Batal</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
