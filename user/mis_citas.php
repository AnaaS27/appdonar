<?php
// user/dashboard.php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}
$id_usuario = $_SESSION['id_usuario'];
$nombre = $_SESSION['nombre_usuario'] ?? 'Donante';

// obtener datos del donante
$avatar = null;
$tipo_sangre = null;
$factor_rh = null;
$ultima_donacion = null;
$res = $conn->prepare("SELECT d.id_donante, d.avatar, d.tipo_sangre, d.factor_rh, d.ultima_donacion FROM donantes d WHERE d.id_usuario = ? LIMIT 1");
$res->bind_param("i", $id_usuario);
$res->execute();
$r = $res->get_result();
$id_donante = null;
if ($r && $r->num_rows===1) {
  $fila = $r->fetch_assoc();
  $id_donante = $fila['id_donante'];
  $avatar = $fila['avatar'];
  $tipo_sangre = $fila['tipo_sangre'];
  $factor_rh = $fila['factor_rh'];
  $ultima_donacion = $fila['ultima_donacion'];
}

// contar notificaciones
$count_notifs = 0;
$qr = $conn->prepare("SELECT COUNT(*) as cnt FROM notificaciones WHERE id_usuario = ? AND estado = 'pendiente'");
$qr->bind_param("i", $id_usuario);
$qr->execute();
$rr = $qr->get_result();
if ($rr) $count_notifs = $rr->fetch_assoc()['cnt'];

// obtener 3 citas recientes (vista previa)
$citas = [];
if ($id_donante) {
  $sc = $conn->prepare("SELECT c.fecha_cita, c.estado, ce.nombre_centro 
                        FROM citas c 
                        LEFT JOIN centros ce ON ce.id_centro = c.id_centro 
                        WHERE c.id_donante = ? ORDER BY c.fecha_cita DESC LIMIT 3");
  $sc->bind_param("i", $id_donante);
  $sc->execute();
  $citas = $sc->get_result()->fetch_all(MYSQLI_ASSOC);
}

// obtener alertas recientes
$alertas = [];
$qa = $conn->query("SELECT * FROM alertas ORDER BY fecha_creacion DESC LIMIT 3");
if ($qa && $qa->num_rows > 0) $alertas = $qa->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Mi Panel | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    .welcome { display:flex; align-items:center; gap:12px; justify-content:space-between; }
    .big-card { padding:1.25rem; border-radius:14px; background:#fff; box-shadow:0 6px 20px rgba(0,0,0,0.08); transition:transform .2s; }
    .big-card:hover { transform:translateY(-4px); }
    .emoji { font-size:1.6rem; }
    .card-preview {
      background:#fff; border-radius:12px; box-shadow:0 3px 6px rgba(0,0,0,0.08);
      padding:0.8rem 1rem; margin-bottom:0.6rem;
    }
    .alerta { border-radius:10px; padding:0.8rem 1rem; color:#fff; margin-bottom:0.6rem; animation:fadeIn .4s ease; }
    .alerta.urgente { background:#e53935; }
    .alerta.informativo { background:#1976d2; }
    .alerta.recomendacion { background:#43a047; }
    .alerta strong { font-size:1.1rem; }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container" style="margin-top:16px;">
  <div class="welcome">
    <div>
      <h2>Hola, <?php echo htmlspecialchars($nombre); ?> <span class="emoji">👋</span></h2>
      <p class="small">Bienvenido a tu panel — revisa tus próximas citas, campañas y novedades.</p>
    </div>
    <div style="text-align:right;">
      <a class="btn-primary" href="agendar_cita.php">🩸 Agendar cita</a>
    </div>
  </div>

  <!-- 🔔 Vista previa de alertas -->
  <?php if(!empty($alertas)): ?>
    <div style="margin-top:1.2rem;">
      <?php foreach($alertas as $a): ?>
        <div class="alerta <?= htmlspecialchars($a['tipo']); ?>">
          <?php if($a['tipo']=='urgente'): ?>⚠️<?php elseif($a['tipo']=='informativo'): ?>📢<?php else: ?>💡<?php endif; ?>
          <strong> <?= htmlspecialchars($a['titulo']); ?>:</strong> <?= htmlspecialchars($a['mensaje']); ?>
        </div>
      <?php endforeach; ?>
      <div style="text-align:right;"><a href="alertas.php" class="small">Ver todas las alertas →</a></div>
    </div>
  <?php endif; ?>

  <div style="height:20px"></div>

  <div class="layout">
    <aside class="sidebar">
      <div class="profile">
        <?php if ($avatar): ?>
          <img src="../<?php echo htmlspecialchars($avatar); ?>" class="avatar-sm" alt="avatar">
        <?php else: ?>
          <div class="avatar-sm" style="background:#f0f2f5; display:flex; align-items:center; justify-content:center;">🩸</div>
        <?php endif; ?>
        <div>
          <div style="font-weight:700;"><?php echo htmlspecialchars($nombre); ?></div>
          <div class="small">Donante ID: <?php echo $id_donante ? (int)$id_donante : '—'; ?></div>
        </div>
      </div>

      <nav>
        <a href="mis_citas.php">📅 Mis citas</a>
        <a href="carnet.php">🎫 Carnet virtual</a>
        <a href="subir_avatar.php">🖼️ Subir avatar</a>
        <a href="mapa_centros.php">🗺️ Centros cercanos</a>
        <a href="agendar_cita.php">➕ Agendar cita</a>
        <a href="../logout.php">🚪 Cerrar sesión</a>
      </nav>
    </aside>

    <section>
      <div class="widgets">

        <!-- Estado de donación -->
        <div class="widget big-card">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
              <strong>Estado de donación</strong>
              <div class="small">Tipo: <strong><?= htmlspecialchars($tipo_sangre . $factor_rh ?? '—'); ?></strong></div>
              <div class="small">Última donación: <?= htmlspecialchars($ultima_donacion ?? 'No registra'); ?></div>
            </div>
            <div style="font-size:2rem;">❤️</div>
          </div>
        </div>

        <!-- Campañas solidarias -->
        <div class="widget big-card" style="margin-top:1rem;">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
              <strong>Campañas solidarias</strong>
              <div class="small">¡Únete a las campañas activas y ayuda a salvar vidas!</div>
            </div>
            <div style="font-size:2rem;">🎉</div>
          </div>
          <div style="margin-top:0.8rem;">
            <a href="../campanas.php" class="btn-primary">Ver campañas</a>
          </div>
        </div>

        <!-- Vista previa de citas -->
        <div class="widget big-card" style="margin-top:1rem;">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <strong>Próximas citas</strong>
            <a href="mis_citas.php" class="small">Ver todas →</a>
          </div>
          <div style="margin-top:0.6rem;">
            <?php if(empty($citas)): ?>
              <p class="small">No tienes citas próximas. <a href="agendar_cita.php">Agendar ahora</a></p>
            <?php else: ?>
              <?php foreach($citas as $c): ?>
                <div class="card-preview">
                  <div><strong><?= htmlspecialchars($c['nombre_centro']); ?></strong></div>
                  <div class="small"><?= date('d/m/Y H:i', strtotime($c['fecha_cita'])); ?> — <span style="color:#0288d1;"><?= ucfirst($c['estado']); ?></span></div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </section>
  </div>
</div>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../js/app.js"></script>
</body>
</html>
