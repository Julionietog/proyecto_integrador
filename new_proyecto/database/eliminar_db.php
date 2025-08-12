<?php
include ("db_functions.php"); // Incluye las funciones de base de datos

if (isset($_GET['dbName'])) { // Verifica si el nombre de la DB fue pasado por GET
    $dbName = $_GET['dbName'];
    
    $result = dropDatabase($dbName); // Llama a la función para eliminar la DB
    
    // Redirige con un mensaje de éxito o error
    if ($result['success']) {
        header('Location: databases.php?success=1&message=' . urlencode($result['message']));
    } else {
        header('Location: databases.php?error=1&message=' . urlencode($result['message']));
    }
    exit();
} else {
    // Si no se especifica la DB, redirigir con un error
    header('Location: databases.php?error=1&message=' . urlencode('No se especificó el nombre de la base de datos a eliminar.'));
    exit();
}
?>