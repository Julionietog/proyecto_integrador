<?php


function mostrarTablas() {
    // Incluir el archivo de conexión
    include 'conexion.php'; 

    // Verificar que la conexión esté disponible. Si usas 'global', asegúrate de que exista.
    if ($conexion->connect_error) {
        echo "<p style='color: red;'>Error: No se pudo establecer la conexión a la base de datos.</p>";
        return; // Salir de la función si no hay conexión
    }

    // Consulta para obtener los nombres de las bases de datos
    $sql = "SHOW DATABASES";
    $resultado = $conexion->query($sql);

    // Verificar si la consulta se ejecutó correctamente
    if ($resultado) {
        if ($resultado->num_rows == 0) {
            echo "<p>No se encontraron bases de datos en el servidor.</p>";
        } else {
            // Recorrer los resultados y mostrar los nombres de las bases de datos
            while ($fila = $resultado->fetch_assoc()) {
                $database = $fila['Database'];

                // Saltar mis bases de datos para no borrar trabajos de la maestra Luz Maria
                if (in_array($database, ['information_schema', 'mysql', 'performance_schema', 'sys', 'phpmyadmin'])) {
                    // Pasa a la siguiente base de datos
                    continue; 
                }
                // Seleccionar la base de datos actual
                if (!$conexion->select_db($database)) {
                    echo "<p style='color: red;'>Error al seleccionar la base de datos '" . htmlspecialchars($database) . "': " . $conexion->error . "</p>";
                    continue; // Pasa a la siguiente base de datos si hay un error
                }

                // Consulta para obtener las tablas de la base de datos seleccionada
                $sql2 = "SHOW TABLES";
                $resultado2 = $conexion->query($sql2);

                if (!$resultado2) {
                    echo "<p style='color: red;'>Error al obtener tablas de '" . htmlspecialchars($database) . "': " . $conexion->error . "</p>";
                } 
                if ($resultado2 and $resultado2->num_rows > 0) {

                    while ($fila2 = $resultado2->fetch_row()) { // Usamos fetch_row() para obtener el índice numérico [0]
                        $tableName = htmlspecialchars($fila2[0]);
                        echo "<td>" . $tableName . "</td>"; 
                        echo "<td>" . $database . "</td>"; 
                        echo "<td   >
                                <button class='btn edit'>Editar</button>
                                <button class='btn delete'>Eliminar</button>
                                <button class='btn view'>Ver Registros</button> 
                            </td>";
                                    echo "</tr>";

                    }

                    $resultado2->free_result(); // Liberar el segundo resultado
                } else {
                    echo $database . "<p>No tiene tablas definidas.</p>";
                }
            }
        }
        $resultado->free_result(); // Liberar el primer resultado
    } else {
        echo "Error al ejecutar la consulta de bases de datos: " . $conexion->error;
    }
    
}
?>