<?php
session_start();
include 'conexion.php';
include 'header.php';

// Obtener el ID de la orden de PayPal
if (isset($_GET['paymentId'])) {
    $paymentId = $_GET['paymentId'];

    // Aquí puedes manejar la confirmación del pago y actualizar tu base de datos, por ejemplo, guardar el ID del pago.
    echo "<h1>Gracias por tu compra</h1>";
    echo "<p>El ID de tu pago es: " . $paymentId . "</p>";
} else {
    echo "<h1>El pago no fue completado correctamente.</h1>";
}
?>
