
<?php

class RegistroController
{
    private Usuario $modelo;

    public function __construct(Usuario $modelo)
    {
        $this->modelo = $modelo;
    }

    // Validar y registrar una nueva cuenta.
    public function registrar(
        string $clave,
        string $correo,
        string $contrasena,
        string $confirmacion
    ): int {

        $clave = trim($clave);
        $correo = strtolower(trim($correo));

        // Validar la clave del usuario.
        if (!preg_match('/^[A-Za-z0-9._-]{4,30}$/D', $clave)) {
            throw new RuntimeException(
                'La clave debe tener entre 4 y 30 caracteres. Utiliza letras, numeros, puntos, guiones o guion bajo.'
            );
        }

        // Validar el correo electronico.
        if (
            strlen($correo) > 254 ||
            !filter_var($correo, FILTER_VALIDATE_EMAIL)
        ) {
            throw new RuntimeException(
                'Ingresa un correo electronico valido.'
            );
        }

        // Validar la contrasena.
        if (strlen($contrasena) < 8) {
            throw new RuntimeException(
                'La contrasena debe tener al menos 8 caracteres.'
            );
        }

        if (strlen($contrasena) > 72) {
            throw new RuntimeException(
                'La contrasena no debe superar los 72 bytes.'
            );
        }

        // Confirmar que las contrasenas coincidan.
        if ($contrasena !== $confirmacion) {
            throw new RuntimeException(
                'Las contrasenas no coinciden.'
            );
        }

        // Comprobar que el correo no este registrado.
        if ($this->modelo->buscarPorCorreo($correo)) {
            throw new RuntimeException(
                'Este correo electronico ya esta registrado.'
            );
        }

        // Comprobar que la clave no este ocupada.
        if ($this->modelo->existeClave($clave)) {
            throw new RuntimeException(
                'Esta clave de usuario ya esta ocupada.'
            );
        }

        // Proteger la contrasena antes de almacenarla.
        $hash = password_hash(
            $contrasena,
            PASSWORD_DEFAULT
        );

        if ($hash === false) {
            throw new RuntimeException(
                'No fue posible proteger la contrasena.'
            );
        }

        // Guardar el nuevo usuario.
        return $this->modelo->registrar(
            $clave,
            $correo,
            $hash
        );
    }
}
