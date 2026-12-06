<?php
require_once '../koneksi.php';
$judul_halaman = 'Kelola Penjualan';
$error = '';
$edit_data = null;

if (isset($_POST['tambah'])) {
    $nama_produk      = trim($_POST['nama_produk']);
    $tenant           = trim($_POST['tenant']);
    $jumlah_terjual   = trim($_POST['jumlah_terjual']);
    $total_pendapatan = trim($_POST['total_pendapatan']);
    $bulan            = trim($_POST['bulan']);

    if (empty($nama_produk) || empty($tenant) || empty($jumlah_terjual) || empty($total_pendapatan) || empty($bulan)) {
        $error = "Semua kolom wajib diisi sebelum menyimpan!";
    } else {
        $p_sql   = mysqli_real_escape_string($koneksi, $nama_produk);
        $t_sql   = mysqli_real_escape_string($koneksi, $tenant);
        $jml_sql = (int) $jumlah_terjual;
        $tot_sql = (int) $total_pendapatan;
        $bln_sql = mysqli_real_escape_string($koneksi, $bulan);

        mysqli_query($koneksi, "INSERT INTO penjualan (nama_produk, tenant, jumlah_terjual, total_pendapatan, bulan) VALUES ('$p_sql', '$t_sql', $jml_sql, $tot_sql, '$bln_sql')");
        header("Location: penjualan.php?pesan=ditambah");
        exit;
    }
}

if (isset($_POST['ubah'])) {
    $id_penjualan     = (int) $_POST['id_penjualan'];
    $nama_produk      = trim($_POST['nama_produk']);
    $tenant           = trim($_POST['tenant']);
    $jumlah_terjual   = trim($_POST['jumlah_terjual']);
    $total_pendapatan = trim($_POST['total_pendapatan']);
    $bulan            = trim($_POST['bulan']);

    if (empty($nama_produk) || empty($tenant) || empty($jumlah_terjual) || empty($total_pendapatan) || empty($bulan)) {
        $error = "Semua kolom wajib diisi saat mengubah data!";
    } else {
        $p_sql   = mysqli_real_escape_string($koneksi, $nama_produk);
        $t_sql   = mysqli_real_escape_string($koneksi, $tenant);
        $jml_sql = (int) $jumlah_terjual;
        $tot_sql = (int) $total_pendapatan;
        $bln_sql = mysqli_real_escape_string($koneksi, $bulan);

        mysqli_query($koneksi, "UPDATE penjualan SET nama_produk='$p_sql', tenant='$t_sql', jumlah_terjual=$jml_sql, total_pendapatan=$tot_sql, bulan='$bln_sql' WHERE id_penjualan=$id_penjualan");
        header("Location: penjualan.php?pesan=diubah");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id_penjualan = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_penjualan=$id_penjualan");
    header("Location: penjualan.php?pesan=dihapus");
    exit;
}

if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_penjualan=$id_edit"));
}

$daftar_penjualan = mysqli_query($koneksi, "SELECT * FROM penjualan ORDER BY id_penjualan DESC");
include 'sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="page-breadcrumb">Dashboard / Kelola Penjualan</div>
        <h1 class="page-heading">
            <a href="index.php" class="text-decoration-none text-dark me-1"><i class="bi bi-arrow-left-short"></i></a>
            Kelola Data Penjualan
        </h1>
    </div>
    <a href="../beranda.php" target="_blank" class="btn-teal-pill">
        <i class="bi bi-eye"></i> LIHAT HALAMAN UTS (beranda.php)
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger rounded-4"><?= $error ?></div>
<?php elseif (isset($_GET['pesan'])): ?>
    <div class="alert alert-success rounded-4">Data penjualan berhasil <?= htmlspecialchars($_GET['pesan']) ?>!</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="modern-card p-4">
            <h5 class="fw-bold text-success mb-3">
                <?= $edit_data ? 'Ubah Penjualan (ID: ' . $edit_data['id_penjualan'] . ')' : 'Tambah Data Penjualan' ?>
            </h5>
            <form method="POST" action="penjualan.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_penjualan" value="<?= $edit_data['id_penjualan'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Produk *</label>
                    <input type="text" name="nama_produk" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama_produk']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Tenant / Kedai *</label>
                    <input type="text" name="tenant" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['tenant']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Jumlah Terjual *</label>
                    <input type="number" name="jumlah_terjual" class="form-control" min="1" required
                        value="<?= $edit_data ? $edit_data['jumlah_terjual'] : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Total Pendapatan (Rp) *</label>
                    <input type="number" name="total_pendapatan" class="form-control" min="500" required
                        value="<?= $edit_data ? $edit_data['total_pendapatan'] : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Bulan *</label>
                    <select name="bulan" class="form-select" required>
                        <?php
                        $daftar_bulan = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        foreach ($daftar_bulan as $b):
                            $sel = ($edit_data && $edit_data['bulan'] == $b) ? 'selected' : '';
                        ?>
                            <option value="<?= $b ?>" <?= $sel ?>><?= $b ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-warning w-100 rounded-pill fw-bold mb-2">Simpan Perubahan</button>
                    <a href="penjualan.php" class="btn btn-outline-secondary w-100 rounded-pill">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success w-100 rounded-pill fw-bold">Simpan Data</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="modern-card p-4">
            <h5 class="fw-bold mb-3">Rekap Penjualan (Tabel: <code>penjualan</code>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Tenant</th>
                            <th>Terjual</th>
                            <th>Pendapatan</th>
                            <th>Bulan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($daftar_penjualan)): ?>
                            <tr>
                                <td><?= $row['id_penjualan'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($row['nama_produk']) ?></td>
                                <td><?= htmlspecialchars($row['tenant']) ?></td>
                                <td><?= $row['jumlah_terjual'] ?></td>
                                <td>Rp<?= number_format($row['total_pendapatan'], 0, ',', '.') ?></td>
                                <td><span class="badge bg-success-subtle text-success"><?= htmlspecialchars($row['bulan']) ?></span></td>
                                <td class="text-nowrap">
                                    <a href="penjualan.php?edit=<?= $row['id_penjualan'] ?>" class="btn btn-warning btn-sm rounded-pill px-3">Ubah</a>
                                    <a href="penjualan.php?hapus=<?= $row['id_penjualan'] ?>" class="btn btn-danger btn-sm rounded-pill px-3"
                                        onclick="return confirm('Yakin ingin menghapus data penjualan ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer_admin.php'; ?>