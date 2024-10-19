<?php
session_start();
include 'conexion.php'; // Tu conexión a la base de datos
include 'header.php'; // Incluir el header

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capturar los datos del formulario
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion']; // Puede contener HTML enriquecido
    $precio = $_POST['precio'];
    $categoria_id = $_POST['categoria_id']; // Obtener la categoría seleccionada
    $usuario_id = $_SESSION['usuario_id']; // ID del usuario actual

    // Procesar imagen subida
    $imagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        // Validar el tipo de archivo (solo imágenes)
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['imagen']['type'], $allowed_types)) {
            // Guardar la imagen en el directorio uploads
            $imagen_nombre = basename($_FILES['imagen']['name']);
            $imagen_ruta = 'uploads/' . $imagen_nombre;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $imagen_ruta)) {
                $imagen = $imagen_ruta;
            } else {
                echo "Error al subir la imagen.";
                exit();
            }
        } else {
            echo "Formato de imagen no permitido. Solo se permiten JPEG, PNG y GIF.";
            exit();
        }
    }

    // Manejo del archivo si el producto es gratis
    $archivo = null;
    if ($precio == 0 && isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
        $archivo_nombre = basename($_FILES['archivo']['name']);
        $archivo_ruta = 'uploads/' . $archivo_nombre;
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $archivo_ruta)) {
            $archivo = $archivo_ruta;
        } else {
            echo "Error al subir el archivo.";
            exit();
        }
    }

    // Preparar y ejecutar la consulta para insertar el producto
    $stmt = $conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, usuario_id, categoria_id, archivo) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsiss", $nombre, $descripcion, $precio, $imagen, $usuario_id, $categoria_id, $archivo);

    if ($stmt->execute()) {
        echo "Producto agregado con éxito.";
    } else {
        echo "Error al agregar el producto: " . $stmt->error;
    }
}

// Obtener las categorías de la base de datos
$categorias_result = $conexion->query("SELECT id, nombre FROM categorias");
$categorias = $categorias_result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/28dn8c7q0j1briid0en4suw7mde1sfnxmdqq7s553dhi79vt/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

    <script>
        // Inicializar TinyMCE
        tinymce.init({
            selector: 'textarea',
            plugins: [
                'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
                'checklist', 'mediaembed', 'casechange', 'export', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste',
                'advtable', 'advcode', 'editimage', 'advtemplate', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography',
                'inlinecss', 'markdown',
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',

            setup: function(editor) {
                editor.on('change', function() {
                    editor.save(); // Sincronizar el contenido del editor con el textarea
                });
            }
        });

        // Sincronizar TinyMCE con el textarea cuando se envía el formulario
        document.querySelector('form').addEventListener('submit', function() {
            tinymce.triggerSave(); // Forzar que TinyMCE sincronice el contenido con el campo textarea
        });
    </script>
</head>

<body>

<div class="container">
<center> <h2>Agregar Producto</h2></center>    
    <form method="POST" action="agregar_producto.php" class="product-form" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción:</label>
            <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio:</label>
            <input type="number" class="form-control" id="precio" name="precio" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="categoria_id" class="form-label">Categoría:</label>
            <select class="form-control" id="categoria_id" name="categoria_id" required>
                <option value="">Seleccione una categoría</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo $categoria['id']; ?>"><?php echo $categoria['nombre']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Input para la imagen del producto -->
        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen del Producto:</label>
            <input class="form-control" type="file" id="imagen" name="imagen" accept="image/*" required>
        </div>

        <!-- Input para el archivo adicional (si el producto es gratis) -->
        <div class="mb-3">
            <label for="archivo" class="form-label">Archivo (solo si es gratis):</label>
            <input class="form-control" type="file" id="archivo" name="archivo" accept=".zip,.rar,.7z,.pdf">
        </div>

        <button type="submit" class="btn btn-primary">Agregar Producto</button>
    </form>

    <a class="back-link" href="index.php">Volver a la tienda</a>
</div>

<?php include 'footer.php'; // Incluir el footer ?>

</body>
</html>

<style>
    /* Ajustar el tamaño del contenedor del formulario */
.product-form {
    max-width: 600px; /* Ajusta el ancho máximo del formulario */
    margin: 0 auto;   /* Centra el formulario horizontalmente */
    padding: 20px;    /* Añadir algo de espacio interior */
    background-color: #f8f9fa; /* Color de fondo claro para el formulario */
    border: 1px solid #ddd; /* Bordes para darle definición */
    border-radius: 10px; /* Bordes redondeados */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Sombra suave para darle algo de profundidad */
}

/* Ajustar los márgenes del contenedor principal */
.container {
    margin-top: 50px;
}

/* Ajustar el ancho de los campos del formulario */
.product-form .form-control {
    width: 100%;
}

/* Botón de envío con estilo */
.product-form button[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.product-form button[type="submit"]:hover {
    background-color: #0056b3;
}

/* Ajustar el enlace de volver */
.back-link {
    display: block;
    margin-top: 20px;
    text-align: center;
    color: #007bff;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}

</style>