<?php
session_start();
require_once 'koneksi.php';

$pesan_sukses = '';
$pesan_error  = '';

function normalisasiHp($hp) {
    $angka = preg_replace('/[^0-9]/', '', (string) $hp);
    if (strpos($angka, '62') === 0) {
        $angka = '0' . substr($angka, 2);
    }
    return $angka;
}

function ambilPesananByHp($koneksi, $hp_mentah) {
    $hp_norm = normalisasiHp($hp_mentah);
    if ($hp_norm === '') {
        return [];
    }

    $hp_sql = mysqli_real_escape_string($koneksi, $hp_norm);
    if (strlen($hp_norm) >= 8) {
        $tanpa_nol = mysqli_real_escape_string($koneksi, ltrim($hp_norm, '0'));
        $sql = "SELECT id_pesanan, nama_pemesan, no_hp, detail_pesanan, total_harga, catatan, status_pesanan, tanggal_pesan
                FROM pesanan
                WHERE REPLACE(REPLACE(REPLACE(no_hp, '-', ''), ' ', ''), '+', '') LIKE '%$tanpa_nol%'
                ORDER BY id_pesanan DESC LIMIT 5";
    } else {
        $sql = "SELECT id_pesanan, nama_pemesan, no_hp, detail_pesanan, total_harga, catatan, status_pesanan, tanggal_pesan
                FROM pesanan
                WHERE REPLACE(REPLACE(REPLACE(no_hp, '-', ''), ' ', ''), '+', '') = '$hp_sql'
                ORDER BY id_pesanan DESC LIMIT 5";
    }

    $hasil = [];
    $query = mysqli_query($koneksi, $sql);
    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $hasil[] = $row;
        }
    }
    return $hasil;
}

// Hapus 1 item dari keranjang publik
if (isset($_GET['hapus'])) {
    $id_keranjang = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_keranjang=$id_keranjang");
    header("Location: keranjang.php");
    exit;
}

// Reset pencarian nomor HP di session
if (isset($_GET['reset_hp'])) {
    unset($_SESSION['hp_pelanggan']);
    header("Location: keranjang.php");
    exit;
}

// Cek status pesanan lewat form pencarian Nomor HP
if (isset($_GET['cek_hp'])) {
    $input_hp = trim($_GET['cek_hp']);
    if ($input_hp !== '') {
        $_SESSION['hp_pelanggan'] = $input_hp;
    }
}

// Endpoint AJAX untuk pembaruan status otomatis tanpa reload halaman
if (isset($_GET['ajax_status']) && $_GET['ajax_status'] === '1') {
    header('Content-Type: application/json');
    $hp_cek = $_SESSION['hp_pelanggan'] ?? '';
    $data   = $hp_cek !== '' ? ambilPesananByHp($koneksi, $hp_cek) : [];
    echo json_encode(['status' => 'ok', 'pesanan' => $data]);
    exit;
}

// Ambil isi keranjang saat ini
$query_keranjang = mysqli_query($koneksi, "SELECT * FROM keranjang ORDER BY id_keranjang ASC");
$items_keranjang = [];
$total_belanja   = 0;

while ($row = mysqli_fetch_assoc($query_keranjang)) {
    $items_keranjang[] = $row;
    $total_belanja += ((int) $row['harga'] * (int) $row['qty']);
}

// Proses Checkout -> Kirim ke tabel pesanan & simpan HP ke session
if (isset($_POST['checkout'])) {
    $nama_pemesan = trim($_POST['nama_pemesan']);
    $no_hp        = trim($_POST['no_hp']);
    $catatan      = trim($_POST['catatan']) !== '' ? trim($_POST['catatan']) : '-';

    if (empty($items_keranjang)) {
        $pesan_error = "Keranjang belanja Anda masih kosong!";
    } elseif (empty($nama_pemesan) || empty($no_hp)) {
        $pesan_error = "Nama pemesan dan nomor HP/WhatsApp wajib diisi!";
    } else {
        $daftar_teks = [];
        foreach ($items_keranjang as $it) {
            $daftar_teks[] = $it['qty'] . 'x ' . $it['nama_produk'] . ' (' . $it['tenant'] . ')';
        }
        $detail_pesanan = implode(', ', $daftar_teks);

        $np  = mysqli_real_escape_string($koneksi, $nama_pemesan);
        $hp  = mysqli_real_escape_string($koneksi, $no_hp);
        $dp  = mysqli_real_escape_string($koneksi, $detail_pesanan);
        $cat = mysqli_real_escape_string($koneksi, $catatan);
        $tot = (int) $total_belanja;

        mysqli_query($koneksi, "INSERT INTO pesanan (nama_pemesan, no_hp, detail_pesanan, total_harga, catatan, status_pesanan) VALUES ('$np', '$hp', '$dp', $tot, '$cat', 'Menunggu')");
        mysqli_query($koneksi, "TRUNCATE TABLE keranjang");

        $_SESSION['nama_pelanggan'] = $nama_pemesan;
        $_SESSION['hp_pelanggan']   = $no_hp;

        $items_keranjang = [];
        $total_belanja   = 0;
        $pesan_sukses    = "Pesanan berhasil dikirim! Pantau proses pesanan Anda pada kartu Status Pesanan di bawah.";
    }
}

$hp_aktif        = $_SESSION['hp_pelanggan'] ?? '';
$nama_tersimpan  = $_SESSION['nama_pelanggan'] ?? '';
$riwayat_pesanan = $hp_aktif !== '' ? ambilPesananByHp($koneksi, $hp_aktif) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - KantinSehati</title>
    <link rel="stylesheet" href="Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/css/bootstrap-icons.min.css">
    <style>
        .hero { background-color: #e8f5ee; padding: 40px 0; text-align: center; }
        .hero h1 { font-weight: bold; color: #198754; }
        .cart-card { background: #fff; border-radius: 12px; padding: 22px; box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08); }
        .order-item {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px 16px;
            background-color: #fcfdfd;
        }
        .step-track {
            display: flex;
            justify-content: space-between;
            gap: 6px;
            margin-top: 10px;
        }
        .step-pill {
            flex: 1;
            text-align: center;
            font-size: 11px;
            padding: 5px 4px;
            border-radius: 6px;
            background-color: #e9ecef;
            color: #6c757d;
            font-weight: 600;
        }
        .step-pill.done {
            background-color: #d1e7dd;
            color: #146c43;
        }
        .step-pill.active {
            background-color: #198754;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div id="header-container"></div>

    <section class="hero">
        <div class="container">
            <h1>Keranjang & Pemesanan</h1>
            <p class="mt-2 mb-0">Periksa pesanan Anda lalu lengkapi data pemesan untuk mengirim pesanan ke admin kantin.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <?php if ($pesan_sukses): ?>
                <div class="alert alert-success rounded-4"><?= htmlspecialchars($pesan_sukses) ?></div>
            <?php elseif ($pesan_error): ?>
                <div class="alert alert-danger rounded-4"><?= htmlspecialchars($pesan_error) ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- KOLOM KIRI: DAFTAR KERANJANG + STATUS PESANAN -->
                <div class="col-lg-7">
                    <!-- KARTU 1: DAFTAR ITEM DI KERANJANG -->
                    <div class="cart-card mb-4">
                        <h5 class="fw-bold text-success mb-3"><i class="bi bi-cart3"></i> Daftar Menu Dipilih</h5>
                        <?php if (empty($items_keranjang)): ?>
                            <div class="text-center py-4 text-muted">
                                <p class="mb-3">Keranjang belanja masih kosong.</p>
                                <a href="kategori.php" class="btn btn-success rounded-pill px-4">Pilih Menu Makanan</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Menu</th>
                                            <th>Harga</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items_keranjang as $item): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= htmlspecialchars($item['nama_produk']) ?></strong><br>
                                                    <small class="text-muted"><?= htmlspecialchars($item['tenant']) ?></small>
                                                </td>
                                                <td>Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
                                                <td><?= (int) $item['qty'] ?></td>
                                                <td class="fw-bold text-success">Rp<?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></td>
                                                <td>
                                                    <a href="keranjang.php?hapus=<?= (int) $item['id_keranjang'] ?>"
                                                       class="btn btn-sm btn-outline-danger rounded-pill"
                                                       onclick="return confirm('Hapus item ini dari keranjang?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- KARTU 2: STATUS PESANAN PEMBELI (OTOMATIS DARI SESSION / CEK NO HP) -->
                    <div class="cart-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="fw-bold text-success mb-0">
                                <i class="bi bi-receipt-cutoff"></i> Status Pesanan Anda
                            </h5>
                            <?php if ($hp_aktif !== ''): ?>
                                <a href="keranjang.php?reset_hp=1" class="small text-muted text-decoration-none">
                                    Ganti Nomor HP
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- FORM PENCARIAN KECIL CEK NOMOR HP -->
                        <form method="GET" action="keranjang.php" class="d-flex gap-2 mb-3">
                            <input type="text" name="cek_hp" class="form-control form-control-sm"
                                placeholder="Cek pesanan dengan Nomor HP (contoh: 0812...)"
                                value="<?= htmlspecialchars($hp_aktif) ?>" required>
                            <button type="submit" class="btn btn-sm btn-outline-success px-3 text-nowrap">
                                <i class="bi bi-search"></i> Cek Status
                            </button>
                        </form>

                        <div id="wadahStatusPesanan">
                            <?php if ($hp_aktif === ''): ?>
                                <p class="small text-muted mb-0">
                                    Status pesanan akan otomatis muncul di sini setelah Anda mengirim pesanan, atau masukkan Nomor HP Anda di atas untuk mengecek pesanan sebelumnya.
                                </p>
                            <?php elseif (empty($riwayat_pesanan)): ?>
                                <div class="alert alert-light border small text-muted mb-0">
                                    Belum ditemukan pesanan untuk nomor <strong><?= htmlspecialchars($hp_aktif) ?></strong>.
                                </div>
                            <?php else: ?>
                                <div class="d-flex flex-column gap-3">
                                    <?php foreach ($riwayat_pesanan as $psn): ?>
                                        <?php
                                        $st = $psn['status_pesanan'];
                                        $badge_class = [
                                            'Menunggu'     => 'bg-warning text-dark',
                                            'Diproses'     => 'bg-primary text-white',
                                            'Siap Diambil' => 'bg-success text-white',
                                            'Selesai'      => 'bg-secondary text-white',
                                            'Dibatalkan'   => 'bg-danger text-white'
                                        ][$st] ?? 'bg-secondary text-white';

                                        $urutan_step = ['Menunggu' => 1, 'Diproses' => 2, 'Siap Diambil' => 3, 'Selesai' => 4];
                                        $posisi_skrg = $urutan_step[$st] ?? 0;
                                        ?>
                                        <div class="order-item">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                <div>
                                                    <strong class="text-dark"><?= htmlspecialchars($psn['nama_pemesan']) ?></strong>
                                                    <small class="text-muted ms-1">(<?= date('d/m/Y H:i', strtotime($psn['tanggal_pesan'])) ?>)</small>
                                                </div>
                                                <span class="badge rounded-pill <?= $badge_class ?>">
                                                    <?= htmlspecialchars($st) ?>
                                                </span>
                                            </div>

                                            <p class="small mb-1 text-dark"><?= htmlspecialchars($psn['detail_pesanan']) ?></p>
                                            <div class="d-flex justify-content-between align-items-center small text-muted">
                                                <span>Catatan: <?= htmlspecialchars($psn['catatan']) ?></span>
                                                <strong class="text-success">Rp<?= number_format((int) $psn['total_harga'], 0, ',', '.') ?></strong>
                                            </div>

                                            <?php if ($st !== 'Dibatalkan'): ?>
                                                <div class="step-track">
                                                    <?php foreach ($urutan_step as $label_step => $idx): ?>
                                                        <?php
                                                        $cls_step = '';
                                                        if ($idx < $posisi_skrg) $cls_step = 'done';
                                                        elseif ($idx === $posisi_skrg) $cls_step = 'active';
                                                        ?>
                                                        <div class="step-pill <?= $cls_step ?>"><?= $label_step ?></div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: FORM CHECKOUT PESANAN MASUK -->
                <div class="col-lg-5">
                    <div class="cart-card">
                        <h5 class="fw-bold text-success mb-3"><i class="bi bi-bag-check"></i> Form Kirim Pesanan</h5>
                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-3">
                            <span class="fw-semibold">Total Pembayaran</span>
                            <span class="fs-5 fw-bold text-success">Rp<?= number_format($total_belanja, 0, ',', '.') ?></span>
                        </div>

                        <form method="POST" action="keranjang.php">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Pemesan *</label>
                                <input type="text" name="nama_pemesan" class="form-control" placeholder="Masukkan nama lengkap" required
                                    value="<?= htmlspecialchars($nama_tersimpan) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nomor HP / WhatsApp *</label>
                                <input type="text" name="no_hp" class="form-control" placeholder="0812-xxxx-xxxx" required
                                    value="<?= htmlspecialchars($hp_aktif) ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Catatan Tambahan</label>
                                <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Ambil jam 12.00 / Tidak pedas"></textarea>
                            </div>
                            <button type="submit" name="checkout" class="btn btn-success w-100 rounded-pill fw-bold"
                                <?= empty($items_keranjang) ? 'disabled' : '' ?>>
                                <i class="bi bi-send-check"></i> Kirim Pesanan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="footer-container"></div>
    <script src="Asset/js/bootstrap.bundle.min.js"></script>
    <script>
        fetch("header.html").then(r => r.text()).then(d => document.getElementById("header-container").innerHTML = d);
        fetch("footer.html").then(r => r.text()).then(d => document.getElementById("footer-container").innerHTML = d);

        const adaHpAktif = <?= $hp_aktif !== '' ? 'true' : 'false' ?>;

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML;
        }

        function formatTanggalIndo(tglSql) {
            const d = new Date(tglSql.replace(' ', 'T'));
            if (isNaN(d.getTime())) return tglSql;
            const pad = n => String(n).padStart(2, '0');
            return `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
        }

        function renderDaftarStatus(daftar) {
            const wadah = document.getElementById('wadahStatusPesanan');
            if (!wadah || !Array.isArray(daftar) || daftar.length === 0) return;

            const warnaBadge = {
                'Menunggu': 'bg-warning text-dark',
                'Diproses': 'bg-primary text-white',
                'Siap Diambil': 'bg-success text-white',
                'Selesai': 'bg-secondary text-white',
                'Dibatalkan': 'bg-danger text-white'
            };
            const langkah = ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'];

            let html = '<div class="d-flex flex-column gap-3">';
            daftar.forEach(psn => {
                const st = psn.status_pesanan;
                const badge = warnaBadge[st] || 'bg-secondary text-white';
                const idxAktif = langkah.indexOf(st);

                let trackHtml = '';
                if (st !== 'Dibatalkan') {
                    trackHtml = '<div class="step-track">';
                    langkah.forEach((lbl, i) => {
                        let cls = '';
                        if (i < idxAktif) cls = 'done';
                        else if (i === idxAktif) cls = 'active';
                        trackHtml += `<div class="step-pill ${cls}">${lbl}</div>`;
                    });
                    trackHtml += '</div>';
                }

                html += `
                    <div class="order-item">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div>
                                <strong class="text-dark">${escapeHtml(psn.nama_pemesan)}</strong>
                                <small class="text-muted ms-1">(${formatTanggalIndo(psn.tanggal_pesan)})</small>
                            </div>
                            <span class="badge rounded-pill ${badge}">${escapeHtml(st)}</span>
                        </div>
                        <p class="small mb-1 text-dark">${escapeHtml(psn.detail_pesanan)}</p>
                        <div class="d-flex justify-content-between align-items-center small text-muted">
                            <span>Catatan: ${escapeHtml(psn.catatan)}</span>
                            <strong class="text-success">Rp${Number(psn.total_harga).toLocaleString('id-ID')}</strong>
                        </div>
                        ${trackHtml}
                    </div>
                `;
            });
            html += '</div>';
            wadah.innerHTML = html;
        }

        // Pembaruan otomatis setiap 10 detik saat admin mengubah status di admin/keranjang.php
        if (adaHpAktif) {
            setInterval(() => {
                fetch('keranjang.php?ajax_status=1')
                    .then(r => r.json())
                    .then(res => {
                        if (res.status === 'ok') {
                            renderDaftarStatus(res.pesanan);
                        }
                    })
                    .catch(() => {});
            }, 10000);
        }
    </script>
</body>
</html>