<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku | PRAK701</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Tambah Data Buku</h5>
                    </div>
                    <div class="card-body">
                        <?php $errors = session()->getFlashdata('errors'); ?>
                        
                        <form action="<?= base_url('buku/store') ?>" method="post">
                            <div class="mb-3">
                                <label>Judul Buku <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>" value="<?= old('judul') ?>" placeholder="Masukkan judul buku">
                                <?php if(isset($errors['judul'])): ?>
                                    <div class="invalid-feedback"><?= $errors['judul'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label>Penulis <span class="text-danger">*</span></label>
                                <input type="text" name="penulis" class="form-control <?= isset($errors['penulis']) ? 'is-invalid' : '' ?>" value="<?= old('penulis') ?>" placeholder="Masukkan nama penulis">
                                <?php if(isset($errors['penulis'])): ?>
                                    <div class="invalid-feedback"><?= $errors['penulis'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label>Penerbit <span class="text-danger">*</span></label>
                                <input type="text" name="penerbit" class="form-control <?= isset($errors['penerbit']) ? 'is-invalid' : '' ?>" value="<?= old('penerbit') ?>" placeholder="Masukkan nama penerbit">
                                <?php if(isset($errors['penerbit'])): ?>
                                    <div class="invalid-feedback"><?= $errors['penerbit'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label>Tahun Terbit <span class="text-danger">*</span></label>
                                <input type="number" name="tahun_terbit" class="form-control <?= isset($errors['tahun_terbit']) ? 'is-invalid' : '' ?>" value="<?= old('tahun_terbit') ?>" placeholder="Contoh: 2023">
                                <?php if(isset($errors['tahun_terbit'])): ?>
                                    <div class="invalid-feedback"><?= $errors['tahun_terbit'] ?></div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-success">Simpan Data</button>
                            <a href="<?= base_url('buku') ?>" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>