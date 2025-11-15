<?php
// includes/notificaciones_api.php
require_once 'conexion.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['count' => 0]);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Contar las no leídas
$sql = "SELECT COUNT(*) AS cnt FROM notificaciones WHERE id_usuario = ? AND estado = 'pendiente'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res = $stmt->get_result();
$count = $res->fetch_assoc()['cnt'] ?? 0;

echo json_encode(['count' => $count]);
