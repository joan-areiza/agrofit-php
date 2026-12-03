$(document).ready(function () {

    $("#btnGuardarEvaluacion").click(function () {
        if ($("#id_usuario_evaluacion_fk").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el usuario de la evaluación"
            });
            $("#id_usuario_evaluacion_fk").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#peso_evaluacion").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el peso"
                });
                $("#peso_evaluacion").focus();
            } else {
                if ($("#altura_evaluacion").val() == "") {
                    Swal.fire({
                        title: "Mensaje del sistema",
                        text: "Debe ingresar la altura"
                    });
                    $("#altura_evaluacion").focus();
                } else {
                    if ($("#imc_evaluacion").val() == "") {
                        Swal.fire({
                            title: "Mensaje del sistema",
                            text: "Debe ingresar el IMC"
                        });
                        $("#imc_evaluacion").focus();
                    } else {
                        if ($("#id_complexion_fisica_evaluacion_fk").val() == "") {
                            Swal.fire({
                                title: "Mensaje del sistema",
                                text: "Debe ingresar la complexión física"
                            });
                            $("#id_complexion_fisica_evaluacion_fk").focus();
                        } else {
                            if ($("#grasa_corporal_evaluacion").val() == "") {
                                Swal.fire({
                                    title: "Mensaje del sistema",
                                    text: "Debe ingresar el porcentaje de grasa corporal"
                                });
                                $("#grasa_corporal_evaluacion").focus();
                            } else {
                                if ($("#grasa_muscular_evaluacion").val() == "") {
                                    Swal.fire({
                                        title: "Mensaje del sistema",
                                        text: "Debe ingresar el porcentaje de grasa muscular"
                                    });
                                    $("#grasa_muscular_evaluacion").focus();
                                } else {
                                    if ($("#presion_sistolica").val() == "") {
                                        Swal.fire({
                                            title: "Mensaje del sistema",
                                            text: "Debe ingresar la presión sistólica"
                                        });
                                        $("#presion_sistolica").focus();
                                    } else {
                                        if ($("#presion_diastolica").val() == "") {
                                            Swal.fire({
                                                title: "Mensaje del sistema",
                                                text: "Debe ingresar la presión diastólica"
                                            });
                                            $("#presion_diastolica").focus();
                                        } else {
                                            if ($("#medida_cintura").val() == "") {
                                                Swal.fire({
                                                    title: "Mensaje del sistema",
                                                    text: "Debe ingresar la medida de la cintura"
                                                });
                                                $("#medida_cintura").focus();
                                            } else {
                                                if ($("#medida_cadera").val() == "") {
                                                    Swal.fire({
                                                        title: "Mensaje del sistema",
                                                        text: "Debe ingresar la medida de la cadera"
                                                    });
                                                    $("#medida_cadera").focus();
                                                } else {
                                                    if ($("#id_nivel_actividad_fisica_evaluacion_fk").val() == "") {
                                                        Swal.fire({
                                                            title: "Mensaje del sistema",
                                                            text: "Debe ingresar el nivel de actividad física"
                                                        });
                                                        $("#id_nivel_actividad_fisica_evaluacion_fk").focus();
                                                    } else {
                                                        if ($("#id_antecedente_medico_evaluacion_fk").val() == "") {
                                                            Swal.fire({
                                                                title: "Mensaje del sistema",
                                                                text: "Debe ingresar el antecedente médico"
                                                            });
                                                            $("#id_antecedente_medico_evaluacion_fk").focus();
                                                        } else {
                                                            if ($("#observacion_evaluacion").val() == "") {
                                                                Swal.fire({
                                                                    title: "Mensaje del sistema",
                                                                    text: "Debe ingresar la observación de la evaluación"
                                                                });
                                                                $("#observacion_evaluacion").focus();
                                                            } else {
                                                                $.ajax({
                                                                    /* Ajustar la ruta según la organización de carpetas del proyecto*/
                                                                    url: "../../../controlador/seguimiento/measures/coach-measurements.php",
                                                                    type: "POST",
                                                                    data: {
                                                                        opcion: "cargarEvaluacionesFisicas",
                                                                        id_usuario_evaluacion_fk: $("#id_usuario_evaluacion_fk").val(),
                                                                        peso_evaluacion: $("#peso_evaluacion").val(),
                                                                        altura_evaluacion: $("#altura_evaluacion").val(),
                                                                        imc_evaluacion: $("#imc_evaluacion").val(),
                                                                        id_complexion_fisica_evaluacion_fk: $("#id_complexion_fisica_evaluacion_fk").val(),
                                                                        grasa_corporal_evaluacion: $("#grasa_corporal_evaluacion").val(),
                                                                        grasa_muscular_evaluacion: $("#grasa_muscular_evaluacion").val(),
                                                                        presion_sistolica: $("#presion_sistolica").val(),
                                                                        presion_diastolica: $("#presion_diastolica").val(),
                                                                        medida_cintura: $("#medida_cintura").val(),
                                                                        medida_cadera: $("#medida_cadera").val(),
                                                                        id_nivel_actividad_fisica_evaluacion_fk: $("#id_nivel_actividad_fisica_evaluacion_fk").val(),
                                                                        id_antecedente_medico_evaluacion_fk: $("#id_antecedente_medico_evaluacion_fk").val(),
                                                                        observacion_evaluacion: $("#observacion_evaluacion").val()
                                                                    },
                                                                    success: function (response) {
                                                                        var estado = String(response).trim();
                                                                        if (estado === "0") {
                                                                            // Close modal on button click
                                                                            $("#modalEvaluacionesFisicas .btn-close").trigger("click");
                                                                            Swal.fire({
                                                                                title: "Mensaje del Sistema",
                                                                                text: "Registro realizado con exito.."
                                                                            });
                                                                        }
                                                                        if (estado === "1") {
                                                                            Swal.fire({
                                                                                title: "Mensaje del Sistema",
                                                                                text: "La evaluación física ya existe."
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
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    });
});