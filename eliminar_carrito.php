<?php
session_start();
include 'conexion.php';
include 'header.php'; //; 
if (isset($_POST['id_producto'])) {
    $id_producto = $_POST['id_producto'];
    
    // Eliminar producto del carrito
    if (isset($_SESSION['carrito'][$id_producto])) {
        unset($_SESSION['carrito'][$id_producto]);
    }
}

// Redirigir de vuelta al carrito
header('Location: carrito.php');
exit;
