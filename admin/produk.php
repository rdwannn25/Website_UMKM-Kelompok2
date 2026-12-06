<?php
require_once '../koneksi.php';
$judul_halaman = 'Kelola Produk';
$error = '';
$edit_data = null;

if (isset($_POST['tambah'])) {
    $nama_produk = trim($_POST['nama_produk']);
    $kategori    = trim($_POST['kategori']);
    $harga       = trim($_POST['harga']);
    $deskripsi   = trim($_POST['deskripsi']);
    $gambar      = trim($_POST['gambar']);

    if (empty($nama_produk) || empty($kategori) || empty($harga) || empty($deskripsi) || empty($gambar)) {
        $error = "Semua kolom wajib diisi sebelum menyimpan data!";
    } else {
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama_produk);
        $kat_sql   = mysqli_real_escape_string($koneksi, $kategori);
        $harga_sql = (int) $harga;
        $desk_sql  = mysqli_real_escape_string($koneksi, $deskripsi);
        $gbr_sql   = mysqli_real_escape_string($koneksi, $gambar);

        mysqli_query($koneksi, "INSERT INTO produk (nama_produk, kategori, harga, deskripsi, gambar) VALUES ('$nama_sql', '$kat_sql', $harga_sql, '$desk_sql', '$gbr_sql')");
        header("Location: produk.php?pesan=ditambah");
        exit;
    }
}

if (isset($_POST['ubah'])) {
    $id_produk   = (int) $_POST['id_produk'];
    $nama_produk = trim($_POST['nama_produk']);
    $kategori    = trim($_POST['kategori']);
    $harga       = trim($_POST['harga']);
    $deskripsi   = trim($_POST['deskripsi']);
    $gambar      = trim($_POST['gambar']);

    if (empty($nama_produk) || empty($kategori) || empty($harga) || empty($deskripsi) || empty($gambar)) {
        $error = "Semua kolom wajib diisi saat mengubah data!";
    } else {
        $nama_sql  = mysqli_real_escape_string($koneksi, $nama_produk);
        $kat_sql   = mysqli_real_escape_string($koneksi, $kategori);
        $harga_sql = (int) $harga;
        $desk_sql  = mysqli_real_escape_string($koneksi, $deskripsi);
        $gbr_sql   = mysqli_real_escape_string($koneksi, $gambar);

        mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama_sql', kategori='$kat_sql', harga=$harga_sql, deskripsi='$desk_sql', gambar='$gbr_sql' WHERE id_produk=$id_produk");
        header("Location: produk.php?pesan=diubah");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id_produk = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk=$id_produk");
    header("Location: produk.php?pesan=dihapus");
    exit;
}

if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk=$id_edit"));
}

$daftar_produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC");
include 'sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="page-breadcrumb">Dashboard / Kelola Produk</div>
        <h1 class="page-heading">
            <a href="index.php" class="text-decoration-none text-dark me-1"><i class="bi bi-arrow-left-short"></i></a>
            Kelola Data Produk
        </h1>
    </div>
    <a href="../kategori.php" target="_blank" class="btn-teal-pill">
        <i class="bi bi-eye"></i> LIHAT HALAMAN UTS (kategori.php)
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger rounded-4"><?= $error ?></div>
<?php elseif (isset($_GET['pesan'])): ?>
    <div class="alert alert-success rounded-4">Data produk berhasil <?= htmlspecialchars($_GET['pesan']) ?>!</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="modern-card p-4">
            <h5 class="fw-bold text-success mb-3">
                <?= $edit_data ? 'Ubah Produk (ID: ' . $edit_data['id_produk'] . ')' : 'Tambah Produk Baru' ?>
            </h5>
            <form method="POST" action="produk.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_produk" value="<?= $edit_data['id_produk'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Produk *</label>
                    <input type="text" name="nama_produk" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama_produk']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kategori Kedai *</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kedai --</option>
                        <option value="kedai-mbak-e" <?= ($edit_data && $edit_data['kategori'] == 'kedai-mbak-e') ? 'selected' : '' ?>>Kedai Mbak E</option>
                        <option value="kantin-gudeg" <?= ($edit_data && $edit_data['kategori'] == 'kantin-gudeg') ? 'selected' : '' ?>>Kantin Gudeg</option>
                        <option value="jajan-di-teteh" <?= ($edit_data && $edit_data['kategori'] == 'jajan-di-teteh') ? 'selected' : '' ?>>Jajan di Teteh</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-control" min="500" required
                        value="<?= $edit_data ? $edit_data['harga'] : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Deskripsi *</label>
                    <textarea name="deskripsi" class="form-control" rows="2" required><?= $edit_data ? htmlspecialchars($edit_data['deskripsi']) : '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">URL Gambar *</label>
                    <input type="text" name="gambar" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['gambar']) : '' ?>">
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-warning w-100 rounded-pill fw-bold mb-2">Simpan Perubahan</button>
                    <a href="produk.php" class="btn btn-outline-secondary w-100 rounded-pill">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success w-100 rounded-pill fw-bold">Simpan Produk</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="modern-card p-4">
            <h5 class="fw-bold mb-3">Daftar Produk (Tabel: <code>produk</code>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($daftar_produk)): ?>
                            <tr>
                                <td><?= $row['id_produk'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_produk']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($row['deskripsi']) ?></small>
                                </td>
                                <td><span class="badge bg-success-subtle text-success"><?= htmlspecialchars($row['kategori']) ?></span></td>
                                <td class="fw-semibold">Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td class="text-nowrap">
                                    <a href="produk.php?edit=<?= $row['id_produk'] ?>" class="btn btn-warning btn-sm rounded-pill px-3">Ubah</a>
                                    <a href="produk.php?hapus=<?= $row['id_produk'] ?>" class="btn btn-danger btn-sm rounded-pill px-3"
                                        onclick="return confirm('Yakin ingin menghapus produk <?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>?')">Hapus</a>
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