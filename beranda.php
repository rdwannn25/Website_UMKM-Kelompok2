<?php
require_once 'koneksi.php';

function formatNamaTenant($slug) {
    $map = [
        'kedai-mbak-e'   => 'Kedai Mbak E',
        'kantin-gudeg'   => 'Kantin Gudeg',
        'jajan-di-teteh' => 'Jajan di Teteh'
    ];
    return $map[$slug] ?? ucwords(str_replace('-', ' ', $slug));
}

// 1. Hitung Total Produk dari tabel produk
$total_produk = (int) (mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk"))['total'] ?? 0);

// 2. Deteksi nama kolom pada tabel penjualan agar aman dari perbedaan struktur tabel
$kolom_penjualan = [];
$res_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM penjualan");
if ($res_kolom) {
    while ($col = mysqli_fetch_assoc($res_kolom)) {
        $kolom_penjualan[] = $col['Field'];
    }
}

$col_nama   = in_array('nama_produk', $kolom_penjualan) ? 'nama_produk' : (in_array('produk', $kolom_penjualan) ? 'produk' : '');
$col_tenant = in_array('tenant', $kolom_penjualan) ? 'tenant' : (in_array('kategori', $kolom_penjualan) ? 'kategori' : '');
$col_bulan  = in_array('bulan', $kolom_penjualan) ? 'bulan' : '';

// 3. Ambil ringkasan statistik penjualan & pesanan
$stat_jual = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml_baris, COALESCE(SUM(jumlah_terjual), 0) AS total_terjual, COALESCE(SUM(total_pendapatan), 0) AS total_omzet FROM penjualan"));
$jml_pesanan_aktif = (int) (mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesanan WHERE status_pesanan != 'Dibatalkan'"))['total'] ?? 0);

$total_produk_terjual = (int) ($stat_jual['total_terjual'] ?? 0);
$total_transaksi      = (int) ($stat_jual['jml_baris'] ?? 0) + $jml_pesanan_aktif;
$total_pendapatan_all = (int) ($stat_jual['total_omzet'] ?? 0);

// 4. Data Tabel Penjualan Produk
$data_tabel_penjualan = [];
if ($col_nama !== '') {
    $select_tenant = $col_tenant !== '' ? "$col_tenant AS tenant_nama" : "'UMKM Lokal' AS tenant_nama";
    $group_tenant  = $col_tenant !== '' ? ", $col_tenant" : "";
    $q_tabel = mysqli_query($koneksi, "SELECT $col_nama AS produk_nama, $select_tenant, SUM(jumlah_terjual) AS qty_terjual, SUM(total_pendapatan) AS pendapatan FROM penjualan GROUP BY $col_nama $group_tenant ORDER BY qty_terjual DESC");
    if ($q_tabel) {
        while ($r = mysqli_fetch_assoc($q_tabel)) {
            $data_tabel_penjualan[] = $r;
        }
    }
}

// 5. Data Grafik Penjualan 7 Bulan Terakhir
$daftar_bulan_7 = ['Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$map_bulanan    = array_fill_keys($daftar_bulan_7, 0);

if ($col_bulan !== '') {
    $q_grafik = mysqli_query($koneksi, "SELECT $col_bulan AS bln, SUM(jumlah_terjual) AS qty FROM penjualan GROUP BY $col_bulan");
    if ($q_grafik) {
        while ($g = mysqli_fetch_assoc($q_grafik)) {
            $nama_bln = ucfirst(strtolower(trim($g['bln'])));
            if (array_key_exists($nama_bln, $map_bulanan)) {
                $map_bulanan[$nama_bln] = (int) $g['qty'];
            }
        }
    }
}

$label_bulan_chart = array_keys($map_bulanan);
$data_qty_chart    = array_values($map_bulanan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Digital Hub - Beranda</title>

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

        /* NAVBAR */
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

        /* HERO */
        .hero {
            background-color: #e8f5ee;
            padding: 65px 0;
        }

        .hero h1 {
            font-weight: bold;
            color: #198754;
        }

        .hero img {
            max-height: 300px;
            object-fit: cover;
        }

        /* JUDUL SECTION */
        .section-title {
            font-weight: bold;
            margin-bottom: 15px;
            color: #183b2b;
        }

        /* STATISTIK */
        .statistics {
            padding: 50px 0;
            background-color: #f8f9fa;
        }

        .stat-card {
            background-color: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .stat-label {
            color: #6c757d;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .stat-card h3 {
            font-size: 30px;
            font-weight: bold;
            color: #198754;
            margin-bottom: 0;
        }

        /* GRAFIK DAN TABEL */
        .dashboard-card {
            background-color: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .dashboard-card h5 {
            font-weight: bold;
            margin-bottom: 20px;
            color: #183b2b;
        }

        .table thead th {
            background-color: #e8f5ee;
            color: #198754;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        /* TOMBOL FAQ */
        .faq-button {
            position: fixed;
            right: 25px;
            bottom: 25px;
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
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.2);
            transition: background-color 0.2s, transform 0.2s;
        }

        .faq-button:hover {
            background-color: #146c43;
            color: white;
            transform: translateY(-2px);
        }

        .faq-button:focus-visible {
            outline: 3px solid #a3cfbb;
            outline-offset: 3px;
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .hero {
                padding: 40px 0;
            }

            .dashboard-card {
                padding: 18px;
            }

            .stat-card {
                padding: 20px;
            }

            .faq-button {
                right: 15px;
                bottom: 15px;
            }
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
                    <h1>Selamat Datang di KantinSehati</h1>
                    <p class="mt-3">
                        Lapar di sela-sela aktivitas?
                        Temukan berbagai pilihan makanan dan minuman favorit di sini.
                        Praktis, lezat, dan pastinya mendukung UMKM lokal!
                    </p>
                    <a href="kategori.php" class="btn btn-success mt-2">
                        Jelajahi Produk
                    </a>
                </div>
                <div class="col-md-5 text-center mt-4 mt-md-0">
                    <img
                        src="Kantinsehati.jpeg"
                        class="img-fluid rounded"
                        alt="UMKM Digital Hub">
                </div>
            </div>
        </div>
    </section>

    <!-- DASHBOARD STATISTIK -->
    <section class="statistics">
        <div class="container">

            <!-- JUDUL -->
            <div class="text-center mb-4">
                <h2 class="section-title">
                    Statistik KantinSehati
                </h2>
                <p class="text-muted">
                    Informasi penjualan dan perkembangan produk KantinSehati.
                </p>
            </div>

            <!-- KARTU STATISTIK -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <p class="stat-label">Produk Terjual</p>
                        <h3 id="totalProdukTerjual"><?= number_format($total_produk_terjual, 0, ',', '.') ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <p class="stat-label">Total Produk</p>
                        <h3><?= number_format($total_produk, 0, ',', '.') ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <p class="stat-label">Total Transaksi</p>
                        <h3 id="totalTransaksi"><?= number_format($total_transaksi, 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>

            <!-- GRAFIK PENJUALAN -->
            <div class="dashboard-card mb-4">
                <h5>
                    Grafik Penjualan Produk
                </h5>
                <div id="salesChart" style="height: 350px;"></div>
            </div>

            <!-- TABEL DATA PENJUALAN -->
            <div class="dashboard-card">
                <h5>
                    Data Penjualan Produk
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Tenant</th>
                                <th>Produk Terjual</th>
                                <th>Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody id="salesTableBody">
                            <?php if (empty($data_tabel_penjualan)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Belum ada penjualan. Pesanan yang dikonfirmasi akan muncul di sini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>
                                <?php foreach ($data_tabel_penjualan as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($item['produk_nama']) ?></td>
                                        <td><?= htmlspecialchars(formatNamaTenant($item['tenant_nama'])) ?></td>
                                        <td><?= number_format((int) $item['qty_terjual'], 0, ',', '.') ?></td>
                                        <td>Rp<?= number_format((int) $item['pendapatan'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">
                                    Total
                                </td>
                                <td id="totalProdukTabel"><?= number_format($total_produk_terjual, 0, ',', '.') ?></td>
                                <td id="totalPendapatan">Rp<?= number_format($total_pendapatan_all, 0, ',', '.') ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <div id="footer-container"></div>

    <!-- TOMBOL FAQ -->
    <a
        href="Faq.html"
        class="faq-button"
        title="Buka FAQ"
        aria-label="Buka FAQ">
        <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
    </a>

    <!-- Bootstrap JS Lokal Versi 5.3.3 -->
    <script src="Asset/js/bootstrap.bundle.min.js"></script>

    <!-- JAVASCRIPT -->
    <script>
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

        // RENDER GRAFIK PENJUALAN DARI DATABASE
        if (typeof Highcharts !== "undefined") {
            Highcharts.chart("salesChart", {
                chart: { type: "column", backgroundColor: "transparent" },
                title: { text: null },
                subtitle: {
                    text: "Jumlah produk dari pesanan yang dikonfirmasi selama 7 bulan terakhir",
                },
                xAxis: {
                    categories: <?= json_encode($label_bulan_chart) ?>,
                    crosshair: true,
                },
                yAxis: { min: 0, title: { text: "Jumlah Produk Terjual" } },
                tooltip: { valueSuffix: " produk" },
                plotOptions: {
                    column: { borderRadius: 5, pointPadding: 0.2, borderWidth: 0 },
                },
                series: [
                    {
                        name: "Produk Terjual",
                        data: <?= json_encode($data_qty_chart) ?>,
                        color: "#198754",
                    },
                ],
                credits: { enabled: false },
            });
        }
    </script>
</body>
</html>