function limpiarModalesAbiertos() {
    $(".modal.show").each(function () {
        var modal = bootstrap.Modal.getInstance(this);
        if (modal) {
            modal.hide();
        }
    });
    $(".modal-backdrop").remove();
    $("body").removeClass("modal-open").css({ overflow: "", paddingRight: "" });
}

function cargarModulo(ruta) {
    limpiarModalesAbiertos();
    $.ajax({
        type: "GET",
        url: ruta,
        cache: false,
        success: function (data) {
            $("#workspace").html(data);
        },
        error: function (xhr) {
            if (xhr.status === 401) {
                window.location.href = "index1.php";
            } else {
                $("#workspace").html('<div class="alert alert-danger mt-3">No se pudo cargar el módulo solicitado.</div>');
            }
        }
    });
}

window.cargarModulo = cargarModulo;

$(document).ready(function () {
    $("#equipos-link").click(function (e) {
        e.preventDefault();
        cargarModulo("equipos/");
    });
    $("#jugadores-link").click(function (e) {
        e.preventDefault();
        cargarModulo("jugadores/");
    });
    $("#partidos-link").click(function (e) {
        e.preventDefault();
        cargarModulo("partidos/");
    });
    $("#estadisticas-link").click(function (e) {
        e.preventDefault();
        cargarModulo("estadisticas/");
    });
});
