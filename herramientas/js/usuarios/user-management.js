$(document).ready(function () {
    /*https://www.tutorialrepublic.com/faq/how-to-close-a-bootstrap-modal-window-using-jquery.php*/
    $("#btnGuardarUsuario").click(function () {
        if ($("#id_rol_usuario_fk").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el rol"
            });
            $("#id_rol_usuario_fk").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#cod_tipo_documento_usuario_fk").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el tipo de documento"
                });
                $("#cod_tipo_documento_usuario_fk").focus();
            } else {
                if ($("#numero_documento_usuario").val() == "") {
                    Swal.fire({
                        title: "Mensaje del sistema",
                        text: "Debe ingresar el número de documento"
                    });
                    $("#numero_documento_usuario").focus();
                } else {
                    if ($("#fecha_nacimiento_usuario").val() == "") {
                        Swal.fire({
                            title: "Mensaje del sistema",
                            text: "Debe ingresar la fecha de nacimiento"
                        });
                        $("#fecha_nacimiento_usuario").focus();
                    } else {
                        if ($("#nombres_usuario").val() == "") {
                            Swal.fire({
                                title: "Mensaje del sistema",
                                text: "Debe ingresar los nombres"
                            });
                            $("#nombres_usuario").focus();
                        } else {
                            if ($("#apellidos_usuario").val() == "") {
                                Swal.fire({
                                    title: "Mensaje del sistema",
                                    text: "Debe ingresar los apellidos"
                                });
                                $("#apellidos_usuario").focus();
                            } else {
                                if ($("#cod_sexo_usuario_fk").val() == "") {
                                    Swal.fire({
                                        title: "Mensaje del sistema",
                                        text: "Debe ingresar el sexo"
                                    });
                                    $("#cod_sexo_usuario_fk").focus();
                                } else {
                                    if ($("#id_estado_civil_usuario_fk").val() == "") {
                                        Swal.fire({
                                            title: "Mensaje del sistema",
                                            text: "Debe ingresar el estado civil"
                                        });
                                        $("#id_estado_civil_usuario_fk").focus();
                                    } else {
                                        if ($("#cod_tipo_sangre_usuario_fk").val() == "") {
                                            Swal.fire({
                                                title: "Mensaje del sistema",
                                                text: "Debe ingresar el tipo de sangre"
                                            });
                                            $("#cod_tipo_sangre_usuario_fk").focus();
                                        } else {
                                            if ($("#antecedente_usuario").val() == "") {
                                                Swal.fire({
                                                    title: "Mensaje del sistema",
                                                    text: "Debe ingresar el antecedente médico"
                                                });
                                                $("#antecedente_usuario").focus();
                                            } else {
                                                if ($("#correo_usuario").val() == "") {
                                                    Swal.fire({
                                                        title: "Mensaje del sistema",
                                                        text: "Debe ingresar el correo electrónico"
                                                    });
                                                    $("#correo_usuario").focus();
                                                } else {
                                                    if ($("#clave_usuario").val() == "") {
                                                        Swal.fire({
                                                            title: "Mensaje del sistema",
                                                            text: "Debe ingresar la clave"
                                                        });
                                                        $("#clave_usuario").focus();
                                                    } else {
                                                        if ($("#confirmar_clave_usuario").val() == "") {
                                                            Swal.fire({
                                                                title: "Mensaje del sistema",
                                                                text: "Debe ingresar la confirmación de la clave"
                                                            });
                                                            $("#confirmar_clave_usuario").focus();
                                                        } else {
                                                            if ($("#telefono_usuario").val() == "") {
                                                                Swal.fire({
                                                                    title: "Mensaje del sistema",
                                                                    text: "Debe ingresar el número de teléfono"
                                                                });
                                                                $("#telefono_usuario").focus();
                                                            } else {
                                                                if ($("#telefono_emergencia_usuario").val() == "") {
                                                                    Swal.fire({
                                                                        title: "Mensaje del sistema",
                                                                        text: "Debe ingresar el número de teléfono de emergencia"
                                                                    });
                                                                    $("#telefono_emergencia_usuario").focus();
                                                                } else {
                                                                    if ($("#cod_departamento_usuario_fk").val() == "") {
                                                                        Swal.fire({
                                                                            title: "Mensaje del sistema",
                                                                            text: "Debe ingresar el departamento de nacimiento"
                                                                        });
                                                                        $("#cod_departamento_usuario_fk").focus();
                                                                    } else {
                                                                        if ($("#cod_municipio_usuario_fk").val() == "") {
                                                                            Swal.fire({
                                                                                title: "Mensaje del sistema",
                                                                                text: "Debe ingresar el municipio de nacimiento"
                                                                            });
                                                                            $("#cod_municipio_usuario_fk").focus();
                                                                        } else {
                                                                            if ($("#direccion_usuario").val() == "") {
                                                                                Swal.fire({
                                                                                    title: "Mensaje del sistema",
                                                                                    text: "Debe ingresar la dirección de residencia"
                                                                                });
                                                                                $("#direccion_usuario").focus();
                                                                            } else {
                                                                                if ($("#id_cargo_usuario_fk").val() == "") {
                                                                                    Swal.fire({
                                                                                        title: "Mensaje del sistema",
                                                                                        text: "Debe ingresar el cargo"
                                                                                    });
                                                                                    $("#id_cargo_usuario_fk").focus();
                                                                                } else {
                                                                                    if ($("#id_area_usuario_fk").val() == "") {
                                                                                        Swal.fire({
                                                                                            title: "Mensaje del sistema",
                                                                                            text: "Debe ingresar el area"
                                                                                        });
                                                                                        $("#id_area_usuario_fk").focus();
                                                                                    } else {
                                                                                        if ($("#cod_hospital_usuario_fk").val() == "") {
                                                                                            Swal.fire({
                                                                                                title: "Mensaje del sistema",
                                                                                                text: "Debe ingresar el hospital"
                                                                                            });
                                                                                            $("#cod_hospital_usuario_fk").focus();
                                                                                        } else {
                                                                                            if ($("#cod_eps_usuario_fk").val() == "") {
                                                                                                Swal.fire({
                                                                                                    title: "Mensaje del sistema",
                                                                                                    text: "Debe ingresar el eps"
                                                                                                });
                                                                                                $("#cod_eps_usuario_fk").focus();
                                                                                            } else {
                                                                                                $.ajax({
                                                                                                    /* Ajustar la ruta según la organización de carpetas del proyecto*/
                                                                                                    url: "../../controlador/usuarios/user-management.php",
                                                                                                    type: "POST",
                                                                                                    data: {
                                                                                                        opcion: "cargarUsuarios",
                                                                                                        id_rol_usuario_fk: $("#id_rol_usuario_fk").val(),
                                                                                                        cod_tipo_documento_usuario_fk: $("#cod_tipo_documento_usuario_fk").val(),
                                                                                                        numero_documento_usuario: $("#numero_documento_usuario").val(),
                                                                                                        fecha_nacimiento_usuario: $("#fecha_nacimiento_usuario").val(),
                                                                                                        nombres_usuario: $("#nombres_usuario").val(),
                                                                                                        apellidos_usuario: $("#apellidos_usuario").val(),
                                                                                                        cod_sexo_usuario_fk: $("#cod_sexo_usuario_fk").val(),
                                                                                                        id_estado_civil_usuario_fk: $("#id_estado_civil_usuario_fk").val(),
                                                                                                        cod_tipo_sangre_usuario_fk: $("#cod_tipo_sangre_usuario_fk").val(),
                                                                                                        antecedente_usuario: $("#antecedente_usuario").val(),
                                                                                                        correo_usuario: $("#correo_usuario").val(),
                                                                                                        clave_usuario: $("#clave_usuario").val(),
                                                                                                        confirmar_clave_usuario: $("#confirmar_clave_usuario").val(),
                                                                                                        telefono_usuario: $("#telefono_usuario").val(),
                                                                                                        telefono_emergencia_usuario: $("#telefono_emergencia_usuario").val(),
                                                                                                        cod_departamento_usuario_fk: $("#cod_departamento_usuario_fk").val(),
                                                                                                        cod_municipio_usuario_fk: $("#cod_municipio_usuario_fk").val(),
                                                                                                        direccion_usuario: $("#direccion_usuario").val(),
                                                                                                        id_cargo_usuario_fk: $("#id_cargo_usuario_fk").val(),
                                                                                                        id_area_usuario_fk: $("#id_area_usuario_fk").val(),
                                                                                                        cod_hospital_usuario_fk: $("#cod_hospital_usuario_fk").val(),
                                                                                                        cod_eps_usuario_fk: $("#cod_eps_usuario_fk").val()
                                                                                                    },
                                                                                                    success: function (response) {
                                                                                                        var estado = String(response).trim();
                                                                                                        if (estado === "0") {
                                                                                                            // Close modal on button click
                                                                                                            $("#modalUsuarios").modal('hide');
                                                                                                            Swal.fire({
                                                                                                                title: "Mensaje del Sistema",
                                                                                                                text: "Registro realizado con exito.."
                                                                                                            });
                                                                                                        }
                                                                                                        if (estado === "1") {
                                                                                                            Swal.fire({
                                                                                                                title: "Mensaje del Sistema",
                                                                                                                text: "El usuario ya existe."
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