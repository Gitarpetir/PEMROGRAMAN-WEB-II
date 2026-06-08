<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Dashboard - Perpustakaan</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
  </head>
  <body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="index.php">SiPerpus</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="index.php">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Member.php">Member</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Buku.php">Buku</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Peminjaman.php">Peminjaman</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-5">
      <div class="text-center mb-5">
        <h1 class="display-4">Selamat Datang di Sistem Perpustakaan</h1>
        <p class="lead">
          Silakan pilih menu di bawah ini untuk mengelola data.
        </p>
      </div>

      <div class="row text-center">
        <div class="col-md-4">
          <div class="card shadow-sm mb-4">
            <div class="card-body py-5">
              <h3 class="card-title">Data Member</h3>
              <p class="card-text">Kelola data anggota perpustakaan.</p>
              <a href="Member.php" class="btn btn-primary">Buka Member</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm mb-4">
            <div class="card-body py-5">
              <h3 class="card-title">Data Buku</h3>
              <p class="card-text">Kelola daftar buku perpustakaan.</p>
              <a href="Buku.php" class="btn btn-success">Buka Buku</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm mb-4">
            <div class="card-body py-5">
              <h3 class="card-title">Data Peminjaman</h3>
              <p class="card-text">Kelola transaksi peminjaman buku.</p>
              <a href="Peminjaman.php" class="btn btn-warning"
                >Buka Peminjaman</a
              >
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
