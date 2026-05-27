<?php

// Configuración local con XAMPP.
$servidor = 'localhost';
$usuario = 'root';
$password = '';
$base_datos = 'tincopa_sergio';

// Para InfinityFree, reemplazar por los datos reales del panel:
// $servidor = 'sqlXXX.infinityfree.com';
// $usuario = 'if0_XXXX';
// $password = 'password_del_panel';
// $base_datos = 'if0_XXXX_nombrebd';

$conexion_db = mysqli_connect($servidor, $usuario, $password, $base_datos);

if (!$conexion_db) {
    die('Error de conexion a la base de datos');
}

mysqli_set_charset($conexion_db, 'utf8mb4');
