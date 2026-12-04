<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estudiantes - Panel de Administración</title>
    
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="has-header">

    
    <?php include 'header/header.php'; ?>
    
    <?php include 'conect/conect.php'; ?>

    <main class="content-wrapper">

        <!-- Notificación visual si se acaba de registrar con éxito -->
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div style="padding: 0.85rem; margin-bottom: 1.5rem; background-color: var(--accent-soft); color: var(--accent-color); border-radius: var(--radius); font-weight: 600; font-size: 0.9rem;">
                ✨ ¡Estudiante registrado correctamente en la base de datos!
            </div>
        <?php endif; ?>

        <!-- Cabecera de la sección con título y botón de nuevo registro -->
        <div class="page-header-flex">
            <div>
                <h1 style="font-size: 1.5rem; color: var(--primary-color);">Gestión de Estudiantes</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">Consulta, registra y administra el alumnado de la academia.</p>
            </div>
            <button type="button" class="btn-nuevo" onclick="abrirModalEstudiante()">
                ➕ Nuevo Estudiante
            </button>
        </div>

        <!-- TABLA-CONSULTA DE ESTUDIANTES -->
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
                        <th>Curso Inscrito</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $registros = mysqli_query($conexion, "SELECT id_estudiante, nombre, apellidos, identificacion, direccion, telefono, correo, curso FROM rgtro_estudiantes") or die("Problema en el select: " . mysqli_error($conexion));
                    
                    if (mysqli_num_rows($registros) > 0) {
                        while ($reg = mysqli_fetch_array($registros)) {
                    ?>
                        <tr>
                            <td><?php echo $reg['id_estudiante']; ?></td>
                            <td><strong><?php echo $reg['nombre'] . ' ' . $reg['apellidos']; ?></strong></td>
                            <td><?php echo $reg['identificacion']; ?></td>
                            <td><?php echo $reg['direccion']; ?></td>
                            <td><?php echo $reg['telefono']; ?></td>
                            <td><?php echo $reg['correo']; ?></td>
                            <td><span style="background: var(--accent-soft); color: var(--accent-color); padding: 0.2rem 0.6rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;"><?php echo $reg['curso']; ?></span></td>
                            <td>
                                <!-- <div class="action-dropdown">
                                    <a href="editar_estudiante.php?id=<?php echo $reg['id_estudiante']; ?>" class="btn-action edit" title="Modificar">✏️ Modificar</a>
                                    <a href="eliminar_estudiante.php?id=<?php echo $reg['id_estudiante']; ?>" class="btn-action delete" title="Eliminar" onclick="return confirm('¿Estás segura de eliminar este estudiante?');">🗑️ Eliminar</a>
                                </div> -->
                                <div class="action-dropdown">
                                    <!-- mostrar el aviso de en desarrollo -->
                                    <a href="#" class="btn-action edit" title="Modificar" onclick="mostrarModalDesarrollo(event)">✏️ Modificar</a>
                                    <a href="#" class="btn-action delete" title="Eliminar" onclick="mostrarModalDesarrollo(event)">🗑️ Eliminar</a>
                                </div>
                                
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 2rem;">No hay estudiantes registrados actualmente.</td></tr>';
                    }
                    mysqli_close($conexion);
                    ?>
                </tbody>
            </table>
        </div>

    </main>

    <!-- MODAL LATERAL IZQUIERDO PARA NUEVO ESTUDIANTE -->
    <div id="modalEstudiante" class="modal-overlay">
        <div class="modal-sidebar">
            <div class="modal-header">
                <h3>Registrar Nuevo Estudiante</h3>
                <button type="button" class="modal-close-btn" onclick="cerrarModalEstudiante()">&times;</button>
            </div>
            
            <div class="modal-body">
                <form action="conect/rgtro_estud.php" method="post">

                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <div class="input-wrapper">
                            <input type="text" id="nombre" name="nombre" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="apellidos">Apellidos</label>
                        <div class="input-wrapper">
                            <input type="text" id="apellidos" name="apellidos" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="identificacion">DNI / Identificación</label>
                        <div class="input-wrapper">
                            <input type="text" id="identificacion" name="identificacion" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="direccion">Dirección</label>
                        <div class="input-wrapper">
                            <input type="text" id="direccion" name="direccion" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <div class="input-wrapper">
                            <input type="text" id="telefono" name="telefono" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="correo">Correo Electrónico</label>
                        <div class="input-wrapper">
                            <input type="email" id="correo" name="correo" required>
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

                    <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
                        <button type="submit" class="btn-primary" style="flex: 2;">Registrar</button>
                        <button type="button" class="btn-action" style="flex: 1; padding: 0.85rem;" onclick="cerrarModalEstudiante()">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT DE CONTROL DEL MODAL (NOMBRES ÚNICOS PARA EVITAR CONFLICTOS CON DOCENTES) -->
    <script>
        function abrirModalEstudiante() {
            document.getElementById('modalEstudiante').classList.add('active');
        }

        function cerrarModalEstudiante() {
            document.getElementById('modalEstudiante').classList.remove('active');
        }

        window.addEventListener('click', function(event) {
            var modal = document.getElementById('modalEstudiante');
            if (event.target === modal) {
                cerrarModalEstudiante();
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
            if (event) event.preventDefault(); // Evita que recargue o navegue
            document.getElementById('modalDesarrollo').classList.add('active');
        }

        function cerrarModalDesarrollo() {
            document.getElementById('modalDesarrollo').classList.remove('active');
        }

        // Cierra el modal si se hace clic en la capa oscura exterior
        window.addEventListener('click', function(event) {
            var modal = document.getElementById('modalDesarrollo');
            if (event.target === modal) {
                cerrarModalDesarrollo();
            }
        });
    </script>

</body>
</html>