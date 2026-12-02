$(document).ready(function () {
    /*https://www.tutorialrepublic.com/faq/how-to-close-a-bootstrap-modal-window-using-jquery.php*/
    $("#btnGuardarHorario").click(function () {
        if ($("#id_jornada_horario_fk").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el nombre del horario"
            });
            $("#id_jornada_horario_fk").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#cupo_maximo_horario").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el cupo máximo del horario"
                });
                $("#cupo_maximo_horario").focus();
            } else {
                if ($("#hora_inicio_horario").val() == "") {
                    Swal.fire({
                        title: "Mensaje del sistema",
                        text: "Debe ingresar la hora de inicio del horario"
                    });
                    $("#hora_inicio_horario").focus();
                } else {
                    if ($("#hora_fin_horario").val() == "") {
                        Swal.fire({
                            title: "Mensaje del sistema",
                            text: "Debe ingresar la hora de fin del horario"
                        });
                        $("#hora_fin_horario").focus();
                    } else {
                        if ($("#id_entrenador_horario_fk").val() == "") {
                            Swal.fire({
                                title: "Mensaje del sistema",
                                text: "Debe ingresar el entrenador del horario"
                            });
                            $("#id_entrenador_horario_fk").focus();
                        } else {

                            $.ajax({
                                /* Ajustar la ruta según la organización de carpetas del proyecto*/
                                url: "../../controlador/gimnasio/schedule-management.php",
                                type: "POST",
                                data: {
                                    opcion: "cargarHorarios",
                                    id_jornada_horario_fk: $("#id_jornada_horario_fk").val(),
                                    cupo_maximo_horario: $("#cupo_maximo_horario").val(),
                                    hora_inicio_horario: $("#hora_inicio_horario").val(),
                                    hora_fin_horario: $("#hora_fin_horario").val(),
                                    id_entrenador_horario_fk: $("#id_entrenador_horario_fk").val()
                                },
                                success: function (response) {
                                    var estado = String(response).trim();
                                    if (estado === "0") {
                                        // Close modal on button click
                                        $("#modalHorarios").modal('hide');
                                        Swal.fire({
                                            title: "Mensaje del Sistema",
                                            text: "Registro realizado con exito.."
                                        });
                                    }
                                    if (estado === "1") {
                                        Swal.fire({
                                            title: "Mensaje del Sistema",
                                            text: "El horario ya existe."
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
        }
    });
});