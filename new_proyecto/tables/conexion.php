<?php
$host = 'localhost';
$username = 'root'; 
$password = ''; 

// Establecer la conexión a la base de datos
$conexion = new mysqli($host, $username, $password);

// Verificar si la conexión fue exitosa
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>