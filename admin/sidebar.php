<?php
require_once 'auth.php';
$halaman_aktif = basename($_SERVER['PHP_SELF']);
$nama_admin    = $_SESSION['nama_admin'] ?? 'Admin Kelompok';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($judul_halaman) ? htmlspecialchars($judul_halaman) . ' - ' : '' ?>Admin KantinSehati</title>
    <link rel="stylesheet" href="../Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../Asset/css/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-bg: #103f36;
            --sidebar-hover: rgba(255, 255, 255, 0.12);
            --brand-accent: #198754;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--sidebar-bg);
            margin: 0;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
            background-color: var(--sidebar-bg);
        }

        /* SIDEBAR KIRI */
        .admin-sidebar {
            width: 112px;
            flex-shrink: 0;
            background-color: var(--sidebar-bg);
            padding: 24px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .sidebar-item {
            width: 88px;
            padding: 12px 6px;
            border-radius: 16px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.78);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-item i {
            font-size: 20px;
            line-height: 1;
        }

        .sidebar-item:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .sidebar-item.active {
            background-color: #ffffff;
            color: var(--sidebar-bg);
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.16);
        }

        /* PANEL UTAMA KANAN */
        .admin-main {
            flex-grow: 1;
            min-width: 0;
            background: linear-gradient(135deg, #f4f8f7 0%, #ebf3f1 55%, #f7faf9 100%);
            border-top-left-radius: 28px;
            border-bottom-left-radius: 28px;
            padding: 24px 32px 48px;
            box-shadow: -8px 0 24px rgba(0, 0, 0, 0.12);
        }

        /* TOPBAR DALAM PANEL */
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 18px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(16, 63, 54, 0.08);
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #183b2b;
            font-weight: 700;
            font-size: 17px;
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #198754, #20c997);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .profile-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            padding: 6px 14px 6px 8px;
            border-radius: 50px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            font-size: 13px;
        }

        .profile-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--sidebar-bg);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .page-breadcrumb {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 2px;
        }

        .page-heading {
            font-size: 24px;
            font-weight: 700;
            color: #132a24;
            margin: 0;
        }

        .btn-teal-pill {
            background-color: var(--sidebar-bg);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.2s;
        }

        .btn-teal-pill:hover {
            background-color: #198754;
            color: #ffffff;
        }

        .modern-card {
            background: #ffffff;
            border: 1px solid rgba(16, 63, 54, 0.08);
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(16, 63, 54, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .modern-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(16, 63, 54, 0.09);
        }

        .icon-square-lg {
            width: 68px;
            height: 68px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 28px;
            flex-shrink: 0;
        }

        .icon-square-sm {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            flex-shrink: 0;
        }

        .grad-pink { background: linear-gradient(135deg, #ec4899, #f472b6); }
        .grad-teal { background: linear-gradient(135deg, #10b981, #34d399); }
        .grad-amber { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
        .grad-blue { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
        .grad-purple { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }
        .grad-coral { background: linear-gradient(135deg, #f97316, #fb923c); }

        @media (max-width: 768px) {
            .admin-shell { flex-direction: column; }
            .admin-sidebar {
                width: 100%;
                flex-direction: row;
                overflow-x: auto;
                padding: 12px;
                justify-content: flex-start;
            }
            .sidebar-item { min-width: 78px; padding: 8px 6px; }
            .admin-main { border-radius: 22px 22px 0 0; padding: 20px 16px 40px; }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <!-- MENU SAMPING KIRI -->
    <aside class="admin-sidebar">
        <a href="index.php" class="sidebar-item <?= $halaman_aktif === 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>
        <a href="produk.php" class="sidebar-item <?= $halaman_aktif === 'produk.php' ? 'active' : '' ?>">
            <i class="bi bi-bag-heart"></i>
            <span>Produk</span>
        </a>
        <a href="penjualan.php" class="sidebar-item <?= $halaman_aktif === 'penjualan.php' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line"></i>
            <span>Penjualan</span>
        </a>
        <a href="keranjang.php" class="sidebar-item <?= $halaman_aktif === 'keranjang.php' ? 'active' : '' ?>">
            <i class="bi bi-cart3"></i>
            <span>Keranjang</span>
        </a>
        <a href="pesan.php" class="sidebar-item <?= $halaman_aktif === 'pesan.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-square-text"></i>
            <span>Pesan</span>
        </a>
        <a href="keunggulan.php" class="sidebar-item <?= $halaman_aktif === 'keunggulan.php' ? 'active' : '' ?>">
            <i class="bi bi-award"></i>
            <span>Keunggulan</span>
        </a>
        <a href="lokasi.php" class="sidebar-item <?= $halaman_aktif === 'lokasi.php' ? 'active' : '' ?>">
            <i class="bi bi-geo-alt"></i>
            <span>Lokasi</span>
        </a>
        <a href="logout.php" class="sidebar-item mt-md-auto text-warning" onclick="return confirm('Yakin ingin keluar dari panel admin?')">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar</span>
        </a>
    </aside>

    <!-- KONTEN KANAN -->
    <main class="admin-main">
        <div class="admin-topbar">
            <a href="index.php" class="brand-box">
                <span class="brand-logo"><i class="bi bi-shop"></i></span>
                <span>KantinSehati</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="../beranda.php" target="_blank" class="btn btn-sm btn-light rounded-pill px-3 border">
                    <i class="bi bi-box-arrow-up-right text-success"></i> Website UTS
                </a>
                <div class="profile-pill">
                    <span class="profile-avatar"><?= strtoupper(substr($nama_admin, 0, 1)) ?></span>
                    <div class="lh-1">
                        <div class="fw-bold text-dark"><?= htmlspecialchars($nama_admin) ?></div>
                        <small class="text-muted" style="font-size: 11px;">Administrator</small>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                   onclick="return confirm('Yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>