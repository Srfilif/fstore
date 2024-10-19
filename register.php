<?php
// Iniciar la sesión
session_start();
require 'conexion.php'; // Asegúrate de incluir tu conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_completo = $_POST['nombre_completo'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];
    $confirmar_contraseña = $_POST['confirmar_contraseña'];

    // Verificar si las contraseñas coinciden
    if ($contraseña !== $confirmar_contraseña) {
        $alert = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Las contraseñas no coinciden.'
            });
        </script>";
    } else {
        // Comprobar si el nombre de usuario o el correo electrónico ya existen
        $stmt = $conexion->prepare("SELECT COUNT(*) FROM usuarios WHERE nombre = ? OR email = ?");
        $stmt->bind_param("ss", $nombre_usuario, $email);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if ($count > 0) {
            $alert = "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'El nombre de usuario o el correo electrónico ya están en uso.'
                });
            </script>";
        } else {
            $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT); // Encriptar la contraseña

            // Insertar el nuevo usuario
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, nombre, email, contraseña) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nombre_completo, $nombre_usuario, $email, $contraseña_hash);

            if ($stmt->execute()) {
                $alert = "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Registro exitoso',
                        text: 'Ya puedes iniciar sesión.'
                    }).then(() => {
                        window.location.href = 'login.php'; // Redirigir a la página de inicio de sesión
                    });
                </script>";
            } else {
                $alert = "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error al registrar: " . $stmt->error . "'
                    });
                </script>";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <?php include 'header.php'; ?> <!-- Incluir el header -->

    <div class="container mt-5">
        <h2 class="mb-4 text-center">Registro</h2>
        <form method="POST" action="register.php" class="col-md-6 mx-auto">
            <div class="mb-3">
                <label for="nombre_completo" class="form-label">Nombre Completo</label>
                <input type="text" class="form-control" name="nombre_completo" id="nombre_completo" placeholder="Nombre Completo" required>
            </div>
            <div class="mb-3">
                <label for="nombre_usuario" class="form-label">Nombre de Usuario</label>
                <input type="text" class="form-control" name="nombre_usuario" id="nombre_usuario" placeholder="Nombre de Usuario" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Correo Electrónico" required>
            </div>
            <div class="mb-3">
                <label for="contraseña" class="form-label">Contraseña</label>
                <input type="password" class="form-control" name="contraseña" id="contraseña" placeholder="Contraseña" required>
            </div>
            <div class="mb-3">
                <label for="confirmar_contraseña" class="form-label">Confirmar Contraseña</label>
                <input type="password" class="form-control" name="confirmar_contraseña" id="confirmar_contraseña" placeholder="Confirmar Contraseña" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Registrar</button>
        </form>
        <p class="mt-3 text-center">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>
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
