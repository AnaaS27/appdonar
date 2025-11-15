<?php
// admin/usuarios.php
require_once '../includes/conexion.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 5) {
    echo "<div class='alert alert-danger'>Acceso denegado.</div>";
    return;
}

// acciones: crear, editar, eliminar
$mensaje = "";
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'crear') {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $id_rol = intval($_POST['id_rol'] ?? 1);

        if (!$nombre) $errores[] = "Nombre requerido.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido.";
        if (strlen($password) < 6) $errores[] = "Contraseña mínimo 6 caracteres.";

        $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) $errores[] = "Ya existe un usuario con ese correo.";

        if (empty($errores)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO usuarios (id_rol, correo, contrasena_hash, nombre_completo, telefono, activo) VALUES (?, ?, ?, ?, '', 1)");
            $stmt->bind_param("isss", $id_rol, $email, $hash, $nombre);
            if ($stmt->execute()) {
                $mensaje = "Usuario creado correctamente.";
            } else {
                $errores[] = "Error al crear usuario.";
            }
        }
    }

    if ($action === 'editar') {
        $id = intval($_POST['id']);
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $id_rol = intval($_POST['id_rol'] ?? 1);
        $activo = isset($_POST['activo']) ? 1 : 0;

        if (!$nombre) $errores[] = "Nombre requerido.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido.";

        if (empty($errores)) {
            $stmt = $conn->prepare("UPDATE usuarios SET nombre_completo=?, correo=?, id_rol=?, activo=? WHERE id_usuario=?");
            $stmt->bind_param("ssiii", $nombre, $email, $id_rol, $activo, $id);
            if ($stmt->execute()) {
                $mensaje = "Usuario actualizado.";
            } else {
                $errores[] = "Error al actualizar.";
            }
        }
    }

    if ($action === 'eliminar') {
        $id = intval($_POST['id']);
        if ($id == $_SESSION['id_usuario']) {
            $errores[] = "No puedes eliminar tu propia cuenta.";
        } else {
            $r = $conn->query("SELECT id_rol FROM usuarios WHERE id_usuario = $id");
            $row = $r->fetch_assoc();
            if ($row && $row['id_rol'] == 5) {
                $adminCount = $conn->query("SELECT COUNT(*) AS c FROM usuarios WHERE id_rol = 5")->fetch_assoc()['c'];
                if ($adminCount <= 1) {
                    $errores[] = "No se puede eliminar el último administrador.";
                }
            }
        }
        if (empty($errores)) {
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $mensaje = "Usuario eliminado.";
            } else {
                $errores[] = "Error al eliminar usuario.";
            }
        }
    }
}

$rolesRes = $conn->query("SELECT id_rol, nombre_rol FROM roles ORDER BY id_rol");
?>

<!-- =================== ESTILOS EXTRA =================== -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
.admin-card {
    background: #fff;
    padding: 1.3rem;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* FIX: evitar que los botones y filtros se encimen */
.dataTables_wrapper .dataTables_filter {
    float: right !important;
    margin-bottom: 10px;
}
.dataTables_wrapper .dataTables_length {
    float: left !important;
    margin-bottom: 10px;
}

/* Encabezados que no se tapen */
table.dataTable thead th {
    white-space: nowrap !important;
}

/* Asegurar ancho completo */
table.dataTable {
    width: 100% !important;
}
</style>

<div class="admin-card">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Usuarios & Roles</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">+ Nuevo Usuario</button>
  </div>

  <?php if(!empty($errores)): ?>
    <div class="alert alert-danger">
      <?php foreach($errores as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?>
    </div>
  <?php endif; ?>

  <?php if($mensaje): ?>
    <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table id="tablaUsuarios" class="table table-striped table-hover" style="width:100%;">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Rol</th>
          <th>Activo</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      </tbody>
    </table>
  </div>
</div>


<!-- =================== Modal Crear =================== -->
<div class="modal fade" id="modalCrear" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" id="formCrearUsuario">
      <input type="hidden" name="action" value="crear">
      <div class="modal-header">
        <h5 class="modal-title">Crear nuevo usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Nombre</label><input name="nombre" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Contraseña</label><input name="password" type="password" class="form-control" required minlength="6"></div>
        <div class="mb-2">
          <label class="form-label">Rol</label>
          <select name="id_rol" class="form-select" required>
            <?php
              $rolesRes->data_seek(0);
              while($r = $rolesRes->fetch_assoc()):
            ?>
              <option value="<?= $r['id_rol'] ?>"><?= htmlspecialchars($r['nombre_rol']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-primary" type="submit">Crear usuario</button>
      </div>
    </form>
  </div>
</div>

<!-- =================== Modal Editar =================== -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" id="formEditarUsuario">
      <input type="hidden" name="action" value="editar">
      <input type="hidden" name="id" id="edit_id">

      <div class="modal-header">
        <h5 class="modal-title">Editar usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-2">
          <label class="form-label">Nombre</label>
          <input name="nombre" id="edit_nombre" class="form-control" required>
        </div>

        <div class="mb-2">
          <label class="form-label">Email</label>
          <input name="email" type="email" id="edit_email" class="form-control" required>
        </div>

        <div class="mb-2">
          <label class="form-label">Rol</label>
          <select name="id_rol" id="edit_rol" class="form-select" required>
            <?php
              $rolesRes->data_seek(0);
              while($r = $rolesRes->fetch_assoc()):
            ?>
              <option value="<?= $r['id_rol'] ?>"><?= htmlspecialchars($r['nombre_rol']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-check mt-2">
          <input type="checkbox" name="activo" id="edit_activo" class="form-check-input">
          <label class="form-check-label">Activo</label>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-success" type="submit">Guardar cambios</button>
      </div>
    </form>
  </div>
</div>


<!-- =================== Modal Eliminar =================== -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" id="formEliminarUsuario">
      <input type="hidden" name="action" value="eliminar">
      <input type="hidden" name="id" id="delete_id">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Eliminar usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>¿Seguro que deseas eliminar este usuario?</p>
        <p class="fw-bold" id="delete_nombre"></p>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancelar</button>
        <button class="btn btn-danger" type="submit">Eliminar</button>
      </div>

    </form>
  </div>
</div>



<!-- =================== SCRIPTS =================== -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
$(document).ready(function() {

    // =======================
    // DATATABLE
    // =======================
    let tabla = $('#tablaUsuarios').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "ajax/usuarios_listar_ajax.php",
            type: "POST"
        },
        columns: [
            { data: 0 },
            { data: 1 },
            { data: 2 },
            { data: 3 },
            { data: 4 },
            { data: 5 }
        ],
        pageLength: 10,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
        }
    });


    // ============================================================
    // ABRIR MODAL EDITAR
    // ============================================================
    $(document).on("click", ".btnEditar", function() {

        $("#edit_id").val($(this).data("id"));
        $("#edit_nombre").val($(this).data("nombre"));
        $("#edit_email").val($(this).data("email"));
        $("#edit_rol").val($(this).data("rol"));
        $("#edit_activo").prop("checked", $(this).data("activo") == 1);

        $("#modalEditar").modal("show");
    });


    // ============================================================
    // ABRIR MODAL ELIMINAR
    // ============================================================
    $(document).on("click", ".btnEliminar", function() {
        $("#delete_id").val($(this).data("id"));
        $("#delete_nombre").text($(this).data("nombre"));
        $("#modalEliminar").modal("show");
    });


    // ============================================================
    // FORMULARIO CREAR
    // ============================================================
    $("#formCrearUsuario").on("submit", function(e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.post("usuarios.php", formData, function(resp) {

            Swal.fire({
                icon: 'success',
                title: 'Usuario creado correctamente',
                timer: 1500,
                showConfirmButton: false
            });

            $("#modalCrear").modal("hide");
            tabla.ajax.reload();

        }).fail(function() {
            Swal.fire("Error", "Ocurrió un error al crear el usuario.", "error");
        });
    });


    // ============================================================
    // FORMULARIO EDITAR
    // ============================================================
    $("#formEditarUsuario").on("submit", function(e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.post("usuarios.php", formData, function(resp) {

            Swal.fire({
                icon: 'success',
                title: 'Usuario actualizado',
                timer: 1500,
                showConfirmButton: false
            });

            $("#modalEditar").modal("hide");
            tabla.ajax.reload();

        }).fail(function() {
            Swal.fire("Error", "No se pudo actualizar el usuario.", "error");
        });
    });


    // ============================================================
    // FORMULARIO ELIMINAR
    // ============================================================
    $("#formEliminarUsuario").on("submit", function(e) {
        e.preventDefault();

        let formData = $(this).serialize();

        Swal.fire({
            title: "¿Eliminar usuario?",
            text: "Esta acción no se puede deshacer",
            icon: "warning",
            showCancelButton: true,
            cancelButtonText: "Cancelar",
            confirmButtonText: "Eliminar",
        }).then(result => {

            if (result.isConfirmed) {

                $.post("usuarios.php", formData, function(resp) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Usuario eliminado',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    $("#modalEliminar").modal("hide");
                    tabla.ajax.reload();

                }).fail(function() {
                    Swal.fire("Error", "No se pudo eliminar el usuario.", "error");
                });

            }
        });
    });

});
</script>
