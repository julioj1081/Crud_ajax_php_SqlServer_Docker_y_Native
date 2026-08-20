<?php
include(__DIR__ . "/conexion.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Método no permitido");
}

$id = $_POST['id'] ?? '';

if ($id === '' || !is_numeric($id)) {
    http_response_code(400);
    exit("ID inválido");
}

try {

    $sql = "CALL EliminarUsuario(?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int)$id]);

    $stmt->closeCursor();

    echo "Usuario eliminado correctamente";

} catch (PDOException $e) {

    http_response_code(500);
    echo "Error al eliminar usuario: " . $e->getMessage();
}
?>
