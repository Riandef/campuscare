<?php
// Pesan dari halaman lain, misalnya ?pesan=gagal
$pesan = $_GET['pesan'] ?? "";
?>
<!DOCTYPE html>
    <html lang="id">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Halaman Login</title>
        <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
        </head>
            <body class="bg-light">
                <div class="container mt-5">
                  <div class="row justify-content-center">
                      <div class="col-md-5">
                          <div class="card shadow">
                            <div class="card-header bg-primary text-white text-center">
                                <h4 class="mb-0">Campus Care</h4>
                          </div>
                          <div class="card-body">
                          <?php if ($pesan == "gagal") : ?>
                          <div class="alert alert-danger">Username atau Password Salah!</div>
                          <?php elseif ($pesan == "belum_login") : ?>
                          <div class="alert alert-warning">Silakan login terlebih dahulu.</div>
                          <?php elseif ($pesan == "logout") : ?>
                          <div class="alert alert-info">Anda sudah logout.</div>
                          <?php endif; ?>
                          <form action="proseslogin.php" method="post">
                          <div class="mb-3">
                          <label class="form-label">Username</label>
                          <input type="text" name="username" class="form-control" required>
                          </div>
                          <div class="mb-3">
                          <label class="form-label">Password</label>
                          <input type="password" name="password" class="form-control" required>
                          </div>
                          <button type="submit" class="btn btn-primary w-100">Masuk</button>
                          </form>
                          <hr>
                <p class="text-center mb-0"> Belum punya akun?
                <a href="register.php"> Daftar </a></p>
                </div>
                </div>
                </div>
            </div>
        </div>
</body>
</html>