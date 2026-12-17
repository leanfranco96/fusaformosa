$(document).ready(function () {
    // Mostrar el modal al hacer clic en el botón
    $("#openModalBtn").click(function () {
        $("#registroModal").css("display", "block");
    });

    // Ocultar el modal al hacer clic en la "X"
    $("#closeModalBtn").click(function () {
        $("#registroModal").css("display", "none");
    });

    // Ocultar el modal al hacer clic fuera de él
    $(window).click(function (event) {
        if (event.target === $("#registroModal")[0]) {
            $("#registroModal").css("display", "none");
        }
    });

    // AJAX para el formulario de inicio de sesión
    $("#login-form").submit(function (event) {
        event.preventDefault();
        let username = $("#username").val().trim();
        let password = $("#password").val();
        let email = $("#email").val().trim();

        $.ajax({
            type: "POST",
            url: "login.php",
            data: {
                username: username,
                password: password,
                email: email
            },
            success: function (response) {
                if (response.trim() === "correcto") {
                    $("#message").html("Inicio de sesión exitoso.");
                    window.location.href = "home.php";
                } else {
                    $("#message").html("Usuario, contraseña o email incorrectos.");
                }
            },
            error: function () {
                $("#message").html("Error al conectar con el servidor.");
            }
        });
    });
});
