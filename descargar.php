<?php
// Obtener el nombre del archivo desde la URL
if (isset($_GET['archivo'])) {
    $archivo = $_GET['archivo'];

    // Verificar si el archivo existe
    $rutaArchivo = "ruta/a/tu/carpeta/" . $archivo; // Ruta a la carpeta donde almacenas los archivos

    if (file_exists($rutaArchivo)) {
        // Forzar la descarga del archivo
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($rutaArchivo) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($rutaArchivo));
        readfile($rutaArchivo);
        exit;
    } else {
        echo "El archivo no existe.";
    }
} else {
    echo "No se ha proporcionado un archivo válido.";
}
?>
