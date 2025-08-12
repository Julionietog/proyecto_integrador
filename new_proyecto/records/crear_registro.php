<?php
// Incluir las funciones de registro
require_once 'record_functions.php'; //

// Verificar si la solicitud es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener el nombre de la base de datos y la tabla
    $dbName = $_POST['dbName'] ?? ''; //
    $tableName = $_POST['tableName'] ?? ''; //

    // Inicializar el array para los datos del nuevo registro
    $dataToInsert = []; //

    // Iterar sobre todos los datos enviados por POST
    foreach ($_POST as $key => $value) {
        // Excluir 'dbName' y 'tableName' 
        if ($key !== 'dbName' && $key !== 'tableName' && $key !== 'id') {
            // Asignar el valor al array de datos a insertar, usando el nombre del campo como clave
            $dataToInsert[$key] = $value; //
        }
    }

    // Verificar que se hayan recibido los datos y que haya datos para insertar
    if (!empty($dbName) && !empty($tableName) && !empty($dataToInsert)) {
        // Llamar a la función addRecord para insertar el registro
        $result = addRecord($dbName, $tableName, $dataToInsert); //

        if ($result['success']) {
            // Redirigir de vuelta a records.php con mensaje de éxito
            header("Location: records.php?dbName=" . urlencode($dbName) . "&tableName=" . urlencode($tableName) . "&success=true&message=" . urlencode($result['message'])); //
            exit(); //
        } else {
            // Redirigir de vuelta a records.php con mensaje de error
            header("Location: records.php?dbName=" . urlencode($dbName) . "&tableName=" . urlencode($tableName) . "&error=true&message=" . urlencode($result['message'])); //
            exit(); //
        }
    } else {
        // Redirigir con error si faltan datos
        header("Location: records.php?dbName=" . urlencode($dbName) . "&tableName=" . urlencode($tableName) . "&error=true&message=" . urlencode("Datos insuficientes para añadir el registro.")); //
        exit(); //
    }
} else {
    // Si se accede directamente sin POST, redirigir a la pagina anterior
    header("Location: records.php"); //
    exit(); //
}
?>