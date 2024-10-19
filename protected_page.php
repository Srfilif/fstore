<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Bienvenido, <?php echo $_SESSION['username']; ?></h2>
<p>Esta es una página protegida.</p>
<a href="logout.php">Cerrar sesión</a>
