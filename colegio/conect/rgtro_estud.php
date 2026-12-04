<?php
    // Incluimos la conexión a la base de datos
    include 'conect.php';

    // Verificamos que los datos se envíen por el método POST del formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // Limpiamos y escapamos cada variable para mayor seguridad
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $apellidos = mysqli_real_escape_string($conexion, $_POST['apellidos']);
        $identificacion = mysqli_real_escape_string($conexion, $_POST['identificacion']);
        $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
        $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
        $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
        $curso = mysqli_real_escape_string($conexion, $_POST['curso']);

        // Sentencia SQL de inserción para la tabla de estudiantes
        $sql = "INSERT INTO rgtro_estudiantes (nombre, apellidos, identificacion, direccion, telefono, correo, curso) 
                VALUES ('$nombre', '$apellidos', '$identificacion', '$direccion', '$telefono', '$correo', '$curso')";

        if (mysqli_query($conexion, $sql)) {
            // Redirige de vuelta a la página de gestión de estudiantes tras registrar con éxito
            header("Location: ../r_estudiantes.php?status=success");
            exit();
        } else {
            die("Problema en el Insert: " . mysqli_error($conexion));
        }
    }

    // Cerramos la conexión al finalizar
    mysqli_close($conexion);
?>