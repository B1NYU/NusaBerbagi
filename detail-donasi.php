<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = $_GET['id'];

// LOGIKA TOMBOL KEMBALI
$asal = isset($_GET['from']) ? $_GET['from'] : 'admin';

// Tentukan tujuan tombol kembali
if ($asal == 'user') {
    $link_kembali = 'user.php';
    $label_kembali = 'Kembali ke Beranda';
} else {
    $link_kembali = 'admin.php';
    $label_kembali = 'Kembali ke Dashboard';
}

// AMBIL DATA DONASI UTAMA
try {
    $stmt = $conn->prepare("SELECT * FROM donasi WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika ID tidak ditemukan di database
    if (!$data) {
        echo "Data donasi tidak ditemukan!";
        exit;
    }

    // AMBIL DATA RIWAYAT DONATUR (JOIN tabel transaksi)
    $stmt_donatur = $conn->prepare("SELECT * FROM donatur WHERE donasi_id = ? ORDER BY id DESC");
    $stmt_donatur->execute([$id]);
    $list_donatur = $stmt_donatur->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// HITUNG-HITUNGAN TAMPILAN
$persen = 0;
if ($data['target'] > 0) {
    $persen = round(($data['terkumpul'] / $data['target']) * 100);
}
if ($persen > 100) $persen = 100;

// Hitung Sisa Hari
$now = new DateTime();
$end = new DateTime($data['deadline']);
$sisa_hari_text = "";

if ($now > $end) {
    $sisa_hari_text = "Selesai";
} else {
    $diff = $now->diff($end);
    $sisa_hari_text = $diff->days . " Hari Lagi";
}

// Cek Gambar (Fallback jika gambar rusak/hilang)
$gambar_path = "uploads/" . $data['gambar'];
if (!file_exists($gambar_path) || empty($data['gambar'])) {
    $gambar_path = "https://placehold.co/800x400/eee/999?text=No+Image";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Donasi - <?= htmlspecialchars($data['judul']) ?></title>
    
    <link rel="stylesheet" href="home.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .detail-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            min-height: 100vh;
        }

        .hero-image-wrapper {
            width: 100%;
            height: 400px;
            position: relative;
            overflow: hidden;
        }
        .hero-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-back {
            position: absolute;
            top: 20px; left: 20px;
            background-color: rgba(255,255,255,0.9);
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .btn-back:hover { transform: scale(1.05); }

        .content-wrapper { padding: 30px; }

        .campaign-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #222;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .money-info { margin-bottom: 15px; position: relative; }
        .current-amount {
            display: block; font-size: 2rem; font-weight: 800; color: #00ADEF;
        }
        .target-text { font-size: 0.95rem; color: #666; font-weight: 600; }
        .days-left-badge {
            position: absolute; right: 0; bottom: 5px;
            font-weight: bold; color: #666; font-size: 0.9rem;
            background: #f0f0f0; padding: 5px 10px; border-radius: 10px;
        }

        .big-progress-bar {
            width: 100%; height: 12px;
            background-color: #eee; border-radius: 10px;
            overflow: hidden; margin-bottom: 25px;
        }
        .big-progress-fill {
            height: 100%; background-color: #00ADEF; border-radius: 10px;
            transition: width 1s ease-in-out;
        }

        .btn-donate-now {
            display: flex; justify-content: center; align-items: center; gap: 10px;
            width: 100%;
            background-color: #ff4757;
            color: white;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
            transition: all 0.2s;
            margin-bottom: 30px;
        }
        .btn-donate-now:hover {
            background-color: #ff6b81; transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 71, 87, 0.4);
        }

        .stats-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
            padding: 25px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee;
            margin-bottom: 30px;
        }
        .stat-item { display: flex; align-items: center; gap: 15px; }
        .stat-icon { font-size: 2rem; color: #333; width: 40px; text-align: center; }
        .stat-text strong { display: block; font-size: 1.1rem; color: #333; }
        .stat-text span { font-size: 0.85rem; color: #777; }

        .section-heading { font-size: 1.3rem; font-weight: 700; margin-bottom: 15px; color: #222; }
        .description-text { color: #555; line-height: 1.8; text-align: justify; margin-bottom: 40px; }

        .donor-list { list-style: none; padding: 0; }
        .donor-item {
            display: flex; align-items: center; gap: 15px;
            padding: 15px 0; border-bottom: 1px solid #f9f9f9;
        }
        .donor-avatar {
            width: 50px; height: 50px; background-color: #E3F2FD;
            border-radius: 50%; display: flex; justify-content: center; align-items: center;
            color: #00ADEF; font-size: 1.2rem; flex-shrink: 0;
        }
        .donor-info h5 { font-size: 1rem; margin-bottom: 4px; color: #333; }
        .donor-amount { display: block; font-weight: 600; color: #00ADEF; }
        .time-ago { font-size: 0.75rem; color: #999; }

        @media (max-width: 600px) {
            .hero-image-wrapper { height: 250px; }
            .current-amount { font-size: 1.6rem; }
            .stats-grid { grid-template-columns: 1fr; gap: 20px; }
        }
    </style>
</head>
<body>

    <main class="detail-container">
        
        <div class="hero-image-wrapper">
            <a href="<?= $link_kembali ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> <?= $label_kembali ?>
            </a>
            <img src="<?= $gambar_path ?>" alt="Foto Donasi">
        </div>

        <div class="content-wrapper">

            <div style="margin-bottom: 10px;">
                <span style="background: #E3F2FD; color: #00ADEF; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">
                    <?= htmlspecialchars($data['kategori']) ?>
                </span>
            </div>

            <h1 class="campaign-title"><?= htmlspecialchars($data['judul']) ?></h1>
            
            <div class="money-info">
                <span class="current-amount">Rp<?= number_format($data['terkumpul'], 0, ',', '.') ?></span>
                <span class="target-text">Terkumpul dari Rp<?= number_format($data['target'], 0, ',', '.') ?></span>
                <span class="days-left-badge">
                    <i class="fa-regular fa-clock"></i> <?= $sisa_hari_text ?>
                </span>
            </div>

            <div class="big-progress-bar">
                <div class="big-progress-fill" style="width: <?= $persen ?>%;"></div>
            </div>

            <button class="btn-donate-now" onclick="openDonateModal()">
                <i class="fas fa-heart"></i> DONASI SEKARANG
            </button>

            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-people-group"></i></div>
                    <div class="stat-text">
                        <strong><?= count($list_donatur) ?></strong>
                        <span>Donatur</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-building-ngo"></i></div>
                    <div class="stat-text">
                        <strong><?= htmlspecialchars($data['organisasi']) ?></strong>
                        <span>Penyelenggara</span>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="stat-text">
                        <strong>Terverifikasi</strong>
                        <span>Legalitas</span>
                    </div>
                </div>
            </div>

            <section class="section-block">
                <h3 class="section-heading">Cerita Penggalangan Dana</h3>
                <div class="description-text">
                    <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
                </div>
            </section>

            <section class="section-block">
                <h3 class="section-heading">Donatur Terbaru (<?= count($list_donatur) ?>)</h3>
                
                <ul class="donor-list">
                    <?php if (count($list_donatur) > 0): ?>
                        <?php foreach ($list_donatur as $d): ?>
                            <li class="donor-item">
                                <div class="donor-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="donor-info">
                                    <h5><?= htmlspecialchars($d['nama_donatur']) ?></h5>
                                    <span class="donor-amount">
                                        Berdonasi sebesar Rp<?= number_format($d['jumlah'], 0, ',', '.') ?>
                                    </span>
                                    <span class="time-ago">
                                        <?= date('d M Y, H:i', strtotime($d['tanggal'])) ?>
                                    </span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 10px; color: #777;">
                            <i class="fa-solid fa-hand-holding-heart" style="font-size: 2rem; margin-bottom: 10px;"></i>
                            <p>Belum ada donatur. Jadilah orang baik pertama!</p>
                        </div>
                    <?php endif; ?>
                </ul>
            </section>

        </div> 
    </main>

    <div id="modalDonate" class="modal-overlay">
        <div class="modal-content" style="max-width: 450px;">
            <span class="close-btn" onclick="closeDonateModal()">&times;</span>
            
            <h3 class="form-title" style="text-align: center; border-bottom: none;">
                <i class="fas fa-hand-holding-dollar" style="color: #ff4757; margin-bottom: 10px; font-size: 2rem; display: block;"></i>
                Masukkan Nominal Donasi
            </h3>
            
            <form action="proses_donasi.php" method="POST">
                <input type="hidden" name="donasi_id" value="<?= $id ?>">
                <input type="hidden" name="asal_halaman" value="<?= $asal ?>">

                <div class="form-group">
                    <label class="form-label">Nominal Donasi (Rp)</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 50000" min="1000" required style="font-size: 1.2rem; font-weight: bold; color: #00ADEF;">
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_donatur" class="form-control" placeholder="Nama Anda" required>
                </div>

                <div class="form-group">
                    <label class="form-label">No. Telepon / WhatsApp</label>
                    <input type="text" name="nomor_telepon" class="form-control" placeholder="Contoh: 08123456789" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Kota atau Alamat lengkap..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Doa / Dukungan (Opsional)</label>
                    <textarea name="doa" class="form-control" rows="2" placeholder="Tulis doa untuk mereka..."></textarea>
                </div>

                <button type="submit" class="btn-submit" style="background-color: #ff4757; margin-top: 20px;">
                    Lanjut Pembayaran <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        const modalDonate = document.getElementById('modalDonate');

        // Buka Modal
        function openDonateModal() {
            modalDonate.style.display = 'flex';
            setTimeout(() => { modalDonate.classList.add('active'); }, 10);
        }

        // Tutup Modal
        function closeDonateModal() {
            modalDonate.classList.remove('active');
            setTimeout(() => { modalDonate.style.display = 'none'; }, 300);
        }

        // Tutup jika klik di luar area putih
        window.onclick = function(event) {
            if (event.target == modalDonate) {
                closeDonateModal();
            }
        }
    </script>

</body>
</html>