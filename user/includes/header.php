<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Area - Hotel Uniku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
        
        #wrapper { display: flex; width: 100%; transition: all 0.3s ease; }

        /* Sidebar Styling (Clean White) */
        #sidebar-wrapper {
            min-height: 100vh;
            width: 16rem;
            margin-left: -16rem;
            transition: margin 0.3s ease-out;
            background-color: #ffffff;
            border-right: 1px solid #e9ecef;
            position: fixed;
            z-index: 1000;
            top: 0; bottom: 0;
        }

        #sidebar-wrapper .sidebar-heading {
            padding: 1.2rem 1.5rem;
            font-size: 1.25rem;
            font-weight: bold;
            color: #c5a059;
            border-bottom: 1px solid #f0f0f0;
        }

        #sidebar-wrapper .list-group-item { border: none; padding: 1rem 1.5rem; color: #6c757d; font-weight: 500; }
        #sidebar-wrapper .list-group-item:hover { background-color: #fdfbf7; color: #c5a059; }
        #sidebar-wrapper .list-group-item.active { background-color: #c5a059; color: #fff; box-shadow: 0 4px 6px rgba(197, 160, 89, 0.2); }

        #page-content-wrapper { width: 100%; min-height: 100vh; transition: all 0.3s ease; }

        #wrapper.toggled #sidebar-wrapper { margin-left: 0; }

        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; position: sticky; height: 100vh; }
            #page-content-wrapper { width: calc(100% - 16rem); margin-left: 0; }
            #wrapper.toggled #sidebar-wrapper { margin-left: -16rem; }
            #wrapper.toggled #page-content-wrapper { width: 100%; }
        }
    </style>
</head>
<body>
<div class="d-flex" id="wrapper">
    <div id="sidebar-wrapper">
        <div class="sidebar-heading d-flex justify-content-between align-items-center">
            <span><i class="fa-solid fa-hotel me-2"></i>Member Area</span>
            <button class="btn btn-link text-muted d-md-none" id="sidebarClose"><i class="fa-solid fa-times"></i></button>
        </div>
        <div class="list-group list-group-flush mt-3">
            <a href="/hotel_project/user/dashboard.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-home me-3"></i>Beranda
            </a>
            <a href="/hotel_project/user/rooms.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'rooms.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-bed me-3"></i>Pilih Kamar
            </a>
            <a href="/hotel_project/user/history.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'history.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-clock-rotate-left me-3"></i>Riwayat
            </a>
            <a href="/hotel_project/logout.php" class="list-group-item list-group-item-action text-danger mt-4 pt-3 border-top">
                <i class="fa-solid fa-sign-out-alt me-3"></i>Keluar
            </a>
        </div>
    </div>
    
    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3 shadow-sm sticky-top">
            <div class="d-flex align-items-center justify-content-between w-100">
                <button class="btn btn-light btn-sm me-3" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button>
                <div class="d-flex align-items-center">
                    <span class="d-none d-md-block fw-bold me-2 text-dark">Halo, <?= explode(' ', $_SESSION['name'] ?? 'User')[0] ?></span>
                    <img src="<?= $_SESSION['avatar'] ?? 'https://ui-avatars.com/api/?name=User' ?>" class="rounded-circle shadow-sm" width="35">
                </div>
            </div>
        </nav>
        <div class="container-fluid p-4">