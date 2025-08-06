<?php
$host = "localhost";
$usuario = "root";
$clave = "";
$bd = "podium_ocana";

// Crear conexión
$conn = new mysqli($host, $usuario, $clave, $bd);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Opcional: mensaje de conexión exitosa (puedes borrar esto luego)
# echo "Conexión exitosa a la base de datos.";
?>
