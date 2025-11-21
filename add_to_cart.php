<?php
session_start();
require_once "conexion.php";

// Verifica sesión
if (empty($_SESSION['id_usarios'])) {
    http_response_code(401);
    exit("LOGIN_REQUIRED");
}

// Verifica método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("METHOD_NOT_ALLOWED");
}

// Obtiene ID del producto y cantidad
$id_producto = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;
if ($cantidad < 1) $cantidad = 1;

$id_usuario = (int)$_SESSION['id_usarios'];

if ($id_producto <= 0) {
    http_response_code(400);
    exit("INVALID_PRODUCT");
}

// Verificar que el producto existe y obtener su precio
$stmt = mysqli_prepare($enlace, "SELECT price FROM productos WHERE id_productos = ?");
mysqli_stmt_bind_param($stmt, 'i', $id_producto);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $precio_producto);
if (!mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    http_response_code(404);
    exit("PRODUCT_NOT_FOUND");
}
mysqli_stmt_close($stmt);

// Calcular total para la cantidad solicitada
$subtotal = $precio_producto * $cantidad;

// Comenzar transacción para consistencia
mysqli_begin_transaction($enlace);

// Revisar si ya existe el producto en el carrito del usuario
$stmt = mysqli_prepare($enlace, "SELECT id_compras, cantidad FROM compras WHERE id_productos = ? AND id_usarios = ? FOR UPDATE");
mysqli_stmt_bind_param($stmt, 'ii', $id_producto, $id_usuario);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id_compras_exist, $cantidad_actual);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!empty($id_compras_exist)) {
    // Actualizar cantidad y total
    $nueva_cantidad = $cantidad_actual + $cantidad;
    $nuevo_total = $precio_producto * $nueva_cantidad;
    $stmt = mysqli_prepare($enlace, "UPDATE compras SET cantidad = ?, total = ? WHERE id_compras = ?");
    mysqli_stmt_bind_param($stmt, 'idi', $nueva_cantidad, $nuevo_total, $id_compras_exist);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        mysqli_commit($enlace);
        echo "OK";
        exit;
    } else {
        mysqli_rollback($enlace);
        http_response_code(500);
        echo "ERROR_UPDATE: " . mysqli_error($enlace);
        exit;
    }
} else {
    // Insertar nuevo registro en compras con total
    $stmt = mysqli_prepare($enlace, "INSERT INTO compras (id_productos, id_usarios, cantidad, total) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'iiid', $id_producto, $id_usuario, $cantidad, $subtotal);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        mysqli_commit($enlace);
        echo "OK";
        exit;
    } else {
        mysqli_rollback($enlace);
        http_response_code(500);
        echo "ERROR_INSERT: " . mysqli_error($enlace);
        exit;
    }
}
