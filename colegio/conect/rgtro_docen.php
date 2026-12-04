<?php
    include 'conect.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $apellidos = mysqli_real_escape_string($conexion, $_POST['apellidos']);
        $identificacion = mysqli_real_escape_string($conexion, $_POST['identificacion']);
        $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
        $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
        $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
        $curso = mysqli_real_escape_string($conexion, $_POST['curso']);

        $sql = "INSERT INTO rgtro_docentes(nombre, apellidos, identificacion, direccion, telefono, correo, curso) 
                VALUES ('$nombre', '$apellidos', '$identificacion', '$direccion', '$telefono', '$correo', '$curso')";

        if (mysqli_query($conexion, $sql)) {
            // Redirige de vuelta a la página de docentes tras registrar con éxito
            header("Location: ../r_docentes.php?status=success");
            exit();
        } else {
            die("Problema en el Insert: " . mysqli_error($conexion));
        }
    }

    mysqli_close($conexion);

?>