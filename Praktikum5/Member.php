<?php
require 'Model.php';

if (isset($_GET['id_hapus'])) {
    hapusMember($_GET['id_hapus']);
    header("Location: Member.php");
}

$members = getMember();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">SiPerpus</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="Member.php">Member</a></li>
                    <li class="nav-item"><a class="nav-link" href="Buku.php">Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="Peminjaman.php">Peminjaman</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Member</h2>
            <a href="FormMember.php" class="btn btn-primary">+ Tambah Member</a>
        </div>
        
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Nomor Member</th>
                    <th>Alamat</th>
                    <th>Tanggal Mendaftar</th>
                    <th>Terakhir Bayar</th>
                    <th width="150px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= $m['id_member'] ?></td>
                    <td><?= $m['nama_member'] ?></td>
                    <td><?= $m['nomor_member'] ?></td>
                    <td><?= $m['alamat'] ?></td>
                    <td><?= $m['tgl_mendaftar'] ?></td>
                    <td><?= $m['tgl_terakhir_bayar'] ?></td>
                    <td class="text-center">
                        <a href="FormMember.php?id_edit=<?= $m['id_member'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="Member.php?id_hapus=<?= $m['id_member'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>