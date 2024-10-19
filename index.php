<?php
session_start();
include 'conexion.php';
include 'header.php';

// Obtener productos de la base de datos
$query = "SELECT * FROM productos";
$result = $conexion->query($query);
?>


<!-- end: bam_announcement_container -->

<div class="container" style="padding-top: 20px;">
    <div class="row">
        <!-- Contenido principal -->
        <div class="col-lg-9">
            <div class="content-area">
                <h2 class="mb-4">Productos Disponibles</h2>
                <div class="row g-4 product-list">
                    <!-- Aquí van los productos -->
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($producto = $result->fetch_assoc()): ?>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="image-container">
                                        <img class="card-img-top"
                                            onerror="this.src='https://coffective.com/wp-content/uploads/2018/06/default-featured-image.png.jpg'"
                                            src="<?php echo htmlspecialchars($producto['imagen']); ?>"
                                            alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                        <?php
                                        // Eliminar etiquetas HTML y obtener los primeros 100 caracteres
                                        $descripcion_corta = strip_tags($producto['descripcion']);
                                        // Acortar el texto a un límite de caracteres
                                        if (strlen($descripcion_corta) > 100) {
                                            $descripcion_corta = substr($descripcion_corta, 0, 100) . '...';
                                        }
                                        ?>
                                        <p class="card-text"><?php echo $descripcion_corta; ?></p>

                                        <!-- Mostrar "GRATIS" si el precio es 0, de lo contrario mostrar el precio formateado -->
                                        <p class="price h6">
                                            <?php if ($producto['precio'] == 0): ?>
                                                <span class="badge bg-success">GRATIS</span>
                                            <?php else: ?>
                                                $<?php echo number_format($producto['precio'], 2); ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="card-footer d-flex justify-content-between">
                                        <button class="btn btn-primary add-to-cart" data-id="<?php echo $producto['id']; ?>" data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>" data-precio="<?php echo $producto['precio']; ?>">Agregar al Carrito</button>
                                        <a href="producto.php?id=<?php echo $producto['id']; ?>" class="btn btn-secondary">Ver Producto</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted">No hay productos disponibles.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-3">
            <?php include 'sidebar.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>

<script>
    // Función para obtener el carrito desde localStorage
    function getCart() {
        let cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : [];
    }

    // Función para guardar el carrito en localStorage
    function saveCart(cart) {
        localStorage.setItem('cart', JSON.stringify(cart));
    }

    // Función para agregar producto al carrito
    function addToCart(id, nombre, precio) {
        let cart = getCart();

        // Verificar si el producto ya está en el carrito
        let productIndex = cart.findIndex(item => item.id === id);

        if (productIndex !== -1) {
            // Si el producto ya está en el carrito, aumentar la cantidad
            cart[productIndex].cantidad += 1;
        } else {
            // Si el producto no está en el carrito, agregarlo
            cart.push({
                id: id,
                nombre: nombre,
                precio: precio,
                cantidad: 1
            });
        }

        // Guardar el carrito actualizado en localStorage
        saveCart(cart);
        alert('Producto añadido al carrito');
    }

    // Asignar evento a los botones de "Agregar al Carrito"
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            let nombre = this.getAttribute('data-nombre');
            let precio = parseFloat(this.getAttribute('data-precio'));
            addToCart(id, nombre, precio);
        });
    });
</script>

<style>
    .image-container {
        position: relative;
        width: 100%;
        /* Ocupa todo el ancho del contenedor */
        padding-top: 56.25%;
        /* Proporción 16:9 (9 / 16 * 100 = 56.25) */
        overflow: hidden;
        /* Para ocultar el desbordamiento de la imagen */
    }

    .image-container img {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        /* Hace que la imagen ocupe todo el ancho */
        height: auto;
        /* Mantiene la proporción de la imagen */
        transform: translate(-50%, -50%);
        /* Centra la imagen dentro del contenedor */
    }
</style>