<?php
require 'Model.php';

if (isset($_GET['id_hapus'])) {
    hapusPeminjaman($_GET['id_hapus']);
    header("Location: Peminjaman.php");
}

$peminjaman = getPeminjaman();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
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
                    <li class="nav-item"><a class="nav-link" href="Buku.php">Buku</a></li>
                    <li class="nav-item"><a class="nav-link active" href="Peminjaman.php">Peminjaman</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Peminjaman</h2>
            <a href="FormPeminjaman.php" class="btn btn-warning">+ Tambah Peminjaman</a>
        </div>
        
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID Peminjaman</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Nama Member</th>
                    <th>Judul Buku</th>
                    <th width="150px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($peminjaman as $p): ?>
                <tr>
                    <td><?= $p['id_peminjaman'] ?></td>
                    <td><?= $p['tgl_pinjam'] ?></td>
                    <td><?= $p['tgl_kembali'] ?></td>
                    <td><?= $p['nama_member'] ?></td>
                    <td><?= $p['judul_buku'] ?></td>
                    <td class="text-center">
                        <a href="FormPeminjaman.php?id_edit=<?= $p['id_peminjaman'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="Peminjaman.php?id_hapus=<?= $p['id_peminjaman'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>