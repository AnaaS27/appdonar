<?php
// admin/campanas_admin.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 5) { echo "<div class='alert alert-danger'>Acceso denegado.</div>"; return; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'crear') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_inicio = $_POST['fecha_inicio'] ?? null;
    $fecha_fin = $_POST['fecha_fin'] ?? null;
    $imagen_url = trim($_POST['imagen_url'] ?? '');
    $ubicacion = trim($_POST['ubicacion'] ?? '');

    if ($titulo && $descripcion && $fecha_inicio && $fecha_fin) {
        $stmt = $conn->prepare("INSERT INTO campanas (titulo, descripcion, fecha_inicio, fecha_fin, imagen_url, ubicacion, id_usuario_creador) VALUES (?,?,?,?,?,?,?)");
        $user = $_SESSION['id_usuario'];
        $stmt->bind_param("ssssssi", $titulo, $descripcion, $fecha_inicio, $fecha_fin, $imagen_url, $ubicacion, $user);
        $stmt->execute();
        $mensaje_camp = "Campaña creada correctamente.";
    } else {
        $error_camp = "Completa todos los campos obligatorios.";
    }
}

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conn->query("DELETE FROM campanas WHERE id_campana = $id");
    $mensaje_camp = "Campaña eliminada.";
}

$res = $conn->query("SELECT id_campana, titulo, fecha_inicio, fecha_fin FROM campanas ORDER BY fecha_inicio DESC");
$campanas = $res->fetch_all(MYSQLI_ASSOC);
?>

<div class="admin-card">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Campañas</h4>
    <div>
      <!-- botón para abrir modal crear -->
      <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalCrearCamp">+ Nueva campaña</button>
    </div>
  </div>

  <?php if(!empty($error_camp)): ?><div class="alert alert-danger"><?= htmlspecialchars($error_camp) ?></div><?php endif; ?>
  <?php if(!empty($mensaje_camp)): ?><div class="alert alert-success"><?= htmlspecialchars($mensaje_camp) ?></div><?php endif; ?>

  <div class="list-group mb-3">
    <?php if(empty($campanas)): ?>
      <div class="small text-muted p-3">No hay campañas publicadas.</div>
    <?php else: ?>
      <?php foreach($campanas as $c): ?>
        <div class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <strong><?= htmlspecialchars($c['titulo']) ?></strong><br>
            <small class="text-muted">Del <?= date('d/m/Y', strtotime($c['fecha_inicio'])) ?> al <?= date('d/m/Y', strtotime($c['fecha_fin'])) ?></small>
          </div>
          <div>
            <a href="?eliminar=<?= $c['id_campana'] ?>" class="text-danger" onclick="return confirm('Eliminar campaña?')">Eliminar</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Modal crear campaña -->
<div class="modal fade" id="modalCrearCamp" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" class="modal-content">
      <input type="hidden" name="action" value="crear">
      <div class="modal-header">
        <h5 class="modal-title">Crear nueva campaña</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Título</label><input name="titulo" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control" rows="5" required></textarea></div>
        <div class="row g-2">
          <div class="col-md-6"><label class="form-label">Fecha inicio</label><input type="datetime-local" name="fecha_inicio" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Fecha fin</label><input type="datetime-local" name="fecha_fin" class="form-control" required></div>
        </div>
        <div class="mb-2"><label class="form-label">Ubicación</label><input name="ubicacion" class="form-control" placeholder="Dirección o lugar"></div>
        <div class="mb-2"><label class="form-label">Imagen (URL)</label><input name="imagen_url" class="form-control" placeholder="https://... (opcional)"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-primary" type="submit">Crear campaña</button>
      </div>
    </form>
  </div>
</div>
