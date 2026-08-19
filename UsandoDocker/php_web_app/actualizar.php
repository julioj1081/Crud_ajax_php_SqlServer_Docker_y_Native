<?php

include(__DIR__ . "/conexion.php");

if (isset($_POST['id']) && isset($_POST['nombre']) && isset($_POST['apellidos'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];

    // Validación básica de columnas permitidas para evitar inyecciones SQL
    if (!empty($id) && !empty($nombre) && !empty($apellidos)) {
        try {
            // Preparar y ejecutar el procedimiento almacenado
            $sql = "EXEC ActualizarUsuario ?, ?, ?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id, $nombre, $apellidos]);

            echo "Actualización exitosa";
        } catch (PDOException $e) {
            echo "Error al actualizar: " . $e->getMessage();
        }
    } else {
        echo "Datos inválidos o falta información";
    }
} else {
    echo "Faltan datos necesarios";
}

?>
