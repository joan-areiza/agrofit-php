$(document).ready(function () {
    /*https://www.tutorialrepublic.com/faq/how-to-close-a-bootstrap-modal-window-using-jquery.php*/
    $("#btnGuardarRutina").click(function () {
        if ($("#nombre_rutina").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el nombre de la rutina"
            });
            $("#nombre_rutina").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#id_objetivo_rutina_fk").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el objetivo de la rutina"
                });
                $("#id_objetivo_rutina_fk").focus();
            } else {
                if ($("#id_nivel_rutina_fk").val() == "") {
                    Swal.fire({
                        title: "Mensaje del sistema",
                        text: "Debe ingresar el nivel de la rutina"
                    });
                    $("#id_nivel_rutina_fk").focus();
                } else {
                    $.ajax({
                        /* Ajustar la ruta según la organización de carpetas del proyecto*/
                        url: "../../controlador/rutinas/routine-management.php",
                        type: "POST",
                        data: {
                            opcion: "cargarRutinas",
                            nombre_rutina: $("#nombre_rutina").val(),
                            id_objetivo_rutina_fk: $("#id_objetivo_rutina_fk").val(),
                            id_nivel_rutina_fk: $("#id_nivel_rutina_fk").val()
                        },
                        success: function (response) {
                            var estado = String(response).trim();
                            if (estado === "0") {
                                // Close modal on button click
                                $("#modalRutinas").modal('hide');
                                Swal.fire({
                                    title: "Mensaje del Sistema",
                                    text: "Registro realizado con exito.."
                                });
                            }
                            if (estado === "1") {
                                Swal.fire({
                                    title: "Mensaje del Sistema",
                                    text: "La rutina ya existe."
                                });
                            }
                        },
                        error: function (xhr) {
                            alert("Error " + xhr.status + ": " + xhr.responseText);
                        }
                    });
                }
            }
        }
    });
});