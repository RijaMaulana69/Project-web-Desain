<?php
require_once '../includes/functions.php';
checkUser();
require_once 'includes/header.php';
?>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100 banner-card text-white" style="background: linear-gradient(45deg, #c5a059, #e0c38c);">
            <div class="card-body p-5">
                <h2 class="fw-bold">Selamat Datang Kembali!</h2>
                <p class="mb-4">Siap untuk liburan Anda berikutnya? Cek promo terbaru kami hari ini.</p>
                <a href="rooms.php" class="btn btn-light text-warning fw-bold rounded-pill px-4">Booking Sekarang</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Status Terkini</h5>
                <div class="alert alert-info border-0 d-flex align-items-center">
                    <i class="fa-solid fa-info-circle fs-4 me-3"></i>
                    <div>
                        <strong>Akun Member</strong>
                        <div class="small">Status Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../admin/includes/footer.php'; // Reuse footer logic ?>