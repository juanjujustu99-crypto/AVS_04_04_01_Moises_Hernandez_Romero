
<?php

class LoginController
{
    private Usuario $modelo;

    public function __construct(Usuario $modelo)
    {
        $this->modelo = $modelo;
    }

    public function autenticar(
        string $correo,
        string $contrasena
    ): bool {

        $usuario = $this->modelo->buscarPorCorreo($correo);

        if (!$usuario) {
            return false;
        }

        // Verificar contrasena cifrada
        if (!password_verify($contrasena, $usuario['contra_u'])) {
            return false;
        }

        // Evitar reutilizacion del identificador de sesion
        session_regenerate_id(true);

        // Guardar solamente los datos necesarios
        $_SESSION['usuario'] = [
            'id_u' => (int) $usuario['id_u'],
            'clave_u' => $usuario['clave_u'],
            'correo_u' => $usuario['correo_u'],
            'perfil_id' => (int) $usuario['perfil_id'],
            'perfil' => $usuario['perfil'],
            'foto_u' => $usuario['foto_u']
        ];

        // Renovar token de seguridad
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return true;
    }
}
