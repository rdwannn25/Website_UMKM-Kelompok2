<?php
require_once 'auth.php';
require_once '../koneksi.php';

$judul_halaman = 'Keranjang & Pesanan Masuk';
$error = '';
$edit_data = null;

// CREATE (TAMBAH PESANAN MASUK MANUAL / VIA WHATSAPP)
if (isset($_POST['tambah'])) {
    $nama_pemesan   = trim($_POST['nama_pemesan']);
    $no_hp          = trim($_POST['no_hp']);
    $detail_pesanan = trim($_POST['detail_pesanan']);
    $total_harga    = trim($_POST['total_harga']);
    $catatan        = trim($_POST['catatan']) !== '' ? trim($_POST['catatan']) : '-';
    $status_pesanan = trim($_POST['status_pesanan']);

    if (empty($nama_pemesan) || empty($no_hp) || empty($detail_pesanan) || empty($total_harga)) {
        $error = "Nama pemesan, nomor HP, detail pesanan, dan total harga wajib diisi!";
    } else {
        $np  = mysqli_real_escape_string($koneksi, $nama_pemesan);
        $hp  = mysqli_real_escape_string($koneksi, $no_hp);
        $dp  = mysqli_real_escape_string($koneksi, $detail_pesanan);
        $tot = (int) $total_harga;
        $cat = mysqli_real_escape_string($koneksi, $catatan);
        $st  = mysqli_real_escape_string($koneksi, $status_pesanan);

        mysqli_query($koneksi, "INSERT INTO pesanan (nama_pemesan, no_hp, detail_pesanan, total_harga, catatan, status_pesanan) VALUES ('$np', '$hp', '$dp', $tot, '$cat', '$st')");
        header("Location: keranjang.php?pesan=ditambah");
        exit;
    }
}

// UPDATE LENGKAP (UBAH DATA PESANAN)
if (isset($_POST['ubah'])) {
    $id_pesanan     = (int) $_POST['id_pesanan'];
    $nama_pemesan   = trim($_POST['nama_pemesan']);
    $no_hp          = trim($_POST['no_hp']);
    $detail_pesanan = trim($_POST['detail_pesanan']);
    $total_harga    = trim($_POST['total_harga']);
    $catatan        = trim($_POST['catatan']) !== '' ? trim($_POST['catatan']) : '-';
    $status_pesanan = trim($_POST['status_pesanan']);

    if (empty($nama_pemesan) || empty($no_hp) || empty($detail_pesanan) || empty($total_harga)) {
        $error = "Semua kolom utama pesanan wajib diisi saat mengubah data!";
    } else {
        $np  = mysqli_real_escape_string($koneksi, $nama_pemesan);
        $hp  = mysqli_real_escape_string($koneksi, $no_hp);
        $dp  = mysqli_real_escape_string($koneksi, $detail_pesanan);
        $tot = (int) $total_harga;
        $cat = mysqli_real_escape_string($koneksi, $catatan);
        $st  = mysqli_real_escape_string($koneksi, $status_pesanan);

        mysqli_query($koneksi, "UPDATE pesanan SET nama_pemesan='$np', no_hp='$hp', detail_pesanan='$dp', total_harga=$tot, catatan='$cat', status_pesanan='$st' WHERE id_pesanan=$id_pesanan");
        header("Location: keranjang.php?pesan=diubah");
        exit;
    }
}

// UPDATE CEPAT STATUS PESANAN LANGSUNG DARI TABEL
if (isset($_POST['ubah_status'])) {
    $id_pesanan  = (int) $_POST['id_pesanan'];
    $status_baru = mysqli_real_escape_string($koneksi, trim($_POST['status_baru']));
    mysqli_query($koneksi, "UPDATE pesanan SET status_pesanan='$status_baru' WHERE id_pesanan=$id_pesanan");
    header("Location: keranjang.php?pesan=status_diperbarui");
    exit;
}

// DELETE (HAPUS PESANAN & RAPATKAN ULANG ID)
if (isset($_GET['hapus'])) {
    $id_pesanan = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pesanan WHERE id_pesanan=$id_pesanan");

    mysqli_query($koneksi, "SET @urut = 0");
    mysqli_query($koneksi, "UPDATE pesanan SET id_pesanan = (@urut := @urut + 1) ORDER BY id_pesanan ASC");
    mysqli_query($koneksi, "ALTER TABLE pesanan AUTO_INCREMENT = 1");

    header("Location: keranjang.php?pesan=dihapus");
    exit;
}

// AMBIL DATA UNTUK FORM EDIT
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id_pesanan=$id_edit"));
}

// HITUNG STATISTIK STATUS PESANAN
$stat_total    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pesanan"))['jml'];
$stat_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pesanan WHERE status_pesanan='Menunggu'"))['jml'];
$stat_diproses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pesanan WHERE status_pesanan IN ('Diproses','Siap Diambil')"))['jml'];
$stat_selesai  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pesanan WHERE status_pesanan='Selesai'"))['jml'];

// FILTER STATUS JIKA DIPILIH
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';
if ($filter_status !== '' && $filter_status !== 'Semua') {
    $fs_sql = mysqli_real_escape_string($koneksi, $filter_status);
    $daftar_pesanan = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE status_pesanan='$fs_sql' ORDER BY id_pesanan DESC");
} else {
    $daftar_pesanan = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
}

$opsi_status = ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'];
include 'sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="page-breadcrumb">Dashboard / Keranjang (Pesanan Masuk)</div>
        <h1 class="page-heading">
            <a href="index.php" class="text-decoration-none text-dark me-1"><i class="bi bi-arrow-left-short"></i></a>
            Kelola Pesanan Masuk
        </h1>
    </div>
    <a href="../keranjang.php" target="_blank" class="btn-teal-pill">
        <i class="bi bi-eye"></i> LIHAT HALAMAN UTS (keranjang.php)
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger rounded-4"><?= htmlspecialchars($error) ?></div>
<?php elseif (isset($_GET['pesan'])): ?>
    <?php
    $teks_notif = [
        'ditambah'          => 'Pesanan masuk baru berhasil ditambahkan!',
        'diubah'            => 'Data pesanan berhasil diperbarui!',
        'status_diperbarui' => 'Status pesanan berhasil diubah!',
        'dihapus'           => 'Data pesanan berhasil dihapus!'
    ];
    $notif = $teks_notif[$_GET['pesan']] ?? 'Perubahan berhasil disimpan!';
    ?>
    <div class="alert alert-success rounded-4"><?= $notif ?></div>
<?php endif; ?>

<!-- RINGKASAN STATUS PESANAN MASUK -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="modern-card p-3">
            <small class="text-muted d-block">Total Pesanan</small>
            <h4 class="fw-bold mb-0 text-dark"><?= $stat_total ?></h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="modern-card p-3">
            <small class="text-muted d-block">Menunggu Konfirmasi</small>
            <h4 class="fw-bold mb-0 text-warning"><?= $stat_menunggu ?></h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="modern-card p-3">
            <small class="text-muted d-block">Sedang Diproses</small>
            <h4 class="fw-bold mb-0 text-primary"><?= $stat_diproses ?></h4>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="modern-card p-3">
            <small class="text-muted d-block">Pesanan Selesai</small>
            <h4 class="fw-bold mb-0 text-success"><?= $stat_selesai ?></h4>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- FORM TAMBAH / UBAH PESANAN MASUK -->
    <div class="col-lg-4">
        <div class="modern-card p-4">
            <h5 class="fw-bold text-success mb-3">
                <?= $edit_data ? 'Ubah Pesanan #' . $edit_data['id_pesanan'] : 'Catat Pesanan Masuk' ?>
            </h5>
            <form method="POST" action="keranjang.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_pesanan" value="<?= $edit_data['id_pesanan'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Pemesan *</label>
                    <input type="text" name="nama_pemesan" class="form-control" placeholder="Contoh: Budi Santoso" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama_pemesan']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor HP / WhatsApp *</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="0812-xxxx-xxxx" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['no_hp']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Detail Menu Dipesan *</label>
                    <textarea name="detail_pesanan" class="form-control" rows="3" placeholder="Contoh: 2x Ayam Geprek, 1x Es Teh Poci" required><?= $edit_data ? htmlspecialchars($edit_data['detail_pesanan']) : '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Total Harga (Rp) *</label>
                    <input type="number" name="total_harga" class="form-control" min="500" placeholder="35000" required
                        value="<?= $edit_data ? $edit_data['total_harga'] : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Catatan / Lokasi Antar</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Contoh: Ambil di tempat / Antar ke Kelas"
                        value="<?= $edit_data ? htmlspecialchars($edit_data['catatan']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Status Pesanan *</label>
                    <select name="status_pesanan" class="form-select" required>
                        <?php foreach ($opsi_status as $st): ?>
                            <option value="<?= $st ?>" <?= ($edit_data && $edit_data['status_pesanan'] === $st) ? 'selected' : '' ?>>
                                <?= $st ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-warning w-100 rounded-pill fw-bold mb-2">Simpan Perubahan</button>
                    <a href="keranjang.php" class="btn btn-outline-secondary w-100 rounded-pill">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success w-100 rounded-pill fw-bold">Simpan Pesanan</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- TABEL DAFTAR PESANAN MASUK -->
    <div class="col-lg-8">
        <div class="modern-card p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="fw-bold mb-0">Daftar Pesanan Masuk (Tabel: <code>pesanan</code>)</h5>
                <div class="d-flex flex-wrap gap-1">
                    <?php
                    $tab_filter = ['Semua', 'Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'];
                    foreach ($tab_filter as $tab):
                        $aktif = ($filter_status === $tab || ($filter_status === '' && $tab === 'Semua'));
                    ?>
                        <a href="keranjang.php?status=<?= urlencode($tab) ?>"
                           class="btn btn-sm rounded-pill px-3 <?= $aktif ? 'btn-success' : 'btn-light border' ?>">
                            <?= $tab ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Pemesan</th>
                            <th>Detail Pesanan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($daftar_pesanan) === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan masuk pada kategori ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($daftar_pesanan)): ?>
                                <?php
                                $warna_status = [
                                    'Menunggu'     => 'border-warning text-warning-emphasis bg-warning-subtle',
                                    'Diproses'     => 'border-info text-info-emphasis bg-info-subtle',
                                    'Siap Diambil' => 'border-primary text-primary-emphasis bg-primary-subtle',
                                    'Selesai'      => 'border-success text-success-emphasis bg-success-subtle',
                                    'Dibatalkan'   => 'border-danger text-danger-emphasis bg-danger-subtle'
                                ];
                                $kelas_select = $warna_status[$row['status_pesanan']] ?? 'bg-light';
                                ?>
                                <tr>
                                    <td class="fw-bold"><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['nama_pemesan']) ?></strong><br>
                                        <small class="text-muted"><i class="bi bi-whatsapp text-success"></i> <?= htmlspecialchars($row['no_hp']) ?></small><br>
                                        <small class="text-muted" style="font-size: 11px;"><?= date('d/m/Y H:i', strtotime($row['tanggal_pesan'])) ?></small>
                                    </td>
                                    <td class="small">
                                        <div><?= htmlspecialchars($row['detail_pesanan']) ?></div>
                                        <?php if (!empty($row['catatan']) && $row['catatan'] !== '-'): ?>
                                            <small class="text-muted fst-italic">Catatan: <?= htmlspecialchars($row['catatan']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold text-success text-nowrap">
                                        Rp<?= number_format($row['total_harga'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <!-- UBAH STATUS LANGSUNG -->
                                        <form method="POST" action="keranjang.php" class="m-0">
                                            <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
                                            <input type="hidden" name="ubah_status" value="1">
                                            <select name="status_baru" onchange="this.form.submit()"
                                                class="form-select form-select-sm fw-semibold rounded-pill <?= $kelas_select ?>"
                                                style="min-width: 132px;">
                                                <?php foreach ($opsi_status as $st): ?>
                                                    <option value="<?= $st ?>" <?= $row['status_pesanan'] === $st ? 'selected' : '' ?>>
                                                        <?= $st ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="keranjang.php?edit=<?= $row['id_pesanan'] ?>" class="btn btn-warning btn-sm rounded-pill px-3">Ubah</a>
                                        <a href="keranjang.php?hapus=<?= $row['id_pesanan'] ?>" class="btn btn-danger btn-sm rounded-pill px-3"
                                            onclick="return confirm('Yakin ingin menghapus pesanan atas nama <?= htmlspecialchars($row['nama_pemesan'], ENT_QUOTES) ?>?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer_admin.php'; ?>