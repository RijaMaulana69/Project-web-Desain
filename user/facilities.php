<?php
require_once '../includes/functions.php';
$facilities = getFacilities();
require_once '../includes/header.php';
?>

<div class="container py-5" style="margin-top: 80px;">
    <div class="text-center mb-5">
        <h2 class="serif fw-bold display-5">Fasilitas Hotel & Layanan</h2>
        <div class="mx-auto bg-gold" style="width: 80px; height: 3px;"></div>
        <p class="text-muted mt-3">Nikmati berbagai layanan premium untuk kenyamanan maksimal Anda.</p>
    </div>
    
    <div class="row g-4 justify-content-center">
        <?php foreach($facilities as $fac): ?>
        <div class="col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
                <div class="mb-3">
                    <i class="fa-solid fa-<?= $fac['icon'] ?> fa-4x text-gold"></i>
                </div>
                <h4 class="serif"><?= e($fac['name']) ?></h4>
                <p class="text-muted small">Tersedia untuk semua tamu yang menginap di Hotel Uniku.</p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>