<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

$equipos = [];
$errorDb = null;

try {
    $scon = conectarFusaforDb();
    $result = $scon->query('SELECT ID_equipo, Nombre, Ciudad, Tecnico FROM equipos ORDER BY ID_equipo ASC');
    while ($row = $result->fetch_assoc()) {
        $equipos[] = $row;
    }
    $scon->close();
} catch (mysqli_sql_exception $ex) {
    $errorDb = 'No se pudo cargar la lista de equipos.';
}
?>
<style>
  .modulo-container {
    max-width: 1000px;
    margin: 20px auto;
    padding: 20px;
    background-image: url("img/fondo4.jpg");
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
    border-radius: 40px;
  }
  .modulo-container h1 {
    text-align: center;
    color: #fff;
  }
  .modulo-container table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    margin-bottom: 20px;
    background-color: #fff;
  }
  .modulo-container table,
  .modulo-container th,
  .modulo-container td {
    border: 1px solid #ccc;
  }
  .modulo-container th,
  .modulo-container td {
    padding: 10px;
    text-align: center;
  }
  .modulo-container th {
    background-color: #007bff;
    color: #fff;
  }
  .modulo-container .actions {
    text-align: center;
    white-space: nowrap;
  }
</style>

<div class="modulo-container">
  <h1>Lista de Equipos</h1>

  <?php if ($errorDb !== null): ?>
    <div class="alert alert-danger"><?php echo e($errorDb); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Ciudad / Localidad</th>
          <th>Técnico</th>
          <th>Editar / Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($equipos) > 0): ?>
          <?php foreach ($equipos as $row): ?>
            <tr>
              <td><?php echo e($row['ID_equipo']); ?></td>
              <td><?php echo e($row['Nombre']); ?></td>
              <td><?php echo e($row['Ciudad']); ?></td>
              <td><?php echo e($row['Tecnico']); ?></td>
              <td class="actions">
                <a href="#" data-bs-toggle="modal" data-bs-target="#editarEquipoModal" data-id="<?php echo (int) $row['ID_equipo']; ?>" title="Editar">
                  <img src="img/editar.png" alt="Editar" height="40">
                </a> |
                <a href="#" onclick="eliminarEquipo(<?php echo (int) $row['ID_equipo']; ?>); return false;" title="Eliminar">
                  <img src="img/eliminar.png" alt="Eliminar" height="30">
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5">No hay equipos disponibles.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarEquipoModal">
    Agregar Equipo Nuevo
  </button>
</div>

<!-- Modal Agregar Equipo -->
<div class="modal fade" id="agregarEquipoModal" tabindex="-1" aria-labelledby="agregarEquipoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="agregarEquipoLabel">Agregar Equipo</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="equipoForm">
          <div class="mb-3">
            <label for="Nombre" class="form-label">Nombre:</label>
            <input type="text" class="form-control" id="Nombre" name="Nombre" required>
          </div>
          <div class="mb-3">
            <label for="Ciudad" class="form-label">Ciudad:</label>
            <input type="text" class="form-control" id="Ciudad" name="Ciudad" required>
          </div>
          <div class="mb-3">
            <label for="Tecnico" class="form-label">Técnico:</label>
            <input type="text" class="form-control" id="Tecnico" name="Tecnico" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorAgregar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="validarFormularioEquipo()">Grabar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Equipo -->
<div class="modal fade" id="editarEquipoModal" tabindex="-1" aria-labelledby="editarEquipoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="editarEquipoLabel">Editar Equipo</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="editarEquipoForm">
          <input type="hidden" id="EditarIDEquipo" name="ID_equipo">
          <div class="mb-3">
            <label for="Nombre2" class="form-label">Nombre:</label>
            <input type="text" class="form-control" id="Nombre2" name="Nombre" required>
          </div>
          <div class="mb-3">
            <label for="Ciudad2" class="form-label">Ciudad:</label>
            <input type="text" class="form-control" id="Ciudad2" name="Ciudad" required>
          </div>
          <div class="mb-3">
            <label for="Tecnico2" class="form-label">Técnico:</label>
            <input type="text" class="form-control" id="Tecnico2" name="Tecnico" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorEditar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="guardarEdicionEquipo()">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<script>
function validarFormularioEquipo() {
  var Nombre = $("#Nombre").val().trim();
  var Ciudad = $("#Ciudad").val().trim();
  var Tecnico = $("#Tecnico").val().trim();

  if (Nombre === "") {
    alert("Por favor, ingrese Nombre del Equipo.");
    return false;
  }
  if (Ciudad === "") {
    alert("Por favor, ingrese el nombre de la Ciudad.");
    return false;
  }
  if (Tecnico === "") {
    alert("Por favor, ingrese Nombre del Técnico.");
    return false;
  }

  $("#mensajeErrorAgregar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "equipos/insertarequipos.php",
    data: { Nombre1: Nombre, Ciudad1: Ciudad, Tecnico1: Tecnico },
    success: function () {
      cargarModulo("equipos/");
    },
    error: function (xhr) {
      $("#mensajeErrorAgregar").removeClass("d-none").text(xhr.responseText || "Error al guardar el equipo.");
    }
  });
}

function eliminarEquipo(ID_equipo) {
  if (!confirm("¿Estás seguro de que quieres eliminar este equipo?")) {
    return;
  }

  $.ajax({
    type: "POST",
    url: "equipos/eliminarequipo.php",
    data: { ID_equipo: ID_equipo },
    success: function () {
      cargarModulo("equipos/");
    },
    error: function (xhr) {
      alert(xhr.responseText || "No se pudo eliminar el equipo.");
    }
  });
}

$("#editarEquipoModal").on("show.bs.modal", function (event) {
  var enlace = $(event.relatedTarget);
  var ID_Equipo = enlace.data("id");

  $("#mensajeErrorEditar").addClass("d-none").text("");
  $("#EditarIDEquipo").val(ID_Equipo);
  $("#Nombre2").val("");
  $("#Ciudad2").val("");
  $("#Tecnico2").val("");

  $.ajax({
    type: "GET",
    url: "equipos/obtenerequipo.php",
    data: { ID_equipo: ID_Equipo },
    dataType: "json",
    success: function (equipo) {
      if (equipo && equipo.ID_equipo) {
        $("#EditarIDEquipo").val(equipo.ID_equipo);
        $("#Nombre2").val(equipo.Nombre);
        $("#Ciudad2").val(equipo.Ciudad);
        $("#Tecnico2").val(equipo.Tecnico);
      } else {
        $("#mensajeErrorEditar").removeClass("d-none").text("No se encontró el equipo seleccionado.");
      }
    },
    error: function () {
      $("#mensajeErrorEditar").removeClass("d-none").text("Error al cargar los datos del equipo.");
    }
  });
});

function guardarEdicionEquipo() {
  var ID_equipo = $("#EditarIDEquipo").val();
  var Nombre = $("#Nombre2").val().trim();
  var Ciudad = $("#Ciudad2").val().trim();
  var Tecnico = $("#Tecnico2").val().trim();

  if (!ID_equipo) {
    alert("No se pudo identificar el equipo a editar.");
    return false;
  }
  if (Nombre === "") {
    alert("Por favor, ingrese Nombre del Equipo.");
    return false;
  }
  if (Ciudad === "") {
    alert("Por favor, ingrese el nombre de la Ciudad.");
    return false;
  }
  if (Tecnico === "") {
    alert("Por favor, ingrese Nombre del Técnico.");
    return false;
  }

  $("#mensajeErrorEditar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "equipos/actualizarequipo.php",
    data: { ID_equipo: ID_equipo, Nombre2: Nombre, Ciudad2: Ciudad, Tecnico2: Tecnico },
    success: function () {
      cargarModulo("equipos/");
    },
    error: function (xhr) {
      $("#mensajeErrorEditar").removeClass("d-none").text(xhr.responseText || "Error al actualizar el equipo.");
    }
  });
}
</script>
