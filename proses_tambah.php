<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul      = $_POST['judul'];
    $kategori   = $_POST['kategori'];
    $organisasi = $_POST['organisasi'];
    $target     = $_POST['target'];
    $deadline   = $_POST['deadline'];
    $deskripsi  = $_POST['deskripsi'];
    $terkumpul  = 0;

    // Logika Upload Gambar
    $gambar     = $_FILES['gambar']['name'];
    $tmp_name   = $_FILES['gambar']['tmp_name'];
    
    // Rename gambar agar tidak duplikat (contoh: 12345_banjir.jpg)
    $gambar_baru = uniqid() . "_" . $gambar;
    $path        = "uploads/" . $gambar_baru;

    if (move_uploaded_file($tmp_name, $path)) {
        try {
            $sql = "INSERT INTO donasi (judul, kategori, organisasi, target, terkumpul, deadline, deskripsi, gambar) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$judul, $kategori, $organisasi, $target, $terkumpul, $deadline, $deskripsi, $gambar_baru]);

            // Redirect kembali ke admin dengan pesan sukses
            header("Location: admin.php?status=sukses");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Gagal mengupload gambar.";
    }
}
?>