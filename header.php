<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <header
        <div class="container-fluid2">





        <nav class="navbar navbar-expand-lg bg-body-tertiary rounded" aria-label="Eleventh navbar example">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Tienda Online</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample09" aria-controls="navbarsExample09" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarsExample09">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="index.php">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="carrito.php">Carrito</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="agregar_producto.php">Añadir Producto</a>
                        </li>
                        <?php if (isset($_SESSION['usuario_id'])): ?>
                            <li class="nav-item">
                            <a class="nav-link" href="perfil.php?ID=<?php echo $_SESSION['usuario_id']; ?>">Perfil</a>

                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Opciones</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Acción 1</a></li>
                                <li><a class="dropdown-item" href="#">Acción 2</a></li>
                                <li><a class="dropdown-item" href="#">Otra opción</a></li>
                            </ul>
                        </li>
                    </ul>
                    <form class="d-flex" role="search" action="buscar.php" method="GET">
                        <input class="form-control me-2" type="search" name="search" placeholder="Buscar productos..." aria-label="Search" required>
                        <button class="btn btn-outline-success" type="submit">Buscar</button>
                    </form>

                    <div class="user-info ms-3">
                        <?php if (isset($_SESSION['usuario_id'])): ?>
                            <span class="navbar-text">
                                Hola, <?php echo $_SESSION['nombre']; ?>
                            </span>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-primary">Iniciar Sesión</a>
                            <a href="register.php" class="btn btn-outline-primary ms-2">Registro</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
        </div>
    </header>

    <div class="main-content">
        <!-- Aquí puedes agregar el contenido principal de la tienda -->
    </div>

    <!-- Bootstrap JS (para funcionalidades interactivas como el navbar) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>