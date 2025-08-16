<?php
$mysqli = new mysqli("localhost", "root", "", "manajemen_surat");
$username = 'admin2';
$password = '1234567';
$hash = password_hash($password, PASSWORD_DEFAULT);
$mysqli->query("INSERT INTO admin (username, password) VALUES ('$username', '$hash')");
echo "Admin berhasil dibuat.";
?>
