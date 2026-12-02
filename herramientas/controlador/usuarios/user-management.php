<?php
if (realpath(__FILE__) === realpath($_SERVER["SCRIPT_FILENAME"])) {
    // Cabeceras de seguridad ----------
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    // ---------- Sesión ----------
    // 'secure' solo se activa si hay HTTPS, para que siga funcionando en localhost por HTTP.
    $esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $esHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    function cerrarSesion(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $p['path'],
                'domain' => $p['domain'],
                'secure' => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'] ?: 'Lax',
            ]);
        }
        session_destroy();
    }
    /** Devuelve el parámetro solo si es texto (evita arreglos como correoUsu[]=x). */
    function entrada(array $origen, string $clave): string
    {
        $valor = $origen[$clave] ?? '';
        return is_string($valor) ? $valor : '';
    }
    function redirigirInicio(): void
    {
        /* Ajustar la ruta según la organización de carpetas del proyecto */
        header('Location: ../../../index.php');
        exit;
    }
    /* Ajustar la ruta según la organización de carpetas del proyecto */
    include('../../include/conex.php');
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_secure', 1);
    session_start();
    $opcion = entrada($_POST, 'opcion');
    if ($opcion === '') {
        $opcion = entrada($_GET, 'opcion');
    }
    $id_rol_usuario_fk             = trim(entrada($_POST, 'id_rol_usuario_fk'));
    $cod_tipo_documento_usuario_fk = trim(entrada($_POST, 'cod_tipo_documento_usuario_fk'));
    $numero_documento_usuario      = trim(entrada($_POST, 'numero_documento_usuario'));
    $fecha_nacimiento_usuario      = trim(entrada($_POST, 'fecha_nacimiento_usuario'));
    $nombres_usuario               = trim(entrada($_POST, 'nombres_usuario'));
    $apellidos_usuario             = trim(entrada($_POST, 'apellidos_usuario'));
    $cod_sexo_usuario_fk           = trim(entrada($_POST, 'cod_sexo_usuario_fk'));
    $id_estado_civil_usuario_fk    = trim(entrada($_POST, 'id_estado_civil_usuario_fk'));
    $cod_tipo_sangre_usuario_fk    = trim(entrada($_POST, 'cod_tipo_sangre_usuario_fk'));
    $id_antedecente_medico_fk      = trim(entrada($_POST, 'id_antedecente_medico_fk'));
    $correo_usuario                = trim(entrada($_POST, 'correo_usuario'));
    $clave_usuario                 = trim(entrada($_POST, 'clave_usuario'));
    $confirmar_clave_usuario       = trim(entrada($_POST, 'confirmar_clave_usuario'));
    $telefono_usuario              = trim(entrada($_POST, 'telefono_usuario'));
    $telefono_emergencia_usuario   = trim(entrada($_POST, 'telefono_emergencia_usuario'));
    $cod_departamento_usuario_fk   = trim(entrada($_POST, 'cod_departamento_usuario_fk'));
    $cod_municipio_usuario_fk      = trim(entrada($_POST, 'cod_municipio_usuario_fk'));
    $direccion_usuario             = trim(entrada($_POST, 'direccion_usuario'));
    $id_cargo_usuario_fk           = trim(entrada($_POST, 'id_cargo_usuario_fk'));
    $id_area_usuario_fk            = trim(entrada($_POST, 'id_area_usuario_fk'));
    $cod_hospital_usuario_fk       = trim(entrada($_POST, 'cod_hospital_usuario_fk'));
    $cod_eps_usuario_fk            = trim(entrada($_POST, 'cod_eps_usuario_fk'));
    if (
        isset($opcion) &&
        isset($id_rol_usuario_fk) &&
        isset($cod_tipo_documento_usuario_fk) &&
        isset($numero_documento_usuario) &&
        isset($fecha_nacimiento_usuario) &&
        isset($nombres_usuario) &&
        isset($apellidos_usuario) &&
        isset($cod_sexo_usuario_fk) &&
        isset($id_estado_civil_usuario_fk) &&
        isset($cod_tipo_sangre_usuario_fk) &&
        isset($id_antedecente_medico_fk) &&
        isset($correo_usuario) &&
        isset($clave_usuario) &&
        isset($confirmar_clave_usuario) &&
        isset($telefono_usuario) &&
        isset($telefono_emergencia_usuario) &&
        isset($cod_departamento_usuario_fk) &&
        isset($cod_municipio_usuario_fk) &&
        isset($direccion_usuario) &&
        isset($id_cargo_usuario_fk) &&
        isset($id_area_usuario_fk) &&
        isset($cod_hospital_usuario_fk) &&
        isset($cod_eps_usuario_fk)
    ) {
        try {
            switch ($opcion) {
                case 'cargarUsuarios':
                    // Las credenciales solo se aceptan por POST (nunca en la URL)
                    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                        http_response_code(405);
                        echo '0';
                        break;
                    }
                    $estado = '0';
                    $fotoUsuario = $_SESSION['foto_usuario'];
                    $estadoUsuario = $_SESSION['estado_usuario'];
                    $query = "SELECT correo_usuario, numero_documento_usuario
                                FROM usuarios
                                WHERE correo_usuario = ? OR numero_documento_usuario = ?";
                    $resultQuery = $conexion->prepare($query);
                    $resultQuery->bind_param("ss", $correoUsuario, $numDocUsuario);
                    $resultQuery->execute();
                    $vector = $resultQuery->get_result();
                    while ($datos_fila = $vector->fetch_assoc()) {
                        $estado = '1';
                    }
                    if ($estado == '0') {
                            $query = "INSERT INTO usuarios (
                            numero_documento_usuario,
                            cod_tipo_documento_usuario_fk,
                            correo_usuario,
                            telefono_usuario,
                            telefono_emergencia_usuario,
                            clave_usuario,
                            nombres_usuario,
                            apellidos_usuario,
                            cod_sexo_usuario_fk,
                            cod_tipo_sangre_usuario_fk,
                            fecha_nacimiento_usuario,
                            id_estado_civil_usuario_fk,
                            cod_departamento_usuario_fk,
                            cod_municipio_usuario_fk,
                            direccion_usuario,
                            foto_usuario,
                            fecha_registro_usuario,
                            estado_usuario,
                            id_antedecente_medico_fk,
                            id_rol_usuario_fk,
                            id_cargo_usuario_fk,
                            id_area_usuario_fk,
                            cod_hospital_usuario_fk,
                            cod_eps_usuario_fk
                        ) VALUES (
                            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                            ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?,
                            ?, ?, ?, ?
                        )";
                        $resultQuery = $conexion->prepare($query);
                        $resultQuery->bind_param(
                            "sssssssssssssssssssssss",
                            $numero_documento_usuario,
                            $cod_tipo_documento_usuario_fk,
                            $correo_usuario,
                            $telefono_usuario,
                            $telefono_emergencia_usuario,
                            $clave_hash,
                            $nombres_usuario,
                            $apellidos_usuario,
                            $cod_sexo_usuario_fk,
                            $cod_tipo_sangre_usuario_fk,
                            $fecha_nacimiento_usuario,
                            $id_estado_civil_usuario_fk,
                            $cod_departamento_usuario_fk,
                            $cod_municipio_usuario_fk,
                            $direccion_usuario,
                            $foto_usuario,
                            $estado_usuario,
                            $id_antedecente_medico_fk,
                            $id_rol_usuario_fk,
                            $id_cargo_usuario_fk,
                            $id_area_usuario_fk,
                            $cod_hospital_usuario_fk,
                            $cod_eps_usuario_fk
                        );
                        $resultQuery->execute();
                        $vector = $resultQuery->get_result();
                    }
                    echo $estado;
                    $resultQuery->close();
                    break;
                default:
                    echo "<br>Error de selección";
                    break;
            }
        } catch (Throwable $e) {
            // El detalle va al log del servidor, nunca al navegador
            error_log('loginControl.php: ' . $e->getMessage());
            http_response_code(500);
            echo '0';
        }
    } else {
        redirigirInicio();
    }
} else {
    redirigirInicio();
}
?>