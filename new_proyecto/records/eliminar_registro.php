<?php
require_once __DIR__ . '/../database/db_functions.php'; // Necesario para getDbConnection()
require_once 'record_functions.php';

if (isset($_GET['dbName']) && isset($_GET['tableName']) && isset($_GET['id'])) {
    $dbName = $_GET['dbName'];
    $tableName = $_GET['tableName'];
    $recordId = $_GET['id'];
    
    if (empty($dbName) || empty($tableName) || empty($recordId)) {
        header('Location: records.php?dbName=' . urlencode($dbName) . '&tableName=' . urlencode($tableName) . '&error=1&message=' . urlencode('Faltan datos para eliminar el registro.'));
        exit();
    }

    $result = deleteRecord($dbName, $tableName, $recordId);
    
    if ($result['success']) {
        header('Location: records.php?dbName=' . urlencode($dbName) . '&tableName=' . urlencode($tableName) . '&success=1&message=' . urlencode($result['message']));
    } else {
        header('Location: records.php?dbName=' . urlencode($dbName) . '&tableName=' . urlencode($tableName) . '&error=1&message=' . urlencode($result['message']));
    }
    exit();
} else {
    header('Location: ../database/databases.php?error=1&message=' . urlencode('No se especificó el registro a eliminar.'));
    exit();
}
?>