<?php
require_once 'koneksi.php';

if (isset($_POST['kirim_publik'])) {
    $nama   = trim($_POST['nama']);
    $email  = trim($_POST['email']);
    $subjek = trim($_POST['subject']);
    $pesan  = trim($_POST['pesan']);

    if (!empty($nama) && !empty($email) && !empty($subjek) && !empty($pesan)) {
        $n = mysqli_real_escape_string($koneksi, $nama);
        $e = mysqli_real_escape_string($koneksi, $email);
        $s = mysqli_real_escape_string($koneksi, $subjek);
        $p = mysqli_real_escape_string($koneksi, $pesan);
        mysqli_query($koneksi, "INSERT INTO pesan_kontak (nama_lengkap, email, subjek, isi_pesan) VALUES ('$n', '$e', '$s', '$p')");
        header("Location: kontak.php?terkirim=1");
        exit;
    }
}

$daftar_pesan = mysqli_query($koneksi, "SELECT * FROM pesan_kontak ORDER BY id_pesan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - KantinSehati</title>
    <link rel="stylesheet" href="Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/css/bootstrap-icons.min.css">
    <style>
        .contact-form { background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 6px 24px rgba(25, 135, 84, 0.2); }
        .contact-form h4 { color: #198754; }
        .contact-heading { background-color: #e8f5ee; padding: 30px 0; }
    </style>
</head>
<body>
    <div id="header-container"></div>

    <main>
        <section class="contact-heading">
            <div class="container text-center">
                <p class="text-success fw-bold mb-2">HUBUNGI KAMI</p>
                <h2 class="fw-bold">Mari Terhubung dengan Kami</h2>
                <p class="text-secondary mx-auto mb-0" style="max-width: 750px;">
                    Ada pertanyaan, masukan, atau ide kerja sama? Sampaikan melalui formulir di bawah ini.
                </p>
            </div>
        </section>

        <section class="my-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="contact-form">
                            <h4 class="fw-bold mb-3">Kirim Pesan kepada Kami</h4>
                            <?php if (isset($_GET['terkirim'])): ?>
                                <div class="alert alert-success">Pesan berhasil dikirim dan tersimpan ke database!</div>
                            <?php endif; ?>
                            <form method="POST" action="kontak.php">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Subject</label>
                                    <input type="text" name="subject" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Pesan</label>
                                    <textarea name="pesan" class="form-control" rows="4" required></textarea>
                                </div>
                                <button type="submit" name="kirim_publik" class="btn btn-success">
                                    <i class="bi bi-send"></i> Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="bg-white p-4 rounded-3 shadow-sm border">
                            <h4 class="fw-bold text-success mb-3">Aspirasi & Masukan Pengunjung</h4>
                            <?php while ($msg = mysqli_fetch_assoc($daftar_pesan)): ?>
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <strong><?= htmlspecialchars($msg['nama_lengkap']) ?></strong>
                                        <span class="badge bg-success-subtle text-success"><?= htmlspecialchars($msg['subjek']) ?></span>
                                    </div>
                                    <p class="text-muted mb-0 mt-1"><?= htmlspecialchars($msg['isi_pesan']) ?></p>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div id="footer-container"></div>
    <script src="Asset/js/bootstrap.bundle.min.js"></script>
    <script>
        fetch("header.html").then(r => r.text()).then(d => document.getElementById("header-container").innerHTML = d);
        fetch("footer.html").then(r => r.text()).then(d => document.getElementById("footer-container").innerHTML = d);
    </script>
</body>
</html>