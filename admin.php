<?php
session_start();

// Cek apakah user sudah login dan role nya admin
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?pesan=Silakan login sebagai Admin");
    exit;
}

include 'koneksi.php';

// FUNGSI BANTUAN
function hitungSisaHari($deadline)
{
    $now = new DateTime();
    $end = new DateTime($deadline);
    if ($now > $end) return "Selesai";
    return $end->diff($now)->days . " hari lagi";
}

// Fungsi Hitung Persen
function hitungPersen($terkumpul, $target)
{
    if ($target <= 0) return 0;
    $persen = ($terkumpul / $target) * 100;
    if ($persen > 100) return 100;
    return number_format($persen, 1, '.', '');
}

// AMBIL DATA DARI DATABASE
try {
    $stmt = $conn->query("SELECT * FROM donasi ORDER BY id DESC");
    $semua_donasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // KONFIGURASI KATEGORI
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
    <title>NusaBerbagi - Admin Dashboard</title>

    <link rel="stylesheet" href="home.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <header>
        <div class="header-bg-wrapper">
            <img src="image/bayang.png" class="header-wave-bg" alt="bg">

            <h1>Selamat Datang, Admin!</h1>
            <h2>NusaBerbagi</h2>

            <img src="image/orang.png" alt="Ilustrasi Kiri" class="header-illus illus-left">
            <img src="image/tangan.png" alt="Ilustrasi Kanan" class="header-illus illus-right">
        </div>

        <div class="hero-card">
            <h3>Satu Kebaikan, Sejuta Harapan</h3>
            <p>
                "Kepedulian kita adalah kekuatan bagi mereka yang membutuhkan.
                Mari bersama wujudkan perubahan nyata, karena berbagi tak akan pernah membuat kita merugi."
            </p>
        </div>
        <a href="logout.php" onclick="return confirm('Keluar dari Admin?')" style="position: absolute; top: 20px; right: 250px; background: white; padding: 8px 15px; border-radius: 20px; text-decoration: none; color: #d32f2f; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </header>

    <main class="container">

        <section class="category-section">
            <div class="category-title">Pilih Kategori</div>

            <div class="category-icons">
                <div class="cat-pill modal-trigger" data-kategori="bencana_alam">
                    <i class="fa-solid fa-house-chimney-crack"></i> Bencana Alam
                </div>
                <div class="cat-pill modal-trigger" data-kategori="kesehatan">
                    <i class="fa-solid fa-bed-pulse"></i> Medis & Kesehatan
                </div>
                <div class="cat-pill modal-trigger" data-kategori="pendidikan">
                    <i class="fa-solid fa-calendar-days"></i> Pendidikan
                </div>

                <div style="width: 100%; height: 0;"></div>

                <div class="cat-pill modal-trigger" data-kategori="balita_sakit">
                    <i class="fa-solid fa-baby"></i> Balita & Anak Sakit
                </div>
                <div class="cat-pill modal-trigger" data-kategori="lingkungan">
                    <i class="fa-solid fa-seedling"></i> Lingkungan
                </div>
            </div>
        </section>

        <?php foreach ($list_kategori as $kode_kategori => $judul_kategori): ?>

            <?php if (!empty($donasi_grouped[$kode_kategori])): ?>

                <section class="section-block">
                    <div style="margin-bottom: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; display: flex; align-items: center; justify-content: space-between;">
                        <h3 class="section-title" style="margin-bottom: 0;">
                            <?= $judul_kategori ?>
                        </h3>
                        <small style="color: #888; background: #eee; padding: 2px 10px; border-radius: 10px;">
                            <?= count($donasi_grouped[$kode_kategori]) ?> Kampanye
                        </small>
                    </div>

                    <div class="card-grid">
                        <?php foreach ($donasi_grouped[$kode_kategori] as $row):
                            // Hitung Data Tampilan
                            $persen = hitungPersen($row['terkumpul'], $row['target']);
                            $sisa   = hitungSisaHari($row['deadline']);

                            // Cek Gambar
                            $gambar = "uploads/" . $row['gambar'];
                            if (!file_exists($gambar) || empty($row['gambar'])) {
                                $gambar = "https://placehold.co/600x400/eee/999?text=No+Image";
                            }
                        ?>

                            <div class="card">
                                <div class="card-image-wrapper">
                                    <span class="badge-days"><?= $sisa ?></span>

                                    <div class="action-menu">
                                        <button class="menu-btn" onclick="toggleMenu(event, this)">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                        <div class="menu-dropdown">
                                            <a href="#" class="menu-item edit"
                                                onclick="openEditModal(this)"
                                                data-id="<?= $row['id'] ?>"
                                                data-judul="<?= htmlspecialchars($row['judul']) ?>"
                                                data-kategori="<?= htmlspecialchars($row['kategori']) ?>"
                                                data-organisasi="<?= htmlspecialchars($row['organisasi']) ?>"
                                                data-target="<?= $row['target'] ?>"
                                                data-deadline="<?= $row['deadline'] ?>"
                                                data-deskripsi="<?= htmlspecialchars($row['deskripsi']) ?>">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>

                                            <a href="hapus.php?id=<?= $row['id'] ?>" class="menu-item delete" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </div>

                                    <img src="<?= $gambar ?>" alt="Gambar Donasi">
                                </div>

                                <a href="detail-donasi.php?id=<?= $row['id'] ?>" class="card-content-link">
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
                <i class="fa-solid fa-box-open" style="font-size: 3rem; margin-bottom: 15px; color: #ddd;"></i>
                <p>Belum ada data donasi. Silakan buat kampanye baru!</p>
            </div>
        <?php endif; ?>

    </main>

    <div id="modalOverlay" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h3 class="form-title">
                <i class="fas fa-plus-circle" style="color: #0095ff; margin-right: 10px;"></i>
                Tambah Donasi Baru
            </h3>

            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Judul Kampanye</label>
                    <input type="text" name="judul" class="form-control" required placeholder="Judul donasi...">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select id="selectKategori" name="kategori" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="bencana_alam">Bencana Alam</option>
                            <option value="balita_sakit">Balita & Anak Sakit</option>
                            <option value="kesehatan">Bantuan Medis</option>
                            <option value="pendidikan">Pendidikan</option>
                            <option value="lingkungan">Lingkungan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Organisasi</label>
                        <input type="text" name="organisasi" class="form-control" required placeholder="Nama penggalang...">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Target (Rp)</label>
                        <input type="number" name="target" class="form-control" required placeholder="Contoh: 5000000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Batas Waktu</label>
                        <input type="date" name="deadline" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi lengkap..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="gambar" class="form-control">
                </div>
                <button type="submit" class="btn-submit">Terbitkan</button>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn" onclick="closeEditModal()">&times;</span>
            <h3 class="form-title">
                <i class="fas fa-pen-to-square" style="color: #ffc107; margin-right: 10px;"></i>
                Edit Data Donasi
            </h3>

            <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_id">

                <div class="form-group">
                    <label class="form-label">Judul Kampanye</label>
                    <input type="text" name="judul" id="edit_judul" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" id="edit_kategori" class="form-control" required>
                            <option value="bencana_alam">Bencana Alam</option>
                            <option value="balita_sakit">Balita & Anak Sakit</option>
                            <option value="kesehatan">Bantuan Medis</option>
                            <option value="pendidikan">Pendidikan</option>
                            <option value="lingkungan">Lingkungan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Organisasi</label>
                        <input type="text" name="organisasi" id="edit_organisasi" class="form-control" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Target (Rp)</label>
                        <input type="number" name="target" id="edit_target" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Batas Waktu</label>
                        <input type="date" name="deadline" id="edit_deadline" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                    <small style="color: #888;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>

                <button type="submit" class="btn-submit" style="background-color: #ffc107; color: #333;">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        // MODAL TAMBAH LOGIC
        const modal = document.getElementById('modalOverlay');
        const triggers = document.querySelectorAll('.modal-trigger');
        const selectKategori = document.getElementById('selectKategori');

        triggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                const kategoriDipilih = this.getAttribute('data-kategori');
                if (kategoriDipilih) {
                    selectKategori.value = kategoriDipilih;
                }
                modal.style.display = 'flex';
                setTimeout(() => {
                    modal.classList.add('active');
                }, 10);
            });
        });

        function closeModal() {
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        // TOGGLE MENU TITIK TIGA
        function toggleMenu(event, button) {
            event.preventDefault();
            event.stopPropagation();
            const dropdown = button.nextElementSibling;

            document.querySelectorAll('.menu-dropdown').forEach(menu => {
                if (menu !== dropdown) menu.classList.remove('active');
            });
            dropdown.classList.toggle('active');
        }

        // KLIK DI LUAR UNTUK MENUTUP
        window.addEventListener('click', function(e) {
            if (e.target == modal) closeModal();

            const modalEdit = document.getElementById('modalEdit');
            if (e.target == modalEdit) closeEditModal();

            if (!e.target.closest('.action-menu')) {
                document.querySelectorAll('.menu-dropdown').forEach(menu => {
                    menu.classList.remove('active');
                });
            }
        });

        // MODAL EDIT LOGIC
        const modalEdit = document.getElementById('modalEdit');

        function openEditModal(el) {
            document.getElementById('edit_id').value = el.getAttribute('data-id');
            document.getElementById('edit_judul').value = el.getAttribute('data-judul');
            document.getElementById('edit_kategori').value = el.getAttribute('data-kategori');
            document.getElementById('edit_organisasi').value = el.getAttribute('data-organisasi');
            document.getElementById('edit_target').value = el.getAttribute('data-target');
            document.getElementById('edit_deadline').value = el.getAttribute('data-deadline');
            document.getElementById('edit_deskripsi').value = el.getAttribute('data-deskripsi');

            modalEdit.style.display = 'flex';
            setTimeout(() => {
                modalEdit.classList.add('active');
            }, 10);

            document.querySelectorAll('.menu-dropdown').forEach(menu => {
                menu.classList.remove('active');
            });
        }

        function closeEditModal() {
            modalEdit.classList.remove('active');
            setTimeout(() => {
                modalEdit.style.display = 'none';
            }, 300);
        }
    </script>

</body>

</html>