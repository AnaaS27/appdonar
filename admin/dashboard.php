<?php
// admin/dashboard.php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 5) {
    header("Location: ../login.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel Administrador | DonAR+</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">

  <style>
    body { background:#f5f6fa; }
    .admin-card { background:#fff; padding:1.2rem; border-radius:12px; box-shadow:0 6px 18px rgba(2,6,23,0.06); }
    .nav-tabs .nav-link.active { background:#e53935!important; color:white!important; border:none!important; }
    .nav-tabs .nav-link { color:#444; font-weight:500; }

    /* layout original */
    .sidebar { 
      width:240px; 
      position:fixed; 
      left:0; 
      top:80px; /* FIX: evitar tapado del header */
      bottom:0; 
      background:#fff; 
      border-right:1px solid #eee; 
      padding:1rem; 
      overflow-y:auto; /* FIX */
    }

    .content { 
      margin-left:260px; 
      padding:2rem; 
      margin-top:90px; /* FIX: evitar que se tape el título */
    }

    .sidebar a { 
      display:block; 
      padding:.5rem .75rem; 
      color:#333; 
      border-radius:8px; 
      text-decoration:none; 
      margin-bottom:.25rem;
    }
    .sidebar a.active, .sidebar a:hover { background:#e53935; color:#fff; }

    /* FIX GLOBAL — estructura del dashboard */
    .dashboard-wrapper {
        display: flex;
        min-height: calc(100vh - 80px);
        margin-top: 0;
    }

    .content-area {
        flex: 1;
        overflow-y: auto;
        padding-bottom: 60px;
    }
  </style>
</head>
<body>

<?php include '../includes/header.php'; ?>

<!-- FIX: wrapper correcto -->
<div class="dashboard-wrapper">

  <div class="sidebar">
    <h5 class="text-center fw-bold text-danger">🩸 DonAR+ Admin</h5>
    <hr>
    <a href="#" class="menu-link active" data-target="panel-citas"><i class="bi bi-calendar-event me-1"></i> Citas</a>
    <a href="#" class="menu-link" data-target="panel-horarios"><i class="bi bi-clock me-1"></i> Horarios</a>
    <a href="#" class="menu-link" data-target="panel-alertas"><i class="bi bi-bell me-1"></i> Alertas</a>
    <a href="#" class="menu-link" data-target="panel-campanas"><i class="bi bi-megaphone me-1"></i> Campañas</a>
    <a href="#" class="menu-link" data-target="panel-usuarios"><i class="bi bi-people me-1"></i> Usuarios & Roles</a>
    <a href="#" class="menu-link" data-target="panel-resumen"><i class="bi bi-bar-chart me-1"></i> Resumen</a>
    <hr>
    <a href="../logout.php" class="btn btn-outline-danger w-100"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
  </div>

  <!-- FIX: añadida clase content-area -->
  <main class="content flex-fill content-area">
    <!-- PANELES -->
    <div id="panel-citas" class="panel active">

      <div class="admin-card mb-4">
        <h4>Citas Agendadas</h4>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead class="table-light">
              <tr><th>Donante</th><th>Centro</th><th>Fecha</th><th>Estado</th><th>Acción</th></tr>
            </thead>
            <tbody>
            <?php
              $sql = "SELECT c.id_cita, u.nombre_completo, ce.nombre_centro, c.fecha_cita, c.estado
                      FROM citas c
                      JOIN donantes d ON c.id_donante = d.id_donante
                      JOIN usuarios u ON d.id_usuario = u.id_usuario
                      JOIN centros ce ON c.id_centro = ce.id_centro
                      ORDER BY c.fecha_cita DESC";
              $r = $conn->query($sql);
              while ($row = $r->fetch_assoc()):
            ?>
              <tr>
                <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
                <td><?= htmlspecialchars($row['nombre_centro']) ?></td>
                <td><?= htmlspecialchars($row['fecha_cita']) ?></td>
                <td><?= htmlspecialchars($row['estado']) ?></td>
                <td>
                  <form method="POST" action="actualizar_cita.php" class="d-inline">
                    <input type="hidden" name="id_cita" value="<?= $row['id_cita'] ?>">
                    <button name="accion" value="aceptar" class="btn btn-success btn-sm">Aceptar</button>
                    <button name="accion" value="rechazar" class="btn btn-secondary btn-sm">Rechazar</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- HORARIOS -->
    <div id="panel-horarios" class="panel d-none">
      <div class="admin-card mb-4">
        <h4>Publicar horario</h4>
        <form method="POST" action="gestionar_horarios.php" class="row g-3 mb-4">
          <div class="col-md-4">
            <label class="form-label">Centro</label>
            <select name="id_centro" class="form-select" required>
              <option value="">Selecciona un centro</option>
              <?php
                $resC = $conn->query("SELECT id_centro, nombre_centro FROM centros");
                while($c = $resC->fetch_assoc())
                  echo "<option value='".intval($c['id_centro'])."'>".htmlspecialchars($c['nombre_centro'])."</option>";
              ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Fecha y Hora</label>
            <input type="datetime-local" class="form-control" name="fecha_hora" required>
          </div>
          <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary w-100">Publicar</button>
          </div>
        </form>

        <hr>

        <h4>Horarios Publicados</h4>
        <div class="table-responsive">
          <table class="table">
            <thead class="table-light"><tr><th>Centro</th><th>Fecha</th><th>Disponible</th></tr></thead>
            <tbody>
            <?php
              $rh = $conn->query("SELECT h.id_horario, c.nombre_centro, h.fecha_hora, h.disponible
                                  FROM horarios_disponibles h
                                  JOIN centros c ON h.id_centro = c.id_centro
                                  ORDER BY h.fecha_hora DESC");
              while($h = $rh->fetch_assoc()):
            ?>
              <tr>
                <td><?= htmlspecialchars($h['nombre_centro']) ?></td>
                <td><?= htmlspecialchars($h['fecha_hora']) ?></td>
                <td><?= $h['disponible'] ? '🟢 Sí' : '🔴 No' ?></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div id="panel-alertas" class="panel d-none">
      <div class="admin-card mb-4">
        <h4>Publicar Alerta Urgente</h4>
        <form method="POST" action="publicar_alerta.php">
          <label class="form-label">Título</label>
          <input type="text" name="titulo" class="form-control" required>
          <label class="form-label mt-2">Mensaje</label>
          <textarea name="mensaje" class="form-control" required></textarea>
          <button class="btn btn-danger mt-3">Publicar alerta</button>
        </form>

        <hr>

        <h4>Alertas Publicadas</h4>
        <div class="table-responsive">
          <table class="table">
            <thead class="table-light"><tr><th>Título</th><th>Mensaje</th><th>Tipo</th><th>Fecha</th></tr></thead>
            <tbody>
            <?php
              $ra = $conn->query("SELECT * FROM alertas ORDER BY fecha_creacion DESC");
              while($a = $ra->fetch_assoc()):
            ?>
              <tr>
                <td><?= htmlspecialchars($a['titulo']) ?></td>
                <td><?= htmlspecialchars($a['mensaje']) ?></td>
                <td><?= htmlspecialchars($a['tipo']) ?></td>
                <td><?= htmlspecialchars($a['fecha_creacion']) ?></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div id="panel-campanas" class="panel d-none">
      <?php include 'campanas_admin.php'; ?>
    </div>

    <div id="panel-usuarios" class="panel d-none">
      <?php include 'usuarios.php'; ?>
    </div>

    <div id="panel-resumen" class="panel d-none">
      <div class="admin-card">
        <h4>Resumen General</h4>
        <ul class="list-group">
          <li class="list-group-item"><strong>Citas Totales:</strong> <?= $conn->query("SELECT COUNT(*) AS c FROM citas")->fetch_assoc()['c'] ?></li>
          <li class="list-group-item"><strong>Campañas activas:</strong> <?= $conn->query("SELECT COUNT(*) AS c FROM campanas")->fetch_assoc()['c'] ?></li>
          <li class="list-group-item"><strong>Centros registrados:</strong> <?= $conn->query("SELECT COUNT(*) AS c FROM centros")->fetch_assoc()['c'] ?></li>
          <li class="list-group-item"><strong>Usuarios totales:</strong> <?= $conn->query("SELECT COUNT(*) AS c FROM usuarios")->fetch_assoc()['c'] ?></li>
        </ul>
      </div>
    </div>

  </main>
</div>

<?php include '../includes/footer.php'; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // navegación interna del panel
  document.querySelectorAll('.menu-link').forEach(link=>{
    link.addEventListener('click', function(e){
      e.preventDefault();
      document.querySelectorAll('.menu-link').forEach(l=>l.classList.remove('active'));
      this.classList.add('active');

      document.querySelectorAll('.panel').forEach(p=>p.classList.add('d-none'));
      document.getElementById(this.dataset.target).classList.remove('d-none');
      window.scrollTo({top:0, behavior:'smooth'});
    });
  });
</script>

</body>
</html>
