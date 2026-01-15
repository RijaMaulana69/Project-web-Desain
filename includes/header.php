<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Uniku - Luxury Stay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --gold: #c5a059; --dark: #1a1a1a; }
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        h1, h2, h3, .serif { font-family: 'Playfair Display', serif; }
        .text-gold { color: var(--gold); }
        .bg-gold { background-color: var(--gold); color: white; }
        .btn-gold { background: var(--gold); color: white; border: none; }
        .btn-gold:hover { background: #b08d48; color: white; }
        .navbar-scrolled { background: var(--dark) !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        
        /* Mobile Menu Fix */
        @media (max-width: 991px) {
            .navbar-collapse {
                background-color: rgba(26, 26, 26, 0.95);
                backdrop-filter: blur(10px);
                padding: 1rem;
                border-radius: 10px;
                margin-top: 10px;
            }
        }
        
        .hero { 
            height: 100vh; 
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80'); 
            background-size: cover; background-position: center; 
            display: flex; align-items: center; justify-content: center; text-align: center; color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top py-3 transition" id="mainNav" style="background: linear-gradient(to bottom, rgba(0,0,0,0.8), transparent);">
  <div class="container">
    <a class="navbar-brand serif fs-4" href="/hotel_project/index.php">
        <i class="fa-solid fa-hotel text-gold me-2"></i>Hotel Uniku
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navContent">
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if(isset($_SESSION['role'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item"><a href="/hotel_project/admin/dashboard.php" class="btn btn-gold rounded-pill px-4 ms-3">Dashboard Admin</a></li>
            <?php else: ?>
                <li class="nav-item"><a href="/hotel_project/user/dashboard.php" class="btn btn-gold rounded-pill px-4 ms-3">Dashboard Saya</a></li>
            <?php endif; ?>
        <?php else: ?>
             <li class="nav-item"><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn btn-outline-light rounded-pill px-4 ms-3">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Modal Login -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-lg">
            <div class="row g-0">
                <div class="col-md-6 d-none d-md-block" style="background: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80') center/cover;"></div>
                <div class="col-md-6 p-4">
                    <div class="text-end"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <h3 class="serif fw-bold mb-4">Selamat Datang</h3>
                    <form action="/hotel_project/auth.php" method="POST">
                        <div class="mb-3">
                            <label class="small text-muted">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-2 mt-2">Login</button>
                    </form>
                    <div class="mt-4 text-center small bg-light p-2 rounded">
                        <div class="d-flex justify-content-between">
                            <span><b>Admin:</b> admin / admin123</span>
                            <span><b>User:</b> user / user123</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        if (window.scrollY > 50) nav.classList.add('navbar-scrolled', 'bg-dark');
        else nav.classList.remove('navbar-scrolled', 'bg-dark');
    });
</script>