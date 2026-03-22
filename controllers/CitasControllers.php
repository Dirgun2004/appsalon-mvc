<?php 

namespace Controllers;

use MVC\Router;

class CitasControllers{
    public static function index(Router $router){

        isAuth();
        
        $router->render('citas/index', [
            'nombre' => $_SESSION['nombre'],
            'id' => $_SESSION['id']
        ]);
    }
}