<?php
require_once '../includes/functions.php';
checkUser();

// AMBIL DATA KHUSUS USER INI
$userId = $_SESSION['username'] ?? 'guest';
$bookings = getUserBookings($userId);

// Urutkan terbaru
usort($bookings, function($a, $b) {
    return strtotime($b['date_created']) - strtotime($a['date_created']);
});

require_once 'includes/header.php';
?>

<h3 class="fw-bold mb-4">Riwayat Perjalanan Saya</h3>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No. Pesanan</th>
                                <th>Kamar</th>
                                <th>Tanggal Menginap</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php if(empty($bookings)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted mb-3">Belum ada riwayat pesanan.</div>
                                        <a href="rooms.php" class="btn btn-primary rounded-pill">Pesan Kamar Sekarang</a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($bookings as $b): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= $b['id'] ?></td>
                                    <td>
                                        <span class="d-block fw-bold"><?= e($b['room_name']) ?></span>
                                        <small class="text-muted">Dipesan pada <?= date('d M Y', strtotime($b['date_created'])) ?></small>
                                    </td>
                                    <td>
                                        <?= date('d M', strtotime($b['checkin'])) ?> s/d <?= date('d M Y', strtotime($b['checkout'])) ?>
                                    </td>
                                    <td class="fw-bold text-success">Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                                    <td><span class="badge bg-secondary"><?= $b['status'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../admin/includes/footer.php'; ?>