<?php
$host = 'localhost';
$usuario = 'root'; // Cambia esto si tienes otro usuario
$contraseña = '';
$base_de_datos = 'ecommerce';

$conexion = new mysqli($host, $usuario, $contraseña, $base_de_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
    echo ("Error de conexión: " . $conexion->connect_error);

}
?>
