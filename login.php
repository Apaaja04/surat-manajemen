<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
if ($mysqli->connect_error) die("Koneksi gagal: " . $mysqli->connect_error);

function isLoggedIn() {
    return isset($_SESSION['admin']);
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi";
    } else {
        $stmt = $mysqli->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['admin'] = $row;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Password salah";
            }
        } else {
            $error = "Username tidak ditemukan";
        }
    }
}

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .main-container {
            display: flex;
            height: 100vh;
        }

        .left-panel {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('gedung.jpg') no-repeat center center;
            background-size: cover;
        }

        .right-panel {
            flex: 1;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .right-panel h1 {
            font-size: 32px;
            margin-bottom: 30px;
            color: #343a40;
        }

        .right-panel img {
            max-width: 80%;
            height: auto;
            margin: 10px 0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .login-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .error-msg {
            color: #dc3545;
            margin-bottom: 15px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .right-panel {
                display: none;
            }

            .left-panel {
                flex: none;
                height: 100vh;
            }
        }
    </style>
</head>
<body>

<div class="main-container">
    <!-- Panel Kiri - Form Login -->
    <div class="left-panel">
        <div class="login-box">
            <h3 class="mb-4 text-center">Login Admin</h3>

            <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>

                <div class="text-center mt-3">
                    <small>Belum punya akun? <a href="register.php">Daftar di sini</a></small>
                </div>
            </form>
        </div>
    </div>

    <!-- Panel Kanan - Tulisan + 2 Gambar -->
    <div class="right-panel">
        <img src="gedung.jpg" alt="Gambar 1">
        <img src="pg.jpg" alt="Gambar 2">
    </div>
</div>

</body>
</html>
