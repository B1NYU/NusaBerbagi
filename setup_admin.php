<?php
include 'koneksi.php';

try {
    // Buat Tabel Users jika belum ada
    $sql_table = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') DEFAULT 'user'
    )";
    $conn->exec($sql_table);

    // Cek apakah admin sudah ada?
    $check = $conn->query("SELECT * FROM users WHERE username = 'admin'");
    
    if ($check->rowCount() == 0) {
        // Jika belum ada, buat akun admin default
        // Username: admin
        // Password: admin123
        $pass_hash = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
        $stmt->execute(['admin', $pass_hash]);
        
        echo "<h1>Berhasil!</h1>";
        echo "Akun Admin dibuat.<br>";
        echo "Username: <b>admin</b><br>";
        echo "Password: <b>admin123</b><br>";
        echo "<br><a href='login.php'>Ke Halaman Login</a>";
    } else {
        echo "Akun admin sudah ada. Silakan <a href='login.php'>Login</a>.";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>