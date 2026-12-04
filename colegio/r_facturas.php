<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Facturas - Panel de Administración</title>
    
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="has-header">

    
    <?php include 'header/header.php'; ?>
    
    <?php include 'conect/conect.php'; ?>

    <main class="content-wrapper">
        <div class="page-header-flex">
            <div>
                <h1 style="font-size: 1.5rem; color: var(--primary-color);">Gestión de Facturas</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">Emisión, consulta y control de facturación de la academia.</p>
            </div>
        </div>

        <div style="text-align: center; padding: 4rem 2rem; color: var(--text-muted);">
            <p>Este módulo se encuentra reservado para la futura implementación de facturación.</p>
        </div>
    </main>

    <!-- MODAL DE AVISO: MÓDULO EN DESARROLLO (ACTIVO POR DEFECTO) -->
    <div id="modalDesarrollo" class="modal-center-overlay active">
        <div class="modal-center-box">
            <div class="modal-center-icon">🚧</div>
            <h3 class="modal-center-title">Módulo en Desarrollo</h3>
            <p class="modal-center-text">El apartado de consulta y gestión de facturas (<strong>r_facturas.php</strong>) está planificado para futuras fases del proyecto.</p>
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