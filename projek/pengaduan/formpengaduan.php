<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buat Pengaduan - Campus Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="beranda.php">Campus Care</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="../index.php">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="formpengaduan.php">Buat Pengaduan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="daftarlaporan.php">Daftar Laporan</a>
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
              <h2 class="fw-bold mb-1">Buat Pengaduan</h2>
              <p class="text-muted mb-4">Isi informasi kerusakan fasilitas kampus di bawah ini.</p>

              <!-- Ditambahkan enctype="multipart/form-data" agar upload foto berfungsi -->
              <form action="simpanpengaduan.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                  <label for="nama" class="form-label fw-semibold">Nama Pelapor</label>
                  <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required />
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="fasilitas" class="form-label fw-semibold">Jenis Fasilitas</label>
                    <select class="form-select" id="fasilitas" name="fasilitas" required>
                      <option value="">Pilih fasilitas</option>
                      <option value="AC / Kipas Angin">AC / Kipas Angin</option>
                      <option value="Lampu">Lampu</option>
                      <option value="Komputer / Laptop">Komputer / Laptop</option>
                      <option value="Toilet">Toilet</option>
                      <option value="Jaringan Internet">Jaringan Internet</option>
                      <option value="Meja / Kursi">Meja / Kursi</option>
                      <option value="Fasilitas Lainnya">Fasilitas Lainnya</option>
                    </select>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="kerusakan" class="form-label fw-semibold">Tingkat Kerusakan</label>
                    <select class="form-select" id="kerusakan" name="kerusakan" required>
                      <option value="">Pilih tingkat kerusakan</option>
                      <option value="Ringan">Ringan</option>
                      <option value="Sedang">Sedang</option>
                      <option value="Berat">Berat</option>
                    </select>
                  </div>
                </div>

                <!-- Kolom Input Tambahan (Tersembunyi secara default) -->
                <div class="mb-3 d-none" id="div_fasilitas_lainnya">
                  <label for="fasilitas_lainnya" class="form-label fw-semibold text-primary">Nama Fasilitas Lainnya</label>
                  <input type="text" class="form-control" id="fasilitas_lainnya" name="fasilitas_lainnya" placeholder="Sebutkan nama fasilitas (Contoh: Proyektor, Papan Tulis, Pintu)" />
                </div>

                <div class="mb-3">
                  <label for="lokasi" class="form-label fw-semibold">Lokasi Kerusakan</label>
                  <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Contoh: Gedung A, Ruang 203" required />
                </div>

                <div class="mb-3">
                  <label for="deskripsi" class="form-label fw-semibold">Deskripsi Kerusakan</label>
                  <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan kerusakan yang terjadi secara detail..." required></textarea>
                </div>

                 <div class="mb-4">
                    <label for="fotokerusakan" class="form-label fw-semibold">Foto Kerusakan</label>
                    <input type="file" class="form-control" id="fotokerusakan" name="fotokerusakan" accept=".jpg,.jpeg,.png" required>
                    <div class="form-text">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</div>
                  </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                  <a href="beranda.php" class="btn btn-outline-secondary">Batal</a>
                  <button type="submit" class="btn btn-primary px-4">Kirim Pengaduan</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script untuk memunculkan input Fasilitas Lainnya -->
    <script>
      const selectFasilitas = document.getElementById('fasilitas');
      const divFasilitasLainnya = document.getElementById('div_fasilitas_lainnya');
      const inputFasilitasLainnya = document.getElementById('fasilitas_lainnya');

      selectFasilitas.addEventListener('change', function() {
        if (this.value === 'Fasilitas Lainnya') {
          // Tampilkan kolom input & wajibkan untuk diisi
          divFasilitasLainnya.classList.remove('d-none');
          inputFasilitasLainnya.setAttribute('required', 'required');
          inputFasilitasLainnya.focus();
        } else {
          // Sembunyikan kolom input, hapus kewajiban isi, & kosongkan nilainya
          divFasilitasLainnya.classList.add('d-none');
          inputFasilitasLainnya.removeAttribute('required');
          inputFasilitasLainnya.value = '';
        }
      });
    </script>
  </body>
</html>