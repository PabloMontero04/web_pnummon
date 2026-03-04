<?php
require "constante.php";
// Impide que JavaScript acceda a la cookie (Protección contra XSS)
//ini_set('session.cookie_httponly', 1);
// Mejora la protección contra ataques CSRF
//ini_set('session.cookie_samesite', 'Lax');
session_start(); // iniciar sesión al principio
$mensajeError = "";

// Mostrar mensaje si viene por GET (ej. acceso sin login)
if (isset($_GET['error'])) {
    $mensajeError = $_GET['error'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // ✅ Validación simple: no vacíos
    if (empty($username) || empty($password)) {
        $mensajeError = "Credenciales incorrectas.";
    } else {
        try {
            // Construir DSN con tus constantes
            $dsn = 'mysql:host=' . HOST . ';port=' . PORT . ';dbname=' . BD . ';charset=utf8mb4';
            $conexion = new PDO($dsn, USERNAME, PASS);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Buscar usuario por username
            $query = 'SELECT * FROM usuarios WHERE username = :username';
            $stmt = $conexion->prepare($query);
            $stmt->execute([':username' => $username]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $hashBD = $row['password'];

                // 🔹 Verificar Bcrypt
                if (password_verify($password, $hashBD)) {
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['rol'] = $row['rol'];

                    // Redirigir según rol
                    if ($row['rol'] === 'ROLE_ADMIN') {
                        header('Location: admin.php');
                    } else {
                        header('Location: home.php');
                    }
                    exit;
                }
                // 🔹 Verificar MD5 y actualizar a Bcrypt
                elseif ($hashBD === md5($password)) {
                    $nuevoHash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
                    $update = $conexion->prepare("UPDATE usuarios SET password = :nuevo WHERE id = :id");
                    $update->execute([
                        ':nuevo' => $nuevoHash,
                        ':id' => $row['id']
                    ]);

                    $_SESSION['username'] = $row['username'];
                    $_SESSION['rol'] = $row['rol'];

                    if ($row['rol'] === 'ROLE_ADMIN') {
                        header('Location: admin.php');
                    } else {
                        header('Location: home.php');
                    }
                    exit;
                } else {
                    $mensajeError = "Credenciales incorrectas.";
                }
            } else {
                $mensajeError = "Credenciales incorrectas.";
            }
        } catch (PDOException $ex) {
            $mensajeError = "Error en el servidor";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Acceso</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f0f2f5;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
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
                background: #0056b3;
            }
            .error-msg {
                color: red;
                font-weight: bold;
                text-align: center;
                margin-bottom: 15px;
            }
            label {
                font-weight: bold;
            }
            .link-login { display: block; text-align: center; margin-top: 15px; font-size: 0.9em; color: #007BFF; text-decoration: none; }
    </style>
        </style>
    </head>
    <body>

        <div class="login-container">
            <h2>Login de Usuario</h2>

<?php if (!empty($mensajeError)): ?>
                <p class="error-msg"><?php echo htmlspecialchars($mensajeError); ?></p>
            <?php endif; ?>

            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label>Usuario:</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>">

                <label>Contraseña:</label>
                <input type="password" name="password">

                <input type="submit" value="Entrar">
                <a href="registro.php" class="link-login">¿No tienes cuenta? Registrate aquí</a>
            </form>
        </div>

    </body>
</html>
