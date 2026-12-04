<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Recuperamos el rol del usuario (por defecto 'administrador' si no está definido)
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'administrador';

// Cargamos la cabecera correspondiente de forma automática
if ($rol === 'administrador') {
    include 'header_adm.php';
} elseif ($rol === 'secretaria') {
    include 'header_sec.php';
} elseif ($rol === 'docente') {
    include 'header_doc.php';
} else {
    include 'header_adm.php'; // Por seguridad por defecto
}
?>