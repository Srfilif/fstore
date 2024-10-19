<?php
// sidebar.php

// Verifica si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['emailSubscription'])) {
    $email = filter_var($_POST['emailSubscription'], FILTER_SANITIZE_EMAIL);
    $alert = '';

    // Verifica si el email es válido
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Aquí puedes insertar el email en la base de datos o realizar otra acción
        // Ejemplo de inserción a la base de datos:
        require 'conexion.php';
        $stmt = $conexion->prepare("INSERT INTO suscripciones (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            $alert = "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Suscripción exitosa',
                    text: 'Te has suscrito con éxito a nuestras actualizaciones.'
                });
            </script>";
        } else {
            $alert = "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Hubo un problema al procesar tu suscripción. Inténtalo más tarde.'
                });
            </script>";
        }
        $stmt->close();
    } else {
        // Si el email no es válido, muestra un error
        $alert = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Email inválido',
                text: 'Por favor, introduce un email válido.'
            });
        </script>";
    }
}
?>

<div class="sidebar p-2 bg-light rounded">
    <h3 class="sidebar-title">Categorías</h3>
    <ul class="list-group list-group-flush mb-4">
        <?php
        require 'conexion.php';
        // Obtener todas las categorías de la base de datos
        $categorias_result = $conexion->query("SELECT * FROM categorias");
        if ($categorias_result->num_rows > 0) {
            // Mostrar cada categoría como un enlace
            while ($categoria = $categorias_result->fetch_assoc()) {
                echo '<li class="list-group-item">';
                echo '<a href="buscar.php?categoria_id=' . $categoria['id'] . '" class="text-decoration-none">' . htmlspecialchars($categoria['nombre']) . '</a>';
                echo '</li>';
            }
        } else {
            echo '<li class="list-group-item">No hay categorías disponibles</li>';
        }
        ?>
    </ul>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Oferta Especial</h5>
            <p class="card-text">¡Aprovecha nuestras ofertas limitadas!</p>
            <a href="#" class="btn btn-primary">Ver más</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Suscríbete</h5>
            <p class="card-text">Recibe las últimas actualizaciones en tu correo.</p>
            <form method="POST" action="sidebar.php">
                <div class="mb-3">
                    <input type="email" class="form-control" id="emailSubscription" name="emailSubscription" placeholder="Ingresa tu email" required>
                </div>
                <button type="submit" class="btn btn-secondary">Suscribirse</button>
            </form>
        </div>
    </div>
</div>


<!-- Incluir SweetAlert y Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Mostrar la alerta si existe -->
<?php if (isset($alert)) echo $alert; ?>

<style>
    .sidebar {
        width: 100%; /* Asegura que ocupe todo el ancho disponible */
        max-width: 450px; /* Ajusta según sea necesario */
        padding: 15px; /* Espaciado interno */
        margin: 0; /* Sin margen */
        background-color: #f8f9fa; /* Color de fondo */
        border-radius: 0.5rem; /* Bordes redondeados */
    }

    .sidebar-title {
        font-size: 1.5rem;
        margin-bottom: 1rem; /* Espacio entre el título y la lista */
    }

    .list-group-item a {
        color: #343a40; /* Color oscuro para los enlaces */
    }

    .list-group-item a:hover {
        color: #007bff; /* Color azul al pasar el ratón */
    }

    .card-title {
        font-size: 1.2rem;
    }
</style>
