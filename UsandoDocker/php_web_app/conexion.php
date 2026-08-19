<?php
$host = "sqlserver"; 
$port = "1433";
$database = "bd_usuarios"; // Cambia por tu base de datos si creas una propia
$username = "sa";
$password = "Password1081!";

try {
    $conexion = new PDO("sqlsrv:Server=$host,$port;Database=$database;TrustServerCertificate=1", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
