<?php
include '../konek.php';

// Fungsi bantu: tampilkan pesan error via alert lalu kembali ke form
function kembali_error($pesan)
{
    echo "<script>
        alert('" . addslashes($pesan) . "');
        window.history.back();
    </script>";
    exit;
}

// 1. Memeriksa Apakah Data Dikirim Melalui Metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap dan membersihkan input dari Form HTML
    $nama = trim($_POST['nama'] ?? '');
    $fasilitas = trim($_POST['fasilitas'] ?? '');

    if ($fasilitas === 'Fasilitas Lainnya') {
        $fasilitas = trim($_POST['fasilitas_lainnya'] ?? '');
    }

    $lokasi = trim($_POST['lokasi'] ?? '');
    $kerusakan = trim($_POST['kerusakan'] ?? '');
    $status = trim($_POST['keterangan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    // 2. Validasi isian teks utama
    if (empty($nama) || empty($fasilitas)) {
        kembali_error("Nama dan fasilitas tidak boleh kosong!");
    }

    // 3. Validasi dan proses upload file foto (Opsional)
    $nama_foto = ""; // Default kosong jika tidak ada foto yang diunggah
    $folder = "../foto/";

    if (isset($_FILES['fotokerusakan']) && $_FILES['fotokerusakan']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Cek jika terjadi error saat proses upload
        if ($_FILES['fotokerusakan']['error'] !== UPLOAD_ERR_OK) {
            kembali_error("Terjadi kesalahan saat mengunggah foto.");
        }

        $ekstensi_boleh = ["jpg", "jpeg", "png"];
        $nama_asli = $_FILES['fotokerusakan']['name'];
        $ukuran    = $_FILES['fotokerusakan']['size'];
        $tmp       = $_FILES['fotokerusakan']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

        // Validasi ekstensi file
        if (!in_array($ekstensi, $ekstensi_boleh)) {
            kembali_error("Format foto harus JPG, JPEG, atau PNG.");
        }

        // Validasi ukuran maksimal 2 MB
        if ($ukuran > 2 * 1024 * 1024) {
            kembali_error("Ukuran foto maksimal 2 MB.");
        }

        // Pastikan benar-benar file gambar (bukan file lain yang diganti ekstensinya)
        if (getimagesize($tmp) === false) {
            kembali_error("File yang diunggah bukan gambar yang valid.");
        }

        // 4. Pindahkan file ke folder ../foto/ dengan nama unik
        $nama_foto = "pengaduan_" . time() . "_" . rand(100, 999) . "." . $ekstensi;

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if (!move_uploaded_file($tmp, $folder . $nama_foto)) {
            kembali_error("Gagal menyimpan file foto ke folder foto.");
        }
    }

    // 5. Query INSERT dengan Prepared Statement
    $sql = "INSERT INTO daftarlaporanpengaduan (nama, fasilitas, lokasi, kerusakan, deskripsi, fotokerusakan)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Tipe parameter: s = string
        $stmt->bind_param("ssssss", $nama, $fasilitas, $lokasi, $kerusakan, $deskripsi, $nama_foto);

        if ($stmt->execute()) {
            echo "<script>
                alert('Data pengaduan berhasil disimpan!');
                window.location.href = 'daftarlaporan.php';
            </script>";
        } else {
            // Jika gagal simpan ke database, hapus foto yang sudah terlanjur diunggah
            if (!empty($nama_foto) && file_exists($folder . $nama_foto)) {
                unlink($folder . $nama_foto);
            }
            kembali_error("Terjadi kesalahan saat menyimpan: " . $stmt->error);
        }
        $stmt->close();
    } else {
        // Hapus foto jika query gagal disiapkan
        if (!empty($nama_foto) && file_exists($folder . $nama_foto)) {
            unlink($folder . $nama_foto);
        }
        kembali_error("Gagal menyiapkan query: " . $conn->error);
    }
}

// Menutup koneksi
$conn->close();
?>