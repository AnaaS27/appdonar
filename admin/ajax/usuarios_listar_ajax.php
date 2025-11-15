<?php
require_once '../../includes/conexion.php';

header('Content-Type: application/json; charset=utf-8');

// ========================
// 1. Recibir parámetros POST
// ========================
$buscar   = $_POST['search']['value'] ?? '';
$inicio   = intval($_POST['start'] ?? 0);
$longitud = intval($_POST['length'] ?? 10);
$draw     = intval($_POST['draw'] ?? 0);

// ========================
// 2. Verificar campo email/correo
// ========================
$columnaCorreo = "correo";
$check = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'correo'");
if ($check->num_rows == 0) {
    $columnaCorreo = "email";
}

// ========================
// 3. Total sin filtro
// ========================
$sqlTotal = "
    SELECT COUNT(*) AS total
    FROM usuarios
";
$total = $conn->query($sqlTotal)->fetch_assoc()['total'];

// ========================
// 4. Total filtrados
// ========================
$sqlFiltro = $conn->prepare("
    SELECT COUNT(*) AS filtrados
    FROM usuarios u
    LEFT JOIN roles r ON u.id_rol = r.id_rol
    WHERE u.nombre_completo LIKE ?
       OR u.$columnaCorreo LIKE ?
       OR u.telefono LIKE ?
       OR r.nombre_rol LIKE ?
");

$like = "%$buscar%";
$sqlFiltro->bind_param("ssss", $like, $like, $like, $like);
$sqlFiltro->execute();
$resFiltro = $sqlFiltro->get_result()->fetch_assoc()['filtrados'];

// ========================
// 5. Consulta principal
// ========================
$sql = $conn->prepare("
    SELECT 
        u.id_usuario,
        u.nombre_completo,
        u.$columnaCorreo AS correo,
        r.nombre_rol,
        u.id_rol,
        u.activo
    FROM usuarios u
    LEFT JOIN roles r ON u.id_rol = r.id_rol
    WHERE u.nombre_completo LIKE ?
       OR u.$columnaCorreo LIKE ?
       OR u.telefono LIKE ?
       OR r.nombre_rol LIKE ?
    ORDER BY u.id_usuario DESC
    LIMIT ?, ?
");

$sql->bind_param("ssssii", $like, $like, $like, $like, $inicio, $longitud);
$sql->execute();
$res = $sql->get_result();

// ========================
// 6. Construir datos para DataTables
// ========================
$data = [];

while ($u = $res->fetch_assoc()) {

    $activoBadge = $u['activo']
        ? '<span class="badge bg-success">Sí</span>'
        : '<span class="badge bg-danger">No</span>';

    // ==================================================
    // BOTONES ACTUALIZADOS CON TODOS LOS DATA-ATRIBUTES
    // ==================================================
    $acciones = '
        <button class="btn btn-sm btn-warning btnEditar"
            data-id="'.$u['id_usuario'].'"
            data-nombre="'.htmlspecialchars($u['nombre_completo']).'"
            data-email="'.htmlspecialchars($u['correo']).'"
            data-rol="'.$u['id_rol'].'"
            data-activo="'.$u['activo'].'">
            Editar
        </button>

        <button class="btn btn-sm btn-danger btnEliminar"
            data-id="'.$u['id_usuario'].'"
            data-nombre="'.htmlspecialchars($u['nombre_completo']).'">
            Eliminar
        </button>
    ';

    $data[] = [
        $u['id_usuario'],                         // 0
        htmlspecialchars($u['nombre_completo']),  // 1
        htmlspecialchars($u['correo']),           // 2
        htmlspecialchars($u['nombre_rol']),       // 3
        $activoBadge,                             // 4
        $acciones                                  // 5
    ];
}

// ========================
// 7. Respuesta final
// ========================
echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $total,
    "recordsFiltered" => $resFiltro,
    "data" => $data
]);

