<?php
session_start();
require_once './conexion.php';

$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usario']) ? trim($_POST['usario']) : '';
    $contrasena = $_POST['contrasena'] ?? '';

    if ($usuario === '' || $contrasena === '') {
        $error = 'Complete usuario y contraseña.';
    } else {

        /* =============================
           SI EL USUARIO PRESIONÓ REGISTRAR
        ==============================*/
        if (isset($_POST['registrar'])) {

            // Verificar si el correo ya existe
            $stmt = mysqli_prepare($enlace, "SELECT id_usarios FROM usuarios WHERE CORREO = ?");
            mysqli_stmt_bind_param($stmt, 's', $usuario);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id_existente);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if ($id_existente) {
                $error = 'El usuario ya está registrado.';
            } else {
                // Insertar nuevo usuario
                $stmt = mysqli_prepare($enlace, "INSERT INTO usuarios (CORREO, CONTRASEÑA) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, 'ss', $usuario, $contrasena);

                if (mysqli_stmt_execute($stmt)) {
                    $error = 'Usuario registrado correctamente. Ahora puede iniciar sesión.';
                } else {
                    $error = 'Error al registrar usuario.';
                }

                mysqli_stmt_close($stmt);
            }

        } else {
            /* =============================
               SI EL USUARIO PRESIONÓ LOGIN
            ==============================*/

            $stmt = mysqli_prepare($enlace, "SELECT id_usarios, CONTRASEÑA FROM usuarios WHERE CORREO = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 's', $usuario);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $id_usuario, $db_password);
                mysqli_stmt_fetch($stmt);
                mysqli_stmt_close($stmt);

                if (!$id_usuario) {
                    $error = 'Usuario no existe.';
                } else {
                    // Verificar contraseña (texto plano, como tu sistema actual)
                    if ($db_password === $contrasena) {
                        $_SESSION['id_usarios'] = $id_usuario;
                        $_SESSION['usuario'] = $usuario;
                        header('Location: ./inicio.php');
                        exit;
                    } else {
                        $error = 'Contraseña incorrecta.';
                    }
                }
            } else {
                $error = 'Error en la consulta.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bocchi Store</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login_distribucion">
        <div class="Form-Login">

            <?php if ($error !== ''): ?>
                <div class="error" style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form action="" method="post" class="bocchi">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usario"
                       value="<?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?>">

                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena">

                <!-- BOTÓN LOGIN -->
                <button class="btnlogin" type="submit" name="login">Login</button>

                <!-- BOTÓN REGISTRAR NUEVO USUARIO -->
                <button class="btnlogin" type="submit" name="registrar"
                        style="margin-top:10px; background:#4CAF50;">
                    Registrar nuevo usuario
                </button>
            </form>
        </div>

        <div class="Image-Login">
            <img src="./uploads/images.jpg" width="99%" height="100%">
        </div>
    </div>
</body>
</html>
