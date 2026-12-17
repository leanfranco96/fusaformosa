<?php
require_once __DIR__ . '/../config.php';
verificarSesion(true);

$estadisticas = [];
$jugadores = [];
$partidos = [];
$errorDb = null;

try {
    $scon = conectarFusaforDb();

    $sqlEstadisticas = 'SELECT es.ID_estadistica, es.JugadorID, es.PartidoID,
                               CONCAT(j.Apellido, " ", j.Nombre) AS JugadorNombre,
                               CONCAT(COALESCE(el.Nombre, p.EquipoLocalID), " vs ", COALESCE(ev.Nombre, p.EquipoVisitanteID)) AS PartidoLabel,
                               es.Goles, es.TarjetasAmarillas, es.TarjetasRojas
                        FROM estadisticas es
                        LEFT JOIN jugadores j ON es.JugadorID = j.ID_jugador
                        LEFT JOIN partidos p ON es.PartidoID = p.ID_partido
                        LEFT JOIN equipos el ON p.EquipoLocalID = el.ID_equipo
                        LEFT JOIN equipos ev ON p.EquipoVisitanteID = ev.ID_equipo
                        ORDER BY es.ID_estadistica ASC';
    $result = $scon->query($sqlEstadisticas);
    while ($row = $result->fetch_assoc()) {
        $estadisticas[] = $row;
    }

    $resJugadores = $scon->query('SELECT ID_jugador, Apellido, Nombre FROM jugadores ORDER BY Apellido ASC, Nombre ASC');
    while ($jug = $resJugadores->fetch_assoc()) {
        $jugadores[] = $jug;
    }

    $resPartidos = $scon->query('SELECT p.ID_partido, p.Fecha,
                                        COALESCE(el.Nombre, p.EquipoLocalID) AS LocalNombre,
                                        COALESCE(ev.Nombre, p.EquipoVisitanteID) AS VisitanteNombre
                                 FROM partidos p
                                 LEFT JOIN equipos el ON p.EquipoLocalID = el.ID_equipo
                                 LEFT JOIN equipos ev ON p.EquipoVisitanteID = ev.ID_equipo
                                 ORDER BY p.ID_partido ASC');
    while ($par = $resPartidos->fetch_assoc()) {
        $partidos[] = $par;
    }

    $scon->close();
} catch (mysqli_sql_exception $ex) {
    $errorDb = 'No se pudo cargar la lista de estadísticas.';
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
  <h1>Estadísticas</h1>

  <?php if ($errorDb !== null): ?>
    <div class="alert alert-danger"><?php echo e($errorDb); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Jugador</th>
          <th>Partido</th>
          <th>Goles</th>
          <th>Tarjetas Amarillas</th>
          <th>Tarjetas Rojas</th>
          <th>Editar / Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($estadisticas) > 0): ?>
          <?php foreach ($estadisticas as $row): ?>
            <tr>
              <td><?php echo e($row['JugadorNombre'] ?? $row['JugadorID']); ?></td>
              <td><?php echo e($row['PartidoLabel'] ?? $row['PartidoID']); ?></td>
              <td><?php echo e($row['Goles']); ?></td>
              <td><?php echo e($row['TarjetasAmarillas']); ?></td>
              <td><?php echo e($row['TarjetasRojas']); ?></td>
              <td class="actions">
                <a href="#" data-bs-toggle="modal" data-bs-target="#editarEstadisticaModal" data-id="<?php echo (int) $row['ID_estadistica']; ?>" title="Editar">
                  <img src="img/editar.png" alt="Editar" height="40">
                </a> |
                <a href="#" onclick="eliminarEstadistica(<?php echo (int) $row['ID_estadistica']; ?>); return false;" title="Eliminar">
                  <img src="img/eliminar.png" alt="Eliminar" height="30">
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6">No hay estadísticas disponibles.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarEstadisticaModal">
    Agregar Nueva Estadística
  </button>
</div>

<!-- Modal Agregar Estadística -->
<div class="modal fade" id="agregarEstadisticaModal" tabindex="-1" aria-labelledby="agregarEstadisticaLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="agregarEstadisticaLabel">Agregar Estadística</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="estadisticaForm">
          <div class="mb-3">
            <label for="JugadorID" class="form-label">Jugador:</label>
            <select class="form-select form-select-sm" id="JugadorID" name="JugadorID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($jugadores as $jug): ?>
                <option value="<?php echo (int) $jug['ID_jugador']; ?>"><?php echo e($jug['Apellido'] . ' ' . $jug['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="PartidoID" class="form-label">Partido:</label>
            <select class="form-select form-select-sm" id="PartidoID" name="PartidoID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($partidos as $par): ?>
                <option value="<?php echo (int) $par['ID_partido']; ?>">
                  <?php echo e($par['LocalNombre'] . ' vs ' . $par['VisitanteNombre'] . ($par['Fecha'] ? ' (' . $par['Fecha'] . ')' : '')); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="Goles" class="form-label">Goles:</label>
            <input type="number" min="0" class="form-control" id="Goles" name="Goles" required>
          </div>
          <div class="mb-3">
            <label for="TarjetasAmarillas" class="form-label">Tarjetas Amarillas:</label>
            <input type="number" min="0" class="form-control" id="TarjetasAmarillas" name="TarjetasAmarillas" required>
          </div>
          <div class="mb-3">
            <label for="TarjetasRojas" class="form-label">Tarjetas Rojas:</label>
            <input type="number" min="0" class="form-control" id="TarjetasRojas" name="TarjetasRojas" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorEstAgregar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="validarFormularioEstadistica()">Grabar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Editar Estadística -->
<div class="modal fade" id="editarEstadisticaModal" tabindex="-1" aria-labelledby="editarEstadisticaLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="editarEstadisticaLabel">Editar Estadística</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="editarEstadisticaForm">
          <input type="hidden" id="EditarIDEstadistica" name="ID_estadistica">
          <div class="mb-3">
            <label for="JugadorID2" class="form-label">Jugador:</label>
            <select class="form-select form-select-sm" id="JugadorID2" name="JugadorID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($jugadores as $jug): ?>
                <option value="<?php echo (int) $jug['ID_jugador']; ?>"><?php echo e($jug['Apellido'] . ' ' . $jug['Nombre']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="PartidoID2" class="form-label">Partido:</label>
            <select class="form-select form-select-sm" id="PartidoID2" name="PartidoID" required>
              <option value="">Seleccionar</option>
              <?php foreach ($partidos as $par): ?>
                <option value="<?php echo (int) $par['ID_partido']; ?>">
                  <?php echo e($par['LocalNombre'] . ' vs ' . $par['VisitanteNombre'] . ($par['Fecha'] ? ' (' . $par['Fecha'] . ')' : '')); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="Goles2" class="form-label">Goles:</label>
            <input type="number" min="0" class="form-control" id="Goles2" name="Goles" required>
          </div>
          <div class="mb-3">
            <label for="TarjetasAmarillas2" class="form-label">Tarjetas Amarillas:</label>
            <input type="number" min="0" class="form-control" id="TarjetasAmarillas2" name="TarjetasAmarillas" required>
          </div>
          <div class="mb-3">
            <label for="TarjetasRojas2" class="form-label">Tarjetas Rojas:</label>
            <input type="number" min="0" class="form-control" id="TarjetasRojas2" name="TarjetasRojas" required>
          </div>
        </form>
        <div class="alert alert-danger mt-2 d-none" id="mensajeErrorEstEditar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="guardarEdicionEstadistica()">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<script>
function validarDatosEstadistica(datos) {
  if (datos.JugadorID === "") { alert("Por favor, seleccione un Jugador."); return false; }
  if (datos.PartidoID === "") { alert("Por favor, seleccione un Partido."); return false; }
  if (datos.Goles === "" || Number(datos.Goles) < 0) { alert("Por favor, ingrese una cantidad válida de Goles."); return false; }
  if (datos.TarjetasAmarillas === "" || Number(datos.TarjetasAmarillas) < 0) { alert("Por favor, ingrese una cantidad válida de Tarjetas Amarillas."); return false; }
  if (datos.TarjetasRojas === "" || Number(datos.TarjetasRojas) < 0) { alert("Por favor, ingrese una cantidad válida de Tarjetas Rojas."); return false; }
  return true;
}

function validarFormularioEstadistica() {
  var datos = {
    JugadorID: $("#JugadorID").val().trim(),
    PartidoID: $("#PartidoID").val().trim(),
    Goles: $("#Goles").val().trim(),
    TarjetasAmarillas: $("#TarjetasAmarillas").val().trim(),
    TarjetasRojas: $("#TarjetasRojas").val().trim()
  };

  if (!validarDatosEstadistica(datos)) {
    return false;
  }

  $("#mensajeErrorEstAgregar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "estadisticas/insertarestadistica.php",
    data: datos,
    success: function () {
      cargarModulo("estadisticas/");
    },
    error: function (xhr) {
      $("#mensajeErrorEstAgregar").removeClass("d-none").text(xhr.responseText || "Error al guardar la estadística.");
    }
  });
}

function eliminarEstadistica(ID_estadistica) {
  if (!confirm("¿Estás seguro de que quieres eliminar esta estadística?")) {
    return;
  }

  $.ajax({
    type: "POST",
    url: "estadisticas/eliminarestadistica.php",
    data: { ID_estadistica: ID_estadistica },
    success: function () {
      cargarModulo("estadisticas/");
    },
    error: function (xhr) {
      alert(xhr.responseText || "No se pudo eliminar la estadística.");
    }
  });
}

$("#editarEstadisticaModal").on("show.bs.modal", function (event) {
  var ID_estadistica = $(event.relatedTarget).data("id");

  $("#mensajeErrorEstEditar").addClass("d-none").text("");
  $("#EditarIDEstadistica").val(ID_estadistica);
  $("#JugadorID2, #PartidoID2, #Goles2, #TarjetasAmarillas2, #TarjetasRojas2").val("");

  $.ajax({
    type: "GET",
    url: "estadisticas/obtenerestadistica.php",
    data: { ID_estadistica: ID_estadistica },
    dataType: "json",
    success: function (est) {
      if (est && est.ID_estadistica) {
        $("#EditarIDEstadistica").val(est.ID_estadistica);
        $("#JugadorID2").val(est.JugadorID);
        $("#PartidoID2").val(est.PartidoID);
        $("#Goles2").val(est.Goles);
        $("#TarjetasAmarillas2").val(est.TarjetasAmarillas);
        $("#TarjetasRojas2").val(est.TarjetasRojas);
      } else {
        $("#mensajeErrorEstEditar").removeClass("d-none").text("No se encontró la estadística seleccionada.");
      }
    },
    error: function () {
      $("#mensajeErrorEstEditar").removeClass("d-none").text("Error al cargar los datos de la estadística.");
    }
  });
});

function guardarEdicionEstadistica() {
  var ID_estadistica = $("#EditarIDEstadistica").val();
  var datos = {
    ID_estadistica: ID_estadistica,
    JugadorID: $("#JugadorID2").val().trim(),
    PartidoID: $("#PartidoID2").val().trim(),
    Goles: $("#Goles2").val().trim(),
    TarjetasAmarillas: $("#TarjetasAmarillas2").val().trim(),
    TarjetasRojas: $("#TarjetasRojas2").val().trim()
  };

  if (!ID_estadistica) { alert("No se pudo identificar la estadística."); return false; }
  if (!validarDatosEstadistica(datos)) { return false; }

  $("#mensajeErrorEstEditar").addClass("d-none").text("");

  $.ajax({
    type: "POST",
    url: "estadisticas/actualizarestadistica.php",
    data: datos,
    success: function () {
      cargarModulo("estadisticas/");
    },
    error: function (xhr) {
      $("#mensajeErrorEstEditar").removeClass("d-none").text(xhr.responseText || "Error al actualizar la estadística.");
    }
  });
}
</script>
