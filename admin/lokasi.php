<?php
require_once 'auth.php';
require_once '../koneksi.php';

$judul_halaman = 'Kelola Lokasi';
$error = '';
$edit_data = null;

// CREATE (TAMBAH LOKASI)
if (isset($_POST['tambah'])) {
    $nama_lokasi     = trim($_POST['nama_lokasi']);
    $alamat          = trim($_POST['alamat']);
    $jam_operasional = trim($_POST['jam_operasional']);
    $kontak          = trim($_POST['kontak']);
    $latitude        = trim($_POST['latitude']);
    $longitude       = trim($_POST['longitude']);
    $link_maps       = trim($_POST['link_maps']);

    if (empty($nama_lokasi) || empty($alamat) || empty($jam_operasional) || empty($kontak) || empty($latitude) || empty($longitude)) {
        $error = "Semua kolom lokasi dan koordinat wajib diisi!";
    } else {
        if (empty($link_maps)) {
            $link_maps = "https://maps.google.com/maps?q=" . urlencode($latitude . "," . $longitude);
        }
        $nl  = mysqli_real_escape_string($koneksi, $nama_lokasi);
        $al  = mysqli_real_escape_string($koneksi, $alamat);
        $jo  = mysqli_real_escape_string($koneksi, $jam_operasional);
        $kt  = mysqli_real_escape_string($koneksi, $kontak);
        $lat = mysqli_real_escape_string($koneksi, $latitude);
        $lng = mysqli_real_escape_string($koneksi, $longitude);
        $lm  = mysqli_real_escape_string($koneksi, $link_maps);

        mysqli_query($koneksi, "INSERT INTO lokasi (nama_lokasi, alamat, jam_operasional, kontak, latitude, longitude, link_maps) VALUES ('$nl', '$al', '$jo', '$kt', '$lat', '$lng', '$lm')");
        header("Location: lokasi.php?pesan=ditambah");
        exit;
    }
}

// UPDATE (UBAH LOKASI)
if (isset($_POST['ubah'])) {
    $id_lokasi       = (int) $_POST['id_lokasi'];
    $nama_lokasi     = trim($_POST['nama_lokasi']);
    $alamat          = trim($_POST['alamat']);
    $jam_operasional = trim($_POST['jam_operasional']);
    $kontak          = trim($_POST['kontak']);
    $latitude        = trim($_POST['latitude']);
    $longitude       = trim($_POST['longitude']);
    $link_maps       = trim($_POST['link_maps']);

    if (empty($nama_lokasi) || empty($alamat) || empty($jam_operasional) || empty($kontak) || empty($latitude) || empty($longitude)) {
        $error = "Semua kolom lokasi dan koordinat wajib diisi!";
    } else {
        if (empty($link_maps)) {
            $link_maps = "https://maps.google.com/maps?q=" . urlencode($latitude . "," . $longitude);
        }
        $nl  = mysqli_real_escape_string($koneksi, $nama_lokasi);
        $al  = mysqli_real_escape_string($koneksi, $alamat);
        $jo  = mysqli_real_escape_string($koneksi, $jam_operasional);
        $kt  = mysqli_real_escape_string($koneksi, $kontak);
        $lat = mysqli_real_escape_string($koneksi, $latitude);
        $lng = mysqli_real_escape_string($koneksi, $longitude);
        $lm  = mysqli_real_escape_string($koneksi, $link_maps);

        mysqli_query($koneksi, "UPDATE lokasi SET nama_lokasi='$nl', alamat='$al', jam_operasional='$jo', kontak='$kt', latitude='$lat', longitude='$lng', link_maps='$lm' WHERE id_lokasi=$id_lokasi");
        header("Location: lokasi.php?pesan=diubah");
        exit;
    }
}

// DELETE (HAPUS LOKASI & RAPATKAN ULANG ID)
if (isset($_GET['hapus'])) {
    $id_lokasi = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM lokasi WHERE id_lokasi=$id_lokasi");

    // Urutkan ulang id_lokasi agar tidak loncat saat data baru ditambah
    mysqli_query($koneksi, "SET @urut = 0");
    mysqli_query($koneksi, "UPDATE lokasi SET id_lokasi = (@urut := @urut + 1) ORDER BY id_lokasi ASC");
    mysqli_query($koneksi, "ALTER TABLE lokasi AUTO_INCREMENT = 1");

    header("Location: lokasi.php?pesan=dihapus");
    exit;
}

// AMBIL DATA UNTUK UBAH
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM lokasi WHERE id_lokasi=$id_edit"));
}

$daftar_lokasi = mysqli_query($koneksi, "SELECT * FROM lokasi ORDER BY id_lokasi ASC");

$init_lat = $edit_data ? trim($edit_data['latitude']) : '-6.937914';
$init_lng = $edit_data ? trim($edit_data['longitude']) : '107.607281';
$init_q   = urlencode($init_lat . ',' . $init_lng);

include 'sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="page-breadcrumb">Dashboard / Kelola Lokasi</div>
        <h1 class="page-heading">
            <a href="index.php" class="text-decoration-none text-dark me-1"><i class="bi bi-arrow-left-short"></i></a>
            Kelola Lokasi & Google Maps UMKM
        </h1>
    </div>
    <a href="../lokasi.php" target="_blank" class="btn-teal-pill">
        <i class="bi bi-eye"></i> LIHAT HALAMAN UTS (lokasi.php)
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger rounded-4"><?= htmlspecialchars($error) ?></div>
<?php elseif (isset($_GET['pesan'])): ?>
    <div class="alert alert-success rounded-4">Data lokasi berhasil <?= htmlspecialchars($_GET['pesan']) ?>!</div>
<?php endif; ?>

<div class="row g-4">
    <!-- FORM TAMBAH / UBAH + PRATINJAU GOOGLE MAPS -->
    <div class="col-lg-5">
        <div class="modern-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold text-success mb-0">
                    <?= $edit_data ? 'Ubah Lokasi (ID: ' . $edit_data['id_lokasi'] . ')' : 'Tambah Lokasi Cabang' ?>
                </h5>
                <a href="https://maps.google.com/maps?q=<?= $init_q ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success rounded-pill">
                    <i class="bi bi-box-arrow-up-right"></i> Cari di Maps
                </a>
            </div>

            <div class="mb-2">
                <label class="form-label fw-semibold small text-success mb-1">
                    <i class="bi bi-link-45deg"></i> Tempel Link Google Maps atau Koordinat (otomatis mengisi form):
                </label>
                <input type="text" id="pasteMapsUrl" class="form-control form-control-sm"
                    placeholder="Contoh: https://maps.google.com/maps?q=-6.937914,107.607281">
            </div>

            <div class="mb-3">
                <iframe id="previewGoogleMap"
                    src="https://maps.google.com/maps?q=<?= $init_q ?>&z=16&output=embed"
                    style="width: 100%; height: 220px; border: 2px solid #d1e7dd; border-radius: 12px;"
                    loading="lazy">
                </iframe>
            </div>

            <form method="POST" action="lokasi.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_lokasi" value="<?= $edit_data['id_lokasi'] ?>">
                <?php endif; ?>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Latitude *</label>
                        <input type="text" id="latInput" name="latitude" class="form-control form-control-sm" required
                            value="<?= htmlspecialchars($init_lat) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Longitude *</label>
                        <input type="text" id="lngInput" name="longitude" class="form-control form-control-sm" required
                            value="<?= htmlspecialchars($init_lng) ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lokasi / Gerai *</label>
                    <input type="text" name="nama_lokasi" class="form-control" placeholder="Contoh: KantinSehati Cabang Timur" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama_lokasi']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat Lengkap *</label>
                    <textarea name="alamat" class="form-control" rows="2" required><?= $edit_data ? htmlspecialchars($edit_data['alamat']) : '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Jam Operasional *</label>
                    <input type="text" name="jam_operasional" class="form-control" placeholder="Senin - Jumat, 08.00 - 17.00 WIB" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['jam_operasional']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor Kontak *</label>
                    <input type="text" name="kontak" class="form-control" placeholder="0821-xxxx-xxxx" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['kontak']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Link Google Maps *</label>
                    <input type="url" id="mapsInput" name="link_maps" class="form-control" required
                        value="<?= $edit_data ? htmlspecialchars($edit_data['link_maps']) : 'https://maps.google.com/maps?q=' . $init_q ?>">
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-warning w-100 rounded-pill fw-bold mb-2">Simpan Perubahan</button>
                    <a href="lokasi.php" class="btn btn-outline-secondary w-100 rounded-pill">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success w-100 rounded-pill fw-bold">Simpan Titik Lokasi</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- TABEL DAFTAR LOKASI -->
    <div class="col-lg-7">
        <div class="modern-card p-4">
            <h5 class="fw-bold mb-3">Daftar Titik Lokasi (Tabel: <code>lokasi</code>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lokasi & Koordinat</th>
                            <th>Alamat</th>
                            <th>Kontak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($daftar_lokasi)): ?>
                            <?php $link_cek = 'https://maps.google.com/maps?q=' . urlencode(trim($row['latitude']) . ',' . trim($row['longitude'])); ?>
                            <tr>
                                <td class="fw-bold"><?= $no++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_lokasi']) ?></strong><br>
                                    <a href="<?= $link_cek ?>" target="_blank" rel="noopener noreferrer"
                                       class="badge bg-success-subtle text-success text-decoration-none">
                                        <i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($row['latitude']) ?>, <?= htmlspecialchars($row['longitude']) ?>
                                    </a>
                                </td>
                                <td class="small"><?= htmlspecialchars($row['alamat']) ?></td>
                                <td class="small">
                                    <?= htmlspecialchars($row['jam_operasional']) ?><br>
                                    <span class="text-success fw-semibold"><?= htmlspecialchars($row['kontak']) ?></span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="lokasi.php?edit=<?= $row['id_lokasi'] ?>" class="btn btn-warning btn-sm rounded-pill px-3">Ubah</a>
                                    <a href="lokasi.php?hapus=<?= $row['id_lokasi'] ?>" class="btn btn-danger btn-sm rounded-pill px-3"
                                        onclick="return confirm('Yakin ingin menghapus titik lokasi <?= htmlspecialchars($row['nama_lokasi'], ENT_QUOTES) ?>?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const pasteMapsUrl = document.getElementById('pasteMapsUrl');
    const latInput     = document.getElementById('latInput');
    const lngInput     = document.getElementById('lngInput');
    const mapsInput    = document.getElementById('mapsInput');
    const previewMap   = document.getElementById('previewGoogleMap');

    function perbaruiPratinjauMaps(lat, lng) {
        const latClean = String(lat).trim();
        const lngClean = String(lng).trim();
        if (!latClean || !lngClean) return;

        const qParam = encodeURIComponent(`${latClean},${lngClean}`);
        mapsInput.value = `https://maps.google.com/maps?q=${qParam}`;
        previewMap.src  = `https://maps.google.com/maps?q=${qParam}&z=16&output=embed`;
    }

    pasteMapsUrl.addEventListener('input', function () {
        const teks = this.value.trim();
        if (!teks) return;

        const matchUmum  = teks.match(/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
        const matchPlace = teks.match(/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/);

        const hasil = matchPlace || matchUmum;
        if (hasil) {
            latInput.value = hasil[1];
            lngInput.value = hasil[2];
            perbaruiPratinjauMaps(hasil[1], hasil[2]);
        }
    });

    latInput.addEventListener('change', () => perbaruiPratinjauMaps(latInput.value, lngInput.value));
    lngInput.addEventListener('change', () => perbaruiPratinjauMaps(latInput.value, lngInput.value));
</script>

<?php include 'footer_admin.php'; ?>