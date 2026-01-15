<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $found = false;

    foreach ($users_db as $u) {
        if ($u['username'] === $username && $u['password'] === $password) {
            $_SESSION['role'] = $u['role'];
            $_SESSION['name'] = $u['name'];
            $_SESSION['avatar'] = $u['avatar'];
            
            if ($u['role'] === 'admin') {
                header("Location: /hotel_project/admin/dashboard.php");
            } else {
                header("Location: /hotel_project/user/dashboard.php");
            }
            $found = true;
            exit;
        }
    }

    if (!$found) {
        echo "<script>alert('Username atau Password salah!'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>