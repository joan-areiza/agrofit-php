$(document).ready(function () {

    $("#btnGuardarArea").click(function () {
        if ($("#txtArea").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el nombre del area"
            });
            $("#txtArea").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            $.ajax({
                /* Ajustar la ruta según la organización de carpetas del proyecto*/
                url: "../../controlador/configuracion/areasControl.php",
                type: "POST",
                data: {
                    opcion: "cargarAreas",
                    txtArea: $("#txtArea").val()
                },
                success: function (response) {
                    var estado = String(response).trim();
                    if (estado === "0") {
                        Swal.fire({
                            title: "Informe..",
                            text: "El area no existe."
                        });
                    }
                    if (estado === "1") {
                        Swal.fire({
                            title: "Informe de Credenciales",
                            text: "El area ya existe."
                        });
                    }
                },
                error: function (xhr) {
                    alert("Error " + xhr.status + ": " + xhr.responseText);
                }
            });
        }
    });
});