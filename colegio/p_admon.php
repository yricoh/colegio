<?php
session_start();
$_SESSION['rol'] = 'administrador'; // Fijamos el rol aquí
include 'header/header.php'; 
?>

    <!-- CONTENIDO ESPECÍFICO DE LA PÁGINA DE ADMINISTRACIÓN -->
    <main class="page-container">
        <section class="card-container" style="max-width: 100%; text-align: left;">
            <h1 style="font-size: 1.5rem; color: var(--primary-color); margin-bottom: 0.5rem;">
                Bienvenido al Panel de Administración
            </h1>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                Selecciona una de las opciones de la cabecera superior para gestionar los registros de la base de datos relacional.
            </p>
        </section>
    </main>

</body>

</html>