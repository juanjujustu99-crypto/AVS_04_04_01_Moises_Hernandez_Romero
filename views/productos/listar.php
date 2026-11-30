<?php
require_once __DIR__ . '/../../config/seguridad.php';
requerirPerfil(1);
?>
<div class="section-heading">

    <div>
        <h2>Inventario de productos</h2>
        <p>Consulta y administra los productos registrados.</p>
    </div>

    <a href="index.php?accion=insertar" class="btn btn-primary">
        + Agregar producto
    </a>

</div>

<?php if (empty($productos)): ?>

    <div class="empty-state">

        <h3>Tu inventario esta vacio</h3>

        <p>
            Todavia no hay productos registrados.
            Comienza agregando tu primer producto.
        </p>

        <a href="index.php?accion=insertar" class="btn btn-primary">
            Registrar primer producto
        </a>

    </div>

<?php else: ?>

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>Fotografia</th>
                    <th>Producto</th>
                    <th>Categoria</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($productos as $producto): ?>

                    <tr>

                        <td>
                            <?php
                            $rutaFoto = 'uploads/' . basename($producto['foto_p']);
                            ?>

                            <?php if (is_file(__DIR__ . '/../../uploads/' . basename($producto['foto_p']))): ?>

                                <img
                                    src="<?= htmlspecialchars($rutaFoto, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="Fotografia del producto"
                                    class="product-image"
                                >

                            <?php else: ?>

                                <span>Sin imagen</span>

                            <?php endif; ?>
                        </td>

                        <td>
                            <span class="product-name">
                                <?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <br>

                            <small>
                                ID: <?= (int) $producto['id_producto'] ?>
                            </small>
                        </td>

                        <td>
                            <?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td class="price">
                            $<?= number_format((float) $producto['precio'], 2) ?>
                        </td>

                        <td>
                            <span class="stock">
                                <?= (int) $producto['stock'] ?>
                            </span>
                        </td>

                        <td>

                            <div class="actions">

                                <a
                                    href="index.php?accion=actualizar&id=<?= (int) $producto['id_producto'] ?>"
                                    class="btn btn-edit"
                                >
                                    Editar
                                </a>

                                <form
                                    action="index.php"
                                    method="POST"
                                    onsubmit="return confirm('¿Estas seguro de eliminar este producto?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($csrfToken??'', ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="accion"
                                        value="eliminar"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_producto"
                                        value="<?= (int) $producto['id_producto'] ?>"
                                    >

                                    <button type="submit" class="btn btn-danger">
                                        Eliminar
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php endif; ?>
