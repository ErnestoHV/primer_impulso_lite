<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->set404Override(function()
    {
        $override404 = 'App\Errors::show404';
    });


//////////////////////////////////////////////////////////////////
//////////                  Registro                    //////////
//////////////////////////////////////////////////////////////////

$routes->get('registro',          'RegistroController::index');
$routes->post('registro/guardar', 'RegistroController::guardar');


///////////////////////////////////////////////////////////////
//////////                  LogIn                    //////////
///////////////////////////////////////////////////////////////

//Ruta para direccionar al usuario a la vista por defecto establecida: Login
$routes->get('/', 'LoginController::index');
// //Rutas para direccionar al usuario a la vista del Login
// $routes->match(['get', 'post'], 'LoginController/logIn', 'LoginController::logIn');
$routes->post('LoginController/logIn', 'LoginController::logIn');
//Rutas para direccionar al usuario a la vista del Login una vez que cerró la sesión
$routes->get('LoginController/logOut', 'LoginController::logOut');
// $routes->get('login/logout', 'LoginController::logOut');
$routes->get('login', 'LoginController::index');


///////////////////////////////////////////////////////////////
//////////                  Egresado                 //////////
///////////////////////////////////////////////////////////////

//Ruta para direccionar al usuario a la vista por defecto establecida: Login
$routes->get('/egresado/egresadoInicio', 'EgresadoController::index');
// $routes->get('/egresado/aterrizaje', 'EgresadoController::aterrizaje');
$routes->get('egresado/aterrizaje', 'EgresadoController::aterrizaje');

$routes->get('egresado/aterrizaje', 'EgresadoController::aterrizajes');

$routes->get('/egresado/postulacion', 'EgresadoController::postula');

$routes->get('/egresado/postulaciones', 'EgresadoController::postulaciones');

//Sección de perfil

$routes->get('egresado/perfil',             'EgresadoController::perfil');
$routes->post('egresado/perfil/actualizar', 'EgresadoController::actualizarPerfil');
$routes->get('egresado/descargar-cv',       'EgresadoController::descargarCV');
$routes->get('egresado/postulaciones', 'EgresadoController::postulaciones');

//oferta

$routes->get('egresado/detalle_oferta/(:num)', 'EgresadoController::detalle/$1');

//semaforo de compatibilidad
$routes->post('egresado/semaforo/(:num)', 'EgresadoController::semaforo/$1');

//feed de ofertas - cargar más (cursor pagination)
$routes->post('egresado/feed/cargar-mas', 'EgresadoController::cargarMasOfertas');

//postulacion
$routes->get('egresado/postulacion/(:num)',              'EgresadoController::postulacion/$1');
$routes->post('egresado/guardar_postulacion',            'EgresadoController::guardarPostulacion');
$routes->post('egresado/cancelar_postulacion/(:num)',    'EgresadoController::cancelarPostulacion/$1');
$routes->get('egresado/postulaciones', 'EgresadoController::postulaciones');

///////////////////////////////////////////////////////////////
//////////                  Empresa                  //////////
///////////////////////////////////////////////////////////////

//Rutas para direccionar al usuario (egresado) a la vista principal
$routes->get('/empresa/empresaInicio', 'EmpresaController::index');
$routes->get('/empresa/aterrizaje', 'EmpresaController::aterrizaje');


$routes->get('empresa/perfil',             'EmpresaController::perfil');
$routes->post('empresa/perfil/actualizar', 'EmpresaController::actualizarPerfil');

// Modulo de gestion de ofertas
$routes->get('empresa/oferta/crear', 'EmpresaController::crearOferta');
$routes->post('empresa/oferta/guardar', 'EmpresaController::guardarOferta');
$routes->get('empresa/oferta/editar/(:num)', 'EmpresaController::editarOferta/$1');
$routes->post('empresa/oferta/actualizar/(:num)', 'EmpresaController::actualizarOferta/$1');
$routes->get('empresa/oferta/eliminar/(:num)', 'EmpresaController::eliminarOferta/$1');
$routes->get('empresa/oferta/ver/(:num)', 'EmpresaController::verOferta/$1');
$routes->get('empresa/cv/(:any)',         'EmpresaController::servirCV/$1');

// Gestión de postulaciones (empresa)
$routes->post('empresa/postulacion/estado/(:num)',    'EmpresaController::actualizarEstadoPostulacion/$1');
$routes->post('empresa/oferta/cerrar/(:num)',          'EmpresaController::cerrarConvocatoria/$1');
$routes->post('empresa/oferta/evaluar-ia/(:num)',      'EmpresaController::evaluarCandidatosIA/$1');

///////////////////////////////////////////////////////////////
//////////          Oferta pública (sin sesión)      //////////
///////////////////////////////////////////////////////////////

$routes->get('oferta/(:num)', 'OfertaPublicaController::ver/$1');

///////////////////////////////////////////////////////////////
//////////         Notificaciones (AJAX)             //////////
///////////////////////////////////////////////////////////////

$routes->get('notificaciones/recientes',    'NotificacionesController::recientes');
$routes->post('notificaciones/leer/(:num)', 'NotificacionesController::leer/$1');
$routes->post('notificaciones/leer-todas',  'NotificacionesController::leerTodas');
