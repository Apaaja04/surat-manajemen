<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) die("Koneksi gagal: " . $mysqli->connect_error);

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if (empty($username) || empty($password) || empty($confirm)) {
        $error = "Semua field wajib diisi.";
    } elseif ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak sama.";
    } else {
        // Cek username sudah ada
        $stmt = $mysqli->prepare("SELECT id_admin FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Username sudah digunakan.";
        } else {
            // Simpan user baru
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed);
            if ($stmt->execute()) {
                $success = "Registrasi berhasil Silakan Login";
            } else {
                $error = "Terjadi kesalahan saat registrasi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            background: #f8f9fa;
        }
        .register-container {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .register-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
            width: 100%;
            max-width: 450px;
        }
        .error-msg, .success-msg {
            font-weight: 500;
            margin-bottom: 15px;
        }
        .error-msg {
            color: #dc3545;
        }
        .success-msg {
            color: #28a745;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-box">
        <h3 class="mb-4 text-center">Daftar Admin</h3>

        <?php if ($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
            <div class="success-msg"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-4">
                <label for="confirm" class="form-label">Konfirmasi Password</label>
                <input type="password" name="confirm" class="form-control" required>
            </div>

            <button type="submit" name="register" class="btn btn-success w-100">Daftar</button>

            <div class="text-center mt-3">
                <small>Sudah punya akun? <a href="login.php">Login</a></small>
            </div>
        </form>
    </div>
</div>

</body>
</html>
