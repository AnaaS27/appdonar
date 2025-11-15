<?php
// registro.php
require_once 'includes/conexion.php';
session_start();

$mensaje = "";
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // recoger datos
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $tipo_sangre = $_POST['tipo_sangre'] ?? '';
    $factor_rh = $_POST['factor_rh'] ?? '+';
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $peso = $_POST['peso'] ?? null;

    // validaciones servidor
    if (!preg_match("/^[A-Za-zÀ-ÿ\s]+$/", $nombre)) $errores[] = "Nombre inválido (solo letras y espacios).";
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = "Correo inválido.";
    if (!preg_match("/^[0-9]{7,15}$/", $telefono)) $errores[] = "Teléfono inválido (7-15 dígitos).";
    if (strlen($password_raw) < 6) $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    $tipos = ['A','B','AB','O'];
    if (!in_array($tipo_sangre, $tipos)) $errores[] = "Tipo de sangre inválido.";
    if (!in_array($factor_rh, ['+','-'])) $errores[] = "Factor RH inválido.";
    if ($peso !== '' && $peso !== null && !is_numeric($peso)) $errores[] = "Peso debe ser numérico.";

    // verificar correo único
    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) $errores[] = "Ya existe una cuenta con ese correo.";

    if (empty($errores)) {
        $contrasena_hash = password_hash($password_raw, PASSWORD_BCRYPT);
        $id_rol = 1; // donante por defecto

        $stmt2 = $conn->prepare("INSERT INTO usuarios (id_rol, correo, contrasena_hash, nombre_completo, telefono) VALUES (?, ?, ?, ?, ?)");
        $stmt2->bind_param("issss", $id_rol, $correo, $contrasena_hash, $nombre, $telefono);
        if ($stmt2->execute()) {
            $id_usuario = $stmt2->insert_id;
            // insertar en donantes si la tabla existe
            $existe = $conn->query("SHOW TABLES LIKE 'donantes'")->num_rows > 0;
            if ($existe) {
                $stmt3 = $conn->prepare("INSERT INTO donantes (id_usuario, tipo_identificacion, numero_identificacion, fecha_nacimiento, genero, tipo_sangre, factor_rh, peso, ciudad, direccion) VALUES (?, 'CC', '', ?, '', ?, ?, ?, '', '')");
                // bind: id_usuario, fecha_nacimiento, tipo_sangre, factor_rh, peso
                $fn = $fecha_nacimiento ? $fecha_nacimiento : null;
                $p = $peso ? $peso : null;
                $stmt3->bind_param("isssd", $id_usuario, $fn, $tipo_sangre, $factor_rh, $p);
                @ $stmt3->execute();
            }
            $mensaje = "✅ Registro exitoso. Ya puedes iniciar sesión.";
        } else {
            $errores[] = "Error al crear la cuenta.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>DonAR+ | Registro</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- No agrego Bootstrap aquí porque el includes/header.php ya lo carga en la versión actualizada del header.
       Si tu header no incluye Bootstrap por CDN, añade aquí el link a Bootstrap. -->

  <style>
    /* Pequeños ajustes locales para que el contenido no quede pegado al header fijo */
    main.site-main { padding-top: 3.6rem; padding-bottom: 3rem; }

    /* Reforzar el estilo de la card para coincidencia visual */
    .registro-card {
      border-radius: 14px;
      box-shadow: 0 16px 48px rgba(2,6,23,0.08);
      padding: 1.6rem;
      background: var(--card);
    }

    .registro-card h2 { color: var(--primary); font-weight:800; margin-bottom:0.25rem; }
    .form-label { font-weight:600; color:var(--accent); }

    /* valid-msg */
    .valid-msg { font-size:0.85rem; margin-top:0.2rem; transition: all .25s; }
    .ok { color: #2ecc71; }
    .error { color: var(--primary); }

    @media (max-width:640px){
      main.site-main { padding-top: 4.6rem; }
    }
  </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="site-main">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="registro-card">

          <div class="text-center mb-3">
            <h2>Registro de Donante</h2>
            <p class="small" style="color:var(--muted); margin-bottom:0.6rem;">Únete y salva vidas donando sangre ❤️</p>
          </div>

          <?php if(!empty($errores)): ?>
            <div class="card" style="border-left:4px solid var(--primary); padding:0.9rem; margin-bottom:1rem;">
              <strong>Errores:</strong>
              <ul style="margin:0.45rem 0 0 1rem; padding:0;">
                <?php foreach($errores as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
              </ul>
            </div>
          <?php endif; ?>

          <?php if($mensaje): ?>
            <div class="card" style="border-left:4px solid #2ecc71; padding:0.9rem; margin-bottom:1rem; color:#0f5132;">
              <?php echo htmlspecialchars($mensaje); ?>
            </div>
          <?php endif; ?>

          <form method="POST" novalidate>
            <div class="mb-3">
              <label class="form-label">Nombre completo</label>
              <input type="text" name="nombre" class="form-control" required pattern="[A-Za-zÀ-ÿ\s]+" title="Solo letras y espacios">
              <div id="msgNombre" class="valid-msg"></div>
            </div>

            <div class="mb-3">
              <label class="form-label">Correo electrónico</label>
              <input type="email" name="correo" class="form-control" required>
              <div id="msgCorreo" class="valid-msg"></div>
            </div>

            <div class="mb-3">
              <label class="form-label">Teléfono</label>
              <input type="text" name="telefono" class="form-control" required pattern="[0-9]{7,15}" title="Solo números (7-15 dígitos)">
              <div id="msgTelefono" class="valid-msg"></div>
            </div>

            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" required minlength="6" title="Mínimo 6 caracteres">
              <div id="msgPassword" class="valid-msg"></div>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-md-8">
                <label class="form-label">Tipo de sangre</label>
                <select name="tipo_sangre" class="form-select" required>
                  <option value="">Selecciona</option>
                  <option value="A">A</option>
                  <option value="B">B</option>
                  <option value="AB">AB</option>
                  <option value="O">O</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Factor RH</label>
                <select name="factor_rh" class="form-select" required>
                  <option value="+">+</option>
                  <option value="-">-</option>
                </select>
              </div>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-md-8">
                <label class="form-label">Fecha de nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control">
              </div>
              <div class="col-md-4">
                <label class="form-label">Peso (kg)</label>
                <input type="text" name="peso" class="form-control" placeholder="e.g. 70" pattern="[0-9]+(\.[0-9]+)?" title="Solo números o decimales">
                <div id="msgPeso" class="valid-msg"></div>
              </div>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn-primary" style="padding:0.8rem; border-radius:10px;">Registrarme</button>
            </div>

            <p class="small text-center" style="margin-top:0.9rem;">¿Ya tienes cuenta? <a href="login.php" class="link">Inicia sesión</a></p>
          </form>

        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>

<!-- Validaciones dinámicas en tiempo real (mantengo tu lógica JS) -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const nombre = document.querySelector('[name="nombre"]');
  const telefono = document.querySelector('[name="telefono"]');
  const peso = document.querySelector('[name="peso"]');
  const password = document.querySelector('[name="password"]');
  const correo = document.querySelector('[name="correo"]');

  const msgNombre = document.getElementById('msgNombre');
  const msgTelefono = document.getElementById('msgTelefono');
  const msgPeso = document.getElementById('msgPeso');
  const msgPassword = document.getElementById('msgPassword');
  const msgCorreo = document.getElementById('msgCorreo');

  if (nombre) {
    nombre.addEventListener('input', () => {
      if (/^[A-Za-zÀ-ÿ\s]+$/.test(nombre.value)) {
        msgNombre.textContent = "✅ Nombre válido";
        msgNombre.className = "valid-msg ok";
      } else {
        msgNombre.textContent = "⚠️ Solo letras y espacios";
        msgNombre.className = "valid-msg error";
      }
    });
  }

  if (telefono) {
    telefono.addEventListener('input', () => {
      if (/^[0-9]{7,15}$/.test(telefono.value)) {
        msgTelefono.textContent = "✅ Teléfono válido";
        msgTelefono.className = "valid-msg ok";
      } else {
        msgTelefono.textContent = "⚠️ Solo números (7-15 dígitos)";
        msgTelefono.className = "valid-msg error";
      }
    });
  }

  if (peso) {
    peso.addEventListener('input', () => {
      if (/^[0-9]+(\.[0-9]+)?$/.test(peso.value)) {
        msgPeso.textContent = "✅ Peso válido";
        msgPeso.className = "valid-msg ok";
      } else {
        msgPeso.textContent = "⚠️ Solo números o decimales";
        msgPeso.className = "valid-msg error";
      }
    });
  }

  if (password) {
    password.addEventListener('input', () => {
      if (password.value.length >= 6) {
        msgPassword.textContent = "✅ Contraseña segura";
        msgPassword.className = "valid-msg ok";
      } else {
        msgPassword.textContent = "⚠️ Mínimo 6 caracteres";
        msgPassword.className = "valid-msg error";
      }
    });
  }

  if (correo) {
    correo.addEventListener('input', () => {
      if (/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(correo.value)) {
        msgCorreo.textContent = "✅ Correo válido";
        msgCorreo.className = "valid-msg ok";
      } else {
        msgCorreo.textContent = "⚠️ Correo no válido";
        msgCorreo.className = "valid-msg error";
      }
    });
  }
});
</script>
</body>
</html>
