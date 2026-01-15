<?php
require_once '../includes/functions.php';
checkAdmin();

// LOGIKA UBAH STATUS (OPSIONAL)
if (isset($_POST['action']) && $_POST['action'] === 'confirm') {
    $bookingId = $_POST['id'];
    // Logic update status JSON bisa ditambahkan di functions.php jika perlu
    // Untuk saat ini, kita tampilkan alert saja
    echo "<script>alert('Pesanan #$bookingId dikonfirmasi!');</script>";
}

$bookings = getBookings();
// Urutkan dari yang terbaru
usort($bookings, function($a, $b) {
    return strtotime($b['date_created']) - strtotime($a['date_created']);
});

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Data Pesanan Masuk</h2>
    <span class="badge bg-primary fs-6"><?= count($bookings) ?> Pesanan</span>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">ID / Tanggal</th>
                        <th>Tamu</th>
                        <th>Detail Menginap</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($bookings)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada pesanan masuk.</td></tr>
                    <?php else: ?>
                        <?php foreach($bookings as $b): ?>
                        <tr>
                            <td class="ps-4">
                                <strong class="text-primary"><?= $b['id'] ?></strong><br>
                                <small class="text-muted"><?= date('d M Y H:i', strtotime($b['date_created'])) ?></small>
                            </td>
                            <td>
                                <strong><?= e($b['user_name']) ?></strong>
                            </td>
                            <td>
                                <div><?= e($b['room_name']) ?></div>
                                <small class="text-muted">
                                    <?= date('d M', strtotime($b['checkin'])) ?> - <?= date('d M Y', strtotime($b['checkout'])) ?>
                                </small>
                            </td>
                            <td class="fw-bold">Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge bg-warning text-dark bg-opacity-25 border border-warning">
                                    <?= $b['status'] ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="confirm">
                                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success" title="Konfirmasi"><i class="fa-solid fa-check"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>