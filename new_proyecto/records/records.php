<?php
// Incluir las funciones de tabla para obtener el nombre de las columnas si es necesario
require_once __DIR__ . '/../tables/table_functions.php';
// Incluir las funciones de registro
require_once 'record_functions.php';

$dbName = $_GET['dbName'] ?? '';
$tableName = $_GET['tableName'] ?? '';

$records = getRecords($dbName, $tableName);
$tableColumns = getTableColumns($dbName, $tableName); // Obtener los nombres de las columnas
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto CRUD - Registros</title>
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
                    <li><a  href="../manual.pdf" download="../manual.pdf">Descargar Manual</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">

        <section id="records" class="crud-section">
            <h2>Registros en Tabla: <span class="text-primary"><?php echo htmlspecialchars($tableName); ?></span> (Base de Datos: <span class="text-primary"><?php echo htmlspecialchars($dbName); ?></span>)</h2>
            <p><a href="../tables/view_db.php?dbName=<?php echo urlencode($dbName); ?>" class="btn btn-secondary mt-3">Volver a Tablas</a></p>

            <button class="btn primary" id="addRecordBtn">Añadir Nuevo Registro</button>
            <form class="crud-form hidden" action="crear_registro.php" method="post">
                <h3>Formulario de Registro</h3>
                <input type="hidden" name="dbName" value="<?php echo htmlspecialchars($dbName); ?>">
                <input type="hidden" name="tableName" value="<?php echo htmlspecialchars($tableName); ?>">
                
                <?php
                // Generar campos de formulario dinámicamente a partir de los nombres de las columnas
                if (!empty($tableColumns)) {
                    foreach ($tableColumns as $columnName) {
                        // Excluir la columna 'id' si es auto-incremental
                        if ($columnName === 'id') {
                            continue;
                        }
                        echo '<label for="' . htmlspecialchars($columnName) . '">' . htmlspecialchars(ucfirst($columnName)) . ':</label>';
                        echo '<input type="text" id="' . htmlspecialchars($columnName) . '" name="' . htmlspecialchars($columnName) . '" required><br>';
                    }
                } else {
                    echo '<p>No se pudieron cargar las columnas de la tabla. Asegúrate de que la tabla existe y tiene columnas.</p>';
                }
                ?>
                <button type="submit" class="btn primary">Guardar</button>
                <button type="button" class="btn secondary cancel">Cancelar</button>
            </form>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <?php
                            // Generar cabeceras de tabla dinámicamente a partir de las claves del primer registro
                            if (!empty($records)) {
                                foreach (array_keys($records[0]) as $columnName) {
                                    echo '<th>' . htmlspecialchars($columnName) . '</th>';
                                }
                            } elseif (!empty($tableColumns)) {
                                // Si no hay registros, usar los nombres de las columnas obtenidos
                                foreach ($tableColumns as $columnName) {
                                    echo '<th>' . htmlspecialchars($columnName) . '</th>';
                                }
                            }
                            else {
                                // Mensaje alternativo si no hay registros o columnas
                                echo '<th>ID</th><th>Nombre</th><th>Fecha Creación</th>'; // Columnas de ejemplo
                            }
                            ?>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (empty($records)) {
                            // Contar columnas para colspan: si hay tableColumns, usarlas; si no, un valor por defecto
                            $colCount = !empty($tableColumns) ? count($tableColumns) + 1 : 4; 
                            echo '<tr><td colspan="' . $colCount . '"><div class="alert alert-info" role="alert">No hay registros en esta tabla.</div></td></tr>';
                        } else {
                            foreach ($records as $record) {
                                echo '<tr>';
                                foreach ($record as $value) {
                                    echo '<td>' . htmlspecialchars($value) . '</td>';
                                }
                                echo '<td>';
                                echo "<a class='btn view' href='modificar_registro_form.php?dbName=" . htmlspecialchars($dbName) .  '&tableName=' . urlencode($tableName) .  '&id=' . urlencode($record["id"]) . "'>Editar registro</a>";

                                echo '<a href="eliminar_registro.php?dbName=' . urlencode($dbName) . '&tableName=' . urlencode($tableName) . '&id=' . urlencode($record['id'] ?? '') . '" class="btn delete">Eliminar</a>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>


    </main>

    <script>
        // Script para mostrar/ocultar el formulario de añadir registro
        document.addEventListener('DOMContentLoaded', () => {
            const addRecordBtn = document.getElementById('addRecordBtn');
            const addRecordForm = document.querySelector('#records .crud-form');
            const cancelBtn = addRecordForm.querySelector('.cancel');

            if (addRecordBtn && addRecordForm && cancelBtn) {
                addRecordBtn.addEventListener('click', () => {
                    addRecordForm.classList.remove('hidden');
                });

                cancelBtn.addEventListener('click', () => {
                    addRecordForm.classList.add('hidden');
                    addRecordForm.reset();
                });
            }
        });
    </script>
</body>
</html>