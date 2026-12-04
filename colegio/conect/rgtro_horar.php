<?php
    // Incluimos la conexión a la base de datos
    include 'conect.php';

    // Verificamos que los datos se envíen por el método POST del formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // Limpiamos y escapamos cada variable para mayor seguridad e integridad
        $asignatura = mysqli_real_escape_string($conexion, $_POST['asignatura']);
        $docente_identificacion = mysqli_real_escape_string($conexion, $_POST['docente_identificacion']);
        $fecha_inicio = mysqli_real_escape_string($conexion, $_POST['fecha_inicio']);
        $fecha_final = mysqli_real_escape_string($conexion, $_POST['fecha_final']);
        $hora_inicio = mysqli_real_escape_string($conexion, $_POST['hora_inicio']);
        $hora_fin = mysqli_real_escape_string($conexion, $_POST['hora_fin']);
        $dias_semana = mysqli_real_escape_string($conexion, $_POST['dias_semana']);
        $comentarios = mysqli_real_escape_string($conexion, $_POST['comentarios']);

        // Sentencia SQL de inserción utilizando el nombre correcto de la columna (docente_identificacion)
        $sql = "INSERT INTO rgtro_horarios (asignatura, docente_identificacion, fecha_inicio, fecha_final, hora_inicio, hora_fin, dias_semana, comentarios) 
                VALUES ('$asignatura', '$docente_identificacion', '$fecha_inicio', '$fecha_final', '$hora_inicio', '$hora_fin', '$dias_semana', '$comentarios')";

        if (mysqli_query($conexion, $sql)) {
            // Redirige de vuelta a la página principal de gestión de horarios con el parámetro de éxito
            header("Location: ../r_horarios.php?status=success");
            exit();
        } else {
            die("Problema en el Insert: " . mysqli_error($conexion));
        }
    }

    // Cerramos la conexión al finalizar
    mysqli_close($conexion);
?>