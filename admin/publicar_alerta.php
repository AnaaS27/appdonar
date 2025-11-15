<?php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 5) {
    die("Acceso denegado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $mensaje = trim($_POST['mensaje']);

    $stmt = $conn->prepare("INSERT INTO alertas (titulo, mensaje, tipo) VALUES (?, ?, 'urgente')");
    $stmt->bind_param("ss", $titulo, $mensaje);
    $stmt->execute();
    echo "<script>alert('✅ Alerta publicada correctamente.'); window.location='dashboard.php';</script>";
}
