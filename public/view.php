<?php
$token = $_GET['t'] ?? '';
if (!$token) { echo "Token required"; exit; }

require __DIR__ . '/../src/db.php';
$stmt = $pdo->prepare("SELECT * FROM tracking_events WHERE token = ? ORDER BY created_at DESC LIMIT 100");
$stmt->execute([$token]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>History lokasi</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>#map { height: 600px; }</style>
</head>
<body>
  <h2>History lokasi token: <?php echo htmlspecialchars($token); ?></h2>
  <div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const events = <?php echo json_encode($events); ?>;
const map = L.map('map').setView([0,0], 2);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19
}).addTo(map);

let bounds = [];
events.forEach(e => {
  if (e.latitude && e.longitude) {
    const lat = parseFloat(e.latitude);
    const lng = parseFloat(e.longitude);
    const marker = L.marker([lat,lng]).addTo(map);
    marker.bindPopup(`lat: ${lat}, lng: ${lng}<br>time: ${e.created_at}<br>ip: ${e.ip}`);
    bounds.push([lat,lng]);
  }
});
if (bounds.length) map.fitBounds(bounds);
</script>
</body>
</html>
