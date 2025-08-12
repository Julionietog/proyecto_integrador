<?php
// Incluir las funciones de tabla
require_once 'table_functions.php';

$dbName = $_GET['dbName'] ?? '';
$tableName = $_GET['tableName'] ?? '';

// Obtener la definición actual de las columnas de la tabla
$currentColumns = getTableColumnsDefinition($dbName, $tableName);

// Si la tabla no existe o no tiene columnas, redirigir
if (empty($currentColumns)) {
    header("Location: view_db.php?dbName=" . urlencode($dbName) . "&error=true&message=" . urlencode("No se pudo cargar la estructura de la tabla o no existe."));
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CRUD - Modificar Tabla</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.png">
    <style>
        /* Estilos básicos para los campos dinámicos (igual que en view_db.php) */
        .column-field {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
            align-items: flex-end;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .column-field.new-column {
            border-color: #28a745; /* Borde verde para nuevas columnas */
            background-color: #e6ffe6; /* Fondo más claro para nuevas columnas */
        }
        .column-field label {
            flex-basis: 100%;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .column-field input[type="text"],
        .column-field input[type="number"],
        .column-field select {
            flex: 1;
            min-width: 120px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box; /* Incluir padding y borde en el ancho total */
        }
        .column-field .varchar-length-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .column-field .varchar-length-group input {
            width: 80px;
        }
        .column-field .remove-column-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
            height: fit-content;
        }
        .column-field .remove-column-btn:hover {
            background-color: #c82333;
        }
        .column-field .info-text {
            flex-basis: 100%;
            font-size: 0.85em;
            color: #666;
            margin-top: -5px;
            margin-bottom: 5px;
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
                    <li><a href="../database/databases.php">Bases de Datos</a></li>
                    <li><a href="view_db.php">Tablas</a></li>
                    <li><a href="../records/records.php">Registros</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_GET['message']) . '</div>';
        }
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-danger">' . htmlspecialchars($_GET['message']) . '</div>';
        }
        ?>
        <section id="tables" class="crud-section">
            <h2>Modificar Estructura de Tabla: <span class="text-primary"><?php echo htmlspecialchars($tableName); ?></span> (Base de Datos: <span class="text-primary"><?php echo htmlspecialchars($dbName); ?></span>)</h2>
            <p><a href="view_db.php?dbName=<?php echo urlencode($dbName); ?>" class="btn btn-secondary mt-3">Volver a Tablas</a></p>

            <form class="crud-form" action="modificar_tabla.php" method="post">
                <input type="hidden" name="dbName" value="<?php echo htmlspecialchars($dbName); ?>">
                <input type="hidden" name="tableName" value="<?php echo htmlspecialchars($tableName); ?>">

                <h4>Columnas Existentes y Nuevas:</h4>
                <div id="columnsContainer">
                    </div>
                <button type="button" class="btn secondary" id="addColumnBtn">Añadir Nueva Columna</button>
                <br><br>

                <button type="submit" class="btn primary">Guardar Cambios</button>
                <a href="view_db.php?dbName=<?php echo urlencode($dbName); ?>" class="btn secondary">Cancelar</a>
            </form>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const columnsContainer = document.getElementById('columnsContainer');
            const addColumnBtn = document.getElementById('addColumnBtn');
            let columnIndex = 0; // Para dar nombres únicos a los campos de las columnas

            const currentColumns = <?php echo json_encode($currentColumns); ?>;

            // Función para renderizar un select de tipo de dato
            function renderTypeSelect(initialType = '') {
                const types = ['INT', 'FLOAT', 'DECIMAL', 'VARCHAR', 'DATE'];
                let optionsHtml = '<option value="">Selecciona tipo</option>';
                types.forEach(type => {
                    const selected = (initialType.toUpperCase().includes(type)) ? 'selected' : ''; // Para VARCHAR(255)
                    optionsHtml += `<option value="${type}" ${selected}>${type}</option>`;
                });
                return `
                    <label>Tipo de Dato:</label>
                    <select name="columns[${columnIndex}][type]" class="column-type-select" required>
                        ${optionsHtml}
                    </select>
                `;
            }

            // Función para añadir campos de columna
            function addColumnField(colData = null, isNewColumn = false) {
                const columnDiv = document.createElement('div');
                columnDiv.classList.add('column-field');
                if (isNewColumn) {
                    columnDiv.classList.add('new-column');
                }

                // Determinar valores iniciales
                const name = colData ? colData.Field : '';
                const type = colData ? (colData.Type.split('(')[0] || '').toUpperCase() : ''; // "int(11)" -> "INT"
                const length = colData && type === 'VARCHAR' && colData.Type.includes('(') ? parseInt(colData.Type.split('(')[1].replace(')', '')) : '';
                const isPrimaryKey = colData && colData.Key === 'PRI';
                const isAutoIncrement = colData && colData.Extra.includes('auto_increment');
                const isReadonly = isPrimaryKey || isAutoIncrement;

                columnDiv.innerHTML = `
                    <label>Nombre de Columna:</label>
                    <input type="text" name="columns[${columnIndex}][name]" value="${name}" ${isReadonly ? 'readonly' : ''} required>
                    ${isReadonly ? `<span class="info-text">(Clave Primaria / Auto Incremento)</span>` : ''}

                    ${renderTypeSelect(type)}

                    <div class="varchar-length-group ${type === 'VARCHAR' ? '' : 'hidden'}">
                        <label>Longitud (VARCHAR):</label>
                        <input type="number" name="columns[${columnIndex}][length]" value="${length}" placeholder="ej. 255" min="1" max="65535" ${type === 'VARCHAR' ? 'required' : ''}>
                    </div>

                    <input type="hidden" name="columns[${columnIndex}][is_new]" value="${isNewColumn ? 'true' : 'false'}">
                    <input type="hidden" name="columns[${columnIndex}][original_name]" value="${isNewColumn ? '' : name}">

                    ${!isPrimaryKey ? `<button type="button" class="btn remove-column-btn">X</button>` : `<span class="info-text">(No se puede eliminar la PK)</span>`}
                `;

                columnsContainer.appendChild(columnDiv);

                const typeSelect = columnDiv.querySelector('.column-type-select');
                const varcharLengthGroup = columnDiv.querySelector('.varchar-length-group');
                const varcharLengthInput = varcharLengthGroup.querySelector('input[type="number"]');

                // Lógica para mostrar/ocultar el campo de longitud para VARCHAR
                typeSelect.addEventListener('change', () => {
                    if (typeSelect.value === 'VARCHAR') {
                        varcharLengthGroup.classList.remove('hidden');
                        varcharLengthInput.setAttribute('required', 'required');
                    } else {
                        varcharLengthGroup.classList.add('hidden');
                        varcharLengthInput.removeAttribute('required');
                        varcharLengthInput.value = ''; // Limpiar el valor
                    }
                });

                // Lógica para eliminar la columna
                const removeBtn = columnDiv.querySelector('.remove-column-btn');
                if (removeBtn) {
                    removeBtn.addEventListener('click', () => {
                        if (!isNewColumn) {
                            alert('La eliminación de columnas existentes aún no está implementada en el backend. Deberías implementar la lógica DROP COLUMN en modificar_tabla.php.');
                        }
                        columnDiv.remove();
                    });
                }

                columnIndex++;
            }

            // Cargar columnas existentes al iniciar
            currentColumns.forEach(col => addColumnField(col, false));

            // Evento para el botón "Añadir Nueva Columna"
            addColumnBtn.addEventListener('click', () => addColumnField(null, true));
        });
    </script>
</body>
</html>