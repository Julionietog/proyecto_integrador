<?php
include('db_functions.php'); // Incluye las funciones de base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbName = trim($_POST['dbName']); // Obtiene y limpia el nombre de la DB
    
    $result = createDatabase($dbName); // Llama a la función para crear la DB
    
    // Redirige con un mensaje de éxito o error
    if ($result['success']) {
        header('Location: databases.php?success=1&message=' . urlencode($result['message']));
    } else {
        header('Location: databases.php?error=1&message=' . urlencode($result['message']));
    }
    exit();
} else {
    // Si se accede directamente sin POST, redirigir con un error
    header('Location: databases.php?error=1&message=' . urlencode('Acceso inválido para crear base de datos.'));
    exit();
}
?>