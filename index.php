<?php
// index.php
session_start();

// Detectar sesión y rol
$logueado = isset($_SESSION['id_usuario']);
$rol = $_SESSION['id_rol'] ?? null;
$nombre = $_SESSION['nombre_usuario'] ?? null;

// Redirección automática si el usuario está en sesión y entra a index.php
if ($logueado && $rol == 5) {
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>DonAR+ | Inicio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- AOS Animations -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Íconos Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(135deg, #e53935, #d81b60);
      color: #fff;
      text-align: center;
      padding: 7rem 1rem 5rem;
      border-bottom-left-radius: 50px;
      border-bottom-right-radius: 50px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .hero h2 {
      font-size: 2.8rem;
      font-weight: 700;
    }

    .hero p {
      font-size: 1.1rem;
      opacity: 0.95;
    }

    .btn-primary-custom {
      background-color: #fff;
      color: #e53935;
      border-radius: 50px;
      font-weight: 600;
      padding: 0.8rem 2rem;
      transition: 0.3s;
      border: none;
    }
    .btn-primary-custom:hover {
      background-color: #ffeaea;
      color: #b71c1c;
    }

    /* Sección de tarjetas */
    .features-section {
      padding: 4rem 0;
    }

    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    }

    .card h3 {
      font-weight: 600;
      color: #e53935;
    }

    .link {
      color: #e53935;
      font-weight: 500;
      text-decoration: none;
      transition: 0.3s;
    }

    .link:hover {
      text-decoration: underline;
      color: #b71c1c;
    }

    /* Bienvenida usuario */
    .welcome {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      padding: 1.5rem;
      text-align: center;
      margin-bottom: 2rem;
    }

    footer {
      background-color: #e53935;
      color: #fff;
      text-align: center;
      padding: 1.5rem 0;
      margin-top: 3rem;
    }
    footer a {
      color: #fff;
      margin: 0 10px;
      font-size: 1.3rem;
      transition: 0.3s;
    }
    footer a:hover { color: #ffcdd2; }
  </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Hero -->
<?php if(!$logueado): ?>
  <section class="hero" data-aos="fade-up">
    <div class="container">
      <h2>Únete a DonAR+</h2>
      <p>Conecta donantes, hospitales y centros de sangre. Tu aporte puede salvar vidas ❤️</p>
      <a href="registro.php" class="btn btn-primary-custom mt-3">Registrarme como Donante</a>
    </div>
  </section>
<?php else: ?>
  <section class="hero" data-aos="fade-up">
    <div class="container">
      <h2>Hola, <?= htmlspecialchars($nombre); ?> 👋</h2>
      <p>Gracias por ser parte de DonAR+. Tu contribución salva vidas cada día ❤️</p>
      <a href="<?= $rol == 5 ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="btn btn-primary-custom mt-3">
        Ir a mi panel
      </a>
    </div>
  </section>
<?php endif; ?>

<!-- Contenido principal -->
<section class="features-section container" data-aos="fade-up" data-aos-delay="200">

  <?php if($logueado): ?>
    <div class="welcome mb-4">
      <h4>Accesos rápidos</h4>
      <p>Explora las funciones principales de tu cuenta de donante.</p>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-md-4" data-aos="zoom-in">
      <div class="card p-4 h-100">
        <h3>🩸 Agendar Donación</h3>
        <p>Programa tu cita y recibe recordatorios.</p>
        <a class="link" href="<?= $logueado ? 'user/agendar_cita.php' : 'login.php'; ?>">Ver/agendar citas →</a>
      </div>
    </div>

    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
      <div class="card p-4 h-100">
        <h3>✅ Requisitos para donar</h3>
        <p>Edad 18-65, peso mayor a 50kg y sentirse saludable.</p>
        <a class="link" href="#requisitos">Ver requisitos →</a>
      </div>
    </div>

    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
      <div class="card p-4 h-100">
        <h3>🎫 Carnet Virtual</h3>
        <p>Accede a tu carnet virtual si eres donante registrado.</p>
        <a class="link" href="<?= $logueado ? 'user/carnet.php' : 'login.php'; ?>">Ir a carnet →</a>
      </div>
    </div>

    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
      <div class="card p-4 h-100">
        <h3>🎉 Campañas Solidarias</h3>
        <p>Participa en campañas locales y eventos de donación.</p>
        <a class="link" href="<?= $logueado ? 'user/campanas.php' : 'login.php'; ?>">Ver campañas →</a>
      </div>
    </div>

    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
      <div class="card p-4 h-100">
        <h3>🔔 Notificaciones</h3>
        <p>Recibe alertas cuando haya necesidad urgente de sangre.</p>
        <a class="link" href="<?= $logueado ? 'user/notificaciones.php' : 'login.php'; ?>">Ir a notificaciones →</a>
      </div>
    </div>

    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="500">
      <div class="card p-4 h-100">
        <h3>💬 Soporte / Ayuda</h3>
        <p>Preguntas frecuentes y contacto con el equipo DonAR+.</p>
        <a class="link" href="#ayuda">Ayuda →</a>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p class="mb-1">© 2025 DonAR+. Todos los derechos reservados.</p>
    <div>
      <a href="#"><i class="bi bi-facebook"></i></a>
      <a href="#"><i class="bi bi-instagram"></i></a>
      <a href="#"><i class="bi bi-twitter"></i></a>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
<script src="js/app.js"></script>
</body>
</html>
