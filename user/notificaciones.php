<?php
// user/notificaciones.php
require_once '../includes/conexion.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Obtener notificaciones agrupadas por fecha
$sql = "SELECT DATE(fecha_envio) AS fecha, mensaje, estado 
        FROM notificaciones 
        WHERE id_usuario = ? 
        ORDER BY fecha_envio DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res = $stmt->get_result();

$agrupadas = [];
while($fila = $res->fetch_assoc()){
  $agrupadas[$fila['fecha']][] = $fila;
}

// Marcar como leídas
$conn->query("UPDATE notificaciones SET estado = 'leída' WHERE id_usuario = $id_usuario");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Notificaciones | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    body { background:#f9fafb; font-family:'Poppins',sans-serif; }
    .notif-card {
      background:#fff;
      border-radius:10px;
      padding:1rem;
      box-shadow:0 4px 12px rgba(0,0,0,0.05);
      margin-bottom:1rem;
      transition:transform 0.2s;
    }
    .notif-card:hover { transform:translateY(-3px); }
    .notif-date {
      font-weight:600;
      margin-bottom:0.5rem;
      color:#e53935;
    }
    .notif-item {
      border-left:4px solid #e35d5b;
      padding:0.6rem 1rem;
      margin:0.3rem 0;
      background:#fff6f6;
      border-radius:6px;
    }
    .notif-item.leida { background:#f8f9fa; border-color:#ccc; }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container">
  <h2>🔔 Mis Notificaciones</h2>
  <p class="small">Aquí puedes ver todas las notificaciones agrupadas por fecha.</p>

  <?php if(empty($agrupadas)): ?>
    <p>No tienes notificaciones registradas.</p>
  <?php else: ?>
    <?php foreach($agrupadas as $fecha => $lista): ?>
      <div class="notif-card">
        <div class="notif-date">📅 <?= date('d/m/Y', strtotime($fecha)); ?></div>
        <?php foreach($lista as $n): ?>
          <div class="notif-item <?= $n['estado'] === 'leída' ? 'leida' : ''; ?>">
            <?= htmlspecialchars($n['mensaje']); ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>
