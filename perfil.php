
<?php

require_once __DIR__ . '/config/seguridad.php';
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/controllers/UsuarioController.php';

requerirSesion();

$modelo = new Usuario($conexion);
$controlador = new UsuarioController();

$error = '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validarTokenCSRF()) {

        $error = 'La solicitud no es valida. Recarga la pagina.';

    } else {

        try {

            $foto = $controlador->actualizarFoto(
                $modelo,
                $_SESSION['usuario'],
                $_FILES['foto'] ?? null,
                __DIR__ . '/uploads/perfiles'
            );

            // Actualizar los datos de la sesion
            $_SESSION['usuario']['foto_u'] = $foto;

            $mensaje = 'Fotografia de perfil actualizada correctamente.';

        } catch (RuntimeException $e) {

            $error = $e->getMessage();

        } catch (Throwable $e) {

            error_log($e->getMessage());
            $error = 'Ocurrio un error al actualizar la fotografia.';

        }
    }
}

$csrfToken = obtenerTokenCSRF();

$foto = basename(
    (string) ($_SESSION['usuario']['foto_u'] ?? '')
);

$rutaFoto = __DIR__ . '/uploads/perfiles/' . $foto;

$fotoExiste = $foto !== '' && is_file($rutaFoto);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mi perfil | AV Inventario</title>

    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

<header class="header">

    <div class="header-content">

        <a href="<?= (int) $_SESSION['usuario']['perfil_id'] === 1 ? 'index.php' : 'usuario.php' ?>"
           class="brand">

            <span class="brand-icon">AV</span>

            <div>
                <strong>INVENTARIO</strong>
                <small>CONTROL DE PRODUCTOS</small>
            </div>

        </a>

        <nav class="navigation">

            <?php if ((int) $_SESSION['usuario']['perfil_id'] === 1): ?>
                <a href="index.php">Productos</a>
            <?php else: ?>
                <a href="usuario.php">Inicio</a>
            <?php endif; ?>

            <a href="perfil.php" class="active">Mi perfil</a>

            <form action="logout.php" method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit" class="logout-button">
                    Cerrar sesión
                </button>

            </form>

        </nav>

    </div>

</header>

<main class="container">

    <section class="content-card profile-card">

        <span class="eyebrow">CONFIGURACION DE CUENTA</span>

        <h1>Mi perfil</h1>

        <p class="profile-description">
            Consulta tus datos y actualiza tu fotografia de usuario.
        </p>

        <?php if ($mensaje !== ''): ?>
            <div class="alert success">
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="profile-information">

            <?php if ($fotoExiste): ?>

                <img
                    src="uploads/perfiles/<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Fotografia del usuario"
                    class="profile-avatar"
                >

            <?php else: ?>

                <div class="profile-avatar profile-placeholder">
                    <?= htmlspecialchars(
                        strtoupper(substr($_SESSION['usuario']['clave_u'], 0, 1)),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </div>

            <?php endif; ?>

            <div>
                <h2>
                    <?= htmlspecialchars($_SESSION['usuario']['clave_u'], ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <p>
                    <?= htmlspecialchars($_SESSION['usuario']['correo_u'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <span class="profile-role">
                    <?= htmlspecialchars($_SESSION['usuario']['perfil'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>

        </div>

        <form method="POST"
              enctype="multipart/form-data"
              class="profile-form">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">

                <label for="foto">Seleccionar fotografia de perfil</label>

                <input
                    type="file"
                    name="foto"
                    id="foto"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    required
                >

                <span class="form-help">
                    Formatos JPG, PNG y WEBP. Tamaño maximo 2 MB.
                </span>

            </div>

            <button type="submit" class="btn btn-primary">
                Actualizar fotografia
            </button>

        </form>

    </section>

</main>

</body>
</html>
