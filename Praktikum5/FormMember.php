<?php
require 'Model.php';

$id = $nama = $nomor = $alamat = $tgl_daftar = $tgl_bayar = "";
$is_edit = false;

if (isset($_GET['id_edit'])) {
    $is_edit = true;
    $id = $_GET['id_edit'];
    $data = getMemberById($id);
    
    $nama = $data['nama_member'];
    $nomor = $data['nomor_member'];
    $alamat = $data['alamat'];
    $tgl_daftar = date('Y-m-d\TH:i', strtotime($data['tgl_mendaftar']));
    $tgl_bayar = $data['tgl_terakhir_bayar'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $nomor = $_POST['nomor'];
    $alamat = $_POST['alamat'];
    $tgl_daftar = date('Y-m-d H:i:s', strtotime($_POST['tgl_daftar'])); 
    $tgl_bayar = $_POST['tgl_bayar'];

    if (isset($_POST['id_edit']) && $_POST['id_edit'] != "") {
        editMember($_POST['id_edit'], $nama, $nomor, $alamat, $tgl_daftar, $tgl_bayar);
    } else {
        tambahMember($nama, $nomor, $alamat, $tgl_daftar, $tgl_bayar);
    }
    
    header("Location: Member.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Member</title>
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
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><?= $is_edit ? "Edit" : "Tambah" ?> Data Member</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="post">
                            <input type="hidden" name="id_edit" value="<?= $id ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Member</label>
                                <input type="text" class="form-control" name="nama" value="<?= $nama ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Member</label>
                                <input type="text" class="form-control" name="nomor" value="<?= $nomor ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea class="form-control" name="alamat" rows="3" required><?= $alamat ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Mendaftar</label>
                                <input type="datetime-local" class="form-control" name="tgl_daftar" value="<?= $tgl_daftar ?>" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Tanggal Terakhir Bayar</label>
                                <input type="date" class="form-control" name="tgl_bayar" value="<?= $tgl_bayar ?>" required>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <input type="submit" class="btn btn-success" value="<?= $is_edit ? "Update Data" : "Simpan Data" ?>">
                                <a href="Member.php" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>