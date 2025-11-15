<?php
// user/campana_detalle.php
require_once '../includes/conexion.php';
session_start();

// Validar parámetro
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: ../campanas.php");
  exit;
}

$id_campana = intval($_GET['id']);
$stmt = $conn->prepare("SELECT id_campana, titulo, descripcion, fecha_inicio, fecha_fin, imagen_url, ubicacion FROM campanas WHERE id_campana = ?");
$stmt->bind_param("i", $id_campana);
$stmt->execute();
$res = $stmt->get_result();
$campana = $res->fetch_assoc();

if (!$campana) {
  header("Location: ../campanas.php");
  exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($campana['titulo']); ?> | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <style>
    .detalle-container {
      background:#fff; border-radius:14px; box-shadow:0 6px 20px rgba(0,0,0,0.08);
      overflow:hidden; padding:1.2rem; margin-top:1.2rem;
    }
    .detalle-container img {
      width:100%; height:320px; object-fit:cover; border-radius:10px;
    }
    .meta { display:flex; flex-wrap:wrap; gap:1rem; margin-top:0.8rem; color:#555; font-size:0.9rem; }
    .meta span { background:#f3f4f6; padding:4px 10px; border-radius:999px; }
    .descripcion { margin-top:1rem; line-height:1.5; font-size:1.05rem; color:#333; }
    .volver { display:inline-block; margin-top:1.5rem; color:#1976d2; text-decoration:none; }
    .volver:hover { text-decoration:underline; }
    #mapa { height:300px; width:100%; border-radius:12px; margin-top:1rem; }
    @media(max-width:768px){ .detalle-container img{ height:220px; } }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container">
  <a href="../user/campanas.php" class="volver">← Volver a campañas</a>

  <div class="detalle-container">
    <?php if(!empty($campana['imagen_url'])): ?>
      <img src="<?= htmlspecialchars($campana['imagen_url']); ?>" alt="<?= htmlspecialchars($campana['titulo']); ?>">
    <?php else: ?>
      <img src="https://via.placeholder.com/800x400?text=Campaña+DonAR+" alt="Campaña DonAR+">
    <?php endif; ?>

    <h2 style="margin-top:1rem;"><?= htmlspecialchars($campana['titulo']); ?></h2>

    <div class="meta">
      <span>🗓️ Inicio: <?= date('d/m/Y', strtotime($campana['fecha_inicio'])); ?></span>
      <span>🏁 Fin: <?= date('d/m/Y', strtotime($campana['fecha_fin'])); ?></span>
    </div>

    <div class="descripcion">
      <?= nl2br(htmlspecialchars($campana['descripcion'])); ?>
    </div>

    <?php if(!empty($campana['ubicacion'])): ?>
      <h3 style="margin-top:1.4rem;">📍 Ubicación</h3>
      <p><strong><?= htmlspecialchars($campana['ubicacion']); ?></strong></p>
      <div id="mapa"></div>
    <?php endif; ?>

    <div style="margin-top:1.5rem; text-align:right;">
      <button class="btn-primary" onclick="alert('¡Gracias por tu interés! Pronto podrás registrarte para participar.');">🤝 Participar</button>
    </div>
  </div>
</main>

<?php include '../includes/footer.php'; ?>

<script>
<?php if(!empty($campana['ubicacion'])): ?>
// Convertimos la ubicación en coordenadas usando el servicio Nominatim de OpenStreetMap
async function cargarMapa() {
  const ubicacion = <?= json_encode($campana['ubicacion']); ?>;
  const mapa = L.map('mapa').setView([3.4516, -76.5320], 13); // posición inicial (Cali, por defecto)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(mapa);

  try {
    const resp = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(ubicacion)}`);
    const data = await resp.json();
    if (data.length > 0) {
      const { lat, lon, display_name } = data[0];
      mapa.setView([lat, lon], 15);
      L.marker([lat, lon]).addTo(mapa)
        .bindPopup(`<strong>${display_name}</strong>`)
        .openPopup();
    }
  } catch(e) {
    console.error("Error al cargar ubicación:", e);
  }
}
window.addEventListener('load', cargarMapa);
<?php endif; ?>
</script>

</body>
</html>
