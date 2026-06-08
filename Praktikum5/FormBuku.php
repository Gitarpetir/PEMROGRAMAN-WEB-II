<?php
require 'Model.php';

$id = $judul = $penulis = $penerbit = $tahun = "";
$is_edit = false;

if (isset($_GET['id_edit'])) {
    $is_edit = true;
    $id = $_GET['id_edit'];
    $data = getBukuById($id);
    
    $judul = $data['judul_buku'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun = $data['tahun_terbit'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];

    if (isset($_POST['id_edit']) && $_POST['id_edit'] != "") {
        editBuku($_POST['id_edit'], $judul, $penulis, $penerbit, $tahun);
    } else {
        tambahBuku($judul, $penulis, $penerbit, $tahun);
    }
    
    header("Location: Buku.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Buku</title>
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
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><?= $is_edit ? "Edit" : "Tambah" ?> Data Buku</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="post">
                            <input type="hidden" name="id_edit" value="<?= $id ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Buku</label>
                                <input type="text" class="form-control" name="judul" value="<?= $judul ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Penulis</label>
                                <input type="text" class="form-control" name="penulis" value="<?= $penulis ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Penerbit</label>
                                <input type="text" class="form-control" name="penerbit" value="<?= $penerbit ?>" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Tahun Terbit</label>
                                <input type="number" class="form-control" name="tahun" value="<?= $tahun ?>" required>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <input type="submit" class="btn btn-success" value="<?= $is_edit ? "Update Data" : "Simpan Data" ?>">
                                <a href="Buku.php" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>