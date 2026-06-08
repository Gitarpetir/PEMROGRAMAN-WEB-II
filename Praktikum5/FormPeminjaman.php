<?php
require 'Model.php';

$id = $tgl_pinjam = $tgl_kembali = $id_member = $id_buku = "";
$is_edit = false;

$daftar_member = getMember();

if (isset($_GET['id_edit'])) {
    $is_edit = true;
    $id = $_GET['id_edit'];
    $data = getPeminjamanById($id);
    
    $tgl_pinjam = $data['tgl_pinjam'];
    $tgl_kembali = $data['tgl_kembali'];
    $id_member = $data['id_member'];
    $id_buku = $data['id_buku'];
    
    $daftar_buku = getBukuTersedia($id_buku);
} else {
    $daftar_buku = getBukuTersedia();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $id_member = $_POST['id_member'];
    $id_buku = $_POST['id_buku'];

    if (isset($_POST['id_edit']) && $_POST['id_edit'] != "") {
        editPeminjaman($_POST['id_edit'], $tgl_pinjam, $tgl_kembali, $id_member, $id_buku);
    } else {
        tambahPeminjaman($tgl_pinjam, $tgl_kembali, $id_member, $id_buku);
    }
    
    header("Location: Peminjaman.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">SiPerpus</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><?= $is_edit ? "Edit" : "Tambah" ?> Data Peminjaman</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="post">
                            <input type="hidden" name="id_edit" value="<?= $id ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Pinjam</label>
                                <input type="date" class="form-control" name="tgl_pinjam" value="<?= $tgl_pinjam ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Kembali</label>
                                <input type="date" class="form-control" name="tgl_kembali" value="<?= $tgl_kembali ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pilih Member</label>
                                <select class="form-select" name="id_member" required>
                                    <option value="" disabled <?= !$is_edit ? "selected" : "" ?>>-- Pilih Member --</option>
                                    <?php foreach ($daftar_member as $m): ?>
                                        <option value="<?= $m['id_member'] ?>" <?= ($m['id_member'] == $id_member) ? "selected" : "" ?>>
                                            <?= $m['nama_member'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Pilih Buku</label>
                                <select class="form-select" name="id_buku" required>
                                    <option value="" disabled <?= !$is_edit ? "selected" : "" ?>>-- Pilih Buku --</option>
                                    <?php foreach ($daftar_buku as $b): ?>
                                        <option value="<?= $b['id_buku'] ?>" <?= ($b['id_buku'] == $id_buku) ? "selected" : "" ?>>
                                            <?= $b['judul_buku'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <input type="submit" class="btn btn-warning" value="<?= $is_edit ? "Update Data" : "Simpan Data" ?>">
                                <a href="Peminjaman.php" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>