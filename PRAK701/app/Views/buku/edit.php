<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku | PRAK701</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0">Edit Data Buku</h5>
                    </div>
                    <div class="card-body">
                        <?php $validation = session()->get('validation'); ?>
                        
                        <form action="<?= base_url('buku/update/' . $buku['id']) ?>" method="post">
                            <div class="mb-3">
                                <label>Judul Buku</label>
                                <input type="text" name="judul" class="form-control <?= ($validation && $validation->hasError('judul')) ? 'is-invalid' : '' ?>" value="<?= old('judul', $buku['judul']) ?>">
                                <?php if($validation && $validation->hasError('judul')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('judul') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label>Penulis</label>
                                <input type="text" name="penulis" class="form-control <?= ($validation && $validation->hasError('penulis')) ? 'is-invalid' : '' ?>" value="<?= old('penulis', $buku['penulis']) ?>">
                                <?php if($validation && $validation->hasError('penulis')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('penulis') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label>Penerbit</label>
                                <input type="text" name="penerbit" class="form-control <?= ($validation && $validation->hasError('penerbit')) ? 'is-invalid' : '' ?>" value="<?= old('penerbit', $buku['penerbit']) ?>">
                                <?php if($validation && $validation->hasError('penerbit')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('penerbit') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label>Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" class="form-control <?= ($validation && $validation->hasError('tahun_terbit')) ? 'is-invalid' : '' ?>" value="<?= old('tahun_terbit', $buku['tahun_terbit']) ?>">
                                <?php if($validation && $validation->hasError('tahun_terbit')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('tahun_terbit') ?></div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-warning text-white">Update Data</button>
                            <a href="<?= base_url('buku') ?>" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>