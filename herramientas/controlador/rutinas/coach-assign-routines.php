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
    $rutina = trim(entrada($_POST, 'id_rutina_fk'));
    $usuario = trim(entrada($_POST, 'id_usuario_fk'));
    $fechaInicioAsigRutina = trim(entrada($_POST, 'fecha_hora_inicio_asignacion_rutina'));
    $fechaFinAsigRutina = trim(entrada($_POST, 'fecha_hora_fin_asignacion_rutina'));
    if (isset($opcion) && isset($rutina) && isset($usuario) && isset($fechaInicioAsigRutina) && isset($fechaFinAsigRutina)) {
        try {
            switch ($opcion) {
                case 'cargarAsignacionRutina':
                    // Las credenciales solo se aceptan por POST (nunca en la URL)
                    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                        http_response_code(405);
                        echo '0';
                        break;
                    }
                    $estado = '0';
                    $estadoAsigRutina = $_SESSION['id_estado_asignacion_rutina_fk'];
                    $entrenador = $_SESSION['id_entrenador_asigna_rutina_fk'];
                    $query = "SELECT id_asignacion_rutina_usuario_pk
                    FROM asignaciones_rutina_usuario
                    WHERE id_rutina_fk = ? AND id_usuario_fk = ?";
                    $resultQuery = $conexion->prepare($query);
                    $resultQuery->bind_param("ss", $rutina, $usuario);
                    $resultQuery->execute();
                    $vector = $resultQuery->get_result();
                    while ($datos_fila = $vector->fetch_assoc()) {    $estado = '1';     }
                    if ($estado == '0') {
                        $query = "INSERT INTO asignaciones_rutina_usuario (
                            id_rutina_fk,
                            id_usuario_fk,
                            fecha_hora_inicio_asignacion_rutina,
                            fecha_hora_fin_asignacion_rutina,
                            id_entrenador_asigna_rutina_fk,
                            id_estado_asignacion_rutina_fk
                        ) VALUES (
                            ?, ?, ?, ?, ?, ?
                        )";
                        $resultQuery = $conexion->prepare($query);
                        $resultQuery->bind_param("ssssss", $rutina, $usuario, $fechaInicioAsigRutina, $fechaFinAsigRutina,$entrenador,$estadoAsigRutina);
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