
<?php

require_once __DIR__ . '/config/seguridad.php';

// El inventario solamente puede ser administrado
// por usuarios con perfil de Administrador.
requerirPerfil(1);

// Cargar conexion, modelo y controlador
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/controllers/ProductoController.php';

// Crear token de seguridad
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Crear objetos de la aplicacion
$modelo = new Producto($conexion);

$controlador = new ProductoController(
    $modelo,
    __DIR__ . '/uploads'
);

// Procesar formularios enviados
$controlador->procesarSolicitud();

// Determinar la vista que se mostrara
$accion = $_GET['accion'] ?? 'listar';

if (!in_array($accion, ['listar', 'insertar', 'actualizar'], true)) {
    $accion = 'listar';
}

// Recuperar categorias y productos
$categorias = $modelo->obtenerCategorias();
$productos = $modelo->listar();

// Recuperar producto seleccionado para actualizar
$productoEditar = null;

if ($accion === 'actualizar') {

    $id = filter_var(
        $_GET['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($id === false || $id <= 0) {

        $_SESSION['mensaje'] = [
            'texto' => 'El identificador del producto no es valido.',
            'tipo' => 'error'
        ];

        header('Location: index.php');
        exit;
    }

    $productoEditar = $modelo->obtenerPorId($id);

    if (!$productoEditar) {

        $_SESSION['mensaje'] = [
            'texto' => 'No se encontro el producto solicitado.',
            'tipo' => 'error'
        ];

        header('Location: index.php');
        exit;
    }
}

// Recuperar mensaje de confirmacion
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);

// Datos para los formularios
$csrfToken = $_SESSION['csrf_token'];

$totalProductos = count($productos);
$totalCategorias = count($categorias);
$totalStock = array_sum(array_column($productos, 'stock'));

// Seleccionar vista
$vista = $accion;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Control de Inventario | AVS</title>

    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

    <header class="header">
        <div class="header-content">

            <a href="index.php" class="brand">
                <span class="brand-icon">AV</span>

                <div>
                    <strong>INVENTARIO</strong>
                    <small>CONTROL DE PRODUCTOS</small>
                </div>
            </a>

            
<nav class="navigation">

    <a href="index.php"
       class="<?= $accion === 'listar' ? 'active' : '' ?>">
        Productos
    </a>

    <a href="index.php?accion=insertar"
       class="<?= $accion === 'insertar' ? 'active' : '' ?>">
        Nuevo producto
    </a>

    <a href="perfil.php">
        Mi perfil
    </a>

    <div class="user-session">

        <?php
        $fotoUsuario = basename(
            (string) ($_SESSION['usuario']['foto_u'] ?? '')
        );

        $rutaFotoUsuario = __DIR__
            . '/uploads/perfiles/'
            . $fotoUsuario;
        ?>

        <?php if (
            $fotoUsuario !== '' &&
            is_file($rutaFotoUsuario)
        ): ?>

            <img
                src="uploads/perfiles/<?= htmlspecialchars($fotoUsuario, ENT_QUOTES, 'UTF-8') ?>"
                alt="Foto de perfil"
                class="user-avatar"
            >

        <?php else: ?>

            <span class="user-avatar user-avatar-default">
                <?= htmlspecialchars(
                    strtoupper(substr($_SESSION['usuario']['clave_u'], 0, 1)),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </span>

        <?php endif; ?>

        <span class="user-email">
            <?= htmlspecialchars(
                $_SESSION['usuario']['clave_u'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </span>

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

    </div>

</nav>


        </div>
    </header>

    <main class="container">

        <section class="welcome">
            <div>
                <span class="eyebrow">SISTEMA DE GESTION</span>
                <h1>Panel de inventario</h1>

                <p>
                    Administra tus productos, categorias y existencias
                    desde un solo lugar.
                </p>
            </div>
        </section>

        <?php if ($mensaje): ?>

            <div class="alert <?= htmlspecialchars($mensaje['tipo'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($mensaje['texto'], ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <section class="statistics">

            <article class="stat-card">
                <span class="stat-label">Productos registrados</span>
                <strong><?= $totalProductos ?></strong>
                <span class="stat-description">Total de productos</span>
            </article>

            <article class="stat-card">
                <span class="stat-label">Categorias disponibles</span>
                <strong><?= $totalCategorias ?></strong>
                <span class="stat-description">Tipos de productos</span>
            </article>

            <article class="stat-card">
                <span class="stat-label">Existencias totales</span>
                <strong><?= $totalStock ?></strong>
                <span class="stat-description">Unidades en inventario</span>
            </article>

        </section>

        <section class="content-card">

            <?php
            require __DIR__ . '/views/productos/' . $vista . '.php';
            ?>

        </section>

        <footer class="footer">
            <p>AVS_03_04_01 | Sistema de gestion de productos</p>
            <p>Desarrollado con PHP, MySQL, HTML y CSS</p>
        </footer>

    </main>

</body>
</html>
