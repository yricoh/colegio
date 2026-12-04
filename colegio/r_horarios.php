<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Horarios - Panel de Administración</title>
    
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="has-header">

   
    <?php include 'header/header.php'; ?>
    
    <?php include 'conect/conect.php'; ?>

    <main class="content-wrapper">

        <!-- Notificación visual si se acaba de registrar con éxito -->
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div style="padding: 0.85rem; margin-bottom: 1.5rem; background-color: var(--accent-soft); color: var(--accent-color); border-radius: var(--radius); font-weight: 600; font-size: 0.9rem;">
                ✨ ¡Horario registrado correctamente en la base de datos!
            </div>
        <?php endif; ?>

        <!-- Cabecera de la sección con título y botón de nuevo registro -->
        <div class="page-header-flex">
            <div>
                <h1 style="font-size: 1.5rem; color: var(--primary-color);">Gestión de Horarios</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">Consulta, programa y administra los horarios de clases de la academia.</p>
            </div>
            <button type="button" class="btn-nuevo" onclick="abrirModalHorario()">
                ➕ Nuevo Horario
            </button>
        </div>

        <!-- TABLA-CONSULTA DE HORARIOS -->
        <div class="table-container">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Asignatura</th>
                        <th>Docente</th>
                        <th>Vigencia</th>
                        <th>Horario</th>
                        <th>Días</th>
                        <th>Comentarios</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Consulta uniendo horarios con docentes para mostrar el nombre del profesor
                    $sql = "SELECT h.id_horario, h.asignatura, h.docente_identificacion, h.fecha_inicio, h.fecha_final, 
                                   h.hora_inicio, h.hora_fin, h.dias_semana, h.comentarios, 
                                   d.nombre as doc_nombre, d.apellidos as doc_apellidos 
                            FROM rgtro_horarios h 
                            LEFT JOIN rgtro_docentes d ON h.docente_identificacion = d.identificacion";
                    
                    $registros = mysqli_query($conexion, $sql) or die("Problema en el select: " . mysqli_error($conexion));
                    
                    if (mysqli_num_rows($registros) > 0) {
                        while ($reg = mysqli_fetch_array($registros)) {
                            $nombre_docente = ($reg['doc_nombre']) ? $reg['doc_nombre'] . ' ' . $reg['doc_apellidos'] : $reg['docente_identificacion'];
                    ?>
                        <tr>
                            <td><?php echo $reg['id_horario']; ?></td>
                            <td><strong><?php echo $reg['asignatura']; ?></strong></td>
                            <td><?php echo $nombre_docente; ?></td>
                            <td><span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $reg['fecha_inicio'] . ' al ' . $reg['fecha_final']; ?></span></td>
                            <td><span style="background: var(--accent-soft); color: var(--accent-color); padding: 0.2rem 0.6rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;"><?php echo substr($reg['hora_inicio'], 0, 5) . ' - ' . substr($reg['hora_fin'], 0, 5); ?></span></td>
                            <td><?php echo $reg['dias_semana']; ?></td>
                            <td><?php echo !empty($reg['comentarios']) ? $reg['comentarios'] : '<span style="color: var(--text-muted); font-style: italic;">Sin comentarios</span>'; ?></td>
                            <td>
                                <div class="action-dropdown">
                                    <a href="#" class="btn-action edit" title="Modificar" onclick="mostrarModalDesarrollo(event)">✏️ Modificar</a>
                                    <a href="#" class="btn-action delete" title="Eliminar" onclick="mostrarModalDesarrollo(event)">🗑️ Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 2rem;">No hay horarios registrados actualmente.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </main>

    <!-- MODAL LATERAL IZQUIERDO PARA NUEVO HORARIO -->
    <div id="modalHorario" class="modal-overlay">
        <div class="modal-sidebar">
            <div class="modal-header">
                <h3>Registrar Nuevo Horario</h3>
                <button type="button" class="modal-close-btn" onclick="cerrarModalHorario()">&times;</button>
            </div>
            
            <div class="modal-body">
                <form action="conect/rgtro_horar.php" method="post">
                                        
                    <div class="form-group">
                        <label for="docente_identificacion">Docente Encargado</label>
                        <div class="input-wrapper">
                            <!-- Añadimos un evento onchange para disparar el autocompletado -->
                            <select id="docente_identificacion" name="docente_identificacion" required onchange="autocompletarCurso(this)">
                                <option value="">Seleccione un docente...</option>
                                <?php
                                // Asegurarnos de incluir el campo del curso en la consulta de docentes
                                $docentes = mysqli_query($conexion, "SELECT identificacion, nombre, apellidos, curso FROM rgtro_docentes");
                                while ($doc = mysqli_fetch_array($docentes)) {
                                    // Guardamos el curso en el atributo data-curso para leerlo con JavaScript
                                    echo '<option value="' . $doc['identificacion'] . '" data-curso="' . $doc['curso'] . '">' . $doc['nombre'] . ' ' . $doc['apellidos'] . ' (' . $doc['identificacion'] . ')</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="asignatura">Asignatura / Curso</label>
                        <div class="input-wrapper">
                            <!-- El input ahora podrá rellenarse automáticamente pero sigue siendo editable por si se requiere -->
                            <input type="text" id="asignatura" name="asignatura" required placeholder="Ej. Danza Contemporánea">
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <div class="form-group" style="flex: 1;">
                            <label for="fecha_inicio">Fecha Inicio</label>
                            <div class="input-wrapper">
                                <input type="date" id="fecha_inicio" name="fecha_inicio" required>
                            </div>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="fecha_final">Fecha Final</label>
                            <div class="input-wrapper">
                                <input type="date" id="fecha_final" name="fecha_final" required>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <div class="form-group" style="flex: 1;">
                            <label for="hora_inicio">Hora Inicio</label>
                            <div class="input-wrapper">
                                <input type="time" id="hora_inicio" name="hora_inicio" required>
                            </div>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="hora_fin">Hora Fin</label>
                            <div class="input-wrapper">
                                <input type="time" id="hora_fin" name="hora_fin" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="dias_semana">Días de la Semana</label>
                        <div class="input-wrapper">
                            <input type="text" id="dias_semana" name="dias_semana" required placeholder="Ej. Lunes y Miércoles">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="comentarios">Comentarios (Opcional)</label>
                        <div class="input-wrapper">
                            <input type="text" id="comentarios" name="comentarios" placeholder="Notas adicionales del aula o grupo...">
                        </div>
                    </div>

                    <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
                        <button type="submit" class="btn-primary" style="flex: 2;">Registrar</button>
                        <button type="button" class="btn-action" style="flex: 1; padding: 0.85rem;" onclick="cerrarModalHorario()">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DE AVISO: FUNCIÓN EN DESARROLLO (MODIFICAR / ELIMINAR) -->
    <div id="modalDesarrollo" class="modal-center-overlay">
        <div class="modal-center-box">
            <div class="modal-center-icon">🚧</div>
            <h3 class="modal-center-title">Módulo en Desarrollo</h3>
            <p class="modal-center-text">Las opciones de modificación y eliminación de registros aún no están implementadas. ¡Estarán disponibles próximamente!</p>
            <div class="modal-center-actions">
                <button type="button" class="btn-primary" style="flex: 1; padding: 0.75rem;" onclick="cerrarModalDesarrollo()">Entendido</button>
            </div>
        </div>
    </div>

    <?php mysqli_close($conexion); // Cerramos conexión al final ?>

    <!-- SCRIPTS DE CONTROL DE MODALES -->
    <script>
        function abrirModalHorario() {
            document.getElementById('modalHorario').classList.add('active');
        }

        function cerrarModalHorario() {
            document.getElementById('modalHorario').classList.remove('active');
        }

        function mostrarModalDesarrollo(event) {
            if (event) event.preventDefault();
            document.getElementById('modalDesarrollo').classList.add('active');
        }

        function cerrarModalDesarrollo() {
            document.getElementById('modalDesarrollo').classList.remove('active');
        }

        // Cierre de modales al hacer clic fuera de las cajas
        window.addEventListener('click', function(event) {
            var modalHorario = document.getElementById('modalHorario');
            var modalDesarrollo = document.getElementById('modalDesarrollo');
            if (event.target === modalHorario) {
                cerrarModalHorario();
            }
            if (event.target === modalDesarrollo) {
                cerrarModalDesarrollo();
            }
        });

        // Función para autocompletar el campo de asignatura al seleccionar un docente
        function autocompletarCurso(selectElement) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const cursoAsignado = selectedOption.getAttribute('data-curso');
            const inputAsignatura = document.getElementById('asignatura');

            if (cursoAsignado) {
                inputAsignatura.value = cursoAsignado;
                // Opcional: un pequeño efecto visual de destello para indicar que se autocompletó
                inputAsignatura.style.transition = "background-color 0.3s";
                inputAsignatura.style.backgroundColor = "var(--accent-soft)";
                setTimeout(() => {
                    inputAsignatura.style.backgroundColor = "";
                }, 400);
            } else {
                inputAsignatura.value = "";
            }
        }
    </script>

</body>
</html>