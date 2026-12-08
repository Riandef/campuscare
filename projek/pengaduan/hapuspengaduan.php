<?php
require_once '../konek.php';

if (isset($_GET['id'])) {
    $idpengaduan = (int) trim($_GET['id']); // Ubah ke integer agar pasti berupa angka

    // Prepared statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("DELETE FROM daftarlaporanpengaduan WHERE idpengaduan = ?");
    $stmt->bind_param("i", $idpengaduan); // Gunakan "i" untuk angka dan tambahkan tanda $ pada $NIM

    if ($stmt->execute()) {
        echo "<script>
        alert('Data pengaduan berhasil dihapus!');
        window.location.href = 'daftarlaporan.php'; // Arahkan kembali ke halaman tabel
        </script>";
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }
    $stmt->close();
} else {
    header("Location: daftarlaporan.php");
    exit;
}

$conn->close();
?>