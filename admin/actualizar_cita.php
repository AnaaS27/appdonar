<?php
require_once '../includes/conexion.php';
session_start();
if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 5) {
    die("Acceso denegado.");
}

$id_cita = intval($_POST['id_cita']);
$accion = $_POST['accion'];

$estado = ($accion == 'aceptar') ? 'aceptada' : 'rechazada';
$conn->query("UPDATE citas SET estado = '$estado' WHERE id_cita = $id_cita");

echo "<script>alert('Cita $estado correctamente'); window.location='dashboard.php';</script>";
