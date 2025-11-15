<?php
require_once "../includes/conexion.php";

$tipo_sangre = $_GET['tipo'] ?? "";
$centro = $_GET['centro'] ?? "";
$nombre = $_GET['nombre'] ?? "";

$sql = "SELECT u.nombre_completo, d.tipo_sangre, d.ultima_donacion, c.nombre_centro
        FROM donantes d
        JOIN usuarios u ON d.id_usuario = u.id_usuario
        JOIN centros c ON d.id_centro = c.id_centro
        WHERE 1";

if($tipo_sangre != "") $sql .= " AND d.tipo_sangre = '$tipo_sangre'";
if($centro != "")      $sql .= " AND c.id_centro = $centro";
if($nombre != "")      $sql .= " AND u.nombre_completo LIKE '%$nombre%'";

$res = $conn->query($sql);

$data = [];

while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
