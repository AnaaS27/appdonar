<?php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 5) {
    die("Acceso denegado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_centro = intval($_POST['id_centro']);
    $fecha_hora = $_POST['fecha_hora'];

    $dt = new DateTime($fecha_hora);
    $now = new DateTime();
    if ($dt <= $now) {
        die("<script>alert('❌ No puedes publicar horarios pasados.'); window.location='dashboard.php';</script>");
    }

    // Verificar si ya existe
    $check = $conn->prepare("SELECT id_horario FROM horarios_disponibles WHERE id_centro = ? AND fecha_hora = ?");
    $check->bind_param("is", $id_centro, $fecha_hora);
    $check->execute();
    $r = $check->get_result();
    if ($r->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO horarios_disponibles (id_centro, fecha_hora, disponible) VALUES (?, ?, 1)");
        $stmt->bind_param("is", $id_centro, $fecha_hora);
        $stmt->execute();
        echo "<script>alert('✅ Horario publicado correctamente.'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('⚠️ Ese horario ya existe.'); window.location='dashboard.php';</script>";
    }
}
