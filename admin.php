<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['rol'] !== 'ROLE_ADMIN') {
    header("Location: index.php?error=Debe iniciar sesión para continuar");
    exit;
}
?>

<h1>Zona de Administración</h1>
<p>Bienvenido <?php echo $_SESSION['username']; ?></p>

<a href="logout.php">Cerrar sesión</a>
