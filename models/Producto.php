
<?php

class Producto
{
    private mysqli $conexion;

    // Recibir la conexion con la base de datos
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    // Consultar todos los productos
    public function listar(): array
    {
        $sql = "SELECT
                    p.id_producto,
                    p.nombre,
                    p.precio,
                    p.stock,
                    p.foto_p,
                    p.categoria_id,
                    c.descripcion AS categoria
                FROM productos p
                INNER JOIN categorias c
                ON p.categoria_id = c.id_categoria
                ORDER BY p.id_producto DESC";

        $resultado = $this->conexion->query($sql);

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Consultar las categorias disponibles
    public function obtenerCategorias(): array
    {
        $sql = "SELECT id_categoria, descripcion
                FROM categorias
                ORDER BY descripcion";

        $resultado = $this->conexion->query($sql);

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Buscar un producto por su identificador
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT
                    p.id_producto,
                    p.nombre,
                    p.precio,
                    p.stock,
                    p.foto_p,
                    p.categoria_id,
                    c.descripcion AS categoria
                FROM productos p
                INNER JOIN categorias c
                ON p.categoria_id = c.id_categoria
                WHERE p.id_producto = ?";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param("i", $id);
        $consulta->execute();

        $resultado = $consulta->get_result();
        $producto = $resultado->fetch_assoc();

        $consulta->close();

        return $producto ?: null;
    }

    // Registrar un nuevo producto
    public function insertar(
        string $nombre,
        float $precio,
        int $stock,
        string $foto,
        int $categoriaId
    ): int
    {
        $sql = "INSERT INTO productos
                (nombre, precio, stock, foto_p, categoria_id)
                VALUES (?, ?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bind_param(
            "sdisi",
            $nombre,
            $precio,
            $stock,
            $foto,
            $categoriaId
        );

        $consulta->execute();

        $id = $this->conexion->insert_id;

        $consulta->close();

        return $id;
    }

    // Actualizar los datos de un producto
    public function actualizar(
        int $id,
        string $nombre,
        float $precio,
        int $stock,
        string $foto,
        int $categoriaId
    ): bool
    {
        $sql = "UPDATE productos
                SET nombre = ?,
                    precio = ?,
                    stock = ?,
                    foto_p = ?,
                    categoria_id = ?
                WHERE id_producto = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bind_param(
            "sdisii",
            $nombre,
            $precio,
            $stock,
            $foto,
            $categoriaId,
            $id
        );

        $consulta->execute();

        $consulta->close();

        return true;
    }

    // Eliminar un producto
    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM productos
                WHERE id_producto = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bind_param("i", $id);
        $consulta->execute();

        $eliminado = $consulta->affected_rows > 0;

        $consulta->close();

        return $eliminado;
    }
}
