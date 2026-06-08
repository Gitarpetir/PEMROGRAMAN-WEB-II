<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="bg-primary" style="height: 130px; background: linear-gradient(90deg, #0d6efd, #0dcaf0);"></div>
                
                <div class="card-body px-5 pb-5 text-center">
                    <img src="<?= base_url('images/alfi.jpeg'); ?>" alt="Foto Profil" class="img-fluid rounded-circle border border-5 border-white shadow-sm" style="margin-top: -80px; width: 160px; height: 160px; object-fit: cover; background-color: white;">
                    
                    <h3 class="fw-bold text-dark mt-3 mb-1"><?= $biodata['nama']; ?></h3>
                    <p class="text-secondary mb-4">
                        <i class="bi bi-mortarboard me-1"></i><?= $biodata['prodi']; ?> | 
                        <i class="bi bi-person-vcard me-1 ms-2"></i>NIM: <?= $biodata['nim']; ?>
                    </p>

                    <hr class="mb-4 text-muted">

                    <div class="row text-start px-md-4">
                        <div class="col-md-12 mb-4">
                            <h6 class="fw-bold text-uppercase text-primary mb-3">
                                <i class="bi bi-controller me-2"></i>Hobi
                            </h6>
                            <p class="text-secondary mb-0"><?= $biodata['hobi']; ?></p>
                        </div>
                        
                        <div class="col-md-12">
                            <h6 class="fw-bold text-uppercase text-primary mb-3">
                                <i class="bi bi-tools me-2"></i>Keahlian (Skill)
                            </h6>
                            <div class="d-flex flex-wrap gap-2">
                                <?php 
                                
                                $skills = explode(',', $biodata['skill']);
                                foreach($skills as $s): 
                                ?>
                                    <span class="badge bg-light text-dark border border-secondary px-3 py-2 fw-medium">
                                        <?= trim($s); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>