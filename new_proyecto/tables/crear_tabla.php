<?php
require_once 'table_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbName = trim($_POST['dbName']);
    $tableName = trim($_POST['tableName']);
    $columnDefinitions = $_POST['columns'] ?? []; // Captura el array de definiciones de columnas

    if (empty($dbName) || empty($tableName)) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode('Faltan el nombre de la base de datos o de la tabla.'));
        exit();
    }

    // Validar el nombre de la tabla
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode('Nombre de tabla inválido. Solo se permiten letras, números y guiones bajos.'));
        exit();
    }

    // Validar que se hayan definido al menos algunas columnas (además del ID auto-generado)
    if (empty($columnDefinitions)) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode('Debes definir al menos una columna para la nueva tabla (adicional al ID).'));
        exit();
    }

    // Limpiar y validar las definiciones de columnas
    $validatedColumns = [];
    foreach ($columnDefinitions as $col) {
        $colName = trim($col['name'] ?? '');
        $colType = trim(strtoupper($col['type'] ?? '')); // Asegurarse de que el tipo esté en mayúsculas
        $colLength = (int)($col['length'] ?? 0); // La longitud es solo para VARCHAR

        // Validación básica de los datos de la columna
        if (empty($colName) || empty($colType) || !preg_match('/^[a-zA-Z0-9_]+$/', $colName)) {
            header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode('Definición de columna inválida (nombre o tipo faltante/inválido).'));
            exit();
        }

        // Si es VARCHAR, la longitud es obligatoria y debe ser positiva
        if ($colType === 'VARCHAR' && ($colLength <= 0 || $colLength > 65535)) {
            header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode('La longitud para VARCHAR debe ser un número entre 1 y 65535.'));
            exit();
        }

        $validatedColumns[] = [
            'name' => $colName,
            'type' => $colType,
            'length' => ($colType === 'VARCHAR' ? $colLength : null) // Solo guardar longitud si es VARCHAR
        ];
    }

    // Llamar a la función createTable con las definiciones de columnas validadas
    $result = createTable($dbName, $tableName, $validatedColumns);

    if ($result['success']) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&success=true&message=' . urlencode($result['message']));
    } else {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode($result['message']));
    }
    exit();
} else {
    header('Location: ../database/databases.php?error=true&message=' . urlencode('Acceso inválido para crear tabla.'));
    exit();
}
?>