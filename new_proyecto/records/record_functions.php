<?php
// Incluir las funciones de conexión a la base de datos
require_once __DIR__ . '/../database/db_functions.php';

/**
 * Obtiene los registros de una tabla específica.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla.
 * @return array Un array de arrays asociativos con los registros.
 */
function getRecords($dbName, $tableName) {
    $records = [];
    if (empty($dbName) || empty($tableName)) {
        return $records;
    }
    try {
        $conn = getDbConnection($dbName);
        $sql = "SELECT * FROM `" . $conn->real_escape_string($tableName) . "` LIMIT 100"; // Límite para evitar sobrecarga
        $result = $conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $records[] = $row;
            }
        }
        $conn->close();
    } catch (Exception $e) {
        error_log("Error al obtener registros de '{$dbName}'.'{$tableName}': " . $e->getMessage());
    }
    return $records;
}

/**
 * Obtiene un único registro de una tabla por su ID.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla.
 * @param int $recordId ID del registro a obtener.
 * @return array|null Un array asociativo con el registro, o null si no se encuentra.
 */
function getRecordById($dbName, $tableName, $recordId) {
    if (empty($dbName) || empty($tableName) || empty($recordId)) {
        return null;
    }
    try {
        $conn = getDbConnection($dbName);
        $sql = "SELECT * FROM `" . $conn->real_escape_string($tableName) . "` WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $recordId);
        $stmt->execute();
        $result = $stmt->get_result();
        $record = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $record;
    } catch (Exception $e) {
        error_log("Error al obtener registro por ID de '{$dbName}'.'{$tableName}': " . $e->getMessage());
        return null;
    }
}

/**
 * Obtiene los nombres de las columnas de una tabla específica.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla.
 * @return array Un array de strings con los nombres de las columnas.
 */
function getTableColumns($dbName, $tableName) {
    $columns = [];
    if (empty($dbName) || empty($tableName)) {
        return $columns;
    }
    try {
        $conn = getDbConnection($dbName);
        // Usar DESCRIBE o SHOW COLUMNS para obtener la estructura de la tabla
        $sql = "DESCRIBE `" . $conn->real_escape_string($tableName) . "`";
        $result = $conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $columns[] = $row['Field']; // 'Field' es el nombre de la columna en el resultado de DESCRIBE
            }
        }
        $conn->close();
    } catch (Exception $e) {
        error_log("Error al obtener columnas de '{$dbName}'.'{$tableName}': " . $e->getMessage());
    }
    return $columns;
}

/**
 * Añade un nuevo registro a una tabla.
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla.
 * @param array $data Array asociativo de datos a insertar.
 * @return array Resultado de la operación.
 */
function addRecord($dbName, $tableName, $data) {
    if (empty($dbName) || empty($tableName) || empty($data)) {
        return ['success' => false, 'message' => 'Faltan datos para añadir el registro.'];
    }

    try {
        $conn = getDbConnection($dbName);
        $columns = array_keys($data);
        $values = array_values($data);
        
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $columnNames = implode('`, `', $columns);

        $sql = "INSERT INTO `" . $conn->real_escape_string($tableName) . "` (`{$columnNames}`) VALUES ({$placeholders})";
        
        $stmt = $conn->prepare($sql);

        // Determinar los tipos de datos para bind_param (simplificado)
        $types = '';
        foreach ($values as $value) {
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_float($value)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            return ['success' => true, 'message' => 'Registro añadido exitosamente.'];
        } else {
            $stmt->close();
            $conn->close();
            return ['success' => false, 'message' => 'Error al añadir registro: ' . $stmt->error];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o inserción de registro: ' . $e->getMessage()];
    }
}

/**
 * Actualiza un registro en una tabla por su ID.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla.
 * @param int $recordId ID del registro a actualizar.
 * @param array $data Array asociativo de datos a actualizar (clave => valor).
 * @return array Resultado de la operación.
 */
function updateRecord($dbName, $tableName, $recordId, $data) {
    if (empty($dbName) || empty($tableName) || empty($recordId) || empty($data)) {
        return ['success' => false, 'message' => 'Faltan datos para actualizar el registro.'];
    }

    try {
        $conn = getDbConnection($dbName);
        $setClauses = [];
        $values = [];
        $types = '';

        foreach ($data as $column => $value) {
            $setClauses[] = "`" . $conn->real_escape_string($column) . "` = ?";
            $values[] = $value;
            // Determinar tipo para bind_param
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_float($value)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }

        $sql = "UPDATE `" . $conn->real_escape_string($tableName) . "` SET " . implode(', ', $setClauses) . " WHERE id = ?";
        
        $stmt = $conn->prepare($sql);

        // Añadir el ID al final de los valores y su tipo
        $values[] = $recordId;
        $types .= 'i'; // El ID es un entero

        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            return ['success' => true, 'message' => 'Registro actualizado exitosamente.'];
        } else {
            $stmt->close();
            $conn->close();
            return ['success' => false, 'message' => 'Error al actualizar registro: ' . $stmt->error];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o actualización de registro: ' . $e->getMessage()];
    }
}

/**
 * Elimina un registro de una tabla por su ID.
 *
 * @param string $dbName Nombre de la base de datos.
 * @param string $tableName Nombre de la tabla.
 * @param int $recordId ID del registro a eliminar.
 * @return array Resultado de la operación.
 */
function deleteRecord($dbName, $tableName, $recordId) {
    if (empty($dbName) || empty($tableName) || empty($recordId)) {
        return ['success' => false, 'message' => 'Faltan datos para eliminar el registro.'];
    }

    try {
        $conn = getDbConnection($dbName);
        $sql = "DELETE FROM `" . $conn->real_escape_string($tableName) . "` WHERE id = ?"; 
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $recordId);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            return ['success' => true, 'message' => 'Registro eliminado exitosamente.'];
        } else {
            $stmt->close();
            $conn->close();
            return ['success' => false, 'message' => 'Error al eliminar registro: ' . $stmt->error];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error de conexión o eliminación de registro: ' . $e->getMessage()];
    }
}
?>