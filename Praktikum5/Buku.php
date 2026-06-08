<?php
require 'Model.php';

if (isset($_GET['id_hapus'])) {
    hapusBuku($_GET['id_hapus']);
    header("Location: Buku.php");
}

$buku = getBuku();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">SiPerpus</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="Member.php">Member</a></li>
                    <li class="nav-item"><a class="nav-link active" href="Buku.php">Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="Peminjaman.php">Peminjaman</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Buku</h2>
            <a href="FormBuku.php" class="btn btn-primary">+ Tambah Buku</a>
        </div>
        
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th width="150px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($buku as $b): ?>
                <tr>
                    <td><?= $b['id_buku'] ?></td>
                    <td><?= $b['judul_buku'] ?></td>
                    <td><?= $b['penulis'] ?></td>
                    <td><?= $b['penerbit'] ?></td>
                    <td><?= $b['tahun_terbit'] ?></td>
                    <td class="text-center">
                        <a href="FormBuku.php?id_edit=<?= $b['id_buku'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="Buku.php?id_hapus=<?= $b['id_buku'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>