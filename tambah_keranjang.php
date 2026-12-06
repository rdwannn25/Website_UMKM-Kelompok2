<?php
require_once 'koneksi.php';

function formatNamaTenant($kategori) {
    $map = [
        'kedai-mbak-e'   => 'Kedai Mbak E',
        'kantin-gudeg'   => 'Kantin Gudeg',
        'jajan-di-teteh' => 'Jajan di Teteh'
    ];
    return $map[$kategori] ?? ucwords(str_replace('-', ' ', $kategori));
}

if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah_keranjang') {
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $tenant_raw  = trim($_POST['tenant'] ?? '');
    $harga       = (int) ($_POST['harga'] ?? 0);
    $qty         = max(1, (int) ($_POST['qty'] ?? 1));
    $gambar      = trim($_POST['gambar'] ?? 'Kantinsehati.jpeg');
    $redirect    = $_POST['redirect'] ?? 'kategori.php';

    if ($nama_produk !== '' && $harga > 0) {
        $tenant   = formatNamaTenant($tenant_raw);
        $nama_sql = mysqli_real_escape_string($koneksi, $nama_produk);
        $ten_sql  = mysqli_real_escape_string($koneksi, $tenant);
        $gbr_sql  = mysqli_real_escape_string($koneksi, $gambar);

        $cek = mysqli_query($koneksi, "SELECT id_keranjang, qty FROM keranjang WHERE nama_produk='$nama_sql' AND tenant='$ten_sql' LIMIT 1");
        if ($row = mysqli_fetch_assoc($cek)) {
            $id_k     = (int) $row['id_keranjang'];
            $qty_baru = (int) $row['qty'] + $qty;
            mysqli_query($koneksi, "UPDATE keranjang SET qty=$qty_baru WHERE id_keranjang=$id_k");
        } else {
            mysqli_query($koneksi, "INSERT INTO keranjang (nama_produk, tenant, harga, qty, gambar) VALUES ('$nama_sql', '$ten_sql', $harga, $qty, '$gbr_sql')");
        }
    }

    // Jika dipanggil lewat fetch() JavaScript di kategori.php
    if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
        $total_qty = (int) (mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(qty), 0) AS total FROM keranjang"))['total'] ?? 0);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ok', 'total_qty' => $total_qty]);
        exit;
    }

    header("Location: " . ($redirect === 'keranjang.php' ? 'keranjang.php' : 'kategori.php?status=ditambah'));
    exit;
}

header("Location: kategori.php");
exit;
?>