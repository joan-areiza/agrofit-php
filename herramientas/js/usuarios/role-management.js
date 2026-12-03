$(document).ready(function () {
    $("#btnGuardarRol").click(function () {
        if ($("#nombre_rol").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar el nombre del rol"
            });
            $("#nombre_rol").focus();
        } else {
            $.ajax({
                /* Ajustar la ruta según la organización de carpetas del proyecto*/
                url: "../../controlador/usuarios/role-management.php",
                type: "POST",
                data: {
                    opcion: "cargarRoles",
                    nombre_rol: $("#nombre_rol").val()
                },
                success: function (response) {
                    var estado = String(response).trim();
                    if (estado === "0") {
                        // Close modal on button click
                        $("#modalRoles").modal('hide');
                        Swal.fire({
                            title: "Mensaje del Sistema",
                            text: "Registro realizado con exito.."
                        });
                    }
                    if (estado === "1") {
                        Swal.fire({
                            title: "Mensaje del Sistema",
                            text: "El rol ya existe."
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