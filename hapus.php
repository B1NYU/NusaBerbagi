<?php
include 'koneksi.php';

// Pastikan ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Ambil nama gambar dulu sebelum data dihapus
        $stmt = $conn->prepare("SELECT gambar FROM donasi WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Hapus file fisik gambar jika ada
        if ($row && !empty($row['gambar'])) {
            $path_gambar = "uploads/" . $row['gambar'];
            if (file_exists($path_gambar)) {
                unlink($path_gambar);
            }
        }

        // Hapus data dari database
        $deleteStmt = $conn->prepare("DELETE FROM donasi WHERE id = ?");
        $deleteStmt->execute([$id]);

        // Redirect kembali ke admin
        header("Location: admin.php?status=hapus_sukses");

    } catch (PDOException $e) {
        echo "Gagal menghapus data: " . $e->getMessage();
    }
} else {
    // Jika tidak ada ID, kembalikan ke admin
    header("Location: admin.php");
}
?>