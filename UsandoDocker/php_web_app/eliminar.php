<?php

include(__DIR__ . "/conexion.php");

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Validación básica para evitar inyecciones SQL
    if (!empty($id)) {
        try {
            // Preparar y ejecutar el procedimiento almacenado
            $sql = "EXEC EliminarUsuario ?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id]);

            echo "Eliminación exitosa";
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage();
        }
    } else {
        echo "Datos inválidos o falta información";
    }
} else {
    echo "Faltan datos necesarios";
}

?>
