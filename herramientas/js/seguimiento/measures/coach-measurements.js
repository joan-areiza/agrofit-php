$(document).ready(function () {
/*https://www.tutorialrepublic.com/faq/how-to-close-a-bootstrap-modal-window-using-jquery.php*/ 
    $("#btnGuardarArea").click(function () {
        if ($("#txtArea").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el nombre del area"
            });
            $("#txtArea").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#codCentro_FK").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el código del centro de formación"
                });
                $("#codCentro_FK").focus();
            } else {
                $.ajax({
                    /* Ajustar la ruta según la organización de carpetas del proyecto*/
                    url: "../../../controlador/seguimiento/measures/coach-measurements.php",
                    type: "POST",
                    data: {
                        opcion: "cargarAreas",
                        txtArea: $("#txtArea").val(),
                        codCentro_FK: $("#codCentro_FK").val()
                    },
                    success: function (response) {
                        var estado = String(response).trim();
                        if (estado === "0") {
                            // Close modal on button click
                            $("#modalEvaluacionesFisicas").modal('hide');
                            Swal.fire({
                                title: "Mensaje del Sistema",
                                text: "Registro realizado con exito.."
                            });
                        }
                        if (estado === "1") {
                            Swal.fire({
                                title: "Mensaje del Sistema",
                                text: "El area ya existe."
                            });
                        }
                    },
                    error: function (xhr) {
                        alert("Error " + xhr.status + ": " + xhr.responseText);
                    }
                });
            }
        }
    });
});