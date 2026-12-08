<?php
include '../konek.php';

function kembali_error($pesan)
{
    echo "<script>
        alert('" . addslashes($pesan) . "');
        window.history.back();
    </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id        = intval($_POST['id'] ?? 0);
    $nama      = trim($_POST['nama'] ?? '');
    $fasilitas = trim($_POST['fasilitas'] ?? '');

    if ($fasilitas === 'Fasilitas Lainnya') {
        $fasilitas = trim($_POST['fasilitas_lainnya'] ?? '');
    }

    $lokasi    = trim($_POST['lokasi'] ?? '');
    $kerusakan = trim($_POST['kerusakan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status    = trim($_POST['status'] ?? 'Menunggu');
    $foto_lama = trim($_POST['foto_lama'] ?? '');

    if (empty($nama) || empty($fasilitas)) {
        kembali_error("Nama dan fasilitas tidak boleh kosong!");
    }

    $nama_foto = $foto_lama;
    $folder = "../foto/";
    $upload_baru = false;

    if (isset($_FILES['fotokerusakan']) && $_FILES['fotokerusakan']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['fotokerusakan']['error'] !== UPLOAD_ERR_OK) {
            kembali_error("Terjadi kesalahan saat mengunggah foto.");
        }

        $ekstensi_boleh = ["jpg", "jpeg", "png"];
        $nama_asli = $_FILES['fotokerusakan']['name'];
        $ukuran    = $_FILES['fotokerusakan']['size'];
        $tmp       = $_FILES['fotokerusakan']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

        if (!in_array($ekstensi, $ekstensi_boleh)) {
            kembali_error("Format foto harus JPG, JPEG, atau PNG.");
        }

        if ($ukuran > 2 * 1024 * 1024) {
            kembali_error("Ukuran foto maksimal 2 MB.");
        }

        if (getimagesize($tmp) === false) {
            kembali_error("File yang diunggah bukan gambar yang valid.");
        }

        $nama_foto = "pengaduan_" . time() . "_" . rand(100, 999) . "." . $ekstensi;

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if (!move_uploaded_file($tmp, $folder . $nama_foto)) {
            kembali_error("Gagal menyimpan file foto ke folder foto.");
        }

        $upload_baru = true;
    }

    $sql = "UPDATE daftarlaporanpengaduan
            SET nama = ?, fasilitas = ?, lokasi = ?, kerusakan = ?, deskripsi = ?, fotokerusakan = ?, status = ?
            WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssssssi", $nama, $fasilitas, $lokasi, $kerusakan, $deskripsi, $nama_foto, $status, $id);

        if ($stmt->execute()) {
            // Hapus foto lama jika user mengunggah foto baru
            if ($upload_baru && !empty($foto_lama) && file_exists($folder . $foto_lama)) {
                unlink($folder . $foto_lama);
            }

            echo "<script>
                alert('Data pengaduan berhasil diperbarui!');
                window.location.href = 'daftarlaporan.php';
            </script>";
        } else {
            if ($upload_baru && file_exists($folder . $nama_foto)) {
                unlink($folder . $nama_foto);
            }
            kembali_error("Terjadi kesalahan saat memperbarui: " . $stmt->error);
        }
        $stmt->close();
    } else {
        if ($upload_baru && file_exists($folder . $nama_foto)) {
            unlink($folder . $nama_foto);
        }
        kembali_error("Gagal menyiapkan query: " . $conn->error);
    }
}

$conn->close();
?>