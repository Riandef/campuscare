<?php
session_start();
// Lokasi login.php dilihat dari halaman yang memanggil file ini.
// Halaman di folder utama memakai "login.php".
// Halaman di subfolder (misal buku/) isi dulu $login_url = "../login.php";
$login_url = $login_url ?? "login/login.php";
// Cek apakah user sudah login?
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
 header("Location: " . $login_url . "?pesan=belum_login");
 exit; // Hentikan script agar halaman di bawahnya tidak dieksekusi
} 