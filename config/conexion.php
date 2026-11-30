
<?php

// Configuracion de la conexion a MySQL

$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "avs_03_04_01";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conexion = new mysqli(
        $servidor,
        $usuario,
        $password,
        $base_datos
    );

    $conexion->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    exit("Error: No fue posible conectar con la base de datos.");

}
