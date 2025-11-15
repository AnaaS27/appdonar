<?php
// user/agendar_cita.php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$mensaje = "";
$errores = [];

// Obtener id_donante
$id_donante = null;
$resD = $conn->prepare("SELECT id_donante FROM donantes WHERE id_usuario = ? LIMIT 1");
$resD->bind_param("i", $id_usuario);
$resD->execute();
$rd = $resD->get_result();
if ($rd && $rd->num_rows === 1) {
    $id_donante = $rd->fetch_assoc()['id_donante'];
} else {
    $errores[] = "No se encontró tu perfil de donante. Completa tu registro antes de agendar.";
}

// Obtener horarios disponibles (solo futuros y libres)
$horarios = [];
$q = "SELECT h.id_horario, h.fecha_hora, c.nombre_centro, c.ciudad
      FROM horarios_disponibles h
      JOIN centros c ON h.id_centro = c.id_centro
      WHERE h.disponible = 1 AND h.fecha_hora > NOW()
      ORDER BY h.fecha_hora ASC";
$res = $conn->query($q);
if ($res) {
    while ($row = $res->fetch_assoc()) $horarios[] = $row;
}

// Procesar envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_horario = intval($_POST['id_horario'] ?? 0);

    if (!$id_donante) $errores[] = "No tienes perfil de donante asociado.";
    if ($id_horario <= 0) $errores[] = "Selecciona un horario válido.";

    if (empty($errores)) {
        $sqlH = $conn->prepare("SELECT id_centro, fecha_hora FROM horarios_disponibles WHERE id_horario = ? AND disponible = 1");
        $sqlH->bind_param("i", $id_horario);
        $sqlH->execute();
        $rH = $sqlH->get_result();

        if ($rH && $rH->num_rows === 1) {
            $hor = $rH->fetch_assoc();
            $id_centro = $hor['id_centro'];
            $fecha_mysql = $hor['fecha_hora'];

            // Validar fecha
            $dt = new DateTime($fecha_mysql);
            $now = new DateTime();
            if ($dt <= $now) {
                $errores[] = "Ese horario ya no está disponible (fecha pasada).";
            } else {
                $stmt = $conn->prepare("INSERT INTO citas (id_donante, id_centro, fecha_cita, estado, fecha_creacion)
                                        VALUES (?, ?, ?, 'programada', NOW())");
                $stmt->bind_param("iis", $id_donante, $id_centro, $fecha_mysql);
                if ($stmt->execute()) {
                    $conn->query("UPDATE horarios_disponibles SET disponible = 0 WHERE id_horario = $id_horario");
                    $msg = "Tu cita fue agendada para " . date('d/m/Y H:i', strtotime($fecha_mysql)) . ".";
                    $conn->query("INSERT INTO notificaciones (id_usuario, canal, mensaje, fecha_envio, estado)
                                  VALUES ($id_usuario, 'web', '$msg', NOW(), 'pendiente')");
                    $mensaje = "✅ Cita agendada correctamente para el " . date('d/m/Y H:i', strtotime($fecha_mysql)) . ".";
                } else {
                    $errores[] = "Error al guardar la cita. Intenta nuevamente.";
                }
            }
        } else {
            $errores[] = "El horario seleccionado ya no está disponible.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Agendar Cita | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    .tarjetas { display:flex; flex-wrap:wrap; gap:1rem; justify-content:flex-start; margin-top:1rem; }
    .tarjeta-horario {
      background:#fff;
      border-radius:12px;
      box-shadow:0 4px 10px rgba(2,6,23,0.06);
      padding:1rem;
      flex:1 1 250px;
      max-width:270px;
      cursor:pointer;
      transition:transform .15s ease;
      border:2px solid transparent;
    }
    .tarjeta-horario:hover {
      transform:scale(1.03);
      border-color:#E53935;
    }
    .confirmacion {
      background: #e8f5e9;
      border-left: 4px solid #2ecc71;
      padding: 1rem;
      margin: 1rem 0;
      border-radius: 8px;
      animation: fadeIn 0.8s ease both;
    }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container">
  <h2>Agendar Cita de Donación 🩸</h2>

  <?php if(!empty($errores)): ?>
    <div class="card" style="border-left:4px solid #E53935;">
      <strong>Errores:</strong>
      <ul><?php foreach($errores as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
    </div>
  <?php endif; ?>

  <?php if($mensaje): ?>
    <div class="confirmacion"><?= htmlspecialchars($mensaje); ?></div>
  <?php endif; ?>

  <?php if(empty($horarios)): ?>
    <p class="small" style="color:#E53935;">No hay horarios disponibles por el momento. Intenta más tarde.</p>
  <?php else: ?>
    <div class="tarjetas">
      <?php foreach($horarios as $h): ?>
        <form method="POST" style="margin:0;">
          <input type="hidden" name="id_horario" value="<?= $h['id_horario']; ?>">
          <div class="tarjeta-horario" onclick="this.closest('form').submit()">
            <h3 style="color:#E53935;margin-bottom:4px;"><?= htmlspecialchars($h['nombre_centro']); ?></h3>
            <p style="margin:0;"><strong>Ciudad:</strong> <?= htmlspecialchars($h['ciudad']); ?></p>
            <p style="margin:0;"><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($h['fecha_hora'])); ?></p>
            <p style="font-size:0.85rem;color:#6B7280;">Haz clic para seleccionar este horario.</p>
          </div>
        </form>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>
