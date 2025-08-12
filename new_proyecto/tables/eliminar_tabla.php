<?php
require_once 'table_functions.php';

if (isset($_GET['dbName']) && isset($_GET['tableName'])) {
    $dbName = $_GET['dbName'];
    $tableName = $_GET['tableName'];
    
    $result = dropTable($dbName, $tableName);
    
    if ($result['success']) {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&success=1&message=' . urlencode($result['message']));
    } else {
        header('Location: view_db.php?dbName=' . urlencode($dbName) . '&error=1&message=' . urlencode($result['message']));
    }
    exit();
} else {
    header('Location: ../database/databases.php?error=1&message=' . urlencode('No se especificó la base de datos o tabla a eliminar.'));
    exit();
}
?>