<?php
require_once "conexion.php"; // contiene $enlace
session_start();

// Validación correcta
if (empty($_POST['row']) || intval($_POST['row']) < 1) {
    echo "<h2 style='color:red;text-align:center;margin-top:50px;'>No hay productos seleccionados</h2>";
    echo "<div style='text-align:center;margin-top:20px;'>
            <a href='inicio.php' style='padding:10px 20px;background:#0d6efd;color:white;border-radius:8px;text-decoration:none;font-weight:bold;'>Volver a Inicio</a>
          </div>";
    exit;
}
$row = intval($_POST['row']);

$sqlAddCarr = "INSERT INTO compras (id_productos, id_usarios, cantidad, total) VALUES ";
$vals = "";

// Recorrer productos
for ($i = 1; $i <= $row; $i++) {

    $idProd = $_POST["idProd-$i"] ?? null;
    $canProd = $_POST["canProd-$i"] ?? null;
    $totProd = $_POST["totProd-$i"] ?? null;

    // Validar que existan
    if ($idProd === null || $canProd === null || $totProd === null) {
        continue;
    }

    // Sanitizar (simple)
    $idProd = intval($idProd);
    $canProd = intval($canProd);
    $totProd = floatval($totProd);
    $iduserB = $_SESSION['id_usarios'];
    // Agregar valores
    $vals .= "($idProd, $iduserB, $canProd, $totProd),";
}

$vals = rtrim($vals, ",");

$sqlAddCarr .= $vals;

// Ejecutar SQL
if (mysqli_query($enlace, $sqlAddCarr)) {
    // Contenido visual atractivo
    echo "
    <div style='display:flex;flex-direction:column;align-items:center;justify-content:center;height:80vh;text-align:center;font-family:Inter,sans-serif;'>
        <div style='background:#0d6efd;color:white;padding:40px 60px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.2);'>
            <h1 style='margin:0 0 20px;'>¡Compra Exitosa!</h1>
            <p style='font-size:1.1rem;margin-bottom:30px;'>Gracias por tu compra. Tus productos están en camino.</p>
            <a href='inicio.php' style='padding:12px 30px;background:#ffc107;color:#222;font-weight:bold;border-radius:8px;text-decoration:none;transition:0.3s;'>Volver a Inicio</a>
        </div>
    </div>
    ";
} else {
    echo "<h2 style='color:red;text-align:center;margin-top:50px;'>Error al procesar la compra</h2>
          <p style='text-align:center;color:#555;'>" . htmlspecialchars(mysqli_error($enlace)) . "</p>
          <div style='text-align:center;margin-top:20px;'>
            <a href='inicio.php' style='padding:10px 20px;background:#0d6efd;color:white;border-radius:8px;text-decoration:none;font-weight:bold;'>Volver a Inicio</a>
          </div>";
}
