<?php
// Incluir las funciones de tabla para obtener el nombre de las columnas si es necesario
require_once __DIR__ . '/../tables/table_functions.php';
// Incluir las funciones de registro
require_once 'record_functions.php';

$dbName = $_GET['dbName'] ?? '';
$tableName = $_GET['tableName'] ?? '';
$id = $_GET["id"] ?? '';

// Obtener el registro específico a modificar
$recordToModify = getRecordById($dbName, $tableName, $id);

// Si no se encuentra el registro, redirigir o mostrar un error
// if (!$recordToModify) {
//     header("Location: records.php?dbName=" . urlencode($dbName) . "&tableName=" . urlencode($tableName) . "&error=true&message=" . urlencode("Registro no encontrado."));
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CRUD - Modificar Registro</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.png">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo_container">
                <img src="../img/logo.png" alt="logo">
            </div>
            <h1>Proyecto CRUD</h1>
            <nav>
                <ul>
                    <li><a href="../index.html">Inicio</a></li>
                    <li><a href="../sobre_nosotros.html">Sobre nosotros</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
     <?php
        // if (isset($_GET['success'])) {
        //     echo '<div class="alert alert-success">' . htmlspecialchars($_GET['message']) . '</div>';
        // }
        // if (isset($_GET['error'])) {
        //     echo '<div class="alert alert-danger">' . htmlspecialchars($_GET['message']) . '</div>';
        // }
        ?> 
        <section id="records" class="crud-section">
            <h2>Modificar Registro en Tabla: <span class="text-primary"><?php echo htmlspecialchars($tableName); ?></span> (Base de Datos: <span class="text-primary"><?php echo htmlspecialchars($dbName); ?></span>)</h2>
            <p><a href="records.php?dbName=<?php echo urlencode($dbName); ?>&tableName=<?php echo urlencode($tableName); ?>" class="btn btn-secondary mt-3">Volver a Registros</a></p>

            <form class="crud-form" action="modificar_registro.php" method="post">
                <h3>Formulario de Modificación de Registro</h3>
                <input type="hidden" name="dbName" value="<?php echo htmlspecialchars($dbName); ?>">
                <input type="hidden" name="tableName" value="<?php echo htmlspecialchars($tableName); ?>">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                
                <?php
                // Generar campos de formulario dinámicamente a partir de los datos del registro
                foreach ($recordToModify as $columnName => $value) {
                    // Excluir la columna 'id' para que no sea editable,
                    if ($columnName === 'id') {
                        echo '<label for="' . htmlspecialchars($columnName) . '">' . htmlspecialchars(ucfirst($columnName)) . ':</label>';
                        echo '<input type="text" id="' . htmlspecialchars($columnName) . '" name="' . htmlspecialchars($columnName) . '" value="' . htmlspecialchars($value) . '" readonly><br>';
                    } else {
                        echo '<label for="' . htmlspecialchars($columnName) . '">' . htmlspecialchars(ucfirst($columnName)) . ':</label>';
                        echo '<input type="text" id="' . htmlspecialchars($columnName) . '" name="' . htmlspecialchars($columnName) . '" value="' . htmlspecialchars($value) . '" required><br>';
                    }
                }
                ?>

                <button type="submit" class="btn primary">Guardar Cambios</button>
                <a href="records.php?dbName=<?php echo urlencode($dbName); ?>&tableName=<?php echo urlencode($tableName); ?>" class="btn secondary">Cancelar</a>
            </form>
        </section>
    </main>
</body>
</html>