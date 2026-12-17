<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

$partidos = [];
$equipos = [];
$errorDb = null;

try {
    $scon = conectarFusaforDb();

    $sqlPartidos = 'SELECT p.ID_partido, p.EquipoLocalID, p.EquipoVisitanteID,
                           el.Nombre AS EquipoLocalNombre, ev.Nombre AS EquipoVisitanteNombre,
                           p.Fecha, p.Hora, p.Lugar, p.ResultadoLocal, p.ResultadoVisitante
                    FROM partidos p
                    LEFT JOIN equipos el ON p.EquipoLocalID = el.ID_equipo
                    LEFT JOIN equipos ev ON p.EquipoVisitanteID = ev.ID_equipo
                    ORDER BY p.ID_partido ASC';
    $result = $scon->query($sqlPartidos);
    while ($row = $result->fetch_assoc()) {
        $partidos[] = $row;
    }

    $resEquipos = $scon->query('SELECT ID_equipo, Nombre FROM equipos ORDER BY Nombre ASC');
    while ($eq = $resEquipos->fetch_assoc()) {
        $equipos[] = $eq;
    }

    $scon->close();
} catch (mysqli_sql_exception $ex) {
    $errorDb = 'No se pudo cargar la lista de partidos.';
}
?>
<style>
  .modulo-container {
    max-width: 1500px;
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
  <h1>Lista de Partidos</h1>

  <?php if ($errorDb !== null): ?>
    <div class="alert alert-danger"><?php echo e($errorDb); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>ID Partido</th>
          <th>Equipo Local</th>
          <th>Equipo Visitante</th>
          <th>Fecha</th>
          <th>Hora</th>
          <th>Lugar</th>
          <th>Resultado Local</th>
          <th>Resultado Visitante</th>
          <th>Editar / Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($partidos) > 0): ?>
          <?php foreach ($partidos as $row): ?>
            <tr>
              <td><?php echo e($row['ID_partido']); ?></td>
              <td><?php echo e($row['EquipoLocalNombre'] ?? $row['EquipoLocalID']); ?></td>
              <td><?php echo e($row['EquipoVisitanteNombre'] ?? $row['EquipoVisitanteID']); ?></td>
              <td><?php echo e($row['Fecha']); ?></td>
              <td><?php echo e($row['Hora']); ?></td>
              <td><?php echo e($row['Lugar']); ?></td>
              <td><?php echo e($row['ResultadoLocal']); ?></td>
              <td><?php echo e($row['ResultadoVisitante']); ?></td>
              <td class="actions">
                <a href="#" data-bs-toggle="modal" data-bs-target="#editarPartidoModal" data-id="<?php echo (int) $row['ID_partido']; ?>" title="Editar">
                  <img src="img/editar.png" alt="Editar" height="40">
                </a> |
                <a href="#" onclick="eliminarPartido(<?php echo (int) $row['ID_partido']; ?>); return false;" title="Eliminar">
                  <img src="img/eliminar.png" alt="Eliminar" height="30">
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9">No hay partidos disponibles.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarPartidoModal">
    Agregar Partido Nuevo
  </button>
</div>

<!-- Modal Agregar Partido -->
<div class="modal fade" id="agregarPartidoModal" tabindex="-1" aria-labelledby="agregarPartidoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="agregarPartidoLabel">Agregar Partido</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="partidoForm">
          <div class="mb-3">
            <label for="EquipoLocalID" class="form-label">Equipo Local:</label>
            <select class="form-select form-select-sm" id="EquipoLocalID" name="EquipoLocalID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($equipos as $eq): ?>
                <option value="<?php echo (int) $eq['ID_equipo']; ?>"><?php echo e($eq['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="EquipoVisitanteID" class="form-label">Equipo Visitante:</label>
            <select class="form-select form-select-sm" id="EquipoVisitanteID" name="EquipoVisitanteID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($equipos as $eq): ?>
                <option value="<?php echo (int) $eq['ID_equipo']; ?>"><?php echo e($eq['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="Fecha" class="form-label">Fecha:</label>
            <input type="date" class="form-control" id="Fecha" name="Fecha" required>
          </div>
          <div class="mb-3">
            <label for="Hora" class="form-label">Hora:</label>
            <input type="time" class="form-control" id="Hora" name="Hora" required>
          </div>
          <div class="mb-3">
            <label for="Lugar" class="form-label">Lugar:</label>
            <input type="text" class="form-control" id="Lugar" name="Lugar" required>
          </div>
          <div class="mb-3">
            <label for="ResultadoLocal" class="form-label">Resultado Local:</label>
            <input type="number" min="0" class="form-control" id="ResultadoLocal" name="ResultadoLocal" required>
          </div>
          <div class="mb-3">
            <label for="ResultadoVisitante" class="form-label">Resultado Visitante:</label>
            <input type="number" min="0" class="form-control" id="ResultadoVisitante" name="ResultadoVisitante" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorPartidoAgregar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="validarFormularioPartido()">Grabar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Partido -->
<div class="modal fade" id="editarPartidoModal" tabindex="-1" aria-labelledby="editarPartidoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="editarPartidoLabel">Editar Partido</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="editarPartidoForm">
          <input type="hidden" id="EditarIDPartido" name="ID_partido">
          <div class="mb-3">
            <label for="EquipoLocalID2" class="form-label">Equipo Local:</label>
            <select class="form-select form-select-sm" id="EquipoLocalID2" name="EquipoLocalID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($equipos as $eq): ?>
                <option value="<?php echo (int) $eq['ID_equipo']; ?>"><?php echo e($eq['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="EquipoVisitanteID2" class="form-label">Equipo Visitante:</label>
            <select class="form-select form-select-sm" id="EquipoVisitanteID2" name="EquipoVisitanteID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($equipos as $eq): ?>
                <option value="<?php echo (int) $eq['ID_equipo']; ?>"><?php echo e($eq['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="Fecha2" class="form-label">Fecha:</label>
            <input type="date" class="form-control" id="Fecha2" name="Fecha" required>
          </div>
          <div class="mb-3">
            <label for="Hora2" class="form-label">Hora:</label>
            <input type="time" class="form-control" id="Hora2" name="Hora" required>
          </div>
          <div class="mb-3">
            <label for="Lugar2" class="form-label">Lugar:</label>
            <input type="text" class="form-control" id="Lugar2" name="Lugar" required>
          </div>
          <div class="mb-3">
            <label for="ResultadoLocal2" class="form-label">Resultado Local:</label>
            <input type="number" min="0" class="form-control" id="ResultadoLocal2" name="ResultadoLocal" required>
          </div>
          <div class="mb-3">
            <label for="ResultadoVisitante2" class="form-label">Resultado Visitante:</label>
            <input type="number" min="0" class="form-control" id="ResultadoVisitante2" name="ResultadoVisitante" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorPartidoEditar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="guardarEdicionPartido()">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<script>
function validarDatosPartido(datos) {
  if (datos.EquipoLocalID === "") { alert("Por favor, seleccione Equipo Local."); return false; }
  if (datos.EquipoVisitanteID === "") { alert("Por favor, seleccione Equipo Visitante."); return false; }
  if (datos.EquipoLocalID === datos.EquipoVisitanteID) { alert("El Equipo Local y el Visitante deben ser distintos."); return false; }
  if (datos.Fecha === "") { alert("Por favor, ingrese Fecha."); return false; }
  if (datos.Hora === "") { alert("Por favor, seleccione Hora."); return false; }
  if (datos.Lugar === "") { alert("Por favor, ingrese Lugar."); return false; }
  if (datos.ResultadoLocal === "" || Number(datos.ResultadoLocal) < 0) { alert("Ingrese un Resultado Local válido."); return false; }
  if (datos.ResultadoVisitante === "" || Number(datos.ResultadoVisitante) < 0) { alert("Ingrese un Resultado Visitante válido."); return false; }
  return true;
}

function validarFormularioPartido() {
  var datos = {
    EquipoLocalID: $("#EquipoLocalID").val().trim(),
    EquipoVisitanteID: $("#EquipoVisitanteID").val().trim(),
    Fecha: $("#Fecha").val().trim(),
    Hora: $("#Hora").val().trim(),
    Lugar: $("#Lugar").val().trim(),
    ResultadoLocal: $("#ResultadoLocal").val().trim(),
    ResultadoVisitante: $("#ResultadoVisitante").val().trim()
  };

  if (!validarDatosPartido(datos)) {
    return false;
  }

  $("#mensajeErrorPartidoAgregar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "partidos/insertarpartido.php",
    data: datos,
    success: function () {
      cargarModulo("partidos/");
    },
    error: function (xhr) {
      $("#mensajeErrorPartidoAgregar").removeClass("d-none").text(xhr.responseText || "Error al guardar el partido.");
    }
  });
}

function eliminarPartido(ID_partido) {
  if (!confirm("¿Estás seguro de que quieres eliminar este partido?")) {
    return;
  }

  $.ajax({
    type: "POST",
    url: "partidos/eliminarpartido.php",
    data: { ID_partido: ID_partido },
    success: function () {
      cargarModulo("partidos/");
    },
    error: function (xhr) {
      alert(xhr.responseText || "No se pudo eliminar el partido.");
    }
  });
}

$("#editarPartidoModal").on("show.bs.modal", function (event) {
  var ID_partido = $(event.relatedTarget).data("id");

  $("#mensajeErrorPartidoEditar").addClass("d-none").text("");
  $("#EditarIDPartido").val(ID_partido);
  $("#EquipoLocalID2, #EquipoVisitanteID2, #Fecha2, #Hora2, #Lugar2, #ResultadoLocal2, #ResultadoVisitante2").val("");

  $.ajax({
    type: "GET",
    url: "partidos/obtenerpartido.php",
    data: { ID_partido: ID_partido },
    dataType: "json",
    success: function (partido) {
      if (partido && partido.ID_partido) {
        $("#EditarIDPartido").val(partido.ID_partido);
        $("#EquipoLocalID2").val(partido.EquipoLocalID);
        $("#EquipoVisitanteID2").val(partido.EquipoVisitanteID);
        $("#Fecha2").val(partido.Fecha);
        $("#Hora2").val((partido.Hora || "").substring(0, 5));
        $("#Lugar2").val(partido.Lugar);
        $("#ResultadoLocal2").val(partido.ResultadoLocal);
        $("#ResultadoVisitante2").val(partido.ResultadoVisitante);
      } else {
        $("#mensajeErrorPartidoEditar").removeClass("d-none").text("No se encontró el partido seleccionado.");
      }
    },
    error: function () {
      $("#mensajeErrorPartidoEditar").removeClass("d-none").text("Error al cargar los datos del partido.");
    }
  });
});

function guardarEdicionPartido() {
  var ID_partido = $("#EditarIDPartido").val();
  var datos = {
    ID_partido: ID_partido,
    EquipoLocalID: $("#EquipoLocalID2").val().trim(),
    EquipoVisitanteID: $("#EquipoVisitanteID2").val().trim(),
    Fecha: $("#Fecha2").val().trim(),
    Hora: $("#Hora2").val().trim(),
    Lugar: $("#Lugar2").val().trim(),
    ResultadoLocal: $("#ResultadoLocal2").val().trim(),
    ResultadoVisitante: $("#ResultadoVisitante2").val().trim()
  };

  if (!ID_partido) { alert("No se pudo identificar el partido."); return false; }
  if (!validarDatosPartido(datos)) { return false; }

  $("#mensajeErrorPartidoEditar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "partidos/actualizarpartido.php",
    data: datos,
    success: function () {
      cargarModulo("partidos/");
    },
    error: function (xhr) {
      $("#mensajeErrorPartidoEditar").removeClass("d-none").text(xhr.responseText || "Error al actualizar el partido.");
    }
  });
}
</script>
