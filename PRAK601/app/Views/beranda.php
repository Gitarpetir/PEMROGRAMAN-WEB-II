<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="row align-items-center" style="min-height: 70vh;">
        <div class="col-lg-6 pe-lg-5 mb-5 mb-lg-0">
            <span class="badge bg-info text-dark px-3 py-2 mb-3 rounded-pill fw-medium">Tugas Praktikum Web II</span>
            <h1 class="display-4 fw-bold text-dark mb-3">Selamat Datang di Portal Tugas!</h1>
            <p class="lead text-secondary mb-4">
                Halo, perkenalkan saya <strong class="text-primary"><?= $biodata['nama']; ?></strong> 
                dengan NIM <strong><?= $biodata['nim']; ?></strong>.
            </p>
            <p class="text-muted mb-5">
                Aku memang pencinta wanita tapi ku bukan buaya, yang setia pada seribu gadis, ku hanya mencintai dia.
            </p>
            <a class="btn btn-primary btn-lg px-4 shadow-sm" href="<?= base_url('/profil'); ?>">
                <i class="bi bi-person-badge me-2"></i>Lihat Profil Saya
            </a>
        </div>
        <div class="col-lg-6 text-center">
            <img src="<?= base_url('images/alfi.jpeg'); ?>" alt="Gambar Beranda" class="img-fluid rounded-4 shadow">
        </div>
    </div>
</div>
<?= $this->endSection(); ?>