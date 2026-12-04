<?php
    // Incluimos la conexión a la base de datos
    include 'conect.php';

    // Verificamos que los datos se envíen por el método POST
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        
        // Limpiamos y escapamos las variables para evitar inyecciones SQL
        $estudiante_identificacion = mysqli_real_escape_string($conexion, $_POST["estudiante_identificacion"]);
        $curso = mysqli_real_escape_string($conexion, $_POST["curso"]);
        $nota1 = floatval($_POST["nota1"]);
        $nota2 = floatval($_POST["nota2"]);
        $nota3 = floatval($_POST["nota3"]);

        // Cálculo del promedio aritmético de las 3 notas
        $promedio = ($nota1 + $nota2 + $nota3) / 3;
        $promedio_formateado = number_format($promedio, 2, '.', '');

        // Determinamos si es Apto o No Apto (>= 5 es Apto)
        $estado = ($promedio >= 5) ? 'Apto' : 'No apto';

        // Consultamos el nombre y apellidos del estudiante para mostrarlo en el modal
        $sql_est = "SELECT nombre, apellidos FROM rgtro_estudiantes WHERE identificacion = '$estudiante_identificacion'";
        $res_est = mysqli_query($conexion, $sql_est);
        $nombre_alumno = "Estudiante";
        if ($row_est = mysqli_fetch_array($res_est)) {
            $nombre_alumno = $row_est['nombre'] . ' ' . $row_est['apellidos'];
        }

        // Sentencia SQL de inserción en la tabla rgtro_notas
        $sql = "INSERT INTO rgtro_notas (estudiante_identificacion, curso, nota1, nota2, nota3, promedio) 
                VALUES ('$estudiante_identificacion', '$curso', '$nota1', '$nota2', '$nota3', '$promedio_formateado')";

        if (mysqli_query($conexion, $sql)) {
            // Redirigimos pasando los datos necesarios por URL para el modal de éxito
            header("Location: ../r_notas.php?status=success&alumno=" . urlencode($nombre_alumno) . "&curso=" . urlencode($curso) . "&prom=" . $promedio_formateado . "&estado=" . urlencode($estado));
            exit();
        } else {
            die("Error al guardar el promedio: " . mysqli_error($conexion));
        }
    }

    mysqli_close($conexion);
?>