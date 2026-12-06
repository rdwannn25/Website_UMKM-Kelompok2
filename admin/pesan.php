<?php
require_once '../koneksi.php';
$judul_halaman = 'Kelola Pesan';
$error = '';
$edit_data = null;

if (isset($_POST['tambah'])) {
    $nama   = trim($_POST['nama_lengkap']);
    $email  = trim($_POST['email']);
    $subjek = trim($_POST['subjek']);
    $pesan  = trim($_POST['isi_pesan']);

    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
        $error = "Semua kolom pesan wajib diisi!";
    } else {
        $n = mysqli_real_escape_string($koneksi, $nama);
        $e = mysqli_real_escape_string($koneksi, $email);
        $s = mysqli_real_escape_string($koneksi, $subjek);
        $p = mysqli_real_escape_string($koneksi, $pesan);
        mysqli_query($koneksi, "INSERT INTO pesan_kontak (nama_lengkap, email, subjek, isi_pesan) VALUES ('$n', '$e', '$s', '$p')");
        header("Location: pesan.php?pesan=ditambah");
        exit;
    }
}

if (isset($_POST['ubah'])) {
    $id_pesan = (int) $_POST['id_pesan'];
    $nama     = trim($_POST['nama_lengkap']);
    $email    = trim($_POST['email']);
    $subjek   = trim($_POST['subjek']);
    $pesan    = trim($_POST['isi_pesan']);

    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
        $error = "Semua kolom pesan wajib diisi!";
    } else {
        $n = mysqli_real_escape_string($koneksi, $nama);
        $e = mysqli_real_escape_string($koneksi, $email);
        $s = mysqli_real_escape_string($koneksi, $subjek);
        $p = mysqli_real_escape_string($koneksi, $pesan);
        mysqli_query($koneksi, "UPDATE pesan_kontak SET nama_lengkap='$n', email='$e', subjek='$s', isi_pesan='$p' WHERE id_pesan=$id_pesan");
        header("Location: pesan.php?pesan=diubah");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id_pesan = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pesan_kontak WHERE id_pesan=$id_pesan");
    header("Location: pesan.php?pesan=dihapus");
    exit;
}

if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pesan_kontak WHERE id_pesan=$id_edit"));
}

$daftar_pesan = mysqli_query($koneksi, "SELECT * FROM pesan_kontak ORDER BY id_pesan DESC");
include 'sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="page-breadcrumb">Dashboard / Kelola Pesan</div>
        <h1 class="page-heading">
            <a href="index.php" class="text-decoration-none text-dark me-1"><i class="bi bi-arrow-left-short"></i></a>
            Kelola Pesan & Aspirasi
        </h1>
    </div>
    <a href="../kontak.php" target="_blank" class="btn-teal-pill">
        <i class="bi bi-eye"></i> LIHAT HALAMAN UTS (kontak.php)
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger rounded-4"><?= $error ?></div>
<?php elseif (isset($_GET['pesan'])): ?>
    <div class="alert alert-success rounded-4">Data pesan berhasil <?= htmlspecialchars($_GET['pesan']) ?>!</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="modern-card p-4">
            <h5 class="fw-bold text-success mb-3">
                <?= $edit_data ? 'Ubah Pesan (ID: ' . $edit_data['id_pesan'] . ')' : 'Tambah Pesan / Aspirasi' ?>
            </h5>
            <form method="POST" action="pesan.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_pesan" value="<?= $edit_data['id_pesan'] ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama_lengkap']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email *</label>
                    <input type="email" name="email" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['email']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Subjek *</label>
                    <input type="text" name="subjek" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['subjek']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Isi Pesan *</label>
                    <textarea name="isi_pesan" class="form-control" rows="3" required><?= $edit_data ? htmlspecialchars($edit_data['isi_pesan']) : '' ?></textarea>
                </div>
                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-warning w-100 rounded-pill fw-bold mb-2">Simpan Perubahan</button>
                    <a href="pesan.php" class="btn btn-outline-secondary w-100 rounded-pill">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success w-100 rounded-pill fw-bold">Simpan Pesan</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="modern-card p-4">
            <h5 class="fw-bold mb-3">Daftar Pesan Masuk (Tabel: <code>pesan_kontak</code>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Pengirim</th>
                            <th>Subjek</th>
                            <th>Pesan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($daftar_pesan)): ?>
                            <tr>
                                <td><?= $row['id_pesan'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_lengkap']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                                </td>
                                <td><span class="badge bg-success-subtle text-success"><?= htmlspecialchars($row['subjek']) ?></span></td>
                                <td><?= htmlspecialchars($row['isi_pesan']) ?></td>
                                <td class="text-nowrap">
                                    <a href="pesan.php?edit=<?= $row['id_pesan'] ?>" class="btn btn-warning btn-sm rounded-pill px-3">Ubah</a>
                                    <a href="pesan.php?hapus=<?= $row['id_pesan'] ?>" class="btn btn-danger btn-sm rounded-pill px-3"
                                        onclick="return confirm('Yakin ingin menghapus pesan ini?')">Hapus</a>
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