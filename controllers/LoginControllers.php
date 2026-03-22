<?php 

namespace Controllers;

use Classes\Email;
use Model\Usuarios;
use MVC\Router;

class LoginControllers{

    public static function login(Router $router){

        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $auth = new Usuarios($_POST);
            $alertas = $auth->validarLogin();
           
            if(empty($alertas)){

                $usuario = Usuarios::where('email', $auth->email);
                if($usuario){
                    if($usuario->validarPassAndVerify($auth->password)){
                        session_start();
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;

                        if($usuario->admin == "1"){
                            $_SESSION['admin'] = $usuario->admin ?? null;
                            header('Location: /admin');
                        }else{
                            header('Location: /cita');
                        }

                    }
                }else{
                    $alertas = Usuarios::setAlerta('error', 'El usuario no existe o no esta confirmado');
                }
            }
        }

        $alertas = Usuarios::getAlertas();

        $router->render('auth/login', [
            'alertas' => $alertas
        ]);
    }
    
    public static function logout(){
        session_start();

        $_SESSION = [];

        header('Location: /');
    }

    public static function olvide(Router $router){
        $alertas = [];
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $auth = new Usuarios($_POST);
            $alertas = $auth->validarEmail();

            if(empty($alertas)){
                $usuario = Usuarios::where('email', $auth->email);
                if($usuario && $usuario->confirmado === "1"){
                  //CREO TOKEN  
                    $usuario->crearToken();
                    $usuario->guardar();

                    // ENVIAR EMAIL  
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarInstrucciones();
                    Usuarios::setAlerta('exito', 'Revise su email');
                }else{
                    Usuarios::setAlerta('error', 'El usuario no existe o no se ha confirmado');
                }
            }
        }
        $alertas = Usuarios::getAlertas();

        $router->render('auth/olvide-password', [
            'alertas' => $alertas
        ]);
    }

    public static function recuperar(Router $router){
        $alertas = [];
        $token = $_GET['token'];
        $error = false;

        $usuario = Usuarios::where('token', $token);

        if(empty($usuario)){
            Usuarios::setAlerta('error', 'Token no Valido');
            $error = true;
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $password = new Usuarios($_POST);
            $alertas = $password->validarPass();

            if(empty($alertas)){
                $usuario->password = $password->password;

                $usuario->passHash();
                $usuario->token = "";

                $resultado = $usuario->guardar();

                if($resultado){
                    header('Location: /');
                }
            }
        }

        $alertas = Usuarios::getAlertas();
        $router->render('auth/recuperar', [
            'alertas' => $alertas,
            'error' => $error
        ]);
    }

    // CREAR CUENTA
    public static function crear(Router $router){
        $usuario = new Usuarios();
        $alertas = Usuarios::getAlertas();

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validar();
            
            if(empty($alertas)){
                $resultado = $usuario->usuarioExiste();
                
                if($resultado->num_rows){
                    $alertas = Usuarios::setAlerta('error', 'El usuario ya existe');
                }else{
                    //HASHEO EL PASSWORD
                    $usuario->passHash();
                    // CREO TOKEN DE VERIFICACION
                    $usuario->crearToken();
                    // ENVIO CORREO DE VERIFICACION
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarConfirmacion();
                    
                    // CREAR USUARIO
                    $resultado = $usuario->guardar();
                    if($resultado){
                        header('Location: /mensaje');
                    }
                }
            }
        
        }

        $router->render('auth/crear-cuenta', [
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }

    public static function confirmar(Router $router){
        $alertas = [];
        $token = s($_GET['token']);

        $usuario = Usuarios::where('token', $token);
        
        if(empty($usuario)){
            Usuarios::setAlerta('error', 'Token no valido');
        }else{
            $usuario->confirmado = '1';
            $usuario->token = '';

            $usuario->guardar();

            Usuarios::setAlerta('exito', 'Cuenta comprobada exitosamente');
        }

        $alertas = Usuarios::getAlertas();

        $router->render('auth/confirmar-cuenta', [
            'alertas' => $alertas
        ]);
    }

    public static function mensaje(Router $router){
        $router->render('auth/mensaje', []);
    }
}