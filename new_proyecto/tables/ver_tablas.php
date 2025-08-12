<?php 
include("view_tablas_general.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CRUD</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="img/logo.png">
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
                    <li><a href="../database/databases.php">Bases de Datos</a></li>
                    <li><a href="tables.php">Tablas</a></li>
                    <li><a href="../records/records.php">Registros</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
   

        <!-- Sección para la gestión de tablas y registros -->
        <section id="tables" class="crud-section hidden">
            <h2>Gestión de Tablas</h2>
            <button class="btn primary">Crear Nueva Tabla</button>
            <form class="crud-form hidden">
                <h3>Formulario de Tabla</h3>
                <label for="tableName">Nombre:</label>
                <input type="text" id="tableName" name="tableName" required>
                <label for="tableDb">Base de Datos:</label>
                <select id="tableDb" name="tableDb">
                    
                <!--Mostar las DB Disponibles-->
                <?php 
                    mostrarOpcionesDB();
                ?>
                </select>
                <button type="submit" class="btn primary">Guardar</button>
                <button type="button" class="btn secondary cancel">Cancelar</button>
            </form>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Base de Datos</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <!--//Mostrar las tablas-->
                            <?php mostrarTablas() ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- <footer>
        <div class="container">
            <p>&copy; 2025 Gestor CRUD de Bases de Datos. Todos los derechos reservados por RAJU TECHNOLOGY.</p>
        </div>
    </footer> -->

    <script>

    </script>
</body>
</html>