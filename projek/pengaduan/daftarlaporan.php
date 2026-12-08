 <?php
include "../konek.php";

//ambil data dari tabelk buku
$query = 'select * from daftarlaporanpengaduan';
$result = $conn->query($query);

if (!$result) {
    die("Query gagal: ". $conn->error);
}

//simpan semua baris ke dalam array
$data_daftarlaporan = [];
while ($baris = $result->fetch_assoc()) {
    $data_daftarlaporan[] = $baris;
}
?>



<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Laporan - Campus Care</title>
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
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
          <h2 class="fw-bold mb-1">Daftar Laporan Pengaduan</h2>
          <p class="text-muted mb-0">Pantau status penanganan kerusakan fasilitas kampus.</p>
        </div>
        <a href="pengaduan.php" class="btn btn-primary mt-3 mt-md-0">+ Buat Pengaduan</a>
      </div>

      <div class="card shadow-sm border-0">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
              <thead class="table-primary">
                <tr>
                  <th class="ps-4">No.</th>
                  <th>Nama Pelapor</th>
                
                  <th>Fasilitas</th>
                  <th>Lokasi</th>
                  <th>Kerusakan</th>
                  <th>Status</th>
                  <th>Deskripsi</th>
                  <th>Foto Kerusakan</th>

                </tr>
              </thead>
              <tbody>
              <?php
              $no=1;
              foreach ($data_daftarlaporan as $daftarlaporan):
              ?>
              <tr>
                  <td><?=$no++; ?></td>

                  <td><?=($daftarlaporan['nama']) ?></td>
                  <td><?=($daftarlaporan['fasilitas']) ?></td>
                  <td><?=($daftarlaporan['lokasi']) ?></td>
                  <td><?=$daftarlaporan['kerusakan']?></td>
                  <td><?=($daftarlaporan['status']) ?></td>
                  <td><?=($daftarlaporan['deskripsi']) ?></td>
                 <td>
                    <?=($daftarlaporan['fotokerusakan']) ?>
                      <img src="../foto/<?= htmlspecialchars($daftarlaporan['fotokerusakan']); ?>" 
                      alt="Foto Kerusakan" width="100" class="img-thumbnail">
          
                  </td>

                  <td><a href="ubahbuku.php?id=<?= $buku['id_buku']; ?>" class="btn btn-info">
                      Edit</a>
                      <a href="hapusbuku.php?id=<?= $buku['id_buku']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')"> Hapus </a>
                  </td>

              </tr>
              <?php endforeach; ?>



              </tbody>
            </table>
            <p>Total data sebanyak <?= count($data_daftarlaporan); ?> buku </p>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
