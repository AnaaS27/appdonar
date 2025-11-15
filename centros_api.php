<?php
// centros_api.php
require_once 'includes/conexion.php';
header('Content-Type: application/json; charset=utf-8');

$centros = [];
// Intentamos recuperar coordenadas desde centros_coordenadas (si existe) y unir con centros
$res = $conn->query("SELECT ce.id_centro, ce.nombre_centro, ce.direccion, ce.ciudad, ce.telefono, ce.correo_contacto, cc.lat, cc.lng
                     FROM centros ce
                     LEFT JOIN centros_coordenadas cc ON cc.id_centro = ce.id_centro");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        // si no hay lat/lng, asignamos null
        $centros[] = [
            'id_centro' => (int)$row['id_centro'],
            'nombre' => $row['nombre_centro'],
            'direccion' => $row['direccion'],
            'ciudad' => $row['ciudad'],
            'telefono' => $row['telefono'],
            'correo' => $row['correo_contacto'],
            'lat' => $row['lat'] !== null ? (float)$row['lat'] : null,
            'lng' => $row['lng'] !== null ? (float)$row['lng'] : null
        ];
    }
}

echo json_encode(['status'=>'ok','centros'=>$centros], JSON_UNESCAPED_UNICODE|JSON_NUMERIC_CHECK);
