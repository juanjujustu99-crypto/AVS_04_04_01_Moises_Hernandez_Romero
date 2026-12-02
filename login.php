
<?php

require_once __DIR__ . '/config/seguridad.php';
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/controllers/LoginController.php';

// Si ya inicio sesion, enviarlo a su pagina
if (!empty($_SESSION['usuario'])) {

    if ((int) $_SESSION['usuario']['perfil_id'] === 1) {
        header('Location: index.php');
    } else {
        header('Location: usuario.php');
    }

    exit;
}

$modelo = new Usuario($conexion);
$controlador = new LoginController($modelo);

$error = '';
$mensajeRegistro = $_SESSION['mensaje_registro'] ?? '';
unset($_SESSION['mensaje_registro']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validarTokenCSRF()) {
        $error = 'La solicitud no es valida. Recarga la pagina.';

    } else {

        $correo = trim($_POST['correo'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        if ($correo === '' || $contrasena === '') {

            $error = 'Completa todos los campos.';

        } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

            $error = 'Ingresa un correo electronico valido.';

        } else {

            try {

                if ($controlador->autenticar($correo, $contrasena)) {

                    if ((int) $_SESSION['usuario']['perfil_id'] === 1) {
                        header('Location: index.php');
                    } else {
                        header('Location: usuario.php');
                    }

                    exit;

                } else {

                    $error = 'Correo o contrasena incorrectos.';

                }

            } catch (Throwable $e) {

                error_log($e->getMessage());
                $error = 'No fue posible completar el inicio de sesion.';
                

            }
        }
        
    }
    
}


$token = obtenerTokenCSRF();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesion | AV Inventario</title>

    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body class="login-body">

    <main class="login-container">

        <section class="login-card">

            <div class="login-brand">
                <span class="brand-icon">AV</span>

                <div>
                    <strong>INVENTARIO</strong>
                    <small>CONTROL DE PRODUCTOS</small>
                </div>
            </div>

            <div class="login-heading">
                <span class="eyebrow">ACCESO AL SISTEMA</span>

                <h1>Bienvenido</h1>

                <p>Ingresa tus credenciales para continuar.</p>
            </div>

            <?php if ($error !== ''): ?>

                <div class="alert error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
                <?php if ($mensajeRegistro !== ''): ?>

    <div class="alert success">
        <?= htmlspecialchars(
            $mensajeRegistro,
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </div>

<?php endif; ?>

            <?php endif; ?>

            <form method="POST" action="login.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="form-group">
                    <label for="correo">Correo electronico</label>

                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        maxlength="30"
                        placeholder="usuario@correo.com"
                        value="<?= htmlspecialchars($_POST['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="contrasena">Contrasena</label>

                    <input
                        type="password"
                        id="contrasena"
                        name="contrasena"
                        placeholder="Ingresa tu contrasena"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary login-button">
                    Iniciar sesion
                </button>

            </form>

           <p class="login-footer">
    ¿No tienes una cuenta?
    <a href="registro.php">Crear cuenta</a>
    <br>
    AVS.04.04.01 | Sistema de gestion de productos
</p>

        </section>

    </main>

</body>
</html>
