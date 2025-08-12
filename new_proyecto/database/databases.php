<?php
include("db_functions.php"); // Incluye nuestro archivo de funciones de DB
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
                <ul>
                    <li><a href="../index.html">Inicio</a></li>
                    <li><a href="../sobre_nosotros.html">Sobre nosotros</a></li>
                    <li><a  href="../manual.pdf" download="../manual.pdf">Descargar Manual</a></li>
                </ul>
        </div>
    </header>
    <main class="container">

        <section id="databases" class="crud-section">
            <h2>Gestión de Bases de Datos</h2>
            <button class="btn primary" id="createDbBtn">Crear Nueva Base de Datos</button>
            <form class="crud-form hidden" action="crear_db.php" method="post">
                <h3>Formulario de Base de Datos</h3>
                <label for="dbName">Nombre:</label>
                <input type="text" id="dbName" name="dbName" required>

                <button type="submit" class="btn primary">Guardar</button>
                <button type="button" class="btn secondary cancel">Cancelar</button>
            </form>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Motor</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        displayDatabases(); // Llama a la función para mostrar las bases de datos
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        // Script para mostrar/ocultar el formulario de creación de DB
        document.addEventListener('DOMContentLoaded', () => {
            const createDbBtn = document.getElementById('createDbBtn');
            const createDbForm = document.querySelector('#databases .crud-form');
            const cancelBtn = createDbForm.querySelector('.cancel');

            if (createDbBtn && createDbForm && cancelBtn) { // Verificar si los elementos existen
                createDbBtn.addEventListener('click', () => {
                    createDbForm.classList.remove('hidden');
                });

                cancelBtn.addEventListener('click', () => {
                    createDbForm.classList.add('hidden');
                    createDbForm.reset(); // Limpiar campos del formulario
                });
            }
        });
    </script>
</body>
</html>