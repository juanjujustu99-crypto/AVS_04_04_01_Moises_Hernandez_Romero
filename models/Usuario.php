
<?php

class Usuario
{
    private mysqli $conexion;

    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    // Buscar usuario por correo electronico
    public function buscarPorCorreo(string $correo): ?array
    {
        $sql = "SELECT
                    u.id_u,
                    u.clave_u,
                    u.correo_u,
                    u.contra_u,
                    u.perfil_id,
                    u.foto_u,
                    p.descripcion AS perfil
                FROM usuarios u
                INNER JOIN perfil p
                    ON u.perfil_id = p.id_perfil
                WHERE u.correo_u = ?
                LIMIT 1";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bind_param("s", $correo);
        $consulta->execute();

        $resultado = $consulta->get_result();
        $usuario = $resultado->fetch_assoc();

        $consulta->close();

        return $usuario ?: null;
    }

    // Actualizar fotografia de perfil
    public function actualizarFoto(
        int $id,
        string $foto
    ): bool {

        $sql = "UPDATE usuarios
                SET foto_u = ?
                WHERE id_u = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bind_param("si", $foto, $id);
        $consulta->execute();

        $resultado = $consulta->affected_rows >= 0;

        $consulta->close();

        return $resultado;
    }
}
