<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Notas - Panel de Administración</title>
    
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="has-header">

    
    <?php include 'header/header.php'; ?>
    
    <?php include 'conect/conect.php'; ?>

    <main class="content-wrapper">

        <!-- Cabecera de la sección con título y botón de nuevo registro -->
        <div class="page-header-flex">
            <div>
                <h1 style="font-size: 1.5rem; color: var(--primary-color);">Gestión de Calificaciones</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">Consulta, registra y administra las notas y promedios del alumnado.</p>
            </div>
            <button type="button" class="btn-nuevo" onclick="abrirModalNota()">
                ➕ Nueva Calificación
            </button>
        </div>

        <!-- BARRA DE FILTROS AVANZADA -->
        <div style="background: #ffffff; padding: 1.25rem; border-radius: var(--radius); border: 1px solid var(--border-color); margin-bottom: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            <form method="GET" action="r_notas.php" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                
                <!-- Filtro por Estudiante -->
                <div style="flex: 1; min-width: 200px;">
                    <label for="filtro_estudiante" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--primary-color); margin-bottom: 0.4rem;">Filtrar por Estudiante</label>
                    <div class="input-wrapper">
                        <select id="filtro_estudiante" name="filtro_estudiante" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-color); border-radius: 4px; font-size: 0.9rem;">
                            <option value="">Todos los estudiantes</option>
                            <?php
                            $res_est_filtro = mysqli_query($conexion, "SELECT identificacion, nombre, apellidos FROM rgtro_estudiantes");
                            while ($est = mysqli_fetch_array($res_est_filtro)) {
                                $selected = (isset($_GET['filtro_estudiante']) && $_GET['filtro_estudiante'] === $est['identificacion']) ? 'selected' : '';
                                echo '<option value="' . $est['identificacion'] . '" ' . $selected . '>' . $est['nombre'] . ' ' . $est['apellidos'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Filtro por Curso -->
                <div style="flex: 1; min-width: 180px;">
                    <label for="filtro_curso" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--primary-color); margin-bottom: 0.4rem;">Filtrar por Curso</label>
                    <div class="input-wrapper">
                        <select id="filtro_curso" name="filtro_curso" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-color); border-radius: 4px; font-size: 0.9rem;">
                            <option value="">Todos los cursos</option>
                            <option value="CFT Desarrollo Web" <?php echo (isset($_GET['filtro_curso']) && $_GET['filtro_curso'] === 'CFT Desarrollo Web') ? 'selected' : ''; ?>>CFT Desarrollo Web</option>
                            <option value="CFT Creación de Páginas Web" <?php echo (isset($_GET['filtro_curso']) && $_GET['filtro_curso'] === 'CFT Creación de Páginas Web') ? 'selected' : ''; ?>>CFT Creación de Páginas Web</option>
                        </select>
                    </div>
                </div>

                <!-- Filtro por Estado (Apto / No apto) -->
                <div style="flex: 1; min-width: 150px;">
                    <label for="filtro_estado" style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--primary-color); margin-bottom: 0.4rem;">Estado Académico</label>
                    <div class="input-wrapper">
                        <select id="filtro_estado" name="filtro_estado" style="width: 100%; padding: 0.6rem; border: 1px solid var(--border-color); border-radius: 4px; font-size: 0.9rem;">
                            <option value="">Todos (Apto / No apto)</option>
                            <option value="apto" <?php echo (isset($_GET['filtro_estado']) && $_GET['filtro_estado'] === 'apto') ? 'selected' : ''; ?>>Solo Aptos (>= 5)</option>
                            <option value="no_apto" <?php echo (isset($_GET['filtro_estado']) && $_GET['filtro_estado'] === 'no_apto') ? 'selected' : ''; ?>>Solo No Aptos (< 5)</option>
                        </select>
                    </div>
                </div>

                <!-- Botones de Acción de Filtro -->
                <div style="display: flex; gap: 0.5rem; align-items: center;">
                    <button type="submit" class="btn-primary" style="padding: 0.65rem 1.2rem; font-size: 0.9rem;">🔍 Filtrar</button>
                    <a href="r_notas.php" class="btn-action" style="padding: 0.65rem 1rem; text-decoration: none; text-align: center; font-size: 0.9rem; line-height: normal;">🔄 Limpiar</a>
                </div>

            </form>
        </div>

        <!-- TABLA-CONSULTA DE NOTAS -->
        <div class="table-container">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Estudiante</th>
                        <th>Curso</th>
                        <th>Nota 1</th>
                        <th>Nota 2</th>
                        <th>Nota 3</th>
                        <th>Promedio / Estado</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Construcción dinámica de la consulta SQL basada en los filtros seleccionados
                    $where_clauses = [];
                    
                    if (!empty($_GET['filtro_estudiante'])) {
                        $est_id_filtro = mysqli_real_escape_string($conexion, $_GET['filtro_estudiante']);
                        $where_clauses[] = "n.estudiante_identificacion = '$est_id_filtro'";
                    }
                    
                    if (!empty($_GET['filtro_curso'])) {
                        $curso_filtro = mysqli_real_escape_string($conexion, $_GET['filtro_curso']);
                        $where_clauses[] = "n.curso = '$curso_filtro'";
                    }
                    
                    if (!empty($_GET['filtro_estado'])) {
                        if ($_GET['filtro_estado'] === 'apto') {
                            $where_clauses[] = "n.promedio >= 5";
                        } elseif ($_GET['filtro_estado'] === 'no_apto') {
                            $where_clauses[] = "n.promedio < 5";
                        }
                    }

                    $sql = "SELECT n.id_nota, n.estudiante_identificacion, n.curso, n.nota1, n.nota2, n.nota3, n.promedio, 
                                   e.nombre as est_nombre, e.apellidos as est_apellidos 
                            FROM rgtro_notas n 
                            LEFT JOIN rgtro_estudiantes e ON n.estudiante_identificacion = e.identificacion";
                    
                    if (count($where_clauses) > 0) {
                        $sql .= " WHERE " . implode(" AND ", $where_clauses);
                    }
                    
                    $registros = mysqli_query($conexion, $sql) or die("Problema en el select: " . mysqli_error($conexion));
                    
                    if (mysqli_num_rows($registros) > 0) {
                        while ($reg = mysqli_fetch_array($registros)) {
                            $nombre_estudiante = ($reg['est_nombre']) ? $reg['est_nombre'] . ' ' . $reg['est_apellidos'] : $reg['estudiante_identificacion'];
                            $es_apto = ($reg['promedio'] >= 5);
                            $badge_color = $es_apto ? '#10b981' : '#ef4444';
                            $badge_bg = $es_apto ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)';
                            $badge_texto = $es_apto ? 'Apto' : 'No apto';
                    ?>
                        <tr>
                            <td><?php echo $reg['id_nota']; ?></td>
                            <td><strong><?php echo $nombre_estudiante; ?></strong></td>
                            <td><?php echo $reg['curso']; ?></td>
                            <td><?php echo $reg['nota1']; ?></td>
                            <td><?php echo $reg['nota2']; ?></td>
                            <td><?php echo $reg['nota3']; ?></td>
                            <td>
                                <span style="background: var(--accent-soft); color: var(--accent-color); padding: 0.2rem 0.6rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600; margin-right: 0.4rem;">
                                    <?php echo $reg['promedio']; ?>
                                </span>
                                <span style="background: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>; padding: 0.2rem 0.5rem; border-radius: 8px; font-size: 0.75rem; font-weight: 700;">
                                    <?php echo $badge_texto; ?>
                                </span>
                            </td>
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
                        echo '<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 2rem;">No se encontraron calificaciones con los filtros seleccionados.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </main>

    <!-- MODAL LATERAL IZQUIERDO PARA NUEVA NOTA -->
    <div id="modalNota" class="modal-overlay">
        <div class="modal-sidebar">
            <div class="modal-header">
                <h3>Registrar Calificaciones</h3>
                <button type="button" class="modal-close-btn" onclick="cerrarModalNota()">&times;</button>
            </div>
            
            <div class="modal-body">
                <form action="conect/rgtro_notas.php" method="post">

                    <div class="form-group">
                        <label for="estudiante_identificacion">Estudiante</label>
                        <div class="input-wrapper">
                            <select id="estudiante_identificacion" name="estudiante_identificacion" required>
                                <option value="">Seleccione un estudiante...</option>
                                <?php
                                $estudiantes = mysqli_query($conexion, "SELECT identificacion, nombre, apellidos FROM rgtro_estudiantes");
                                while ($est = mysqli_fetch_array($estudiantes)) {
                                    echo '<option value="' . $est['identificacion'] . '">' . $est['nombre'] . ' ' . $est['apellidos'] . ' (' . $est['identificacion'] . ')</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="curso">Curso Inscrito</label>
                        <div class="input-wrapper">
                            <select id="curso" name="curso" required>
                                <option value="">Seleccione un curso...</option>
                                <option value="CFT Desarrollo Web">CFT Desarrollo Web</option>
                                <option value="CFT Creación de Páginas Web">CFT Creación de Páginas Web</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <div class="form-group" style="flex: 1;">
                            <label for="nota1">Nota 1</label>
                            <div class="input-wrapper">
                                <input type="number" step="0.01" min="0" max="10" id="nota1" name="nota1" required placeholder="0.00">
                            </div>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="nota2">Nota 2</label>
                            <div class="input-wrapper">
                                <input type="number" step="0.01" min="0" max="10" id="nota2" name="nota2" required placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nota3">Nota 3</label>
                        <div class="input-wrapper">
                            <input type="number" step="0.01" min="0" max="10" id="nota3" name="nota3" required placeholder="0.00">
                        </div>
                    </div>

                    <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
                        <button type="submit" class="btn-primary" style="flex: 2;">Registrar y Calcular</button>
                        <button type="button" class="btn-action" style="flex: 1; padding: 0.85rem;" onclick="cerrarModalNota()">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DE ÉXITO AL REGISTRAR NOTAS -->
    <div id="modalExitoNotas" class="modal-center-overlay">
        <div class="modal-center-box">
            <div class="modal-center-icon">✨</div>
            <h3 class="modal-center-title">¡Registrado con Éxito!</h3>
            <div id="detalleExitoNotas" style="margin: 1.2rem 0; text-align: left; background: #f8f9fa; padding: 1rem; border-radius: 8px; font-size: 0.95rem; color: var(--primary-color);">
            </div>
            <div class="modal-center-actions">
                <button type="button" class="btn-primary" style="flex: 1; padding: 0.75rem;" onclick="cerrarModalExito()">Aceptar</button>
            </div>
        </div>
    </div>

    <!-- MODAL DE AVISO: FUNCIÓN EN DESARROLLO -->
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

    <?php mysqli_close($conexion); ?>

    <!-- SCRIPTS DE CONTROL -->
    <script>
        function abrirModalNota() {
            document.getElementById('modalNota').classList.add('active');
        }

        function cerrarModalNota() {
            document.getElementById('modalNota').classList.remove('active');
        }

        function mostrarModalDesarrollo(event) {
            if (event) event.preventDefault();
            document.getElementById('modalDesarrollo').classList.add('active');
        }

        function cerrarModalDesarrollo() {
            document.getElementById('modalDesarrollo').classList.remove('active');
        }

        function cerrarModalExito() {
            document.getElementById('modalExitoNotas').classList.remove('active');
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('status') === 'success') {
                const alumno = urlParams.get('alumno') || 'Estudiante';
                const curso = urlParams.get('curso') || '-';
                const prom = urlParams.get('prom') || '0.00';
                const estado = urlParams.get('estado') || '-';

                const colorEstado = estado === 'Apto' ? '#10b981' : '#ef4444';

                const contenidoHTML = `
                    <p style="margin-bottom: 0.5rem;"><strong>👤 Alumno/a:</strong> ${alumno}</p>
                    <p style="margin-bottom: 0.5rem;"><strong>📚 Curso:</strong> ${curso}</p>
                    <p style="margin-bottom: 0.5rem;"><strong>📊 Nota Media:</strong> ${prom}</p>
                    <p style="margin: 0;"><strong>🎓 Calificación Final:</strong> <span style="color: ${colorEstado}; font-weight: bold; font-size: 1.05em;">${estado}</span></p>
                `;

                document.getElementById('detalleExitoNotas').innerHTML = contenidoHTML;
                document.getElementById('modalExitoNotas').classList.add('active');
            }
        });

        window.addEventListener('click', function(event) {
            var modalNota = document.getElementById('modalNota');
            var modalDesarrollo = document.getElementById('modalDesarrollo');
            var modalExito = document.getElementById('modalExitoNotas');
            if (event.target === modalNota) cerrarModalNota();
            if (event.target === modalDesarrollo) cerrarModalDesarrollo();
            if (event.target === modalExito) cerrarModalExito();
        });
    </script>

</body>
</html>