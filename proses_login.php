<?php
session_start();
include 'koneksi.php';

// 1. JIKA YANG DIKLIK TOMBOL ADMIN
if (isset($_POST['login_admin'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek username di database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = 'admin'");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Cek Password
    if ($admin && password_verify($password, $admin['password'])) {
        // Login Sukses
        $_SESSION['status'] = 'login';
        $_SESSION['role']   = 'admin';
        $_SESSION['user']   = $admin['username'];
        
        header("Location: admin.php");
    } else {
        // Login Gagal
        header("Location: login.php?pesan=Username atau Password salah!");
    }
}

// 2. JIKA YANG DIKLIK TOMBOL USER (DONATUR)
else if (isset($_POST['login_user'])) {
    // User tidak perlu password, langsung set session
    $_SESSION['status'] = 'login';
    $_SESSION['role']   = 'user';
    
    header("Location: user.php");
}

else {
    header("Location: login.php");
}
?>