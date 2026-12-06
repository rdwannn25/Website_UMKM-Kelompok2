<?php
require_once 'koneksi.php';

$query_produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk ASC");
$semua_produk = [];
while ($row = mysqli_fetch_assoc($query_produk)) {
    $semua_produk[] = $row;
}

$jml_keranjang_awal = (int) (mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(qty), 0) AS total FROM keranjang"))['total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Digital Hub - Kategori</title>

    <!-- Bootstrap CSS Lokal Versi 5.3.3 -->
    <link rel="stylesheet" href="Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/css/bootstrap-icons.min.css">

    <!-- Highcharts Lokal Versi 12.4.0 -->
    <script src="Asset/js/highcharts.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: bold;
            color: #198754;
        }

        .nav-link {
            color: #333;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #198754;
        }

        .hero {
            background-color: #e8f5ee;
            padding: 65px 0;
        }

        .hero h1 {
            font-weight: bold;
            color: #198754;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 25px;
        }

        .kategori-card {
            border: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .kategori-card:hover,
        .produk-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        }

        .kategori-card i {
            color: #198754;
        }

        .produk-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s;
        }

        .produk-card img {
            height: 190px;
            object-fit: cover;
        }

        .harga {
            color: #198754;
            font-weight: bold;
            font-size: 18px;
        }

        .btn-primary {
            --bs-btn-bg: #198754;
            --bs-btn-border-color: #198754;
            --bs-btn-hover-bg: #146c43;
            --bs-btn-hover-border-color: #146c43;
        }

        .btn-outline-primary {
            --bs-btn-color: #198754;
            --bs-btn-border-color: #198754;
            --bs-btn-hover-bg: #198754;
            --bs-btn-hover-border-color: #198754;
        }

        footer {
            background-color: #198754;
            color: white;
            padding: 30px 0;
        }

        footer a {
            color: white;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .locations {
            padding: 48px 0;
            background-color: #f3faf5;
        }

        .location-details {
            max-width: 640px;
            margin: 0 auto;
            text-align: center;
        }

        .location-details h2 {
            margin-bottom: 10px;
            color: #183b2b;
            font-weight: 700;
        }

        .location-details p {
            margin-bottom: 0;
            color: #66736b;
            line-height: 1.5;
        }

        .location-button {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 1030;
            display: flex;
            width: 56px;
            height: 56px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #198754;
            color: white;
            font-size: 24px;
            text-decoration: none;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.25);
            transition: background-color 0.2s, transform 0.2s;
        }

        .location-button:hover {
            background-color: #146c43;
            color: white;
            transform: translateY(-2px);
        }

        .location-button:focus-visible {
            outline: 3px solid #a3cfbb;
            outline-offset: 3px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div id="header-container"></div>

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1>Kategori Produk KantinSehati</h1>
                    <p class="mt-3">
                        Temukan berbagai produk unggulan dari pelaku UMKM lokal.
                        Dukung produk dalam negeri dan kembangkan usaha lokal bersama kami.
                    </p>
                </div>

                <div class="col-md-5 text-center mt-4 mt-md-0">
                    <img
                        id="gambarHeroKategori"
                        src="kedaigeprek.jpeg"
                        class="img-fluid rounded"
                        alt="Produk UMKM lokal">
                </div>
            </div>
        </div>
    </section>

    <main class="container my-5">

        <!-- KATEGORI UTAMA -->
        <h3 class="section-title">Pilih Kategori</h3>

        <div class="row g-3 mb-5" id="bagianKategori">

            <div class="col-md-4">
                <div class="card kategori-card shadow-sm p-4 text-center h-100">
                    <i class="bi bi-shop fs-1"></i>
                    <h5 class="mt-2">Kedai Mbak E</h5>
                    <p class="text-muted mb-0">Pilihan menu dari Kedai Mbak E.</p>
                    <button class="btn btn-outline-primary mt-3"
                        onclick="bukaKategori('kedai-mbak-e', 'Kedai Mbak E')">
                        Lihat Produk
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card kategori-card shadow-sm p-4 text-center h-100">
                    <i class="bi bi-shop fs-1"></i>
                    <h5 class="mt-2">Kantin Gudeg</h5>
                    <p class="text-muted mb-0">Pilihan menu dari Kantin Gudeg.</p>
                    <button class="btn btn-outline-primary mt-3"
                        onclick="bukaKategori('kantin-gudeg', 'Kantin Gudeg')">
                        Lihat Produk
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card kategori-card shadow-sm p-4 text-center h-100">
                    <i class="bi bi-basket-fill fs-1"></i>
                    <h5 class="mt-2">Jajan di Teteh</h5>
                    <p class="text-muted mb-0">Aneka jajanan dan minuman.</p>
                    <button class="btn btn-outline-primary mt-3"
                        onclick="bukaKategori('jajan-di-teteh', 'Jajan di Teteh')">
                        Lihat Produk
                    </button>
                </div>
            </div>

        </div>

        <!-- DAFTAR PRODUK DI DALAM KATEGORI -->
        <section id="bagianProduk" style="display: none;">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <div>
                    <button class="btn btn-outline-primary btn-sm mb-3" onclick="kembaliKategori()">
                        <i class="bi bi-arrow-left"></i> Kembali ke Kategori
                    </button>
                    <h3 class="section-title mb-0" id="judulKategori">Daftar Produk</h3>
                </div>

                <input type="text" id="cariProduk" class="form-control"
                    style="max-width: 300px;"
                    placeholder="Cari produk..."
                    onkeyup="cariProduk()"
                    aria-label="Cari produk">
            </div>

            <!-- PRODUK DARI DATABASE -->
            <div class="row g-4" id="daftarProduk">
                <?php foreach ($semua_produk as $p): ?>
                    <div class="col-md-3 col-sm-6 produk"
                        data-kategori="<?= htmlspecialchars($p['kategori']) ?>">

                        <div class="card produk-card shadow-sm">
                            <img src="<?= htmlspecialchars($p['gambar']) ?>"
                                onerror="this.src='Kantinsehati.jpeg'"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($p['nama_produk']) ?>">

                            <div class="card-body d-flex flex-column">
                                <h5><?= htmlspecialchars($p['nama_produk']) ?></h5>
                                <p class="text-muted flex-grow-1"><?= htmlspecialchars($p['deskripsi']) ?></p>
                                <p class="harga">Rp<?= number_format((int) $p['harga'], 0, ',', '.') ?></p>

                                <button type="button" class="btn btn-primary w-100 mt-auto"
                                    onclick="beli(
                                        <?= (int) $p['id_produk'] ?>,
                                        '<?= htmlspecialchars($p['nama_produk'], ENT_QUOTES) ?>',
                                        <?= (int) $p['harga'] ?>,
                                        '<?= htmlspecialchars($p['gambar'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($p['kategori'], ENT_QUOTES) ?>'
                                    )">
                                    <i class="bi bi-cart-plus"></i> Beli
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <p id="produkKosong" class="text-center text-muted mt-4" style="display:none;">
                Produk tidak ditemukan.
            </p>

        </section>
    </main>

    <!-- FOOTER -->
    <div id="footer-container"></div>

    <!-- Bootstrap JS Lokal Versi 5.3.3 -->
    <script src="Asset/js/bootstrap.bundle.min.js"></script>

    <!-- JAVASCRIPT -->
    <script>
        let jumlahKeranjangDb = <?= $jml_keranjang_awal ?>;

        // MEMANGGIL HEADER
        fetch("header.html")
            .then(response => {
                if (!response.ok) {
                    throw new Error("Header tidak ditemukan");
                }
                return response.text();
            })
            .then(data => {
                document.getElementById("header-container").innerHTML = data;
                updateJumlahKeranjang(jumlahKeranjangDb);
            })
            .catch(error => {
                console.error("Header gagal dimuat:", error);
            });

        // MEMANGGIL FOOTER
        fetch("footer.html")
            .then(response => {
                if (!response.ok) {
                    throw new Error("Footer tidak ditemukan");
                }
                return response.text();
            })
            .then(data => {
                document.getElementById("footer-container").innerHTML = data;
            })
            .catch(error => {
                console.error("Footer gagal dimuat:", error);
            });

        // TAMBAH PRODUK KE DATABASE KERANJANG
        function beli(id, nama, harga, gambar, tenant) {
            const formData = new FormData();
            formData.append("aksi", "tambah_keranjang");
            formData.append("ajax", "1");
            formData.append("nama_produk", nama);
            formData.append("tenant", tenant || kategoriAktif);
            formData.append("harga", harga);
            formData.append("gambar", gambar);
            formData.append("qty", 1);

            fetch("tambah_keranjang.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "ok") {
                    jumlahKeranjangDb = data.total_qty;
                    updateJumlahKeranjang(jumlahKeranjangDb);
                    alert(nama + " berhasil ditambahkan ke keranjang!");
                }
            })
            .catch(err => {
                console.error("Gagal menambahkan ke keranjang:", err);
                alert("Terjadi kesalahan saat menambahkan produk ke keranjang.");
            });
        }

        // UPDATE BADGE JUMLAH KERANJANG
        function updateJumlahKeranjang(jumlah) {
            let badge = document.getElementById("jumlahKeranjang");
            if (badge) {
                badge.textContent = jumlah;
            }
        }

        // KATEGORI AKTIF
        let kategoriAktif = "";
        const gambarKedai = {
            "kedai-mbak-e": { src: "kedaigeprek.jpeg", alt: "Kedai Mbak E" },
            "kantin-gudeg": { src: "kedaiestehpoci.jpeg", alt: "Kantin Gudeg" },
            "jajan-di-teteh": { src: "kedaiteteh.jpeg", alt: "Kedai Jajan di Teteh" },
        };

        // MEMBUKA KATEGORI
        function bukaKategori(kategori, namaKategori) {
            const kedai = gambarKedai[kategori];
            if (kedai) {
                document.getElementById("gambarHeroKategori").src = kedai.src;
                document.getElementById("gambarHeroKategori").alt = kedai.alt;
            }

            kategoriAktif = kategori;

            document.getElementById("judulKategori").textContent = namaKategori;
            document.getElementById("bagianKategori").style.display = "none";
            document.getElementById("bagianProduk").style.display = "block";
            document.getElementById("cariProduk").value = "";

            tampilkanProduk();
        }

        // KEMBALI KE KATEGORI
        function kembaliKategori() {
            document.getElementById("bagianProduk").style.display = "none";
            document.getElementById("bagianKategori").style.display = "flex";
            document.getElementById("cariProduk").value = "";
        }

        // MENAMPILKAN PRODUK
        function tampilkanProduk() {
            let keyword = document.getElementById("cariProduk").value.toLowerCase();
            let produk = document.querySelectorAll(".produk");

            produk.forEach(item => {
                let kategori = item.getAttribute("data-kategori");
                let nama = item.querySelector("h5").textContent.toLowerCase();

                let sesuaiKategori = kategori === kategoriAktif;
                let sesuaiPencarian = nama.includes(keyword);

                item.style.display =
                    sesuaiKategori && sesuaiPencarian ? "" : "none";
            });

            cekProdukKosong();
        }

        // PENCARIAN PRODUK
        function cariProduk() {
            tampilkanProduk();
        }

        // CEK PRODUK KOSONG
        function cekProdukKosong() {
            let produk = document.querySelectorAll(".produk");

            let terlihat = Array.from(produk).some(item =>
                item.style.display !== "none"
            );

            document.getElementById("produkKosong").style.display =
                terlihat ? "none" : "block";
        }
    </script>
</body>
</html>