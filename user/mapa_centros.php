<?php
// user/mapa_centros.php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Centros Cercanos | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-sA+e2r2zv0Y4x3p3q2QmQZcFZ1p1QbL3m3k7f3o5v+A=" crossorigin=""/>
  <style>
    #map { height: 70vh; border-radius:12px; box-shadow:0 8px 24px rgba(2,6,23,0.06); }
    .map-legend { margin-top:10px; }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container">
  <h2>Centros de Donación Cercanos 🗺️</h2>
  <p class="small">El mapa muestra los centros registrados y su ubicación. Puedes acercar/alejar y hacer clic en los marcadores para más info.</p>
  <div id="map" style="height:80vh; width:100%;"></div>
  <div class="map-legend">
    <small>Si no ves marcadores, revisa que los centros en la BD tengan coordendas (tabla <code>centros_coordenadas</code>).</small>
  </div>
</main>

<?php include '../includes/footer.php'; ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
  integrity="sha256-pZc8bC9Yx+3Zb1u0Yn3wGYq0sV2Pl6p3R8Qw1R0xq1M=" crossorigin=""></script>
<script>
// js para mapa
document.addEventListener('DOMContentLoaded', function(){
  // crear mapa centrado en Colombia (promedio)
  var map = L.map('map').setView([4.6, -74.08], 6);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  // obtener centros desde API local
  fetch('../centros_api.php')
    .then(res => res.json())
    .then(data => {
      if (data && data.centros) {
        data.centros.forEach(c => {
          if (c.lat && c.lng) {
            const marker = L.marker([c.lat, c.lng]).addTo(map);
            const popupHtml = `<strong>${c.nombre}</strong><br>${c.direccion}<br>${c.ciudad}<br>Tel: ${c.telefono}<br><a href="https://www.google.com/maps/dir/?api=1&destination=${c.lat},${c.lng}" target="_blank">Cómo llegar</a>`;
            marker.bindPopup(popupHtml);
          }
        });
        // si hay centros, centrar en el primero
        if (data.centros.length > 0) {
          const first = data.centros.find(cc => cc.lat && cc.lng);
          if (first) map.setView([first.lat, first.lng], 12);
        }
      }
    })
    .catch(err => {
      console.error('Error cargando centros:', err);
      alert('No se pudo cargar los centros. Revisa la consola.');
    });
});
</script>
</body>
</html>
