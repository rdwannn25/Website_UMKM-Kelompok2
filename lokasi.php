<?php
require_once 'koneksi.php';

$daftar_lokasi = mysqli_query($koneksi, "SELECT * FROM lokasi ORDER BY id_lokasi ASC");
$semua_lokasi = [];
while ($row = mysqli_fetch_assoc($daftar_lokasi)) {
    $semua_lokasi[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasi UMKM - KantinSehati</title>
    <link rel="stylesheet" href="Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <style>
        .hero {
            background-color: #e8f5ee;
            padding: 45px 0;
            text-align: center;
        }
        .hero h1 {
            font-weight: bold;
            color: #198754;
        }
        .location-card, .map-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }
        #petaGoogleCabang {
            width: 100%;
            height: 460px;
            border-radius: 8px;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div id="header-container"></div>

    <section class="hero">
        <div class="container">
            <h1>Lokasi UMKM Kami</h1>
            <p class="mt-3 mb-0">Temukan lokasi usaha kami dan kunjungi secara langsung.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- KOLOM KIRI: DAFTAR KARTU CABANG TOKO -->
                <div class="col-md-5">
                    <?php if (empty($semua_lokasi)): ?>
                        <div class="location-card text-center text-muted">
                            Belum ada data lokasi cabang yang ditambahkan.
                        </div>
                    <?php else: ?>
                        <?php $nomor_cabang = 1; ?>
                        <?php foreach ($semua_lokasi as $lok): ?>
                            <?php
                            $koordinat = trim($lok['latitude']) . ',' . trim($lok['longitude']);
                            $url_gmaps = 'https://maps.google.com/maps?q=' . urlencode($koordinat);
                            ?>
                            <div class="location-card mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h4 class="text-success fw-bold mb-0">
                                        <i class="bi bi-shop"></i> <?= htmlspecialchars($lok['nama_lokasi']) ?>
                                    </h4>
                                    <span class="badge bg-success-subtle text-success">Cabang #<?= $nomor_cabang++ ?></span>
                                </div>

                                <p class="small text-muted mb-3">
                                    <i class="bi bi-pin-map-fill text-success"></i>
                                    Koordinat: <?= htmlspecialchars($lok['latitude']) ?>, <?= htmlspecialchars($lok['longitude']) ?>
                                </p>

                                <p class="mb-2">
                                    <i class="bi bi-geo-alt-fill text-success me-2"></i>
                                    <strong>Alamat:</strong> <?= htmlspecialchars($lok['alamat']) ?>
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-clock-fill text-success me-2"></i>
                                    <strong>Jam Operasional:</strong> <?= htmlspecialchars($lok['jam_operasional']) ?>
                                </p>
                                <p class="mb-3">
                                    <i class="bi bi-telephone-fill text-success me-2"></i>
                                    <strong>Kontak:</strong> <?= htmlspecialchars($lok['kontak']) ?>
                                </p>

                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-success w-50"
                                        onclick="fokusKeCabang(<?= (int) $lok['id_lokasi'] ?>)">
                                        <i class="bi bi-geo-alt"></i> Sorot di Peta
                                    </button>
                                    <a href="<?= $url_gmaps ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success w-50">
                                        <i class="bi bi-sign-turn-right"></i> Petunjuk Arah
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- KOLOM KANAN: SATU PETA GOOGLE MAPS DENGAN SEMUA TITIK CABANG -->
                <div class="col-md-7">
                    <div class="map-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span class="fw-bold text-success">
                                <i class="bi bi-geo-alt-fill"></i> Google Maps Lokasi Cabang (<?= count($semua_lokasi) ?> Titik)
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="tampilkanSemuaTitik()">
                                <i class="bi bi-arrows-fullscreen"></i> Lihat Semua Cabang
                            </button>
                        </div>
                        <div id="petaGoogleCabang"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="footer-container"></div>

    <script src="Asset/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        fetch("header.html").then(r => r.text()).then(d => document.getElementById("header-container").innerHTML = d);
        fetch("footer.html").then(r => r.text()).then(d => document.getElementById("footer-container").innerHTML = d);

        const dataLokasi = <?= json_encode($semua_lokasi, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

        // Inisialisasi peta dengan layer Google Maps (tanpa API Key)
        const map = L.map('petaGoogleCabang').setView([-6.937914, 107.607281], 14);
        L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps'
        }).addTo(map);

        // Ikon pin merah khas Google Maps
        const ikonPinGoogle = L.icon({
            iconUrl: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="44" viewBox="0 0 32 44">
                    <path fill="#EA4335" stroke="#B31412" stroke-width="1.5" d="M16 1C8.27 1 2 7.27 2 15c0 10.5 14 27 14 27s14-16.5 14-27C30 7.27 23.73 1 16 1z"/>
                    <circle cx="16" cy="15" r="5.5" fill="#801310"/>
                </svg>
            `),
            iconSize: [32, 44],
            iconAnchor: [16, 44],
            popupAnchor: [0, -40]
        });

        const grupMarker = L.featureGroup().addTo(map);
        const markerById = {};

        function escapeHtml(teks) {
            const div = document.createElement('div');
            div.textContent = teks ?? '';
            return div.innerHTML;
        }

        // Pasang SEMUA titik cabang secara bersamaan ke atas Google Maps
        dataLokasi.forEach(function (lok) {
            const lat = parseFloat(lok.latitude);
            const lng = parseFloat(lok.longitude);

            if (!isNaN(lat) && !isNaN(lng)) {
                const linkRute = `https://maps.google.com/maps?q=${encodeURIComponent(lat + ',' + lng)}`;
                const isiPopup = `
                    <div style="min-width: 200px; font-family: 'Segoe UI', Arial, sans-serif;">
                        <strong style="color: #198754; font-size: 14px;">${escapeHtml(lok.nama_lokasi)}</strong><br>
                        <small class="text-muted d-block mt-1">${escapeHtml(lok.alamat)}</small>
                        <small class="d-block mt-1"><b>Jam:</b> ${escapeHtml(lok.jam_operasional)}</small>
                        <small class="d-block mb-2"><b>Kontak:</b> ${escapeHtml(lok.kontak)}</small>
                        <a href="${linkRute}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-success btn-sm text-white w-100" style="font-size: 12px;">
                           Buka di Google Maps
                        </a>
                    </div>
                `;

                const marker = L.marker([lat, lng], { icon: ikonPinGoogle }).bindPopup(isiPopup);
                marker.addTo(grupMarker);
                markerById[lok.id_lokasi] = marker;
            }
        });

        function tampilkanSemuaTitik() {
            if (grupMarker.getLayers().length > 0) {
                map.fitBounds(grupMarker.getBounds(), { padding: [50, 50], maxZoom: 16 });
            }
        }

        function fokusKeCabang(idLokasi) {
            const marker = markerById[idLokasi];
            if (marker) {
                map.flyTo(marker.getLatLng(), 17, { duration: 0.7 });
                marker.openPopup();
            }
        }

        tampilkanSemuaTitik();
    </script>
</body>
</html>