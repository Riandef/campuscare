<?php
include 'konek.php';

// Halaman ini hanya boleh diakses lewat submit form (POST)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: register.php");
    exit;
}

$nama = trim($_POST['nama']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$konfirmasi_password = $_POST['konfirmasi_password'];

// Semua kolom wajib diisi
if ($nama == "" || $username == "" || $password == "" || $konfirmasi_password == "") {
    echo "<script>alert('Semua kolom wajib diisi!');
    window.location='register.php';</script>";
    exit;
}

// Cek minimal panjang password (6 karakter)
if (strlen($password) < 6) {
    echo "<script>alert('Password minimal harus 6 karakter!');
    window.location='register.php';</script>";
    exit;
}

// Cek apakah password dan konfirmasi password sama
if ($password !== $konfirmasi_password) {
    echo "<script>alert('Password dan Konfirmasi Password tidak sama!');
    window.location='register.php';</script>";
    exit;
}

// 1. Hash password
// PASSWORD_DEFAULT saat ini memakai algoritma bcrypt
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 2. Cek apakah username sudah ada?
$cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan!');
    window.location='register.php';</script>";
} else {
    // 3. Simpan ke database (sebutkan nama kolomnya)
    $stmt = $conn->prepare(
        "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $username, $password_hash, $nama);

    if ($stmt->execute()) {
        echo "<script>alert('Registrasi Berhasil! Silakan Login');
        window.location='formlogin.php';</script>";
    } else {
        echo "<script>alert('Gagal Daftar');
        window.location='register.php';</script>";
    }
}