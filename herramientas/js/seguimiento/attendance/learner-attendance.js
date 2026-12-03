$(document).ready(function () {

    $("#btnGuardarAsistencia").click(function () {
        if ($("#id_rutina_asistencia_fk").val() == "") {
            Swal.fire({
                title: "Mensaje del sistema",
                text: "Debe ingresar la rutina"
            });
            $("#id_rutina_asistencia_fk").focus();
        } else {
            /*alert("Todo listo para enviar el formulario.")*/
            if ($("#id_horario_asistencia_fk").val() == "") {
                Swal.fire({
                    title: "Mensaje del sistema",
                    text: "Debe ingresar el horario"
                });
                $("#id_horario_asistencia_fk").focus();
            } else {
                $.ajax({
                    /* Ajustar la ruta según la organización de carpetas del proyecto*/
                    url: "../../../controlador/seguimiento/attendance/learner-attendance.php",
                    type: "POST",
                    data: {
                        opcion: "cargarAsistencia",
                        id_rutina_asistencia_fk: $("#id_rutina_asistencia_fk").val(),
                        id_horario_asistencia_fk: $("#id_horario_asistencia_fk").val()
                    },
                    success: function (response) {
                        var estado = String(response).trim();
                        if (estado === "0") {
                            // Close modal on button click
                            $("#modalAsistencias .btn-close").trigger("click");
                            Swal.fire({
                                title: "Mensaje del Sistema",
                                text: "Registro realizado con exito.."
                            });
                        }
                        if (estado === "1") {
                            Swal.fire({
                                title: "Mensaje del Sistema",
                                text: "La asistencia ya existe."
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