<?php
require_once 'includes/functions.php';
$rooms = getRooms();
require_once 'includes/header.php';
?>

<!-- Hero -->
<header class="hero">
    <div class="container animate__animated animate__fadeIn">
        <h1 class="display-3 fw-bold mb-3">Elegance in Every Detail</h1>
        <p class="lead mb-4 fs-5 opacity-75">Temukan kenyamanan terbaik untuk liburan impian Anda.</p>
        <a href="#kamar" class="btn btn-gold btn-lg rounded-pill px-5 shadow">Lihat Kamar</a>
    </div>
</header>

<!-- Kamar Section -->
<section id="kamar" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="serif fw-bold display-5">Pilihan Kamar Eksklusif</h2>
            <div class="mx-auto bg-gold" style="width: 80px; height: 3px;"></div>
        </div>
        
        <div class="row g-4">
            <?php foreach($rooms as $room): ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden group-hover">
                    <div style="height: 250px; overflow: hidden;">
                        <img src="<?= $room['img'] ?>" class="w-100 h-100 object-fit-cover" style="transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                    <div class="card-body text-center p-4">
                        <h4 class="serif mb-2"><?= e($room['name']) ?></h4>
                        <p class="text-muted small mb-3"><?= e($room['desc']) ?></p>
                        <h5 class="text-gold fw-bold mb-4">Rp <?= number_format($room['price'], 0, ',', '.') ?> <small class="text-muted fw-normal fs-6">/malam</small></h5>
                        
                        <?php if(isset($_SESSION['role'])): ?>
                            <a href="user/booking.php?room_id=<?= $room['id'] ?>" class="btn btn-outline-dark rounded-pill px-4 w-100">Pesan Sekarang</a>
                        <?php else: ?>
                            <button onclick="alert('Silakan Login terlebih dahulu untuk memesan kamar ini.')" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn btn-outline-dark rounded-pill px-4 w-100">Pesan Sekarang</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Footer Simple -->
<footer class="bg-dark text-white py-4 text-center">
    <small>&copy; 2026 Hotel Uniku. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>