<?php
// includes/conexion.php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "appdonar"; // nombre de la base de datos

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Configurar codificación
$conn->set_charset("utf8mb4");
?>
