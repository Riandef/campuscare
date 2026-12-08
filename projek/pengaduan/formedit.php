<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include '../konek.php';

$id = intval($_GET['id'] ?? 0);

// Mengambil data berdasarkan ID dari tabel daftarlaporanpengaduan
$stmt = $conn->prepare("SELECT * FROM daftarlaporan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<script>
        alert('Data pengaduan tidak ditemukan!');
        window.location.href = 'daftarlaporan.php';
    </script>";
    exit;
}

// Cek apakah fasilitas termasuk daftar standar atau "Fasilitas Lainnya"
$opsi_fasilitas = [
    'AC / Kipas Angin',
    'Lampu',
    'Komputer / Laptop',
    'Toilet',
    'Jaringan Internet',
    'Meja / Kursi'
];
$is_lainnya = !in_array($data['fasilitas'], $opsi_fasilitas);
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Pengaduan - Campus Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">Campus Care</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="../index.php">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formpengaduan.php">Buat Pengaduan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="daftarlaporan.php">Daftar Laporan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-warning fw-semibold" href="../formlogin.php">Keluar</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
              <h2 class="fw-bold mb-1">Edit Pengaduan</h2>
              <p class="text-muted mb-4">Perbarui informasi kerusakan fasilitas kampus di bawah ini.</p>

              <form action="prosesedit.php" method="post" enctype="multipart/form-data">
                <!-- Menyimpan ID dan nama foto lama secara tersembunyi -->
                <input type="hidden" name="id" value="<?= $data['id']; ?>" />
                <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($data['fotokerusakan'] ?? ''); ?>" />

                <div class="mb-3">
                  <label for="nama" class="form-label fw-semibold">Nama Pelapor</label>
                  <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required />
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="fasilitas" class="form-label fw-semibold">Jenis Fasilitas</label>
                    <select class="form-select" id="fasilitas" name="fasilitas" required>
                      <option value="">Pilih fasilitas</option>
                      <?php foreach ($opsi_fasilitas as $opsi): ?>
                        <option value="<?= $opsi; ?>" <?= ($data['fasilitas'] === $opsi) ? 'selected' : ''; ?>><?= $opsi; ?></option>
                      <?php endforeach; ?>
                      <option value="Fasilitas Lainnya" <?= $is_lainnya ? 'selected' : ''; ?>>Fasilitas Lainnya</option>
                    </select>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="kerusakan" class="form-label fw-semibold">Tingkat Kerusakan</label>
                    <select class="form-select" id="kerusakan" name="kerusakan" required>
                      <option value="">Pilih tingkat kerusakan</option>
                      <option value="Ringan" <?= ($data['kerusakan'] === 'Ringan') ? 'selected' : ''; ?>>Ringan</option>
                      <option value="Sedang" <?= ($data['kerusakan'] === 'Sedang') ? 'selected' : ''; ?>>Sedang</option>
                      <option value="Berat" <?= ($data['kerusakan'] === 'Berat') ? 'selected' : ''; ?>>Berat</option>
                    </select>
                  </div>
                </div>

                <!-- Kolom Input Tambahan untuk Fasilitas Lainnya -->
                <div class="mb-3 <?= $is_lainnya ? '' : 'd-none'; ?>" id="div_fasilitas_lainnya">
                  <label for="fasilitas_lainnya" class="form-label fw-semibold text-primary">Nama Fasilitas Lainnya</label>
                  <input type="text" class="form-control" id="fasilitas_lainnya" name="fasilitas_lainnya" value="<?= $is_lainnya ? htmlspecialchars($data['fasilitas']) : ''; ?>" placeholder="Sebutkan nama fasilitas" <?= $is_lainnya ? 'required' : ''; ?> />
                </div>

                <div class="mb-3">
                  <label for="lokasi" class="form-label fw-semibold">Lokasi Kerusakan</label>
                  <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?= htmlspecialchars($data['lokasi']); ?>" required />
                </div>

                <div class="mb-3">
                  <label for="deskripsi" class="form-label fw-semibold">Deskripsi Kerusakan</label>
                  <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>

                <div class="mb-3">
                  <label for="status" class="form-label fw-semibold">Status Laporan</label>
                  <select class="form-select" id="status" name="status" required>
                    <?php $status_sekarang = $data['status'] ?? 'Menunggu'; ?>
                    <option value="Menunggu" <?= ($status_sekarang === 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="Diproses" <?= ($status_sekarang === 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                    <option value="Selesai" <?= ($status_sekarang === 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                  </select>
                </div>

                <div class="mb-4">
                  <label for="fotokerusakan" class="form-label fw-semibold">Ganti Foto Kerusakan (Opsional)</label><br />
                  <?php if (!empty($data['fotokerusakan'])): ?>
                    <img src="../foto/<?= htmlspecialchars($data['fotokerusakan']); ?>" alt="Foto saat ini" width="140" class="rounded border mb-2" /><br />
                  <?php endif; ?>
                  <input type="file" class="form-control" id="fotokerusakan" name="fotokerusakan" accept=".jpg,.jpeg,.png" />
                  <div class="form-text">Format JPG, JPEG, atau PNG. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                  <a href="daftarlaporan.php" class="btn btn-outline-secondary">Batal</a>
                  <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
      const selectFasilitas = document.getElementById('fasilitas');
      const divFasilitasLainnya = document.getElementById('div_fasilitas_lainnya');
      const inputFasilitasLainnya = document.getElementById('fasilitas_lainnya');

      selectFasilitas.addEventListener('change', function() {
        if (this.value === 'Fasilitas Lainnya') {
          divFasilitasLainnya.classList.remove('d-none');
          inputFasilitasLainnya.setAttribute('required', 'required');
          inputFasilitasLainnya.focus();
        } else {
          divFasilitasLainnya.classList.add('d-none');
          inputFasilitasLainnya.removeAttribute('required');
          inputFasilitasLainnya.value = '';
        }
      });
    </script>
  </body>
</html>