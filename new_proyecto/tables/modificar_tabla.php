<?php
require_once 'table_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbName = trim($_POST['dbName'] ?? '');
    $tableName = trim($_POST['tableName'] ?? '');
    $newColumnDefinitions = $_POST['columns'] ?? []; // Columnas del formulario (existentes y nuevas)

    if (empty($dbName) || empty($tableName)) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode('Faltan el nombre de la base de datos o de la tabla.'));
        exit();
    }

    // Primero, obtener la definición actual de la tabla desde la base de datos
    $currentColumnsDefinition = getTableColumnsDefinition($dbName, $tableName);

    if (empty($currentColumnsDefinition)) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode('La tabla no existe o no tiene columnas.'));
        exit();
    }

    // Llamar a la función alterTable
    $result = alterTable($dbName, $tableName, $currentColumnsDefinition, $newColumnDefinitions);

    if ($result['success']) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&success=true&message=' . urlencode($result['message']));
    } else {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=true&message=' . urlencode($result['message']));
    }
    exit();
} else {
    header('Location: view_db.php?error=true&message=' . urlencode('Acceso inválido para modificar tabla.'));
    exit();
}
?>