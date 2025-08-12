<?php
// Incluir las funciones de conexión a la base de datos
require_once __DIR__ . '/../database/db_functions.php';

/**
 * Obtiene la lista de tablas para una base de datos específica.
 *
 * @param string $dbName Nombre de la base de datos.
 * @return array Un array de nombres de tablas.
 */
function getTables($dbName) {
    $tables = [];
    if (empty($dbName)) {
        return $tables;
    }

    try {
        $conn = getDbConnection($dbName); // Conectarse a la DB específica
        $result = $conn->query("SHOW TABLES");
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }
        $conn->close();
    } catch (Exception $e) {
        error_log("Error al obtener tablas para DB '{$dbName}': " . $e->getMessage());
    }
    return $tables;
}

/**
 * Imprime las filas HTML para la tabla de tablas de una base de datos específica.
 *
 * @param string $dbName El nombre de la base de datos de la cual se quieren listar las tablas.
 */
function displayTablesForDb($dbName) {
    if (empty($dbName)) {
        echo '<tr><td colspan="3"><div class="alert alert-danger" role="alert">Error: No se ha especificado el nombre de la base de datos para ver sus tablas.</div></td></tr>';
        return;
    }
    $tables = getTables($dbName);

    if (empty($tables)) {
        echo '<tr><td colspan="3"><div class="alert alert-info" role="alert">No hay tablas en la base de datos "' . htmlspecialchars($dbName) . '".</div></td></tr>';
    } else {
        foreach ($tables as $tableName) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($tableName) . '</td>';
            echo '<td>' . htmlspecialchars($dbName) . '</td>';
            echo '<td   >'; // Espaciado para los botones

            // Enlace para "Editar" la tabla (modificar estructura)
            echo "<a class='btn edit' href='set_table_form.php?dbName=" . htmlspecialchars($dbName) .  '&tableName=' . urlencode($tableName) . "'>Editar</a>";
            // Enlace para "Eliminar" la tabla (corregido el error de sintaxis)
            echo '<a class="btn delete" href="eliminar_tabla.php?dbName=' . urlencode($dbName) . '&tableName=' . urlencode($tableName) . '" onclick="return confirm(\'¿Estás seguro de que quieres eliminar la tabla \'' . htmlspecialchars($tableName) . '\' de la base de datos \'' . htmlspecialchars($dbName) . '\'? Esta acción es irreversible.\');">Eliminar</a>';
            // Enlace para "Ver registros" de la tabla
            echo "<a class='btn view' href='../records/records.php?dbName=" . htmlspecialchars($dbName) .  '&tableName=' . urlencode($tableName) . "'>Ver registros</a>";

            echo '</td>';
            echo '</tr>';
        }
    }
}

/**
 * Crea una nueva tabla en una base de datos con columnas definidas dinámicamente.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla a crear.
 * @param array $columnDefinitions Array de arrays, donde cada array interno define una columna:
 * ['name' => 'nombre', 'type' => 'VARCHAR', 'length' => 255]
 * ['name' => 'edad', 'type' => 'INT']
 * @return array Resultado de la operación.
 */
function createTable($dbName, $tableName, $columnDefinitions) {
    if (empty($dbName) || empty($tableName) || !preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
        return ['success' => false, 'message' => 'Nombre de base de datos o tabla inválido.'];
    }
    if (empty($columnDefinitions) || !is_array($columnDefinitions)) {
        return ['success' => false, 'message' => 'No se han definido columnas para la tabla.'];
    }

    try {
        $conn = getDbConnection($dbName);
        $escapedTableName = $conn->real_escape_string($tableName);

        // Iniciar la definición de columnas con la clave primaria ID
        $columnsSql = ["id INT AUTO_INCREMENT PRIMARY KEY"];

        // Construir el SQL 
        foreach ($columnDefinitions as $col) {
            $colName = $conn->real_escape_string($col['name']);
            $colType = strtoupper($col['type']); // Asegurarse de que el tipo esté en mayúsculas

            $columnClause = "`{$colName}`";

            switch ($colType) {
                case 'INT':
                    $columnClause .= " INT";
                    break;
                case 'FLOAT':
                    $columnClause .= " FLOAT";
                    break;
                case 'DECIMAL':
                    $columnClause .= " DECIMAL(10, 2)"; 
                    break;
                case 'VARCHAR':
                    $length = (int)($col['length'] ?? 255);
                    if ($length <= 0 || $length > 65535) {
                        return ['success' => false, 'message' => "Longitud inválida para VARCHAR en columna '{$colName}'. Debe ser entre 1 y 65535."];
                    }
                    $columnClause .= " VARCHAR({$length})";
                    break;
                case 'DATE':
                    $columnClause .= " DATE";
                    break;
                default:
                    return ['success' => false, 'message' => "Tipo de dato no soportado para columna '{$colName}': {$colType}"];
            }
            $columnClause .= " NOT NULL"; // Por defecto, hacemos que las columnas sean NOT NULL

            $columnsSql[] = $columnClause;
        }

        $sql = "CREATE TABLE `{$escapedTableName}` (" . implode(", ", $columnsSql) . ")";

        if ($conn->query($sql)) {
            $conn->close();
            return ['success' => true, 'message' => 'Tabla "' . htmlspecialchars($tableName) . '" creada exitosamente en "' . htmlspecialchars($dbName) . '".'];
        } else {
            $conn->close();
            return ['success' => false, 'message' => 'Error al crear la tabla: ' . $conn->error];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o creación de tabla: ' . $e->getMessage()];
    }
}

/**
 * Elimina una tabla de una base de datos.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla a eliminar.
 * @return array Resultado de la operación.
 */
function dropTable($dbName, $tableName) {
    if (empty($dbName) || empty($tableName) || !preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
        return ['success' => false, 'message' => 'Nombre de base de datos o tabla inválido.'];
    }

    try {
        $conn = getDbConnection($dbName);
        $sql = "DROP TABLE `" . $conn->real_escape_string($tableName) . "`";
        if ($conn->query($sql)) {
            $conn->close();
            return ['success' => true, 'message' => 'Tabla "' . htmlspecialchars($tableName) . '" eliminada exitosamente de "' . htmlspecialchars($dbName) . '".'];
        } else {
            $conn->close();
            return ['success' => false, 'message' => 'Error al eliminar la tabla: ' . $conn->error];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o eliminación de tabla: ' . $e->getMessage()];
    }
}

/**
 * Obtiene la definición de las columnas de una tabla específica.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla.
 * @return array Un array de arrays asociativos con la definición de cada columna.
 * Ej: [['Field' => 'id', 'Type' => 'int(11)', 'Null' => 'NO', 'Key' => 'PRI', 'Default' => null, 'Extra' => 'auto_increment']]
 */
function getTableColumnsDefinition($dbName, $tableName) {
    $columnDefinitions = [];
    if (empty($dbName) || empty($tableName)) {
        return $columnDefinitions;
    }
    try {
        $conn = getDbConnection($dbName);
        $sql = "DESCRIBE `" . $conn->real_escape_string($tableName) . "`";
        $result = $conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $columnDefinitions[] = $row;
            }
        }
        $conn->close();
    } catch (Exception $e) {
        error_log("Error al obtener definición de columnas de '{$dbName}'.'{$tableName}': " . $e->getMessage());
    }
    return $columnDefinitions;
}

/**
 * Modifica la estructura de una tabla existente (añadir/modificar columnas).
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla a modificar.
 * @param array $currentColumnsDefinition Definición actual de las columnas de la tabla.
 * @param array $newColumnDefinitions Array de arrays con las nuevas definiciones de columnas
 * o modificaciones de las existentes.
 * @return array Resultado de la operación.
 */
function alterTable($dbName, $tableName, $currentColumnsDefinition, $newColumnDefinitions) {
    if (empty($dbName) || empty($tableName) || !preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
        return ['success' => false, 'message' => 'Nombre de base de datos o tabla inválido.'];
    }
    if (!is_array($newColumnDefinitions)) {
        return ['success' => false, 'message' => 'Definiciones de columnas inválidas.'];
    }

    try {
        $conn = getDbConnection($dbName);
        $escapedTableName = $conn->real_escape_string($tableName);
        $alterStatements = [];

        // Mapear columnas actuales para fácil acceso
        $currentColumnsMap = [];
        foreach ($currentColumnsDefinition as $col) {
            $currentColumnsMap[$col['Field']] = $col;
        }

        foreach ($newColumnDefinitions as $newCol) {
            $colName = $conn->real_escape_string(trim($newCol['name'] ?? ''));
            $colType = strtoupper(trim($newCol['type'] ?? ''));
            $colLength = (int)($newCol['length'] ?? 0);
            $isNew = filter_var($newCol['is_new'] ?? false, FILTER_VALIDATE_BOOLEAN); // Indica si es una columna nueva

            // Validación básica
            if (empty($colName) || empty($colType) || !preg_match('/^[a-zA-Z0-9_]+$/', $colName)) {
                $conn->close();
                return ['success' => false, 'message' => "Definición de columna inválida (nombre o tipo faltante/inválido) para '{$colName}'."];
            }
            if ($colType === 'VARCHAR' && ($colLength <= 0 || $colLength > 65535)) {
                $conn->close();
                return ['success' => false, 'message' => "Longitud inválida para VARCHAR en columna '{$colName}'. Debe ser entre 1 y 65535."];
            }

            $columnDefinitionSql = "`{$colName}` ";
            switch ($colType) {
                case 'INT':     $columnDefinitionSql .= "INT"; break;
                case 'FLOAT':   $columnDefinitionSql .= "FLOAT"; break;
                case 'DECIMAL': $columnDefinitionSql .= "DECIMAL(10, 2)"; break;
                case 'VARCHAR': $columnDefinitionSql .= "VARCHAR({$colLength})"; break;
                case 'DATE':    $columnDefinitionSql .= "DATE"; break;
                default:
                    $conn->close();
                    return ['success' => false, 'message' => "Tipo de dato no soportado para columna '{$colName}': {$colType}"];
            }
            $columnDefinitionSql .= " NOT NULL"; // Puedes hacer esto configurable si es necesario

            if ($isNew) {
                // Añadir nueva columna
                $alterStatements[] = "ADD COLUMN {$columnDefinitionSql}";
            } else {
                // Modificar columna existente (solo si el tipo o la longitud han cambiado)
                // Debemos comparar con la definición actual para evitar ALTER TABLE innecesarios
                if (isset($currentColumnsMap[$colName])) {
                    $currentCol = $currentColumnsMap[$colName];
                    $currentType = strtoupper(explode('(', $currentCol['Type'])[0]); // Ej: 'int(11)' -> 'INT'
                    $currentLength = 0;
                    if ($currentType === 'VARCHAR' && preg_match('/VARCHAR\((\d+)\)/', $currentCol['Type'], $matches)) {
                        $currentLength = (int)$matches[1];
                    }

                    // Comparar si el tipo o la longitud (para VARCHAR) ha cambiado
                    $typeChanged = ($currentType !== $colType);
                    $lengthChanged = ($colType === 'VARCHAR' && $currentLength !== $colLength);

                    if ($typeChanged || $lengthChanged) {
                        $alterStatements[] = "MODIFY COLUMN {$columnDefinitionSql}";
                    }
                } else {
                    // Podríamos considerar esto un error o tratarlo como ADD si no se encontró
                    error_log("Intentando modificar columna '{$colName}' que no existe y no está marcada como nueva.");
                }
            }
        }

        if (empty($alterStatements)) {
            $conn->close();
            return ['success' => true, 'message' => 'No se detectaron cambios en la estructura de la tabla.'];
        }

        // Ejecutar las sentencias ALTER TABLE
        $sql = "ALTER TABLE `{$escapedTableName}` " . implode(", ", $alterStatements);

        if ($conn->query($sql)) {
            $conn->close();
            return ['success' => true, 'message' => 'Tabla "' . htmlspecialchars($tableName) . '" modificada exitosamente.'];
        } else {
            $conn->close();
            return ['success' => false, 'message' => 'Error al modificar la tabla: ' . $conn->error];
        }

    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o modificación de tabla: ' . $e->getMessage()];
    }
}
?>