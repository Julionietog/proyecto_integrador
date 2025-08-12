<?php
include("table_functions.php"); // Incluye archivo de funciones de tablas
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CRUD - Tablas</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.png">
    <style>
        /* Estilos básicos para los campos dinámicos */
        .column-field {
            display: flex;
            flex-wrap: wrap; /* Permite que los elementos se envuelvan a la siguiente línea */
            gap: 10px;
            margin-bottom: 15px;
            align-items: flex-end; /* Alinea los elementos en la parte inferior */
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
        }
        .column-field label {
            flex-basis: 100%; /* Las etiquetas ocupan todo el ancho */
            margin-bottom: 5px;
        }
        .column-field input[type="text"],
        .column-field select {
            flex: 1; /* Permite que los inputs se expandan */
            min-width: 120px; /* Ancho mínimo para que no se compriman demasiado */
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .column-field .varchar-length-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .column-field .varchar-length-group input {
            width: 80px; /* Ancho fijo para el campo de longitud */
        }
        .column-field .remove-column-btn {
            background-color: #dc3545; /* Rojo */
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
            height: fit-content; /* Se ajusta al contenido */
        }
        .column-field .remove-column-btn:hover {
            background-color: #c82333;
        }
    </style>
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
                    <li><a  href="../manual.pdf" download="../manual.pdf">Descargar Manual</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">

        <section id="tables" class="crud-section">
            <?php
            // Recopila el nombre de la base de datos de la URL
            $currentDbName = $_GET['dbName'] ?? '';
            echo '<h2>Tablas en la Base de Datos: <span class="text-primary">' . htmlspecialchars($currentDbName) . '</span></h2>';
            ?>
            <p><a href="../database/databases.php" class="btn btn-secondary mt-3">Volver a Bases de Datos</a></p>

            <button class="btn primary" id="createTableBtn">Crear Nueva Tabla</button>

            <form class="crud-form hidden" action="crear_tabla.php" method="post">
                <h3>Formulario de Creación de Tabla</h3>
                <label for="tableName">Nombre de la Tabla:</label>
                <input type="text" id="tableName" name="tableName" required>
                <input type="hidden" name="dbName" value="<?php echo htmlspecialchars($currentDbName); ?>">

                <h4>Definición de Columnas:</h4>
                <div id="columnsContainer">
                    <p>La columna 'id INT AUTO_INCREMENT PRIMARY KEY' se añadirá automáticamente.</p>
                </div>
                <button type="button" class="btn secondary" id="addColumnBtn">Añadir Columna</button>
                <br><br>

                <button type="submit" class="btn primary">Crear Tabla</button>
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
                        <?php
                            // Llama a la función para mostrar las tablas de la DB seleccionada
                            displayTablesForDb($currentDbName);
                        ?>
                    </tbody>
                </table>
            </div>
        </section>


    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const createTableBtn = document.getElementById('createTableBtn');
            const createTableForm = document.querySelector('#tables .crud-form');
            const cancelBtn = createTableForm.querySelector('.cancel');
            const addColumnBtn = document.getElementById('addColumnBtn');
            const columnsContainer = document.getElementById('columnsContainer');
            let columnIndex = 0; // Para dar nombres únicos a los campos de las columnas

            // Función para añadir un nuevo conjunto de campos de columna
            function addColumnField() {
                const columnDiv = document.createElement('div');
                columnDiv.classList.add('column-field');
                columnDiv.innerHTML = `
                    <label>Nombre de Columna:</label>
                    <input type="text" name="columns[${columnIndex}][name]" placeholder="ej. nombre_producto" required>

                    <label>Tipo de Dato:</label>
                    <select name="columns[${columnIndex}][type]" class="column-type-select" required>
                        <option value="">Selecciona tipo</option>
                        <option value="INT">INT</option>
                        <option value="FLOAT">FLOAT</option>
                        <option value="DECIMAL">DECIMAL</option>
                        <option value="VARCHAR">VARCHAR</option>
                        <option value="DATE">DATE</option>
                        </select>

                    <div class="varchar-length-group hidden">
                        <label>Longitud (VARCHAR):</label>
                        <input type="number" name="columns[${columnIndex}][length]" placeholder="ej. 255" min="1" max="65535">
                    </div>

                    <button type="button" class="btn remove-column-btn">X</button>
                `;

                columnsContainer.appendChild(columnDiv);

                // Lógica para mostrar/ocultar el campo de longitud para VARCHAR
                const typeSelect = columnDiv.querySelector('.column-type-select');
                const varcharLengthGroup = columnDiv.querySelector('.varchar-length-group');
                const varcharLengthInput = varcharLengthGroup.querySelector('input[type="number"]');

                typeSelect.addEventListener('change', () => {
                    if (typeSelect.value === 'VARCHAR') {
                        varcharLengthGroup.classList.remove('hidden');
                        varcharLengthInput.setAttribute('required', 'required'); // Hacerlo requerido si es VARCHAR
                    } else {
                        varcharLengthGroup.classList.add('hidden');
                        varcharLengthInput.removeAttribute('required'); // No requerido para otros tipos
                        varcharLengthInput.value = ''; // Limpiar el valor
                    }
                });

                // Lógica para eliminar la columna
                columnDiv.querySelector('.remove-column-btn').addEventListener('click', () => {
                    columnDiv.remove();
                });

                columnIndex++;
            }

            // Mostrar/ocultar el formulario principal de creación de tabla
            if (createTableBtn && createTableForm && cancelBtn) {
                createTableBtn.addEventListener('click', () => {
                    createTableForm.classList.remove('hidden');
                });

                cancelBtn.addEventListener('click', () => {
                    createTableForm.classList.add('hidden');
                    createTableForm.reset();
                    // Limpiar campos dinámicos al cancelar
                    columnsContainer.innerHTML = '<p>La columna \'id INT AUTO_INCREMENT PRIMARY KEY\' se añadirá automáticamente.</p>';
                    columnIndex = 0; // Resetear el índice
                });
            }

            // Evento para el botón "Añadir Columna"
            if (addColumnBtn) {
                addColumnBtn.addEventListener('click', addColumnField);
            }
        });
    </script>
</body>
</html>