<?php
include 'koneksi.php';
session_start();

$id_pesanan = $_GET['id'] ?? die("ID Tidak Ada");

$query = "SELECT p.*, u.alamat AS alamat_user FROM pesanan p 
          LEFT JOIN user u ON p.nama_pemesan = u.nama_lengkap 
          WHERE p.id_pesanan = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_pesanan);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

// Pastikan alamat tidak kosong agar bisa dicari di peta
$alamat_tujuan = !empty($pesanan['alamat']) ? $pesanan['alamat'] : ($pesanan['alamat_user'] ?? '');
$status_aktif  = strtolower($pesanan['status_pengiriman'] ?? '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan #<?php echo $id_pesanan; ?></title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f6f6f6; margin: 0; }
        .shopee-box { max-width: 500px; margin: auto; background: #fff; min-height: 100vh; position: relative; }
        .header-orange { background: #ee4d2d; color: white; padding: 15px; position: sticky; top: 0; z-index: 1100; }
        #map { height: 400px; width: 100%; z-index: 1; border-bottom: 3px solid #ee4d2d; }
        .leaflet-routing-container { display: none !important; }
        .info-pengiriman { 
            padding: 25px 20px; background: white; border-radius: 25px 25px 0 0; 
            margin-top: -30px; position: relative; z-index: 1050; 
            box-shadow: 0 -10px 20px rgba(0,0,0,0.1); 
        }
        .badge-status { background: #e3f9eb; color: #26aa99; padding: 6px 15px; border-radius: 50px; font-weight: bold; border: 1px solid #26aa99; }
    </style>
</head>
<body>

<div class="shopee-box shadow">
    <div class="header-orange">
        <div class="d-flex align-items-center gap-3">
            <a href="riwayat.php" class="text-white"><i class="bi bi-arrow-left fs-4"></i></a>
            <span class="fw-bold">Lacak Pesanan #<?php echo $id_pesanan; ?></span>
        </div>
    </div>

    <div id="map"></div>

    <div class="info-pengiriman">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="badge-status text-uppercase">
                <i class="bi bi-truck me-1"></i> <?php echo $pesanan['status_pengiriman']; ?>
            </div>
            <small class="text-muted">ID: MH-<?php echo $id_pesanan; ?></small>
        </div>

        <div class="d-flex gap-3 mb-3">
            <i class="bi bi-geo-alt-fill text-danger fs-3"></i>
            <div>
                <div class="fw-bold">Alamat Tujuan Pelanggan</div>
                <div class="small text-muted" id="txtAlamat"><?php echo htmlspecialchars($alamat_tujuan); ?></div>
            </div>
        </div>

        <?php if(strpos($status_aktif, 'kirim') !== false): ?>
            <div class="alert alert-primary py-2 small fw-bold mb-0">
                <marquee scrollamount="5">Kurir sedang dalam perjalanan menuju lokasi Anda...</marquee>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

<script>
    // 1. Koordinat Toko (Awal)
    var tokoLat = -2.9904; 
    var tokoLon = 104.7225;
    var alamatTujuan = "<?php echo addslashes($alamat_tujuan); ?>";
    var status = "<?php echo $status_aktif; ?>";

    var map = L.map('map', { zoomControl: false }).setView([tokoLat, tokoLon], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    // Marker Kurir (Warna Biru Standar)
    var markerKurir = L.marker([tokoLat, tokoLon]).addTo(map).bindPopup("<b>Kurir Miedhohir</b>");

    // 2. Cari Lokasi Pelanggan Menggunakan Nominatim
    if (alamatTujuan.trim() !== "") {
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(alamatTujuan)}`)
        .then(res => res.json())
        .then(data => {
            if (data.length > 0) {
                var destLat = parseFloat(data[0].lat);
                var destLon = parseFloat(data[0].lon);

                // TAMBAHKAN MARKER MERAH UNTUK PELANGGAN
                var markerPelanggan = L.marker([destLat, destLon], {
                    icon: L.icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    })
                }).addTo(map).bindPopup("<b>Lokasi Anda</b><br>" + alamatTujuan).openPopup();

                // 3. Buat Rute Antara Toko dan Pelanggan
                var routing = L.Routing.control({
                    waypoints: [
                        L.latLng(tokoLat, tokoLon), 
                        L.latLng(destLat, destLon)
                    ],
                    createMarker: function() { return null; },
                    addWaypoints: false,
                    lineOptions: { styles: [{ color: '#ee4d2d', weight: 6, opacity: 0.7 }] }
                }).addTo(map);

                routing.on('routesfound', function(e) {
                    var steps = e.routes[0].coordinates;
                    
                    // OTOMATIS ZOOM agar kedua marker masuk layar
                    var group = new L.featureGroup([markerKurir, markerPelanggan]);
                    map.fitBounds(group.getBounds().pad(0.3));

                    // 4. Jalankan Animasi jika status mengandung kata "kirim"
                    if (status.includes("kirim")) {
                        var i = 0;
                        function move() {
                            if (i < steps.length) {
                                markerKurir.setLatLng([steps[i].lat, steps[i].lng]);
                                i++;
                                setTimeout(move, 40); // Kecepatan gerak
                            } else {
                                // Simulasi ulang setelah 5 detik sampai
                                setTimeout(() => { i = 0; move(); }, 5000);
                            }
                        }
                        move();
                    } else if (status.includes("sampai") || status.includes("selesai")) {
                        markerKurir.setLatLng([destLat, destLon]);
                    }
                });
            } else {
                alert("Alamat '" + alamatTujuan + "' tidak ditemukan di peta. Pastikan alamat di database sudah lengkap.");
            }
        })
        .catch(err => console.error("Gagal memproses alamat:", err));
    }
</script>
</body>
</html>