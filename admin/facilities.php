<?php
require_once '../includes/functions.php';
checkAdmin();
$facilities = getFacilities();
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-dark fw-bold">Fasilitas Hotel</h2>
    <button class="btn btn-primary shadow-sm">
        <i class="fa-solid fa-plus me-2"></i>Tambah
    </button>
</div>

<div class="row g-4">
    <?php foreach($facilities as $fac): ?>
    <div class="col-md-4 col-lg-3">
        <div class="card h-100 border-0 shadow-sm text-center py-4 facility-card">
            <div class="card-body">
                <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-<?= $fac['icon'] ?> fa-2x text-primary"></i>
                </div>
                <h5 class="card-title fw-bold"><?= e($fac['name']) ?></h5>
                <p class="text-muted small mb-0">Aktif</p>
            </div>
            <div class="card-footer bg-white border-0">
                <button class="btn btn-sm btn-link text-decoration-none">Edit</button>
                <button class="btn btn-sm btn-link text-danger text-decoration-none">Hapus</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>