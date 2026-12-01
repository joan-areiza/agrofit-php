<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agrofit | Modulo - Entrenador</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../../../../assets/img/sena-logo.png">
</head>

<body class="bg-white text-success">

    <!-- Barra superior: solo en celular/tablet, con el botón que abre el menú -->
    <nav class="navbar navbar-dark bg-success d-lg-none shadow-sm">
        <div class="container-fluid">
            <button class="navbar-toggler border-white" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <span class="navbar-brand mb-0 h1 text-white fw-bold">AGROFIT</span>
        </div>
    </nav>

    <div class="d-flex vh-100 overflow-hidden">

        <!-- ================= MENÚ LATERAL ================= -->
        <aside class="offcanvas-lg offcanvas-start bg-success text-white flex-shrink-0" tabindex="-1" id="menuLateral"
            aria-labelledby="tituloMenu">

            <!-- Encabezado visible solo cuando el menú se abre en celular -->
            <div class="offcanvas-header border-bottom border-white">
                <h5 class="offcanvas-title text-white fw-bold" id="tituloMenu">AGROFIT</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    data-bs-target="#menuLateral" aria-label="Cerrar"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3 h-100">

                <!-- Logo / nombre: solo en pantallas grandes -->
                <a href="../../dashboards/coach-dashboard.php"
                    class="d-none d-lg-flex align-items-center gap-2 mb-3 pb-3 text-white text-decoration-none border-bottom border-white">
                    <img src="../../../../assets/img/agrofit-logo.png" alt="Logo de la plataforma">
                </a>

                <ul class="nav nav-pills flex-column gap-1 mb-auto" id="listaMenu">

                    <!-- Opción simple (sin submenú) -->
                    <li class="nav-item">
                        <a class="nav-link bg-success text-white fw-semibold d-flex align-items-center gap-2"
                            href="../../dashboards/coach-dashboard.php">
                            <i class="bi bi-house-door"></i> Inicio
                        </a>
                    </li>

                    <!-- Opción con submenú: Rutinas -->
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="#subRutinas" role="button"
                            data-bs-toggle="collapse" aria-expanded="false" aria-controls="subRutinas">
                            <i class="bi bi-people"></i> Rutinas
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subRutinas" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small" href="../../rutinas/coach-routines.php">Mis
                                        Rutinas - Entrenador</a></li>
                                <li><a class="nav-link text-white small"
                                        href="../../rutinas/coach-assign-routines.php">Asignación de
                                        Rutinas</a></li>
                                <li><a class="nav-link text-white small"
                                        href="../../rutinas/routine-management.php">Gestión de Rutinas</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Opción con submenú: Seguimiento -->
                    <li class="nav-item">
                        <a class="nav-link active bg-white text-success d-flex align-items-center gap-2"
                            href="#subSeguimiento" role="button" data-bs-toggle="collapse" aria-expanded="false"
                            aria-controls="subSeguimiento">
                            <i class="bi bi-people"></i> Seguimiento
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subSeguimiento" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small"
                                        href="../../seguimiento/attendance/coach-attendance.php">Asistencias -
                                        Entrenador</a></li>
                                <li><a class="nav-link text-white small"
                                        href="../../seguimiento/measures/coach-measurements.php">Medidas -
                                        Entrenador</a>
                                </li>
                                <li><a class="nav-link text-white small"
                                        href="../../seguimiento/measures/coach-assessments.php">Directorio de
                                        Aprendices</a></li>

                            </ul>
                        </div>
                    </li>

                    <!-- Opción con submenú: Contacto -->
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="#subContacto" role="button"
                            data-bs-toggle="collapse" aria-expanded="false" aria-controls="subContacto">
                            <i class="bi bi-people"></i> Contacto
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subContacto" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small"
                                        href="../../contacto/messages/coach-messages.php">Mensajes - Entrenador</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Opción con submenú: Reportes -->
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="#subReportes" role="button"
                            data-bs-toggle="collapse" aria-expanded="false" aria-controls="subReportes">
                            <i class="bi bi-bar-chart"></i> Reportes
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subReportes" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small" href="#">Diario</a></li>
                                <li><a class="nav-link text-white small" href="#">Mensual</a></li>
                            </ul>
                        </div>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="#subConfig" role="button"
                            data-bs-toggle="collapse" aria-expanded="false" aria-controls="subConfig">
                            <i class="bi bi-gear"></i> Configuración
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subConfig" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small" href="../../configuracion/areas.php">Áreas</a>
                                </li>
                                <li><a class="nav-link text-white small"
                                        href="../../configuracion/cargos.php">Cargos</a></li>
                                <li><a class="nav-link text-white small"
                                        href="../../configuracion/centros.php">Centros</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>

                <!-- Pie del menú: usuario y salir -->
                <div class="border-top border-white pt-3 mt-3">
                    <div class="d-flex align-items-center gap-2 mb-2 px-2 small text-white" role="button" tabindex="0"
                        data-bs-toggle="modal" data-bs-target="#modalPerfil">
                        <i class="bi bi-person-circle fs-5 text-white"></i>
                        <?= htmlspecialchars($_SESSION['loginUsuSesion']) ?>
                    </div>
                    <!-- Ajusta la ruta a tu archivo de login -->
                    <a class="btn btn-danger text-white d-flex align-items-center gap-2"
                        href="../../../controlador/loginControl.php?opcion=salir" id="btnLogout">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </a>
                </div>
            </div>
        </aside>

        <!-- ================= CONTENIDO ================= -->
        <main class="flex-grow-1 p-2 p-md-4 bg-white text-success overflow-auto h-100">
            <div class="card bg-white text-success border-success shadow-sm mt-4">
                <div class="card-body">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label for="buscarEvaluacion" class="form-label fw-semibold text-success">Buscar evaluación
                                física</label>
                            <input type="search" class="form-control bg-white text-success border-success"
                                id="buscarEvaluacion" name="buscarEvaluacion"
                                placeholder="Buscar por usuario, entrenador o fecha..."
                                title="Digite el nombre del usuario, entrenador o fecha de evaluación para buscar">
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="button" id="btnBuscarEvaluacion" class="btn btn-success text-white">
                                Buscar
                            </button>
                        </div>
                        <div class="col-md-4 d-grid">
                            <button type="button" class="btn btn-success text-white" data-bs-toggle="modal"
                                data-bs-target="#modalEvaluacionesFisicas">
                                Nueva evaluación
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inicio de modal gestion evaluacion fisica -->
            <div class="modal fade" id="modalEvaluacionesFisicas" tabindex="-1"
                aria-labelledby="modalEvaluacionesFisicasLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content bg-white text-success border-success">
                        <div class="modal-header bg-white text-success border-success">
                            <h5 class="modal-title text-success" id="modalEvaluacionesFisicasLabel">Registrar evaluación
                                física</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body bg-white text-success">
                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="id_usuario_evaluacion_fk"
                                        class="form-label fw-semibold text-success">Usuario</label>
                                    <select id="id_usuario_evaluacion_fk" name="id_usuario_evaluacion_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="">Seleccione...</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="fecha_evaluacion" class="form-label fw-semibold text-success">Fecha de
                                        evaluación</label>
                                    <input type="datetime-local" id="fecha_evaluacion" name="fecha_evaluacion"
                                        class="form-control bg-white text-success border-success" style="cursor:text;"
                                        title="Seleccione la fecha y hora de la evaluación">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-3 mb-3">
                                    <label for="peso_evaluacion" class="form-label fw-semibold text-success">Peso
                                        (kg)</label>
                                    <input type="number" id="peso_evaluacion" name="peso_evaluacion"
                                        class="form-control bg-white text-success border-success"
                                        placeholder="Ej. 70.50" title="Digite el peso del usuario en kilogramos">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="altura_evaluacion" class="form-label fw-semibold text-success">Altura
                                        (m)</label>
                                    <input type="number" id="altura_evaluacion" name="altura_evaluacion"
                                        class="form-control bg-white text-success border-success" placeholder="Ej. 1.75"
                                        title="Digite la altura del usuario en metros">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="imc_evaluacion" class="form-label fw-semibold text-success">IMC</label>
                                    <input type="number" id="imc_evaluacion" name="imc_evaluacion"
                                        class="form-control bg-white text-success border-success"
                                        placeholder="Ej. 23.02" title="Digite el índice de masa corporal del usuario">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="id_complexion_fisica_evaluacion_fk"
                                        class="form-label fw-semibold text-success">Complexión física</label>
                                    <select id="id_complexion_fisica_evaluacion_fk"
                                        name="id_complexion_fisica_evaluacion_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="">Seleccione...</option>
                                        <option value="1">Ectomorfo</option>
                                        <option value="2">Mesomorfo</option>
                                        <option value="3">Endomorfo</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="grasa_corporal_evaluacion"
                                        class="form-label fw-semibold text-success">Grasa
                                        corporal (%)</label>
                                    <input type="number" id="grasa_corporal_evaluacion" name="grasa_corporal_evaluacion"
                                        class="form-control bg-white text-success border-success"
                                        placeholder="Ej. 18.50"
                                        title="Digite el porcentaje de grasa corporal del usuario">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="grasa_muscular_evaluacion"
                                        class="form-label fw-semibold text-success">Masa / grasa
                                        muscular (%)</label>
                                    <input type="number" id="grasa_muscular_evaluacion" name="grasa_muscular_evaluacion"
                                        class="form-control bg-white text-success border-success"
                                        placeholder="Ej. 38.20"
                                        title="Digite el porcentaje de masa muscular del usuario">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-3 mb-3">
                                    <label for="presion_sistolica" class="form-label fw-semibold text-success">Presión
                                        sistólica</label>
                                    <input type="number" id="presion_sistolica" name="presion_sistolica"
                                        class="form-control bg-white text-success border-success" placeholder="Ej. 120"
                                        title="Digite la presión sistólica del usuario">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="presion_diastolica" class="form-label fw-semibold text-success">Presión
                                        diastólica</label>
                                    <input type="number" id="presion_diastolica" name="presion_diastolica"
                                        class="form-control bg-white text-success border-success" placeholder="Ej. 80"
                                        title="Digite la presión diastólica del usuario">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="medida_cintura" class="form-label fw-semibold text-success">Cintura
                                        (cm)</label>
                                    <input type="number" id="medida_cintura" name="medida_cintura"
                                        class="form-control bg-white text-success border-success"
                                        placeholder="Ej. 82.00" title="Digite la medida de la cintura del usuario">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="medida_cadera" class="form-label fw-semibold text-success">Cadera
                                        (cm)</label>
                                    <input type="number" id="medida_cadera" name="medida_cadera"
                                        class="form-control bg-white text-success border-success"
                                        placeholder="Ej. 96.00" title="Digite la medida de la cadera del usuario">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="id_nivel_actividad_fisica_evaluacion_fk"
                                        class="form-label fw-semibold text-success">Nivel de actividad física</label>
                                    <select id="id_nivel_actividad_fisica_evaluacion_fk"
                                        name="id_nivel_actividad_fisica_evaluacion_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="">Seleccione...</option>
                                        <option value="1">Sedentario</option>
                                        <option value="2">Ligero</option>
                                        <option value="3">Moderado</option>
                                        <option value="4">Intenso</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_antecedente_medico_evaluacion_fk"
                                        class="form-label fw-semibold text-success">Antecedente médico</label>
                                    <select id="id_antecedente_medico_evaluacion_fk"
                                        name="id_antecedente_medico_evaluacion_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="">Seleccione...</option>
                                        <option value="1">Ninguno</option>
                                        <option value="2">Hipertensión</option>
                                        <option value="3">Diabetes tipo 2</option>
                                        <option value="4">Asma</option>
                                        <option value="5">Lesión articular previa</option>
                                        <option value="6">Problemas cardíacos</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-1">
                                <label for="observacion_evaluacion"
                                    class="form-label fw-semibold text-success">Observación</label>
                                <textarea id="observacion_evaluacion" name="observacion_evaluacion" rows="2"
                                    class="form-control bg-white text-success border-success"
                                    placeholder="Observaciones de la evaluación física..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer bg-white text-success border-success">
                            <button type="button" class="btn btn-danger text-white"
                                data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" id="btnGuardarEvaluacion"
                                class="btn btn-success text-white">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- cierre de modal gestion evaluacion fisica -->
        </main>
    </div>

    <!-- ============================================================ -->
    <!-- MODAL DE PERFIL & DATOS DE CONTACTO -->
    <!-- ============================================================ -->
    <div class="modal fade" id="modalPerfil" tabindex="-1" aria-labelledby="modalPerfilLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content bg-white text-success rounded-4 shadow border border-success">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <div class="d-flex align-items-center gap-3">
                        <div
                            class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center fs-4">
                            <ion-icon name="person-outline"></ion-icon>
                        </div>
                        <div>
                            <h2 class="modal-title h5 fw-bold text-white mb-0" id="modalPerfilLabel">Mi Perfil &amp;
                                Datos de Contacto</h2>
                            <p class="small text-white mb-0">Actualiza tus canales de bioseguridad</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Cerrar modal"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="border border-success rounded-4 p-3 mb-4 d-flex flex-wrap align-items-center gap-3">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80"
                            alt="Foto de perfil" class="rounded-circle object-fit-cover border border-success"
                            width="72" height="72">
                        <div class="flex-grow-1">
                            <span class="d-block fw-bold text-success mb-2">Fotografía del Perfil</span>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button"
                                    class="btn btn-outline-success rounded-pill px-3 py-1 fw-semibold">
                                    <ion-icon name="camera-outline"></ion-icon> Cambiar Foto
                                </button>
                                <button type="button"
                                    class="btn btn-success text-white rounded-pill px-3 py-1 fw-semibold">
                                    <ion-icon name="trash-outline"></ion-icon> Quitar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 border border-success rounded-4 p-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <span class="small fw-bold text-success d-block">NOMBRES Y APELLIDOS</span>
                            <strong class="text-success"><?= htmlspecialchars($_SESSION['loginUsuSesion']) ?></strong>
                        </div>
                        <div class="col-12 col-sm-6">
                            <span class="small fw-bold text-success d-block">DOCUMENTO</span>
                            <strong
                                class="text-success"><?= htmlspecialchars($_SESSION['documentoUsuSesion']) ?></strong>
                        </div>
                        <div class="col-12 col-sm-6">
                            <span class="small fw-bold text-success d-block">ROL EN EL SISTEMA</span>
                            <strong class="text-success"><?= htmlspecialchars($_SESSION['nombreRolSesion']) ?></strong>
                        </div>
                    </div>


                    <div class="mb-3">
                        <label for="correo" class="form-label fw-semibold text-success">Correo Electrónico
                            Institucional</label>
                        <input type="email" id="correo" class="form-control border-success text-success">
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label fw-semibold text-success">Teléfono</label>
                        <input type="tel" id="telefono" class="form-control border-success text-success">
                    </div>


                    <div class="border border-success rounded-4 p-3">
                        <div class="d-flex align-items-center gap-2 fw-bold text-success mb-1">
                            <ion-icon name="warning-outline"></ion-icon>
                            <strong>Zona de Seguridad de Cuenta</strong>
                        </div>
                        <p class="small text-success mb-2">Puedes radicar una solicitud formal para cancelar tu cuenta
                            de AGROFIT.</p>
                        <a href="#" class="small fw-bold text-success text-decoration-none">Solicitar eliminación
                            permanente de mi cuenta</a>
                    </div>
                </div>

                <div class="modal-footer border-top border-success">
                    <button type="button" class="btn btn-outline-success rounded-pill px-4 fw-semibold"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" form="formPerfil"
                        class="btn btn-success text-white rounded-pill px-4 fw-semibold d-inline-flex align-items-center gap-1">
                        <ion-icon name="save-outline"></ion-icon> Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Librería de alertas SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="../../../js/logout.js" defer></script>
    <script type="text/javascript" src="../../../js/reveal.js" defer></script>
</body>

</html>