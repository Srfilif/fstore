<?php
session_start();
include 'conexion.php'; // Archivo donde estableces la conexión a la base de datos

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Obtener el ID del usuario
$usuario_id = $_SESSION['usuario_id'];

// Obtener la información del usuario
$stmt_usuario = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt_usuario->bind_param("i", $usuario_id);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$usuario = $result_usuario->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración de Usuario</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css"> <!-- Tus estilos personalizados -->
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container my-5">
        <h2>Configuración de <?php echo $_SESSION['nombre']; ?></h2>
        <!-- Tabs de navegación -->
        <ul class="nav nav-tabs" id="perfilTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">General</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="seguridad-tab" data-bs-toggle="tab" data-bs-target="#seguridad" type="button" role="tab" aria-controls="seguridad" aria-selected="false">Seguridad</button>
            </li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content" id="perfilTabContent">
            <!-- Pestaña General -->
            <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                <div class="card my-3">
                    <div class="card-body">
                        <h5 class="card-title">Información General</h5>
                        <form action="actualizar_perfil.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                            <div class="mb-3">
                                <label for="nombre_completo" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="nombre_usuario" class="form-label">Nombre de Usuario</label>
                                <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion"><?php echo htmlspecialchars($usuario['descripcion']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="imagen_perfil" class="form-label">Imagen de Perfil</label>
                                <input type="file" class="form-control" id="imagen_perfil" name="imagen_perfil">
                                <small class="form-text text-muted">Formato permitido: JPG, PNG</small>
                            </div>
                            <div class="mb-3">
                                <label for="pais" class="form-label">País</label>
                                <input type="text" class="form-control" id="pais" name="pais" value="<?php echo htmlspecialchars($usuario['pais']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="idiomas" class="form-label">Idiomas</label>
                                <input type="text" class="form-control" id="idiomas" name="idiomas" value="<?php echo htmlspecialchars($usuario['idiomas']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="habilidades" class="form-label">Habilidades</label>
                                <input type="text" class="form-control" id="habilidades" name="habilidades" value="<?php echo htmlspecialchars($usuario['habilidades']); ?>">
                            </div>
                            <button type="submit" class="btn btn-success">Actualizar Información</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Pestaña Seguridad -->
            <div class="tab-pane fade" id="seguridad" role="tabpanel" aria-labelledby="seguridad-tab">
                <div class="card my-3">
                    <div class="card-body">
                        <h5 class="card-title">Cambiar Contraseña y Email</h5>
                        <form action="cambiar_seguridad.php" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Nuevo Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Nueva Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-success">Guardar Cambios</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (necesario para las pestañas) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
