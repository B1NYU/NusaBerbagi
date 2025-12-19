<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil Data Input
    $donasi_id     = $_POST['donasi_id'];
    $nama_donatur  = htmlspecialchars($_POST['nama_donatur']);
    $nomor_telepon = htmlspecialchars($_POST['nomor_telepon']);
    $alamat        = htmlspecialchars($_POST['alamat']);
    $jumlah        = (int) $_POST['jumlah'];
    
    // Ambil data asal halaman (default 'user' jika tidak ada)
    $asal          = isset($_POST['asal_halaman']) ? $_POST['asal_halaman'] : 'user'; 

    if ($jumlah < 1000) {
        echo "<script>alert('Minimal donasi Rp 1.000'); window.history.back();</script>";
        exit;
    }

    try {
        $conn->beginTransaction();

        // Simpan ke Tabel Riwayat (transaksi_donasi)
        $sql1 = "INSERT INTO donatur (donasi_id, nama_donatur, nomor_telepon, alamat, jumlah) VALUES (?, ?, ?, ?, ?)";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->execute([$donasi_id, $nama_donatur, $nomor_telepon, $alamat, $jumlah]);

        // Update Total Terkumpul di Tabel Utama (donasi)
        $sql2 = "UPDATE donasi SET terkumpul = IFNULL(terkumpul, 0) + ? WHERE id = ?";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->execute([$jumlah, $donasi_id]);

        // Simpan Perubahan
        $conn->commit();

        // Redirect Sesuai Asal Halaman
        header("Location: detail-donasi.php?id=$donasi_id&status=berhasil&from=$asal");
        exit;

    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: admin.php");
}
?>