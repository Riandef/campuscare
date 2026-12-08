<?php
session_start();
include 'konek.php';
// Halaman ini hanya boleh diakses lewat submit form (POST)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
 header("Location: login.php");
 exit;
}
$username = trim($_POST['username']);
$password = $_POST['password'];
// 1. Cari user berdasarkan username saja
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
// 2. Jika username ditemukan, 3. verifikasi password (input vs hash di database)
if ($data && password_verify($password, $data['password'])) {
 // JIKA BENAR: ganti ID session lalu simpan data login
 session_regenerate_id(true);
 $_SESSION['username'] = $data['username'];
 $_SESSION['nama'] = $data['nama_lengkap'];
 $_SESSION['status'] = "login";
 header("Location: index.php"); // Redirect ke halaman utama
 exit;
}
// Username tidak ditemukan ATAU password salah (pesannya sengaja dibuat sama)
header("Location: formlogin.php?pesan=gagal");
exit;
