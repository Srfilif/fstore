<?php
// Iniciar la sesión
session_start();
require 'conexion.php'; // Asegúrate de incluir tu conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];
    $alert = '';

    // Preparar la consulta para evitar SQL Injection
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        // Verificar la contraseña
        if (password_verify($contraseña, $usuario['contraseña'])) {
            // Iniciar sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['email'] = $email; // Email del usuario

            // Redirigir al index después del login
            $alert = "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: 'Has iniciado sesión correctamente.'
                }).then(() => {
                    window.location.href = 'index.php';
                });
            </script>";
        } else {
            // Contraseña incorrecta
            $alert = "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Contraseña incorrecta.'
                });
            </script>";
        }
    } else {
        // Usuario no encontrado
        $alert = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Usuario no encontrado.'
            });
        </script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <?php include 'header.php'; ?> <!-- Incluir el header -->

    <div class="container my-5">
        <h2 class="text-center">Iniciar Sesión</h2>
        <form method="POST" action="login.php" class="col-md-6 mx-auto">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Correo Electrónico" required>
            </div>
            <div class="mb-3">
                <input type="password" name="contraseña" class="form-control" placeholder="Contraseña" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
        </form>
        <p class="text-center mt-3">¿No tienes una cuenta? <a href="register.php">Regístrate</a></p>
    </div>

    <?php include 'footer.php'; ?> <!-- Incluir el footer -->

    <!-- Bootstrap JS (necesario para componentes interactivos) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Mostrar la alerta de SweetAlert si existe -->
    <?php if (isset($alert)) echo $alert; ?>
</body>
</html>
