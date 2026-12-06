<?php
require_once '../koneksi.php';
$judul_halaman = 'Dashboard';

$jml_produk     = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk"))['total'];
$jml_penjualan  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penjualan"))['total'];
$jml_keranjang  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesanan"))['total'];
$jml_pesan      = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesan_kontak"))['total'];
$jml_keunggulan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM keunggulan"))['total'];
$jml_lokasi     = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM lokasi"))['total'];

include 'sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="page-breadcrumb">Dashboard</div>
        <h1 class="page-heading">Halaman Utama Admin</h1>
    </div>
    <a href="../beranda.php" target="_blank" class="btn-teal-pill">
        <i class="bi bi-globe2"></i> BUKA WEBSITE UTAMA
    </a>
</div>

<!-- 2 KARTU SOROTAN UTAMA (SEPERTI BARIS ATAS GAMBAR REFERENSI) -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="modern-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start gap-3 mb-3">
                <div class="icon-square-lg grad-pink">
                    <i class="bi bi-bag-heart-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted fw-semibold"><?= $jml_produk ?> Menu Terdaftar • Tabel: produk</small>
                        <span class="badge rounded-pill bg-success-subtle text-success">Anggota 1</span>
                    </div>
                    <h4 class="fw-bold mt-1 mb-1">Kelola Produk & Menu</h4>
                    <p class="text-muted small mb-0">
                        Mengatur daftar menu makanan dan minuman dari Kedai Mbak E, Kantin Gudeg, dan Jajan di Teteh pada halaman <code>kategori.php</code>.
                    </p>
                </div>
            </div>
            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">Primary Key: <strong>id_produk</strong></small>
                <a href="produk.php" class="btn btn-sm btn-success rounded-pill px-3">Kelola Data <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="modern-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-start gap-3 mb-3">
                <div class="icon-square-lg grad-teal">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted fw-semibold"><?= $jml_penjualan ?> Transaksi • Tabel: penjualan</small>
                        <span class="badge rounded-pill bg-success-subtle text-success">Anggota 2</span>
                    </div>
                    <h4 class="fw-bold mt-1 mb-1">Kelola Data Penjualan</h4>
                    <p class="text-muted small mb-0">
                        Mengelola rekap produk terjual dan pendapatan bulanan yang ditampilkan pada statistik serta grafik di <code>beranda.php</code>.
                    </p>
                </div>
            </div>
            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">Primary Key: <strong>id_penjualan</strong></small>
                <a href="penjualan.php" class="btn btn-sm btn-success rounded-pill px-3">Kelola Data <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- GRID SEMUA MODUL ADMIN (SEPERTI BARIS BAWAH GAMBAR REFERENSI) -->
<h5 class="fw-bold mb-3 text-dark">Semua Halaman Pengelolaan Admin</h5>
<div class="row g-3">
<!-- ANGGOTA 3 -->
<div class="col-md-6 col-xl-3">
    <div class="modern-card p-3 h-100 d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-3 mb-2">
                <div class="icon-square-sm grad-coral">
                    <i class="bi bi-cart-check-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block"><?= $jml_keranjang ?> Pesanan • keranjang.php</small>
                    <h6 class="fw-bold mb-0">Keranjang (Pesanan)</h6>
                </div>
            </div>
            <p class="text-muted small mb-3">Kelola pesanan masuk pelanggan pada tabel <code>pesanan</code> (Anggota 3).</p>
        </div>
        <div class="pt-2 border-top d-flex justify-content-between align-items-center">
            <span class="badge bg-light text-dark border">PK: id_pesanan</span>
            <a href="keranjang.php" class="text-success fw-bold text-decoration-none small">Buka <i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
</div>
    <!-- ANGGOTA 4 -->
    <div class="col-md-6 col-xl-3">
        <div class="modern-card p-3 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="icon-square-sm grad-amber">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block"><?= $jml_pesan ?> Pesan • kontak.php</small>
                        <h6 class="fw-bold mb-0">Kelola Pesan</h6>
                    </div>
                </div>
                <p class="text-muted small mb-3">CRUD aspirasi pengunjung pada tabel <code>pesan_kontak</code> (Anggota 4).</p>
            </div>
            <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                <span class="badge bg-light text-dark border">PK: id_pesan</span>
                <a href="pesan.php" class="text-success fw-bold text-decoration-none small">Buka <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
    </div>

    <!-- ANGGOTA 5 -->
    <div class="col-md-6 col-xl-3">
        <div class="modern-card p-3 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="icon-square-sm grad-blue">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block"><?= $jml_keunggulan ?> Poin • tentangKami.php</small>
                        <h6 class="fw-bold mb-0">Kelola Keunggulan</h6>
                    </div>
                </div>
                <p class="text-muted small mb-3">CRUD kartu keunggulan pada tabel <code>keunggulan</code> (Anggota 5).</p>
            </div>
            <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                <span class="badge bg-light text-dark border">PK: id_keunggulan</span>
                <a href="keunggulan.php" class="text-success fw-bold text-decoration-none small">Buka <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
    </div>

    <!-- ANGGOTA 6 -->
    <div class="col-md-6 col-xl-3">
        <div class="modern-card p-3 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="icon-square-sm grad-purple">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block"><?= $jml_lokasi ?> Titik • lokasi.php</small>
                        <h6 class="fw-bold mb-0">Kelola Lokasi</h6>
                    </div>
                </div>
                <p class="text-muted small mb-3">CRUD alamat & jadwal gerai pada tabel <code>lokasi</code> (Anggota 6).</p>
            </div>
            <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                <span class="badge bg-light text-dark border">PK: id_lokasi</span>
                <a href="lokasi.php" class="text-success fw-bold text-decoration-none small">Buka <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer_admin.php'; ?>