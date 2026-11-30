
<?php

require_once __DIR__ . '/config/seguridad.php';

// El cierre de sesion se realiza mediante POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo no permitido.');
}

// Validar token de seguridad
if (!validarTokenCSRF()) {
    http_response_code(403);
    exit('Solicitud no valida.');
}

// Eliminar los datos de sesion
$_SESSION = [];

// Eliminar cookie de sesion
if (ini_get('session.use_cookies')) {

    $parametros = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $parametros['path'],
            'domain' => $parametros['domain'],
            'secure' => $parametros['secure'],
            'httponly' => $parametros['httponly'],
            'samesite' => $parametros['samesite'] ?? 'Lax'
        ]
    );
}

// Destruir la sesion
session_destroy();

// Regresar al inicio de sesion
header('Location: login.php');
exit;
