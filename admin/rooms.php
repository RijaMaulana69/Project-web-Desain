<?php
require_once '../includes/functions.php';
checkAdmin(); // Wajib Login Admin

// LOGIKA TAMBAH & HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Tambah Kamar
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $name = trim($_POST['name']);
        $price = (int) $_POST['price'];
        $desc = trim($_POST['desc']);
        $img = trim($_POST['img']);

        if($name && $price) {
            addRoom($name, $price, $desc, $img);
            echo "<script>alert('Kamar berhasil ditambahkan!'); window.location='rooms.php';</script>";
        }
    }

    // 2. Hapus Kamar
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = $_POST['id'];
        deleteRoom($id);
        echo "<script>alert('Kamar berhasil dihapus!'); window.location='rooms.php';</script>";
    }
}

$rooms = getRooms(); // Ambil data terbaru dari JSON
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Manajemen Kamar</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fa-solid fa-plus me-2"></i>Tambah Kamar
    </button>
</div>

<!-- Tabel Data Kamar -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Info Kamar</th>
                    <th>Harga</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($rooms)): ?>
                    <tr><td colspan="4" class="text-center py-4">Belum ada data kamar.</td></tr>
                <?php else: ?>
                    <?php foreach($rooms as $index => $room): ?>
                    <tr>
                        <td class="ps-4"><?= $index + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?= $room['img'] ?>" class="rounded me-2" width="60" height="40" style="object-fit: cover;">
                                <div>
                                    <strong class="d-block"><?= e($room['name']) ?></strong>
                                    <small class="text-muted"><?= substr(e($room['desc']), 0, 50) ?>...</small>
                                </div>
                            </div>
                        </td>
                        <td>Rp <?= number_format($room['price'], 0, ',', '.') ?></td>
                        <td class="text-end pe-4">
                            <form method="POST" onsubmit="return confirm('Yakin hapus kamar ini?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $room['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label>Nama Kamar</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="desc" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>URL Gambar (Contoh: https://bit.ly/foto-kamar)</label>
                        <input type="text" name="img" class="form-control" placeholder="https://..." required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>