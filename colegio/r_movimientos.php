<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimientos (Gastos e Ingresos) - Panel de Administración</title>
    
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="has-header">

    
    <?php include 'header/header.php'; ?>
    
    <?php include 'conect/conect.php'; ?>

    <main class="content-wrapper">
        <div class="page-header-flex">
            <div>
                <h1 style="font-size: 1.5rem; color: var(--primary-color);">Control de Gastos e Ingresos</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">Seguimiento semanal y balance financiero de la academia.</p>
            </div>
        </div>

        <div style="text-align: center; padding: 4rem 2rem; color: var(--text-muted);">
            <p>Este módulo se encuentra preparado para la futura gestión de movimientos económicos.</p>
        </div>
    </main>

    <!-- MODAL DE AVISO: MÓDULO EN DESARROLLO (ACTIVO POR DEFECTO) -->
    <div id="modalDesarrollo" class="modal-center-overlay active">
        <div class="modal-center-box">
            <div class="modal-center-icon">🚧</div>
            <h3 class="modal-center-title">Módulo en Desarrollo</h3>
            <p class="modal-center-text">El registro de gastos e ingresos semanales (<strong>r_movimientos.php</strong>) aún no está implementado. ¡Estará disponible próximamente!</p>
            <div class="modal-center-actions">
                <button type="button" class="btn-primary" style="flex: 1; padding: 0.75rem;" onclick="regresarAlPanel()">Volver al Inicio</button>
            </div>
        </div>
    </div>

    <?php mysqli_close($conexion); ?>

    <script>
        function regresarAlPanel() {
            window.location.href = "r_estudiantes.php";
        }
    </script>

</body>
</html>