<?php
session_start();
include 'conexion.php';
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Carrito de Compras</h1>
            <nav>
                <a href="index.php">Volver a la Tienda</a>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <h2>Tu Carrito</h2>
        <table id="cart-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <!-- Aquí se llenará el contenido dinámicamente con JavaScript -->
            </tbody>
        </table>
        <h3 id="total-amount">Total: $0.00</h3>
        <button id="proceed-to-pay">Proceder a Pagar</button>
<!-- Incluye el script de PayPal -->
<script src="https://www.paypal.com/sdk/js?client-id=ATJgCxSU7KcU5Esd_eR4bFuEGpwdR3_6-upWrfn53rJlgXWBvqMCg1MdKuh79-umXI4R73Vk_Ch9Zlj4&currency=USD"></script>
<div id="paypal-button-container"></div>

        <p id="empty-cart-message" style="display:none;">Tu carrito está vacío.</p>
    </div>

    <script>
    function renderCart() {
        const cart = getCart();
        const cartTableBody = document.querySelector('#cart-table tbody');
        const totalAmount = document.getElementById('total-amount');
        const emptyCartMessage = document.getElementById('empty-cart-message');
        let total = 0;

        cartTableBody.innerHTML = ''; // Limpiar contenido previo

        if (cart.length === 0) {
            emptyCartMessage.style.display = 'block';
            totalAmount.style.display = 'none';
            document.getElementById('proceed-to-pay').style.display = 'none';
            return;
        }

        emptyCartMessage.style.display = 'none';
        totalAmount.style.display = 'block';
        document.getElementById('proceed-to-pay').style.display = 'block';

        cart.forEach(product => {
            const subtotal = product.precio * product.cantidad;
            total += subtotal;

            // Si el precio es 0, mostrar el botón de descarga
            let actionButton;
            if (product.precio == 0 && product.archivo) {
                actionButton = `<a href="descargar.php?archivo=${product.archivo}" class="download-btn">Descargar</a>`;
            } else {
                actionButton = `<button onclick="removeFromCart(${product.id})">Eliminar</button>`;
            }

            const row = `
                <tr>
                    <td>${product.nombre}</td>
                    <td>$${product.precio.toFixed(2)}</td>
                    <td>${product.cantidad}</td>
                    <td>$${subtotal.toFixed(2)}</td>
                    <td>${actionButton}</td>
                </tr>
            `;

            cartTableBody.innerHTML += row;
        });

        totalAmount.textContent = `Total: $${total.toFixed(2)}`;
    }
</script>


</body>
</html>
