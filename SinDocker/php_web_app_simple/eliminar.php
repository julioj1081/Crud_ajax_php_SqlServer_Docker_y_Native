<?php
include(__DIR__ . "/conexion.php");


if (isset($_POST['id'])) {
    $id = $_POST['id'];

    try {
        $sql = "DELETE FROM usuarios WHERE id_users = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);
        echo "Eliminación exitosa";
    } catch (PDOException $e) {
        echo "Error al eliminar: " . $e->getMessage();
    }
}
?>
