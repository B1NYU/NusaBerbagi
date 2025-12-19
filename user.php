<?php
include 'koneksi.php';

// FUNGSI BANTUAN
function hitungSisaHari($deadline) {
    $now = new DateTime();
    $end = new DateTime($deadline);
    if ($now > $end) return "Selesai";
    return $end->diff($now)->days . " hari lagi";
}

function hitungPersen($terkumpul, $target) {
    if ($target <= 0) return 0;
    $persen = ($terkumpul / $target) * 100;
    if ($persen > 100) return 100;
    return number_format($persen, 1, '.', '');
}

// AMBIL DATA DARI DATABASE
try {
    $stmt = $conn->query("SELECT * FROM donasi ORDER BY id DESC");
    $semua_donasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $list_kategori = [
        'bencana_alam' => 'Bencana Alam',
        'kesehatan'    => 'Medis & Kesehatan',
        'pendidikan'   => 'Pendidikan',
        'balita_sakit' => 'Balita & Anak Sakit',
        'lingkungan'   => 'Lingkungan & Alam'
    ];

    // KELOMPOKKAN DATA
    $donasi_grouped = [];
    foreach ($semua_donasi as $row) {
        $kategori = $row['kategori'];
        $donasi_grouped[$kategori][] = $row;
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaBerbagi - Platform Donasi Terpercaya</title>
    
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <header>
        <div class="header-bg-wrapper">
            <img src="image/bayang.png" class="header-wave-bg" alt="bg">
            
            <h1>Selamat Datang, #OrangBaik</h1>
            <h2>NusaBerbagi</h2>

            <img src="image/orang.png" alt="Ilustrasi" class="header-illus illus-left">
            <img src="image/tangan.png" alt="Ilustrasi" class="header-illus illus-right">
        </div> 
        
        <div class="hero-card">
            <h3>Mari Berbagi Kebahagiaan</h3>
            <p>
                "Harta tidak akan berkurang dengan sedekah. Dan tidaklah Allah menambah kepada seorang hamba yang pemaaf melainkan kemuliaan."
            </p>
            <a href="#mulai-donasi" class="btn-edit" style="background-color: #00ADEF; color: white; text-decoration:none;">
                <i class="fa-solid fa-heart"></i> Mulai Donasi
            </a>
        </div>
        <a href="login.php" onclick="return confirm('Kembali ke login?')" style="position: absolute; top: 20px; right: 250px; background: white; padding: 8px 15px; border-radius: 20px; text-decoration: none; color: #d32f2f; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <i class="fa-solid fa-right-from-bracket"></i> Kembali
        </a>
    </header>

    <main class="container" id="mulai-donasi">
        
        <section class="category-section">
            <div class="category-title">Mau bantu siapa hari ini?</div>
            
            <div class="category-icons">
                <div class="cat-pill modal-trigger" data-kategori="bencana_alam"><i class="fa-solid fa-house-chimney-crack"></i> Bencana Alam</div> 
                <div class="cat-pill modal-trigger" data-kategori="kesehatan"><i class="fa-solid fa-bed-pulse"></i> Medis & Kesehatan</div> 
                <div class="cat-pill modal-trigger" data-kategori="pendidikan"><i class="fa-solid fa-calendar-days"></i> Pendidikan</div> 
                <div style="width: 100%; height: 0;"></div> 
                <div class="cat-pill modal-trigger" data-kategori="balita_sakit"><i class="fa-solid fa-baby"></i> Balita Sakit</div> 
                <div class="cat-pill modal-trigger" data-kategori="lingkungan"><i class="fa-solid fa-seedling"></i> Lingkungan</div> 
            </div>
        </section>

        <?php foreach ($list_kategori as $kode_kategori => $judul_kategori): ?>
            
            <?php if (!empty($donasi_grouped[$kode_kategori])): ?>
                
                <section class="section-block" id="<?= $kode_kategori ?>">
                    <div style="margin-bottom: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; display: flex; align-items: center; justify-content: space-between;">
                        <h3 class="section-title" style="margin-bottom: 0;">
                            <?= $judul_kategori ?>
                        </h3>
                    </div>
                    
                    <div class="card-grid">
                        <?php foreach ($donasi_grouped[$kode_kategori] as $row): 
                            $persen = hitungPersen($row['terkumpul'], $row['target']);
                            $sisa   = hitungSisaHari($row['deadline']);
                            $gambar = "uploads/" . $row['gambar'];
                            if (!file_exists($gambar) || empty($row['gambar'])) {
                                $gambar = "https://placehold.co/600x400/eee/999?text=No+Image";
                            }
                        ?>

                        <div class="card">
                            <a href="detail-donasi.php?id=<?= $row['id'] ?>&from=user" class="card-link">
                                <div class="card-image-wrapper">
                                    <span class="badge-days"><?= $sisa ?></span>
                                    
                                    <img src="<?= $gambar ?>" alt="Gambar Donasi">
                                </div>
                                
                                <div class="card-content">
                                    <div class="org-name">
                                        <?= htmlspecialchars($row['organisasi']) ?> 
                                        <span class="verified-icon">✔</span>
                                    </div>
                                    <h4 class="card-title-text"><?= htmlspecialchars($row['judul']) ?></h4>
                                    
                                    <div class="donation-info">
                                        <div class="donation-text">
                                            Terkumpul <span class="donation-amount">Rp<?= number_format($row['terkumpul'], 0, ',', '.') ?></span>
                                        </div>
                                        
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?= $persen ?>%;"></div>
                                        </div>
                                        
                                        <div style="font-size: 0.75rem; color: #aaa; text-align: right; margin-top: 5px;">
                                            <?= str_replace('.', ',', $persen) ?>% Terpenuhi
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <?php endforeach; ?>
                    </div>
                </section>

            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (empty($semua_donasi)): ?>
            <div style="text-align: center; padding: 60px; color: #777;">
                <i class="fa-solid fa-heart-crack" style="font-size: 3rem; margin-bottom: 15px; color: #ddd;"></i>
                <p>Belum ada kampanye donasi yang aktif saat ini.</p>
            </div>
        <?php endif; ?>

    </main>

    <footer>
        <div class="footer-info">
            <p>Berdiri sejak 2025, NusaBerbagi memiliki izin Pengumpulan Uang dan Barang dari Kemensos.</p>
            <p>NusaBerbagi rutin diaudit dengan status Wajar Tanpa Pengecualian (WTP).</p>
            <br>
            <p style="font-weight: bold; color: #555;">Tentang NusaBerbagi</p>
        </div>

        <div class="social-icons">
            <div class="social-circle"><i class="fa-brands fa-instagram"></i></div>
            <div class="social-circle"><i class="fa-brands fa-facebook-f"></i></div>
            <div class="social-circle"><i class="fa-brands fa-x-twitter"></i></div>
            <div class="social-circle"><i class="fa-brands fa-youtube"></i></div>
        </div>

        <div class="copyright">
            Copyright © 2025 NusaBerbagi. All Rights Reserved
        </div>
    </footer>

    <script>
        // Logika agar saat klik kategori, halaman scroll ke section terkait
        const triggers = document.querySelectorAll('.modal-trigger');
        triggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                // Kita ubah fungsi modal trigger menjadi scroll trigger untuk user
                const kat = this.getAttribute('data-kategori');
                const section = document.getElementById(kat);
                if(section) {
                    section.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>

</body>
</html>