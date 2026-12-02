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
    $jornadaHorario = trim(entrada($_POST, 'id_jornada_horario_fk'));
    $cupoMaximoHorario = trim(entrada($_POST, 'cupo_maximo_horario'));
    $horaInicioHorario = trim(entrada($_POST, 'hora_inicio_horario'));
    $horaFinHorario = trim(entrada($_POST, 'hora_fin_horario'));
    $entrenadorHorario = trim(entrada($_POST, 'id_entrenador_horario_fk'));
    if (isset($opcion) && isset($jornadaHorario) && isset($cupoMaximoHorario) && isset($horaInicioHorario) && isset($horaFinHorario) && isset($entrenadorHorario)) {
        try {
            switch ($opcion) {
                case 'cargarHorarios':
                    // Las credenciales solo se aceptan por POST (nunca en la URL)
                    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                        http_response_code(405);
                        echo '0';
                        break;
                    }
                    $estado = '0';
                    $estadoHorario = $_SESSION['estado_horario'];
                    $query = "SELECT id_horario_pk
                                FROM horarios
                                WHERE id_entrenador_horario_fk = ?
                                AND id_jornada_horario_fk = ?
                                AND hora_inicio_horario = ?
                                AND hora_fin_horario = ?";
                    $resultQuery = $conexion->prepare($query);
                    $resultQuery->bind_param("ssss", $entrenadorHorario, $jornadaHorario, $horaInicioHorario, $horaFinHorario);
                    $resultQuery->execute();
                    $vector = $resultQuery->get_result();
                    while ($datos_fila = $vector->fetch_assoc()) {    $estado = '1';     }
                    if ($estado == '0') {
                        $query = "INSERT INTO horarios (id_jornada_horario_fk, cupo_maximo_horario, hora_inicio_horario, hora_fin_horario, id_entrenador_horario_fk, estado_horario) VALUES (?, ?, ?, ?, ?, ?)";
                        $resultQuery = $conexion->prepare($query);
                        $resultQuery->bind_param("ssssss", $jornadaHorario, $cupoMaximoHorario, $horaInicioHorario, $horaFinHorario, $entrenadorHorario, $estadoHorario);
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