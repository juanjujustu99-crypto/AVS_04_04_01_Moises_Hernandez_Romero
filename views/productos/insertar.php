<?php
require_once __DIR__ . '/../../config/seguridad.php';
requerirPerfil(1);
?>
<div class="section-heading">

    <div>
        <h2>Registrar nuevo producto</h2>
        <p>Completa la informacion para agregar un producto al inventario.</p>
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
        value="insertar"
    >

    <div class="form-grid">

        <!-- Nombre del producto -->
        <div class="form-group">

            <label for="nombre">Nombre del producto *</label>

            <input
                type="text"
                id="nombre"
                name="nombre"
                maxlength="30"
                placeholder="Ej. Laptop Lenovo"
                required
            >

            <span class="form-help">
                Maximo 30 caracteres.
            </span>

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
                placeholder="Ej. 12500.00"
                required
            >

            <span class="form-help">
                Ingresa el precio del producto.
            </span>

        </div>

        <!-- Existencias -->
        <div class="form-group">

            <label for="stock">Cantidad en stock *</label>

            <input
                type="number"
                id="stock"
                name="stock"
                min="0"
                step="1"
                placeholder="Ej. 15"
                required
            >

            <span class="form-help">
                Numero entero de unidades disponibles.
            </span>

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

                <?php foreach ($categorias??[] as $categoria): ?>

                    <option value="<?= (int) $categoria['id_categoria'] ?>">

                        <?= htmlspecialchars(
                            $categoria['descripcion'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- Fotografia -->
        <div class="form-group full-width">

            <label for="foto">Fotografia del producto *</label>

            <input
                type="file"
                id="foto"
                name="foto"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                required
            >

            <span class="form-help">
                Formatos permitidos: JPG, PNG y WEBP. Maximo 2 MB.
            </span>

        </div>

    </div>

    <!-- Botones -->
    <div class="form-actions">

        <button type="submit" class="btn btn-primary">
            Registrar producto
        </button>

        <a href="index.php" class="btn btn-secondary">
            Cancelar
        </a>

    </div>

</form>
