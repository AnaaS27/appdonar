<?php
require_once '../../includes/conexion.php';
header('Content-Type: application/json');

$id = intval($_POST['id']);

$res = $conn->query("DELETE FROM usuarios WHERE id_usuario=$id");

echo $res
    ? json_encode(["ok"=>true, "msg"=>"Usuario eliminado"])
    : json_encode(["ok"=>false, "msg"=>"Error al eliminar"]);
