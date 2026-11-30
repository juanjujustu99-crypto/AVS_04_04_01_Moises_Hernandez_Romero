
<?php

class UsuarioController
{
    public function actualizarFoto(
        Usuario $modelo,
        array $usuario,
        ?array $archivo,
        string $directorio
    ): string {

        if (
            !$archivo ||
            !isset($archivo['error']) ||
            $archivo['error'] === UPLOAD_ERR_NO_FILE
        ) {
            throw new RuntimeException(
                'Selecciona una fotografia.'
            );
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'Ocurrio un error al cargar la imagen.'
            );
        }

        // Limitar imagen a 2 MB
        if ($archivo['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException(
                'La imagen no debe superar los 2 MB.'
            );
        }

        // Validar que sea una imagen real
        if (getimagesize($archivo['tmp_name']) === false) {
            throw new RuntimeException(
                'El archivo seleccionado no es una imagen.'
            );
        }

        // Validar tipo MIME
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($archivo['tmp_name']);

        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($permitidos[$tipo])) {
            throw new RuntimeException(
                'Solo se permiten imagenes JPG, PNG o WEBP.'
            );
        }

        // Crear directorio cuando sea necesario
        if (!is_dir($directorio)) {

            if (!mkdir($directorio, 0755, true) && !is_dir($directorio)) {
                throw new RuntimeException(
                    'No fue posible crear la carpeta de perfiles.'
                );
            }
        }

        if (!is_writable($directorio)) {
            throw new RuntimeException(
                'La carpeta de perfiles no tiene permisos de escritura.'
            );
        }

        // Generar nombre unico
        $nombreFoto = bin2hex(random_bytes(16))
            . '.'
            . $permitidos[$tipo];

        $destino = $directorio
            . DIRECTORY_SEPARATOR
            . $nombreFoto;

        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            throw new RuntimeException(
                'No fue posible guardar la fotografia.'
            );
        }

        try {

            // Actualizar fotografia en MySQL
            $actualizado = $modelo->actualizarFoto(
                (int) $usuario['id_u'],
                $nombreFoto
            );

            if (!$actualizado) {
                throw new RuntimeException(
                    'No fue posible actualizar el perfil.'
                );
            }

        } catch (Throwable $e) {

            if (is_file($destino)) {
                unlink($destino);
            }

            throw $e;
        }

        // Eliminar fotografia anterior
        $anterior = basename(
            (string) ($usuario['foto_u'] ?? '')
        );

        if ($anterior !== '') {

            $rutaAnterior = $directorio
                . DIRECTORY_SEPARATOR
                . $anterior;

            if (is_file($rutaAnterior)) {
                unlink($rutaAnterior);
            }
        }

        return $nombreFoto;
    }
}
