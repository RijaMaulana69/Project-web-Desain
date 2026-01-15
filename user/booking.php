<?php
require_once '../includes/functions.php';
checkUser(); // Wajib Login User

// 1. Validasi Room ID
$roomId = $_GET['room_id'] ?? '';
$room = getRoomById($roomId);

if (!$room) {
    echo "<script>alert('Kamar tidak ditemukan!'); window.location='rooms.php';</script>";
    exit;
}

// 2. Proses Simpan Booking (Saat Form Disubmit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    
    // Validasi Tanggal
    if ($checkin >= $checkout) {
        echo "<script>alert('Tanggal Check-out harus lebih besar dari Check-in!');</script>";
    } else {
        // Hitung Durasi (Malam)
        $date1 = new DateTime($checkin);
        $date2 = new DateTime($checkout);
        $interval = $date1->diff($date2);
        $nights = $interval->days;
        
        $totalPrice = $room['price'] * $nights;
        
        // Simpan ke JSON
        // Kita gunakan Session Name sebagai User ID sementara karena ini tanpa DB User Real
        $userId = $_SESSION['username'] ?? 'guest'; 
        $userName = $_SESSION['name'] ?? 'Tamu';

        addBooking($userId, $userName, $room['id'], $room['name'], $checkin, $checkout, $totalPrice);
        
        echo "<script>alert('Pemesanan Berhasil! Silakan cek riwayat.'); window.location='history.php';</script>";
        exit;
    }
}

require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-white fw-bold">
                <i class="fa-solid fa-calendar-check me-2"></i>Form Pemesanan
            </div>
            <div class="card-body p-4">
                
                <!-- Info Kamar -->
                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded border">
                    <img src="<?= $room['img'] ?>" width="100" height="70" class="rounded me-3 object-fit-cover">
                    <div>
                        <h5 class="mb-1 fw-bold"><?= e($room['name']) ?></h5>
                        <div class="text-primary fw-bold">Rp <?= number_format($room['price'], 0, ',', '.') ?> / malam</div>
                    </div>
                </div>

                <form method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Check-In</label>
                            <input type="date" name="checkin" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Check-Out</label>
                            <input type="date" name="checkout" class="form-control" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        <i class="fa-solid fa-info-circle me-1"></i> Total harga akan dihitung otomatis berdasarkan jumlah malam menginap.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Konfirmasi & Pesan</button>
                        <a href="rooms.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../admin/includes/footer.php'; ?>