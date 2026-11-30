
<?php

require_once __DIR__ . '/config/seguridad.php';

requerirPerfil(2);

$csrfToken = obtenerTokenCSRF();

$usuario = $_SESSION['usuario'];

$foto = basename((string) ($usuario['foto_u'] ?? ''));

$rutaFoto = __DIR__ . '/uploads/perfiles/' . $foto;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inicio | AV Inventario</title>

    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

<header class="header">

    <div class="header-content">

        <a href="usuario.php" class="brand">

            <span class="brand-icon">AV</span>

            <div>
                <strong>INVENTARIO</strong>
                <small>CONTROL DE PRODUCTOS</small>
            </div>

        </a>

        <nav class="navigation">

            <a href="perfil.php">Mi perfil</a>

            <form action="logout.php" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit" class="logout-button">
                    Cerrar sesión
                </button>

            </form>

        </nav>

    </div>

</header>

<main class="container">

    <section class="welcome">

        <span class="eyebrow">AREA DE USUARIO</span>

        <h1>Bienvenido al sistema</h1>

        <p>Tu cuenta ha iniciado sesion correctamente.</p>

    </section>

    <section class="content-card user-dashboard">

        <?php if ($foto !== '' && is_file($rutaFoto)): ?>

            <img
                src="uploads/perfiles/<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>"
                alt="Fotografia de usuario"
                class="profile-avatar"
            >

        <?php else: ?>

            <div class="profile-avatar profile-placeholder">
                <?= htmlspecialchars(
                    strtoupper(substr($usuario['clave_u'], 0, 1)),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </div>

        <?php endif; ?>

        <h2>
            <?= htmlspecialchars($usuario['clave_u'], ENT_QUOTES, 'UTF-8') ?>
        </h2>

        <p>
            <?= htmlspecialchars($usuario['correo_u'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <span class="profile-role">Usuario registrado</span>

        <a href="perfil.php" class="btn btn-primary">
            Administrar mi perfil
        </a>

    </section>

</main>

</body>
</html>
