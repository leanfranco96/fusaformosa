<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

$jugadores = [];
$equipos = [];
$errorDb = null;

try {
    $scon = conectarFusaforDb();

    $sqlJugadores = 'SELECT j.ID_jugador, j.Apellido, j.Nombre, j.FechaNacimiento, j.EquipoID, e.Nombre AS EquipoNombre, j.Posicion
                     FROM jugadores j
                     LEFT JOIN equipos e ON j.EquipoID = e.ID_equipo
                     ORDER BY j.ID_jugador ASC';
    $result = $scon->query($sqlJugadores);
    while ($row = $result->fetch_assoc()) {
        $jugadores[] = $row;
    }

    $resEquipos = $scon->query('SELECT ID_equipo, Nombre FROM equipos ORDER BY Nombre ASC');
    while ($eq = $resEquipos->fetch_assoc()) {
        $equipos[] = $eq;
    }

    $scon->close();
} catch (mysqli_sql_exception $ex) {
    $errorDb = 'No se pudo cargar la lista de jugadores.';
}
?>
<style>
  .modulo-container {
    max-width: 1200px;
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
  <h1>Lista de Jugadores</h1>

  <?php if ($errorDb !== null): ?>
    <div class="alert alert-danger"><?php echo e($errorDb); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>ID Jugador</th>
          <th>Apellido</th>
          <th>Nombre</th>
          <th>Fecha de Nacimiento</th>
          <th>Equipo</th>
          <th>Posición</th>
          <th>Editar / Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($jugadores) > 0): ?>
          <?php foreach ($jugadores as $row): ?>
            <tr>
              <td><?php echo e($row['ID_jugador']); ?></td>
              <td><?php echo e($row['Apellido']); ?></td>
              <td><?php echo e($row['Nombre']); ?></td>
              <td><?php echo e($row['FechaNacimiento']); ?></td>
              <td><?php echo e($row['EquipoNombre'] ?? $row['EquipoID']); ?></td>
              <td><?php echo e($row['Posicion']); ?></td>
              <td class="actions">
                <a href="#" data-bs-toggle="modal" data-bs-target="#editarJugadorModal" data-id="<?php echo (int) $row['ID_jugador']; ?>" title="Editar">
                  <img src="img/editar.png" alt="Editar" height="40">
                </a> |
                <a href="#" onclick="eliminarJugador(<?php echo (int) $row['ID_jugador']; ?>); return false;" title="Eliminar">
                  <img src="img/eliminar.png" alt="Eliminar" height="30">
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7">No hay jugadores disponibles.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarJugadorModal">
    Agregar Nuevo Jugador
  </button>
</div>

<!-- Modal Agregar Jugador -->
<div class="modal fade" id="agregarJugadorModal" tabindex="-1" aria-labelledby="agregarJugadorLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="agregarJugadorLabel">Agregar Jugador</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="jugadorForm">
          <div class="mb-3">
            <label for="Apellido" class="form-label">Apellido:</label>
            <input type="text" class="form-control" id="Apellido" name="Apellido" required>
          </div>
          <div class="mb-3">
            <label for="Nombre" class="form-label">Nombre:</label>
            <input type="text" class="form-control" id="Nombre" name="Nombre" required>
          </div>
          <div class="mb-3">
            <label for="FechaNacimiento" class="form-label">Fecha de Nacimiento:</label>
            <input type="date" class="form-control" id="FechaNacimiento" name="FechaNacimiento" required>
          </div>
          <div class="mb-3">
            <label for="EquipoID" class="form-label">Equipo:</label>
            <select class="form-select form-select-sm" id="EquipoID" name="EquipoID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($equipos as $eq): ?>
                <option value="<?php echo (int) $eq['ID_equipo']; ?>"><?php echo e($eq['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="Posicion" class="form-label">Posición:</label>
            <input type="text" class="form-control" id="Posicion" name="Posicion" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorJugadorAgregar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="validarFormularioJugador()">Grabar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Jugador -->
<div class="modal fade" id="editarJugadorModal" tabindex="-1" aria-labelledby="editarJugadorLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="editarJugadorLabel">Editar Jugador</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="editarJugadorForm">
          <input type="hidden" id="EditarIDJugador" name="ID_jugador">
          <div class="mb-3">
            <label for="Apellido2" class="form-label">Apellido:</label>
            <input type="text" class="form-control" id="Apellido2" name="Apellido" required>
          </div>
          <div class="mb-3">
            <label for="Nombre2" class="form-label">Nombre:</label>
            <input type="text" class="form-control" id="Nombre2" name="Nombre" required>
          </div>
          <div class="mb-3">
            <label for="FechaNacimiento2" class="form-label">Fecha de Nacimiento:</label>
            <input type="date" class="form-control" id="FechaNacimiento2" name="FechaNacimiento" required>
          </div>
          <div class="mb-3">
            <label for="EquipoID2" class="form-label">Equipo:</label>
            <select class="form-select form-select-sm" id="EquipoID2" name="EquipoID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($equipos as $eq): ?>
                <option value="<?php echo (int) $eq['ID_equipo']; ?>"><?php echo e($eq['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="Posicion2" class="form-label">Posición:</label>
            <input type="text" class="form-control" id="Posicion2" name="Posicion" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorJugadorEditar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="guardarEdicionJugador()">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<script>
function validarFormularioJugador() {
  var Apellido = $("#Apellido").val().trim();
  var Nombre = $("#Nombre").val().trim();
  var FechaNacimiento = $("#FechaNacimiento").val().trim();
  var EquipoID = $("#EquipoID").val().trim();
  var Posicion = $("#Posicion").val().trim();

  if (Apellido === "") { alert("Por favor, ingrese Apellido."); return false; }
  if (Nombre === "") { alert("Por favor, ingrese Nombre."); return false; }
  if (FechaNacimiento === "") { alert("Por favor, ingrese Fecha de Nacimiento."); return false; }
  if (EquipoID === "") { alert("Por favor, seleccione un Equipo."); return false; }
  if (Posicion === "") { alert("Por favor, ingrese Posición."); return false; }

  $("#mensajeErrorJugadorAgregar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "jugadores/insertarjugador.php",
    data: {
      Apellido: Apellido,
      Nombre: Nombre,
      FechaNacimiento: FechaNacimiento,
      EquipoID: EquipoID,
      Posicion: Posicion
    },
    success: function () {
      cargarModulo("jugadores/");
    },
    error: function (xhr) {
      $("#mensajeErrorJugadorAgregar").removeClass("d-none").text(xhr.responseText || "Error al guardar el jugador.");
    }
  });
}

function eliminarJugador(ID_jugador) {
  if (!confirm("¿Estás seguro de que quieres eliminar este jugador?")) {
    return;
  }

  $.ajax({
    type: "POST",
    url: "jugadores/eliminarjugador.php",
    data: { ID_jugador: ID_jugador },
    success: function () {
      cargarModulo("jugadores/");
    },
    error: function (xhr) {
      alert(xhr.responseText || "No se pudo eliminar el jugador.");
    }
  });
}

$("#editarJugadorModal").on("show.bs.modal", function (event) {
  var ID_jugador = $(event.relatedTarget).data("id");

  $("#mensajeErrorJugadorEditar").addClass("d-none").text("");
  $("#EditarIDJugador").val(ID_jugador);
  $("#Apellido2, #Nombre2, #FechaNacimiento2, #EquipoID2, #Posicion2").val("");

  $.ajax({
    type: "GET",
    url: "jugadores/obtenerjugador.php",
    data: { ID_jugador: ID_jugador },
    dataType: "json",
    success: function (jugador) {
      if (jugador && jugador.ID_jugador) {
        $("#EditarIDJugador").val(jugador.ID_jugador);
        $("#Apellido2").val(jugador.Apellido);
        $("#Nombre2").val(jugador.Nombre);
        $("#FechaNacimiento2").val(jugador.FechaNacimiento);
        $("#EquipoID2").val(jugador.EquipoID);
        $("#Posicion2").val(jugador.Posicion);
      } else {
        $("#mensajeErrorJugadorEditar").removeClass("d-none").text("No se encontró el jugador seleccionado.");
      }
    },
    error: function () {
      $("#mensajeErrorJugadorEditar").removeClass("d-none").text("Error al cargar los datos del jugador.");
    }
  });
});

function guardarEdicionJugador() {
  var ID_jugador = $("#EditarIDJugador").val();
  var Apellido = $("#Apellido2").val().trim();
  var Nombre = $("#Nombre2").val().trim();
  var FechaNacimiento = $("#FechaNacimiento2").val().trim();
  var EquipoID = $("#EquipoID2").val().trim();
  var Posicion = $("#Posicion2").val().trim();

  if (!ID_jugador) { alert("No se pudo identificar el jugador."); return false; }
  if (Apellido === "") { alert("Por favor, ingrese Apellido."); return false; }
  if (Nombre === "") { alert("Por favor, ingrese Nombre."); return false; }
  if (FechaNacimiento === "") { alert("Por favor, ingrese Fecha de Nacimiento."); return false; }
  if (EquipoID === "") { alert("Por favor, seleccione un Equipo."); return false; }
  if (Posicion === "") { alert("Por favor, ingrese Posición."); return false; }

  $("#mensajeErrorJugadorEditar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "jugadores/actualizarjugador.php",
    data: {
      ID_jugador: ID_jugador,
      Apellido: Apellido,
      Nombre: Nombre,
      FechaNacimiento: FechaNacimiento,
      EquipoID: EquipoID,
      Posicion: Posicion
    },
    success: function () {
      cargarModulo("jugadores/");
    },
    error: function (xhr) {
      $("#mensajeErrorJugadorEditar").removeClass("d-none").text(xhr.responseText || "Error al actualizar el jugador.");
    }
  });
}
</script>
