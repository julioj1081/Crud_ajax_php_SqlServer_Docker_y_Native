<?php

include(__DIR__ . "/conexion.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Método no permitido");
}

$nombre = trim($_POST['nombre'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');

if ($nombre === '' || $apellidos === '') {
    http_response_code(400);
    exit("Faltan datos necesarios");
}

try {

    $sql = "INSERT INTO usuarios (nombre, apellidos) VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nombre,
        $apellidos
    ]);

    echo "Inserción exitosa";

} catch (PDOException $e) {

    http_response_code(500);
    echo "Error al insertar: " . $e->getMessage();
}
?>
