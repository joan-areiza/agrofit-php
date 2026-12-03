<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agrofit | Modulo - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../../../assets/img/sena-logo.png">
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
                <a href="../dashboards/admin-dashboard.php"
                    class="d-none d-lg-flex align-items-center gap-2 mb-3 pb-3 text-white text-decoration-none border-bottom border-white">
                    <img src="../../../assets/img/agrofit-logo.png" alt="Logo de la plataforma">
                </a>

                <ul class="nav nav-pills flex-column gap-1 mb-auto" id="listaMenu">

                    <!-- Opción simple (sin submenú) -->
                    <li class="nav-item">
                        <a class="nav-link bg-success text-white fw-semibold d-flex align-items-center gap-2"
                            href="../dashboards/admin-dashboard.php">
                            <i class="bi bi-house-door"></i> Inicio
                        </a>
                    </li>

                    <!-- Opción con submenú: Gimnasio -->
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="#subGimnasio" role="button"
                            data-bs-toggle="collapse" aria-expanded="false" aria-controls="subGimnasio">
                            <i class="bi bi-people"></i> Gimnasio
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subGimnasio" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small"
                                        href="../gimnasio/equipment-management.php">Gestión de Máquinas</a></li>
                                <li><a class="nav-link text-white small"
                                        href="../gimnasio/schedule-management.php">Gestión de Horarios</a></li>
                            </ul>
                        </div>
                    </li>

                    <!-- Opción con submenú: Programas -->
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="#subProgramas"
                            role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="subProgramas">
                            <i class="bi bi-people"></i> Programas
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subProgramas" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small"
                                        href="../programas/program-management.php">Gestión de Programas</a></li>

                            </ul>
                        </div>
                    </li>

                    <!-- Opción con submenú: Usuarios -->
                    <li class="nav-item">
                        <a class="nav-link active bg-white text-success d-flex align-items-center gap-2"
                            href="#subUsuarios" role="button" data-bs-toggle="collapse" aria-expanded="false"
                            aria-controls="subUsuarios">
                            <i class="bi bi-people"></i> Usuarios
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subUsuarios" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small" href="../usuarios/user-management.php">Gestión
                                        de Usuarios</a></li>
                                <li><a class="nav-link text-white small" href="../usuarios/role-management.php">Gestión
                                        de Roles</a></li>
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
                                        href="../contacto/messages/admin-messages.php">Mensajes - Admin</a>
                                </li>
                                <li><a class="nav-link text-white small"
                                        href="../contacto/messages/admin-message-attention.php">Atención de Mensajes</a>
                                </li>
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

                    <!-- Opción con submenú: Configuración -->
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="#subConfig" role="button"
                            data-bs-toggle="collapse" aria-expanded="false" aria-controls="subConfig">
                            <i class="bi bi-gear"></i> Configuración
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse" id="subConfig" data-bs-parent="#listaMenu">
                            <ul class="nav flex-column gap-1 mt-1 ps-4">
                                <li><a class="nav-link text-white small" href="../configuracion/areas.php">Áreas</a>
                                </li>
                                <li><a class="nav-link text-white small" href="../configuracion/cargos.php">Cargos</a>
                                </li>
                                <li><a class="nav-link text-white small" href="../configuracion/centros.php">Centros</a>
                                </li>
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
                        href="../../controlador/loginControl.php?opcion=salir" id="btnLogout">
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
                            <label for="buscarUsuario" class="form-label fw-semibold text-success">Buscar
                                usuario</label>
                            <input type="search" class="form-control bg-white text-success border-success"
                                id="buscarUsuario" name="buscarUsuario"
                                placeholder="Buscar por documento, nombres, apellidos o correo..."
                                title="Digite el documento, nombres, apellidos o correo del usuario que desea buscar">
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="button" id="btnBuscarUsuario" class="btn btn-success text-white">
                                Buscar
                            </button>
                        </div>
                        <div class="col-md-4 d-grid">
                            <button type="button" class="btn btn-success text-white" data-bs-toggle="modal"
                                data-bs-target="#modalUsuarios">
                                Nuevo usuario
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inicio de modal gestion usuario -->
            <div class="modal fade" data-bs-backdrop="static" id="modalUsuarios" tabindex="-1"
                aria-labelledby="modalUsuariosLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content bg-white text-success border-success">
                        <div class="modal-header bg-white text-success border-success">
                            <h5 class="modal-title text-success" id="modalUsuariosLabel">Registrar usuario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body bg-white text-success">
                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="id_rol_usuario_fk" class="form-label fw-semibold text-success">Tipo de
                                        cuenta</label>
                                    <select id="id_rol_usuario_fk" name="id_rol_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su tipo de cuenta</option>
                                        <option value="1">APRENDIZ</option>
                                        <option value="2">ENTRENADOR</option>
                                        <option value="3">FUNCIONARIO</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="cod_tipo_documento_usuario_fk"
                                        class="form-label fw-semibold text-success">Tipo de documento</label>
                                    <select id="cod_tipo_documento_usuario_fk" name="cod_tipo_documento_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su tipo de documento</option>
                                        <option value="CC">Cédula de Ciudadanía</option>
                                        <option value="TI">Tarjeta de Identidad</option>
                                        <option value="CE">Cédula de Extranjería</option>
                                        <option value="PA">Pasaporte</option>
                                        <option value="PPT">Permiso por Protección Temporal</option>
                                        <option value="PEP">Permiso Especial de Permanencia</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="numero_documento_usuario"
                                        class="form-label fw-semibold text-success">Número de Identificación</label>
                                    <input type="text" id="numero_documento_usuario" name="numero_documento_usuario"
                                        class="form-control bg-white text-success border-success" inputmode="numeric"
                                        maxlength="11" title="Digite un número de identificación"
                                        placeholder="Ej: 1061987654">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="fecha_nacimiento_usuario"
                                        class="form-label fw-semibold text-success">Fecha de nacimiento</label>
                                    <input type="date" id="fecha_nacimiento_usuario" name="fecha_nacimiento_usuario"
                                        class="form-control bg-white text-success border-success"
                                        style="cursor: pointer;">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="nombres_usuario"
                                        class="form-label fw-semibold text-success">Nombres</label>
                                    <input type="text" id="nombres_usuario" name="nombres_usuario"
                                        class="form-control bg-white text-success border-success"
                                        title="Digite sus nombres" placeholder="Ej: Santiago">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="apellidos_usuario"
                                        class="form-label fw-semibold text-success">Apellidos</label>
                                    <input type="text" id="apellidos_usuario" name="apellidos_usuario"
                                        class="form-control bg-white text-success border-success"
                                        title="Digite sus apellidos" placeholder="Ej: Gómez López">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <span class="form-label d-block fw-semibold text-success small mb-2">Género</span>
                                    <div class="d-flex gap-4 pt-1">
                                        <div class="form-check">
                                            <input class="form-check-input border-success" type="radio"
                                                name="cod_sexo_usuario_fk" id="cod_sexo_usuario_fk_m" value="M"
                                                style="cursor: pointer;">
                                            <label class="form-check-label small text-success"
                                                for="cod_sexo_usuario_fk_m">Masculino</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input border-success" type="radio"
                                                name="cod_sexo_usuario_fk" id="cod_sexo_usuario_fk_f" value="F"
                                                style="cursor: pointer;">
                                            <label class="form-check-label small text-success"
                                                for="cod_sexo_usuario_fk_f">Femenino</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_estado_civil_usuario_fk"
                                        class="form-label fw-semibold text-success">Estado civil</label>
                                    <select id="id_estado_civil_usuario_fk" name="id_estado_civil_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su estado civil</option>
                                        <option value="1">Soltero(a)</option>
                                        <option value="2">Casado(a)</option>
                                        <option value="3">Viudo(a)</option>
                                        <option value="4">Unión libre</option>
                                        <option value="5">Divorciado(a)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="cod_tipo_sangre_usuario_fk"
                                        class="form-label fw-semibold text-success">Tipo de sangre</label>
                                    <select id="cod_tipo_sangre_usuario_fk" name="cod_tipo_sangre_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su tipo de sangre</option>
                                        <option value="A+">A Positivo</option>
                                        <option value="A-">A Negativo</option>
                                        <option value="B+">B Positivo</option>
                                        <option value="B-">B Negativo</option>
                                        <option value="AB+">AB Positivo</option>
                                        <option value="AB-">AB Negativo</option>
                                        <option value="O+">O Positivo</option>
                                        <option value="O-">O Negativo</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_antecedente_medico_fk"
                                        class="form-label fw-semibold text-success">¿Presenta algún antecedente
                                        médico?</label>
                                    <select id="id_antecedente_medico_fk" name="id_antecedente_medico_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su antecedente médico</option>
                                        <option value="1">Ninguno</option>
                                        <option value="2">Hipertensión</option>
                                        <option value="3">Diabetes tipo 2</option>
                                        <option value="4">Asma</option>
                                        <option value="5">Lesión articular previa</option>
                                        <option value="6">Problemas cardíacos</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-12 mb-3">
                                    <label for="correo_usuario" class="form-label fw-semibold text-success">Correo
                                        electrónico institucional</label>
                                    <input type="email" id="correo_usuario" name="correo_usuario"
                                        class="form-control bg-white text-success border-success"
                                        title="Digite un correo institucional @soy.sena.edu.co o @sena.edu.co"
                                        placeholder="Ej: santiago.gomez@soy.sena.edu.co">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="clave_usuario"
                                        class="form-label fw-semibold text-success">Contraseña</label>
                                    <input type="password" id="clave_usuario" name="clave_usuario"
                                        class="form-control bg-white text-success border-success"
                                        title="Digite una contraseña" placeholder="Ej: Mínimo 8 caracteres">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="confirmar_clave_usuario"
                                        class="form-label fw-semibold text-success">Confirmar contraseña</label>
                                    <input type="password" id="confirmar_clave_usuario" name="confirmar_clave_usuario"
                                        class="form-control bg-white text-success border-success"
                                        title="Confirme la contraseña" placeholder="Ej: Repita su contraseña">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="telefono_usuario" class="form-label fw-semibold text-success">Número de
                                        teléfono</label>
                                    <input type="number" id="telefono_usuario" name="telefono_usuario"
                                        class="form-control bg-white text-success border-success" inputmode="numeric"
                                        maxlength="11" title="Digite un número de teléfono"
                                        placeholder="Ej: 3124567890">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="telefono_emergencia_usuario"
                                        class="form-label fw-semibold text-success">Teléfono de emergencia</label>
                                    <input type="number" id="telefono_emergencia_usuario"
                                        name="telefono_emergencia_usuario"
                                        class="form-control bg-white text-success border-success" inputmode="numeric"
                                        maxlength="11" title="Digite un teléfono de emergencia"
                                        placeholder="Ej: 3159876543">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="cod_departamento_usuario_fk"
                                        class="form-label fw-semibold text-success">Departamento</label>
                                    <select id="cod_departamento_usuario_fk" name="cod_departamento_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su departamento</option>
                                        <option value="000019">Cauca</option>
                                        <option value="000005">Antioquia</option>
                                        <option value="000011">Bogotá D.C.</option>
                                        <option value="000076">Valle del Cauca</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="cod_municipio_usuario_fk"
                                        class="form-label fw-semibold text-success">Municipio</label>
                                    <select id="cod_municipio_usuario_fk" name="cod_municipio_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su municipio</option>
                                        <option value="019001">Popayán</option>
                                        <option value="005001">Medellín</option>
                                        <option value="011001">Bogotá D.C.</option>
                                        <option value="076001">Cali</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="direccion_usuario" class="form-label fw-semibold text-success">Dirección de
                                    residencia</label>
                                <input type="text" id="direccion_usuario" name="direccion_usuario"
                                    class="form-control bg-white text-success border-success"
                                    title="Digite su dirección de residencia"
                                    placeholder="Ej: Calle 5 # 10-25 Barrio Centro">
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-3">
                                    <label for="id_cargo_usuario_fk"
                                        class="form-label fw-semibold text-success">Cargo</label>
                                    <select id="id_cargo_usuario_fk" name="id_cargo_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su cargo</option>
                                        <option value="51">Aprendiz</option>
                                        <option value="31">Instructor(a) de planta</option>
                                        <option value="32">Instructor(a) contratista</option>
                                        <option value="28">Coordinador(a) Académico(a)</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_area_usuario_fk"
                                        class="form-label fw-semibold text-success">Área</label>
                                    <select id="id_area_usuario_fk" name="id_area_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su área</option>
                                        <option value="1">Agroindustria y alimentos</option>
                                        <option value="2">Transversal</option>
                                        <option value="3">Pecuaria</option>
                                        <option value="4">Agrícola</option>
                                        <option value="5">Gestión agropecuaria</option>
                                        <option value="6">Construcción rural</option>
                                        <option value="7">Minería</option>
                                        <option value="8">Sistemas</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6 mb-1">
                                    <label for="cod_hospital_usuario_fk"
                                        class="form-label fw-semibold text-success">Hospital</label>
                                    <select id="cod_hospital_usuario_fk" name="cod_hospital_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su hospital</option>
                                        <option value="HOS001">Hospital Universitario San José E.S.E.</option>
                                        <option value="HOS002">Hospital Susana López de Valencia E.S.E.</option>
                                        <option value="HOS003">Clínica La Estancia S.A.</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-1">
                                    <label for="cod_eps_usuario_fk"
                                        class="form-label fw-semibold text-success">EPS</label>
                                    <select id="cod_eps_usuario_fk" name="cod_eps_usuario_fk"
                                        class="form-select bg-white text-success border-success"
                                        style="cursor: pointer;">
                                        <option value="" selected>Seleccione su EPS</option>
                                        <option value="EPS001">Nueva EPS</option>
                                        <option value="EPS002">Sanitas</option>
                                        <option value="EPS003">Sura EPS</option>
                                        <option value="EPS004">Compensar</option>
                                        <option value="EPS005">Famisanar</option>
                                        <option value="EPS006">Salud Total</option>
                                        <option value="EPS007">Coomeva EPS</option>
                                        <option value="EPS008">Emssanar</option>
                                        <option value="EPS009">Coordinación Misional</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-white text-success border-success">
                            <button type="button" class="btn btn-danger text-white"
                                data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" id="btnGuardarUsuario"
                                class="btn btn-success text-white">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- cierre de modal gestion usuario -->
        </main>
    </div>

    <!-- ============================================================ -->
    <!-- MODAL DE PERFIL & DATOS DE CONTACTO -->
    <!-- ============================================================ -->
    <div class="modal fade" data-bs-backdrop="static" id="modalPerfil" tabindex="-1" aria-labelledby="modalPerfilLabel"
        aria-hidden="true">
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
                        <input type="email" id="correo" name="correo" class="form-control border-success text-success"
                            placeholder="ej: correo@soy.sena.edu.co o correo@sena.edu.co"
                            title="Digite un correo institucional">
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label fw-semibold text-success">Teléfono</label>
                        <input type="text" id="telefono" name="telefono"
                            class="form-control border-success text-success" placeholder="Teléfono de contacto"
                            title="Digite un número de teléfono válido">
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="../../js/usuarios/user-management.js" defer></script>
    <script type="text/javascript" src="../../js/logout.js" defer></script>
    <script type="text/javascript" src="../../js/reveal.js" defer></script>
</body>

</html>