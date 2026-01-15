<?php
require_once '../includes/functions.php';
checkAdmin();

$rooms = getRooms();
$bookings = getBookings();
$facilities = getFacilities();

// Hitung Statistik Utama
$totalRooms = count($rooms);
$totalBookings = count($bookings);
$totalFacilities = count($facilities);

// Hitung Pendapatan Total
$revenue = 0;
foreach($bookings as $b) {
    $revenue += $b['total_price'];
}

// --- LOGIKA CHART 7 HARI TERAKHIR ---
$chartLabels = [];
$chartData = [];

// Loop 7 hari ke belakang (termasuk hari ini)
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $label = date('d M', strtotime("-$i days")); // Format: 14 Jan
    
    // Hitung booking yang check-in pada tanggal ini
    $count = 0;
    foreach ($bookings as $b) {
        // Asumsi kita hitung berdasarkan tanggal checkin
        if ($b['checkin'] === $date) {
            $count++;
        }
    }
    
    $chartLabels[] = $label;
    $chartData[] = $count;
}

require_once 'includes/header.php';
?>

<h2 class="mb-4 text-dark fw-bold">Dashboard Overview</h2>

<!-- Statistik Cards -->
<div class="row g-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 bg-primary text-white bg-gradient">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Total Kamar</h5>
                    <i class="fa-solid fa-bed fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold"><?= $totalRooms ?></h2>
                <small class="opacity-75">Unit tersedia</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 bg-success text-white bg-gradient">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Pendapatan</h5>
                    <i class="fa-solid fa-money-bill-wave fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold">IDR <?= number_format($revenue/1000000, 1) ?>jt</h2>
                <small class="opacity-75">Total Masuk</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 bg-warning text-dark bg-gradient">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Total Pesanan</h5>
                    <i class="fa-solid fa-bell fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold"><?= $totalBookings ?></h2>
                <small class="opacity-75">Reservasi dibuat</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 h-100 bg-info text-white bg-gradient">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Fasilitas</h5>
                    <i class="fa-solid fa-swimming-pool fs-4 opacity-50"></i>
                </div>
                <h2 class="display-6 fw-bold"><?= $totalFacilities ?></h2>
                <small class="opacity-75">Layanan aktif</small>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- CHART SECTION -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-chart-line me-2 text-primary"></i>Tren Okupansi</h5>
                <small class="text-muted">7 Hari Terakhir</small>
            </div>
            <div class="card-body">
                <canvas id="occupancyChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- ACTIVITY SECTION -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i>Aktivitas Terkini</h5>
            </div>
            <div class="list-group list-group-flush">
                <?php 
                // Ambil 5 booking terbaru
                $latest = array_slice(array_reverse($bookings), 0, 5);
                if(empty($latest)): 
                ?>
                    <div class="list-group-item text-center py-5 text-muted">
                        <i class="fa-regular fa-folder-open fa-2x mb-3 d-block"></i>
                        Belum ada aktivitas pemesanan.
                    </div>
                <?php else: ?>
                    <?php foreach($latest as $b): ?>
                    <div class="list-group-item px-3 py-3 border-bottom-0">
                        <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                            <h6 class="mb-0 text-primary fw-bold">Booking Baru</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                <?= date('d M H:i', strtotime($b['date_created'])) ?>
                            </small>
                        </div>
                        <p class="mb-1 small text-dark">
                            <strong><?= e($b['user_name']) ?></strong> memesan <span class="text-success"><?= e($b['room_name']) ?></span>.
                        </p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Data dari PHP
    const labels = <?= json_encode($chartLabels) ?>;
    const dataPoints = <?= json_encode($chartData) ?>;

    const ctx = document.getElementById('occupancyChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'line', // Menggunakan Line Chart agar terlihat seperti tren
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Check-In',
                data: dataPoints,
                backgroundColor: 'rgba(197, 160, 89, 0.2)', // Warna Gold transparan
                borderColor: '#c5a059', // Warna Gold Solid
                borderWidth: 2,
                pointBackgroundColor: '#2c3e50',
                pointRadius: 4,
                tension: 0.4, // Membuat garis melengkung halus
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // Sembunyikan legend agar bersih
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1 // Pastikan sumbu Y bilangan bulat (karena jumlah orang)
                    },
                    grid: {
                        borderDash: [5, 5]
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>