<?php
require_once '../koneksi.php';
$judul_halaman = 'Kelola Keunggulan';
$error = '';
$edit_data = null;

if (isset($_POST['tambah'])) {
    $judul     = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $ikon      = trim($_POST['ikon']);
    if (empty($judul) || empty($deskripsi) || empty($ikon)) {
        $error = "Judul, deskripsi, dan ikon wajib diisi!";
    } else {
        $j = mysqli_real_escape_string($koneksi, $judul);
        $d = mysqli_real_escape_string($koneksi, $deskripsi);
        $i = mysqli_real_escape_string($koneksi, $ikon);
        mysqli_query($koneksi, "INSERT INTO keunggulan (judul, deskripsi, ikon) VALUES ('$j', '$d', '$i')");
        header("Location: keunggulan.php?pesan=ditambah");
        exit;
    }
}

if (isset($_POST['ubah'])) {
    $id_keunggulan = (int) $_POST['id_keunggulan'];
    $judul         = trim($_POST['judul']);
    $deskripsi     = trim($_POST['deskripsi']);
    $ikon          = trim($_POST['ikon']);
    if (empty($judul) || empty($deskripsi) || empty($ikon)) {
        $error = "Judul, deskripsi, dan ikon wajib diisi!";
    } else {
        $j = mysqli_real_escape_string($koneksi, $judul);
        $d = mysqli_real_escape_string($koneksi, $deskripsi);
        $i = mysqli_real_escape_string($koneksi, $ikon);
        mysqli_query($koneksi, "UPDATE keunggulan SET judul='$j', deskripsi='$d', ikon='$i' WHERE id_keunggulan=$id_keunggulan");
        header("Location: keunggulan.php?pesan=diubah");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id_keunggulan = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM keunggulan WHERE id_keunggulan=$id_keunggulan");
    header("Location: keunggulan.php?pesan=dihapus");
    exit;
}

if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM keunggulan WHERE id_keunggulan=$id_edit"));
}

$daftar_keunggulan = mysqli_query($koneksi, "SELECT * FROM keunggulan ORDER BY id_keunggulan DESC");
include 'sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="page-breadcrumb">Dashboard / Kelola Keunggulan</div>
        <h1 class="page-heading">
            <a href="index.php" class="text-decoration-none text-dark me-1"><i class="bi bi-arrow-left-short"></i></a>
            Kelola Keunggulan Kantin
        </h1>
    </div>
    <a href="../tentangKami.php" target="_blank" class="btn-teal-pill">
        <i class="bi bi-eye"></i> LIHAT HALAMAN UTS (tentangKami.php)
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger rounded-4"><?= $error ?></div>
<?php elseif (isset($_GET['pesan'])): ?>
    <div class="alert alert-success rounded-4">Data keunggulan berhasil <?= htmlspecialchars($_GET['pesan']) ?>!</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="modern-card p-4">
            <h5 class="fw-bold text-success mb-3">
                <?= $edit_data ? 'Ubah Keunggulan (ID: ' . $edit_data['id_keunggulan'] . ')' : 'Tambah Keunggulan' ?>
            </h5>
            <form method="POST" action="keunggulan.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_keunggulan" value="<?= $edit_data['id_keunggulan'] ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Judul Keunggulan *</label>
                    <input type="text" name="judul" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['judul']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Deskripsi *</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?= $edit_data ? htmlspecialchars($edit_data['deskripsi']) : '' ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Ikon Bootstrap *</label>
                    <select name="ikon" class="form-select" required>
                        <option value="bi-apple" <?= ($edit_data && $edit_data['ikon'] == 'bi-apple') ? 'selected' : '' ?>>Apel / Gizi (bi-apple)</option>
                        <option value="bi-shield-check" <?= ($edit_data && $edit_data['ikon'] == 'bi-shield-check') ? 'selected' : '' ?>>Perisai / Higienis (bi-shield-check)</option>
                        <option value="bi-heart-pulse" <?= ($edit_data && $edit_data['ikon'] == 'bi-heart-pulse') ? 'selected' : '' ?>>Kesehatan (bi-heart-pulse)</option>
                        <option value="bi-star-fill" <?= ($edit_data && $edit_data['ikon'] == 'bi-star-fill') ? 'selected' : '' ?>>Bintang / Kualitas (bi-star-fill)</option>
                    </select>
                </div>
                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-warning w-100 rounded-pill fw-bold mb-2">Simpan Perubahan</button>
                    <a href="keunggulan.php" class="btn btn-outline-secondary w-100 rounded-pill">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success w-100 rounded-pill fw-bold">Simpan Keunggulan</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="modern-card p-4">
            <h5 class="fw-bold mb-3">Daftar Keunggulan (Tabel: <code>keunggulan</code>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Ikon</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($daftar_keunggulan)): ?>
                            <tr>
                                <td><?= $row['id_keunggulan'] ?></td>
                                <td class="text-center text-success fs-4"><i class="bi <?= htmlspecialchars($row['ikon']) ?>"></i></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['judul']) ?></td>
                                <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                                <td class="text-nowrap">
                                    <a href="keunggulan.php?edit=<?= $row['id_keunggulan'] ?>" class="btn btn-warning btn-sm rounded-pill px-3">Ubah</a>
                                    <a href="keunggulan.php?hapus=<?= $row['id_keunggulan'] ?>" class="btn btn-danger btn-sm rounded-pill px-3"
                                        onclick="return confirm('Yakin ingin menghapus keunggulan ini?')">Hapus</a>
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