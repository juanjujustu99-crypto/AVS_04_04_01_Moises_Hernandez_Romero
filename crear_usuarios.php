
<?php

require_once __DIR__ . '/config/conexion.php';

$usuarios = [
    [
        'clave' => 'ADMIN001',
        'correo' => 'admin@avs.local',
        'contrasena' => 'AdminAVS2026!',
        'perfil' => 1
    ],
    [
        'clave' => 'USER001',
        'correo' => 'usuario@avs.local',
        'contrasena' => 'UsuarioAVS2026!',
        'perfil' => 2
    ]
];

foreach ($usuarios as $datos) {

    // Comprobar si el correo ya existe
    $buscar = $conexion->prepare(
        "SELECT id_u FROM usuarios WHERE correo_u = ?"
    );

    $buscar->bind_param("s", $datos['correo']);
    $buscar->execute();

    $resultado = $buscar->get_result();

    if ($resultado->num_rows > 0) {
        echo "Ya existe: " . htmlspecialchars($datos['correo']) . "<br>";
        $buscar->close();
        continue;
    }

    $buscar->close();

    // Generar hash de la contrasena
    $hash = password_hash(
        $datos['contrasena'],
        PASSWORD_DEFAULT
    );

    // Registrar usuario
    $insertar = $conexion->prepare(
        "INSERT INTO usuarios
        (clave_u, correo_u, contra_u, perfil_id)
        VALUES (?, ?, ?, ?)"
    );

    $insertar->bind_param(
        "sssi",
        $datos['clave'],
        $datos['correo'],
        $hash,
        $datos['perfil']
    );

    $insertar->execute();
    $insertar->close();

    echo "Usuario creado: "
        . htmlspecialchars($datos['correo'])
        . "<br>";
}

echo "<br>Proceso terminado.";
