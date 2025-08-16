<?php
session_start();

// DEBUG SEMENTARA: matikan di produksi
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) die("Koneksi gagal: " . $mysqli->connect_error);
$mysqli->set_charset('utf8mb4');

function isLoggedIn() {
    return isset($_SESSION['admin']);
}

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Inisialisasi data kosong
$data = [
    "id_surat_masuk" => "",
    "nomor_surat" => "",
    "nama" => "",
    "perihal" => "",
    "tanggal" => ""
];

// Jika edit, ambil data dari DB
if (isset($_GET['edit_surat_masuk'])) {
    $id = intval($_GET['edit_surat_masuk']);
    $stmt = $mysqli->prepare("SELECT id_surat_masuk, nomor_surat, nama, perihal, tanggal FROM surat_masuk WHERE id_surat_masuk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result  = $stmt->get_result();
    $fetched = $result->fetch_assoc();
    if ($fetched) {
        $data = $fetched;
    } else {
        $stmt->close();
        die("Data tidak ditemukan.");
    }
    $stmt->close();
}

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_surat_masuk'])) {
    $id           = $_POST['id_surat_masuk'] ?? '';
    $nomor_surat  = trim($_POST['nomor_surat'] ?? '');
    $nama         = trim($_POST['nama'] ?? '');
    $perihal      = trim($_POST['perihal'] ?? '');
    $tanggal      = trim($_POST['tanggal'] ?? '');

    if ($id !== '') {
        // Update
        $stmt = $mysqli->prepare("UPDATE surat_masuk SET nomor_surat=?, nama=?, perihal=?, tanggal=? WHERE id_surat_masuk=?");
        $stmt->bind_param("ssssi", $nomor_surat, $nama, $perihal, $tanggal, $id);
    } else {
        // Insert
        $stmt = $mysqli->prepare("INSERT INTO surat_masuk (nomor_surat, nama, perihal, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nomor_surat, $nama, $perihal, $tanggal);
    }

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: surat_masuk.php?status=success");
        exit();
    } else {
        $error_msg = "Gagal menyimpan data: " . $stmt->error;
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?php echo $data['id_surat_masuk'] ? 'Edit' : 'Tambah'; ?> Surat Masuk</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap (opsional) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0"><?php echo $data['id_surat_masuk'] ? 'Edit' : 'Tambah'; ?> Surat Masuk</h1>
    <a class="btn btn-secondary btn-sm" href="surat_masuk.php">Kembali</a>
  </div>

  <?php if (!empty($error_msg)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?></div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="post" action="">
        <input type="hidden" name="id_surat_masuk" value="<?php echo htmlspecialchars($data['id_surat_masuk'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

        <div class="mb-3">
          <label class="form-label">Nomor Surat</label>
          <input type="text" name="nomor_surat" class="form-control" required
                 value="<?php echo htmlspecialchars($data['nomor_surat'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Pengirim</label>
          <input type="text" name="nama" class="form-control" required
                 value="<?php echo htmlspecialchars($data['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Perihal</label>
          <input type="text" name="perihal" class="form-control" required
                 value="<?php echo htmlspecialchars($data['perihal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required
                 value="<?php echo htmlspecialchars($data['tanggal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="d-flex gap-2">
          <button type="submit" name="simpan_surat_masuk" class="btn btn-primary">Simpan</button>
          <a href="surat_masuk.php" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
