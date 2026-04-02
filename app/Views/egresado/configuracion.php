<?php
// app/Views/egresado/configuracion.php
$titulo       = 'Configuración';
$paginaActiva = 'configuracion';
 
ob_start();
?>
 
<!-- Aquí irá el contenido de "Configuración" -->
 
<?php
$contenido = ob_get_clean();
include __DIR__ . '/plantilla_egresado.php';
?>