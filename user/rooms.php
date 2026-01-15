<?php
require_once '../includes/functions.php';
checkUser();
$rooms = getRooms();
require_once 'includes/header.php';
?>

<h3 class="fw-bold mb-4">Pilih Kamar Impian Anda</h3>

<div class="row g-4">
    <?php foreach($rooms as $room): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
            <img src="<?= $room['img'] ?>" class="card-img-top" height="200" style="object-fit: cover;">
            <div class="card-body">
                <h5 class="fw-bold"><?= e($room['name']) ?></h5>
                <p class="text-muted small"><?= e($room['desc']) ?></p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="text-primary fw-bold">Rp <?= number_format($room['price'], 0, ',', '.') ?></span>
                    <a href="booking.php?room_id=<?= $room['id'] ?>" class="btn btn-outline-warning rounded-pill px-4">Pilih</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once '../admin/includes/footer.php'; ?>