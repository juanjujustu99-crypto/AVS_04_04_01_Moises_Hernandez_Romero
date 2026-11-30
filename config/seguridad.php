
<?php

// Configuracion centralizada de sesiones

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Verificar que exista una sesion autenticada
function requerirSesion(): void
{
    if (empty($_SESSION['usuario'])) {
        header('Location: login.php');
        exit;
    }
}

// Verificar el tipo de perfil
function requerirPerfil(int $perfil): void
{
    requerirSesion();

    if ((int) $_SESSION['usuario']['perfil_id'] !== $perfil) {
        http_response_code(403);
        exit('Acceso denegado. No tienes permisos para esta pagina.');
    }
}

// Generar token CSRF
function obtenerTokenCSRF(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Comprobar token CSRF
function validarTokenCSRF(): bool
{
    return isset($_SESSION['csrf_token'], $_POST['csrf_token'])
        && hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        );
}
