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
        header('Location: ../../../../index.php');
        exit;
    }
    /* Ajustar la ruta según la organización de carpetas del proyecto */
    include('../../../include/conex.php');
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_secure', 1);
    session_start();
    $opcion = entrada($_POST, 'opcion');
    if ($opcion === '') {
        $opcion = entrada($_GET, 'opcion');
    }
    $usuarioEvaluacion = trim(entrada($_POST, 'id_usuario_evaluacion_fk'));
    $peso = trim(entrada($_POST, 'peso_evaluacion'));
    $altura = trim(entrada($_POST, 'altura_evaluacion'));
    $imc = trim(entrada($_POST, 'imc_evaluacion'));
    $complexionFisica = trim(entrada($_POST, 'id_complexion_fisica_evaluacion_fk'));
    $grasaCorporal = trim(entrada($_POST, 'grasa_corporal_evaluacion'));
    $grasaMuscular = trim(entrada($_POST, 'grasa_muscular_evaluacion'));
    $presionSistolica = trim(entrada($_POST, 'presion_sistolica'));
    $presionDiastolica = trim(entrada($_POST, 'presion_diastolica'));
    $medidaCintura = trim(entrada($_POST, 'medida_cintura'));
    $medidaCadera = trim(entrada($_POST, 'medida_cadera'));
    $nivelActividadFisica = trim(entrada($_POST, 'id_nivel_actividad_fisica_evaluacion_fk'));
    $antecedenteMedico = trim(entrada($_POST, 'id_antecedente_medico_evaluacion_fk'));
    $observacionEvaluacion = trim(entrada($_POST, 'observacion_evaluacion'));
    if (
        isset($opcion) && isset($usuarioEvaluacion) && isset($peso)
        && isset($altura) && isset($imc)
        && isset($complexionFisica) && isset($grasaCorporal)
        && isset($grasaMuscular) && isset($presionSistolica)
        && isset($presionDiastolica) && isset($medidaCintura)
        && isset($medidaCadera) && isset($nivelActividadFisica)
        && isset($antecedenteMedico) && isset($observacionEvaluacion)
    ) {
        try {
            switch ($opcion) {
                case 'cargarEvaluacionesFisicas':
                    // Las credenciales solo se aceptan por POST (nunca en la URL)
                    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                        http_response_code(405);
                        echo '0';
                        break;
                    }
                    $estado = '0';
                    /*$entrenador = $_SESSION['id_entrenador_encargado_evaluacion_fk'];*/
                    $query = "SELECT id_evaluacion_fisica_pk
                                    FROM evaluaciones_fisicas
                                WHERE id_usuario_evaluacion_fk = ?
                                    AND DATE(fecha_evaluacion) = CURDATE()
                                LIMIT 1";
                    $resultQuery = $conexion->prepare($query);
                    $resultQuery->bind_param("s", $usuarioEvaluacion);
                    $resultQuery->execute();
                    $vector = $resultQuery->get_result();
                    while ($datos_fila = $vector->fetch_assoc()) {
                        $estado = '1';
                    }
                    if ($estado == '0') {
                        $query = "INSERT INTO evaluaciones_fisicas (
                            peso_evaluacion,
                            id_nivel_actividad_fisica_evaluacion_fk,
                            id_antecedente_medico_evaluacion_fk,
                            fecha_evaluacion,
                            grasa_corporal_evaluacion,
                            grasa_muscular_evaluacion,
                            altura_evaluacion,
                            observacion_evaluacion,
                            id_usuario_evaluacion_fk,
                            id_entrenador_encargado_evaluacion_fk,
                            id_complexion_fisica_evaluacion_fk,
                            presion_sistolica,
                            presion_diastolica,
                            imc_evaluacion,
                            medida_cintura,
                            medida_cadera
                        ) VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $resultQuery = $conexion->prepare($query);
                        $resultQuery->bind_param(
                            "sssssssssssssss",
                            $peso,
                            $nivelActividadFisica,
                            $antecedenteMedico,
                            $grasaCorporal,
                            $grasaMuscular,
                            $altura,
                            $observacionEvaluacion,
                            $usuarioEvaluacion,
                            $entrenador,
                            $complexionFisica,
                            $presionSistolica,
                            $presionDiastolica,
                            $imc,
                            $medidaCintura,
                            $medidaCadera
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