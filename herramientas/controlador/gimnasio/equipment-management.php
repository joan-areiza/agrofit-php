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
    $codInventario = trim(entrada($_POST, 'cod_inventario'));
    $nombreMaquina = trim(entrada($_POST, 'nombre_maquina'));
    $tipoMaquina = trim(entrada($_POST, 'id_tipo_maquina_fk'));
    $DescripcionMaquina = trim(entrada($_POST, 'descripcion_maquina'));
    if (isset($opcion) && isset($codInventario) && isset($nombreMaquina) && isset($tipoMaquina) && isset($DescripcionMaquina)) {
        try {
            switch ($opcion) {
                case 'cargarMaquinas':
                    // Las credenciales solo se aceptan por POST (nunca en la URL)
                    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                        http_response_code(405);
                        echo '0';
                        break;
                    }
                    $estado = '0';
                    $estadoMaquina = $_SESSION['id_estado_maquina_fk'];
                    $query = "SELECT nombre_maquina
                                FROM maquinas
                                WHERE nombre_maquina = ?";
                    $resultQuery = $conexion->prepare($query);
                    $resultQuery->bind_param("s", $nombreMaquina);
                    $resultQuery->execute();
                    $vector = $resultQuery->get_result();
                    while ($datos_fila = $vector->fetch_assoc()) {
                        $estado = '1';
                    }
                    if ($estado == '0') {
                        $query = "INSERT INTO maquinas (cod_inventario, nombre_maquina, id_estado_maquina_fk, id_tipo_maquina_fk, descripcion_maquina)
                        VALUES (?, ?, ?, ?, ?)";
                        $resultQuery = $conexion->prepare($query);
                        $resultQuery->bind_param("sssss", $codInventario, $nombreMaquina, $estadoMaquina, $tipoMaquina, $DescripcionMaquina);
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