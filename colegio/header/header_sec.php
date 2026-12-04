<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Secretaría - Gestión Escolar</title>
        
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="has-header">

    <!-- CABECERA PRINCIPAL (SECRETARÍA) -->
    <header class="main-header">
        <div class="header-container">
            
            <!-- LOGOTIPO VECTORIAL Y TÍTULO -->
            <div class="header-brand" style="display: flex; align-items: center; gap: 0.75rem;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--primary-color); flex-shrink: 0;">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
                <span class="brand-title" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-color); white-space: nowrap;">Gestión Escolar</span>
                <span class="role-badge" style="background-color: var(--accent-soft); color: var(--accent-color);">SECRETARÍA</span>
            </div>

            <!-- NAVEGACIÓN DE SECRETARÍA -->
            <nav class="header-nav">
                <a href="r_estudiantes.php" class="nav-link">🎓 Estudiantes</a>                                    
                <a href="r_docentes.php" class="nav-link">👩‍🏫 Docentes</a>
                <a href="r_horarios.php" class="nav-link">📅 Horarios</a>
                <a href="r_notas.php" class="nav-link">📝 Notas</a>
                <a href="r_movimientos.php" class="nav-link">📊 Gastos e Ingresos</a>
                <a href="r_facturas.php" class="nav-link">🧾 Facturas</a>
            </nav>

            <!-- Acciones / Salir -->
            <div class="header-actions">
                <a href="#" class="btn-logout-head" onclick="abrirModalSalir(event)">
                    🚪 Salir
                </a>
            </div>

        </div>
    </header>

    <!-- MODAL DE CIERRE DE SESIÓN CENTRADO -->
    <div id="modalSalir" class="modal-center-overlay">
        <div class="modal-center-box">
            <div class="modal-center-icon">🚪</div>
            <h3 class="modal-center-title">Cierre de Sesión</h3>
            <p class="modal-center-text">¿Estás segura de que deseas cerrar la sesión actual?</p>
            <div class="modal-center-actions">
                <button type="button" class="btn-primary" style="background-color: var(--error-color); flex: 1; padding: 0.75rem;" onclick="confirmarSalida()">Sí, Salir</button>
                <button type="button" class="btn-action" style="flex: 1; padding: 0.75rem; font-weight: 600;" onclick="cerrarModalSalir()">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- SCRIPT CONTROL SALIDA -->
    <script>
        function abrirModalSalir(event) {
            if (event) event.preventDefault();
            document.getElementById('modalSalir').classList.add('active');
        }

        function cerrarModalSalir() {
            document.getElementById('modalSalir').classList.remove('active');
        }

        function confirmarSalida() {
            window.location.href = "index.html"; // O la página de inicio/login que utilices
        }

        window.addEventListener('click', function(event) {
            var modal = document.getElementById('modalSalir');
            if (event.target === modal) {
                cerrarModalSalir();
            }
        });
    </script>
</body>
</html>