<?php
require_once '../../includes/conexion.php';

header('Content-Type: application/json');

$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$password = $_POST['password'] ?? '';
$id_rol = intval($_POST['id_rol']);

$errores = [];

if (!$nombre) $errores[] = "Nombre requerido.";
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = "Correo inválido.";
if (strlen($password) < 6) $errores[] = "La contraseña debe tener mínimo 6 caracteres.";

$stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) $errores[] = "El correo ya está registrado.";

if (!empty($errores)) {
    echo json_encode(["ok"=>false, "msg"=>implode("<br>", $errores)]);
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, correo, telefono, id_rol, contrasena_hash, activo)
VALUES (?, ?, ?, ?, ?, 1)");
$stmt->bind_param("sssiss", $nombre, $correo, $telefono, $id_rol, $hash);

echo $stmt->execute()
    ? json_encode(["ok"=>true, "msg"=>"Usuario creado correctamente"])
    : json_encode(["ok"=>false, "msg"=>"Error al crear"]);
