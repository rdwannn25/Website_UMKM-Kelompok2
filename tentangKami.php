<?php
require_once 'koneksi.php';
$daftar_keunggulan = mysqli_query($koneksi, "SELECT * FROM keunggulan ORDER BY id_keunggulan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Kantin Sehati</title>
    <link rel="stylesheet" href="Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/css/bootstrap-icons.min.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; color: #343a40; line-height: 1.7; }
        .hero { background: linear-gradient(135deg, #e8f5ee, #f8f9fa); padding: 64px 0; }
        .hero h1 { font-weight: bold; color: #198754; }
        .hero-image { width: 100%; max-height: 300px; object-fit: cover; border-radius: 1rem; }
        .section-title { font-weight: bold; color: #183b2b; margin-bottom: 1.5rem; }
        .about-card { background-color: #fff; border: 1px solid #e5eee8; padding: 2rem; border-radius: 1rem; height: 100%; }
        .about-card i { font-size: 2.5rem; color: #198754; }
        .about-image { width: 100%; height: 360px; object-fit: cover; border-radius: 1rem; }
        .vision { background-color: #e8f5ee; padding: 2.5rem; border-radius: 1rem; }
    </style>
</head>
<body>
    <div id="header-container"></div>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1>Kantin Sehati</h1>
                    <p class="mt-3">Selamat datang di Kantin Sehati. Kami hadir untuk menyediakan berbagai pilihan makanan dan minuman yang sehat, bergizi, dan lezat untuk mendukung pola hidup sehat.</p>
                    <a href="kategori.php" class="btn btn-success mt-2">Lihat Menu</a>
                </div>
                <div class="col-md-5 text-center mt-4 mt-md-0">
                    <img src="kedaiestehpoci.jpeg" class="hero-image" alt="Kantin Sehati">
                </div>
            </div>
        </div>
    </section>

    <section class="container my-5">
        <h2 class="section-title text-center">Siapa Kami?</h2>
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <img src="kedaiteteh.jpeg" class="about-image" alt="Kedai mitra">
            </div>
            <div class="col-md-6">
                <h3 class="text-success fw-bold">Kantin Sehati</h3>
                <p>Kantin Sehati merupakan website yang menyediakan informasi mengenai berbagai pilihan makanan dan minuman sehat di lingkungan kampus UKRI.</p>
            </div>
        </div>
    </section>

    <section class="container my-5">
        <h2 class="section-title text-center">Mengapa Memilih Kantin Sehati?</h2>
        <div class="row g-4">
            <?php while ($k = mysqli_fetch_assoc($daftar_keunggulan)): ?>
                <div class="col-md-4">
                    <div class="about-card text-center shadow-sm">
                        <i class="bi <?= htmlspecialchars($k['ikon']) ?>"></i>
                        <h3 class="h5 fw-bold mt-3"><?= htmlspecialchars($k['judul']) ?></h3>
                        <p class="mb-0"><?= htmlspecialchars($k['deskripsi']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <div id="footer-container"></div>
    <script src="Asset/js/bootstrap.bundle.min.js"></script>
    <script>
        fetch("header.html").then(r => r.text()).then(d => document.getElementById("header-container").innerHTML = d);
        fetch("footer.html").then(r => r.text()).then(d => document.getElementById("footer-container").innerHTML = d);
    </script>
</body>
</html>