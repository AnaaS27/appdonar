<?php
// user/carnet.php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}
$id_usuario = $_SESSION['id_usuario'];

// obtener datos del donante y usuario
$stmt = $conn->prepare("SELECT d.id_donante, u.nombre_completo, d.tipo_sangre, d.factor_rh, d.ultima_donacion, d.avatar FROM donantes d JOIN usuarios u ON u.id_usuario = d.id_usuario WHERE d.id_usuario = ? LIMIT 1");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    die("No se encontró información de donante. Completa tu perfil.");
}
$d = $res->fetch_assoc();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Carnet Virtual | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    .carnet { max-width:420px; margin:2rem auto; background:#fff; border-radius:12px; padding:1rem; box-shadow:0 16px 40px rgba(2,6,23,0.08); text-align:center; }
    .avatar { width:110px; height:110px; border-radius:999px; object-fit:cover; border:4px solid #fff; box-shadow:0 8px 24px rgba(2,6,23,0.06); }
    .qr { margin-top:12px; }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container">
  <div class="carnet">
    <?php if (!empty($d['avatar'])): ?>
      <img src="../<?php echo htmlspecialchars($d['avatar']); ?>" alt="Avatar" class="avatar">
    <?php else: ?>
      <div class="avatar" style="display:flex; align-items:center; justify-content:center; font-size:2rem; background:#f0f2f5; margin:0 auto;">🩸</div>
    <?php endif; ?>

    <h3><?php echo htmlspecialchars($d['nombre_completo']); ?></h3>
    <p class="small">Donante ID: <strong><?php echo (int)$d['id_donante']; ?></strong></p>
    <p class="small">Tipo de sangre: <strong><?php echo htmlspecialchars($d['tipo_sangre'] . $d['factor_rh']); ?></strong></p>
    <p class="small">Última donación: <strong><?php echo htmlspecialchars($d['ultima_donacion'] ?? 'No registra'); ?></strong></p>

    <div class="qr">
      <!-- QR simulado con SVG (puede reemplazarse por librería QR) -->
      <?php
        $textoQR = "donar:donante:".$d['id_donante'].":".$d['nombre_completo'];
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120"><rect width="120" height="120" fill="#fff"/><rect x="10" y="10" width="30" height="30" fill="#111"/><rect x="80" y="10" width="30" height="30" fill="#111"/><rect x="10" y="80" width="30" height="30" fill="#111"/><text x="60" y="100" font-size="8" text-anchor="middle" fill="#333">ID: '.(int)$d['id_donante'].'</text></svg>';
        echo $svg;
      ?>
    </div>

    <div style="margin-top:12px;">
      <button class="btn-primary" onclick="alert('Compartir carnet (simulado)')">Compartir</button>
    </div>
  </div>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>
