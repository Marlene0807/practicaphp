<?php
session_start();
include './conexion.php';

$usuario = isset($_POST['usario']) ? trim($_POST['usario']) : '';
$contrasena = $_POST['contraseña'] ?? $_POST['contrasena'] ?? '';

if ($usuario === "" || $contrasena === "") {
    echo "error datos vacios";
    exit;
}

// SELECT seguro usando sentencia preparada
$stmt = mysqli_prepare($enlace, "SELECT id_usarios, CONTRASEÑA FROM usuarios WHERE CORREO = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id_usuario, $db_password);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if (!$id_usuario) {
        echo "Usuario no existe";
        exit;
    }

    // Verifica contraseña (si la guardas en hash, usar password_verify)
    if ($db_password === $contrasena) {
        $_SESSION['id_usarios'] = $id_usuario; // Guardamos el ID en sesión
        $_SESSION['usuario'] = $usuario;
        echo "OK";
    } else {
        echo "Contraseña incorrecta";
    }

} else {
    echo "Error preparando SELECT";
    exit;
}
