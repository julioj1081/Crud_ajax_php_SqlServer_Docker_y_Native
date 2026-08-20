<?php
include(__DIR__ . "/conexion.php");

$busqueda = trim($_POST['nombre'] ?? '');

try {

    $sql = "CALL ObtenerUsuariosLike(?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$busqueda]);

    echo "
    <table class='table table-striped table-bordered'>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>APELLIDOS</th>
                <th>ELIMINAR</th>
                <th>MODIFICAR</th>
            </tr>
        </thead>
        <tbody>
    ";

    while ($reg = $stmt->fetch(PDO::FETCH_ASSOC)) {
        
        $id = htmlspecialchars($reg['id_users'], ENT_QUOTES, 'UTF-8');
        $nombreUsuario = htmlspecialchars($reg['nombre'], ENT_QUOTES, 'UTF-8');
        $apellidos = htmlspecialchars($reg['apellidos'], ENT_QUOTES, 'UTF-8');

        echo "
        <tr>
            <td>{$id}</td>
            <td>{$nombreUsuario}</td>
            <td>{$apellidos}</td>

            <td>
                <button 
                    type='button'
                    class='eliminar btn btn-danger btn-sm'
                    data-id='{$id}'>
                    Eliminar
                </button>
            </td>

            <td>
                <button 
                    type='button'
                    class='modificar btn btn-warning btn-sm'
                    data-id='{$id}'
                    data-nombre='{$nombreUsuario}'
                    data-apellidos='{$apellidos}'>
                    Modificar
                </button>
            </td>
        </tr>
        ";
    }

    echo "
        </tbody>
    </table>
    ";

    // Muy importante con CALL en MySQL
    $stmt->closeCursor();

} catch (PDOException $e) {

    http_response_code(500);
    echo "Error al buscar usuarios: " . $e->getMessage();
}
?>
