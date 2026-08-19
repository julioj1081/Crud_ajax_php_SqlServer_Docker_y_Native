<?php
$host = "ALBERTO";
//$port = "1433";
$database = "bd_usuarios";
$username = "sa";
$password = "1081";

try {
    // Utiliza el driver correcto para SQL Server
    $dsn = "sqlsrv:Server=$host;Database=$database;TrustServerCertificate=true";

    $conexion = new PDO($dsn, $username, $password);

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Conexión exitosa<br>";
    
    // Aquí puedes añadir más código para insertar datos si es necesario

} catch (PDOException $e) {
    // Añade más detalles al mensaje de error
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
}
?>
