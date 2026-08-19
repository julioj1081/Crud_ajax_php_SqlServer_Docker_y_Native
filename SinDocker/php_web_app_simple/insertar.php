<?php

include(__DIR__ . "/conexion.php");

if (isset($_POST['nombre']) && isset($_POST['apellidos'])) {

    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);

    try {

        $sql = "INSERT INTO usuarios (nombre, apellidos) VALUES (?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([$nombre, $apellidos]);

        echo "Inserción exitosa";

    } catch (PDOException $e) {

        echo "Error al insertar: " . $e->getMessage();

    }

} else {

    echo "Faltan datos: nombre o apellidos";

}
?>
