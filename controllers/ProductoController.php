
<?php

class ProductoController
{
    private Producto $modelo;
    private string $directorioUploads;

    // Recibir el modelo y la ruta de las fotografias
    public function __construct(
        Producto $modelo,
        string $directorioUploads
    ) {
        $this->modelo = $modelo;
        $this->directorioUploads = $directorioUploads;
    }

    // Procesar las solicitudes enviadas mediante formularios
    public function procesarSolicitud(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {

            // Verificar el token de seguridad
            if (
                !isset($_SESSION['csrf_token'], $_POST['csrf_token']) ||
                !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
            ) {
                throw new RuntimeException(
                    'La solicitud no es valida. Recarga la pagina.'
                );
            }

            $accion = $_POST['accion'] ?? '';

            switch ($accion) {

                case 'insertar':
                    $this->registrarProducto();
                    break;

                case 'actualizar':
                    $this->actualizarProducto();
                    break;

                case 'eliminar':
                    $this->eliminarProducto();
                    break;

                default:
                    throw new RuntimeException(
                        'La accion solicitada no es valida.'
                    );
            }

        } catch (RuntimeException $e) {

            $this->redirigir($e->getMessage(), 'error');

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $this->redirigir(
                'Ocurrio un error al procesar la operacion.',
                'error'
            );
        }
    }

    // Validar los datos recibidos del formulario
    private function validarDatos(): array
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $precioTexto = $_POST['precio'] ?? '';
        $stockTexto = $_POST['stock'] ?? '';
        $categoriaTexto = $_POST['categoria_id'] ?? '';

        if ($nombre === '' || mb_strlen($nombre) > 30) {
            throw new RuntimeException(
                'El nombre es obligatorio y debe tener maximo 30 caracteres.'
            );
        }

        if (
            !is_numeric($precioTexto) ||
            (float) $precioTexto < 0
        ) {
            throw new RuntimeException(
                'Ingresa un precio valido y no negativo.'
            );
        }

        $stock = filter_var($stockTexto, FILTER_VALIDATE_INT);

        if ($stock === false || $stock < 0) {
            throw new RuntimeException(
                'El stock debe ser un numero entero no negativo.'
            );
        }

        $categoriaId = filter_var(
            $categoriaTexto,
            FILTER_VALIDATE_INT
        );

        if ($categoriaId === false || $categoriaId <= 0) {
            throw new RuntimeException(
                'Selecciona una categoria valida.'
            );
        }

        return [
            'nombre' => $nombre,
            'precio' => (float) $precioTexto,
            'stock' => $stock,
            'categoria_id' => $categoriaId
        ];
    }

    // Registrar un nuevo producto
    private function registrarProducto(): void
    {
        $datos = $this->validarDatos();

        // La fotografia es obligatoria al insertar
        $foto = $this->guardarFoto(false);

        try {

            $this->modelo->insertar(
                $datos['nombre'],
                $datos['precio'],
                $datos['stock'],
                $foto,
                $datos['categoria_id']
            );

        } catch (Throwable $e) {

            // Eliminar la fotografia si falla el registro
            $this->eliminarArchivo($foto);

            throw $e;
        }

        $this->redirigir(
            'Producto registrado correctamente.',
            'success'
        );
    }

    // Actualizar un producto existente
    private function actualizarProducto(): void
    {
        $id = filter_var(
            $_POST['id_producto'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id <= 0) {
            throw new RuntimeException(
                'El identificador del producto no es valido.'
            );
        }

        $producto = $this->modelo->obtenerPorId($id);

        if (!$producto) {
            throw new RuntimeException(
                'El producto seleccionado no existe.'
            );
        }

        $datos = $this->validarDatos();

        // La fotografia nueva es opcional al actualizar
        $nuevaFoto = $this->guardarFoto(true);

        $fotoFinal = $nuevaFoto ?? $producto['foto_p'];

        try {

            $this->modelo->actualizar(
                $id,
                $datos['nombre'],
                $datos['precio'],
                $datos['stock'],
                $fotoFinal,
                $datos['categoria_id']
            );

        } catch (Throwable $e) {

            if ($nuevaFoto !== null) {
                $this->eliminarArchivo($nuevaFoto);
            }

            throw $e;
        }

        // Eliminar la fotografia anterior si se reemplazo
        if ($nuevaFoto !== null) {
            $this->eliminarArchivo($producto['foto_p']);
        }

        $this->redirigir(
            'Producto actualizado correctamente.',
            'success'
        );
    }

    // Eliminar un producto
    private function eliminarProducto(): void
    {
        $id = filter_var(
            $_POST['id_producto'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id <= 0) {
            throw new RuntimeException(
                'El identificador del producto no es valido.'
            );
        }

        $producto = $this->modelo->obtenerPorId($id);

        if (!$producto) {
            throw new RuntimeException(
                'El producto que intentas eliminar no existe.'
            );
        }

        $eliminado = $this->modelo->eliminar($id);

        if (!$eliminado) {
            throw new RuntimeException(
                'No fue posible eliminar el producto.'
            );
        }

        // Eliminar tambien su fotografia
        $this->eliminarArchivo($producto['foto_p']);

        $this->redirigir(
            'Producto eliminado correctamente.',
            'success'
        );
    }

    // Validar y guardar una fotografia
    private function guardarFoto(bool $opcional): ?string
    {
        if (
            !isset($_FILES['foto']) ||
            $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            if ($opcional) {
                return null;
            }

            throw new RuntimeException(
                'Debes seleccionar una fotografia del producto.'
            );
        }

        $archivo = $_FILES['foto'];

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'Ocurrio un error al cargar la fotografia.'
            );
        }

        // Limitar el tamano a 2 MB
        if ($archivo['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException(
                'La fotografia no debe superar los 2 MB.'
            );
        }

        // Comprobar el tipo real del archivo
        $informacion = getimagesize($archivo['tmp_name']);

        if ($informacion === false) {
            throw new RuntimeException(
                'El archivo seleccionado no es una imagen valida.'
            );
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($archivo['tmp_name']);

        $tiposPermitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($tiposPermitidos[$tipo])) {
            throw new RuntimeException(
                'Solo se permiten imagenes JPG, PNG o WEBP.'
            );
        }

        // Crear la carpeta si no existe
        if (
            !is_dir($this->directorioUploads) &&
            !mkdir($this->directorioUploads, 0755, true) &&
            !is_dir($this->directorioUploads)
        ) {
            throw new RuntimeException(
                'No fue posible preparar la carpeta de imagenes.'
            );
        }

        if (!is_writable($this->directorioUploads)) {
            throw new RuntimeException(
                'La carpeta de imagenes no permite guardar archivos.'
            );
        }

        // Generar un nombre unico para evitar sobrescrituras
        $nombreArchivo = bin2hex(random_bytes(16))
            . '.'
            . $tiposPermitidos[$tipo];

        $destino = $this->directorioUploads
            . DIRECTORY_SEPARATOR
            . $nombreArchivo;

        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            throw new RuntimeException(
                'No fue posible guardar la fotografia.'
            );
        }

        return $nombreArchivo;
    }

    // Eliminar un archivo de imagen
    private function eliminarArchivo(string $nombreArchivo): void
    {
        $nombreArchivo = basename($nombreArchivo);

        $ruta = $this->directorioUploads
            . DIRECTORY_SEPARATOR
            . $nombreArchivo;

        if (is_file($ruta)) {
            unlink($ruta);
        }
    }

    // Redirigir y mostrar un mensaje al usuario
    private function redirigir(
        string $mensaje,
        string $tipo
    ): never {
        $_SESSION['mensaje'] = [
            'texto' => $mensaje,
            'tipo' => $tipo
        ];

        header('Location: index.php');
        exit;
    }
}
