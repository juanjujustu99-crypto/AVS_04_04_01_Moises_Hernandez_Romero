<?php
require_once __DIR__ . '/../../config/seguridad.php';
requerirPerfil(1);
?>s
<?php

// Recuperar la fotografia actual del producto
$fotoActual = basename(
    (string) ($productoEditar['foto_p'] ?? '')
);

$existeFoto = $fotoActual !== '' &&
    is_file(__DIR__ . '/../../uploads/' . $fotoActual);

?>

<div class="section-heading">

    <div>
        <h2>Actualizar producto</h2>
        <p>Modifica la informacion del producto seleccionado.</p>
    </div>

    <a href="index.php" class="btn btn-secondary">
        Volver al inventario
    </a>

</div>

<form
    action="index.php"
    method="POST"
    enctype="multipart/form-data"
>

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <input
        type="hidden"
        name="accion"
        value="actualizar"
    >

    <input
        type="hidden"
        name="id_producto"
        value="<?= (int) $productoEditar['id_producto'] ?>"
    >

    <div class="form-grid">

        <!-- Nombre -->
        <div class="form-group">

            <label for="nombre">Nombre del producto *</label>

            <input
                type="text"
                id="nombre"
                name="nombre"
                maxlength="30"
                value="<?= htmlspecialchars($productoEditar['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

        </div>

        <!-- Precio -->
        <div class="form-group">

            <label for="precio">Precio *</label>

            <input
                type="number"
                id="precio"
                name="precio"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars((string) $productoEditar['precio'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

        </div>

        <!-- Stock -->
        <div class="form-group">

            <label for="stock">Cantidad en stock *</label>

            <input
                type="number"
                id="stock"
                name="stock"
                min="0"
                step="1"
                value="<?= (int) $productoEditar['stock'] ?>"
                required
            >

        </div>

        <!-- Categoria -->
        <div class="form-group">

            <label for="categoria_id">Categoria *</label>

            <select
                id="categoria_id"
                name="categoria_id"
                required
            >

                <option value="">Selecciona una categoria</option>

                <?php foreach (($categorias ?? []) as $categoria): ?>

                    <option
                        value="<?= (int) $categoria['id_categoria'] ?>"
                        <?= (int) $categoria['id_categoria'] === (int) $productoEditar['categoria_id'] ? 'selected' : '' ?>
                    >

                        <?= htmlspecialchars(
                            $categoria['descripcion'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- Fotografia actual -->
        <div class="form-group full-width">

            <label>Fotografia actual</label>

            <?php if ($existeFoto): ?>

                <img
                    src="uploads/<?= htmlspecialchars($fotoActual, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Fotografia actual del producto"
                    class="product-image"
                    style="width: 120px; height: 120px;"
                >

            <?php else: ?>

                <p class="form-help">
                    No hay una fotografia disponible.
                </p>

            <?php endif; ?>

        </div>

        <!-- Nueva fotografia -->
        <div class="form-group full-width">

            <label for="foto">Cambiar fotografia</label>

            <input
                type="file"
                id="foto"
                name="foto"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <span class="form-help">
                Este campo es opcional. Si no seleccionas otra imagen,
                se conservara la fotografia actual.
                Formatos JPG, PNG y WEBP. Maximo 2 MB.
            </span>

        </div>

    </div>

    <!-- Botones -->
    <div class="form-actions">

        <button type="submit" class="btn btn-primary">
            Guardar cambios
        </button>

        <a href="index.php" class="btn btn-secondary">
            Cancelar
        </a>

    </div>

</form>
