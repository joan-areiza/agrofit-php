$(document).ready(function () {
    /*https://www.tutorialrepublic.com/faq/how-to-close-a-bootstrap-modal-window-using-jquery.php*/
    $("#btnGuardarAsignacionRutina").click(function () {
        if ($("#id_rutina_fk").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar la rutina"
            });
            $("#id_rutina_fk").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#id_usuario_fk").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el usuario"
                });
                $("#id_usuario_fk").focus();
            } else {
                if ($("#fecha_hora_inicio_asignacion_rutina").val() == "") {
                    Swal.fire({
                        title: "Mensaje del sistema",
                        text: "Debe ingresar la fecha y hora de inicio"
                    });
                    $("#fecha_hora_inicio_asignacion_rutina").focus();
                } else {
                    if ($("#fecha_hora_fin_asignacion_rutina").val() == "") {
                        Swal.fire({
                            title: "Mensaje del sistema",
                            text: "Debe ingresar la fecha y hora de fin"
                        });
                        $("#fecha_hora_fin_asignacion_rutina").focus();
                    } else {
                        $.ajax({
                            /* Ajustar la ruta según la organización de carpetas del proyecto*/
                            url: "../../controlador/rutinas/coach-assign-routines.php",
                            type: "POST",
                            data: {
                                opcion: "cargarAsignacionRutina",
                                id_rutina_fk: $("#id_rutina_fk").val(),
                                id_usuario_fk: $("#id_usuario_fk").val(),
                                fecha_hora_inicio_asignacion_rutina: $("#fecha_hora_inicio_asignacion_rutina").val(),
                                fecha_hora_fin_asignacion_rutina: $("#fecha_hora_fin_asignacion_rutina").val()
                            },
                            success: function (response) {
                                var estado = String(response).trim();
                                if (estado === "0") {
                                    // Close modal on button click
                                    $("#modalAsignarRutina").modal('hide');
                                    Swal.fire({
                                        title: "Mensaje del Sistema",
                                        text: "Registro realizado con exito.."
                                    });
                                }
                                if (estado === "1") {
                                    Swal.fire({
                                        title: "Mensaje del Sistema",
                                        text: "La asignación ya existe."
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
        }
    });
});