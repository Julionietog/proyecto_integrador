<?php

//Conexión a la base de datos MySQL
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // <<-- CAMBIA ESTO POR TU CONTRASEÑA REAL DE MYSQL

/**
 * Establece una nueva conexión a la base de datos MySQLi.
 *
 * @param string $dbName Nombre opcional de la base de datos a seleccionar.
 * @return mysqli El objeto de conexión MySQLi.
 * @throws Exception Si la conexión falla.
 */
function getDbConnection($dbName = null) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Habilitar reporte de errores
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, $dbName);
        $conn->set_charset("utf8mb4"); // Asegurar el soporte UTF-8
        return $conn;
    } catch (mysqli_sql_exception $e) {
        // En producción, loguea este error y muestra un mensaje genérico.
        error_log("Connection failed: " . $e->getMessage());
        throw new Exception("Error de conexión a la base de datos.");
    }
}

/**
 * Obtiene la lista de todas las bases de datos en el servidor MySQL.
 *
 * @return array Un array de nombres de bases de datos.
 */
function getDatabases() {
    $databases = [];
    try {
        $conn = getDbConnection(); // Conectar sin seleccionar una DB específica
        $result = $conn->query("SHOW DATABASES");
        while ($row = $result->fetch_assoc()) {
            $dbName = $row['Database'];
            // Excluir bases de datos del sistema para una lista más limpia
            if (!in_array($dbName, ['information_schema', 'mysql', 'performance_schema', 
            'sys', 'phpmyadmin', 'test', "bd_empleados", "hospitales", "seguros", "venta_de_pruducto", "zoo", "fabrica"])) {
                $databases[] = $dbName;
            }
        }
        $conn->close();
    } catch (Exception $e) {
        error_log("Error al obtener bases de datos: " . $e->getMessage());
    }
    return $databases;
}

/**
 * Imprime las filas HTML para la tabla de bases de datos en databases.php.
 */
function displayDatabases() {
    $databases = getDatabases();
    if (empty($databases)) {
        echo '<tr><td colspan="3"><div class="alert alert-info" role="alert">No se encontraron bases de datos para mostrar.</div></td></tr>';
        return;
    }

    foreach ($databases as $dbName) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($dbName) . '</td>';
        echo '<td>MySQL</td>'; // Asumimos MySQL para todos porque todas son bases de datos MySQL
        echo '<td>';
        echo "<a class='btn edit' href='../tables/crear_tabla_from_db.php?dbName=" . htmlspecialchars($dbName) . "'>Crear Tabla</a>";
        echo "<a class='btn view' href='../tables/view_db.php?dbName=" . htmlspecialchars($dbName) . "'>Mostar las tablas</a>";
        echo "<a class='btn delete' href='eliminar_db.php?dbName=" . htmlspecialchars($dbName) . "'>Eliminar</a>";
        echo '</td>';
        echo '</tr>';
    }
}

/**
 * Crea una nueva base de datos.
 *
 * @param string $dbName Nombre de la base de datos a crear.
 * @return array Resultado de la operación (éxito/error y mensaje).
 */
function createDatabase($dbName) {
    if (empty($dbName) || !preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
        return ['success' => false, 'message' => 'Nombre de base de datos inválido. Solo se permiten letras, números y guiones bajos.'];
    }

    try {
        $conn = getDbConnection(); // Conectarse sin seleccionar DB para crear una nueva
        $sql = "CREATE DATABASE `" . $conn->real_escape_string($dbName) . "`";
        if ($conn->query($sql)) {
            $conn->close();
            return ['success' => true, 'message' => 'Base de datos "' . htmlspecialchars($dbName) . '" creada exitosamente.'];
        } else {
            $conn->close();
            return ['success' => false, 'message' => 'Error al crear la base de datos: ' . $conn->error];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o creación: ' . $e->getMessage()];
    }
}

/**
 * Elimina una base de datos.
 *
 * @param string $dbName Nombre de la base de datos a eliminar.
 * @return array Resultado de la operación.
 */
function dropDatabase($dbName) {
    if (empty($dbName) || !preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
        return ['success' => false, 'message' => 'Nombre de base de datos inválido.'];
    }
    // Prevenir eliminación de DBs del sistema o predefinidas
    if (in_array($dbName, ['information_schema', 'mysql', 'performance_schema', 'sys', 'phpmyadmin', 'test'])) {
        return ['success' => false, 'message' => 'No puedes eliminar bases de datos del sistema.'];
    }

    try {
        $conn = getDbConnection();
        $sql = "DROP DATABASE `" . $conn->real_escape_string($dbName) . "`";
        if ($conn->query($sql)) {
            $conn->close();
            return ['success' => true, 'message' => 'Base de datos "' . htmlspecialchars($dbName) . '" eliminada exitosamente.'];
        } else {
            $conn->close();
            return ['success' => false, 'message' => 'Error al eliminar la base de datos: ' . $conn->error];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o eliminación: ' . $e->getMessage()];
    }
}

?>