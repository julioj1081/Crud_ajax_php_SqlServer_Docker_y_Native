<?php

include(__DIR__ . "/conexion.php");

// try {
//     $consulta = $conexion->query("SELECT id_users, nombre, apellidos FROM usuarios");

//     echo "
//     <table class='table table-striped table-bordered'>
//         <thead>
//             <tr>
//                 <th>ID</th>
//                 <th>NOMBRE</th>
//                 <th>APELLIDOS</th>
//                 <th>ELIMINAR</th>
//                 <th>MODIFICAR</th>
//             </tr>
//         </thead>
//         <tbody>
//     ";

//     // Usar foreach para recorrer los resultados
//     foreach ($consulta as $reg) {
//         $id = htmlspecialchars($reg["id_users"], ENT_QUOTES, 'UTF-8');
//         $nombre = htmlspecialchars($reg["nombre"], ENT_QUOTES, 'UTF-8');
//         $apellidos = htmlspecialchars($reg["apellidos"], ENT_QUOTES, 'UTF-8');

//         echo "
//         <tr>
//             <td>$id</td>
//             <td>$nombre</td>
//             <td>$apellidos</td>
//             <td>
//                 <button type='button' class='eliminar btn btn-danger btn-sm' data-id='$id'>Eliminar</button>
//             </td>
//             <td>
//                 <button type='button' class='modificar btn btn-warning btn-sm' data-id='$id' data-nombre='$nombre' data-apellidos='$apellidos'>Modificar</button>
//             </td>
//         </tr>
//         ";
//     }

//     echo "
//         </tbody>
//     </table>
//     ";

// } catch (PDOException $e) {
//     echo "Error en la consulta: " . $e->getMessage();
// }


// Variables para el filtro de búsqueda
$nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$consulta = $conexion->prepare("SELECT id_users, nombre, apellidos FROM usuarios WHERE nombre LIKE :nombre");
$consulta->execute(['nombre' => "%$nombre%"]);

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

// Usar foreach para recorrer los resultados
while ($reg = $consulta->fetch(PDO::FETCH_ASSOC)) {
    $id = htmlspecialchars($reg["id_users"], ENT_QUOTES, 'UTF-8');
    $nombre = htmlspecialchars($reg["nombre"], ENT_QUOTES, 'UTF-8');
    $apellidos = htmlspecialchars($reg["apellidos"], ENT_QUOTES, 'UTF-8');

    echo "
    <tr>
        <td>$id</td>
        <td>$nombre</td>
        <td>$apellidos</td>
        <td>
            <button type='button' class='eliminar btn btn-danger btn-sm' data-id='$id'>Eliminar</button>
        </td>
        <td>
            <button type='button' class='modificar btn btn-warning btn-sm' data-id='$id' data-nombre='$nombre' data-apellidos='$apellidos'>Modificar</button>
        </td>
    </tr>
    ";
}

echo "
    </tbody>
</table>
";


?>
