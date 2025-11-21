<?php 
$contraseña = "";
$nombre_BD = "tienda_en_linea";
$user = "root";
$host = "localhost";

// Conexión usando mysqli (reemplaza mysql_* obsoletos)
$enlace = mysqli_connect($host, $user, $contraseña, $nombre_BD);
if (!$enlace) {
    die('No pudo conectarse: ' . mysqli_connect_error());
}
