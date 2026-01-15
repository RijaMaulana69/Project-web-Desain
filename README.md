## 🌟 Fitur Utama

### 🏨 Halaman Publik (Landing Page)

- **Desain Modern & Responsif:** Menggunakan Bootstrap 5 dan CSS kustom
- **Katalog Kamar:** Menampilkan daftar kamar yang tersedia dengan foto dan harga.
- **Sistem Login Modal:** Pop-up login yang elegan di halaman utama.

### 👤 Halaman Konsumen (Member Area)

- **Dashboard Member:** Melihat status member dan promo.
- **Booking Engine:** Memilih kamar, menentukan tanggal check-in/out, dan konfirmasi harga otomatis.
- **Riwayat Pesanan:** Melihat status booking yang pernah dilakukan.

### 🛠 Halaman Admin (Back-Office)

- **Dashboard Statistik:** Grafik (Chart.js) dan ringkasan pendapatan.
- **Manajemen Kamar (CRUD):** Tambah dan Hapus kamar. Data otomatis terupdate di halaman publik.
- **Manajemen Fasilitas:** Mengelola daftar fasilitas hotel.
- **Monitoring Pesanan:** Melihat daftar pesanan masuk dari konsumen.

## 🚀 Cara Instalasi & Menjalankan

1.  **Persiapan Server:**

    - Siapkan aplikasi server lokal seperti **XAMPP**, **Laragon**.
    - Pastikan module **PHP** aktif.

2.  **Penempatan File:**

    - Salin folder proyek ini (`hotel_project`) ke dalam direktori root server Anda (biasanya `htdocs` untuk XAMPP).
    - Contoh path: `C:\xampp\htdocs\hotel_project`

3.  **Akses Website:**
    - Buka browser (Chrome/Edge/Firefox).
    - Kunjungi URL: `http://localhost/hotel_project/`

## 🔑 Akun Demo (Default Credentials)

Gunakan akun berikut untuk masuk ke sistem:

| **Administrator** | `admin` | `admin123` |
| **Konsumen** | `user` | `user123` |

## 📂 Struktur Folder

hotel_project/
├── admin/  
│ ├── includes/ # Header & Footer Admin
│ ├── bookings.php # Lihat Data Pesanan
│ ├── dashboard.php # Grafik & Statistik
│ ├── facilities.php # Kelola Fasilitas
│ └── rooms.php # CRUD Kamar
├── assets/ # File Statis (CSS/JS/Img)
├── data/ # DATABASE JSON (Penyimpanan Data)
│ ├── bookings.json # Data Transaksi
│ ├── facilities.json # Data Fasilitas
│ └── rooms.json # Data Kamar
├── includes/ # Komponen Global
│ ├── functions.php # Logika Inti & Koneksi JSON
│ ├── header.php # Navbar Publik
│ └── footer.php # Footer Publik
├── user/ # Halaman Khusus Member
│ ├── booking.php # Form Pemesanan
│ ├── dashboard.php # Dashboard User
│ ├── history.php # Riwayat Transaksi
│ └── rooms.php # Katalog Pilihan Kamar
├── auth.php # Proses Login
├── index.php # Halaman Utama (Landing Page)
└── logout.php # Proses Logout

## 🛠 Teknologi yang Digunakan

- **Backend:** PHP Native (7.4 / 8.0+)
- **Database:** JSON File (NoSQL-like simple storage)
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework UI:** Bootstrap 5.3
- **Icon Pack:** FontAwesome 6
- **Chart Library:** Chart.js (untuk grafik admin)
- **Font:** Google Fonts

## 📝 Catatan Pengembang

- **Keamanan:** Sistem ini menggunakan sesi PHP standar. Dalam lingkungan produksi, disarankan menggunakan database SQL (MySQL/PostgreSQL) dan hashing password yang lebih kuat.
- **Data Persistence:** Semua data (Kamar, Pesanan) disimpan di folder `data/*.json`. Jangan menghapus file ini kecuali ingin mereset data.
- **Customisasi:** Untuk mengubah warna tema, edit file `assets/css/style.css` (jika ada) atau bagian `<style>` di `includes/header.php`.
