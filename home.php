<?php
session_start();

// Solo usuarios logueados
if (!isset($_SESSION['username'])) {
    header("Location: index.php?error=Debe iniciar sesión para continuar");
    exit;
}

// Evitar que admins entren por error aquí si quieren
if ($_SESSION['rol'] === 'ROLE_ADMIN') {
    header("Location: admin.php");
    exit;
}
?>

<h1>Bienvenido <?php echo $_SESSION['username']; ?></h1>
<p>Tu rol es: <?php echo $_SESSION['rol']; ?></p>

<a href="logout.php">Cerrar sesión</a>
