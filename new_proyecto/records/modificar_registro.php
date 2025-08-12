<?php
require_once 'record_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbName = $_POST['dbName'] ?? '';
    $tableName = $_POST['tableName'] ?? '';
    $recordId = $_POST['id'] ?? '';

    // Clonar el array $_POST y quitar los campos que no son de columna
    $dataToUpdate = $_POST;
    unset($dataToUpdate['dbName']);
    unset($dataToUpdate['tableName']);
    unset($dataToUpdate['id']);

    // Asegurarse de que el ID sea un entero
    $recordId = (int)$recordId;

    if (!empty($dbName) && !empty($tableName) && $recordId > 0 && !empty($dataToUpdate)) {
        $result = updateRecord($dbName, $tableName, $recordId, $dataToUpdate);

        if ($result['success']) {
            header("Location: records.php?dbName=" . urlencode($dbName) . "&tableName=" . urlencode($tableName) . "&success=true&message=" . urlencode($result['message']));
            exit();
        } else {
            header("Location: records.php?dbName=" . urlencode($dbName) . "&tableName=" . urlencode($tableName) . "&error=true&message=" . urlencode($result['message']));
            exit();
        }
    } else {
        header("Location: records.php?dbName=" . urlencode($dbName) . "&tableName=" . urlencode($tableName) . "&error=true&message=" . urlencode("Datos insuficientes para actualizar el registro."));
        exit();
    }
} else {
    // Si se accede directamente sin POST, redirigir
    header("Location: records.php");
    exit();
}
?>