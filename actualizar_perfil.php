<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $nombre_completo = $_POST['nombre_completo'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $email = $_POST['email'];
    $descripcion = $_POST['descripcion'];
    $pais = $_POST['pais'];
    $idiomas = $_POST['idiomas'];
    $habilidades = $_POST['habilidades'];

    // Manejar la imagen de perfil
    if (isset($_FILES['imagen_perfil']) && $_FILES['imagen_perfil']['error'] == 0) {
        $directorio_subida = 'uploads/profile/'; // Asegúrate de crear este directorio
        $nombre_archivo = basename($_FILES['imagen_perfil']['name']);
        $ruta_subida = $directorio_subida . $nombre_archivo;

        if (move_uploaded_file($_FILES['imagen_perfil']['tmp_name'], $ruta_subida)) {
            // La imagen se subió correctamente
            $imagen_perfil = $nombre_archivo;
            $sql = "UPDATE usuarios SET nombre_completo = ?, nombre = ?, email = ?, descripcion = ?, pais = ?, idiomas = ?, habilidades = ?, imagen_perfil = ? WHERE id = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("ssssssssi", $nombre_completo, $nombre_usuario, $email, $descripcion, $pais, $idiomas, $habilidades, $imagen_perfil, $usuario_id);
        } else {
            // Error al subir la imagen
            echo "Error al subir la imagen.";
            exit();
        }
    } else {
        // Si no se sube una imagen, no actualizamos ese campo
        $sql = "UPDATE usuarios SET nombre_completo = ?, nombre = ?, email = ?, descripcion = ?, pais = ?, idiomas = ?, habilidades = ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssssi", $nombre_completo, $nombre_usuario, $email, $descripcion, $pais, $idiomas, $habilidades, $usuario_id);
    }

    if ($stmt->execute()) {
        header("Location: perfil.php");
        exit();
    } else {
        echo "Error al actualizar el perfil.";
    }
} else {
    header("Location: perfil.php");
    exit();
}
?>
