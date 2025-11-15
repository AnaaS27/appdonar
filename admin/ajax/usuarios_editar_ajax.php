<?php
require_once '../../includes/conexion.php';

header('Content-Type: application/json');

// Obtener datos para modal
if ($_POST['action'] === "obtener") {
    $id = intval($_POST['id']);
    $res = $conn->query("SELECT * FROM usuarios WHERE id_usuario=$id");
    echo json_encode($res->fetch_assoc());
    exit;
}

// Guardar cambios
$id = intval($_POST['id']);
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$id_rol = intval($_POST['id_rol']);
$activo = isset($_POST['activo']) ? 1 : 0;

$stmt = $conn->prepare("UPDATE usuarios SET nombre_completo=?, correo=?, telefono=?, id_rol=?, activo=? WHERE id_usuario=?");
$stmt->bind_param("sssiii", $nombre, $correo, $telefono, $id_rol, $activo, $id);

echo $stmt->execute()
    ? json_encode(["ok"=>true, "msg"=>"Usuario actualizado"])
    : json_encode(["ok"=>false, "msg"=>"Error al actualizar"]);
