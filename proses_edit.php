<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $id         = $_POST['id'];
    $judul      = $_POST['judul'];
    $kategori   = $_POST['kategori'];
    $organisasi = $_POST['organisasi'];
    $target     = $_POST['target'];
    $deadline   = $_POST['deadline'];
    $deskripsi  = $_POST['deskripsi'];

    // Cek apakah user mengupload gambar baru
    if ($_FILES['gambar']['error'] === 4) {
        
        try {
            $sql = "UPDATE donasi SET 
                        judul = ?, 
                        kategori = ?, 
                        organisasi = ?, 
                        target = ?, 
                        deadline = ?, 
                        deskripsi = ? 
                    WHERE id = ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([$judul, $kategori, $organisasi, $target, $deadline, $deskripsi, $id]);

            header("Location: admin.php?status=edit_sukses");
        } catch (PDOException $e) {
            echo "Error Update Data: " . $e->getMessage();
        }

    } else {

        // GANTI GAMBAR BARU
        // Hapus gambar lama
        try {
            $stmt = $conn->prepare("SELECT gambar FROM donasi WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Cek jika file ada di folder uploads, lalu hapus
            if ($data && file_exists("uploads/" . $data['gambar'])) {
                unlink("uploads/" . $data['gambar']);
            }
        } catch (PDOException $e) {
        }

        // Upload gambar baru
        $gambar_nama = $_FILES['gambar']['name'];
        $gambar_tmp  = $_FILES['gambar']['tmp_name'];
        
        // Rename agar unik
        $gambar_baru = uniqid() . "_" . $gambar_nama;
        $path        = "uploads/" . $gambar_baru;

        if (move_uploaded_file($gambar_tmp, $path)) {
            try {
                $sql = "UPDATE donasi SET 
                            judul = ?, 
                            kategori = ?, 
                            organisasi = ?, 
                            target = ?, 
                            deadline = ?, 
                            deskripsi = ?, 
                            gambar = ? 
                        WHERE id = ?";
                
                $stmt = $conn->prepare($sql);
                $stmt->execute([$judul, $kategori, $organisasi, $target, $deadline, $deskripsi, $gambar_baru, $id]);

                header("Location: admin.php?status=edit_sukses");
            } catch (PDOException $e) {
                echo "Error Update Data & Gambar: " . $e->getMessage();
            }
        } else {
            echo "Gagal mengupload gambar baru.";
        }
    }
} else {
    header("Location: admin.php");
}
?>