<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Docentes - Panel de Administración</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="has-header">

    <?php include 'header/header.php'; ?>

    <?php include 'conect/conect.php'; ?>

    <main class="content-wrapper">

        <!-- Notificación visual si se acaba de registrar con éxito -->
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div style="padding: 0.85rem; margin-bottom: 1.5rem; background-color: var(--accent-soft); color: var(--accent-color); border-radius: var(--radius); font-weight: 600; font-size: 0.9rem;">
                ✨ ¡Docente registrado correctamente en la base de datos!
            </div>
        <?php endif; ?>

        <!-- Cabecera de la sección con título y botón de nuevo registro -->
        <div class="page-header-flex">
            <div>
                <h1 style="font-size: 1.5rem; color: var(--primary-color);">Gestión de Docentes</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">Consulta, registra y administra el cuerpo docente de la academia.</p>
            </div>
            <button type="button" class="btn-nuevo" onclick="abrirModalDocente()">
                ➕ Nuevo Docente
            </button>
        </div>

        <!-- TABLA-CONSULTA DE DOCENTES -->
        <div class="table-container">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre y Apellidos</th>
                        <th>Identificación</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Correo Electrónico</th>
                        <th>Curso Imparte</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $registros = mysqli_query($conexion, "SELECT id_docente, nombre, apellidos, identificacion, direccion, telefono, correo, curso FROM rgtro_docentes") or die("Problema en el select: " . mysqli_error($conexion));

                    if (mysqli_num_rows($registros) > 0) {
                        while ($reg = mysqli_fetch_array($registros)) {
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reg['id_docente']); ?></td>
                            <td><strong><?php echo htmlspecialchars($reg['nombre'] . ' ' . $reg['apellidos']); ?></strong></td>
                            <td><?php echo htmlspecialchars($reg['identificacion']); ?></td>
                            <td><?php echo htmlspecialchars($reg['direccion']); ?></td>
                            <td><?php echo htmlspecialchars($reg['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($reg['correo']); ?></td>
                            <td>
                                <span style="background: var(--accent-soft); color: var(--accent-color); padding: 0.2rem 0.6rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;">
                                    <?php echo htmlspecialchars($reg['curso']); ?>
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
                        echo '<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 2rem;">No hay docentes registrados actualmente.</td></tr>';
                    }
                    mysqli_close($conexion);
                    ?>
                </tbody>
            </table>
        </div>

    </main>

    <!-- MODAL LATERAL IZQUIERDO PARA NUEVO DOCENTE -->
    <div id="modalDocente" class="modal-overlay">
        <div class="modal-sidebar">
            <div class="modal-header">
                <h3>Registrar Nuevo Docente</h3>
                <button type="button" class="modal-close-btn" onclick="cerrarModalDocente()">&times;</button>
            </div>

            <div class="modal-body">
                <form action="conect/rgtro_docen.php" method="post">

                    <div class="form-group">
                        <label for="nombre_doc">Nombre</label>
                        <div class="input-wrapper">
                            <input type="text" id="nombre_doc" name="nombre" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="apellidos_doc">Apellidos</label>
                        <div class="input-wrapper">
                            <input type="text" id="apellidos_doc" name="apellidos" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="identificacion_doc">DNI / Identificación</label>
                        <div class="input-wrapper">
                            <input type="text" id="identificacion_doc" name="identificacion" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="direccion_doc">Dirección</label>
                        <div class="input-wrapper">
                            <input type="text" id="direccion_doc" name="direccion" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="telefono_doc">Teléfono</label>
                        <div class="input-wrapper">
                            <input type="text" id="telefono_doc" name="telefono" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="correo_doc">Correo Electrónico</label>
                        <div class="input-wrapper">
                            <input type="email" id="correo_doc" name="correo" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="curso_doc">Curso que Imparte</label>
                        <div class="input-wrapper">
                            <select id="curso_doc" name="curso" required>
                                <option value="">Seleccione un curso...</option>
                                <option value="CFT Desarrollo Web">CFT Desarrollo Web</option>
                                <option value="CFT Creación de Páginas Web">CFT Creación de Páginas Web</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
                        <button type="submit" class="btn-primary" style="flex: 2;">Registrar</button>
                        <button type="button" class="btn-action" style="flex: 1; padding: 0.85rem;" onclick="cerrarModalDocente()">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT DE CONTROL DEL MODAL DOCENTE -->
    <script>
        function abrirModalDocente() {
            document.getElementById('modalDocente').classList.add('active');
        }

        function cerrarModalDocente() {
            document.getElementById('modalDocente').classList.remove('active');
        }

        window.addEventListener('click', function(event) {
            var modal = document.getElementById('modalDocente');
            if (event.target === modal) {
                cerrarModalDocente();
            }
        });
    </script>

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

    <script>
        function mostrarModalDesarrollo(event) {
            if (event) event.preventDefault();
            document.getElementById('modalDesarrollo').classList.add('active');
        }

        function cerrarModalDesarrollo() {
            document.getElementById('modalDesarrollo').classList.remove('active');
        }

        window.addEventListener('click', function(event) {
            var modal = document.getElementById('modalDesarrollo');
            if (event.target === modal) {
                cerrarModalDesarrollo();
            }
        });
    </script>

</body>
</html>