<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');



/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
$routes->get('ver_regiones','ControladorRegion::verRegiones');
$routes->get('ver_nivelesAcademicos','ControladorNivelesAcad::verNiveles');
$routes->get('ver_municipios','ControladorMunicipios::verMunicipios');
$routes->get('ver_ciudadanos','ControladorCiudadanos::verCiudadanos');
$routes->get('cargar_deptos','ControladorDepartamentos::cargarDepartamentos');

$routes->post('guardar_nivel','ControladorNivelesAcad::guardarNivel');
$routes->post('guardar_departamento','ControladorDepartamentos::guardarDepartamento');
$routes->post('guardar_region','ControladorRegion::guardarRegion');
$routes->post('guardar_municipio','ControladorMunicipios::guardarMunicipio');
$routes->post('guardar_ciudadano','ControladorCiudadanos::guardarCiudadano');

$routes->get('eliminar_nivel_acad/(:num)','ControladorNivelesAcad::eliminarNivelAcad/$1');
$routes->get('eliminar_depto/(:num)','ControladorDepartamentos::eliminarDepto/$1');
$routes->get('eliminar_region/(:num)','ControladorRegion::eliminarRegion/$1');
$routes->get('eliminar_municipio/(:num)','ControladorMunicipios::eliminarMunicipio/$1');
$routes->get('eliminar_ciudadano/(:num)','ControladorCiudadanos::eliminarciudadano/$1');

$routes->get('localizar_nivel_acad/(:num)','ControladorNivelesAcad::localizarNivelAcad/$1');
$routes->post('modificar_nivel','ControladorNivelesAcad::modificarNivel');

$routes->get('localizar_municipio/(:num)','ControladorMunicipios::localizarMunicipio/$1');
$routes->post('modificar_municipio','ControladorMunicipios::modificarMunicipio');

$routes->get('localizar_region/(:num)','ControladorRegion::localizarRegion/$1');
$routes->post('modificar_region','ControladorRegion::modificarRegion');

$routes->get('localizar_depto/(:num)','ControladorDepartamentos::localizarDepto/$1');
$routes->post('modificar_depto','ControladorDepartamentos::modificarDepto');

$routes->get('localizar_ciudadano/(:num)','ControladorCiudadanos::localizarCiudadano/$1');
$routes->post('modificar_ciudadano','ControladorCiudadanos::modificarCiudadano');