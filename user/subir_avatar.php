<?php
// user/subir_avatar.php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}
$id_usuario = $_SESSION['id_usuario'];
$mensaje = "";
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    if ($file['error'] !== UPLOAD_ERR_OK) $errores[] = "Error al subir el archivo.";
    else {
        $allowed = ['image/jpeg','image/png','image/webp'];
        if (!in_array($file['type'], $allowed)) $errores[] = "Tipo de archivo no permitido. Solo JPG, PNG o WEBP.";
        if ($file['size'] > 2 * 1024 * 1024) $errores[] = "El archivo excede 2MB.";
        if (empty($errores)) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $nombreArchivo = 'avatar_' . $id_usuario . '_' . time() . '.' . $ext;
            $dir = __DIR__ . '/../uploads/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $dest = $dir . $nombreArchivo;
            if (move_uploaded_file($file['tmp_name'], $dest)) {
                // actualizar en tabla donantes (si existe)
                $res = $conn->prepare("SELECT id_donante FROM donantes WHERE id_usuario = ? LIMIT 1");
                $res->bind_param("i", $id_usuario);
                $res->execute();
                $r = $res->get_result();
                if ($r && $r->num_rows === 1) {
                    $id_don = $r->fetch_assoc()['id_donante'];
                    $rutaPublica = 'uploads/' . $nombreArchivo;
                    $upd = $conn->prepare("UPDATE donantes SET avatar = ? WHERE id_donante = ?");
                    $upd->bind_param("si", $rutaPublica, $id_don);
                    if ($upd->execute()) {
                        $mensaje = "✅ Avatar subido correctamente.";
                    } else $errores[] = "No se pudo guardar la ruta en la base de datos.";
                } else {
                    $errores[] = "Perfil de donante no encontrado para asociar avatar.";
                }
            } else $errores[] = "No se pudo mover el archivo al destino.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Subir Avatar | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container">
  <h2>Subir Avatar</h2>

  <?php if(!empty($errores)): ?>
    <div class="card" style="border-left:4px solid #E53935;">
      <ul><?php foreach($errores as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
    </div>
  <?php endif; ?>

  <?php if($mensaje): ?>
    <div class="card" style="border-left:4px solid #2ecc71;"><?php echo htmlspecialchars($mensaje); ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Selecciona imagen (JPG/PNG/WEBP) - máximo 2MB</label>
    <input type="file" name="avatar" accept="image/*" required>
    <button class="btn-primary" type="submit">Subir avatar</button>
  </form>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>
