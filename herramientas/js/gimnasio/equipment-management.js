$(document).ready(function () {
/*https://www.tutorialrepublic.com/faq/how-to-close-a-bootstrap-modal-window-using-jquery.php*/ 
    $("#btnGuardarMaquina").click(function () {
        if ($("#cod_inventario").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el código del inventario"
            });
            $("#cod_inventario").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#nombre_maquina").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el nombre de la máquina"
                });
                $("#nombre_maquina").focus();
            } else {
                if ($("#id_tipo_maquina_fk").val() == "") {
                    Swal.fire({
                        title: "Mensaje del sistema",
                        text: "Debe ingresar del tipo de máquina"
                    });
                    $("#id_tipo_maquina_fk").focus();
                } else {
                    if ($("#descripcion_maquina").val() == "") {
                        Swal.fire({
                            title: "Mensaje del sistema",
                            text: "Debe ingresar una descripción"
                        });
                        $("#descripcion_maquina").focus();
                    } else {
                        $.ajax({
                            /* Ajustar la ruta según la organización de carpetas del proyecto*/
                            url: "../../controlador/gimnasio/equipment-management.php",
                            type: "POST",
                            data: {
                                opcion: "cargarMaquinas",
                                cod_inventario: $("#cod_inventario").val(),
                                nombre_maquina: $("#nombre_maquina").val(),
                                id_tipo_maquina_fk: $("#id_tipo_maquina_fk").val(),
                                descripcion_maquina: $("#descripcion_maquina").val()
                            },
                            success: function (response) {
                                var estado = String(response).trim();
                                if (estado === "0") {
                                    // Close modal on button click
                                    $("#modalMaquinas").modal('hide');
                                    Swal.fire({
                                        title: "Mensaje del Sistema",
                                        text: "Registro realizado con exito.."
                                    });
                                }
                                if (estado === "1") {
                                    Swal.fire({
                                        title: "Mensaje del Sistema",
                                        text: "La máquina ya existe."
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