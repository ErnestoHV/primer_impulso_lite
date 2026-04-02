<?php
// app/Views/egresado/postulaciones.php
$titulo      = 'Mis postulaciones';
$paginaActiva = 'postulaciones';

// El contenido de esta sección se define aquí
// y se inyecta en $contenido dentro de la plantilla.
ob_start();
?>

<!-- Aquí irá el contenido de "Mis postulaciones" -->

<?php
$contenido = ob_get_clean();
include __DIR__ . '/plantilla_egresado.php';
?>