<?php 
session_start();
include 'conexion.php';
include 'header.php';

// Verificar si se ha pasado un ID de producto
if (isset($_GET['id'])) {
    $id_producto = $_GET['id'];

    // Obtener los detalles del producto desde la base de datos, incluyendo la fecha de subida y el nombre del usuario
    $query = "
        SELECT p.*, u.nombre AS nombre_usuario
        FROM productos p
        JOIN usuarios u ON p.usuario_id = u.id
        WHERE p.id = $id_producto
    ";
    $result = $conexion->query($query);

    if ($result->num_rows > 0) {
        $producto = $result->fetch_assoc();
    } else {
        echo "<p class='text-danger'>Producto no encontrado.</p>";
        include 'footer.php';
        exit();
    }
} else {
    echo "<p class='text-danger'>No se ha proporcionado un ID de producto.</p>";
    include 'footer.php';
    exit();
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4"><?php echo htmlspecialchars($producto['nombre']); ?></h2>
            <div class="card mb-4">
                <img class="card-img-top" src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                <div class="card-body">
                    <p class="card-text"><?php echo $producto['descripcion']; ?></p>
                    <p><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></p>
                    <p><strong>Fecha de subida:</strong> <?php echo date("d/m/Y", strtotime($producto['fecha_subida'])); ?></p>
                    <p><strong>Publicado por:</strong> <?php echo htmlspecialchars($producto['nombre_usuario']); ?></p>

                    <?php if ($producto['precio'] == 0): ?>
                        <!-- Botón de descarga si el producto es gratis -->
                        <a class="btn btn-success" href="descargas/<?php echo htmlspecialchars($producto['archivo']); ?>" download>Descargar</a>
                    <?php else: ?>
                        <form method="POST" action="index.php" class="mt-3">
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['id']); ?>">
                            <button class="btn btn-primary" type="submit" name="agregar">Agregar al Carrito</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="sidebar-wrapper">
                <?php include 'sidebar.php'; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
