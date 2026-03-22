<?php 

require_once __DIR__ . '/../includes/app.php';

use Controllers\AdminControllers;
use Controllers\ApiControllers;
use Controllers\CitasControllers;
use MVC\Router;
use Controllers\LoginControllers;
use Controllers\ServiciosControllers;

$router = new Router();


$router->get('/', [LoginControllers::class, 'login']);
$router->post('/', [LoginControllers::class, 'login']);
$router->get('/logout', [LoginControllers::class, 'logout']);

// Recuperar Contraseña
$router->get('/olvide', [LoginControllers::class, 'olvide']);
$router->post('/olvide', [LoginControllers::class, 'olvide']);
$router->get('/recuperar', [LoginControllers::class, 'recuperar']);
$router->post('/recuperar', [LoginControllers::class, 'recuperar']);

// CREAR CUENTA
$router->get('/crear-cuenta', [LoginControllers::class, 'crear']);
$router->post('/crear-cuenta', [LoginControllers::class, 'crear']);

// CONFIRMAR TU CUENTA
$router->get('/confirmar-cuenta', [LoginControllers::class, 'confirmar']);
$router->post('/confirmar-cuenta', [LoginControllers::class, 'confirmar']);
$router->get('/mensaje', [LoginControllers::class, 'mensaje']);

// AREA PRIVADA
$router->get('/cita', [CitasControllers::class, 'index']);
$router->get('/admin', [AdminControllers::class, 'index']);

// API DE CITAS
$router->get('/api/servicios', [ApiControllers::class, 'index']);
$router->post('/api/citas', [ApiControllers::class, 'guardar']);
$router->post('/api/eliminar', [ApiControllers::class, 'eliminar']);

// CRUD DE SERVICIOS
$router->get('/servicios', [ServiciosControllers::class, 'index']);
$router->get('/servicios/crear', [ServiciosControllers::class, 'crear']);
$router->post('/servicios/crear', [ServiciosControllers::class, 'crear']);
$router->get('/servicios/actualizar', [ServiciosControllers::class, 'actualizar']);
$router->post('/servicios/actualizar', [ServiciosControllers::class, 'actualizar']);
$router->post('/servicios/eliminar', [ServiciosControllers::class, 'eliminar']);


// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador
$router->comprobarRutas();