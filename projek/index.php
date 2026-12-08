<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beranda - Campus Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Campus Care</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pengaduan/formpengaduan.php">Buat Pengaduan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pengaduan/daftarlaporan.php">Daftar Laporan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-warning fw-semibold" href="formlogin.php">Keluar</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
      <!-- Hero / Welcome -->
      <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
        <div class="container-fluid py-2">
          <h1 class="display-6 fw-bold text-dark">Selamat Datang di Campus Care!</h1>
          <p class="col-md-8 fs-5 text-muted">Laporkan kerusakan fasilitas kampus agar dapat segera ditangani.</p>
          <a href="pengaduan/formpengaduan.php" class="btn btn-primary btn-lg mt-2">+ Buat Pengaduan</a>
        </div>
      </div>

      <!-- Ringkasan Laporan -->
      <h4 class="fw-bold mb-3">Ringkasan Laporan</h4>
      <div class="row g-3 mb-5">
        <div class="col-6 col-md-3">
          <div class="card text-center shadow-sm border-0 border-top border-primary border-4">
            <div class="card-body">
              <h6 class="card-title text-muted">Total Laporan</h6>
              <p class="display-6 fw-bold text-primary mb-0">3</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card text-center shadow-sm border-0 border-top border-warning border-4">
            <div class="card-body">
              <h6 class="card-title text-muted">Menunggu</h6>
              <p class="display-6 fw-bold text-warning mb-0">1</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card text-center shadow-sm border-0 border-top border-info border-4">
            <div class="card-body">
              <h6 class="card-title text-muted">Diproses</h6>
              <p class="display-6 fw-bold text-info mb-0">1</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card text-center shadow-sm border-0 border-top border-success border-4">
            <div class="card-body">
              <h6 class="card-title text-muted">Selesai</h6>
              <p class="display-6 fw-bold text-success mb-0">1</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Info Section -->
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h4 class="fw-bold mb-2">Mengapa Campus Care?</h4>
          <p class="text-muted">Campus Care membantu mahasiswa, dosen, dan staf melaporkan kerusakan fasilitas kampus secara terstruktur.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item px-0">✅ Melaporkan kerusakan fasilitas dengan mudah dan cepat.</li>
            <li class="list-group-item px-0">✅ Melihat status penanganan laporan secara transparan.</li>
            <li class="list-group-item px-0">✅ Membantu pihak kampus mengetahui fasilitas yang perlu segera diperbaiki.</li>
          </ul>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

<!-- <!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beranda - Campus Care</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="navbar">
      <a href="beranda.html" class="logo">Campus Care</a>
      <nav class="nav-links">
        <a href="beranda.html">Beranda</a>
        <a href="pengaduan.html">Buat Pengaduan</a>
        <a href="laporan.html">Daftar Laporan</a>
        <a href="index.html">Keluar</a>
      </nav>
    </header>

    <main class="content">
      <section class="welcome">
        <h1>Selamat Datang di Campus Care!</h1>
        <p>Laporkan kerusakan fasilitas kampus agar dapat segera ditangani.</p>
        <a href="pengaduan.html" class="button">+ Buat Pengaduan</a>
      </section>

      <h2>Ringkasan Laporan</h2>

      <section class="cards">
        <div class="card">
          <h3>Total Laporan</h3>
          <p class="angka">3</p>
        </div>

        <div class="card">
          <h3>Menunggu</h3>
          <p class="angka">1</p>
        </div>

        <div class="card">
          <h3>Diproses</h3>
          <p class="angka">1</p>
        </div>

        <div class="card">
          <h3>Selesai</h3>
          <p class="angka">1</p>
        </div>
      </section>

      <section class="info">
        <h2>Mengapa Campus Care?</h2>
        <p>Campus Care membantu mahasiswa, dosen, dan staf melaporkan kerusakan fasilitas kampus secara terstruktur.</p>
        <ul>
          <li>Melaporkan kerusakan fasilitas.</li>
          <li>Melihat status penanganan laporan.</li>
          <li>Membantu pihak kampus mengetahui fasilitas yang perlu diperbaiki.</li>
        </ul>
      </section>
    </main>
  </body>
</html> -->
