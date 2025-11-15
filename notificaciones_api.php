<?php
require_once 'includes/conexion.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['status' => 'error', 'msg' => 'No autenticado']);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Obtener notificaciones y alertas por separado
$notificaciones = [];
$alertas = [];

$res = $conn->prepare("SELECT id_notificacion, mensaje, fecha_envio, estado FROM notificaciones WHERE id_usuario = ? ORDER BY fecha_envio DESC LIMIT 10");
$res->bind_param("i", $id_usuario);
$res->execute();
$r = $res->get_result();
if ($r) $notificaciones = $r->fetch_all(MYSQLI_ASSOC);

$r2 = $conn->query("SELECT * FROM alertas ORDER BY fecha_creacion DESC LIMIT 5");
if ($r2) $alertas = $r2->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'status' => 'ok',
    'notificaciones' => $notificaciones,
    'alertas' => $alertas
], JSON_UNESCAPED_UNICODE);
