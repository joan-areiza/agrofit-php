$(document).ready(function () {
    /*https://www.tutorialrepublic.com/faq/how-to-close-a-bootstrap-modal-window-using-jquery.php*/
    $("#btnGuardarPrograma").click(function () {
        if ($("#cod_programa").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el código del programa"
            });
            $("#cod_programa").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#duracion_programa").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar la duración del programa"
                });
                $("#duracion_programa").focus();
            } else {
                if ($("#nombre_programa").val() == "") {
                    Swal.fire({
                        title: "Mensaje del sistema",
                        text: "Debe ingresar el nombre del programa"
                    });
                    $("#nombre_programa").focus();
                } else {
                    if ($("#id_nivel_formacion_programa_fk").val() == "") {
                        Swal.fire({
                            title: "Mensaje del sistema",
                            text: "Debe ingresar el nivel de formación"
                        });
                        $("#id_nivel_formacion_programa_fk").focus();
                    } else {
                        if ($("#id_requisito_programa_fk").val() == "") {
                            Swal.fire({
                                title: "Mensaje del sistema",
                                text: "Debe ingresar el requisito"
                            });
                            $("#id_requisito_programa_fk").focus();
                        } else {
                            if ($("#id_centro_formacion_programa_fk").val() == "") {
                                Swal.fire({
                                    title: "Mensaje del sistema",
                                    text: "Debe ingresar el centro de formación"
                                });
                                $("#id_centro_formacion_programa_fk").focus();
                            } else {
                                $.ajax({
                                    /* Ajustar la ruta según la organización de carpetas del proyecto*/
                                    url: "../../controlador/programas/program-management.php",
                                    type: "POST",
                                    data: {
                                        opcion: "cargarProgramas",
                                        cod_programa: $("#cod_programa").val(),
                                        duracion_programa: $("#duracion_programa").val(),
                                        nombre_programa: $("#nombre_programa").val(),
                                        id_nivel_formacion_programa_fk: $("#id_nivel_formacion_programa_fk").val(),
                                        id_requisito_programa_fk: $("#id_requisito_programa_fk").val(),
                                        id_centro_formacion_programa_fk: $("#id_centro_formacion_programa_fk").val()
                                    },
                                    success: function (response) {
                                        var estado = String(response).trim();
                                        if (estado === "0") {
                                            // Close modal on button click
                                            $("#modalProgramas").modal('hide');
                                            Swal.fire({
                                                title: "Mensaje del Sistema",
                                                text: "Registro realizado con exito.."
                                            });
                                        }
                                        if (estado === "1") {
                                            Swal.fire({
                                                title: "Mensaje del Sistema",
                                                text: "El programa ya existe."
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
    });
});