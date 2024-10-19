<?php
session_start();
include 'conexion.php'; // Archivo donde estableces la conexión a la base de datos

// Obtener el ID del usuario del perfil público
if (isset($_GET['ID'])) {
    $usuario_id = intval($_GET['ID']);
} else {
    header("Location: index.php"); // Redirigir si no se proporciona ID
    exit();
}

// Obtener la información del usuario
$stmt_usuario = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt_usuario->bind_param("i", $usuario_id);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$usuario = $result_usuario->fetch_assoc();

if (!$usuario) {
    header("Location: index.php"); // Redirigir si no se encuentra el usuario
    exit();
}

// Obtener los productos del usuario
$stmt_productos = $conexion->prepare("SELECT * FROM productos WHERE usuario_id = ?");
$stmt_productos->bind_param("i", $usuario_id);
$stmt_productos->execute();
$result_productos = $stmt_productos->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($usuario['nombre_completo']); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css"> <!-- Tus estilos personalizados -->
    <style>
        body {
            background-color: #f4f4f9;
            color: #333;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .profile-image {
            border-radius: 50%;
            border: 4px solid #007bff;
        }

        h2 {
            font-size: 2rem;
            color: #007bff;
            margin-bottom: 30px;
            text-align: center;
        }

        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        .text-success {
            font-weight: bold;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="container my-5">
        <h2>Perfil de <?php echo htmlspecialchars($usuario['nombre_completo']); ?></h2>
        <div class="card my-3">
            <div class="card-body">
                <h5 class="card-title">Información General</h5>


<div class="row align-items-center my-4">
    <div class="col-md-4 text-center">
    <h5><?php echo htmlspecialchars($usuario['nombre']); ?></h5><br>

        <?php if ($usuario['imagen_perfil']): ?>
            <img  src="uploads/profile/<?php echo htmlspecialchars($usuario['imagen_perfil']); ?>" alt="Imagen de Perfil" class="img-fluid profile-image" style="max-width: 150px;">
        <?php else: ?>
            <img src="./uploads/profile/default.png" alt="Imagen de Perfil" class="img-fluid profile-image" style="max-width: 150px;">
        <?php endif; ?>
    </div>
    <div class="col-md-8">
        <p class="text-muted"><?php echo htmlspecialchars($usuario['descripcion']); ?></p>
        <p><strong>Nombre Completo:</strong> <?php echo htmlspecialchars($usuario['nombre_completo']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
        <p><strong>País:</strong> <?php echo htmlspecialchars($usuario['pais']); ?></p>
        <p><strong>Idiomas:</strong> <?php echo htmlspecialchars($usuario['idiomas']); ?></p>
        <p><strong>Habilidades:</strong> <?php echo htmlspecialchars($usuario['habilidades']); ?></p>
    </div>
</div>


            </div>
        </div>

        <h3 class="my-3">Productos de <?php echo htmlspecialchars($usuario['nombre_completo']); ?></h3>
        <div class="row">
        
                        <?php while ($producto = $result_productos->fetch_assoc()): ?>
                            <br>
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
                       
                    
        </div>
    </div>

    <!-- Bootstrap JS (necesario para funciones adicionales) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>


<style>
   .profile-image {
    border-radius: 50%;
    border: 4px solid #007bff;
    margin-bottom: 15px; /* Espacio entre la imagen y el texto */
    max-width: 150px; /* Limitar el tamaño de la imagen */
    height: auto; /* Mantener la proporción de la imagen */
}
.row.align-items-center {
    display: flex;
    align-items: center; /* Centrar verticalmente los elementos */
}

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