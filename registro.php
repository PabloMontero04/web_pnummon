<?php
require "constante.php";

$mensaje = "";
$tipoMensaje = "error-msg"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 1. Validaciones básicas
    if (empty($username) || empty($password)) {
        $mensaje = "Todos los campos son obligatorios.";
    } elseif ($password !== $confirm_password) {
        $mensaje = "Las contraseñas no coinciden.";
    } elseif (strlen($password) < 8) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres.";
    } else {
        try {
            $dsn = 'mysql:host=' . HOST . ';port=' . PORT . ';dbname=' . BD . ';charset=utf8mb4';
            $conexion = new PDO($dsn, USERNAME, PASS);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 2. Comprobar si el usuario ya existe
            $check = $conexion->prepare("SELECT COUNT(*) FROM usuarios WHERE username = :username");
            $check->execute([':username' => $username]);

            if ($check->fetchColumn() > 0) {
                $mensaje = "El nombre de usuario ya está registrado.";
            } else {
                // 3. Insertar nuevo usuario
                // El rol por defecto suele ser ROLE_USER
                $query = "INSERT INTO usuarios (username, password, rol) VALUES (:username, :password, :rol)";
                $stmt = $conexion->prepare($query);

                // Encriptamos la contraseña con Bcrypt
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt->execute([
                    ':username' => $username,
                    ':password' => $hash,
                    ':rol' => 'ROLE_USER'
                ]);

                $mensaje = "¡Registro completado con éxito! Ya puedes iniciar sesión.";
                $tipoMensaje = "success-msg"; // Cambiamos a estilo verde
            }
        } catch (PDOException $ex) {
            $mensaje = "Error al registrar: ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Registro de Usuario</title>
        <style>
            /* Reutilizamos tu estilo para mantener la coherencia */
            body {
                font-family: Arial, sans-serif;
                background: #f0f2f5;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .login-container {
                background: #fff;
                padding: 30px 40px;
                border-radius: 10px;
                box-shadow: 0 0 15px rgba(0,0,0,0.2);
                width: 350px;
            }
            h2 {
                text-align: center;
                color: #333;
            }
            input[type="text"], input[type="password"] {
                width: 100%;
                padding: 10px;
                margin: 8px 0 15px 0;
                border: 1px solid #ccc;
                border-radius: 5px;
                box-sizing: border-box;
            }
            input[type="submit"] {
                width: 100%;
                padding: 10px;
                background: #007BFF;
                border: none;
                color: #fff;
                font-weight: bold;
                border-radius: 5px;
                cursor: pointer;
            }
            input[type="submit"]:hover {
                background: #218838;
            }
            .error-msg {
                color: red;
                font-weight: bold;
                text-align: center;
                margin-bottom: 15px;
            }
            .success-msg {
                color: green;
                font-weight: bold;
                text-align: center;
                margin-bottom: 15px;
            }
            .link-login {
                display: block;
                text-align: center;
                margin-top: 15px;
                font-size: 0.9em;
                color: #007BFF;
                text-decoration: none;
            }
        </style>
    </head>
    <body>

        <div class="login-container">
            <h2>Crear Cuenta</h2>

            <?php if (!empty($mensaje)): ?>
                <p class="<?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></p>
            <?php endif; ?>

            <form method="post" action="">
                <label>Nombre de Usuario:</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>">

                <label>Contraseña:</label>
                <input type="password" name="password">

                <label>Confirmar Contraseña:</label>
                <input type="password" name="confirm_password">

                <input type="submit" value="Registrarse">
            </form>

            <a href="index.php" class="link-login">¿Ya tienes cuenta? Inicia sesión aquí</a>
        </div>


    </body>
</html>