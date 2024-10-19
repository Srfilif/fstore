<?php
session_start();
include 'conexion.php';
include 'header.php';

// Variables para la búsqueda
$search = isset($_GET['search']) ? $_GET['search'] : ''; // Cambio de 'query' a 'search'
$categoria_id = isset($_GET['categoria_id']) ? $_GET['categoria_id'] : '';

// Construir la consulta SQL de forma dinámica
$sql = "SELECT * FROM productos WHERE 1=1"; // Base de la consulta
$params = [];
$types = "";

// Si hay un search de búsqueda, agregar el filtro de búsqueda por nombre o descripción
if (!empty($search)) {
    $sql .= " AND (nombre LIKE ? OR descripcion LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss"; // Añadimos dos cadenas
}

// Si hay una categoría seleccionada, agregar el filtro por categoría
if (!empty($categoria_id)) {
    $sql .= " AND categoria_id = ?";
    $params[] = $categoria_id;
    $types .= "i"; // Añadimos un entero
}

// Preparar la consulta
$stmt = $conexion->prepare($sql);

// Verificar si hay parámetros que enlazar
if ($types) {
    // Enlazar los parámetros
    $stmt->bind_param($types, ...$params);
}

// Ejecutar la consulta
$stmt->execute();
$result = $stmt->get_result();
?>


<div class="container mt-5">
    <h2 class="mb-4">Resultados de Búsqueda</h2>

    <div class="row">
        <div class="col-lg-9"> <!-- Columna para los resultados de búsqueda -->
            <div class="row">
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
                                if (strlen($descripcion_corta) > 100) {
                                    $descripcion_corta = substr($descripcion_corta, 0, 100) . '...';
                                }
                                ?>
                                <p class="card-text"><?php echo $descripcion_corta; ?></p>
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

        <div class="col-lg-3"> <!-- Columna para la barra lateral -->
            <?php include 'sidebar.php'; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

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