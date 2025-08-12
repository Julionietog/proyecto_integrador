<?php
include("db_functions.php"); // Incluye nuestro nuevo archivo de funciones de DB
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CRUD - Bases de Datos</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.png"> </head>
<body>
    <header>
        <div class="container">
            <div class="logo_container">
                <img src="../img/logo.png" alt="logo">
            </div>
            <h1>Proyecto CRUD</h1>
            <nav>
                <ul>
                    <li><a href="databases.php">Bases de Datos</a></li>
                    <li><a href="../tables/view_db.php">Tablas</a></li> <li><a href="../records/records.php">Registros</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">

        <section id="databases" class="crud-section">
            <h2>Gestión de Bases de Datos</h2>
            <form class="crud-form" action="crear_db.php" method="post">
                <h3>Modificación de la Base de</h3>
                <label for="newDbName">Nuevo nombre:</label>
                <input type="text" id="newDbName" name="newDbName" required>

                <label for="oldDbName">Nombre de la DB a Modificar:</label>
                <input type="text" id="oldDbName" name="oldDbName" readonly value="<?php echo isset($_GET['dbName']) ? htmlspecialchars($_GET['dbName']) : ''; ?>">

                <button type="submit" class="btn primary">Guardar</button>
                <button type="button" id="cancelar" class="btn secondary cancel" >Cancelar</button>
            </form>

        </section>
    </main>

    <script>
        // Manejo del botón de cancelar
        document.getElementById('cancelar').addEventListener('click', function() {
            window.location.href = 'databases.php'; // Redirige a la lista de bases de datos
        });
   
    </script>
</body>
</html>