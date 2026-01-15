<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Hotel Uniku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f3f4f6; overflow-x: hidden; }
        
        #wrapper { display: flex; width: 100%; transition: all 0.3s ease; }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            width: 16rem;
            margin-left: -16rem;
            transition: margin 0.3s ease-out;
            background-color: #2c3e50;
            color: #ecf0f1;
            position: fixed;
            z-index: 1000;
            top: 0; bottom: 0;
        }

        #sidebar-wrapper .sidebar-heading {
            padding: 1.2rem 1.5rem;
            font-size: 1.25rem;
            font-weight: bold;
            color: #f1c40f;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: #233140;
        }

        #sidebar-wrapper .list-group-item {
            background-color: transparent;
            color: #bdc3c7;
            border: none;
            padding: 1rem 1.5rem;
        }
        #sidebar-wrapper .list-group-item:hover { background-color: rgba(255,255,255,0.05); color: #fff; }
        #sidebar-wrapper .list-group-item.active { background-color: #34495e; color: #f1c40f; border-left: 4px solid #f1c40f; font-weight: bold; }

        /* Content Area */
        #page-content-wrapper { width: 100%; min-height: 100vh; transition: all 0.3s ease; }

        /* Logic Responsive */
        #wrapper.toggled #sidebar-wrapper { margin-left: 0; }

        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; position: sticky; height: 100vh; }
            #page-content-wrapper { width: calc(100% - 16rem); margin-left: 0; }
            #wrapper.toggled #sidebar-wrapper { margin-left: -16rem; }
            #wrapper.toggled #page-content-wrapper { width: 100%; }
        }
        
        .navbar-admin { box-shadow: 0 2px 5px rgba(0,0,0,0.05); background: white; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading d-flex justify-content-between align-items-center">
            <span><i class="fa-solid fa-hotel me-2"></i>Admin Panel</span>
            <button class="btn btn-link text-white d-md-none" id="sidebarClose"><i class="fa-solid fa-times"></i></button>
        </div>
        <div class="list-group list-group-flush mt-2">
            <!-- Link Absolute Path agar Aman -->
            <a href="/hotel_project/admin/dashboard.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge me-3" style="width:20px"></i>Dashboard
            </a>
            <a href="/hotel_project/admin/rooms.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'rooms.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-bed me-3" style="width:20px"></i>Kamar
            </a>
            <a href="/hotel_project/admin/facilities.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'facilities.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-swimming-pool me-3" style="width:20px"></i>Fasilitas
            </a>
            <a href="/hotel_project/admin/bookings.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-list-check me-3" style="width:20px"></i>Pesanan
            </a>
            <a href="/hotel_project/logout.php" class="list-group-item list-group-item-action text-danger mt-4 pt-3 border-top border-secondary">
                <i class="fa-solid fa-sign-out-alt me-3" style="width:20px"></i>Logout
            </a>
        </div>
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light navbar-admin border-bottom px-3 py-3">
            <div class="d-flex align-items-center w-100 justify-content-between">
                <button class="btn btn-outline-dark btn-sm me-3" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
                <div class="d-flex align-items-center">
                    <span class="d-none d-md-block fw-bold text-dark me-2">Administrator</span>
                    <img src="<?= $_SESSION['avatar'] ?? 'https://ui-avatars.com/api/?name=Admin' ?>" class="rounded-circle shadow-sm" width="35">
                </div>
            </div>
        </nav>
        <div class="container-fluid p-4">