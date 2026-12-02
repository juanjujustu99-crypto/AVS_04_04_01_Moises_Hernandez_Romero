
<?php

// Cargar las credenciales privadas de la aplicacion.
$rutaCredenciales = __DIR__ . '/credenciales.php';

if (!is_file($rutaCredenciales)) {
    error_log('No existe el archivo config/credenciales.php.');

    http_response_code(500);
    exit('La configuracion de la base de datos no esta disponible.');
}

$credenciales = require $rutaCredenciales;

// Verificar que esten definidos todos los datos necesarios.
$camposRequeridos = [
    'host',
    'usuario',
    'password',
    'base_datos'
];

foreach ($camposRequeridos as $campo) {
    if (!array_key_exists($campo, $credenciales)) {
        error_log('Falta una credencial de base de datos.');
        http_response_code(500);
        exit('La configuracion de la base de datos es incorrecta.');
    }
}

// Configurar errores de MySQLi.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conexion = new mysqli(
        $credenciales['host'],
        $credenciales['usuario'],
        $credenciales['password'],
        $credenciales['base_datos']
    );

    $conexion->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {

    error_log('Error de conexion MySQL: ' . $e->getMessage());

    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');

}
