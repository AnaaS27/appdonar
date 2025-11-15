<?php
// user/alertas.php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

// Obtener alertas urgentes
$res = $conn->query("SELECT * FROM alertas ORDER BY fecha_creacion DESC");
$alertas = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Alertas Urgentes | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    .alerta-card {
      background: #fff3cd;
      border-left: 6px solid #ff9800;
      padding: 1rem;
      margin-bottom: 1rem;
      border-radius: 8px;
      animation: fadeInUp 0.5s ease both;
    }
    .alerta-card h3 { margin: 0; color:#c62828; }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container">
  <h2>🚨 Alertas Urgentes</h2>
  <p class="small">Aquí podrás ver las alertas publicadas por los administradores sobre campañas o solicitudes urgentes de sangre.</p>

  <?php if(empty($alertas)): ?>
    <div class="card"><p>No hay alertas urgentes por el momento 🙌</p></div>
  <?php else: ?>
    <?php foreach($alertas as $a): ?>
      <div class="alerta-card">
        <h3><?= htmlspecialchars($a['titulo']); ?></h3>
        <p><?= nl2br(htmlspecialchars($a['mensaje'])); ?></p>
        <p class="small"><strong>Fecha:</strong> <?= htmlspecialchars($a['fecha_creacion']); ?></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>
