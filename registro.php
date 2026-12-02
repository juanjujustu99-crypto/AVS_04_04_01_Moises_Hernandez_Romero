
<?php

require_once __DIR__ . '/config/seguridad.php';
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/controllers/RegistroController.php';

// Evitar que una persona autenticada vuelva al registro.
if (!empty($_SESSION['usuario'])) {

    if ((int) $_SESSION['usuario']['perfil_id'] === 1) {
        header('Location: index.php');
    } else {
        header('Location: usuario.php');
    }

    exit;
}

$modelo = new Usuario($conexion);
$controlador = new RegistroController($modelo);

$error = '';
$clave = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validarTokenCSRF()) {

        $error = 'La solicitud no es valida. Recarga la pagina.';

    } else {

        $clave = trim($_POST['clave'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';
        $confirmacion = $_POST['confirmacion'] ?? '';

        try {

            $controlador->registrar(
                $clave,
                $correo,
                $contrasena,
                $confirmacion
            );

            // Mensaje temporal para mostrarlo en el login.
            $_SESSION['mensaje_registro'] =
                'Tu cuenta fue creada correctamente. Ya puedes iniciar sesion.';

            header('Location: login.php');
            exit;

        } catch (RuntimeException $e) {

            $error = $e->getMessage();

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $error = 'Ocurrio un error al registrar la cuenta.';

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

    <title>Crear cuenta | AV Inventario</title>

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

                <span class="eyebrow">NUEVA CUENTA</span>

                <h1>Crear cuenta</h1>

                <p>Registra tus datos para acceder al sistema.</p>

            </div>

            <?php if ($error !== ''): ?>

                <div class="alert error">
                    <?= htmlspecialchars(
                        $error,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="registro.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $token,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <div class="form-group">

                    <label for="clave">Clave de usuario</label>

                    <input
                        type="text"
                        id="clave"
                        name="clave"
                        maxlength="30"
                        minlength="4"
                        pattern="[A-Za-z0-9._-]{4,30}"
                        placeholder="Ej. USUARIO02"
                        value="<?= htmlspecialchars(
                            $clave,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        required
                    >

                    <span class="form-help">
                        Entre 4 y 30 caracteres.
                    </span>

                </div>

                <div class="form-group">

                    <label for="correo">Correo electronico</label>

                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        maxlength="254"
                        placeholder="usuario@correo.com"
                        value="<?= htmlspecialchars(
                            $correo,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="contrasena">Contrasena</label>

                    <input
                        type="password"
                        id="contrasena"
                        name="contrasena"
                        minlength="8"
                        maxlength="72"
                        placeholder="Minimo 8 caracteres"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="confirmacion">
                        Confirmar contrasena
                    </label>

                    <input
                        type="password"
                        id="confirmacion"
                        name="confirmacion"
                        minlength="8"
                        maxlength="72"
                        placeholder="Repite tu contrasena"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="btn btn-primary login-button"
                >
                    Crear cuenta
                </button>

            </form>

            <p class="login-footer">
                ¿Ya tienes una cuenta?
                <a href="login.php">Iniciar sesion</a>
                <br>
                AVS.04.04.01 | Sistema de gestion de productos
            </p>

        </section>

    </main>

</body>
</html>
