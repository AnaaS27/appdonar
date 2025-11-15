<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/conexion.php';

// Contar alertas activas
$count_alertas = 0;
$r = $conn->query("SELECT COUNT(*) AS c FROM alertas WHERE estado='activa'");
if ($r) $count_alertas = $r->fetch_assoc()['c'];
?>

<!-- Header moderno con Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="/appdonar/css/style.css" rel="stylesheet">

<header class="navbar navbar-expand-lg bg-white shadow-sm fixed-top py-3">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold text-danger fs-4" href="/appdonar/index.php">
      <i class="bi bi-droplet-half me-1"></i>DonAR+
    </a>

    <!-- Botón móvil -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navegación -->
    <div class="collapse navbar-collapse justify-content-end" id="mainNav">
      <ul class="navbar-nav align-items-center gap-2">

        <li class="nav-item">
          <a class="nav-link text-dark" href="/appdonar/index.php">Inicio</a>
        </li>

        <?php if(isset($_SESSION['id_usuario'])): ?>
          <?php if($_SESSION['id_rol'] == 5): ?>
            <li class="nav-item">
              <a class="nav-link text-dark" href="/appdonar/admin/dashboard.php">
                <i class="bi bi-speedometer2 me-1"></i> Panel Admin
              </a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link text-dark" href="/appdonar/user/dashboard.php">
                <i class="bi bi-person-circle me-1"></i> Mi Panel
              </a>
            </li>

            <!-- Alertas -->
            <li class="nav-item position-relative">
              <a class="nav-link fs-5" href="/appdonar/user/alertas.php" title="Alertas urgentes">
                <i class="bi bi-exclamation-triangle-fill text-danger"></i>
              </a>
              <?php if($count_alertas > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?= $count_alertas; ?>
                </span>
              <?php endif; ?>
            </li>

            <!-- Notificaciones -->
            <li class="nav-item position-relative">
              <a class="nav-link fs-5" href="/appdonar/user/notificaciones.php" title="Notificaciones">
                <i class="bi bi-bell-fill text-secondary"></i>
              </a>
              <span id="notifBadge"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="display:none;">
              </span>
            </li>
          <?php endif; ?>

          <li class="nav-item">
            <a class="btn btn-outline-danger btn-sm" href="/appdonar/logout.php">
              <i class="bi bi-box-arrow-right me-1"></i>Salir
            </a>
          </li>

        <?php else: ?>
          <li class="nav-item">
            <a class="btn btn-outline-danger btn-sm me-2" href="/appdonar/login.php">Iniciar sesión</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-danger btn-sm" href="/appdonar/registro.php">Registro</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</header>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/appdonar/js/app.js"></script>
