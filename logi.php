<?php
require_once 'includes/conexion.php';
session_start();

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id_usuario, id_rol, contrasena_hash, nombre_completo FROM usuarios WHERE correo = ? AND activo = 1 LIMIT 1");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();
        if (password_verify($password, $u['contrasena_hash'])) {
            $_SESSION['id_usuario'] = $u['id_usuario'];
            $_SESSION['id_rol'] = $u['id_rol'];
            $_SESSION['nombre_usuario'] = $u['nombre_completo'];
            if ($u['id_rol'] == 5) {
                header("Location: admin/dashboard.php");
                exit;
            } else {
                header("Location: user/dashboard.php");
                exit;
            }
        } else {
            $mensaje = "❌ Contraseña incorrecta.";
        }
    } else {
        $mensaje = "❌ No se encontró la cuenta o está inactiva.";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>DonAR+ | Iniciar sesión</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* -------- LOGIN STYLES -------- */
    .login-container {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: calc(100vh - 180px);
      padding: 5rem 1rem 2rem;
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      background: var(--card);
      padding: 2.2rem;
      border-radius: 14px;
      box-shadow: 0 16px 48px rgba(2,6,23,0.08);
      text-align: center;
      animation: fadeInUp .6s ease both;
    }

    .login-card h2 {
      color: var(--primary);
      font-weight: 800;
      margin-bottom: 1.8rem;
    }

    .login-card form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      text-align: left;
    }

    .input-group {
      position: relative;
    }

    .input-group input {
      width: 100%;
      padding: 0.8rem 2.8rem 0.8rem 0.8rem;
      border-radius: 10px;
      border: 1px solid #e2e8f0;
      font-size: 0.95rem;
      background: #fff;
      transition: border-color .2s ease, box-shadow .2s ease;
    }

    .input-group input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(229,57,53,0.2);
      outline: none;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 0.8rem;
      transform: translateY(-50%);
      cursor: pointer;
      color: #6b7280;
      transition: color 0.2s;
    }

    .toggle-password:hover {
      color: var(--primary);
    }

    .login-card .btn-primary {
      width: 100%;
      margin-top: 0.5rem;
      font-size: 1rem;
    }

    .login-card p.small {
      margin-top: 1rem;
    }

    .alert {
      background: #fee2e2;
      color: #b91c1c;
      border-left: 4px solid var(--primary);
      padding: 0.75rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      font-weight: 500;
      text-align: left;
    }

    @media (max-width:600px){
      .login-container { padding-top: 4rem; }
      .login-card { padding:1.5rem; }
    }
  </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="login-container">
  <div class="login-card">
    <h2>Iniciar Sesión</h2>

    <?php if($mensaje): ?>
      <div class="alert"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <form method="POST">
      <label for="correo">Correo electrónico</label>
      <input type="email" id="correo" name="correo" required placeholder="ejemplo@correo.com">

      <label for="password">Contraseña</label>
      <div class="input-group">
        <input type="password" id="password" name="password" required placeholder="••••••••">
        <span class="toggle-password" id="togglePassword">
          👁️
        </span>
      </div>

      <button class="btn-primary" type="submit">Ingresar</button>
    </form>

    <p class="small">¿No tienes cuenta? <a href="registro.php" class="link">Regístrate</a></p>
  </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
  const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('password');

  togglePassword.addEventListener('click', () => {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    togglePassword.textContent = type === 'password' ? '👁️' : '🙈';
  });
</script>
</body>
</html>
