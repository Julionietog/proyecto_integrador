<?php
function mostrarTablas(){ 
// 1. Definir las credenciales de conexión al servidor MySQL
$servidor = "localhost";
$usuario = "root";
$contrasena = ""; // Deja vacío si no tienes contraseña para root

// 2. Crear una nueva conexión al servidor MySQL (sin especificar una base de datos)
$conexion = new mysqli($servidor, $usuario, $contrasena);

// Verificar si la conexión falló
if ($conexion->connect_error) {
    die("Error de conexión al servidor: " . $conexion->connect_error);
}

echo "<h1>Tablas en todas las Bases de Datos</h1>";

// 3. Ejecutar la consulta SQL para obtener todas las bases de datos
$resultado_bd = $conexion->query("SHOW DATABASES");

if (!$resultado_bd) {
    die("Error al obtener las bases de datos: " . $conexion->error);
}

// 4. Iterar sobre cada base de datos encontrada
while ($fila_bd = $resultado_bd->fetch_array()) {
    $nombre_bd_actual = htmlspecialchars($fila_bd[0]);

    // Opcional: Saltar bases de datos del sistema para una salida más limpia
    // Estas bases de datos contienen metadatos y no suelen ser de interés para el usuario final
    if (in_array($nombre_bd_actual, ['information_schema', 'mysql', 'performance_schema', 'sys', 'phpmyadmin'])) {
        continue;
    }

    echo "<h2>Base de Datos: " . $nombre_bd_actual . "</h2>";

    // 5. Seleccionar la base de datos actual para listar sus tablas
    if (!$conexion->select_db($nombre_bd_actual)) {
        echo "<p style='color: red;'>Error al seleccionar la base de datos '$nombre_bd_actual': " . $conexion->error . "</p>";
        continue; // Si no se puede seleccionar, pasamos a la siguiente BD
    }

    // 6. Ejecutar la consulta para obtener las tablas de la base de datos actualmente seleccionada
    $resultado_tablas = $conexion->query("SHOW TABLES");

    if (!$resultado_tablas) {
        echo "<p style='color: red;'>Error al obtener tablas de '$nombre_bd_actual': " . $conexion->error . "</p>";
    } elseif ($resultado_tablas->num_rows > 0) {
        // 7. Mostrar las tablas en una tabla HTML


        while ($fila_tabla = $resultado_tablas->fetch_array()) {
            $nombre_tabla_actual = htmlspecialchars($fila_tabla[0]);
            echo "<tr><td style='padding: 8px; border-top: 1px solid #ddd;'>" . $nombre_tabla_actual . "</td></tr>";
        }

    } else {
        echo "<p>No hay tablas definidas en esta base de datos.</p>";
    }
}

// 8. Cerrar la conexión al servidor
$conexion->close();
}
?>